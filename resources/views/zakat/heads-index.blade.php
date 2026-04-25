@extends('tyro-dashboard::layouts.admin')

@section('title', 'Zakat Head Management')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Zakat Head Management</span>
@endsection

@push('styles')
@include('zakat._styles')
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Zakat Head Management</h1>
            <p class="page-description">Create, edit, and disable Zakat heads shown in the donor panel.</p>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom:1rem;">
    <form method="POST" action="{{ route('zakat-heads.store') }}">
        @csrf
        <div class="card-body">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="head_name">Head Name</label>
                    <input id="head_name" name="head_name" class="form-input @error('head_name') is-invalid @enderror" value="{{ old('head_name') }}" placeholder="Poor Fund" required>
                    @error('head_name')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-select" required>
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="description">Description</label>
                <textarea id="description" name="description" rows="3" class="form-textarea">{{ old('description') }}</textarea>
            </div>
        </div>
        <div class="card-footer"><button class="btn btn-primary" type="submit">Create Zakat Head</button></div>
    </form>
</div>

<div class="card">
    @if($heads->count())
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Head</th><th>Description</th><th>Status</th><th>Created By</th><th style="text-align:right;">Action</th></tr></thead>
                <tbody>
                @foreach($heads as $head)
                    <tr>
                        <td><strong>{{ $head->head_name }}</strong></td>
                        <td>{{ $head->description ?: '-' }}</td>
                        <td>{{ $head->status === 'active' ? 'Active' : 'Inactive' }}</td>
                        <td>{{ $head->creator?->name ?? '-' }}</td>
                        <td>
                            <div class="zakat-actions">
                                <form method="POST" action="{{ route('zakat-heads.update', $head) }}" style="display:flex;gap:.5rem;flex-wrap:wrap;justify-content:flex-end;">
                                    @csrf
                                    @method('PUT')
                                    <input name="head_name" class="form-input" style="width:180px;" value="{{ $head->head_name }}" required>
                                    <input name="description" class="form-input" style="width:220px;" value="{{ $head->description }}">
                                    <select name="status" class="form-select" style="width:130px;">
                                        <option value="active" {{ $head->status === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $head->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <button class="btn btn-sm btn-primary" type="submit">Save</button>
                                </form>
                                <form method="POST" action="{{ route('zakat-heads.toggle-status', $head) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-secondary" type="submit">{{ $head->status === 'active' ? 'Disable' : 'Enable' }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if($heads->hasPages())<div class="pagination">{{ $heads->links() }}</div>@endif
    @else
        <div class="empty-state"><h3 class="empty-state-title">No Zakat heads found</h3><p class="empty-state-description">Create the first Zakat head to start collecting Zakat.</p></div>
    @endif
</div>
@endsection
