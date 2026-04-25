@extends('tyro-dashboard::layouts.admin')

@section('title', 'Donor List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Donor List</span>
@endsection

@section('content')
@push('styles')
<style>
    .donor-list-person {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .donor-list-avatar {
        width: 44px;
        height: 44px;
        border-radius: 999px;
        object-fit: cover;
        border: 1px solid var(--border);
        background: color-mix(in srgb, var(--primary), white 88%);
        flex-shrink: 0;
    }

    .donor-list-avatar-fallback {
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

    .donor-list-person-meta {
        display: grid;
        gap: 0.2rem;
    }

    .donor-list-person-name {
        font-weight: 600;
        color: var(--foreground);
    }

    .donor-list-person-subtitle {
        font-size: 0.88rem;
        color: var(--muted-foreground);
    }
</style>
@endpush

<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Donor List</h1>
            <p class="page-description">View all donors and preview their full basic information.</p>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" action="{{ route('donor-lists.index') }}">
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

                <div class="form-group">
                    <label for="basic_info_status" class="form-label">Basic Information</label>
                    <select id="basic_info_status" name="basic_info_status" class="form-select">
                        <option value="">All</option>
                        <option value="completed" {{ ($filters['basic_info_status'] ?? '') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="incomplete" {{ ($filters['basic_info_status'] ?? '') === 'incomplete' ? 'selected' : '' }}>Incomplete</option>
                    </select>
                </div>

                <div class="form-group" style="display:flex; gap:.75rem;">
                    <button type="submit" class="btn btn-primary">Find</button>
                    <a href="{{ route('donor-lists.index') }}" class="btn btn-secondary">Reset</a>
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
                    <th>Basic Information</th>
                    <th style="text-align:right;">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($donors as $donor)
                    <tr>
                        <td>
                            <div class="donor-list-person">
                                @if($donor->profile_photo_url)
                                    <img
                                        src="{{ $donor->profile_photo_url }}"
                                        alt="{{ $donor->name }}"
                                        class="donor-list-avatar"
                                    >
                                @else
                                    <span class="donor-list-avatar-fallback">
                                        {{ strtoupper(substr($donor->name, 0, 1)) }}
                                    </span>
                                @endif

                                <div class="donor-list-person-meta">
                                    <div class="donor-list-person-name">{{ $donor->name }}</div>
                                    <div class="donor-list-person-subtitle">ID #{{ $donor->id }}</div>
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
                        <td>
                            @if($donor->hasCompletedBasicInformation())
                                <span class="badge badge-success">Completed</span>
                            @else
                                <span class="badge badge-warning">Incomplete</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <a href="{{ route('donor-lists.show', $donor) }}" class="btn btn-secondary btn-sm">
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
            <h3 class="empty-state-title">No donors found</h3>
            <p class="empty-state-description">Donor accounts will appear here once they are created.</p>
        </div>
    @endif
</div>
@endsection
