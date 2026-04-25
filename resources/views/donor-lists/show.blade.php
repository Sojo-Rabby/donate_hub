@extends('tyro-dashboard::layouts.admin')

@section('title', 'Donor Basic Information')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('donor-lists.index') }}">Donor List</a>
<span class="breadcrumb-separator">/</span>
<span>{{ $donor->name }}</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Donor Basic Information</h1>
            <p class="page-description">Preview the donor's full basic information.</p>
        </div>
        <a href="{{ route('donor-lists.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Donor List
        </a>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Basic Information</h3>
        </div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-input" value="{{ $donor->name }}" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Father's Name</label>
                    <input type="text" class="form-input" value="{{ $donor->father_name ?: '-' }}" readonly>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">SSC Batch (Year)</label>
                    <input type="text" class="form-input" value="{{ $donor->ssc_batch_year ?: '-' }}" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Occupation</label>
                    <input type="text" class="form-input" value="{{ $donor->occupation ?: '-' }}" readonly>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">School Name (SSC)</label>
                    <input type="text" class="form-input" value="{{ $donor->ssc_school_name ?: '-' }}" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">College Name (HSC)</label>
                    <input type="text" class="form-input" value="{{ $donor->hsc_college_name ?: '-' }}" readonly>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Present Address</label>
                    <textarea class="form-textarea" rows="3" readonly>{{ $donor->present_address ?: '-' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Permanent Address</label>
                    <textarea class="form-textarea" rows="3" readonly>{{ $donor->permanent_address ?: '-' }}</textarea>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-input" value="{{ $donor->email }}" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" class="form-input" value="{{ $donor->phone_number ?: '-' }}" readonly>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Monthly Subscription Amount (Tk)</label>
                    <input type="text" class="form-input" value="{{ $donor->monthly_subscription_amount !== null ? number_format((float) $donor->monthly_subscription_amount, 2) : '-' }}" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Basic Information Status</label>
                    <input type="text" class="form-input" value="{{ $donor->hasCompletedBasicInformation() ? 'Completed' : 'Incomplete' }}" readonly>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="card" style="margin-bottom: 1rem;">
            <div class="card-header">
                <h3 class="card-title">Donor Summary</h3>
            </div>
            <div class="card-body" style="display:grid; gap:1rem;">
                <div>
                    <div class="form-label">User ID</div>
                    <div>{{ $donor->id }}</div>
                </div>
                <div>
                    <div class="form-label">Joined At</div>
                    <div>{{ optional($donor->created_at)->format('d M, Y') ?: '-' }}</div>
                </div>
                <div>
                    <div class="form-label">Email Verification</div>
                    <div>{{ $donor->email_verified_at ? 'Verified' : 'Not Verified' }}</div>
                </div>
                <div>
                    <div class="form-label">Account Status</div>
                    <div>{{ $donor->isActive() ? 'Active' : 'Suspended' }}</div>
                </div>
                <div>
                    <div class="form-label">Information Completed At</div>
                    <div>{{ $donor->basic_information_completed_at?->format('d M, Y h:i A') ?: '-' }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Profile Photo</h3>
            </div>
            <div class="card-body" style="display:flex; align-items:center; gap:1rem;">
                @if($donor->profile_photo_url)
                    <img
                        src="{{ $donor->profile_photo_url }}"
                        alt="{{ $donor->name }}"
                        style="width:72px; height:72px; border-radius:50%; object-fit:cover; border:1px solid var(--border);"
                    >
                @endif
                <div>
                    <div style="font-weight:600;">{{ $donor->name }}</div>
                    <div style="color: var(--muted-foreground);">{{ $donor->email }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
