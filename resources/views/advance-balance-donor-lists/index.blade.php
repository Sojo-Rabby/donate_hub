@extends('tyro-dashboard::layouts.admin')

@section('title', 'Advance Balance Donor List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Advance Balance Donor List</span>
@endsection

@push('styles')
<style>
    .advance-donor-person {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .advance-donor-avatar {
        width: 44px;
        height: 44px;
        border-radius: 999px;
        object-fit: cover;
        border: 1px solid var(--border);
        background: color-mix(in srgb, var(--primary), white 88%);
        flex-shrink: 0;
    }

    .advance-donor-avatar-fallback {
        width: 44px;
        height: 44px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: color-mix(in srgb, var(--primary), white 82%);
        color: var(--primary);
        font-weight: 700;
        border: 1px solid color-mix(in srgb, var(--primary), white 65%);
        flex-shrink: 0;
    }

    .advance-donor-meta {
        display: grid;
        gap: 0.2rem;
    }

    .advance-donor-name {
        font-weight: 600;
        color: var(--foreground);
    }

    .advance-donor-subtitle {
        font-size: 0.88rem;
        color: var(--muted-foreground);
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Advance Balance Donor List</h1>
            <p class="page-description">View donors who currently have approved advance balance available.</p>
        </div>
    </div>
</div>

<div class="stats-grid" style="margin-bottom: 1rem;">
    <div class="stat-card">
        <div class="stat-icon stat-icon-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Donor Count</div>
            <div class="stat-value">{{ number_format((int) ($summary['donor_count'] ?? 0)) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-success">
            <span class="currency-icon" aria-hidden="true">৳</span>
        </div>
        <div class="stat-content">
            <div class="stat-label">Visible Page Balance</div>
            <div class="stat-value">Tk {{ number_format((float) ($summary['total_advance_balance'] ?? 0), 2) }}</div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" action="{{ route('advance-balance-donor-lists.index') }}">
        <div class="card-body">
            <div class="form-row" style="align-items:end;">
                <div class="form-group">
                    <label for="search" class="form-label">Search Donor</label>
                    <input
                        id="search"
                        name="search"
                        type="text"
                        class="form-input"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Name, email, phone, father name"
                    >
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">Account Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All Donors</option>
                        <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="suspended" {{ ($filters['status'] ?? '') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>

                <div class="form-group" style="display:flex; gap:.75rem;">
                    <button type="submit" class="btn btn-primary">Find</button>
                    <a href="{{ route('advance-balance-donor-lists.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="card">
    @if($donors->count())
        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    <th>Donor</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Monthly Subscription</th>
                    <th>Current Advance Balance</th>
                    <th style="text-align:right;">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($donors as $donor)
                    <tr>
                        <td>
                            <div class="advance-donor-person">
                                @if($donor->profile_photo_url)
                                    <img src="{{ $donor->profile_photo_url }}" alt="{{ $donor->name }}" class="advance-donor-avatar">
                                @else
                                    <span class="advance-donor-avatar-fallback">{{ strtoupper(substr($donor->name, 0, 1)) }}</span>
                                @endif

                                <div class="advance-donor-meta">
                                    <div class="advance-donor-name">{{ $donor->name }}</div>
                                    <div class="advance-donor-subtitle">ID #{{ $donor->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $donor->email }}</td>
                        <td>{{ $donor->phone_number ?: '-' }}</td>
                        <td>
                            @if($donor->isActive())
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Suspended</span>
                            @endif
                        </td>
                        <td>
                            @if($donor->monthly_subscription_amount !== null)
                                Tk {{ number_format((float) $donor->monthly_subscription_amount, 2) }}
                            @else
                                -
                            @endif
                        </td>
                        <td><strong>Tk {{ number_format((float) $donor->current_advance_balance, 2) }}</strong></td>
                        <td style="text-align:right;">
                            <a href="{{ route('donor-lists.show', $donor) }}" class="btn btn-secondary btn-sm">Preview</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @if($donors->hasPages())
            <div class="pagination">
                {{ $donors->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No donors with advance balance found</h3>
            <p class="empty-state-description">Donors with approved remaining advance balance will appear here.</p>
        </div>
    @endif
</div>
@endsection
