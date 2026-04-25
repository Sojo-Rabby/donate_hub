<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIncomeReceiptRequest;
use App\Http\Requests\StoreIncomeReceiptHeadRequest;
use App\Models\Donation;
use App\Models\IncomeReceiptHead;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IncomeReceiptListController extends Controller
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
        $filters = $this->validatedFilters($request, $canViewAll);

        $transactions = $this->buildQuery($filters, $user?->id, $canViewAll)
            ->paginate(20)
            ->withQueryString();

        $tableTotalsQuery = $this->buildQuery($filters, $user?->id, $canViewAll);

        return view('income-receipt-list.index', [
            'transactions' => $transactions,
            'canViewAll' => $canViewAll,
            'filters' => $filters,
            'incomeReceiptHeads' => IncomeReceiptHead::query()
                ->where('is_active', true)
                ->orderBy('order_number')
                ->orderBy('name')
                ->get(),
            'paidFromUsers' => $this->paidFromUsers(),
            'tableTotals' => [
                'count' => (int) (clone $tableTotalsQuery)->count(),
                'amount' => (float) (clone $tableTotalsQuery)->sum('amount'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('income-receipt-list.create', [
            'incomeReceiptHeads' => IncomeReceiptHead::query()
                ->where('is_active', true)
                ->orderBy('order_number')
                ->orderBy('name')
                ->get(),
            'paymentMethods' => PaymentMethod::query()
                ->orderBy('order_number')
                ->orderBy('name')
                ->get(),
            'donorUsers' => $this->donorUsers(),
            'nonUserUsers' => $this->nonUserUsers(),
        ]);
    }

    public function store(StoreIncomeReceiptRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $paymentMethod = PaymentMethod::query()->findOrFail($validated['payment_method_id']);

        Donation::query()->create([
            'user_id' => $request->user()->id,
            'paid_from_user_id' => $validated['paid_from_user_id'] ?: null,
            'paid_from_non_user' => $validated['paid_from_non_user'] ?: null,
            'payment_method_id' => $paymentMethod->id,
            'donation_type' => Donation::TYPE_INCOME,
            'amount' => (float) $validated['amount'],
            'advance_payment' => 0,
            'special_transaction_head_id' => null,
            'income_receipt_head_id' => (int) $validated['income_receipt_head_id'],
            'donation_date' => $validated['donation_date'],
            'payment_month' => null,
            'recipient_account_no' => $paymentMethod->number,
            'transaction_id' => null,
            'note' => $validated['note'] ?? null,
            'status' => 'approved',
            'approved_by' => $request->user()?->id,
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('income-receipt-list.index')
            ->with('success', 'Income / receipt added successfully.');
    }

    public function headsIndex(): View
    {
        return view('income-receipt-list.heads-index', [
            'heads' => IncomeReceiptHead::query()
                ->orderBy('order_number')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function headsCreate(): View
    {
        return view('income-receipt-list.heads-create');
    }

    public function headsStore(StoreIncomeReceiptHeadRequest $request): RedirectResponse
    {
        IncomeReceiptHead::query()->create($request->validated());

        return redirect()
            ->route('income-receipt-list.heads.index')
            ->with('success', 'Income / receipt head added successfully.');
    }

    public function headsToggleStatus(IncomeReceiptHead $incomeReceiptHead): RedirectResponse
    {
        $incomeReceiptHead->update([
            'is_active' => ! $incomeReceiptHead->is_active,
        ]);

        return redirect()
            ->route('income-receipt-list.heads.index')
            ->with('success', 'Income / receipt head status updated successfully.');
    }

    public function export(Request $request): Response
    {
        $user = $request->user();
        $canViewAll = $this->userCanViewAll($user);
        $filters = $this->validatedFilters($request, $canViewAll);

        $transactions = $this->buildQuery($filters, $user?->id, $canViewAll)->get();

        $filename = 'income-receipt-list-'.now()->format('Y-m-d-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () use ($transactions, $canViewAll) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, array_values(array_filter([
                'SL',
                'Date',
                $canViewAll ? 'Paid From' : null,
                'Income / Receipt Head',
                'Payment Method',
                'Notes',
                'Income / Receipt Amount',
            ], fn ($value) => $value !== null)));

            foreach ($transactions as $index => $transaction) {
                fputcsv($handle, array_values(array_filter([
                    $index + 1,
                    optional($transaction->donation_date)->format('d/m/Y'),
                    $canViewAll ? ($transaction->paidFromUser?->name ?? $transaction->paid_from_non_user ?? '-') : null,
                    $transaction->incomeReceiptHead?->name ?? '-',
                    $transaction->paymentMethod?->name ?? '-',
                    $transaction->note ?: '-',
                    number_format((float) $transaction->amount, 2, '.', ''),
                ], fn ($value) => $value !== null)));
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function validatedFilters(Request $request, bool $canViewAll): array
    {
        $validated = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
            'income_receipt_head_id' => ['nullable', 'integer', 'exists:income_receipt_heads,id'],
            'paid_from' => ['nullable', 'string', 'max:255'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        return [
            'from_date' => $validated['from_date'] ?? '',
            'to_date' => $validated['to_date'] ?? '',
            'income_receipt_head_id' => (int) ($validated['income_receipt_head_id'] ?? 0),
            'paid_from' => $canViewAll ? trim((string) ($validated['paid_from'] ?? '')) : '',
            'search' => trim((string) ($validated['search'] ?? '')),
        ];
    }

    private function buildQuery(array $filters, ?int $userId, bool $canViewAll)
    {
        $query = Donation::query()
            ->with(['paidFromUser:id,name', 'paymentMethod:id,name', 'incomeReceiptHead:id,name'])
            ->where('donation_type', Donation::TYPE_INCOME)
            ->whereNotNull('income_receipt_head_id')
            ->where('status', 'approved')
            ->latest('donation_date')
            ->latest('id');

        if (! empty($filters['from_date'])) {
            $query->whereDate('donation_date', '>=', $filters['from_date']);
        }

        if (! empty($filters['to_date'])) {
            $query->whereDate('donation_date', '<=', $filters['to_date']);
        }

        if (! empty($filters['income_receipt_head_id'])) {
            $query->where('income_receipt_head_id', $filters['income_receipt_head_id']);
        }

        if (! empty($filters['paid_from'])) {
            if (str_starts_with($filters['paid_from'], 'donor:')) {
                $query->where('paid_from_user_id', (int) substr($filters['paid_from'], 6));
            }

            if (str_starts_with($filters['paid_from'], 'non-user:')) {
                $query->where('paid_from_non_user', substr($filters['paid_from'], 9));
            }
        }

        if (! $canViewAll) {
            $query->where(function ($builder) use ($userId) {
                $builder
                    ->where('paid_from_user_id', $userId)
                    ->orWhere('user_id', $userId);
            });
        }

        if ($filters['search'] !== '') {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('note', 'like', '%'.$search.'%')
                    ->orWhere('paid_from_non_user', 'like', '%'.$search.'%')
                    ->orWhereHas('paymentMethod', fn ($paymentMethodQuery) => $paymentMethodQuery->where('name', 'like', '%'.$search.'%'))
                    ->orWhereHas('incomeReceiptHead', fn ($headQuery) => $headQuery->where('name', 'like', '%'.$search.'%'))
                    ->orWhereHas('paidFromUser', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$search.'%'));
            });
        }

        return $query;
    }

    private function paidFromUsers()
    {
        return User::query()
            ->with(['roles:id,slug,name'])
            ->where(function ($query) {
                $query
                    ->whereHas('roles', fn ($roleQuery) => $roleQuery->where('slug', 'donor'))
                    ->orWhereHas('roles', fn ($roleQuery) => $roleQuery->where('slug', 'non-user'));
            })
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function donorUsers()
    {
        return User::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function nonUserUsers()
    {
        return User::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', 'non-user'))
            ->orderBy('name')
            ->get(['id', 'name']);
    }
}
