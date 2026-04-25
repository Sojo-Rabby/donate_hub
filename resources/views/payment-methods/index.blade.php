@extends('tyro-dashboard::layouts.admin')

@section('title', 'Payment Method List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Payment Method</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Payment Method List</h1>
            <p class="page-description">Manage the payment methods available in this app.</p>
        </div>
        <a href="{{ route('payment-methods.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12" />
            </svg>
            Add Payment Method
        </a>
    </div>
</div>

<div class="card">
    @if($paymentMethods->count())
        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    <th style="width: 90px;">SL</th>
                    <th style="width: 140px;">Order Number</th>
                    <th>Payment Method Name</th>
                    <th>Payment Method Number</th>
                    <th style="text-align: right; width: 160px;">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($paymentMethods as $paymentMethod)
                    <tr>
                        <td>{{ $paymentMethods->firstItem() + $loop->index }}</td>
                        <td>{{ $paymentMethod->order_number }}</td>
                        <td>{{ $paymentMethod->name }}</td>
                        <td>{{ $paymentMethod->number }}</td>
                        <td>
                            <div class="action-buttons" style="justify-content: flex-end;">
                                <a href="{{ route('payment-methods.edit', $paymentMethod) }}" class="action-btn action-btn-primary" title="Edit payment method">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>
                                </a>
                                <form action="{{ route('payment-methods.destroy', $paymentMethod) }}" method="POST" id="delete-payment-method-{{ $paymentMethod->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="action-btn action-btn-danger" onclick="event.preventDefault(); showDanger('Delete Payment Method', 'Are you sure you want to delete this payment method?').then(confirmed => { if(confirmed) document.getElementById('delete-payment-method-{{ $paymentMethod->id }}').submit(); })">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @if($paymentMethods->hasPages())
            <div class="pagination">
                {{ $paymentMethods->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No payment methods found</h3>
            <p class="empty-state-description">Create your first payment method to show it in the list.</p>
            <a href="{{ route('payment-methods.create') }}" class="btn btn-primary">Add Payment Method</a>
        </div>
    @endif
</div>
@endsection
