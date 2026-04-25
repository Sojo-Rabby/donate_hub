@extends('tyro-dashboard::layouts.user')

@section('title', 'Memorendum')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Memorendum</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Memorendum</h1>
            <p class="page-description">Read the latest memorendum shared for donors.</p>
        </div>
    </div>
</div>

<div class="card">
    @if(empty($hasAppSettingsTable))
        <div class="card-body">
            <div style="padding:.875rem 1rem; border:1px solid #f5c2c7; background:#fff3cd; color:#664d03; border-radius:.5rem;">
                <strong>Setup required:</strong> app settings migration is not run yet, so no memorendum is available.
            </div>
        </div>
    @elseif(blank($memorendum))
        <div class="card-body">
            <p style="margin:0; color: var(--muted-foreground);">No memorendum has been published yet.</p>
        </div>
    @else
        <div class="card-body">
            {!! $memorendum !!}
        </div>
    @endif
</div>
@endsection
