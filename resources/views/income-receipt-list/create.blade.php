@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Add Income / Receipt')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('income-receipt-list.index') }}">Income / Receipt List</a>
<span class="breadcrumb-separator">/</span>
<span>Add Income / Receipt</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Add Income / Receipt</h1>
            <p class="page-description">Create a new income / receipt entry.</p>
        </div>
        <a href="{{ route('income-receipt-list.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to List
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('income-receipt-list.store') }}" method="POST">
        @csrf

        <div class="card-body">
            <div class="form-row">
                <div class="form-group">
                    <label for="donation_date" class="form-label">Date</label>
                    <input
                        id="donation_date"
                        name="donation_date"
                        type="date"
                        class="form-input @error('donation_date') is-invalid @enderror"
                        value="{{ old('donation_date', now()->toDateString()) }}"
                        required
                    >
                    @error('donation_date')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="amount" class="form-label">Income / Receipt Amount (Tk)</label>
                    <input
                        id="amount"
                        name="amount"
                        type="number"
                        step="0.01"
                        min="0.01"
                        class="form-input @error('amount') is-invalid @enderror"
                        value="{{ old('amount') }}"
                        placeholder="Input Income / Receipt Amount"
                        required
                    >
                    @error('amount')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="paid_from_user_id" class="form-label">Paid From Donor</label>
                    <select
                        id="paid_from_user_id"
                        name="paid_from_user_id"
                        class="form-select @error('paid_from_user_id') is-invalid @enderror"
                    >
                        <option value="">Select Donor</option>
                        @foreach($donorUsers as $user)
                            <option value="{{ $user->id }}" {{ (int) old('paid_from_user_id') === (int) $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('paid_from_user_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="paid_from_non_user" class="form-label">Paid From Non User</label>
                    <select
                        id="paid_from_non_user"
                        name="paid_from_non_user"
                        class="form-select @error('paid_from_non_user') is-invalid @enderror"
                    >
                        <option value="">Select Non User</option>
                        @foreach($nonUserUsers as $user)
                            <option value="{{ $user->name }}" {{ old('paid_from_non_user') === $user->name ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('paid_from_non_user')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="income_receipt_head_id" class="form-label">Select Income / Receipt Head</label>
                    <select
                        id="income_receipt_head_id"
                        name="income_receipt_head_id"
                        class="form-select @error('income_receipt_head_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Select Income / Receipt Head</option>
                        @foreach($incomeReceiptHeads as $head)
                            <option value="{{ $head->id }}" {{ (int) old('income_receipt_head_id') === (int) $head->id ? 'selected' : '' }}>
                                {{ $head->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('income_receipt_head_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="payment_method_id" class="form-label">Select Payment Method</label>
                    <select
                        id="payment_method_id"
                        name="payment_method_id"
                        class="form-select @error('payment_method_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Select Payment Method</option>
                        @foreach($paymentMethods as $paymentMethod)
                            <option value="{{ $paymentMethod->id }}" {{ (int) old('payment_method_id') === (int) $paymentMethod->id ? 'selected' : '' }}>
                                {{ $paymentMethod->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_method_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="note" class="form-label">Notes</label>
                <textarea
                    id="note"
                    name="note"
                    rows="5"
                    class="form-textarea @error('note') is-invalid @enderror"
                    placeholder="Write notes if needed"
                >{{ old('note') }}</textarea>
                @error('note')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="card-footer" style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="{{ route('income-receipt-list.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paidFromDonor = document.getElementById('paid_from_user_id');
    const paidFromNonUser = document.getElementById('paid_from_non_user');

    if (!paidFromDonor || !paidFromNonUser) {
        return;
    }

    paidFromDonor.addEventListener('change', function () {
        if (paidFromDonor.value) {
            paidFromNonUser.value = '';
        }
    });

    paidFromNonUser.addEventListener('change', function () {
        if (paidFromNonUser.value) {
            paidFromDonor.value = '';
        }
    });
});
</script>
@endpush
