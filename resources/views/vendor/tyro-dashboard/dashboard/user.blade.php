@extends('tyro-dashboard::layouts.user')

@section('title', 'Dashboard')

@section('breadcrumb')
<span>Dashboard</span>
@endsection

@push('styles')
<style>
    .donor-dashboard {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .donor-dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .donor-dashboard-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--foreground);
        letter-spacing: -0.03em;
    }

    .donor-dashboard-subtitle {
        margin-top: 0.35rem;
        color: var(--muted-foreground);
        font-size: 0.98rem;
    }

    .donor-dashboard-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .donor-dashboard-grid {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 1.25rem;
    }

    .dashboard-filter-card {
        border: 1px solid var(--border);
        border-radius: 16px;
        background: linear-gradient(180deg, color-mix(in srgb, var(--card) 88%, var(--muted) 12%) 0%, color-mix(in srgb, var(--card) 72%, var(--muted) 28%) 100%);
        box-shadow: var(--card-shadow);
        padding: 1.25rem;
    }

    .dashboard-filter-form {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
        gap: 1rem;
        align-items: end;
    }

    .dashboard-filter-help {
        margin-top: 0.65rem;
        font-size: 0.88rem;
        color: var(--muted-foreground);
    }

    .donor-dashboard-card {
        position: relative;
        overflow: hidden;
        min-height: 132px;
        padding: 1.5rem;
        border-radius: 16px;
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 52%, #3b82f6 100%);
        color: #eff6ff;
        box-shadow: 0 20px 45px -30px rgba(37, 99, 235, 0.9);
    }

    .donor-dashboard-card::after {
        content: "";
        position: absolute;
        inset: auto -40px -50px auto;
        width: 140px;
        height: 140px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
    }

    .donor-card-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
    }

    .donor-card-icon {
        width: 52px;
        height: 52px;
        border-radius: 999px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.17);
        color: #ffffff;
        backdrop-filter: blur(6px);
    }

    .donor-card-icon svg,
    .donor-card-icon .currency-icon {
        width: 24px;
        height: 24px;
    }

    .donor-card-icon .currency-icon {
        font-size: 1.45rem;
        opacity: 1;
    }

    .donor-card-label {
        font-size: 0.85rem;
        font-weight: 500;
        color: rgba(239, 246, 255, 0.9);
        margin-bottom: 0.35rem;
    }

    .donor-card-value {
        font-size: clamp(1.8rem, 2vw, 2.35rem);
        line-height: 1.05;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.04em;
    }

    .donor-card-meta {
        display: inline-block;
        margin-left: 0.35rem;
        font-size: 0.95rem;
        font-weight: 500;
        color: rgba(219, 234, 254, 0.95);
        letter-spacing: 0;
    }

    .donor-card-note {
        margin-top: 0.4rem;
        font-size: 0.82rem;
        color: rgba(219, 234, 254, 0.9);
    }

    .donor-span-4 {
        grid-column: span 4;
    }

    .donor-span-3 {
        grid-column: span 3;
    }

    .balance-summary-card {
        border: 1px solid var(--border);
        border-radius: 18px;
        background: linear-gradient(180deg, var(--card) 0%, color-mix(in srgb, var(--card) 78%, var(--muted) 22%) 100%);
        box-shadow: var(--card-shadow-hover);
        overflow: hidden;
    }

    .balance-summary-header {
        padding: 1.25rem 1.5rem 1rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .balance-summary-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--card-foreground);
        letter-spacing: -0.02em;
    }

    .balance-summary-subtitle {
        margin-top: 0.25rem;
        font-size: 0.9rem;
        color: var(--muted-foreground);
    }

    .balance-summary-grid {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 1rem;
        padding: 1.25rem 1.5rem 1.5rem;
    }

    .balance-summary-block {
        border: 1px solid var(--border);
        border-radius: 14px;
        background: color-mix(in srgb, var(--background) 35%, var(--card) 65%);
        padding: 1rem;
    }

    .balance-summary-block-wide {
        grid-column: span 6;
    }

    .balance-summary-block-full {
        grid-column: span 12;
    }

    .balance-summary-block-title {
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--muted-foreground);
        margin-bottom: 0.85rem;
    }

    .balance-summary-item + .balance-summary-item {
        margin-top: 0.85rem;
        padding-top: 0.85rem;
        border-top: 1px solid var(--border);
    }

    .balance-summary-label {
        font-size: 0.93rem;
        color: var(--muted-foreground);
        margin-bottom: 0.3rem;
    }

    .balance-summary-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--card-foreground);
        letter-spacing: -0.03em;
    }

    .balance-summary-unit {
        margin-left: 0.35rem;
        font-size: 0.92rem;
        font-weight: 600;
        color: var(--muted-foreground);
    }

    .balance-summary-equation {
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px dashed var(--border);
        font-size: 0.82rem;
        color: var(--muted-foreground);
    }

    .balance-summary-highlight {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .balance-summary-stat {
        border-radius: 14px;
        padding: 1rem 1.1rem;
        background: linear-gradient(180deg, color-mix(in srgb, var(--muted) 82%, var(--card) 18%) 0%, var(--card) 100%);
        border: 1px solid var(--border);
    }

    .balance-summary-stat-label {
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--muted-foreground);
        margin-bottom: 0.45rem;
    }

    .balance-summary-stat-value {
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--card-foreground);
    }

    .balance-summary-stat-value.positive {
        color: var(--success);
    }

    .balance-summary-stat-value.negative {
        color: var(--destructive);
    }

    .payment-method-balance-card {
        border: 1px solid var(--border);
        border-radius: 18px;
        background: linear-gradient(180deg, var(--card) 0%, color-mix(in srgb, var(--card) 78%, var(--muted) 22%) 100%);
        box-shadow: var(--card-shadow-hover);
        overflow: hidden;
    }

    .payment-method-balance-header {
        padding: 1.25rem 1.5rem 1rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .payment-method-balance-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--card-foreground);
        letter-spacing: -0.02em;
    }

    .payment-method-balance-subtitle {
        margin-top: 0.25rem;
        font-size: 0.9rem;
        color: var(--muted-foreground);
    }

    .payment-method-balance-body {
        padding: 1rem 1.5rem 1.5rem;
    }

    .payment-method-balance-table {
        display: grid;
        gap: 0.65rem;
    }

    .payment-method-balance-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 1rem;
        align-items: center;
        padding: 0.85rem 0;
        border-bottom: 1px solid var(--border);
    }

    .payment-method-balance-row.header {
        padding-top: 0;
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--muted-foreground);
    }

    .payment-method-balance-row.total {
        border-bottom: 0;
        padding-bottom: 0;
        margin-top: 0.35rem;
    }

    .payment-method-balance-name {
        font-size: 1rem;
        color: var(--card-foreground);
        font-weight: 600;
    }

    .payment-method-balance-amount {
        font-size: 1.25rem;
        color: var(--card-foreground);
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .payment-method-balance-empty {
        padding: 1rem 0;
        color: var(--muted-foreground);
        font-size: 0.95rem;
    }

    .dashboard-chart-layout {
        display: grid;
        grid-template-columns: 140px minmax(0, 1fr);
        gap: 1.25rem;
        align-items: center;
    }

    .dashboard-chart-figure {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dashboard-chart-legend {
        min-width: 0;
    }

    .dashboard-chart-legend-list {
        display: flex;
        flex-direction: column;
        gap: 0.625rem;
    }

    .dashboard-chart-legend-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        min-width: 0;
    }

    .dashboard-chart-legend-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 0;
    }

    .dashboard-chart-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 9999px;
        display: inline-block;
        flex: 0 0 10px;
    }

    .dashboard-chart-legend-text {
        font-size: 0.9375rem;
        color: var(--foreground);
        min-width: 0;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .dashboard-chart-legend-value {
        font-size: 0.9375rem;
        color: var(--muted-foreground);
        text-align: right;
        flex: 0 0 auto;
        white-space: nowrap;
    }

    .dashboard-chart-total {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        gap: 1rem;
    }

    @media (max-width: 1200px) {
        .donor-span-4,
        .donor-span-3 {
            grid-column: span 6;
        }
    }

    @media (max-width: 768px) {
        .dashboard-filter-form {
            grid-template-columns: 1fr;
        }

        .donor-dashboard-grid {
            grid-template-columns: 1fr;
        }

        .donor-span-4,
        .donor-span-3 {
            grid-column: span 1;
        }

        .donor-dashboard-card {
            min-height: 118px;
            padding: 1.2rem;
        }

        .donor-card-value {
            font-size: 1.85rem;
        }

        .balance-summary-grid,
        .balance-summary-highlight {
            grid-template-columns: 1fr;
        }

        .balance-summary-block-wide,
        .balance-summary-block-full {
            grid-column: span 12;
        }

        .dashboard-chart-layout {
            grid-template-columns: 1fr;
            justify-items: center;
        }

        .dashboard-chart-legend {
            width: 100%;
        }

        .dashboard-chart-legend-row {
            flex-direction: column;
            gap: 0.35rem;
        }

        .dashboard-chart-legend-value {
            padding-left: 1.125rem;
            text-align: left;
            white-space: normal;
        }
    }
</style>
@endpush

@section('content')
@php
    $metrics = $dashboardMetrics ?? [];
    $charts = $dashboardCharts ?? [];
    $paymentMethodBalances = $dashboardPaymentMethodBalances ?? ['items' => [], 'total' => 0];
    $lastPaymentMonth = $metrics['last_payment_month'] ?? null;
    $filters = $dashboardFilters ?? [];
    $yearOptions = $filters['year_options'] ?? [now()->year];
    $summary = [
        [
            'title' => 'Deposit Sources',
            'column' => 'wide',
            'items' => [
                ['label' => 'Total Monthly Deposit', 'value' => (float) ($metrics['summary_total_monthly_deposit'] ?? 0)],
                ['label' => 'Total Special Deposit', 'value' => (float) ($metrics['summary_total_special_deposit'] ?? 0)],
            ],
            'equation' => 'Monthly Deposit + Special Deposit = Core Deposit',
        ],
        [
            'title' => 'Income and Expense Flow',
            'column' => 'wide',
            'items' => [
                ['label' => 'Total Income', 'value' => (float) ($metrics['summary_total_income'] ?? 0)],
                ['label' => 'Total Expenses', 'value' => (float) ($metrics['summary_total_expenses'] ?? 0)],
            ],
            'equation' => 'Income is added to the core deposit, while expenses are deducted from it.',
        ],
        [
            'title' => 'Working Balance',
            'column' => 'wide',
            'items' => [
                ['label' => 'Total Available Before Expense', 'value' => (float) ($metrics['summary_total_deposit'] ?? 0)],
                ['label' => 'Current Balance Without Advance', 'value' => (float) ($metrics['summary_current_balance_without_advance'] ?? 0)],
            ],
            'equation' => 'Monthly Deposit + Special Deposit + Income - Expenses = Current Balance Without Advance',
        ],
        [
            'title' => 'Advance Position',
            'column' => 'wide',
            'items' => [
                ['label' => 'Current Advance Balance', 'value' => (float) ($metrics['summary_current_advance_balance'] ?? 0)],
                ['label' => 'Current Balance With Advance', 'value' => (float) ($metrics['summary_current_balance_with_advance'] ?? 0)],
            ],
            'equation' => 'Current Balance Without Advance + Current Advance Balance = Current Balance With Advance',
        ],
    ];
@endphp

<div class="donor-dashboard">
    <div class="donor-dashboard-header">
        <div>
            <h1 class="donor-dashboard-title">Dashboard</h1>
            <p class="donor-dashboard-subtitle">A quick summary of your subscription, payments, dues, and account balance.</p>
        </div>
        <div class="donor-dashboard-actions">
            <a href="{{ route('donations.create') }}" class="btn btn-primary">Add Transaction</a>
            <a href="{{ route('donor-basic-info.edit') }}" class="btn btn-secondary">Update Basic Information</a>
        </div>
    </div>

    <div class="dashboard-filter-card">
        <form method="GET" action="{{ url()->current() }}" class="dashboard-filter-form">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="dashboard_year">Year</label>
                <select id="dashboard_year" name="year" class="form-select">
                    @foreach($yearOptions as $yearOption)
                        <option value="{{ $yearOption }}" {{ (int) ($filters['year'] ?? now()->year) === (int) $yearOption ? 'selected' : '' }}>{{ $yearOption }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="dashboard_from_date">From Date</label>
                <input
                    id="dashboard_from_date"
                    type="date"
                    name="from_date"
                    class="form-input"
                    value="{{ $filters['from_date'] ?? '' }}"
                >
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="dashboard_to_date">To Date</label>
                <input
                    id="dashboard_to_date"
                    type="date"
                    name="to_date"
                    class="form-input"
                    value="{{ $filters['to_date'] ?? '' }}"
                >
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="dashboard_filter_mode">View Mode</label>
                <input
                    id="dashboard_filter_mode"
                    type="text"
                    class="form-input"
                    value="{{ ($filters['is_custom_range'] ?? false) ? 'Custom Date Range' : 'Yearly Summary' }}"
                    readonly
                >
            </div>

            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">Apply Filter</button>
                <a href="{{ url()->current() }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <p class="dashboard-filter-help">
            The dashboard shows {{ ($filters['is_custom_range'] ?? false) ? 'the selected date range' : 'the current year by default' }}. Add both dates to review any previous period.
        </p>
    </div>

    <div class="donor-dashboard-grid">
        <div class="donor-dashboard-card donor-span-3">
            <div class="donor-card-inner">
                <div class="donor-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                        <path d="M3 10h18"></path>
                    </svg>
                </div>
                <div>
                    <div class="donor-card-label">Last Payment Month</div>
                    <div class="donor-card-value" style="font-size: 1.75rem;">
                        {{ $lastPaymentMonth ? $lastPaymentMonth->format('F Y') : 'No Payment Yet' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="donor-dashboard-card donor-span-3">
            <div class="donor-card-inner">
                <div class="donor-card-icon">
                    <span class="currency-icon" aria-hidden="true">৳</span>
                </div>
                <div>
                    <div class="donor-card-label">Monthly Subscription</div>
                    <div class="donor-card-value">
                        {{ number_format((float) ($metrics['monthly_subscription'] ?? 0), 0) }}<span class="donor-card-meta">taka</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="donor-dashboard-card donor-span-3">
            <div class="donor-card-inner">
                <div class="donor-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M8 2v4"></path>
                        <path d="M16 2v4"></path>
                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                        <path d="M3 10h18"></path>
                    </svg>
                </div>
                <div>
                    <div class="donor-card-label">Due Month</div>
                    <div class="donor-card-value">
                        {{ number_format((int) ($metrics['due_month_count'] ?? 0)) }}<span class="donor-card-meta">Month</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="donor-dashboard-card donor-span-3">
            <div class="donor-card-inner">
                <div class="donor-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 3"></path>
                    </svg>
                </div>
                <div>
                    <div class="donor-card-label">Total Due</div>
                    <div class="donor-card-value">
                        {{ number_format((float) ($metrics['total_due'] ?? 0), 0) }}<span class="donor-card-meta">taka</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="donor-dashboard-card donor-span-4">
            <div class="donor-card-inner">
                <div class="donor-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <div>
                    <div class="donor-card-label">Total Users</div>
                    <div class="donor-card-value">
                        {{ number_format((int) ($metrics['total_donors'] ?? 0)) }}<span class="donor-card-meta">Person</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="donor-dashboard-card donor-span-4">
            <div class="donor-card-inner">
                <div class="donor-card-icon">
                    <span class="currency-icon" aria-hidden="true">৳</span>
                </div>
                <div>
                    <div class="donor-card-label">My Total Monthly Deposit</div>
                    <div class="donor-card-value">
                        {{ number_format((float) ($metrics['total_monthly_deposit'] ?? 0), 2) }}<span class="donor-card-meta">taka</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="donor-dashboard-card donor-span-4">
            <div class="donor-card-inner">
                <div class="donor-card-icon">
                    <span class="currency-icon" aria-hidden="true">৳</span>
                </div>
                <div>
                    <div class="donor-card-label">My Total Special Deposit</div>
                    <div class="donor-card-value">
                        {{ number_format((float) ($metrics['total_special_deposit'] ?? 0), 2) }}<span class="donor-card-meta">taka</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="donor-dashboard-card donor-span-4">
            <div class="donor-card-inner">
                <div class="donor-card-icon">
                    <span class="currency-icon" aria-hidden="true">৳</span>
                </div>
                <div>
                    <div class="donor-card-label">My Current Deposit Without Advance</div>
                    <div class="donor-card-value">
                        {{ number_format((float) ($metrics['current_balance_without_advance'] ?? 0), 2) }}<span class="donor-card-meta">taka</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="donor-dashboard-card donor-span-4">
            <div class="donor-card-inner">
                <div class="donor-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 12V7a2 2 0 0 0-2-2h-3"></path>
                        <path d="M4 12v5a2 2 0 0 0 2 2h3"></path>
                        <path d="M16 16l4-4-4-4"></path>
                        <path d="M8 8L4 12l4 4"></path>
                    </svg>
                </div>
                <div>
                    <div class="donor-card-label">My Current Advance Balance</div>
                    <div class="donor-card-value">
                        {{ number_format((float) ($metrics['current_advance_balance'] ?? 0), 2) }}<span class="donor-card-meta">taka</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="donor-dashboard-card donor-span-4">
            <div class="donor-card-inner">
                <div class="donor-card-icon">
                    <span class="currency-icon" aria-hidden="true">৳</span>
                </div>
                <div>
                    <div class="donor-card-label">My Current Deposit With Advance</div>
                    <div class="donor-card-value">
                        {{ number_format((float) ($metrics['current_balance_with_advance'] ?? 0), 2) }}<span class="donor-card-meta">taka</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(($user?->can_view_balance_summary ?? false))
    <div class="balance-summary-card">
        <div class="balance-summary-header">
            <div>
                <div class="balance-summary-title">Balance Summary</div>
                <p class="balance-summary-subtitle">Structured from deposit sources to final closing balance so the filtered totals are easier to understand.</p>
            </div>
            <span class="badge badge-secondary">Access Enabled</span>
        </div>

        <div class="balance-summary-grid">
            <div class="balance-summary-block balance-summary-block-full">
                <div class="balance-summary-block-title">Quick View</div>
                <div class="balance-summary-highlight">
                    <div class="balance-summary-stat">
                        <div class="balance-summary-stat-label">Core Deposit</div>
                        <div class="balance-summary-stat-value">
                            {{ number_format((float) (($metrics['summary_total_monthly_deposit'] ?? 0) + ($metrics['summary_total_special_deposit'] ?? 0)), 2) }}<span class="balance-summary-unit">Taka</span>
                        </div>
                    </div>
                    <div class="balance-summary-stat">
                        <div class="balance-summary-stat-label">Net Flow</div>
                        <div class="balance-summary-stat-value {{ ((float) ($metrics['summary_total_income'] ?? 0) - (float) ($metrics['summary_total_expenses'] ?? 0)) >= 0 ? 'positive' : 'negative' }}">
                            {{ number_format((float) (($metrics['summary_total_income'] ?? 0) - ($metrics['summary_total_expenses'] ?? 0)), 2) }}<span class="balance-summary-unit">Taka</span>
                        </div>
                    </div>
                    <div class="balance-summary-stat">
                        <div class="balance-summary-stat-label">Closing Balance</div>
                        <div class="balance-summary-stat-value">
                            {{ number_format((float) ($metrics['summary_current_balance_with_advance'] ?? 0), 2) }}<span class="balance-summary-unit">Taka</span>
                        </div>
                    </div>
                </div>
            </div>

            @foreach($summary as $group)
                <div class="balance-summary-block balance-summary-block-{{ $group['column'] ?? 'wide' }}">
                    <div class="balance-summary-block-title">{{ $group['title'] }}</div>
                    @foreach($group['items'] as $item)
                        <div class="balance-summary-item">
                            <div class="balance-summary-label">{{ $item['label'] }}</div>
                            <div class="balance-summary-value">
                                {{ number_format((float) $item['value'], 2) }}<span class="balance-summary-unit">Taka</span>
                            </div>
                        </div>
                    @endforeach
                    @if(!empty($group['equation']))
                        <div class="balance-summary-equation">{{ $group['equation'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @endif

    @if(($user?->can_view_payment_method_balance ?? false))
    <div class="payment-method-balance-card">
        <div class="payment-method-balance-header">
            <div>
                <div class="payment-method-balance-title">Current Balance of All Payment Methods</div>
                <p class="payment-method-balance-subtitle">Approved inflow and outflow grouped by payment method for the selected dashboard filter.</p>
            </div>
            <span class="badge badge-secondary">Access Enabled</span>
        </div>

        <div class="payment-method-balance-body">
            <div class="payment-method-balance-table">
                <div class="payment-method-balance-row header">
                    <div>Payment Method Name</div>
                    <div>Amount</div>
                </div>

                @forelse(($paymentMethodBalances['items'] ?? []) as $item)
                    <div class="payment-method-balance-row">
                        <div class="payment-method-balance-name">{{ $item['name'] }}</div>
                        <div class="payment-method-balance-amount">{{ number_format((float) $item['amount'], 2) }}<span class="balance-summary-unit">Taka</span></div>
                    </div>
                @empty
                    <div class="payment-method-balance-empty">No payment method balance found for the selected filter.</div>
                @endforelse

                <div class="payment-method-balance-row total">
                    <div class="payment-method-balance-name">Total</div>
                    <div class="payment-method-balance-amount">{{ number_format((float) ($paymentMethodBalances['total'] ?? 0), 2) }}<span class="balance-summary-unit">Taka</span></div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="grid-2">
        @if(($user?->can_view_income_chart ?? false))
        <div class="card">
            <div class="card-header">
                <h3 class="card-title" style="font-size: 1.0625rem;">Income Chart</h3>
                <span class="badge badge-secondary">Pie</span>
            </div>
            <div class="card-body">
                <div class="dashboard-chart-layout">
                    <div class="dashboard-chart-figure">
                        <svg viewBox="0 0 70 70" width="132" height="132" style="display:block;">
                            <circle cx="35" cy="35" r="15.915" fill="transparent" stroke="var(--border)" stroke-width="32"></circle>
                            @php($incomeOffset = 25)
                            @foreach(($charts['income']['slices'] ?? []) as $slice)
                                <circle
                                    cx="35" cy="35" r="15.915"
                                    fill="transparent"
                                    stroke="currentColor"
                                    stroke-width="32"
                                    stroke-dasharray="{{ $slice['pct'] }} {{ 100 - $slice['pct'] }}"
                                    stroke-dashoffset="{{ $incomeOffset }}"
                                    stroke-linecap="butt"
                                    style="color: {{ $slice['color'] }};"
                                ></circle>
                                @php($incomeOffset -= $slice['pct'])
                            @endforeach
                        </svg>
                    </div>

                    <div class="dashboard-chart-legend">
                        <div class="dashboard-chart-legend-list">
                            @foreach(($charts['income']['slices'] ?? []) as $slice)
                                <div class="dashboard-chart-legend-row">
                                    <div class="dashboard-chart-legend-label">
                                        <span class="dashboard-chart-legend-dot" style="background: {{ $slice['color'] }};"></span>
                                        <span class="dashboard-chart-legend-text">{{ $slice['label'] }}</span>
                                    </div>
                                    <div class="dashboard-chart-legend-value">{{ number_format((float) $slice['amount'], 2) }} ({{ $slice['pct'] }}%)</div>
                                </div>
                            @endforeach
                        </div>
                        <div class="dashboard-chart-total">
                            <span style="font-size: 0.875rem; color: var(--muted-foreground);">Total</span>
                            <strong style="font-size: 0.9375rem;">{{ number_format((float) ($charts['income']['total'] ?? 0), 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if(($user?->can_view_expense_chart ?? false))
        <div class="card">
            <div class="card-header">
                <h3 class="card-title" style="font-size: 1.0625rem;">Expense Chart</h3>
                <span class="badge badge-secondary">Pie</span>
            </div>
            <div class="card-body">
                <div class="dashboard-chart-layout">
                    <div class="dashboard-chart-figure">
                        <svg viewBox="0 0 70 70" width="132" height="132" style="display:block;">
                            <circle cx="35" cy="35" r="15.915" fill="transparent" stroke="var(--border)" stroke-width="32"></circle>
                            @php($expenseOffset = 25)
                            @foreach(($charts['expense']['slices'] ?? []) as $slice)
                                <circle
                                    cx="35" cy="35" r="15.915"
                                    fill="transparent"
                                    stroke="currentColor"
                                    stroke-width="32"
                                    stroke-dasharray="{{ $slice['pct'] }} {{ 100 - $slice['pct'] }}"
                                    stroke-dashoffset="{{ $expenseOffset }}"
                                    stroke-linecap="butt"
                                    style="color: {{ $slice['color'] }};"
                                ></circle>
                                @php($expenseOffset -= $slice['pct'])
                            @endforeach
                        </svg>
                    </div>

                    <div class="dashboard-chart-legend">
                        <div class="dashboard-chart-legend-list">
                            @foreach(($charts['expense']['slices'] ?? []) as $slice)
                                <div class="dashboard-chart-legend-row">
                                    <div class="dashboard-chart-legend-label">
                                        <span class="dashboard-chart-legend-dot" style="background: {{ $slice['color'] }};"></span>
                                        <span class="dashboard-chart-legend-text">{{ $slice['label'] }}</span>
                                    </div>
                                    <div class="dashboard-chart-legend-value">{{ number_format((float) $slice['amount'], 2) }} ({{ $slice['pct'] }}%)</div>
                                </div>
                            @endforeach
                        </div>
                        <div class="dashboard-chart-total">
                            <span style="font-size: 0.875rem; color: var(--muted-foreground);">Total</span>
                            <strong style="font-size: 0.9375rem;">{{ number_format((float) ($charts['expense']['total'] ?? 0), 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
