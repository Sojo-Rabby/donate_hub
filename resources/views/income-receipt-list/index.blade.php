@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Income / Receipt List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Income / Receipt List</span>
@endsection

@push('styles')
<style>
    .income-receipt-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
        align-items: end;
    }

    .income-receipt-table thead th {
        white-space: nowrap;
    }

    .income-receipt-table .wrap-cell {
        white-space: normal;
        min-width: 180px;
    }

    .income-receipt-total-row td {
        background-color: color-mix(in srgb, var(--primary), transparent 94%);
        font-weight: 600;
        border-top: 2px solid color-mix(in srgb, var(--primary), transparent 70%);
    }

    @media (max-width: 1100px) {
        .income-receipt-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 680px) {
        .income-receipt-filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Income / Receipt List</h1>
            <p class="page-description">View approved income and receipt records with filter and export support.</p>
        </div>
        <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
            <a href="{{ route('income-receipt-list.heads.index') }}" class="btn btn-secondary">
                Income Head
            </a>
            <a href="{{ route('income-receipt-list.create') }}" class="btn btn-primary">
                Add Income
            </a>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" action="{{ route('income-receipt-list.index') }}">
        <div class="card-body">
            <div class="income-receipt-filter-grid">
                <div class="form-group">
                    <label for="from_date" class="form-label">From Date</label>
                    <input id="from_date" name="from_date" type="date" class="form-input" value="{{ $filters['from_date'] }}">
                </div>

                <div class="form-group">
                    <label for="to_date" class="form-label">To Date</label>
                    <input id="to_date" name="to_date" type="date" class="form-input" value="{{ $filters['to_date'] }}">
                </div>

                <div class="form-group">
                    <label for="income_receipt_head_id" class="form-label">Income / Receipt Head</label>
                    <select id="income_receipt_head_id" name="income_receipt_head_id" class="form-select">
                        <option value="">All Heads</option>
                        @foreach($incomeReceiptHeads as $head)
                            <option value="{{ $head->id }}" {{ (int) $filters['income_receipt_head_id'] === (int) $head->id ? 'selected' : '' }}>
                                {{ $head->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if($canViewAll)
                    <div class="form-group">
                        <label for="paid_from" class="form-label">Paid From</label>
                        <select id="paid_from" name="paid_from" class="form-select income-paid-from-select">
                            <option value="">All Paid From</option>
                            @foreach($paidFromUsers as $listUser)
                                @php
                                    $isDonor = $listUser->roles->contains('slug', 'donor');
                                    $optionValue = $isDonor ? 'donor:'.$listUser->id : 'non-user:'.$listUser->name;
                                @endphp
                                <option value="{{ $optionValue }}" {{ $filters['paid_from'] === $optionValue ? 'selected' : '' }}>
                                    {{ $listUser->name }} ({{ $isDonor ? 'Donor' : 'Non User' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="form-group">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" name="search" type="text" class="form-input" value="{{ $filters['search'] }}" placeholder="Head, payment method, note, user">
                </div>

                <div class="form-group" style="display:flex; gap:.75rem; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">Find</button>
                    <a href="{{ route('income-receipt-list.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body" style="display:flex; justify-content:space-between; gap:1rem; align-items:center; flex-wrap:wrap; border-bottom:1px solid var(--border);">
        <a
            href="{{ route('income-receipt-list.export', request()->query()) }}"
            class="btn btn-primary"
            style="background:#2563eb; border-color:#2563eb;"
        >
            Export To Excel
        </a>

        <div style="font-size:.95rem; color:var(--muted-foreground);">
            {{ number_format($tableTotals['count']) }} record{{ $tableTotals['count'] === 1 ? '' : 's' }}
            |
            Total Tk {{ number_format((float) $tableTotals['amount'], 2) }}
        </div>
    </div>

    @if($transactions->count())
        <div class="table-container">
            <table class="table income-receipt-table">
                <thead>
                <tr>
                    <th>SN</th>
                    <th>Date</th>
                    @if($canViewAll)
                        <th>Paid From</th>
                    @endif
                    <th>Income / Receipt Head</th>
                    <th>Payment Method</th>
                    <th>Notes</th>
                    <th>Income / Receipt Amount</th>
                </tr>
                </thead>
                <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ $transactions->firstItem() + $loop->index }}</td>
                        <td>{{ optional($transaction->donation_date)->format('d/m/Y') }}</td>
                        @if($canViewAll)
                            <td>{{ $transaction->paidFromUser?->name ?? $transaction->paid_from_non_user ?? '-' }}</td>
                        @endif
                        <td class="wrap-cell">{{ $transaction->incomeReceiptHead?->name ?? '-' }}</td>
                        <td class="wrap-cell">{{ $transaction->paymentMethod?->name ?? '-' }}</td>
                        <td class="wrap-cell">{{ $transaction->note ?: '-' }}</td>
                        <td><strong>{{ rtrim(rtrim(number_format((float) $transaction->amount, 2, '.', ''), '0'), '.') }}</strong></td>
                    </tr>
                @endforeach
                <tr class="income-receipt-total-row">
                    <td colspan="{{ $canViewAll ? 6 : 5 }}">
                        Total
                        <span style="font-weight:500; color:var(--muted-foreground);">
                            ({{ number_format($tableTotals['count']) }} item{{ $tableTotals['count'] === 1 ? '' : 's' }})
                        </span>
                    </td>
                    <td><strong>{{ rtrim(rtrim(number_format((float) $tableTotals['amount'], 2, '.', ''), '0'), '.') }}</strong></td>
                </tr>
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="pagination">
                {{ $transactions->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No income / receipt records found</h3>
            <p class="empty-state-description">Try changing the filters to find approved receipt entries.</p>
        </div>
    @endif
</div>
@endsection
