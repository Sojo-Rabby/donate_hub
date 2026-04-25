@extends('tyro-dashboard::layouts.admin')

@section('title', 'Give Loan')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('loans.index') }}">Loan List</a>
<span class="breadcrumb-separator">/</span>
<span>Give Loan</span>
@endsection

@push('styles')
@include('loans._styles')
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Give Loan</h1>
            <p class="page-description">Create a loan from the available system closing balance.</p>
        </div>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
</div>

<div class="card">
    <form method="POST" action="{{ route('loans.store') }}">
        @csrf
        <div class="card-body">
            <div class="loan-grid">
                <div class="loan-stat"><div class="loan-stat-label">Current Closing Balance</div><div class="loan-stat-value">Tk {{ number_format($closingBalance, 2) }}</div></div>
            </div>

            <div class="form-group">
                <label for="user_id" class="form-label">Select Active Donor</label>
                <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror" data-select2-placeholder="Select active donor" required>
                    <option value="">Select Active Donor</option>
                    @foreach($users as $loanUser)
                        <option value="{{ $loanUser->id }}" data-email="{{ $loanUser->email }}" data-phone="{{ $loanUser->phone_number }}" data-subscription="{{ $loanUser->monthly_subscription_amount }}" {{ old('user_id') == $loanUser->id ? 'selected' : '' }}>
                            {{ $loanUser->name }}{{ $loanUser->email ? ' - '.$loanUser->email : '' }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            @if($users->isEmpty())
                <div class="alert alert-warning" style="margin-bottom:1rem;">
                    No active donor with completed basic information is available for loan.
                </div>
            @endif

            <div class="card" style="margin-bottom:1rem; background:color-mix(in srgb,var(--muted),transparent 75%);">
                <div class="card-body" id="loan-user-info">Select an active donor to preview email, phone, and monthly subscription.</div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="loan_amount" class="form-label">Loan Amount</label>
                    <input id="loan_amount" name="loan_amount" type="number" step="0.01" min="1" max="{{ $closingBalance }}" class="form-input @error('loan_amount') is-invalid @enderror" value="{{ old('loan_amount') }}" required>
                    <span class="form-hint">Loan amount cannot exceed Tk {{ number_format($closingBalance, 2) }}.</span>
                    @error('loan_amount')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="last_payment_date" class="form-label">Last Payment Date</label>
                    <input id="last_payment_date" name="last_payment_date" type="date" min="{{ now()->toDateString() }}" class="form-input @error('last_payment_date') is-invalid @enderror" value="{{ old('last_payment_date') }}" required>
                    @error('last_payment_date')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notes" class="form-label">Notes</label>
                <textarea id="notes" name="notes" rows="4" class="form-textarea @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                @error('notes')<span class="form-error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="card-footer" style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary" {{ $users->isEmpty() ? 'disabled' : '' }}>Submit</button>
            <a href="{{ route('loans.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const userSelect = document.getElementById('user_id');
    const info = document.getElementById('loan-user-info');
    function syncInfo() {
        const option = userSelect.options[userSelect.selectedIndex];
        if (!option || !option.value) {
            info.textContent = 'Select an active donor to preview email, phone, and monthly subscription.';
            return;
        }
        info.innerHTML = '<strong>' + option.textContent.trim() + '</strong><br>Email: ' + (option.dataset.email || '-') + '<br>Phone: ' + (option.dataset.phone || '-') + '<br>Monthly Subscription: Tk ' + Number(option.dataset.subscription || 0).toFixed(2);
    }
    userSelect.addEventListener('change', syncInfo);
    if (window.jQuery) {
        window.jQuery(userSelect).on('change select2:select select2:clear', syncInfo);
    }
    syncInfo();
});
</script>
@endpush
@endsection
