@extends($canViewAll ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Due Payment')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Due Payment</span>
@endsection

@push('styles')
<style>
    .due-month-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0.85rem;
        margin-top: 1rem;
    }

    .due-month-option {
        position: relative;
    }

    .due-month-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .due-month-pill {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.9rem 1rem;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--background);
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .due-month-option input:checked + .due-month-pill {
        border-color: var(--primary);
        background: color-mix(in srgb, var(--primary), white 94%);
        box-shadow: 0 12px 24px -18px color-mix(in srgb, var(--primary), black 20%);
    }

    .due-month-pill-label {
        font-weight: 600;
        color: var(--foreground);
    }

    .due-month-pill-amount {
        font-size: 0.875rem;
        color: var(--muted-foreground);
    }

    .due-payment-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }

    .due-payment-total {
        font-size: 0.95rem;
        color: var(--muted-foreground);
    }

    .due-payment-total strong {
        color: var(--foreground);
        font-size: 1rem;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Due Payment</h1>
            <p class="page-description">
                {{ $canViewAll ? 'Track donor due amounts and follow up on unpaid subscriptions.' : 'See your current due payment summary.' }}
            </p>
        </div>
    </div>
</div>

@if($canViewAll)
    <div class="stats-grid" style="margin-bottom: 1rem;">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Donors</div>
                <div class="stat-value">{{ number_format((int) $adminSummary['donor_count']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-warning">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Donors With Due</div>
                <div class="stat-value">{{ number_format((int) $adminSummary['donors_with_due']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-danger">
                <span class="currency-icon" aria-hidden="true">৳</span>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Due Amount</div>
                <div class="stat-value">Tk {{ number_format((float) $adminSummary['total_due_amount'], 2) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        @if($donorDueRows->count())
            <div class="table-container">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Donor</th>
                        <th>Monthly Subscription</th>
                        <th>Last Paid Month</th>
                        <th>Due Month</th>
                        <th>Total Due</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($donorDueRows as $row)
                        <tr>
                            <td>{{ $row['user']->name }}</td>
                            <td>Tk {{ number_format((float) $row['monthly_subscription'], 2) }}</td>
                            <td>{{ $row['last_payment_month'] ? $row['last_payment_month']->format('M Y') : '-' }}</td>
                            <td>{{ number_format((int) $row['due_month_count']) }}</td>
                            <td><strong>Tk {{ number_format((float) $row['due_total'], 2) }}</strong></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <h3 class="empty-state-title">No donor due data found</h3>
                <p class="empty-state-description">Donor due payment information will appear here.</p>
            </div>
        @endif
    </div>
@else
    @php
        $selectedPaymentMethod = $paymentMethods->firstWhere('id', (int) old('payment_method_id'));
    @endphp

    <div class="stats-grid" style="margin-bottom: 1rem;">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary">
                <span class="currency-icon" aria-hidden="true">৳</span>
            </div>
            <div class="stat-content">
                <div class="stat-label">Monthly Subscription</div>
                <div class="stat-value">Tk {{ number_format((float) $userSummary['monthly_subscription'], 2) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-warning">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Due Month</div>
                <div class="stat-value">{{ number_format((int) $userSummary['due_month_count']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-danger">
                <span class="currency-icon" aria-hidden="true">৳</span>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Due</div>
                <div class="stat-value">Tk {{ number_format((float) $userSummary['due_total'], 2) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="grid-2">
                <div>
                    <strong style="display:block; margin-bottom: 0.5rem;">Last Paid Month</strong>
                    <span style="color: var(--muted-foreground);">
                        {{ $userSummary['last_payment_month'] ? $userSummary['last_payment_month']->format('F Y') : 'No approved monthly payment yet' }}
                    </span>
                </div>
                <div>
                    <strong style="display:block; margin-bottom: 0.5rem;">Current Status</strong>
                    <span style="color: var(--muted-foreground);">
                        {{ (float) $userSummary['due_total'] > 0 ? 'You currently have due payment pending.' : 'No due payment at the moment.' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($userSummary['due_months']))
        <div class="card" style="margin-top: 1rem;">
            <form action="{{ route('due-payments.store') }}" method="POST" id="due-payment-form">
                @csrf
                <div class="card-header">
                    <h3 class="card-title">Pay Due Months</h3>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="due_payment_date" class="form-label">Payment Date</label>
                            <input id="due_payment_date" name="donation_date" type="date" class="form-input @error('donation_date') is-invalid @enderror" value="{{ old('donation_date', now()->toDateString()) }}" required>
                            @error('donation_date')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="due_payment_method_id" class="form-label">Payment Method</label>
                            <select id="due_payment_method_id" name="payment_method_id" class="form-select @error('payment_method_id') is-invalid @enderror" required>
                                <option value="">Select Payment Method</option>
                                @foreach($paymentMethods as $paymentMethod)
                                    <option
                                        value="{{ $paymentMethod->id }}"
                                        data-account="{{ $paymentMethod->number }}"
                                        data-is-cash="{{ $paymentMethod->isCash() ? '1' : '0' }}"
                                        data-is-from-advance="{{ $paymentMethod->isFromAdvance() ? '1' : '0' }}"
                                        {{ old('payment_method_id') == $paymentMethod->id ? 'selected' : '' }}
                                    >
                                        {{ $paymentMethod->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('payment_method_id')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="due_recipient_account_no" class="form-label">Recipient Account No.</label>
                            <input id="due_recipient_account_no" type="text" class="form-input" value="{{ $selectedPaymentMethod?->number }}" readonly placeholder="Auto-filled from payment method">
                        </div>

                        <div class="form-group" id="due-transaction-id-group">
                            <label for="due_transaction_id" class="form-label">Transaction ID</label>
                            <input id="due_transaction_id" name="transaction_id" type="text" class="form-input @error('transaction_id') is-invalid @enderror" value="{{ old('transaction_id') }}" placeholder="Input Transaction ID">
                            @error('transaction_id')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                            <span id="due-advance-balance-hint" class="form-hint" style="display:none;">Available advance balance: Tk {{ number_format((float) $availableAdvanceBalance, 2) }}</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Select Due Month</label>
                        <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                            <button type="button" class="btn btn-secondary btn-sm" id="select-all-due-months">Select All Due Months</button>
                            <button type="button" class="btn btn-secondary btn-sm" id="clear-all-due-months">Clear Selection</button>
                        </div>

                        <div class="due-month-grid">
                            @foreach($userSummary['due_months'] as $dueMonth)
                                <label class="due-month-option">
                                    <input
                                        type="checkbox"
                                        name="due_months[]"
                                        value="{{ $dueMonth['value'] }}"
                                        data-amount="{{ (float) $userSummary['monthly_subscription'] }}"
                                        {{ collect(old('due_months', []))->contains($dueMonth['value']) ? 'checked' : '' }}
                                    >
                                    <span class="due-month-pill">
                                        <span class="due-month-pill-label">{{ $dueMonth['label'] }}</span>
                                        <span class="due-month-pill-amount">Tk {{ number_format((float) $userSummary['monthly_subscription'], 2) }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('due_months')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        @error('due_months.*')
                            <span class="form-error">{{ $message }}</span>
                        @enderror

                        <div class="due-payment-toolbar">
                            <div class="due-payment-total">
                                Selected Months: <strong id="selected-due-month-count">0</strong>
                                <span style="margin-left: 0.75rem;">Total Amount: <strong id="selected-due-month-total">Tk 0.00</strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="due_payment_note" class="form-label">Notes</label>
                        <textarea id="due_payment_note" name="note" rows="4" class="form-textarea @error('note') is-invalid @enderror" placeholder="Write notes if needed">{{ old('note') }}</textarea>
                        @error('note')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer" style="display:flex; gap:.75rem;">
                    <button type="submit" class="btn btn-primary">Submit Due Payment</button>
                    <a href="{{ route('donations.index') }}" class="btn btn-secondary">View Transactions</a>
                </div>
            </form>
        </div>
    @endif
@endif

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const paymentMethodAccounts = @json($paymentMethods->mapWithKeys(fn ($paymentMethod) => [$paymentMethod->id => $paymentMethod->number ?? ''])->all());
        const paymentMethodSelect = document.getElementById('due_payment_method_id');
        const recipientAccountInput = document.getElementById('due_recipient_account_no');
        const transactionIdInput = document.getElementById('due_transaction_id');
        const transactionIdGroup = document.getElementById('due-transaction-id-group');
        const advanceBalanceHint = document.getElementById('due-advance-balance-hint');
        const dueMonthInputs = document.querySelectorAll('input[name="due_months[]"]');
        const selectedCountLabel = document.getElementById('selected-due-month-count');
        const selectedTotalLabel = document.getElementById('selected-due-month-total');
        const selectAllButton = document.getElementById('select-all-due-months');
        const clearAllButton = document.getElementById('clear-all-due-months');

        function syncPaymentMethodFields() {
            if (!paymentMethodSelect || !recipientAccountInput || !transactionIdInput || !transactionIdGroup || !advanceBalanceHint) {
                return;
            }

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
            }

            advanceBalanceHint.style.display = isFromAdvancePayment ? 'block' : 'none';
        }

        function syncSelectedMonthsSummary() {
            if (!dueMonthInputs.length || !selectedCountLabel || !selectedTotalLabel) {
                return;
            }

            let selectedCount = 0;
            let selectedTotal = 0;

            dueMonthInputs.forEach(function (input) {
                if (input.checked) {
                    selectedCount += 1;
                    selectedTotal += Number(input.dataset.amount || 0);
                }
            });

            selectedCountLabel.textContent = String(selectedCount);
            selectedTotalLabel.textContent = 'Tk ' + selectedTotal.toFixed(2);
        }

        if (paymentMethodSelect) {
            paymentMethodSelect.addEventListener('change', syncPaymentMethodFields);
            paymentMethodSelect.addEventListener('input', syncPaymentMethodFields);

            if (window.jQuery) {
                window.jQuery(paymentMethodSelect).on('change select2:select select2:clear', syncPaymentMethodFields);
            }

            window.addEventListener('pageshow', syncPaymentMethodFields);
            syncPaymentMethodFields();
            setTimeout(syncPaymentMethodFields, 0);
        }

        dueMonthInputs.forEach(function (input) {
            input.addEventListener('change', syncSelectedMonthsSummary);
        });

        if (selectAllButton) {
            selectAllButton.addEventListener('click', function () {
                dueMonthInputs.forEach(function (input) {
                    input.checked = true;
                });
                syncSelectedMonthsSummary();
            });
        }

        if (clearAllButton) {
            clearAllButton.addEventListener('click', function () {
                dueMonthInputs.forEach(function (input) {
                    input.checked = false;
                });
                syncSelectedMonthsSummary();
            });
        }

        syncSelectedMonthsSummary();
    });
</script>
@endpush
@endsection
