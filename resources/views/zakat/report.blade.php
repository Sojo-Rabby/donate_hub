@extends('tyro-dashboard::layouts.admin')

@section('title', 'Zakat Report')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Zakat Report</span>
@endsection

@push('styles')
@include('zakat._styles')
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Zakat Report</h1>
            <p class="page-description">Filter standalone Zakat transactions by date range, head, donor, and status.</p>
        </div>
        <a href="{{ route('zakat.report', array_merge(request()->query(), ['export' => 'csv'])) }}" class="btn btn-primary">Export CSV</a>
    </div>
</div>

<div class="card" style="margin-bottom:1rem;">
    <form method="GET" action="{{ route('zakat.report') }}" class="card-body">
        <div class="form-row" style="align-items:end;">
            <div class="form-group"><label class="form-label" for="from_date">From Date</label><input id="from_date" name="from_date" type="date" class="form-input" value="{{ $filters['from_date'] }}"></div>
            <div class="form-group"><label class="form-label" for="to_date">To Date</label><input id="to_date" name="to_date" type="date" class="form-input" value="{{ $filters['to_date'] }}"></div>
            <div class="form-group">
                <label class="form-label" for="zakat_head_id">Zakat Head</label>
                <select id="zakat_head_id" name="zakat_head_id" class="form-select">
                    <option value="">All Heads</option>
                    @foreach($heads as $head)<option value="{{ $head->id }}" {{ (int) $filters['zakat_head_id'] === $head->id ? 'selected' : '' }}>{{ $head->head_name }}</option>@endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="donor_id">Donor</label>
                <select id="donor_id" name="donor_id" class="form-select">
                    <option value="">All Donors</option>
                    @foreach($donors as $donor)<option value="{{ $donor->id }}" {{ (int) $filters['donor_id'] === $donor->id ? 'selected' : '' }}>{{ $donor->name }}{{ $donor->email ? ' - '.$donor->email : '' }}</option>@endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="all" {{ $filters['status'] === 'all' ? 'selected' : '' }}>All</option>
                    <option value="approved" {{ $filters['status'] === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="pending" {{ $filters['status'] === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ $filters['status'] === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="form-group" style="display:flex;gap:.75rem;"><button class="btn btn-primary" type="submit">Filter</button><a href="{{ route('zakat.report') }}" class="btn btn-secondary">Reset</a></div>
        </div>
    </form>
</div>

<div class="card">
    @if($transactions->count())
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Date</th><th>Donor</th><th>Head</th><th>Payment Method</th><th>Transaction ID</th><th>Status</th><th>Amount</th></tr></thead>
                <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ optional($transaction->created_at)->format('d M, Y') }}</td>
                        <td>{{ $transaction->user?->name ?? '-' }}</td>
                        <td>{{ $transaction->zakatHead?->head_name ?? '-' }}</td>
                        <td>{{ $transaction->payment_method }}</td>
                        <td>{{ $transaction->transaction_id ?: '-' }}</td>
                        <td>@include('zakat._status', ['status' => $transaction->status])</td>
                        <td><strong>Tk {{ number_format((float) $transaction->amount, 2) }}</strong></td>
                    </tr>
                @endforeach
                <tr class="zakat-total-row"><td colspan="6">Total ({{ number_format($tableTotals['count']) }} transaction{{ $tableTotals['count'] === 1 ? '' : 's' }})</td><td><strong>Tk {{ number_format((float) $tableTotals['amount'], 2) }}</strong></td></tr>
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())<div class="pagination">{{ $transactions->links() }}</div>@endif
    @else
        <div class="empty-state"><h3 class="empty-state-title">No Zakat records found</h3><p class="empty-state-description">Try changing the report filters.</p></div>
    @endif
</div>
@endsection
