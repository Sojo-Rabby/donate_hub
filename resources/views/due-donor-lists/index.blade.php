@extends(($isAdmin ?? false) ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Due Donor List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Due Donor List</span>
@endsection

@push('styles')
<style>
    .due-donor-person {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .due-donor-avatar {
        width: 44px;
        height: 44px;
        border-radius: 999px;
        object-fit: cover;
        border: 1px solid var(--border);
        background: color-mix(in srgb, var(--warning), white 84%);
        flex-shrink: 0;
    }

    .due-donor-avatar-fallback {
        width: 44px;
        height: 44px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: color-mix(in srgb, var(--warning), white 82%);
        color: color-mix(in srgb, var(--warning), black 35%);
        font-weight: 700;
        border: 1px solid color-mix(in srgb, var(--warning), white 60%);
        flex-shrink: 0;
    }

    .due-donor-person-meta {
        display: grid;
        gap: 0.2rem;
    }

    .due-donor-person-name {
        font-weight: 600;
        color: var(--foreground);
    }

    .due-donor-person-subtitle {
        font-size: 0.88rem;
        color: var(--muted-foreground);
    }

    .due-month-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        max-width: 320px;
    }

    .due-month-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.55rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--warning-foreground);
        background: color-mix(in srgb, var(--warning), white 18%);
        border: 1px solid color-mix(in srgb, var(--warning), white 48%);
    }

    .due-summary-note {
        color: var(--muted-foreground);
        font-size: 0.9rem;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Due Donor List</h1>
            <p class="page-description">View only donors with unpaid monthly subscriptions, including their due months and total due amount.</p>
        </div>
    </div>
</div>

<div class="stats-grid" style="margin-bottom: 1rem;">
    <div class="stat-card">
        <div class="stat-icon stat-icon-warning">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Donors With Due</div>
            <div class="stat-value">{{ number_format((int) ($summary['donor_count'] ?? 0)) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"></circle>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"></path>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Total Due Months</div>
            <div class="stat-value">{{ number_format((int) ($summary['total_due_months'] ?? 0)) }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-danger">
            <span class="currency-icon" aria-hidden="true">৳</span>
        </div>
        <div class="stat-content">
            <div class="stat-label">Total Due Amount</div>
            <div class="stat-value">Tk {{ number_format((float) ($summary['total_due_amount'] ?? 0), 2) }}</div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" action="{{ route('due-donor-lists.index') }}">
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
                        <option value="">All Due Donors</option>
                        <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="suspended" {{ ($filters['status'] ?? '') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>

                <div class="form-group" style="display:flex; gap:.75rem;">
                    <button type="submit" class="btn btn-primary">Find</button>
                    <a href="{{ route('due-donor-lists.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
            <p class="due-summary-note" style="margin-top: 0.75rem;">
                Only donors with at least one unpaid month are shown in this list.
            </p>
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
                    <th>Due Months</th>
                    <th>Total Due</th>
                    <th style="text-align:right;">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($donors as $donor)
                    <tr>
                        <td>
                            <div class="due-donor-person">
                                @if($donor->profile_photo_url)
                                    <img
                                        src="{{ $donor->profile_photo_url }}"
                                        alt="{{ $donor->name }}"
                                        class="due-donor-avatar"
                                    >
                                @else
                                    <span class="due-donor-avatar-fallback">
                                        {{ strtoupper(substr($donor->name, 0, 1)) }}
                                    </span>
                                @endif

                                <div class="due-donor-person-meta">
                                    <div class="due-donor-person-name">{{ $donor->name }}</div>
                                    <div class="due-donor-person-subtitle">ID #{{ $donor->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $donor->email }}</td>
                        <td>{{ $donor->phone_number ?: '-' }}</td>
                        <td>
                            @if($donor->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Suspended</span>
                            @endif
                        </td>
                        <td>Tk {{ number_format((float) $donor->monthly_subscription_amount, 2) }}</td>
                        <td>
                            <div class="due-month-badges">
                                @foreach($donor->due_months as $dueMonth)
                                    <span class="due-month-badge">{{ $dueMonth['label'] }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            <strong>Tk {{ number_format((float) $donor->due_total, 2) }}</strong>
                            <div class="due-donor-person-subtitle">{{ number_format((int) $donor->due_month_count) }} month(s)</div>
                        </td>
                        <td style="text-align:right;">
                            <a href="{{ route('due-donor-lists.show', $donor->user_model) }}" class="btn btn-secondary btn-sm">
                                Preview
                            </a>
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
            <h3 class="empty-state-title">No due donors found</h3>
            <p class="empty-state-description">Donors with unpaid monthly subscriptions will appear here.</p>
        </div>
    @endif
</div>
@endsection
