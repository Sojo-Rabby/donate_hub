@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Special Transaction List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Special Transaction</span>
@endsection

@push('styles')
<style>
    .transaction-admin-actions {
        gap: 0.5rem;
    }

    .transaction-admin-btn {
        min-width: 42px;
        min-height: 42px;
        padding: 0.65rem;
        border-radius: 10px;
    }

    .transaction-admin-btn svg {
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

    .transaction-total-row td {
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
            <h1 class="page-title">Special Transaction List</h1>
            <p class="page-description">
                {{ $canViewAll ? 'Review and manage all submitted special transactions.' : 'Track your submitted special transactions and approval status.' }}
            </p>
        </div>
        <a href="{{ route('special-transactions.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12" />
            </svg>
            Add Transaction
        </a>
    </div>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" action="{{ route('special-transactions.index') }}" id="special-transaction-filter-form">
        <div class="card-body">
            <div class="transaction-status-filter" style="margin-bottom: 1.25rem;">
                <div class="transaction-status-filter-label">Filter by Transaction Status</div>
                <div class="transaction-status-options">
                    <label class="transaction-status-option">
                        <input type="radio" name="status" value="all" {{ ($filters['status'] ?? '') === 'all' ? 'checked' : '' }}>
                        <span class="transaction-status-pill is-all">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            All Transactions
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
                    <input id="from_date" name="from_date" type="date" class="form-input" value="{{ $filters['from_date'] }}">
                </div>

                <div class="form-group">
                    <label for="to_date" class="form-label">To Date</label>
                    <input id="to_date" name="to_date" type="date" class="form-input" value="{{ $filters['to_date'] }}">
                </div>

                <div class="form-group">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" name="search" type="text" class="form-input" value="{{ $filters['search'] }}" placeholder="Head, transaction ID, account no, note">
                </div>

                <div class="form-group" style="display:flex; gap:.75rem;">
                    <button type="submit" class="btn btn-primary">Find</button>
                    <a href="{{ route('special-transactions.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="stats-grid" style="margin-bottom: 1rem;">
    <div class="stat-card">
        <div class="stat-icon stat-icon-success">
            <span class="currency-icon" aria-hidden="true">৳</span>
        </div>
        <div class="stat-content">
            <div class="stat-label">Total Special Transaction</div>
            <div class="stat-value">Tk {{ number_format($summary['total_amount'], 2) }}</div>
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
            <div class="stat-value">{{ number_format($summary['pending_count']) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h8" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16h5" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Transaction Count</div>
            <div class="stat-value">{{ number_format($summary['total_transactions']) }}</div>
        </div>
    </div>
</div>

<div class="card">
    @if($transactions->count())
        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    @if($canViewAll)
                        <th>Donor</th>
                    @endif
                    <th>Head</th>
                    <th>Date</th>
                    <th>Payment Method</th>
                    <th>Recipient Account No.</th>
                    <th>Transaction ID</th>
                    <th>Amount</th>
                    <th>Notes</th>
                    <th>Status</th>
                    <th style="text-align:right;">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        @if($canViewAll)
                            <td>{{ $transaction->user?->name ?? '-' }}</td>
                        @endif
                        <td>{{ $transaction->specialTransactionHead?->name ?? '-' }}</td>
                        <td>{{ optional($transaction->donation_date)->format('d M, Y') }}</td>
                        <td>{{ $transaction->paymentMethod?->name ?? '-' }}</td>
                        <td>{{ $transaction->recipient_account_no ?: '-' }}</td>
                        <td>{{ $transaction->transaction_id ?: '-' }}</td>
                        <td><strong>Tk {{ number_format((float) $transaction->amount, 2) }}</strong></td>
                        <td>{{ $transaction->note ?: '-' }}</td>
                        <td>
                            @if($transaction->status === 'approved')
                                <span class="badge badge-success">Approved</span>
                            @elseif($transaction->status === 'rejected')
                                <span class="badge badge-danger">Rejected</span>
                            @else
                                <span class="badge badge-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons transaction-admin-actions" style="justify-content:flex-end;">
                                @if($canViewAll && $transaction->status !== 'approved')
                                    <form action="{{ route('special-transactions.approve', $transaction) }}" method="POST" id="approve-special-transaction-{{ $transaction->id }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="button"
                                            class="action-btn action-btn-success transaction-admin-btn"
                                            title="Approve transaction"
                                            onclick="event.preventDefault(); showConfirm('Approve Special Transaction', 'Are you sure you want to approve this special transaction? Please double-check the payment details before continuing.', { confirmText: 'Approve' }).then(confirmed => { if(confirmed) document.getElementById('approve-special-transaction-{{ $transaction->id }}').submit(); })"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif

                                @if($canViewAll && $transaction->status !== 'rejected')
                                    <form action="{{ route('special-transactions.reject', $transaction) }}" method="POST" id="reject-special-transaction-{{ $transaction->id }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="button"
                                            class="action-btn action-btn-warning transaction-admin-btn"
                                            title="Reject transaction"
                                            onclick="event.preventDefault(); showConfirm('Reject Special Transaction', 'Are you sure you want to mark this special transaction as not approved? Please review the payment details before continuing.', { confirmText: 'Reject' }).then(confirmed => { if(confirmed) document.getElementById('reject-special-transaction-{{ $transaction->id }}').submit(); })"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 6L6 18M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('special-transactions.destroy', $transaction) }}" method="POST" id="delete-special-transaction-{{ $transaction->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="action-btn action-btn-danger transaction-admin-btn" onclick="event.preventDefault(); showDanger('Delete Special Transaction', 'Are you sure you want to delete this special transaction?').then(confirmed => { if(confirmed) document.getElementById('delete-special-transaction-{{ $transaction->id }}').submit(); })">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                <tr class="transaction-total-row">
                    <td colspan="{{ $canViewAll ? 6 : 5 }}">
                        Total
                        <span style="font-weight: 500; color: var(--muted-foreground);">
                            ({{ number_format($tableTotals['count'] ?? 0) }} transaction{{ ($tableTotals['count'] ?? 0) === 1 ? '' : 's' }})
                        </span>
                    </td>
                    <td><strong>Tk {{ number_format((float) ($tableTotals['amount'] ?? 0), 2) }}</strong></td>
                    <td>-</td>
                    <td>-</td>
                    <td style="text-align:right;">-</td>
                </tr>
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="pagination">
                {{ $transactions->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No special transaction records found</h3>
            <p class="empty-state-description">Start by adding your first special transaction.</p>
            <a href="{{ route('special-transactions.create') }}" class="btn btn-primary">Add Transaction</a>
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const transactionFilterForm = document.getElementById('special-transaction-filter-form');
        const statusInputs = document.querySelectorAll('input[name="status"]');

        if (!transactionFilterForm || !statusInputs.length) {
            return;
        }

        statusInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                transactionFilterForm.submit();
            });
        });
    });
</script>
@endpush
@endsection
