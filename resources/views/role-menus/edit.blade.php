@extends('tyro-dashboard::layouts.admin')

@section('title', 'Edit Role Menu Permissions')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('role-menus.index') }}">Role Menu Permissions</a>
<span class="breadcrumb-separator">/</span>
<span>{{ $role->name }}</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Manage Menus: {{ $role->name }}</h1>
            <p class="page-description">Select which menus this role can access.</p>
        </div>
        <a href="{{ route('role-menus.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="card">
    <form action="{{ route('role-menus.update', $role) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            @if($menus->count())
                <div class="checkbox-list">
                    @foreach($menus as $menu)
                        <label class="checkbox-item">
                            <input
                                type="checkbox"
                                name="menu_ids[]"
                                value="{{ $menu->id }}"
                                class="checkbox-input"
                                {{ in_array($menu->id, old('menu_ids', $assignedMenuIds), true) ? 'checked' : '' }}
                            >
                            <div class="checkbox-item-content">
                                <div class="checkbox-item-title">{{ $menu->name }}</div>
                                <div class="checkbox-item-description">
                                    key: <code>{{ $menu->key }}</code> | route: <code>{{ $menu->route_name }}</code>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <h3 class="empty-state-title">No menus found</h3>
                    <p class="empty-state-description">Run seeders to generate default menus.</p>
                </div>
            @endif

            @error('menu_ids')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="card-footer" style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary">Save Permissions</button>
            <a href="{{ route('role-menus.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
