@extends('tyro-dashboard::layouts.admin')

@section('title', 'Edit Special Transaction Head')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('special-transaction-heads.index') }}">Special Transaction Head</a>
<span class="breadcrumb-separator">/</span>
<span>Edit Special Transaction Head</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Edit Special Transaction Head</h1>
            <p class="page-description">Update the special transaction head.</p>
        </div>
        <a href="{{ route('special-transaction-heads.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to List
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('special-transaction-heads.update', $head) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="form-group">
                <label for="order_number" class="form-label">Order Number</label>
                <input id="order_number" name="order_number" type="number" min="1" class="form-input @error('order_number') is-invalid @enderror" value="{{ old('order_number', $head->order_number) }}" required>
                @error('order_number')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Special Transaction Head</label>
                <input id="name" name="name" type="text" class="form-input @error('name') is-invalid @enderror" value="{{ old('name', $head->name) }}" required>
                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="is_active">Status</label>
                <label style="display:flex; align-items:center; gap:.5rem;">
                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $head->is_active) ? 'checked' : '' }}>
                    <span>Active</span>
                </label>
            </div>
        </div>

        <div class="card-footer" style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary">Update Special Transaction Head</button>
            <a href="{{ route('special-transaction-heads.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
