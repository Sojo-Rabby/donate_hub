@extends('tyro-dashboard::layouts.admin')

@section('title', 'Edit Necessary PDF/Image File')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('necessary-files.index') }}">Necessary PDF/Image File List</a>
<span class="breadcrumb-separator">/</span>
<span>Edit PDF/Image File</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Edit Necessary PDF/Image File</h1>
            <p class="page-description">Update the file information or replace the upload.</p>
        </div>
        <a href="{{ route('necessary-files.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to List
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('necessary-files.update', $necessaryFile) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="form-group">
                <label for="order_number" class="form-label">Order Number</label>
                <input id="order_number" name="order_number" type="number" min="1" class="form-input @error('order_number') is-invalid @enderror" value="{{ old('order_number', $necessaryFile->order_number) }}" required>
                @error('order_number')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="title" class="form-label">PDF/Image File Name</label>
                <input id="title" name="title" type="text" class="form-input @error('title') is-invalid @enderror" value="{{ old('title', $necessaryFile->title) }}" required>
                @error('title')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="external_link" class="form-label">PDF/Image File Link</label>
                <input id="external_link" name="external_link" type="url" class="form-input @error('external_link') is-invalid @enderror" value="{{ old('external_link', $necessaryFile->external_link) }}" placeholder="https://example.com/your-file-link">
                <span class="form-hint">Optional. Add or update an external file link.</span>
                @error('external_link')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="upload_file" class="form-label">Replace PDF/Image File</label>
                <input id="upload_file" name="upload_file" type="file" class="form-input @error('upload_file') is-invalid @enderror" accept=".pdf,image/*">
                <span class="form-hint">Leave empty to keep the current file. Current file: {{ $necessaryFile->original_name }}</span>
                @error('upload_file')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="card-footer" style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary">Update File</button>
            <a href="{{ route('necessary-files.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
