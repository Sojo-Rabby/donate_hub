@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Add Expense / Payment Head')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('expense-payment.index') }}">Expense / Payment</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('expense-payment.heads.index') }}">Expense / Payment Head List</a>
<span class="breadcrumb-separator">/</span>
<span>Add Expense / Payment Head</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Add Expense / Payment Head</h1>
            <p class="page-description">Create a new expense / payment head.</p>
        </div>
        <a href="{{ route('expense-payment.heads.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to List
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('expense-payment.heads.store') }}" method="POST">
        @csrf

        <div class="card-body">
            <div class="form-group">
                <label for="order_number" class="form-label">Order Number</label>
                <input
                    id="order_number"
                    name="order_number"
                    type="number"
                    min="1"
                    class="form-input @error('order_number') is-invalid @enderror"
                    value="{{ old('order_number', 1) }}"
                    required
                >
                @error('order_number')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Expense / Payment Head</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="form-input @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    placeholder="Enter expense / payment head name"
                    required
                >
                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="is_active">Status</label>
                <label style="display:flex; align-items:center; gap:.5rem;">
                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span>Active</span>
                </label>
            </div>
        </div>

        <div class="card-footer" style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary">Save Expense / Payment Head</button>
            <a href="{{ route('expense-payment.heads.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
