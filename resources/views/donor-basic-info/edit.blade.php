@extends('tyro-dashboard::layouts.user')

@section('title', 'Basic Information')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Basic Information</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Basic Information</h1>
            <p class="page-description">Complete your donor profile and manage your account settings.</p>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Basic Information</h3>
        </div>
        <form action="{{ route('donor-basic-info.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" name="name" class="form-input @error('name') is-invalid @enderror" value="{{ old('name', $donor->name) }}" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="father_name" class="form-label">Father's Name</label>
                        <input type="text" id="father_name" name="father_name" class="form-input @error('father_name') is-invalid @enderror" value="{{ old('father_name', $donor->father_name) }}" placeholder="Input Father's Name" required>
                        @error('father_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="ssc_batch_year" class="form-label">SSC Batch (year)</label>
                        <input type="number" id="ssc_batch_year" name="ssc_batch_year" class="form-input @error('ssc_batch_year') is-invalid @enderror" value="{{ old('ssc_batch_year', $donor->ssc_batch_year) }}" placeholder="Input SSC Batch (year)" required>
                        @error('ssc_batch_year')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="occupation" class="form-label">Occupation</label>
                        <input type="text" id="occupation" name="occupation" class="form-input @error('occupation') is-invalid @enderror" value="{{ old('occupation', $donor->occupation) }}" placeholder="Input Occupation" required>
                        @error('occupation')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="ssc_school_name" class="form-label">School Name (SSC)</label>
                        <input type="text" id="ssc_school_name" name="ssc_school_name" class="form-input @error('ssc_school_name') is-invalid @enderror" value="{{ old('ssc_school_name', $donor->ssc_school_name) }}" placeholder="Input SSC" required>
                        @error('ssc_school_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="hsc_college_name" class="form-label">College Name (HSC)</label>
                        <input type="text" id="hsc_college_name" name="hsc_college_name" class="form-input @error('hsc_college_name') is-invalid @enderror" value="{{ old('hsc_college_name', $donor->hsc_college_name) }}" placeholder="Input HSC" required>
                        @error('hsc_college_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="present_address" class="form-label">Present Address</label>
                        <input type="text" id="present_address" name="present_address" class="form-input @error('present_address') is-invalid @enderror" value="{{ old('present_address', $donor->present_address) }}" placeholder="Input Present Address" required>
                        @error('present_address')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="permanent_address" class="form-label">Permanent Address</label>
                        <input type="text" id="permanent_address" name="permanent_address" class="form-input @error('permanent_address') is-invalid @enderror" value="{{ old('permanent_address', $donor->permanent_address) }}" placeholder="Input Permanent Address" required>
                        @error('permanent_address')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-input @error('email') is-invalid @enderror" value="{{ old('email', $donor->email) }}" placeholder="Input Email" required>
                        @error('email')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        @if($donor->email_verified_at)
                            <span class="form-hint" style="color: var(--success);">
                                <svg style="width: 14px; height: 14px; display: inline-block; vertical-align: middle; margin-right: 4px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Email verified on {{ $donor->email_verified_at->format('M d, Y') }}
                            </span>
                        @else
                            <span class="form-hint" style="color: var(--warning);">Email not verified</span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <input type="text" id="phone_number" name="phone_number" class="form-input @error('phone_number') is-invalid @enderror" value="{{ old('phone_number', $donor->phone_number) }}" placeholder="Input Phone Number" required>
                        @error('phone_number')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="monthly_subscription_amount" class="form-label">Monthly Subscription Amount(Tk)</label>
                        <input type="number" step="0.01" min="0" id="monthly_subscription_amount" name="monthly_subscription_amount" class="form-input @error('monthly_subscription_amount') is-invalid @enderror" value="{{ old('monthly_subscription_amount', $donor->monthly_subscription_amount) }}" required>
                        @error('monthly_subscription_amount')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Save Basic Information</button>
            </div>
        </form>
    </div>

    <div>
        <div class="card" style="margin-bottom: 1rem;">
            <div class="card-header">
                <h3 class="card-title">Profile Image</h3>
            </div>
            <form action="{{ route($dashboardRoute::name('profile.update')) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="name" value="{{ $donor->name }}">
                <input type="hidden" name="email" value="{{ $donor->email }}">

                <div class="card-body">
                    @if((config('tyro-dashboard.features.profile_photo_upload') && method_exists($donor, 'hasProfilePhotoColumn') && $donor->hasProfilePhotoColumn()) || (config('tyro-dashboard.features.gravatar') && method_exists($donor, 'hasGravatarColumn') && $donor->hasGravatarColumn()))
                    <div class="form-group">
                        <label class="form-label">Profile Photo</label>
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                            @if((method_exists($donor, 'hasProfilePhotoColumn') && $donor->hasProfilePhotoColumn() && $donor->profile_photo_path) || (method_exists($donor, 'hasGravatarColumn') && $donor->hasGravatarColumn() && $donor->use_gravatar && $donor->email))
                                <img
                                    id="profile-photo-preview-image"
                                    src="{{ $donor->profile_photo_url }}"
                                    alt="{{ $donor->name }}"
                                    style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 1px solid var(--border); display: block;"
                                >
                                <div
                                    id="profile-photo-preview-fallback"
                                    style="width: 64px; height: 64px; border-radius: 50%; background: var(--primary); color: var(--primary-foreground); align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 600; display: none;"
                                >
                                    {{ strtoupper(substr($donor->name, 0, 1)) }}
                                </div>
                            @else
                                <img
                                    id="profile-photo-preview-image"
                                    src=""
                                    alt="{{ $donor->name }}"
                                    style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 1px solid var(--border); display: none;"
                                >
                                <div
                                    id="profile-photo-preview-fallback"
                                    style="width: 64px; height: 64px; border-radius: 50%; background: var(--primary); color: var(--primary-foreground); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 600;"
                                >
                                    {{ strtoupper(substr($donor->name, 0, 1)) }}
                                </div>
                            @endif

                            <div style="flex: 1;">
                                @if(config('tyro-dashboard.features.profile_photo_upload') && method_exists($donor, 'hasProfilePhotoColumn') && $donor->hasProfilePhotoColumn())
                                    <input
                                        type="file"
                                        id="profile-photo-input"
                                        name="photo"
                                        class="form-input @error('photo') is-invalid @enderror"
                                        style="display: none;"
                                        accept="image/*"
                                    >
                                    <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 0.5rem;">
                                        <label for="profile-photo-input" class="btn btn-secondary btn-sm" style="cursor: pointer;">
                                            Choose Photo
                                        </label>
                                        <span id="profile-photo-selected-text" class="form-hint">No image selected</span>
                                    </div>
                                    <p class="form-hint">Allowed types: jpg, png, gif, webp. Max size: {{ config('tyro-dashboard.profile_photo.max_size', 10240) / 1024 }}MB.</p>
                                    @error('photo')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                @endif

                                @if(config('tyro-dashboard.features.gravatar') && method_exists($donor, 'hasGravatarColumn') && $donor->hasGravatarColumn())
                                <div class="form-check" style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                                    <input type="checkbox" id="use_gravatar" name="use_gravatar" value="1" {{ old('use_gravatar', $donor->use_gravatar) ? 'checked' : '' }}>
                                    <label for="use_gravatar" style="margin-bottom: 0;">Use Gravatar</label>
                                </div>
                                @endif
                            </div>
                        </div>

                        @if(method_exists($donor, 'hasProfilePhotoColumn') && $donor->hasProfilePhotoColumn() && $donor->profile_photo_path)
                            <button type="button" class="btn btn-sm btn-ghost" style="color: var(--danger); padding: 0.25rem 0.5rem;" onclick="showDanger('Remove Photo', 'Are you sure you want to remove your profile photo?').then(confirmed => { if(confirmed) document.getElementById('delete-photo-form').submit(); })">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px; margin-right: 4px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Remove Photo
                            </button>
                        @endif
                    </div>
                    @endif
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save Profile Image</button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Update Password</h3>
            </div>
            <form action="{{ route($dashboardRoute::name('profile.password')) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-input @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                        @error('current_password')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" id="password" name="password" class="form-input @error('password') is-invalid @enderror" autocomplete="new-password" required>
                        @error('password')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" autocomplete="new-password" required>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="delete-photo-form" action="{{ route($dashboardRoute::name('profile.photo.delete')) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@if(config('tyro-login.two_factor.enabled'))
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header">
        <h3 class="card-title">Two-Factor Authentication (2FA)</h3>
    </div>
    <div class="card-body">
        @if($donor->two_factor_secret)
            <p style="margin-bottom: 1rem; color: var(--muted-foreground);">
                Two-factor authentication is currently <strong>enabled</strong> for your account.
            </p>
            <form action="{{ route($dashboardRoute::name('profile.2fa.reset')) }}" method="POST" id="reset-profile-2fa-form">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-warning" onclick="event.preventDefault(); showConfirm('Reset 2FA', 'Are you sure you want to reset your 2FA? You will need to set it up again.').then(confirmed => { if(confirmed) document.getElementById('reset-profile-2fa-form').submit(); })">
                    Reset 2FA Configuration
                </button>
            </form>
        @else
            <p style="margin-bottom: 1rem; color: var(--muted-foreground);">
                Two-factor authentication is currently <strong>disabled</strong> for your account.
            </p>

            <button type="button" class="btn btn-secondary" disabled>Reset 2FA Configuration</button>
        @endif
    </div>
</div>
@endif

<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header">
        <h3 class="card-title">Account Information</h3>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
            <div>
                <label class="form-label" style="margin-bottom: 0.25rem;">Account ID</label>
                <p style="font-size: 0.875rem; color: var(--muted-foreground);">#{{ $donor->id }}</p>
            </div>
            <div>
                <label class="form-label" style="margin-bottom: 0.25rem;">Member Since</label>
                <p style="font-size: 0.875rem; color: var(--muted-foreground);">{{ $donor->created_at->format('F d, Y') }}</p>
            </div>
            @if(method_exists($donor, 'roles') && $donor->roles->count())
            <div>
                <label class="form-label" style="margin-bottom: 0.25rem;">Roles</label>
                <div class="badge-list">
                    @foreach($donor->roles as $role)
                        <span class="badge badge-primary">{{ $role->name }}</span>
                    @endforeach
                </div>
            </div>
            @endif
            <div>
                <label class="form-label" style="margin-bottom: 0.25rem;">Status</label>
                <p>
                    @if(method_exists($donor, 'isSuspended') && $donor->isSuspended())
                        <span class="badge badge-danger">Suspended</span>
                    @else
                        <span class="badge badge-success">Active</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const photoInput = document.getElementById('profile-photo-input');
        const previewImage = document.getElementById('profile-photo-preview-image');
        const previewFallback = document.getElementById('profile-photo-preview-fallback');
        const selectedText = document.getElementById('profile-photo-selected-text');

        if (!photoInput || !previewImage || !previewFallback || !selectedText) {
            return;
        }

        photoInput.addEventListener('change', function (event) {
            const [file] = event.target.files || [];

            if (!file) {
                selectedText.textContent = 'No image selected';
                return;
            }

            selectedText.textContent = 'Preview ready';

            const reader = new FileReader();
            reader.onload = function (loadEvent) {
                previewImage.src = loadEvent.target?.result || '';
                previewImage.style.display = 'block';
                previewFallback.style.display = 'none';
            };

            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
