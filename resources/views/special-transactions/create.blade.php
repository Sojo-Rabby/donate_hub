@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Add Special Transaction')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('special-transactions.index') }}">Special Transaction</a>
<span class="breadcrumb-separator">/</span>
<span>Add Special Transaction</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Add Special Transaction</h1>
            <p class="page-description">Submit a special transaction for admin approval. This payment is not month dependent.</p>
        </div>
        <a href="{{ route('special-transactions.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to List
        </a>
    </div>
</div>

@php
    $selectedPaymentMethod = $paymentMethods->firstWhere('id', (int) old('payment_method_id'));
@endphp

<div class="card">
    <form action="{{ route('special-transactions.store') }}" method="POST">
        @csrf

        <div class="card-body">
            @if($isAdmin)
                <div class="form-group">
                    <label for="donor_user_id" class="form-label">Select Donor</label>
                    <select
                        id="donor_user_id"
                        name="donor_user_id"
                        class="form-select @error('donor_user_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Select Donor</option>
                        @foreach($donorUsers as $donor)
                            <option value="{{ $donor->id }}" {{ old('donor_user_id') == $donor->id ? 'selected' : '' }}>
                                {{ $donor->name }}{{ $donor->email ? ' - '.$donor->email : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('donor_user_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <span class="form-hint">Choose the donor this special transaction should be saved for.</span>
                </div>
            @endif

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
                    <label for="special_transaction_head_id" class="form-label">Special Transaction Head</label>
                    <select
                        id="special_transaction_head_id"
                        name="special_transaction_head_id"
                        class="form-select @error('special_transaction_head_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Select Special Transaction Head</option>
                        @foreach($specialTransactionHeads as $head)
                            <option value="{{ $head->id }}" {{ old('special_transaction_head_id') == $head->id ? 'selected' : '' }}>
                                {{ $head->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('special_transaction_head_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row">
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
                            <option value="{{ $paymentMethod->id }}" data-account="{{ $paymentMethod->number }}" data-is-cash="{{ $paymentMethod->isCash() ? '1' : '0' }}" data-is-from-advance="{{ $paymentMethod->isFromAdvance() ? '1' : '0' }}" {{ old('payment_method_id') == $paymentMethod->id ? 'selected' : '' }}>
                                {{ $paymentMethod->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_method_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="recipient_account_no" class="form-label">Recipient Account No.</label>
                    <input
                        id="recipient_account_no"
                        type="text"
                        class="form-input"
                        value="{{ $selectedPaymentMethod?->number }}"
                        readonly
                        placeholder="Auto-filled from payment method"
                    >
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" id="transaction-id-group">
                    <label for="transaction_id" class="form-label">Transaction ID</label>
                    <input
                        id="transaction_id"
                        name="transaction_id"
                        type="text"
                        class="form-input @error('transaction_id') is-invalid @enderror"
                        value="{{ old('transaction_id') }}"
                        placeholder="Input Transaction ID"
                    >
                    @error('transaction_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="amount" class="form-label">Special Transaction Amount (Tk)</label>
                    <input
                        id="amount"
                        name="amount"
                        type="number"
                        step="0.01"
                        min="0.01"
                        class="form-input @error('amount') is-invalid @enderror"
                        value="{{ old('amount') }}"
                        placeholder="Input Special Transaction Amount"
                        required
                    >
                    @error('amount')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="note" class="form-label">Notes</label>
                <textarea
                    id="note"
                    name="note"
                    rows="4"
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
            <a href="{{ route('special-transactions.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const paymentMethodAccounts = @json($paymentMethods->mapWithKeys(fn ($paymentMethod) => [$paymentMethod->id => $paymentMethod->number ?? ''])->all());
        const paymentMethodSelect = document.getElementById('payment_method_id');
        const recipientAccountInput = document.getElementById('recipient_account_no');
        const transactionIdInput = document.getElementById('transaction_id');
        const transactionIdGroup = document.getElementById('transaction-id-group');

        if (!paymentMethodSelect || !recipientAccountInput || !transactionIdInput || !transactionIdGroup) {
            return;
        }

        function syncPaymentMethodFields() {
            const option = paymentMethodSelect.options[paymentMethodSelect.selectedIndex];
            const isCashPayment = option ? option.dataset.isCash === '1' : false;
            const isFromAdvancePayment = option ? option.dataset.isFromAdvance === '1' : false;
            const isTransactionIdOptional = isCashPayment || isFromAdvancePayment;

            recipientAccountInput.value = (option && option.dataset.account) || paymentMethodAccounts[paymentMethodSelect.value] || '';
            transactionIdGroup.style.display = isTransactionIdOptional ? 'none' : '';
            transactionIdInput.disabled = isTransactionIdOptional;
            transactionIdInput.required = !isTransactionIdOptional;

            if (isTransactionIdOptional) {
                transactionIdInput.value = '';
                transactionIdInput.placeholder = isFromAdvancePayment
                    ? 'Transaction ID is not needed for advance balance payment'
                    : 'Transaction ID is not needed for cash payment';
            } else {
                transactionIdInput.placeholder = 'Input Transaction ID';
            }
        }

        paymentMethodSelect.addEventListener('change', syncPaymentMethodFields);
        paymentMethodSelect.addEventListener('input', syncPaymentMethodFields);

        if (window.jQuery) {
            window.jQuery(paymentMethodSelect).on('change select2:select select2:clear', syncPaymentMethodFields);
        }

        window.addEventListener('pageshow', syncPaymentMethodFields);
        syncPaymentMethodFields();
        setTimeout(syncPaymentMethodFields, 0);
    });
</script>
@endpush
@endsection
