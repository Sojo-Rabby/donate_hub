@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Add Monthly Transaction')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('donations.index') }}">Donations</a>
<span class="breadcrumb-separator">/</span>
<span>Add Monthly Transaction</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Add Monthly Transaction</h1>
            <p class="page-description">Submit a monthly transaction for admin approval.</p>
        </div>
        <a href="{{ route('donations.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to List
        </a>
    </div>
</div>

@push('styles')
<style>
    .donation-type-switcher {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .donation-type-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.875rem 1.125rem;
        border: 1px solid var(--border);
        border-radius: 0.875rem;
        background: var(--card);
        color: var(--foreground);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .donation-type-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .donation-type-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: var(--primary-foreground);
        box-shadow: 0 10px 24px color-mix(in srgb, var(--primary), transparent 75%);
    }

    .donation-type-btn input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

</style>
@endpush

@php
    $selectedPaymentMethod = $paymentMethods->firstWhere('id', (int) old('payment_method_id'));
    $selectedDonor = ($isAdmin && old('donor_user_id'))
        ? $donorUsers->firstWhere('id', (int) old('donor_user_id'))
        : null;
    $monthlyPaymentValue = old('amount', $selectedDonor?->monthly_subscription_amount ?? $monthlySubscriptionAmount);
    $selectedAdvanceBalance = $selectedDonor
        ? (float) ($donorAdvanceBalances[$selectedDonor->id] ?? 0)
        : (float) $availableAdvanceBalance;
@endphp

<div class="card">
    <form action="{{ route('donations.store') }}" method="POST">
        @csrf

        <div class="card-body">
            <div class="form-group">
                <label class="form-label">Donation Type</label>
                <div class="donation-type-switcher">
                    @foreach($donationTypes as $value => $label)
                        <label class="donation-type-btn {{ old('donation_type', \App\Models\Donation::TYPE_MONTHLY) === $value ? 'active' : '' }}">
                            <input
                                type="radio"
                                name="donation_type"
                                value="{{ $value }}"
                                {{ old('donation_type', \App\Models\Donation::TYPE_MONTHLY) === $value ? 'checked' : '' }}
                                required
                            >
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                @error('donation_type')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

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
                            <option
                                value="{{ $donor->id }}"
                                data-subscription="{{ $donor->monthly_subscription_amount ?? '' }}"
                                data-advance-balance="{{ $donorAdvanceBalances[$donor->id] ?? 0 }}"
                                {{ old('donor_user_id') == $donor->id ? 'selected' : '' }}
                            >
                                {{ $donor->name }}{{ $donor->email ? ' - '.$donor->email : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('donor_user_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <span class="form-hint">Choose the donor this transaction should be saved for.</span>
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

                <div class="form-group" id="payment-month-group">
                    <label for="payment_month" class="form-label">Month</label>
                    <input
                        id="payment_month"
                        name="payment_month"
                        type="month"
                        class="form-input @error('payment_month') is-invalid @enderror"
                        value="{{ old('payment_month', now()->format('Y-m')) }}"
                        required
                    >
                    @error('payment_month')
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
                        required
                    >
                    @error('transaction_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" id="amount-group">
                    <label for="amount" class="form-label">Monthly Payment (Tk)</label>
                    <input
                        id="amount"
                        name="amount"
                        type="number"
                        step="0.01"
                        min="0"
                        class="form-input @error('amount') is-invalid @enderror"
                        value="{{ $monthlyPaymentValue }}"
                        placeholder="Monthly payment from your basic information"
                        {{ ((!$isAdmin && !empty($monthlySubscriptionAmount)) || $isAdmin) ? 'readonly' : '' }}
                        required
                    >
                    @if(!$isAdmin)
                        <span class="form-hint">This amount is taken from your basic information.</span>
                    @else
                        <span class="form-hint">This amount is taken from the selected donor's basic information.</span>
                    @endif
                    @error('amount')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <span id="advance-balance-hint" class="form-hint" style="display:none;">Available advance balance: Tk <span id="advance-balance-amount">{{ number_format($selectedAdvanceBalance, 2) }}</span></span>
                </div>

                <div class="form-group" id="advance-payment-group" style="display:none;">
                    <label for="advance_payment" class="form-label">Advance Payment (Tk)</label>
                    <input
                        id="advance_payment"
                        name="advance_payment"
                        type="number"
                        step="0.01"
                        min="0"
                        class="form-input @error('advance_payment') is-invalid @enderror"
                        value="{{ old('advance_payment') }}"
                        placeholder="Input Advance Payment"
                    >
                    @error('advance_payment')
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
            <a href="{{ route('donations.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const paymentMethodAccounts = @json($paymentMethods->mapWithKeys(fn ($paymentMethod) => [$paymentMethod->id => $paymentMethod->number ?? ''])->all());
        const donorSubscriptions = @json(($donorUsers ?? collect())->mapWithKeys(fn ($donor) => [$donor->id => $donor->monthly_subscription_amount ?? ''])->all());
        const donorAdvanceBalances = @json(($donorAdvanceBalances ?? collect())->all());
        const isAdmin = @json($isAdmin);
        const donationTypeInputs = document.querySelectorAll('input[name="donation_type"]');
        const donationTypeButtons = document.querySelectorAll('.donation-type-btn');
        const donorSelect = document.getElementById('donor_user_id');
        const paymentMethodSelect = document.getElementById('payment_method_id');
        const recipientAccountInput = document.getElementById('recipient_account_no');
        const transactionIdInput = document.getElementById('transaction_id');
        const transactionIdGroup = document.getElementById('transaction-id-group');
        const paymentMonthGroup = document.getElementById('payment-month-group');
        const paymentMonthInput = document.getElementById('payment_month');
        const amountGroup = document.getElementById('amount-group');
        const amountInput = document.getElementById('amount');
        const advancePaymentGroup = document.getElementById('advance-payment-group');
        const advancePaymentInput = document.getElementById('advance_payment');
        const advanceBalanceHint = document.getElementById('advance-balance-hint');
        const advanceBalanceAmount = document.getElementById('advance-balance-amount');

        if (!donationTypeInputs.length || !paymentMethodSelect || !recipientAccountInput || !transactionIdInput || !transactionIdGroup || !paymentMonthGroup || !paymentMonthInput || !amountGroup || !amountInput || !advancePaymentGroup || !advancePaymentInput || !advanceBalanceHint) {
            return;
        }

        function getSelectedDonationType() {
            const selectedInput = document.querySelector('input[name="donation_type"]:checked');

            return selectedInput ? selectedInput.value : @json(\App\Models\Donation::TYPE_MONTHLY);
        }

        function syncDonationTypeButtonState() {
            donationTypeButtons.forEach(function (button) {
                const input = button.querySelector('input[name="donation_type"]');
                button.classList.toggle('active', !!input && input.checked);
            });
        }

        function selectedPaymentMethodAccount() {
            const option = paymentMethodSelect.options[paymentMethodSelect.selectedIndex];

            return (option && option.dataset.account) || paymentMethodAccounts[paymentMethodSelect.value] || '';
        }

        function selectedDonorSubscription() {
            if (!donorSelect) {
                return amountInput.value;
            }

            const option = donorSelect.options[donorSelect.selectedIndex];

            return (option && option.dataset.subscription) || donorSubscriptions[donorSelect.value] || '';
        }

        function selectedDonorAdvanceBalance() {
            if (!donorSelect) {
                return @json((float) $availableAdvanceBalance);
            }

            const option = donorSelect.options[donorSelect.selectedIndex];
            const balance = (option && option.dataset.advanceBalance) || donorAdvanceBalances[donorSelect.value] || 0;

            return Number(balance || 0);
        }

        function syncDonorFields() {
            if (!isAdmin || !donorSelect) {
                return;
            }

            if (getSelectedDonationType() === @json(\App\Models\Donation::TYPE_MONTHLY)) {
                amountInput.value = selectedDonorSubscription();
            }

            if (advanceBalanceAmount) {
                advanceBalanceAmount.textContent = selectedDonorAdvanceBalance().toFixed(2);
            }
        }

        function syncDonationTypeFields() {
            const isMonthlyTransaction = getSelectedDonationType() === @json(\App\Models\Donation::TYPE_MONTHLY);

            paymentMonthGroup.style.display = isMonthlyTransaction ? '' : 'none';
            paymentMonthInput.required = isMonthlyTransaction;

            amountGroup.style.display = isMonthlyTransaction ? '' : 'none';
            amountInput.required = isMonthlyTransaction;

            advancePaymentGroup.style.display = isMonthlyTransaction ? 'none' : '';
            advancePaymentInput.required = !isMonthlyTransaction;

            syncDonationTypeButtonState();
            syncDonorFields();
            syncPaymentMethodFields();
        }

        function syncPaymentMethodFields() {
            const option = paymentMethodSelect.options[paymentMethodSelect.selectedIndex];
            const isCashPayment = option ? option.dataset.isCash === '1' : false;
            const isFromAdvancePayment = option ? option.dataset.isFromAdvance === '1' : false;
            const isTransactionIdOptional = isCashPayment || isFromAdvancePayment;
            const isMonthlyTransaction = getSelectedDonationType() === @json(\App\Models\Donation::TYPE_MONTHLY);

            recipientAccountInput.value = selectedPaymentMethodAccount();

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

            advanceBalanceHint.style.display = isMonthlyTransaction && isFromAdvancePayment ? 'block' : 'none';
        }

        donationTypeInputs.forEach(function (input) {
            input.addEventListener('change', syncDonationTypeFields);
        });
        paymentMethodSelect.addEventListener('change', syncPaymentMethodFields);
        paymentMethodSelect.addEventListener('input', syncPaymentMethodFields);

        if (window.jQuery) {
            window.jQuery(paymentMethodSelect).on('change select2:select select2:clear', syncPaymentMethodFields);

            if (donorSelect) {
                window.jQuery(donorSelect).on('change select2:select select2:clear', function () {
                    syncDonorFields();
                    syncPaymentMethodFields();
                });
            }
        }

        if (donorSelect) {
            donorSelect.addEventListener('change', function () {
                syncDonorFields();
                syncPaymentMethodFields();
            });
            donorSelect.addEventListener('input', function () {
                syncDonorFields();
                syncPaymentMethodFields();
            });
        }

        window.addEventListener('pageshow', syncPaymentMethodFields);
        syncDonationTypeFields();
        syncDonorFields();
        syncPaymentMethodFields();
        setTimeout(function () {
            syncDonorFields();
            syncPaymentMethodFields();
        }, 0);
    });
</script>
@endpush
@endsection
