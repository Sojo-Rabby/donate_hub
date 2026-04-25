@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Loan Details')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Loan Details</span>
@endsection

@push('styles')
@include('loans._styles')
@endpush

@section('content')
@php($pct = (float) $loan->loan_amount > 0 ? min(100, ((float) $loan->paid_amount / (float) $loan->loan_amount) * 100) : 0)
<div class="loan-shell">
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Loan Details</h1>
                <p class="page-description">{{ $loan->user?->name }} | Last payment date: {{ optional($loan->last_payment_date)->format('d M, Y') }}</p>
            </div>
            <a href="{{ $isAdmin ? route('loans.index') : route('loan-history.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="loan-grid">
        <div class="loan-stat"><div class="loan-stat-label">Loan Taken</div><div class="loan-stat-value">Tk {{ number_format((float) $loan->loan_amount, 2) }}</div></div>
        <div class="loan-stat"><div class="loan-stat-label">Paid</div><div class="loan-stat-value">Tk {{ number_format((float) $loan->paid_amount, 2) }}</div></div>
        <div class="loan-stat"><div class="loan-stat-label">Remaining</div><div class="loan-stat-value">Tk {{ number_format((float) $loan->remaining_amount, 2) }}</div></div>
        <div class="loan-stat"><div class="loan-stat-label">Status</div><div class="loan-stat-value" style="font-size:1.2rem;">@include('loans._status', ['status' => $loan->status])</div></div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="loan-progress"><div class="loan-progress-bar" style="width: {{ $pct }}%;"></div></div>
            <p style="margin-top:.75rem;color:var(--muted-foreground);">{{ number_format($pct, 0) }}% repaid</p>
            @if($loan->notes)<p style="margin-top:1rem;">{{ $loan->notes }}</p>@endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Payment History</h3></div>
        @if($loan->payments->count())
            <div class="table-container">
                <table class="table">
                    <thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Transaction ID</th><th>Status</th><th>Approved By</th></tr></thead>
                    <tbody>
                    @foreach($loan->payments as $payment)
                        <tr>
                            <td>{{ optional($payment->payment_date)->format('d M, Y') }}</td>
                            <td>Tk {{ number_format((float) $payment->payment_amount, 2) }}</td>
                            <td>{{ $payment->paymentMethod?->name ?? '-' }}</td>
                            <td>{{ $payment->transaction_id ?: '-' }}</td>
                            <td>
                                @if($payment->status === 'approved')<span class="badge badge-success">Approved</span>
                                @elseif($payment->status === 'rejected')<span class="badge badge-danger">Rejected</span>
                                @else<span class="badge badge-warning">Pending</span>@endif
                            </td>
                            <td>{{ $payment->approver?->name ?? '-' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state"><p class="empty-state-description">No payments submitted for this loan yet.</p></div>
        @endif
    </div>
</div>
@endsection
