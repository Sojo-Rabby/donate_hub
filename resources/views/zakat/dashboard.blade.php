@extends(($isAdmin ?? false) ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Zakat Dashboard')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Zakat Dashboard</span>
@endsection

@push('styles')
@include('zakat._styles')
@endpush

@section('content')
<div class="zakat-shell">
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Zakat Dashboard</h1>
                <p class="page-description">
                    {{ ($isAdmin ?? false) ? 'Standalone Zakat collection summary. These amounts do not affect any other financial calculation.' : 'Your personal Zakat contribution summary and pending submissions.' }}
                </p>
            </div>
            @if($isAdmin ?? false)
            <a href="{{ route('zakat-heads.index') }}" class="btn btn-primary">Manage Heads</a>
            @else
            <a href="{{ route('zakat.create') }}" class="btn btn-primary">Give Zakat</a>
            @endif
        </div>
    </div>

    <div class="zakat-grid">
        <div class="zakat-stat"><div class="zakat-stat-label">{{ ($isAdmin ?? false) ? 'Total Zakat Collected' : 'Your Approved Zakat' }}</div><div class="zakat-stat-value">Tk {{ number_format((float) $summary['total_collected'], 2) }}</div></div>
        @if($isAdmin ?? false)
            <div class="zakat-stat"><div class="zakat-stat-label">Total Donors Contributed</div><div class="zakat-stat-value">{{ number_format((int) $summary['donor_count']) }}</div></div>
        @endif
        <div class="zakat-stat"><div class="zakat-stat-label">Pending Approvals</div><div class="zakat-stat-value">{{ number_format((int) $summary['pending_count']) }}</div></div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Head-wise Zakat Summary</h3>
                @if($isAdmin ?? false)
                    <a href="{{ route('zakat.report') }}" class="btn btn-sm btn-secondary">Report</a>
                @endif
            </div>
            <div class="card-body">
                @forelse($headSummaries as $head)
                    <div style="display:flex;justify-content:space-between;gap:1rem;padding:.85rem 0;border-bottom:1px solid var(--border);">
                        <div><strong>{{ $head->head_name }}</strong><div style="color:var(--muted-foreground);font-size:.9rem;">{{ ucfirst($head->status) }}</div></div>
                        <strong>Tk {{ number_format((float) ($head->approved_amount ?? 0), 2) }}</strong>
                    </div>
                @empty
                    <p class="empty-state-description">No Zakat heads found.</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ ($isAdmin ?? false) ? 'Pending Zakat Approvals' : 'Your Pending Zakat' }}</h3>
                @if($isAdmin ?? false)
                    <a href="{{ route('zakat.approval') }}" class="btn btn-sm btn-secondary">Review</a>
                @else
                    <a href="{{ route('zakat.history') }}" class="btn btn-sm btn-secondary">History</a>
                @endif
            </div>
            <div class="card-body">
                @forelse($pendingTransactions as $transaction)
                    <div style="display:flex;justify-content:space-between;gap:1rem;padding:.85rem 0;border-bottom:1px solid var(--border);">
                        <div><strong>{{ $transaction->user?->name }}</strong><div style="color:var(--muted-foreground);font-size:.9rem;">{{ $transaction->zakatHead?->head_name }}</div></div>
                        <strong>Tk {{ number_format((float) $transaction->amount, 2) }}</strong>
                    </div>
                @empty
                    <p class="empty-state-description">No pending Zakat transactions.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
