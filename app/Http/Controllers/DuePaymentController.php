<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Services\DonorDueService;
use Illuminate\Support\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DuePaymentController extends Controller
{
    public function __construct(private readonly DonorDueService $donorDueService)
    {
    }

    private function userCanViewAll(?object $user): bool
    {
        if (! $user || ! method_exists($user, 'tyroRoleSlugs')) {
            return false;
        }

        $slugs = (array) call_user_func([$user, 'tyroRoleSlugs']);

        return in_array('admin', $slugs, true)
            || in_array('sub-admin', $slugs, true)
            || in_array('super-admin', $slugs, true);
    }

    private function calculateUserDueSummary(User $user): array
    {
        return $this->donorDueService->calculateUserDueSummary($user);
    }

    private function getLastApprovedPaymentMonth(User $user): ?Carbon
    {
        return $this->donorDueService->getLastApprovedPaymentMonth($user);
    }

    private function getDueMonths(User $user): array
    {
        return $this->donorDueService->getDueMonths($user);
    }

    private function calculateAdvanceBalance(int $userId): float
    {
        $approvedQuery = Donation::query()
            ->where('user_id', $userId)
            ->where('status', 'approved');

        $advanceCredits = (float) (clone $approvedQuery)->sum('advance_payment');
        $advanceDebits = (float) (clone $approvedQuery)
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->whereHas('paymentMethod', fn ($query) => $query->where('name', 'From Advance'))
            ->sum('amount');

        return max(0, $advanceCredits - $advanceDebits);
    }

    public function index(): View
    {
        $authUser = auth()->user();
        $canViewAll = $this->userCanViewAll($authUser);
        $userSummary = $authUser ? $this->calculateUserDueSummary($authUser) : [
            'last_payment_month' => null,
            'monthly_subscription' => 0,
            'due_month_count' => 0,
            'due_total' => 0,
        ];

        $donorDueRows = collect();
        $adminSummary = [
            'donor_count' => 0,
            'donors_with_due' => 0,
            'total_due_amount' => 0,
        ];

        if ($canViewAll) {
            $donors = User::query()
                ->get()
                ->filter(fn (User $user) => $user->isDonor());

            $donorDueRows = $donors
                ->map(function (User $donor) {
                    return array_merge(
                        [
                            'user' => $donor,
                        ],
                        $this->calculateUserDueSummary($donor)
                    );
                })
                ->sortByDesc('due_total')
                ->values();

            $adminSummary = [
                'donor_count' => $donorDueRows->count(),
                'donors_with_due' => $donorDueRows->where('due_total', '>', 0)->count(),
                'total_due_amount' => (float) $donorDueRows->sum('due_total'),
            ];
        }

        return view('due-payments.index', [
            'canViewAll' => $canViewAll,
            'userSummary' => $userSummary,
            'donorDueRows' => $donorDueRows,
            'adminSummary' => $adminSummary,
            'paymentMethods' => $canViewAll
                ? collect()
                : PaymentMethod::query()->orderBy('order_number')->orderBy('id')->get(),
            'availableAdvanceBalance' => (! $canViewAll && $authUser) ? $this->calculateAdvanceBalance($authUser->id) : 0,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user || $this->userCanViewAll($user) || ! $user->isDonor()) {
            abort(403);
        }

        $dueMonths = collect($this->getDueMonths($user));
        $allowedMonths = $dueMonths->pluck('value')->all();

        $validated = $request->validate([
            'donation_date' => ['required', 'date'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'due_months' => ['required', 'array', 'min:1'],
            'due_months.*' => ['required', 'string', 'in:'.implode(',', $allowedMonths)],
            'transaction_id' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $selectedMonths = collect($validated['due_months'])->unique()->values();
        if ($selectedMonths->isEmpty()) {
            throw ValidationException::withMessages([
                'due_months' => 'Please select at least one due month.',
            ]);
        }

        $paymentMethod = PaymentMethod::query()->findOrFail($validated['payment_method_id']);

        if ($paymentMethod->requiresTransactionId() && blank($validated['transaction_id'] ?? null)) {
            throw ValidationException::withMessages([
                'transaction_id' => 'Transaction ID is required for this payment method.',
            ]);
        }

        $existingApprovedMonths = Donation::query()
            ->where('user_id', $user->id)
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->where('status', 'approved')
            ->whereIn('payment_month', $selectedMonths->map(fn ($month) => Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString()))
            ->pluck('payment_month')
            ->map(fn ($date) => Carbon::parse($date)->format('Y-m'))
            ->all();

        if (! empty($existingApprovedMonths)) {
            throw ValidationException::withMessages([
                'due_months' => 'One or more selected months already have an approved payment record.',
            ]);
        }

        $monthlyAmount = (float) ($user->monthly_subscription_amount ?? 0);
        $selectedCount = $selectedMonths->count();
        $totalAmount = $monthlyAmount * $selectedCount;

        if ($paymentMethod->isFromAdvance() && $totalAmount > $this->calculateAdvanceBalance($user->id)) {
            throw ValidationException::withMessages([
                'payment_method_id' => 'Your available advance balance is not enough for the selected due months.',
            ]);
        }

        foreach ($selectedMonths as $month) {
            Donation::query()->create([
                'user_id' => $user->id,
                'payment_method_id' => $paymentMethod->id,
                'donation_type' => Donation::TYPE_MONTHLY,
                'amount' => $monthlyAmount,
                'advance_payment' => 0,
                'donation_date' => $validated['donation_date'],
                'payment_month' => Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString(),
                'recipient_account_no' => $paymentMethod->number,
                'transaction_id' => $paymentMethod->requiresTransactionId() ? ($validated['transaction_id'] ?? null) : null,
                'note' => $validated['note'] ?? null,
                'status' => 'pending',
            ]);
        }

        return redirect()
            ->route('due-payments.index')
            ->with('success', 'Due payment request submitted successfully for the selected month(s).');
    }
}
