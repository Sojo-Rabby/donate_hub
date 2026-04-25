@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Give Zakat')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Give Zakat</span>
@endsection

@push('styles')
@include('zakat._styles')
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Give Zakat</h1>
            <p class="page-description">Submit a one-time Zakat donation for admin approval. This is separate from all other balances.</p>
        </div>
        <a href="{{ route('zakat.history') }}" class="btn btn-secondary">Zakat History</a>
    </div>
</div>

<div class="card">
    <form method="POST" action="{{ route('zakat.store') }}">
        @csrf
        <div class="card-body">
            <div class="form-row">
                <div class="form-group">
                    <label for="zakat_head_id" class="form-label">Select Zakat Head</label>
                    <select id="zakat_head_id" name="zakat_head_id" class="form-select @error('zakat_head_id') is-invalid @enderror" required>
                        <option value="">Select Zakat Head</option>
                        @foreach($heads as $head)
                            <option value="{{ $head->id }}" {{ old('zakat_head_id') == $head->id ? 'selected' : '' }}>{{ $head->head_name }}</option>
                        @endforeach
                    </select>
                    @error('zakat_head_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="amount" class="form-label">Amount</label>
                    <input id="amount" name="amount" type="number" step="0.01" min="1" class="form-input @error('amount') is-invalid @enderror" value="{{ old('amount') }}" required>
                    @error('amount')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="payment_method_id" class="form-label">Select Payment Method</label>
                    <select id="payment_method_id" name="payment_method_id" class="form-select @error('payment_method_id') is-invalid @enderror" required>
                        <option value="">Select Payment Method</option>
                        @foreach($paymentMethods as $paymentMethod)
                            <option value="{{ $paymentMethod->id }}" data-account="{{ $paymentMethod->number }}" data-is-cash="{{ $paymentMethod->isCash() ? '1' : '0' }}" data-is-from-advance="{{ $paymentMethod->isFromAdvance() ? '1' : '0' }}" {{ old('payment_method_id') == $paymentMethod->id ? 'selected' : '' }}>
                                {{ $paymentMethod->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_method_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Recipient Account No.</label>
                    <input id="recipient_account_no" class="form-input" readonly>
                </div>
            </div>

            <div class="form-group" id="transaction-id-group">
                <label for="transaction_id" class="form-label">Transaction ID</label>
                <input id="transaction_id" name="transaction_id" type="text" class="form-input @error('transaction_id') is-invalid @enderror" value="{{ old('transaction_id') }}">
                @error('transaction_id')<span class="form-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="card-footer" style="display:flex;gap:.75rem;">
            <button class="btn btn-primary" type="submit" {{ $heads->isEmpty() ? 'disabled' : '' }}>Submit</button>
            <a href="{{ route('zakat.history') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const methodSelect = document.getElementById('payment_method_id');
    const accountInput = document.getElementById('recipient_account_no');
    const transactionGroup = document.getElementById('transaction-id-group');
    const transactionInput = document.getElementById('transaction_id');

    function syncPaymentMethod() {
        const option = methodSelect.options[methodSelect.selectedIndex];
        const isOptional = option && (option.dataset.isCash === '1' || option.dataset.isFromAdvance === '1');
        accountInput.value = (option && option.dataset.account) || '';
        transactionGroup.style.display = isOptional ? 'none' : '';
        transactionInput.required = !isOptional;
        if (isOptional) transactionInput.value = '';
    }

    methodSelect.addEventListener('change', syncPaymentMethod);
    if (window.jQuery) {
        window.jQuery(methodSelect).on('change select2:select select2:clear', syncPaymentMethod);
    }
    syncPaymentMethod();
});
</script>
@endpush
@endsection
