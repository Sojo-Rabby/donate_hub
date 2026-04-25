@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'User Loan History')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>User Loan History</span>
@endsection

@push('styles')
@include('loans._styles')
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">User Loan History</h1>
            <p class="page-description">{{ $isAdmin ? 'Review loan history across users.' : 'Your loan taken, payments made, remaining amount, and last date.' }}</p>
        </div>
        <a href="{{ route('loan-payments.index') }}" class="btn btn-primary">Loan Payments</a>
    </div>
</div>

<div class="card">
    @if($loans->count())
        <div class="table-container">
            <table class="table">
                <thead><tr>@if($isAdmin)<th>User</th>@endif<th>Loan Taken</th><th>Payments Made</th><th>Remaining</th><th>Last Date</th><th>Progress</th><th>Status</th><th style="text-align:right;">Details</th></tr></thead>
                <tbody>
                @foreach($loans as $loan)
                    @php($pct = (float) $loan->loan_amount > 0 ? min(100, ((float) $loan->paid_amount / (float) $loan->loan_amount) * 100) : 0)
                    <tr>
                        @if($isAdmin)<td>{{ $loan->user?->name ?? '-' }}</td>@endif
                        <td>Tk {{ number_format((float) $loan->loan_amount, 2) }}</td>
                        <td>Tk {{ number_format((float) $loan->payments->where('status', 'approved')->sum('payment_amount'), 2) }}</td>
                        <td><strong>Tk {{ number_format((float) $loan->remaining_amount, 2) }}</strong></td>
                        <td>{{ optional($loan->last_payment_date)->format('d M, Y') }}</td>
                        <td style="min-width:140px;"><div class="loan-progress"><div class="loan-progress-bar" style="width: {{ $pct }}%;"></div></div></td>
                        <td>@include('loans._status', ['status' => $loan->status])</td>
                        <td style="text-align:right;"><a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-secondary">View</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if($loans->hasPages())<div class="pagination">{{ $loans->links() }}</div>@endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No loan history</h3>
            <p class="empty-state-description">Loan history will appear here once a loan is created.</p>
        </div>
    @endif
</div>
@endsection
