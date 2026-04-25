@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Loan Payments')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Loan Payments</span>
@endsection

@push('styles')
@include('loans._styles')
<style>
    .loan-payment-admin-actions {
        gap: 0.5rem;
    }

    .loan-payment-admin-btn {
        min-width: 42px;
        min-height: 42px;
        padding: 0.65rem;
        border-radius: 10px;
    }

    .loan-payment-admin-btn svg {
        width: 20px;
        height: 20px;
    }

    .action-btn-success {
        background-color: color-mix(in srgb, var(--success), transparent 88%);
        color: var(--success);
    }

    .action-btn-success:hover {
        background-color: color-mix(in srgb, var(--success), transparent 78%);
        color: var(--success);
    }

    .action-btn-warning {
        background-color: color-mix(in srgb, var(--warning), transparent 88%);
        color: #b45309;
    }

    .action-btn-warning:hover {
        background-color: color-mix(in srgb, var(--warning), transparent 78%);
        color: #92400e;
    }

    .loan-payment-total-row td {
        background-color: color-mix(in srgb, var(--primary), transparent 94%);
        font-weight: 600;
        border-top: 2px solid color-mix(in srgb, var(--primary), transparent 70%);
    }

    .transaction-status-filter {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .transaction-status-filter-label {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--foreground);
    }

    .transaction-status-options {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .transaction-status-option {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .transaction-status-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .transaction-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        border: 1px solid var(--border);
        background: var(--background);
        color: var(--foreground);
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .transaction-status-pill svg {
        width: 18px;
        height: 18px;
    }

    .transaction-status-pill:hover {
        border-color: var(--primary);
    }

    .transaction-status-pill.is-all {
        border-color: #6b7280;
        color: #ffffff;
        background: #6b7280;
    }

    .transaction-status-pill.is-approved {
        border-color: #16a34a;
        color: #15803d;
    }

    .transaction-status-pill.is-pending {
        border-color: #2563eb;
        color: #1d4ed8;
    }

    .transaction-status-pill.is-rejected {
        border-color: #ef4444;
        color: #dc2626;
    }

    .transaction-status-option input:checked + .transaction-status-pill.is-all {
        background: #6b7280;
        color: #ffffff;
        box-shadow: 0 10px 20px -14px rgba(107, 114, 128, 0.9);
    }

    .transaction-status-option input:checked + .transaction-status-pill.is-approved {
        background: color-mix(in srgb, #16a34a, white 92%);
        box-shadow: 0 10px 20px -14px rgba(22, 163, 74, 0.8);
    }

    .transaction-status-option input:checked + .transaction-status-pill.is-pending {
        background: color-mix(in srgb, #2563eb, white 90%);
        box-shadow: 0 10px 20px -14px rgba(37, 99, 235, 0.85);
    }

    .transaction-status-option input:checked + .transaction-status-pill.is-rejected {
        background: color-mix(in srgb, #ef4444, white 92%);
        box-shadow: 0 10px 20px -14px rgba(239, 68, 68, 0.8);
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Loan Payments</h1>
            <p class="page-description">
                {{ $isAdmin ? 'Review and manage submitted loan payment requests.' : 'Track your submitted loan payments and approval status.' }}
            </p>
        </div>
        @if(!$isAdmin)
            <button type="button" class="btn btn-primary" data-open-loan-modal>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12" />
                </svg>
                Make Payment
            </button>
        @endif
    </div>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" action="{{ route('loan-payments.index') }}" id="loan-payment-filter-form">
        <div class="card-body">
            <div class="transaction-status-filter" style="margin-bottom: 1.25rem;">
                <div class="transaction-status-filter-label">Filter by Payment Status</div>
                <div class="transaction-status-options">
                    <label class="transaction-status-option">
                        <input type="radio" name="status" value="all" {{ ($filters['status'] ?? '') === 'all' ? 'checked' : '' }}>
                        <span class="transaction-status-pill is-all">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            </svg>
                            All Payments
                        </span>
                    </label>

                    <label class="transaction-status-option">
                        <input type="radio" name="status" value="approved" {{ ($filters['status'] ?? '') === 'approved' ? 'checked' : '' }}>
                        <span class="transaction-status-pill is-approved">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"></path>
                            </svg>
                            Approved
                        </span>
                    </label>

                    <label class="transaction-status-option">
                        <input type="radio" name="status" value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'checked' : '' }}>
                        <span class="transaction-status-pill is-pending">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"></path>
                            </svg>
                            Pending
                        </span>
                    </label>

                    <label class="transaction-status-option">
                        <input type="radio" name="status" value="rejected" {{ ($filters['status'] ?? '') === 'rejected' ? 'checked' : '' }}>
                        <span class="transaction-status-pill is-rejected">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 9l-6 6"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 9l6 6"></path>
                            </svg>
                            Rejected
                        </span>
                    </label>
                </div>
            </div>

            <div class="form-row" style="align-items:end;">
                <div class="form-group">
                    <label for="from_date" class="form-label">From Date</label>
                    <input id="from_date" name="from_date" type="date" class="form-input" value="{{ $filters['from_date'] ?? '' }}">
                </div>

                <div class="form-group">
                    <label for="to_date" class="form-label">To Date</label>
                    <input id="to_date" name="to_date" type="date" class="form-input" value="{{ $filters['to_date'] ?? '' }}">
                </div>

                <div class="form-group">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" name="search" type="text" class="form-input" value="{{ $filters['search'] ?? '' }}" placeholder="Loan ID, transaction ID, account no, user, note">
                </div>

                <div class="form-group" style="display:flex; gap:.75rem;">
                    <button type="submit" class="btn btn-primary">Find</button>
                    <a href="{{ route('loan-payments.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="stats-grid" style="margin-bottom: 1rem;">
    <div class="stat-card">
        <div class="stat-icon stat-icon-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-10V6m0 12v-2m6-6a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Approved Recovered</div>
            <div class="stat-value">Tk {{ number_format((float) ($summary['approved_amount'] ?? 0), 2) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V9l-4-4H9z" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Pending Amount</div>
            <div class="stat-value">Tk {{ number_format((float) ($summary['pending_amount'] ?? 0), 2) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-warning">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86l-8.082 14A2 2 0 003.918 21h16.164a2 2 0 001.71-3.14l-8.082-14a2 2 0 00-3.42 0z" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Pending Approval</div>
            <div class="stat-value">{{ number_format((int) ($summary['pending_count'] ?? 0)) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V9l-4-4H9z" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Payment Count</div>
            <div class="stat-value">{{ number_format((int) ($summary['total_count'] ?? 0)) }}</div>
        </div>
    </div>
</div>

@if(!$isAdmin)
<div class="card" style="margin-bottom: 1rem;">
    <div class="card-header">
        <h3 class="card-title">Your Active Loans</h3>
        <button type="button" class="btn btn-secondary" data-open-loan-modal>Open Payment Form</button>
    </div>
    <div class="card-body">
        @forelse($loans as $loan)
            @php($pct = (float) $loan->loan_amount > 0 ? min(100, ((float) $loan->paid_amount / (float) $loan->loan_amount) * 100) : 0)
            <div style="padding:.85rem 0;border-bottom:1px solid var(--border);">
                <div style="display:flex;justify-content:space-between;gap:1rem;">
                    <strong>Loan #{{ $loan->id }}</strong>
                    <span>Tk {{ number_format((float) $loan->remaining_amount, 2) }} remaining</span>
                </div>
                <div class="loan-progress" style="margin-top:.65rem;"><div class="loan-progress-bar" style="width: {{ $pct }}%;"></div></div>
            </div>
        @empty
            <p class="empty-state-description">You have no active loans to pay.</p>
        @endforelse
    </div>
</div>
@endif

<div class="card">
    @if($payments->count())
        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    <th>User</th>
                    <th>Loan</th>
                    <th>Payment Date</th>
                    <th>Payment Method</th>
                    <th>Recipient Account No.</th>
                    <th>Transaction ID</th>
                    <th>Payment Amount</th>
                    <th>Status</th>
                    <th style="text-align:right;">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($payments as $payment)
                    <tr>
                        <td>{{ $payment->user?->name ?? $payment->loan?->user?->name ?? '-' }}</td>
                        <td><a href="{{ route('loans.show', $payment->loan_id) }}">Loan #{{ $payment->loan_id }}</a></td>
                        <td>{{ optional($payment->payment_date)->format('d M, Y') }}</td>
                        <td>{{ $payment->paymentMethod?->name ?? '-' }}</td>
                        <td>{{ $payment->recipient_account_no ?: '-' }}</td>
                        <td>{{ $payment->transaction_id ?: '-' }}</td>
                        <td><strong>Tk {{ number_format((float) $payment->payment_amount, 2) }}</strong></td>
                        <td>
                            @if($payment->status === 'approved')
                                <span class="badge badge-success">Approved</span>
                            @elseif($payment->status === 'rejected')
                                <span class="badge badge-danger">Rejected</span>
                            @else
                                <span class="badge badge-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons loan-payment-admin-actions" style="justify-content:flex-end;">
                                @if($isAdmin && $payment->status !== 'approved')
                                    <form id="approve-loan-payment-{{ $payment->id }}" method="POST" action="{{ route('loan-payments.approve', $payment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="button"
                                            class="action-btn action-btn-success loan-payment-admin-btn"
                                            title="Approve loan payment"
                                            onclick="event.preventDefault(); showConfirm('Approve Loan Payment', 'Approve this loan payment and update paid/remaining amounts?', { confirmText: 'Approve' }).then(confirmed => { if (confirmed) document.getElementById('approve-loan-payment-{{ $payment->id }}').submit(); })"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif

                                @if($isAdmin && $payment->status !== 'rejected')
                                    <form id="reject-loan-payment-{{ $payment->id }}" method="POST" action="{{ route('loan-payments.reject', $payment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="button"
                                            class="action-btn action-btn-warning loan-payment-admin-btn"
                                            title="Reject loan payment"
                                            onclick="event.preventDefault(); showConfirm('Reject Loan Payment', 'Reject this loan payment request?', { confirmText: 'Reject' }).then(confirmed => { if (confirmed) document.getElementById('reject-loan-payment-{{ $payment->id }}').submit(); })"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 6L6 18M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('loans.show', $payment->loan_id) }}" class="action-btn loan-payment-admin-btn" title="View loan details">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
                <tr class="loan-payment-total-row">
                    <td colspan="6">
                        Total
                        <span style="font-weight: 500; color: var(--muted-foreground);">
                            ({{ number_format($payments->total()) }} payment{{ $payments->total() === 1 ? '' : 's' }})
                        </span>
                    </td>
                    <td><strong>Tk {{ number_format((float) ($summary['table_amount'] ?? $payments->sum('payment_amount')), 2) }}</strong></td>
                    <td>-</td>
                    <td style="text-align:right;">-</td>
                </tr>
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="pagination">{{ $payments->links() }}</div>
        @endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">{{ $isAdmin ? 'No pending payments' : 'No payment requests' }}</h3>
            <p class="empty-state-description">{{ $isAdmin ? 'Pending loan payments will appear here.' : 'Submit a loan payment to start the approval flow.' }}</p>
            @if(!$isAdmin)
                <button type="button" class="btn btn-primary" data-open-loan-modal>Make Payment</button>
            @endif
        </div>
    @endif
</div>

@if(!$isAdmin)
<div class="loan-modal" id="loan-payment-modal" aria-hidden="true">
    <div class="loan-modal-card">
        <div class="loan-modal-head">
            <div>
                <h3 class="card-title">Submit Loan Payment</h3>
                <p class="page-description" style="margin:0;">Your payment will stay pending until admin approval.</p>
            </div>
            <button type="button" class="loan-modal-close" data-close-loan-modal>&times;</button>
        </div>
        <form method="POST" action="{{ route('loan-payments.store') }}">
            @csrf
            <div class="loan-modal-body">
                <div class="form-group">
                    <label for="loan_id" class="form-label">Select Loan</label>
                    <select id="loan_id" name="loan_id" class="form-select @error('loan_id') is-invalid @enderror" required>
                        <option value="">Select Loan</option>
                        @foreach($loans as $loan)
                            <option value="{{ $loan->id }}" data-remaining="{{ $loan->remaining_amount }}" {{ old('loan_id') == $loan->id ? 'selected' : '' }}>
                                Loan #{{ $loan->id }} - Remaining Tk {{ number_format((float) $loan->remaining_amount, 2) }}
                            </option>
                        @endforeach
                    </select>
                    @error('loan_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Remaining Amount</label>
                        <input id="loan_remaining_amount" class="form-input" readonly value="">
                    </div>
                    <div class="form-group">
                        <label for="payment_amount" class="form-label">Payment Amount</label>
                        <input id="payment_amount" name="payment_amount" type="number" min="1" step="0.01" class="form-input @error('payment_amount') is-invalid @enderror" value="{{ old('payment_amount') }}" required>
                        @error('payment_amount')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="payment_date" class="form-label">Payment Date</label>
                        <input id="payment_date" name="payment_date" type="date" class="form-input @error('payment_date') is-invalid @enderror" value="{{ old('payment_date', now()->toDateString()) }}" required>
                        @error('payment_date')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="payment_method_id" class="form-label">Payment Method</label>
                        <select id="payment_method_id" name="payment_method_id" class="form-select @error('payment_method_id') is-invalid @enderror" required>
                            <option value="">Select Method</option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method->id }}" data-account="{{ $method->number }}" data-is-cash="{{ $method->isCash() ? '1' : '0' }}" data-is-from-advance="{{ $method->isFromAdvance() ? '1' : '0' }}" {{ old('payment_method_id') == $method->id ? 'selected' : '' }}>{{ $method->name }}</option>
                            @endforeach
                        </select>
                        @error('payment_method_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Recipient Account No.</label>
                    <input id="recipient_account_no" class="form-input" readonly>
                </div>

                <div class="form-group" id="loan-transaction-id-group">
                    <label for="transaction_id" class="form-label">Transaction ID</label>
                    <input id="transaction_id" name="transaction_id" type="text" class="form-input @error('transaction_id') is-invalid @enderror" value="{{ old('transaction_id') }}">
                    @error('transaction_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="form-textarea">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div class="card-footer" style="display:flex;gap:.75rem;">
                <button class="btn btn-primary" type="submit">Submit</button>
                <button class="btn btn-secondary" type="button" data-close-loan-modal>Cancel</button>
            </div>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const loanPaymentFilterForm = document.getElementById('loan-payment-filter-form');
    const statusInputs = document.querySelectorAll('input[name="status"]');

    if (loanPaymentFilterForm && statusInputs.length) {
        statusInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                loanPaymentFilterForm.submit();
            });
        });
    }

    const modal = document.getElementById('loan-payment-modal');
    function refreshModalSelect2() {
        if (!modal || !window.jQuery || !window.jQuery.fn.select2) {
            return;
        }

        modal.querySelectorAll('select.form-select').forEach(function (select) {
            const $select = window.jQuery(select);

            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }

            $select.select2({
                width: '100%',
                dropdownParent: window.jQuery(modal),
                minimumResultsForSearch: 0,
                placeholder: select.querySelector('option[value=""]')?.textContent?.trim() || undefined
            });
        });
    }

    function openLoanModal() {
        if (!modal) return;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        refreshModalSelect2();
    }

    function closeLoanModal() {
        if (!modal) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-open-loan-modal]').forEach(button => button.addEventListener('click', openLoanModal));
    document.querySelectorAll('[data-close-loan-modal]').forEach(button => button.addEventListener('click', closeLoanModal));

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeLoanModal();
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal && modal.classList.contains('open')) {
            closeLoanModal();
        }
    });

    const loanSelect = document.getElementById('loan_id');
    const remainingInput = document.getElementById('loan_remaining_amount');
    const amountInput = document.getElementById('payment_amount');
    const methodSelect = document.getElementById('payment_method_id');
    const accountInput = document.getElementById('recipient_account_no');
    const transactionGroup = document.getElementById('loan-transaction-id-group');
    const transactionInput = document.getElementById('transaction_id');

    function syncLoan() {
        if (!loanSelect || !remainingInput || !amountInput) return;
        const option = loanSelect.options[loanSelect.selectedIndex];
        const remaining = Number((option && option.dataset.remaining) || 0);
        remainingInput.value = remaining ? 'Tk ' + remaining.toFixed(2) : '';
        amountInput.max = remaining || '';
    }

    function syncMethod() {
        if (!methodSelect || !accountInput || !transactionGroup || !transactionInput) return;
        const option = methodSelect.options[methodSelect.selectedIndex];
        const isOptional = option && (option.dataset.isCash === '1' || option.dataset.isFromAdvance === '1');
        accountInput.value = (option && option.dataset.account) || '';
        transactionGroup.style.display = isOptional ? 'none' : '';
        transactionInput.required = !isOptional;
        if (isOptional) transactionInput.value = '';
    }

    if (loanSelect) loanSelect.addEventListener('change', syncLoan);
    if (methodSelect) methodSelect.addEventListener('change', syncMethod);

    if (window.jQuery) {
        if (loanSelect) window.jQuery(loanSelect).on('change select2:select select2:clear', syncLoan);
        if (methodSelect) window.jQuery(methodSelect).on('change select2:select select2:clear', syncMethod);
    }
    syncLoan();
    syncMethod();
    @if($errors->any() && !$isAdmin)
        openLoanModal();
    @endif
});
</script>
@endpush
@endsection
