@extends('tyro-dashboard::layouts.admin')

@section('title', 'Due Loan List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Due Loan List</span>
@endsection

@push('styles')
@include('loans._styles')
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Due Loan List</h1>
            <p class="page-description">Loans appear here when the last payment date has passed and an amount remains unpaid.</p>
        </div>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">All Loans</a>
    </div>
</div>

<div class="card">
    @if($loans->count())
        <div class="table-container">
            <table class="table">
                <thead><tr><th>User</th><th>Loan Amount</th><th>Paid</th><th>Due</th><th>Last Date</th><th>Status</th><th style="text-align:right;">Action</th></tr></thead>
                <tbody>
                @foreach($loans as $loan)
                    <tr>
                        <td><strong>{{ $loan->user?->name }}</strong><br><span style="color:var(--muted-foreground); font-size:.88rem;">{{ $loan->user?->phone_number ?: $loan->user?->email }}</span></td>
                        <td>Tk {{ number_format((float) $loan->loan_amount, 2) }}</td>
                        <td>Tk {{ number_format((float) $loan->paid_amount, 2) }}</td>
                        <td><strong>Tk {{ number_format((float) $loan->remaining_amount, 2) }}</strong></td>
                        <td>{{ optional($loan->last_payment_date)->format('d M, Y') }}</td>
                        <td><span class="badge badge-danger">Overdue</span></td>
                        <td style="text-align:right;"><a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-secondary">View Details</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if($loans->hasPages())<div class="pagination">{{ $loans->links() }}</div>@endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No due loans</h3>
            <p class="empty-state-description">Overdue unpaid loans will appear here automatically.</p>
        </div>
    @endif
</div>
@endsection
