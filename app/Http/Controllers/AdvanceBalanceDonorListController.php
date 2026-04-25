<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdvanceBalanceDonorListController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $requestedStatus = trim((string) $request->string('status'));
        $status = in_array($requestedStatus, ['all', 'active', 'suspended', ''], true)
            ? $requestedStatus
            : '';

        $fromAdvanceMethodIds = PaymentMethod::query()
            ->whereRaw('LOWER(TRIM(name)) = ?', ['from advance'])
            ->pluck('id');

        $advanceCredits = Donation::query()
            ->selectRaw('user_id, SUM(advance_payment) as total_advance_credit')
            ->where('status', 'approved')
            ->groupBy('user_id');

        $advanceDebits = Donation::query()
            ->selectRaw('user_id, SUM(amount) as total_advance_debit')
            ->where('status', 'approved')
            ->where('donation_type', Donation::TYPE_MONTHLY)
            ->when(
                $fromAdvanceMethodIds->isNotEmpty(),
                fn ($query) => $query->whereIn('payment_method_id', $fromAdvanceMethodIds->all()),
                fn ($query) => $query->whereRaw('1 = 0')
            )
            ->groupBy('user_id');

        $donors = User::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
            ->leftJoinSub($advanceCredits, 'advance_credits', fn ($join) => $join->on('users.id', '=', 'advance_credits.user_id'))
            ->leftJoinSub($advanceDebits, 'advance_debits', fn ($join) => $join->on('users.id', '=', 'advance_debits.user_id'))
            ->select('users.*')
            ->selectRaw('GREATEST(0, COALESCE(advance_credits.total_advance_credit, 0) - COALESCE(advance_debits.total_advance_debit, 0)) as current_advance_balance')
            ->whereRaw('GREATEST(0, COALESCE(advance_credits.total_advance_credit, 0) - COALESCE(advance_debits.total_advance_debit, 0)) > 0')
            ->when($status === 'active', fn ($query) => $query->whereNull('users.suspended_at'))
            ->when($status === 'suspended', fn ($query) => $query->whereNotNull('users.suspended_at'))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder
                        ->where('users.name', 'like', '%'.$search.'%')
                        ->orWhere('users.email', 'like', '%'.$search.'%')
                        ->orWhere('users.phone_number', 'like', '%'.$search.'%')
                        ->orWhere('users.father_name', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('current_advance_balance')
            ->orderByDesc('users.id')
            ->paginate(20)
            ->withQueryString();

        $summary = [
            'donor_count' => (int) $donors->total(),
            'total_advance_balance' => (float) $donors->getCollection()->sum(fn ($donor) => (float) $donor->current_advance_balance),
        ];

        return view('advance-balance-donor-lists.index', [
            'donors' => $donors,
            'summary' => $summary,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }
}
