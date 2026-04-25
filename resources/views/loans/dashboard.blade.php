@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Loan Dashboard')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Loan Dashboard</span>
@endsection

@push('styles')
@include('loans._styles')
@endpush

@section('content')
<div class="loan-shell">
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Loan Dashboard</h1>
                <p class="page-description">{{ $isAdmin ? 'Admin loan summary, recovery, due tracking, and pending payment queue.' : 'Your loan summary, due tracking, and pending repayment requests.' }}</p>
            </div>
            @if($isAdmin)
                <a href="{{ route('loans.create') }}" class="btn btn-primary">Give Loan</a>
            @else
                <a href="{{ route('loan-payments.index') }}" class="btn btn-primary">Make Payment</a>
            @endif
        </div>
    </div>

    <div class="loan-grid">
        @if($isAdmin)
            <div class="loan-stat"><div class="loan-stat-label">Current Closing Balance</div><div class="loan-stat-value">Tk {{ number_format((float) $closingBalance, 2) }}</div></div>
        @endif
        <div class="loan-stat"><div class="loan-stat-label">{{ $isAdmin ? 'Total Loan Given' : 'My Loan Taken' }}</div><div class="loan-stat-value">Tk {{ number_format($summary['total_given'], 2) }}</div></div>
        <div class="loan-stat"><div class="loan-stat-label">{{ $isAdmin ? 'Total Loan Recovered' : 'My Loan Paid' }}</div><div class="loan-stat-value">Tk {{ number_format($summary['total_recovered'], 2) }}</div></div>
        <div class="loan-stat"><div class="loan-stat-label">{{ $isAdmin ? 'Total Due Loan' : 'My Remaining Loan' }}</div><div class="loan-stat-value">Tk {{ number_format($summary['total_due'], 2) }}</div></div>
        <div class="loan-stat"><div class="loan-stat-label">Overdue Loans Count</div><div class="loan-stat-value">{{ number_format($summary['overdue_count']) }}</div></div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ $isAdmin ? 'Recent Loans' : 'My Recent Loans' }}</h3><a href="{{ $isAdmin ? route('loans.index') : route('loan-history.index') }}" class="btn btn-sm btn-secondary">View All</a></div>
            <div class="card-body">
                @forelse($recentLoans as $loan)
                    @php($pct = (float) $loan->loan_amount > 0 ? min(100, ((float) $loan->paid_amount / (float) $loan->loan_amount) * 100) : 0)
                    <div style="padding:.85rem 0; border-bottom:1px solid var(--border);">
                        <div style="display:flex; justify-content:space-between; gap:1rem;"><strong>{{ $isAdmin ? $loan->user?->name : 'Loan #'.$loan->id }}</strong>@include('loans._status', ['status' => $loan->status])</div>
                        <div style="margin:.65rem 0;" class="loan-progress"><div class="loan-progress-bar" style="width: {{ $pct }}%;"></div></div>
                        <div style="color:var(--muted-foreground); font-size:.9rem;">Tk {{ number_format((float) $loan->remaining_amount, 2) }} remaining of Tk {{ number_format((float) $loan->loan_amount, 2) }}</div>
                    </div>
                @empty
                    <p class="empty-state-description">No loans created yet.</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">Pending Loan Payments</h3><a href="{{ route('loan-payments.index') }}" class="btn btn-sm btn-secondary">Review</a></div>
            <div class="card-body">
                @forelse($pendingPayments as $payment)
                    <div style="display:flex; justify-content:space-between; gap:1rem; padding:.85rem 0; border-bottom:1px solid var(--border);">
                        <div><strong>{{ $payment->loan?->user?->name }}</strong><div style="color:var(--muted-foreground); font-size:.9rem;">{{ $payment->paymentMethod?->name ?? '-' }} | {{ optional($payment->payment_date)->format('d M, Y') }}</div></div>
                        <strong>Tk {{ number_format((float) $payment->payment_amount, 2) }}</strong>
                    </div>
                @empty
                    <p class="empty-state-description">No pending loan payments.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
