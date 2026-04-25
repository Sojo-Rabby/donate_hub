@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Necessary PDF/Image File List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Necessary PDF/Image File List</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Necessary PDF/Image File List</h1>
            <p class="page-description">{{ $isAdmin ? 'Upload and manage PDF or image files for the app.' : 'View and download the PDF or image files shared for donors.' }}</p>
        </div>
        @if($isAdmin)
        <a href="{{ route('necessary-files.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12" />
            </svg>
            Add PDF/Image File
        </a>
        @endif
    </div>
</div>

<div class="card">
    @if($necessaryFiles->count())
        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    <th style="width: 80px;">SL</th>
                    <th style="width: 110px;">Order</th>
                    <th>PDF/Image File Name</th>
                    <th style="min-width: 280px;">PDF/Image File Link</th>
                    <th style="width: 130px;">Type</th>
                    <th style="width: 130px;">View</th>
                    <th style="width: 140px;">Download</th>
                    @if($isAdmin)
                    <th style="text-align: right; width: 170px;">Action</th>
                    @endif
                </tr>
                </thead>
                <tbody>
                @foreach($necessaryFiles as $necessaryFile)
                    <tr>
                        <td>{{ $necessaryFiles->firstItem() + $loop->index }}</td>
                        <td>{{ $necessaryFile->order_number }}</td>
                        <td>
                            <strong>{{ $necessaryFile->title }}</strong>
                            <div style="font-size: 0.8125rem; color: var(--muted-foreground); margin-top: 0.25rem;">
                                {{ $necessaryFile->original_name }}
                            </div>
                        </td>
                        <td>
                            @if($necessaryFile->external_link)
                                <a
                                    href="{{ $necessaryFile->external_link }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    style="color: var(--primary); text-decoration: none; word-break: break-all;"
                                >
                                    {{ $necessaryFile->external_link }}
                                </a>
                            @else
                                <span style="color: var(--muted-foreground);">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $necessaryFile->file_type === 'pdf' ? 'badge-danger' : 'badge-info' }}">
                                {{ strtoupper($necessaryFile->file_type) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('necessary-files.show', $necessaryFile) }}" class="btn btn-sm btn-primary" target="_blank">
                                View
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('necessary-files.download', $necessaryFile) }}" class="btn btn-sm btn-secondary">Download</a>
                        </td>
                        @if($isAdmin)
                        <td>
                            <div class="action-buttons" style="justify-content: flex-end;">
                                <a href="{{ route('necessary-files.edit', $necessaryFile) }}" class="action-btn action-btn-primary" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>
                                </a>
                                <form action="{{ route('necessary-files.destroy', $necessaryFile) }}" method="POST" id="delete-necessary-file-{{ $necessaryFile->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="action-btn action-btn-danger" onclick="event.preventDefault(); showDanger('Delete File', 'Are you sure you want to delete this file?').then(confirmed => { if(confirmed) document.getElementById('delete-necessary-file-{{ $necessaryFile->id }}').submit(); })">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @if($necessaryFiles->hasPages())
            <div class="pagination">
                {{ $necessaryFiles->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No files found</h3>
            <p class="empty-state-description">{{ $isAdmin ? 'Add your first PDF or image file.' : 'No PDF or image files have been published yet.' }}</p>
            @if($isAdmin)
            <a href="{{ route('necessary-files.create') }}" class="btn btn-primary">Add PDF/Image File</a>
            @endif
        </div>
    @endif
</div>
@endsection
