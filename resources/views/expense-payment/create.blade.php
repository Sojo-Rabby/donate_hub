@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Add Expense / Payment')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('expense-payment.index') }}">Expense / Payment</a>
<span class="breadcrumb-separator">/</span>
<span>Add Expense / Payment</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Add Expense / Payment</h1>
            <p class="page-description">Create a new expense / payment entry.</p>
        </div>
        <a href="{{ route('expense-payment.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to List
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('expense-payment.store') }}" method="POST">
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
                    <label for="amount" class="form-label">Expense / Payment Amount (Tk)</label>
                    <input
                        id="amount"
                        name="amount"
                        type="number"
                        step="0.01"
                        min="0.01"
                        class="form-input @error('amount') is-invalid @enderror"
                        value="{{ old('amount') }}"
                        placeholder="Input Expense / Payment Amount"
                        required
                    >
                    @error('amount')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="paid_to_user_id" class="form-label">Paid To Donor</label>
                    <select
                        id="paid_to_user_id"
                        name="paid_to_user_id"
                        class="form-select @error('paid_to_user_id') is-invalid @enderror"
                    >
                        <option value="">Select Donor</option>
                        @foreach($donorUsers as $user)
                            <option value="{{ $user->id }}" {{ (int) old('paid_to_user_id') === (int) $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('paid_to_user_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="paid_to_non_user" class="form-label">Paid To Non User</label>
                    <select
                        id="paid_to_non_user"
                        name="paid_to_non_user"
                        class="form-select @error('paid_to_non_user') is-invalid @enderror"
                    >
                        <option value="">Select Non User</option>
                        @foreach($nonUserUsers as $user)
                            <option value="{{ $user->name }}" {{ old('paid_to_non_user') === $user->name ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('paid_to_non_user')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="expense_payment_head_id" class="form-label">Select Expense / Payment Head</label>
                    <select
                        id="expense_payment_head_id"
                        name="expense_payment_head_id"
                        class="form-select @error('expense_payment_head_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Select Expense / Payment Head</option>
                        @foreach($expensePaymentHeads as $head)
                            <option value="{{ $head->id }}" {{ (int) old('expense_payment_head_id') === (int) $head->id ? 'selected' : '' }}>
                                {{ $head->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('expense_payment_head_id')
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
            <a href="{{ route('expense-payment.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paidToDonor = document.getElementById('paid_to_user_id');
    const paidToNonUser = document.getElementById('paid_to_non_user');

    if (!paidToDonor || !paidToNonUser) {
        return;
    }

    paidToDonor.addEventListener('change', function () {
        if (paidToDonor.value) {
            paidToNonUser.value = '';
            if (window.jQuery) {
                window.jQuery(paidToNonUser).trigger('change');
            }
        }
    });

    paidToNonUser.addEventListener('change', function () {
        if (paidToNonUser.value) {
            paidToDonor.value = '';
            if (window.jQuery) {
                window.jQuery(paidToDonor).trigger('change');
            }
        }
    });
});
</script>
@endpush
