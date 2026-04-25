@extends('tyro-dashboard::layouts.admin')

@section('title', 'App Info')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>App Info</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">App Info</h1>
            <p class="page-description">Set your app name and app logo.</p>
        </div>
    </div>
</div>

<div class="card">
    @if(empty($hasAppSettingsTable))
        <div class="card-body" style="border-bottom:1px solid var(--border);">
            <div style="padding:.875rem 1rem; border:1px solid #f5c2c7; background:#fff3cd; color:#664d03; border-radius:.5rem;">
                <strong>Setup required:</strong> app settings migration is not run yet, so app name/logo cannot be saved.
                <br>
                Run: <code>php artisan migrate --path=database/migrations/2026_04_17_223500_create_app_settings_table.php</code>
            </div>
        </div>
    @endif

    <form action="{{ route('app-info.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="form-group">
                <label for="app_name" class="form-label">App Name</label>
                <input
                    type="text"
                    id="app_name"
                    name="app_name"
                    class="form-input @error('app_name') is-invalid @enderror"
                    value="{{ old('app_name', $appName) }}"
                    required
                    maxlength="255"
                    placeholder="Enter app name"
                >
                @error('app_name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="app_footer" class="form-label">App Footer</label>
                <textarea
                    id="app_footer"
                    name="app_footer"
                    class="form-input @error('app_footer') is-invalid @enderror"
                    rows="3"
                    maxlength="500"
                    placeholder="Enter footer text to show at the bottom of the app"
                >{{ old('app_footer', $appFooter) }}</textarea>
                <span class="form-hint">This text will appear at the bottom of the dashboard pages as the app footer.</span>
                @error('app_footer')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="app_logo" class="form-label">App Logo</label>
                <input
                    type="file"
                    id="app_logo"
                    name="app_logo"
                    class="form-input @error('app_logo') is-invalid @enderror"
                    accept="image/png,image/jpeg,image/webp"
                >
                <span class="form-hint">
                    Upload image. Preferred PNG to keep exact path:
                    <code>\public\UploadFiles\Applogo\applogo.png</code>
                </span>
                @error('app_logo')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            @if($appLogo)
                <div class="form-group">
                    <label class="form-label">Current Logo</label>
                    <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
                        <img src="{{ $appLogo }}" alt="App Logo" style="max-height:64px; width:auto; border:1px solid var(--border); border-radius:8px; padding:.4rem; background:var(--background);">
                        <code>{{ $appLogo }}</code>
                    </div>
                </div>
            @endif

            <div class="form-group" style="padding-top:1.25rem; margin-top:1.25rem; border-top:1px solid var(--border);">
                <h2 style="margin:0; font-size:1.125rem;">Auto Transaction Scheduler Settings</h2>
                <p style="margin:.35rem 0 0; color:var(--muted-foreground, #6b7280);">
                    Configure when advance-balance monthly subscriptions are generated. The server cron can stay fixed.
                </p>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="auto_txn_mode" class="form-label">Auto Transaction Mode</label>
                    <select
                        id="auto_txn_mode"
                        name="auto_txn_mode"
                        class="form-select @error('auto_txn_mode') is-invalid @enderror"
                        required
                    >
                        <option value="monthly" {{ old('auto_txn_mode', $automationSettings['auto_txn_mode'] ?? 'monthly') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="daily" {{ old('auto_txn_mode', $automationSettings['auto_txn_mode'] ?? 'monthly') === 'daily' ? 'selected' : '' }}>Daily</option>
                    </select>
                    @error('auto_txn_mode')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="auto_txn_day" class="form-label">Monthly Run Date</label>
                    <input
                        type="number"
                        id="auto_txn_day"
                        name="auto_txn_day"
                        class="form-input @error('auto_txn_day') is-invalid @enderror"
                        value="{{ old('auto_txn_day', $automationSettings['auto_txn_day'] ?? '1') }}"
                        min="1"
                        max="28"
                        required
                    >
                    <span class="form-hint">Use 1-28 so every month is safely supported.</span>
                    @error('auto_txn_day')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="auto_txn_time" class="form-label">Daily Run Time</label>
                    <input
                        type="time"
                        id="auto_txn_time"
                        name="auto_txn_time"
                        class="form-input @error('auto_txn_time') is-invalid @enderror"
                        value="{{ old('auto_txn_time', $automationSettings['auto_txn_time'] ?? '00:05') }}"
                        required
                    >
                    <span class="form-hint">Default is 12:05 AM.</span>
                    @error('auto_txn_time')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="auto_txn_last_run_at" class="form-label">Last Run Log</label>
                <input
                    type="text"
                    id="auto_txn_last_run_at"
                    class="form-input"
                    value="{{ !empty($automationSettings['auto_txn_last_run_at']) ? \Illuminate\Support\Carbon::parse($automationSettings['auto_txn_last_run_at'])->format('d-M-Y h:i A') : 'Never run yet' }}"
                    readonly
                >
            </div>
        </div>

        <div class="card-footer" style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary">Save App Info</button>
        </div>
    </form>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <div class="card-body" style="border-bottom:1px solid var(--border);">
        <div>
            <h2 style="margin:0; font-size:1.125rem;">Navbar Menu Order</h2>
            <p style="margin:.35rem 0 0; color:var(--muted-foreground, #6b7280);">
                Arrange the navbar menu from top to bottom. Use the arrow buttons, then save.
            </p>
        </div>
    </div>

    @if(empty($hasMenusTable))
        <div class="card-body">
            <div style="padding:.875rem 1rem; border:1px solid #f5c2c7; background:#fff3cd; color:#664d03; border-radius:.5rem;">
                <strong>Setup required:</strong> menus migration is not run yet, so navbar order cannot be saved.
            </div>
        </div>
    @elseif($menus->isEmpty())
        <div class="card-body">
            <div style="padding:.875rem 1rem; border:1px solid var(--border); background:var(--background); border-radius:.5rem;">
                No active menus found yet.
            </div>
        </div>
    @else
        <form action="{{ route('app-info.menu-order.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="card-body">
                @error('menu_ids')
                    <div class="form-error" style="margin-bottom:1rem;">{{ $message }}</div>
                @enderror

                <div id="menu-order-list" style="display:flex; flex-direction:column; gap:.75rem;">
                    @foreach($menus as $menu)
                        <div
                            class="menu-order-item"
                            style="display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:.9rem 1rem; border:1px solid var(--border); border-radius:.75rem; background:var(--background);"
                        >
                            <input type="hidden" name="menu_ids[]" value="{{ $menu->id }}">

                            <div style="display:flex; align-items:center; gap:.85rem; min-width:0;">
                                <div style="width:2rem; height:2rem; border-radius:.6rem; display:flex; align-items:center; justify-content:center; background:rgba(59, 130, 246, 0.08); color:#2563eb; font-weight:700; flex-shrink:0;">
                                    <span class="menu-order-position">{{ $loop->iteration }}</span>
                                </div>
                                <div style="min-width:0;">
                                    <div style="font-weight:600;">{{ $menu->name }}</div>
                                    <div style="font-size:.875rem; color:var(--muted-foreground, #6b7280);">
                                        Key: <code>{{ $menu->key }}</code>
                                        <span style="margin:0 .35rem;">|</span>
                                        Section: <code>{{ $menu->section }}</code>
                                    </div>
                                </div>
                            </div>

                            <div style="display:flex; gap:.5rem; flex-shrink:0;">
                                <button type="button" class="btn btn-secondary menu-move-up">Up</button>
                                <button type="button" class="btn btn-secondary menu-move-down">Down</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-footer" style="display:flex; gap:.75rem;">
                <button type="submit" class="btn btn-primary">Save Navbar Order</button>
            </div>
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('menu-order-list');

    if (!list) {
        return;
    }

    const updatePositions = function () {
        Array.from(list.querySelectorAll('.menu-order-item')).forEach(function (item, index) {
            const position = item.querySelector('.menu-order-position');

            if (position) {
                position.textContent = index + 1;
            }
        });
    };

    list.addEventListener('click', function (event) {
        const moveUpButton = event.target.closest('.menu-move-up');
        const moveDownButton = event.target.closest('.menu-move-down');

        if (!moveUpButton && !moveDownButton) {
            return;
        }

        const item = event.target.closest('.menu-order-item');

        if (!item) {
            return;
        }

        if (moveUpButton && item.previousElementSibling) {
            list.insertBefore(item, item.previousElementSibling);
            updatePositions();
        }

        if (moveDownButton && item.nextElementSibling) {
            list.insertBefore(item.nextElementSibling, item);
            updatePositions();
        }
    });
});
</script>
@endpush
