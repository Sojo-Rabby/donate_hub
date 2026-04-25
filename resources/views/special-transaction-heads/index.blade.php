@extends('tyro-dashboard::layouts.admin')

@section('title', 'Special Transaction Head List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Special Transaction Head</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Special Transaction Head List</h1>
            <p class="page-description">Manage special transaction heads and their display order.</p>
        </div>
        <a href="{{ route('special-transaction-heads.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12" />
            </svg>
            Add Special Transaction Head
        </a>
    </div>
</div>

<div class="card">
    @if($heads->count())
        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    <th style="width: 80px;">SN</th>
                    <th style="width: 140px;">Order</th>
                    <th>Special Transaction Head</th>
                    <th style="width: 140px;">Status</th>
                    <th style="width: 140px;">Move</th>
                    <th style="text-align: right; width: 170px;">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($heads as $head)
                    <tr>
                        <td>{{ $heads->firstItem() + $loop->index }}</td>
                        <td>{{ $head->order_number }}</td>
                        <td>{{ $head->name }}</td>
                        <td>
                            <form action="{{ route('special-transaction-heads.toggle-status', $head) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="badge {{ $head->is_active ? 'badge-success' : 'badge-secondary' }}"
                                    title="Click to toggle status"
                                    style="border:none; cursor:pointer;"
                                >
                                    {{ $head->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <form action="{{ route('special-transaction-heads.move-up', $head) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="action-btn action-btn-success" title="Move up">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12l7-7 7 7" />
                                        </svg>
                                    </button>
                                </form>
                                <form action="{{ route('special-transaction-heads.move-down', $head) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="action-btn action-btn-warning" title="Move down">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 12l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons" style="justify-content: flex-end;">
                                <a href="{{ route('special-transaction-heads.edit', $head) }}" class="action-btn action-btn-primary" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>
                                </a>
                                <form action="{{ route('special-transaction-heads.destroy', $head) }}" method="POST" id="delete-special-transaction-head-{{ $head->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="action-btn action-btn-danger" onclick="event.preventDefault(); showDanger('Delete Special Transaction Head', 'Are you sure you want to delete this special transaction head?').then(confirmed => { if(confirmed) document.getElementById('delete-special-transaction-head-{{ $head->id }}').submit(); })">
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

        @if($heads->hasPages())
            <div class="pagination">
                {{ $heads->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No special transaction heads found</h3>
            <p class="empty-state-description">Create your first special transaction head.</p>
            <a href="{{ route('special-transaction-heads.create') }}" class="btn btn-primary">Add Special Transaction Head</a>
        </div>
    @endif
</div>
@endsection
