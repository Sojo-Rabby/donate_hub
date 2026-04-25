@extends('tyro-dashboard::layouts.admin')

@section('title', 'Loan List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Loan List</span>
@endsection

@push('styles')
@include('loans._styles')
@endpush

@section('content')
<div class="loan-shell">
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Loan List</h1>
                <p class="page-description">Track all loans with repayment progress and automatic status.</p>
            </div>
            <a href="{{ route('loans.create') }}" class="btn btn-primary">Give Loan</a>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('loans.index') }}" class="card-body loan-filter">
            <div class="form-group" style="margin-bottom:0;">
                <label for="search" class="form-label">Search</label>
                <input id="search" name="search" type="text" class="form-input" value="{{ $filters['search'] ?? '' }}" placeholder="User name, email, phone">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="completed" {{ ($filters['status'] ?? '') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="overdue" {{ ($filters['status'] ?? '') === 'overdue' ? 'selected' : '' }}>Overdue</option>
                </select>
            </div>
            <div style="display:flex; gap:.75rem;">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a class="btn btn-secondary" href="{{ route('loans.index') }}">Reset</a>
            </div>
        </form>
    </div>

    <div class="card">
        @if($loans->count())
            <div class="table-container">
                <table class="table">
                    <thead>
                    <tr>
                        <th>User</th>
                        <th>Loan Amount</th>
                        <th>Paid</th>
                        <th>Remaining</th>
                        <th>Progress</th>
                        <th>Last Date</th>
                        <th>Status</th>
                        <th style="text-align:right;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($loans as $loan)
                        @php($pct = (float) $loan->loan_amount > 0 ? min(100, ((float) $loan->paid_amount / (float) $loan->loan_amount) * 100) : 0)
                        <tr>
                            <td><strong>{{ $loan->user?->name ?? '-' }}</strong><br><span style="color:var(--muted-foreground); font-size:.88rem;">{{ $loan->user?->email ?? '-' }}</span></td>
                            <td>Tk {{ number_format((float) $loan->loan_amount, 2) }}</td>
                            <td>Tk {{ number_format((float) $loan->paid_amount, 2) }}</td>
                            <td><strong>Tk {{ number_format((float) $loan->remaining_amount, 2) }}</strong></td>
                            <td style="min-width:140px;"><div class="loan-progress"><div class="loan-progress-bar" style="width: {{ $pct }}%;"></div></div><span style="font-size:.82rem;color:var(--muted-foreground);">{{ number_format($pct, 0) }}%</span></td>
                            <td>{{ optional($loan->last_payment_date)->format('d M, Y') }}</td>
                            <td>@include('loans._status', ['status' => $loan->status])</td>
                            <td style="text-align:right;"><a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-secondary">View Details</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if($loans->hasPages())<div class="pagination">{{ $loans->links() }}</div>@endif
        @else
            <div class="empty-state">
                <h3 class="empty-state-title">No loans found</h3>
                <p class="empty-state-description">Loan records will appear here after admin creates them.</p>
                <a href="{{ route('loans.create') }}" class="btn btn-primary">Give Loan</a>
            </div>
        @endif
    </div>
</div>
@endsection
