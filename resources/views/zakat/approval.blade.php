@extends('tyro-dashboard::layouts.admin')

@section('title', 'Zakat Approval')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Zakat Approval</span>
@endsection

@push('styles')
@include('zakat._styles')
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Zakat Approval</h1>
            <p class="page-description">Review submitted Zakat transactions before they are counted in Zakat summaries.</p>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" action="{{ route('zakat.approval') }}" id="zakat-approval-filter-form">
        <div class="card-body">
            <div class="zakat-status-filter" style="margin-bottom: 1.25rem;">
                <div class="zakat-status-filter-label">Filter by Zakat Status</div>
                <div class="zakat-status-options">
                    <label class="zakat-status-option">
                        <input type="radio" name="status" value="all" {{ ($filters['status'] ?? '') === 'all' ? 'checked' : '' }}>
                        <span class="zakat-status-pill is-all">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                            All Zakat
                        </span>
                    </label>

                    <label class="zakat-status-option">
                        <input type="radio" name="status" value="approved" {{ ($filters['status'] ?? '') === 'approved' ? 'checked' : '' }}>
                        <span class="zakat-status-pill is-approved">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"></path>
                            </svg>
                            Approved
                        </span>
                    </label>

                    <label class="zakat-status-option">
                        <input type="radio" name="status" value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'checked' : '' }}>
                        <span class="zakat-status-pill is-pending">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"></path>
                            </svg>
                            Pending
                        </span>
                    </label>

                    <label class="zakat-status-option">
                        <input type="radio" name="status" value="rejected" {{ ($filters['status'] ?? '') === 'rejected' ? 'checked' : '' }}>
                        <span class="zakat-status-pill is-rejected">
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
                    <label for="zakat_head_id" class="form-label">Zakat Head</label>
                    <select id="zakat_head_id" name="zakat_head_id" class="form-select">
                        <option value="0">All Heads</option>
                        @foreach($heads as $head)
                            <option value="{{ $head->id }}" {{ (int) ($filters['zakat_head_id'] ?? 0) === $head->id ? 'selected' : '' }}>{{ $head->head_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" name="search" type="text" class="form-input" value="{{ $filters['search'] ?? '' }}" placeholder="Donor, head, account no, transaction ID">
                </div>

                <div class="form-group" style="display:flex; gap:.75rem;">
                    <button type="submit" class="btn btn-primary">Find</button>
                    <a href="{{ route('zakat.approval') }}" class="btn btn-secondary">Reset</a>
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
            <div class="stat-label">Approved Zakat</div>
            <div class="stat-value">Tk {{ number_format((float) ($summary['approved_amount'] ?? 0), 2) }}</div>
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
        <div class="stat-icon stat-icon-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"></circle>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 9l-6 6M9 9l6 6"></path>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Rejected</div>
            <div class="stat-value">{{ number_format((int) ($summary['rejected_count'] ?? 0)) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V9l-4-4H9z" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Zakat Count</div>
            <div class="stat-value">{{ number_format((int) ($summary['total_count'] ?? 0)) }}</div>
        </div>
    </div>
</div>

<div class="card">
    @if($transactions->count())
        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    <th>Donor</th>
                    <th>Head</th>
                    <th>Date</th>
                    <th>Payment Method</th>
                    <th>Recipient Account No.</th>
                    <th>Transaction ID</th>
                    <th>Zakat Amount</th>
                    <th>Status</th>
                    <th style="text-align:right;">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        <td>
                            <strong>{{ $transaction->user?->name ?? '-' }}</strong>
                            <div style="font-size:.85rem; color:var(--muted-foreground);">{{ $transaction->user?->email ?? '-' }}</div>
                        </td>
                        <td>{{ $transaction->zakatHead?->head_name ?? '-' }}</td>
                        <td>{{ optional($transaction->created_at)->format('d M, Y') }}</td>
                        <td>{{ $transaction->payment_method }}</td>
                        <td>{{ $transaction->recipient_account_no ?: '-' }}</td>
                        <td>{{ $transaction->transaction_id ?: '-' }}</td>
                        <td><strong>Tk {{ number_format((float) $transaction->amount, 2) }}</strong></td>
                        <td>@include('zakat._status', ['status' => $transaction->status])</td>
                        <td>
                            <div class="action-buttons zakat-admin-actions" style="justify-content:flex-end;">
                                @if($transaction->status !== \App\Models\ZakatTransaction::STATUS_APPROVED)
                                    <form id="approve-zakat-{{ $transaction->id }}" method="POST" action="{{ route('zakat.approve', $transaction) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="button"
                                            class="action-btn zakat-action-success zakat-admin-btn"
                                            title="Approve Zakat"
                                            onclick="event.preventDefault(); showConfirm('Approve Zakat', 'Approve this Zakat transaction and count it in Zakat summaries?', { confirmText: 'Approve' }).then(confirmed => { if (confirmed) document.getElementById('approve-zakat-{{ $transaction->id }}').submit(); })"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif

                                @if($transaction->status !== \App\Models\ZakatTransaction::STATUS_REJECTED)
                                    <form id="reject-zakat-{{ $transaction->id }}" method="POST" action="{{ route('zakat.reject', $transaction) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="button"
                                            class="action-btn zakat-action-warning zakat-admin-btn"
                                            title="Reject Zakat"
                                            onclick="event.preventDefault(); showConfirm('Reject Zakat', 'Reject this Zakat transaction? Rejected Zakat will not be counted in summaries.', { confirmText: 'Reject' }).then(confirmed => { if (confirmed) document.getElementById('reject-zakat-{{ $transaction->id }}').submit(); })"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 6L6 18M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                <tr class="zakat-total-row">
                    <td colspan="6">
                        Total
                        <span style="font-weight: 500; color: var(--muted-foreground);">
                            ({{ number_format($tableTotals['count'] ?? 0) }} zakat transaction{{ ($tableTotals['count'] ?? 0) === 1 ? '' : 's' }})
                        </span>
                    </td>
                    <td><strong>Tk {{ number_format((float) ($tableTotals['amount'] ?? 0), 2) }}</strong></td>
                    <td>-</td>
                    <td style="text-align:right;">-</td>
                </tr>
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="pagination">{{ $transactions->links() }}</div>
        @endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No Zakat transactions found</h3>
            <p class="empty-state-description">Pending Zakat transactions will appear here for admin approval.</p>
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const approvalFilterForm = document.getElementById('zakat-approval-filter-form');
        const statusInputs = document.querySelectorAll('input[name="status"]');

        if (!approvalFilterForm || !statusInputs.length) {
            return;
        }

        statusInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                approvalFilterForm.submit();
            });
        });
    });
</script>
@endpush
@endsection
