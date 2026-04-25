@extends('tyro-dashboard::layouts.admin')

@section('title', 'Role Menu Permissions')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Role Menu Permissions</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Role Menu Permissions</h1>
            <p class="page-description">Assign sidebar menu access to each role.</p>
        </div>
    </div>
</div>

<div class="card">
    @if($roles->count())
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Slug</th>
                        <th>Assigned Menus</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                        <tr>
                            <td><strong>{{ $role->name }}</strong></td>
                            <td><code>{{ $role->slug }}</code></td>
                            <td>{{ (int) ($menuCounts[$role->id] ?? 0) }}</td>
                            <td>
                                <div class="action-buttons" style="justify-content: flex-end;">
                                    <a href="{{ route('role-menus.edit', $role) }}" class="btn btn-sm btn-primary">Manage Menus</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No roles found</h3>
            <p class="empty-state-description">Create roles first from role management.</p>
        </div>
    @endif
</div>
@endsection
