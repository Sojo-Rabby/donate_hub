<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>@yield('title', 'Dashboard') - {{ $branding['app_name'] ?? config('app.name', 'Laravel') }}</title>
    @if(!empty($branding['favicon']))
        <link rel="icon" type="image/png" href="{{ $branding['favicon'] }}">
        <link rel="shortcut icon" href="{{ $branding['favicon'] }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @include('tyro-dashboard::partials.styles')
    @stack('styles')
</head>

<body>
    @include('tyro-dashboard::partials.admin-bar')
    <div class="dashboard-layout">
        <!-- Sidebar - Conditional based on role -->
        @hasanyrole('admin', 'superadmin')
            @include('tyro-dashboard::partials.admin-sidebar')
        @else
            @include('tyro-dashboard::partials.user-sidebar')
        @endhasanyrole

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            @include('tyro-dashboard::partials.topbar')

            <!-- Impersonation Banner -->
            @include('tyro-dashboard::partials.impersonation-banner')

            <!-- Page Content -->
            <main class="page-content">
                <!-- Flash Messages -->
                @include('tyro-dashboard::partials.flash-messages')

                @yield('content')
            </main>

            @if(!empty($branding['app_footer']))
                <footer class="app-footer">
                    {{ $branding['app_footer'] }}
                </footer>
            @endif
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Global Modal -->
    @include('tyro-dashboard::partials.modal')

    @include('tyro-dashboard::partials.scripts')
    @if(($needsBasicInformation ?? false) && !request()->routeIs('donor-basic-info.*'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof showModal !== 'function') {
                return;
            }

            showModal(
                'Basic Information Required',
                'Please update your basic information to continue using this app.',
                'info',
                { confirmText: 'Update Now', variant: 'info' }
            ).then(function (confirmed) {
                if (confirmed) {
                    window.location.href = @json($donorBasicInfoRoute ?? route('donor-basic-info.edit'));
                }
            });
        });
    </script>
    @endif
    @stack('scripts')
</body>

</html>
