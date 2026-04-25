<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSpecialTransactionRequest;
use App\Models\Donation;
use App\Models\PaymentMethod;
use App\Models\SpecialTransactionHead;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SpecialTransactionController extends Controller
{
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
        $requestedStatus = trim((string) $request->string('status'));
        $status = in_array($requestedStatus, ['all', 'approved', 'pending', 'rejected', ''], true)
            ? $requestedStatus
            : '';

        if ($canViewAll && $status === '') {
            $status = 'pending';
        }

        $query = Donation::query()
            ->with(['user', 'paymentMethod', 'approver', 'specialTransactionHead'])
            ->where('donation_type', Donation::TYPE_SPECIAL)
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
                    ->orWhereHas('paymentMethod', fn ($paymentMethodQuery) => $paymentMethodQuery->where('name', 'like', '%'.$search.'%'))
                    ->orWhereHas('specialTransactionHead', fn ($headQuery) => $headQuery->where('name', 'like', '%'.$search.'%'));
            });
        }

        if (in_array($status, ['approved', 'pending', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $transactions = $query->paginate(20)->withQueryString();

        $summaryQuery = Donation::query()
            ->where('donation_type', Donation::TYPE_SPECIAL);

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
                    ->orWhereHas('paymentMethod', fn ($paymentMethodQuery) => $paymentMethodQuery->where('name', 'like', '%'.$search.'%'))
                    ->orWhereHas('specialTransactionHead', fn ($headQuery) => $headQuery->where('name', 'like', '%'.$search.'%'));
            });
        }
        if (in_array($status, ['approved', 'pending', 'rejected'], true)) {
            $summaryQuery->where('status', $status);
        }

        $summary = [
            'total_amount' => (float) (clone $summaryQuery)->where('status', 'approved')->sum('amount'),
            'pending_count' => (int) (clone $summaryQuery)->where('status', 'pending')->count(),
            'total_transactions' => (int) (clone $summaryQuery)->count(),
        ];

        $tableTotals = [
            'count' => (int) (clone $summaryQuery)->count(),
            'amount' => (float) (clone $summaryQuery)->sum('amount'),
        ];

        return view('special-transactions.index', [
            'transactions' => $transactions,
            'summary' => $summary,
            'tableTotals' => $tableTotals,
            'canViewAll' => $canViewAll,
            'filters' => [
                'from_date' => $fromDate,
                'to_date' => $toDate,
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        $user = auth()->user();
        $canViewAll = $this->userCanViewAll($user);

        return view('special-transactions.create', [
            'paymentMethods' => PaymentMethod::query()
                ->orderBy('order_number')
                ->orderBy('id')
                ->get(),
            'specialTransactionHeads' => SpecialTransactionHead::query()
                ->where('is_active', true)
                ->orderBy('order_number')
                ->orderBy('id')
                ->get(),
            'donorUsers' => $canViewAll
                ? User::query()
                    ->whereNull('suspended_at')
                    ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
                    ->orderBy('name')
                    ->get(['id', 'name', 'email'])
                : collect(),
        ]);
    }

    public function store(StoreSpecialTransactionRequest $request): RedirectResponse
    {
        Donation::query()->create($request->donationPayload());

        return redirect()
            ->route('special-transactions.index')
            ->with('success', 'Special transaction submitted successfully and is waiting for admin approval.');
    }

    public function approve(Request $request, Donation $donation): RedirectResponse
    {
        if (! $this->userCanViewAll($request->user())) {
            abort(403);
        }

        abort_unless($donation->donation_type === Donation::TYPE_SPECIAL, 404);

        $donation->update([
            'status' => 'approved',
            'approved_by' => $request->user()?->id,
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('special-transactions.index')
            ->with('success', 'Special transaction approved successfully.');
    }

    public function reject(Request $request, Donation $donation): RedirectResponse
    {
        if (! $this->userCanViewAll($request->user())) {
            abort(403);
        }

        abort_unless($donation->donation_type === Donation::TYPE_SPECIAL, 404);

        $donation->update([
            'status' => 'rejected',
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return redirect()
            ->route('special-transactions.index')
            ->with('success', 'Special transaction rejected successfully.');
    }

    public function destroy(Request $request, Donation $donation): RedirectResponse
    {
        $user = $request->user();
        $canViewAll = $this->userCanViewAll($user);

        abort_unless($donation->donation_type === Donation::TYPE_SPECIAL, 404);

        if (! $canViewAll && (int) $donation->user_id !== (int) $user?->id) {
            abort(403, 'You are not authorized to delete this special transaction.');
        }

        $donation->delete();

        return redirect()
            ->route('special-transactions.index')
            ->with('success', 'Special transaction deleted successfully.');
    }
}
