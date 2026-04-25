@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Reports')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Reports</span>
@endsection

@push('styles')
<style>
    .reports-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .report-card {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        min-height: 180px;
    }

    .report-card-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: color-mix(in srgb, var(--primary), transparent 90%);
        color: var(--primary);
    }

    .report-card-icon svg {
        width: 22px;
        height: 22px;
    }

    .report-card-title {
        font-size: 1rem;
        font-weight: 700;
        margin: 0;
    }

    .report-card-description {
        color: var(--muted-foreground);
        font-size: 0.9rem;
        line-height: 1.5;
        margin: 0;
    }

    .report-card-action {
        margin-top: auto;
    }

    @media (max-width: 1100px) {
        .reports-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 680px) {
        .reports-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Reports</h1>
            <p class="page-description">Open the reports and summaries available to your assigned role.</p>
        </div>
    </div>
</div>

@if($reportLinks->isNotEmpty())
    <div class="reports-grid">
        @foreach($reportLinks as $report)
            <div class="card report-card">
                <div class="card-body report-card">
                    <div class="report-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5a2 2 0 0 1 2-2h9l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 14h8" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 18h5" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="report-card-title">{{ $report['title'] }}</h2>
                        <p class="report-card-description">{{ $report['description'] }}</p>
                    </div>
                    <div class="report-card-action">
                        <a href="{{ $report['url'] }}" class="btn btn-primary">Open Report</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <h3 class="empty-state-title">No reports available</h3>
        <p class="empty-state-description">Your role has access to the Reports menu, but no report modules are currently assigned to it.</p>
    </div>
@endif
@endsection
