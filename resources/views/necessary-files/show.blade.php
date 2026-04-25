@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'View Necessary PDF/Image File')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('necessary-files.index') }}">Necessary PDF/Image File List</a>
<span class="breadcrumb-separator">/</span>
<span>View File</span>
@endsection

@push('styles')
@if($necessaryFile->file_type === 'pdf')
<style>
    .pdf-frame {
        width: 100%;
        min-height: 80vh;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: white;
    }

    .pdf-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 80vh;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--card);
        color: var(--muted-foreground);
        font-size: 0.9375rem;
    }
</style>
@endif
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">{{ $necessaryFile->title }}</h1>
            <p class="page-description">{{ $necessaryFile->original_name }}</p>
        </div>
        <div style="display:flex; gap:.75rem;">
            <a href="{{ route('necessary-files.download', $necessaryFile) }}" class="btn btn-secondary">Download</a>
            <a href="{{ route('necessary-files.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($necessaryFile->file_type === 'pdf')
            <div id="pdf-loading" class="pdf-loading">Loading PDF viewer...</div>
            <iframe
                id="pdf-frame"
                title="{{ $necessaryFile->title }}"
                class="pdf-frame"
                style="display:none;"
            ></iframe>
        @else
            <div style="display:flex; justify-content:center;">
                <img
                    src="{{ $necessaryFile->file_path }}"
                    alt="{{ $necessaryFile->title }}"
                    style="max-width: 100%; max-height: 80vh; border: 1px solid var(--border); border-radius: 12px; background: #fff;"
                >
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@if($necessaryFile->file_type === 'pdf')
<script>
    document.addEventListener('DOMContentLoaded', async function () {
        const frame = document.getElementById('pdf-frame');
        const loading = document.getElementById('pdf-loading');

        if (!frame || !loading) {
            return;
        }

        try {
            const response = await fetch(@json(route('necessary-files.stream', $necessaryFile)), {
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error('Unable to load PDF.');
            }

            const blob = await response.blob();
            const blobUrl = URL.createObjectURL(blob);

            frame.src = blobUrl + '#toolbar=1&navpanes=1&scrollbar=1';
            frame.style.display = 'block';
            loading.style.display = 'none';

            window.addEventListener('beforeunload', function () {
                URL.revokeObjectURL(blobUrl);
            }, { once: true });
        } catch (error) {
            loading.innerHTML = 'Unable to load PDF preview. <a href="{{ route('necessary-files.download', $necessaryFile) }}" style="color: var(--primary); text-decoration: underline;">Download instead</a>.';
        }
    });
</script>
@endif
@endpush
