@extends('tyro-dashboard::layouts.admin')

@section('title', 'Edit Payment Method')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('payment-methods.index') }}">Payment Method</a>
<span class="breadcrumb-separator">/</span>
<span>Edit Payment Method</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Edit Payment Method</h1>
            <p class="page-description">Update payment method information and display order.</p>
        </div>
        <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to List
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('payment-methods.update', $paymentMethod) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="form-group">
                <label for="order_number" class="form-label">Order Number</label>
                <input
                    id="order_number"
                    name="order_number"
                    type="number"
                    min="1"
                    class="form-input @error('order_number') is-invalid @enderror"
                    value="{{ old('order_number', $paymentMethod->order_number) }}"
                    placeholder="e.g. 1"
                    required
                >
                <span class="form-hint">Lower order numbers will show first in the payment method list.</span>
                @error('order_number')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Payment Method Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="form-input @error('name') is-invalid @enderror"
                    value="{{ old('name', $paymentMethod->name) }}"
                    placeholder="e.g. bKash, Nagad, Bank Account"
                    required
                >
                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="number" class="form-label">Payment Method Number</label>
                <input
                    id="number"
                    name="number"
                    type="text"
                    class="form-input @error('number') is-invalid @enderror"
                    value="{{ old('number', $paymentMethod->number) }}"
                    placeholder="e.g. 01745-458199"
                    required
                >
                @error('number')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="card-footer" style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary">Update Payment Method</button>
            <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
