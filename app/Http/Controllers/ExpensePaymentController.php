<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpensePaymentHeadRequest;
use App\Http\Requests\StoreExpensePaymentRequest;
use App\Models\Donation;
use App\Models\ExpensePaymentHead;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ExpensePaymentController extends Controller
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

        return view('expense-payment.index', [
            'transactions' => $transactions,
            'canViewAll' => $canViewAll,
            'filters' => $filters,
            'expensePaymentHeads' => ExpensePaymentHead::query()
                ->where('is_active', true)
                ->orderBy('order_number')
                ->orderBy('name')
                ->get(),
            'paidToUsers' => $this->paidToUsers(),
            'tableTotals' => [
                'count' => (int) (clone $tableTotalsQuery)->count(),
                'amount' => (float) (clone $tableTotalsQuery)->sum('amount'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('expense-payment.create', [
            'expensePaymentHeads' => ExpensePaymentHead::query()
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

    public function store(StoreExpensePaymentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $paymentMethod = PaymentMethod::query()->findOrFail($validated['payment_method_id']);

        Donation::query()->create([
            'user_id' => $request->user()->id,
            'paid_to_user_id' => $validated['paid_to_user_id'] ?: null,
            'paid_to_non_user' => $validated['paid_to_non_user'] ?: null,
            'payment_method_id' => $paymentMethod->id,
            'donation_type' => Donation::TYPE_EXPENSE,
            'amount' => (float) $validated['amount'],
            'advance_payment' => 0,
            'special_transaction_head_id' => null,
            'income_receipt_head_id' => null,
            'expense_payment_head_id' => (int) $validated['expense_payment_head_id'],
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
            ->route('expense-payment.index')
            ->with('success', 'Expense / payment added successfully.');
    }

    public function headsIndex(): View
    {
        return view('expense-payment.heads-index', [
            'heads' => ExpensePaymentHead::query()
                ->orderBy('order_number')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function headsCreate(): View
    {
        return view('expense-payment.heads-create');
    }

    public function headsStore(StoreExpensePaymentHeadRequest $request): RedirectResponse
    {
        ExpensePaymentHead::query()->create($request->validated());

        return redirect()
            ->route('expense-payment.heads.index')
            ->with('success', 'Expense / payment head added successfully.');
    }

    public function headsToggleStatus(ExpensePaymentHead $expensePaymentHead): RedirectResponse
    {
        $expensePaymentHead->update([
            'is_active' => ! $expensePaymentHead->is_active,
        ]);

        return redirect()
            ->route('expense-payment.heads.index')
            ->with('success', 'Expense / payment head status updated successfully.');
    }

    public function export(Request $request): Response
    {
        $user = $request->user();
        $canViewAll = $this->userCanViewAll($user);
        $filters = $this->validatedFilters($request, $canViewAll);

        $transactions = $this->buildQuery($filters, $user?->id, $canViewAll)->get();

        $filename = 'expense-payment-'.now()->format('Y-m-d-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () use ($transactions, $canViewAll) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, array_values(array_filter([
                'SL',
                'Date',
                $canViewAll ? 'Paid To' : null,
                'Expense / Payment Head',
                'Payment Method',
                'Notes',
                'Expense / Payment Amount',
            ], fn ($value) => $value !== null)));

            foreach ($transactions as $index => $transaction) {
                fputcsv($handle, array_values(array_filter([
                    $index + 1,
                    optional($transaction->donation_date)->format('d/m/Y'),
                    $canViewAll ? ($transaction->paidToUser?->name ?? $transaction->paid_to_non_user ?? '-') : null,
                    $transaction->expensePaymentHead?->name ?? '-',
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
            'expense_payment_head_id' => ['nullable', 'integer', 'exists:expense_payment_heads,id'],
            'paid_to' => ['nullable', 'string', 'max:255'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        return [
            'from_date' => $validated['from_date'] ?? '',
            'to_date' => $validated['to_date'] ?? '',
            'expense_payment_head_id' => (int) ($validated['expense_payment_head_id'] ?? 0),
            'paid_to' => $canViewAll ? trim((string) ($validated['paid_to'] ?? '')) : '',
            'search' => trim((string) ($validated['search'] ?? '')),
        ];
    }

    private function buildQuery(array $filters, ?int $userId, bool $canViewAll)
    {
        $query = Donation::query()
            ->with(['paidToUser:id,name', 'paymentMethod:id,name', 'expensePaymentHead:id,name'])
            ->where('donation_type', Donation::TYPE_EXPENSE)
            ->whereNotNull('expense_payment_head_id')
            ->where('status', 'approved')
            ->latest('donation_date')
            ->latest('id');

        if (! empty($filters['from_date'])) {
            $query->whereDate('donation_date', '>=', $filters['from_date']);
        }

        if (! empty($filters['to_date'])) {
            $query->whereDate('donation_date', '<=', $filters['to_date']);
        }

        if (! empty($filters['expense_payment_head_id'])) {
            $query->where('expense_payment_head_id', $filters['expense_payment_head_id']);
        }

        if (! empty($filters['paid_to'])) {
            if (str_starts_with($filters['paid_to'], 'donor:')) {
                $query->where('paid_to_user_id', (int) substr($filters['paid_to'], 6));
            }

            if (str_starts_with($filters['paid_to'], 'non-user:')) {
                $query->where('paid_to_non_user', substr($filters['paid_to'], 9));
            }
        }

        if (! $canViewAll) {
            $query->where(function ($builder) use ($userId) {
                $builder
                    ->where('paid_to_user_id', $userId)
                    ->orWhere('user_id', $userId);
            });
        }

        if ($filters['search'] !== '') {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('note', 'like', '%'.$search.'%')
                    ->orWhere('paid_to_non_user', 'like', '%'.$search.'%')
                    ->orWhereHas('paymentMethod', fn ($paymentMethodQuery) => $paymentMethodQuery->where('name', 'like', '%'.$search.'%'))
                    ->orWhereHas('expensePaymentHead', fn ($headQuery) => $headQuery->where('name', 'like', '%'.$search.'%'))
                    ->orWhereHas('paidToUser', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$search.'%'));
            });
        }

        return $query;
    }

    private function paidToUsers()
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
