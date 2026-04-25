<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function __construct(private readonly LoanService $loanService)
    {
    }

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $this->loanService->isAdmin($user);
        $this->loanService->refreshOverdueLoans();

        if (! $isAdmin) {
            $userLoansQuery = Loan::query()->where('user_id', $user?->id);

            return view('loans.dashboard', [
                'summary' => [
                    'total_given' => (float) (clone $userLoansQuery)->sum('loan_amount'),
                    'total_recovered' => (float) (clone $userLoansQuery)->sum('paid_amount'),
                    'total_due' => (float) (clone $userLoansQuery)->where('remaining_amount', '>', 0)->sum('remaining_amount'),
                    'overdue_count' => (int) (clone $userLoansQuery)
                        ->where('status', Loan::STATUS_OVERDUE)
                        ->where('remaining_amount', '>', 0)
                        ->count(),
                ],
                'closingBalance' => null,
                'recentLoans' => (clone $userLoansQuery)->latest()->take(8)->get(),
                'pendingPayments' => LoanPayment::query()
                    ->with(['loan.user:id,name,email', 'paymentMethod:id,name'])
                    ->where('user_id', $user?->id)
                    ->where('status', LoanPayment::STATUS_PENDING)
                    ->latest()
                    ->take(8)
                    ->get(),
                'isAdmin' => false,
            ]);
        }

        return view('loans.dashboard', [
            'summary' => $this->loanService->summary(),
            'closingBalance' => $this->loanService->closingBalance(),
            'recentLoans' => Loan::query()->with('user:id,name,email')->latest()->take(8)->get(),
            'pendingPayments' => LoanPayment::query()
                ->with(['loan.user:id,name,email', 'paymentMethod:id,name'])
                ->where('status', LoanPayment::STATUS_PENDING)
                ->latest()
                ->take(8)
                ->get(),
            'isAdmin' => true,
        ]);
    }

    public function index(Request $request): View
    {
        $this->ensureAdmin($request);
        $this->loanService->refreshOverdueLoans();

        $status = $request->string('status')->toString();
        $search = trim((string) $request->string('search'));

        $loans = Loan::query()
            ->with(['user:id,name,email,phone_number', 'creator:id,name'])
            ->when(in_array($status, [Loan::STATUS_ACTIVE, Loan::STATUS_COMPLETED, Loan::STATUS_OVERDUE], true), fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('phone_number', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'filters' => ['status' => $status, 'search' => $search],
        ]);
    }

    public function due(Request $request): View
    {
        $this->ensureAdmin($request);
        $this->loanService->refreshOverdueLoans();

        return view('loans.due', [
            'loans' => Loan::query()
                ->with('user:id,name,email,phone_number')
                ->whereDate('last_payment_date', '<', now()->toDateString())
                ->where('remaining_amount', '>', 0)
                ->latest('last_payment_date')
                ->paginate(20),
        ]);
    }

    public function create(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('loans.create', [
            'users' => User::query()
                ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
                ->whereNotNull('basic_information_completed_at')
                ->when(Schema::hasColumn('users', 'suspended_at'), fn ($query) => $query->whereNull('suspended_at'))
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'phone_number', 'monthly_subscription_amount']),
            'closingBalance' => $this->loanService->closingBalance(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'loan_amount' => ['required', 'numeric', 'min:1'],
            'last_payment_date' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $loanReceiverExists = User::query()
            ->whereKey($validated['user_id'])
            ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
            ->whereNotNull('basic_information_completed_at')
            ->when(Schema::hasColumn('users', 'suspended_at'), fn ($query) => $query->whereNull('suspended_at'))
            ->exists();

        if (! $loanReceiverExists) {
            throw ValidationException::withMessages([
                'user_id' => 'Please select an active donor who has completed basic information.',
            ]);
        }

        $closingBalance = $this->loanService->closingBalance();
        $loanAmount = (float) $validated['loan_amount'];

        if ($loanAmount > $closingBalance) {
            throw ValidationException::withMessages([
                'loan_amount' => 'Loan amount cannot exceed the current closing balance.',
            ]);
        }

        Loan::query()->create([
            'user_id' => $validated['user_id'],
            'loan_amount' => $loanAmount,
            'paid_amount' => 0,
            'remaining_amount' => $loanAmount,
            'last_payment_date' => $validated['last_payment_date'],
            'status' => Loan::STATUS_ACTIVE,
            'notes' => $validated['notes'] ?? null,
            'created_by' => $request->user()?->id,
        ]);

        return redirect()->route('loans.index')->with('success', 'Loan created successfully.');
    }

    public function show(Request $request, Loan $loan): View
    {
        if (! $this->loanService->isAdmin($request->user()) && (int) $loan->user_id !== (int) $request->user()?->id) {
            abort(403);
        }

        $this->loanService->refreshLoanStatus($loan);

        return view('loans.show', [
            'loan' => $loan->load(['user:id,name,email,phone_number', 'creator:id,name', 'payments.paymentMethod:id,name', 'payments.approver:id,name']),
        ]);
    }

    public function payments(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $this->loanService->isAdmin($user);
        $this->loanService->refreshOverdueLoans();
        $fromDate = $request->string('from_date')->toString();
        $toDate = $request->string('to_date')->toString();
        $search = trim((string) $request->string('search'));
        $requestedStatus = trim((string) $request->string('status'));
        $status = in_array($requestedStatus, ['all', LoanPayment::STATUS_APPROVED, LoanPayment::STATUS_PENDING, LoanPayment::STATUS_REJECTED, ''], true)
            ? $requestedStatus
            : '';

        if ($isAdmin && $status === '') {
            $status = LoanPayment::STATUS_PENDING;
        }

        $basePaymentQuery = LoanPayment::query()
            ->with(['loan.user:id,name,email', 'user:id,name,email', 'paymentMethod:id,name', 'approver:id,name'])
            ->when(! $isAdmin, fn ($query) => $query->where('user_id', $user?->id));

        if ($fromDate) {
            $basePaymentQuery->whereDate('payment_date', '>=', $fromDate);
        }

        if ($toDate) {
            $basePaymentQuery->whereDate('payment_date', '<=', $toDate);
        }

        if ($search !== '') {
            $basePaymentQuery->where(function ($query) use ($search) {
                $query
                    ->where('transaction_id', 'like', '%'.$search.'%')
                    ->orWhere('recipient_account_no', 'like', '%'.$search.'%')
                    ->orWhere('notes', 'like', '%'.$search.'%')
                    ->when(is_numeric($search), fn ($numericQuery) => $numericQuery->orWhere('loan_id', (int) $search))
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$search.'%')->orWhere('email', 'like', '%'.$search.'%'))
                    ->orWhereHas('paymentMethod', fn ($methodQuery) => $methodQuery->where('name', 'like', '%'.$search.'%'));
            });
        }

        $paymentsQuery = clone $basePaymentQuery;

        if (in_array($status, [LoanPayment::STATUS_APPROVED, LoanPayment::STATUS_PENDING, LoanPayment::STATUS_REJECTED], true)) {
            $paymentsQuery->where('status', $status);
        }

        $summaryQuery = clone $basePaymentQuery;

        return view('loans.payments', [
            'payments' => $paymentsQuery
                ->latest()
                ->paginate(20)
                ->withQueryString(),
            'loans' => Loan::query()
                ->where('remaining_amount', '>', 0)
                ->where('status', '!=', Loan::STATUS_COMPLETED)
                ->when(! $isAdmin, fn ($query) => $query->where('user_id', $user?->id))
                ->with('user:id,name,email')
                ->orderBy('last_payment_date')
                ->get(),
            'paymentMethods' => PaymentMethod::query()->orderBy('order_number')->orderBy('id')->get(),
            'isAdmin' => $isAdmin,
            'filters' => [
                'from_date' => $fromDate,
                'to_date' => $toDate,
                'search' => $search,
                'status' => $status,
            ],
            'summary' => [
                'approved_amount' => (float) (clone $summaryQuery)->where('status', LoanPayment::STATUS_APPROVED)->sum('payment_amount'),
                'pending_amount' => (float) (clone $summaryQuery)->where('status', LoanPayment::STATUS_PENDING)->sum('payment_amount'),
                'pending_count' => (int) (clone $summaryQuery)->where('status', LoanPayment::STATUS_PENDING)->count(),
                'total_count' => (int) (clone $summaryQuery)->count(),
                'table_amount' => (float) (clone $paymentsQuery)->sum('payment_amount'),
            ],
        ]);
    }

    public function storePayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'loan_id' => ['required', 'integer', 'exists:loans,id'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'payment_amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'transaction_id' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $loan = Loan::query()->findOrFail($validated['loan_id']);
        $user = $request->user();

        if (! $this->loanService->isAdmin($user) && (int) $loan->user_id !== (int) $user?->id) {
            abort(403);
        }

        if ((float) $loan->remaining_amount <= 0) {
            throw ValidationException::withMessages(['loan_id' => 'This loan is already completed.']);
        }

        if ((float) $validated['payment_amount'] > (float) $loan->remaining_amount) {
            throw ValidationException::withMessages(['payment_amount' => 'Payment amount cannot exceed the remaining loan amount.']);
        }

        $paymentMethod = PaymentMethod::query()->findOrFail($validated['payment_method_id']);

        if ($paymentMethod->requiresTransactionId() && blank($validated['transaction_id'] ?? null)) {
            throw ValidationException::withMessages(['transaction_id' => 'Transaction ID is required for this payment method.']);
        }

        LoanPayment::query()->create([
            'loan_id' => $loan->id,
            'user_id' => $loan->user_id,
            'payment_method_id' => $paymentMethod->id,
            'payment_amount' => $validated['payment_amount'],
            'payment_date' => $validated['payment_date'],
            'recipient_account_no' => $paymentMethod->number,
            'transaction_id' => $paymentMethod->requiresTransactionId() ? ($validated['transaction_id'] ?? null) : null,
            'notes' => $validated['notes'] ?? null,
            'status' => LoanPayment::STATUS_PENDING,
        ]);

        return redirect()->route('loan-payments.index')->with('success', 'Loan payment submitted and waiting for admin approval.');
    }

    public function approvePayment(Request $request, LoanPayment $loanPayment): RedirectResponse
    {
        $this->ensureAdmin($request);
        $this->loanService->approvePayment($loanPayment, $request->user());

        return redirect()->route('loan-payments.index')->with('success', 'Loan payment approved successfully.');
    }

    public function rejectPayment(Request $request, LoanPayment $loanPayment): RedirectResponse
    {
        $this->ensureAdmin($request);

        if ($loanPayment->status !== LoanPayment::STATUS_APPROVED) {
            $loanPayment->update([
                'status' => LoanPayment::STATUS_REJECTED,
                'approved_by' => null,
                'approved_at' => null,
            ]);
        }

        return redirect()->route('loan-payments.index')->with('success', 'Loan payment rejected successfully.');
    }

    public function history(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $this->loanService->isAdmin($user);

        return view('loans.history', [
            'loans' => Loan::query()
                ->with(['user:id,name,email', 'payments' => fn ($query) => $query->latest()])
                ->when(! $isAdmin, fn ($query) => $query->where('user_id', $user?->id))
                ->latest()
                ->paginate(20),
            'isAdmin' => $isAdmin,
        ]);
    }

    private function ensureAdmin(Request $request): void
    {
        if (! $this->loanService->isAdmin($request->user())) {
            abort(403);
        }
    }
}
