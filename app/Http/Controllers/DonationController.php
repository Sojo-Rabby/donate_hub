<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonationRequest;
use App\Models\Donation;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DonationController extends Controller
{
    private function getApprovedAdvanceBalanceQuery(Request $request)
    {
        $user = $request->user();
        $canViewAll = $this->userCanViewAll($user);

        $baseQuery = Donation::query()->where('status', 'approved');
        if (! $canViewAll) {
            $baseQuery->where('user_id', $user?->id);
        }

        $fromDate = $request->string('from_date')->toString();
        $toDate = $request->string('to_date')->toString();
        $search = trim((string) $request->string('search'));

        if ($fromDate) {
            $baseQuery->whereDate('donation_date', '>=', $fromDate);
        }

        if ($toDate) {
            $baseQuery->whereDate('donation_date', '<=', $toDate);
        }

        if ($search !== '') {
            $baseQuery->where(function ($builder) use ($search) {
                $builder
                    ->where('transaction_id', 'like', '%'.$search.'%')
                    ->orWhere('recipient_account_no', 'like', '%'.$search.'%')
                    ->orWhere('note', 'like', '%'.$search.'%')
                    ->orWhereHas('paymentMethod', fn ($paymentMethodQuery) => $paymentMethodQuery->where('name', 'like', '%'.$search.'%'));
            });
        }

        return $baseQuery;
    }

    private function calculateAdvanceBalance(int $userId, ?int $excludeDonationId = null): float
    {
        $approvedQuery = Donation::query()
            ->where('user_id', $userId)
            ->where('status', 'approved');

        if ($excludeDonationId !== null) {
            $approvedQuery->where('id', '!=', $excludeDonationId);
        }

        $advanceCredits = (float) (clone $approvedQuery)->sum('advance_payment');
        $advanceDebits = (float) (clone $approvedQuery)
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->whereHas('paymentMethod', fn ($query) => $query->where('name', 'From Advance'))
            ->sum('amount');

        return max(0, $advanceCredits - $advanceDebits);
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

    public function index(Request $request): View
    {
        $user = $request->user();
        $canViewAll = $this->userCanViewAll($user);

        $fromDate = $request->string('from_date')->toString();
        $toDate = $request->string('to_date')->toString();
        $search = trim((string) $request->string('search'));
        $donationType = trim((string) $request->string('donation_type'));
        $requestedStatus = trim((string) $request->string('status'));
        $status = in_array($requestedStatus, ['all', 'approved', 'pending', 'rejected', ''], true)
            ? $requestedStatus
            : '';

        if ($canViewAll && $status === '') {
            $status = 'pending';
        }

        $query = Donation::query()
            ->with(['user', 'paymentMethod', 'approver'])
            ->whereIn('donation_type', [Donation::TYPE_MONTHLY, Donation::TYPE_ADVANCE])
            ->latest('donation_date')
            ->latest('id');

        if (! $canViewAll) {
            $query->where('user_id', $user?->id);
        }

        if ($fromDate) {
            $query->whereDate('donation_date', '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate('donation_date', '<=', $toDate);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('transaction_id', 'like', '%'.$search.'%')
                    ->orWhere('recipient_account_no', 'like', '%'.$search.'%')
                    ->orWhere('note', 'like', '%'.$search.'%')
                    ->orWhereHas('paymentMethod', fn ($paymentMethodQuery) => $paymentMethodQuery->where('name', 'like', '%'.$search.'%'));
            });
        }

        if (in_array($donationType, [Donation::TYPE_MONTHLY, Donation::TYPE_ADVANCE], true)) {
            $query->where('donation_type', $donationType);
        }

        if (in_array($status, ['approved', 'pending', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $donations = $query->paginate(20)->withQueryString();

        $summaryQuery = Donation::query()
            ->whereIn('donation_type', [Donation::TYPE_MONTHLY, Donation::TYPE_ADVANCE]);
        if (! $canViewAll) {
            $summaryQuery->where('user_id', $user?->id);
        }
        if ($fromDate) {
            $summaryQuery->whereDate('donation_date', '>=', $fromDate);
        }
        if ($toDate) {
            $summaryQuery->whereDate('donation_date', '<=', $toDate);
        }
        if ($search !== '') {
            $summaryQuery->where(function ($builder) use ($search) {
                $builder
                    ->where('transaction_id', 'like', '%'.$search.'%')
                    ->orWhere('recipient_account_no', 'like', '%'.$search.'%')
                    ->orWhere('note', 'like', '%'.$search.'%')
                    ->orWhereHas('paymentMethod', fn ($paymentMethodQuery) => $paymentMethodQuery->where('name', 'like', '%'.$search.'%'));
            });
        }
        if (in_array($donationType, [Donation::TYPE_MONTHLY, Donation::TYPE_ADVANCE], true)) {
            $summaryQuery->where('donation_type', $donationType);
        }
        if (in_array($status, ['approved', 'pending', 'rejected'], true)) {
            $summaryQuery->where('status', $status);
        }

        $approvedSummaryQuery = (clone $summaryQuery)->where('status', 'approved');
        $approvedAdvanceCreditsQuery = (clone $approvedSummaryQuery);
        $approvedAdvanceDebitsQuery = (clone $approvedSummaryQuery)
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->whereHas('paymentMethod', fn ($query) => $query->where('name', 'From Advance'));

        $summary = [
            'total_monthly_payment' => (float) (clone $approvedSummaryQuery)->sum('amount'),
            'total_advance_payment' => max(
                0,
                (float) (clone $approvedAdvanceCreditsQuery)->sum('advance_payment')
                - (float) (clone $approvedAdvanceDebitsQuery)->sum('amount')
            ),
            'total_donations' => (int) (clone $approvedSummaryQuery)->count(),
            'pending_count' => (int) (clone $summaryQuery)->where('status', 'pending')->count(),
        ];

        $tableTotals = [
            'count' => (int) (clone $summaryQuery)->count(),
            'monthly_payment' => (float) (clone $summaryQuery)->sum('amount'),
            'advance_payment' => max(
                0,
                (float) (clone $approvedSummaryQuery)->sum('advance_payment')
                - (float) (clone $approvedSummaryQuery)
                    ->where('donation_type', Donation::TYPE_MONTHLY)
                    ->whereHas('paymentMethod', fn ($query) => $query->where('name', 'From Advance'))
                    ->sum('amount')
            ),
        ];

        return view('donations.index', [
            'donations' => $donations,
            'summary' => $summary,
            'tableTotals' => $tableTotals,
            'canViewAll' => $canViewAll,
            'filters' => [
                'from_date' => $fromDate,
                'to_date' => $toDate,
                'search' => $search,
                'donation_type' => $donationType,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        $user = auth()->user();
        $canViewAll = $this->userCanViewAll($user);
        $donorUsers = $canViewAll
            ? User::query()
                ->whereNull('suspended_at')
                ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'monthly_subscription_amount'])
            : collect();

        return view('donations.create', [
            'paymentMethods' => PaymentMethod::query()
                ->orderBy('order_number')
                ->orderBy('id')
                ->get(),
            'monthlySubscriptionAmount' => $user?->monthly_subscription_amount,
            'availableAdvanceBalance' => $user ? $this->calculateAdvanceBalance($user->id) : 0,
            'donorUsers' => $donorUsers,
            'donorAdvanceBalances' => $donorUsers->mapWithKeys(fn (User $donor) => [
                $donor->id => $this->calculateAdvanceBalance($donor->id),
            ]),
            'donationTypes' => [
                Donation::TYPE_MONTHLY => 'Monthly Transaction',
                Donation::TYPE_ADVANCE => 'Donor Advance Payment',
            ],
        ]);
    }

    public function store(StoreDonationRequest $request): RedirectResponse
    {
        $authUser = $request->user();
        $validated = $request->validated();
        $paymentMethod = PaymentMethod::query()->findOrFail($request->validated('payment_method_id'));
        $canViewAll = $this->userCanViewAll($authUser);
        $transactionUser = $canViewAll
            ? User::query()->findOrFail($validated['donor_user_id'])
            : $authUser;
        $donationType = $validated['donation_type'];
        $amount = $donationType === Donation::TYPE_MONTHLY
            ? ($transactionUser?->isDonor() && $transactionUser?->monthly_subscription_amount !== null
                ? (float) $transactionUser->monthly_subscription_amount
                : (float) $validated['amount'])
            : 0;
        $advancePayment = $donationType === Donation::TYPE_ADVANCE
            ? (float) $validated['advance_payment']
            : 0;

        if ($donationType === Donation::TYPE_MONTHLY && $paymentMethod->isFromAdvance()) {
            $availableAdvanceBalance = $this->calculateAdvanceBalance($transactionUser->id);

            if ($amount > $availableAdvanceBalance) {
                throw ValidationException::withMessages([
                    'payment_method_id' => 'Your available advance balance is not enough for this monthly transaction.',
                ]);
            }
        }

        Donation::query()->create([
            'user_id' => $transactionUser->id,
            'payment_method_id' => $paymentMethod->id,
            'donation_type' => $donationType,
            'amount' => $amount,
            'advance_payment' => $advancePayment,
            'donation_date' => $validated['donation_date'],
            'payment_month' => $donationType === Donation::TYPE_MONTHLY
                ? Carbon::createFromFormat('Y-m', $validated['payment_month'])->startOfMonth()->toDateString()
                : null,
            'recipient_account_no' => $paymentMethod->number,
            'transaction_id' => $paymentMethod->requiresTransactionId() ? ($validated['transaction_id'] ?? null) : null,
            'note' => $validated['note'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('donations.index')
            ->with('success', 'Transaction submitted successfully and is waiting for admin approval.');
    }

    public function approve(Request $request, Donation $donation): RedirectResponse
    {
        if (! $this->userCanViewAll($request->user())) {
            abort(403);
        }

        if (
            $donation->status !== 'approved'
            && $donation->donation_type === Donation::TYPE_MONTHLY
            && $donation->paymentMethod?->isFromAdvance()
            && (float) $donation->amount > $this->calculateAdvanceBalance((int) $donation->user_id)
        ) {
            return redirect()
                ->route('donations.index')
                ->with('error', 'This donor does not have enough approved advance balance for this transaction.');
        }

        $donation->update([
            'status' => 'approved',
            'approved_by' => $request->user()?->id,
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('donations.index')
            ->with('success', 'Transaction approved successfully.');
    }

    public function reject(Request $request, Donation $donation): RedirectResponse
    {
        if (! $this->userCanViewAll($request->user())) {
            abort(403);
        }

        $donation->update([
            'status' => 'rejected',
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return redirect()
            ->route('donations.index')
            ->with('success', 'Transaction rejected successfully.');
    }

    public function destroy(Request $request, Donation $donation): RedirectResponse
    {
        $user = $request->user();
        $canViewAll = $this->userCanViewAll($user);

        if (! $canViewAll && (int) $donation->user_id !== (int) $user?->id) {
            abort(403, 'You are not authorized to delete this transaction.');
        }

        $donation->delete();

        return redirect()
            ->route('donations.index')
            ->with('success', 'Transaction deleted successfully.');
    }
}
