<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="{{ route($dashboardRoute::name('index')) }}" class="sidebar-logo">
            <div class="sidebar-logo-icon">
                @if(!empty($branding['logo']))
                <img src="{{ $branding['logo'] }}" alt="{{ $branding['app_name'] ?? config('app.name', 'Laravel') }}" style="width:100%;height:100%;object-fit:contain;border-radius:6px;" />
                @else
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                @endif
            </div>
            <span class="sidebar-logo-text">{{ $branding['app_name'] ?? config('app.name', 'Laravel') }}</span>
        </a>
        @if(config('tyro-dashboard.collapsible_sidebar', false))
        <button class="sidebar-collapse-btn" onclick="toggleSidebarCollapse()" aria-label="Collapse sidebar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        @endif
    </div>
    @if(config('tyro-dashboard.collapsible_sidebar', false))
    <button class="sidebar-expand-btn" onclick="toggleSidebarCollapse()" aria-label="Expand sidebar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
    </button>
    @endif

    <nav class="sidebar-nav">
        @php
            $authorizedMenuKeys = $authorizedMenuKeys ?? [];
            $hasManagedMenus = $hasPermissionMenus ?? !empty($authorizedMenuKeys);
            $canMenu = fn (string $key) => !$hasManagedMenus || in_array($key, $authorizedMenuKeys, true);
            $activeMenus = ($menuPermissionService ?? null)?->getActiveMenus()?->keyBy('key') ?? collect();
            $menuOrder = function (string $key, int $fallback) use ($activeMenus): int {
                $sortOrder = $activeMenus->get($key)?->sort_order;

                return is_numeric($sortOrder) ? (int) $sortOrder : $fallback;
            };
        @endphp

        <!-- Main Menu -->
        <div class="sidebar-section" style="display:flex; flex-direction:column;">
            <div class="sidebar-section-title" style="order:0;">Menu</div>
            @if($canMenu('dashboard'))
            <a href="{{ route($dashboardRoute::name('index')) }}" class="sidebar-link {{ request()->routeIs($dashboardRoute::pattern('index')) ? 'active' : '' }}" style="order: {{ $menuOrder('dashboard', 1) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>
            @endif

            @if($canMenu('profile'))
            <a href="{{ route($dashboardRoute::name('profile')) }}" class="sidebar-link {{ request()->routeIs($dashboardRoute::pattern('profile*')) ? 'active' : '' }}" style="order: {{ $menuOrder('profile', 2) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                My Profile
            </a>
            @endif

            @if($canMenu('donations'))
            <a href="{{ route('donations.index') }}" class="sidebar-link {{ request()->routeIs('donations.*') ? 'active' : '' }}" style="order: {{ $menuOrder('donations', 3) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-10V6m0 12v-2m6-6a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
                Transaction
            </a>
            @endif

            @if($canMenu('special_transactions'))
            <a href="{{ route('special-transactions.index') }}" class="sidebar-link {{ request()->routeIs('special-transactions.*') ? 'active' : '' }}" style="order: {{ $menuOrder('special_transactions', 4) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h8" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h5" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z" />
                </svg>
                Special Transaction
            </a>
            @endif

            @if($canMenu('due_payments'))
            <a href="{{ route('due-payments.index') }}" class="sidebar-link {{ request()->routeIs('due-payments.*') ? 'active' : '' }}" style="order: {{ $menuOrder('due_payments', 5) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3" />
                </svg>
                Due Payment
            </a>
            @endif

            @if($canMenu('reports'))
            <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" style="order: {{ $menuOrder('reports', 8) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5a2 2 0 0 1 2-2h9l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 14h8" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 18h5" />
                </svg>
                Reports
            </a>
            @endif
            
            @if(!empty($commonMenuItems))
                @foreach($commonMenuItems as $item)
                    <a href="{{ route($item['route'] ?? '#') }}" class="sidebar-link {{ request()->routeIs($item['route'] ?? '') ? 'active' : '' }}" style="order: {{ 100 + $loop->iteration }};">
                        @if(isset($item['icon']))
                            {!! $item['icon'] !!}
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        @endif
                        {{ $item['title'] ?? 'Menu Item' }}
                    </a>
                @endforeach
            @endif

            @if(!empty($userMenuItems))
                @foreach($userMenuItems as $item)
                    <a href="{{ route($item['route'] ?? '#') }}" class="sidebar-link {{ request()->routeIs($item['route'] ?? '') ? 'active' : '' }}" style="order: {{ 200 + $loop->iteration }};">
                        @if(isset($item['icon']))
                            {!! $item['icon'] !!}
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        @endif
                        {{ $item['title'] ?? 'Menu Item' }}
                    </a>
                @endforeach
            @endif
        </div>

        <!-- Loan Info Menu -->
        @if($canMenu('loan_dashboard') || $canMenu('give_loan') || $canMenu('loan_list') || $canMenu('due_loan_list') || $canMenu('loan_payments') || $canMenu('user_loan_history'))
        @php
            $loanInfoActive = request()->routeIs('loans.dashboard')
                || request()->routeIs('loans.create')
                || request()->routeIs('loans.index')
                || request()->routeIs('loans.show')
                || request()->routeIs('loans.due')
                || request()->routeIs('loan-payments.*')
                || request()->routeIs('loan-history.*');
        @endphp
        <div class="sidebar-section">
            <details class="sidebar-submenu-group" {{ $loanInfoActive ? 'open' : '' }}>
                <summary class="sidebar-link sidebar-parent-link {{ $loanInfoActive ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 19V5a2 2 0 0 1 2-2h10l4 4v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"></path>
                        <path d="M9 13h6"></path><path d="M9 17h4"></path>
                    </svg>
                    <span>Loan Info</span>
                    <svg class="sidebar-parent-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </summary>
                <div class="sidebar-submenu">

            @if($canMenu('loan_dashboard'))
            <a href="{{ route('loans.dashboard') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('loans.dashboard') ? 'active' : '' }}" style="order: {{ $menuOrder('loan_dashboard', 1) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 3v18h18"></path><path d="M7 15l4-4 3 3 5-7"></path>
                </svg>
                Loan Dashboard
            </a>
            @endif

            @if($canMenu('give_loan'))
            <a href="{{ route('loans.create') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('loans.create') ? 'active' : '' }}" style="order: {{ $menuOrder('give_loan', 2) }};">
                <span class="currency-icon" aria-hidden="true">৳</span>
                Give Loan
            </a>
            @endif

            @if($canMenu('loan_list'))
            <a href="{{ route('loans.index') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('loans.index') || request()->routeIs('loans.show') ? 'active' : '' }}" style="order: {{ $menuOrder('loan_list', 3) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M8 6h13"></path><path d="M8 12h13"></path><path d="M8 18h13"></path><path d="M3 6h.01"></path><path d="M3 12h.01"></path><path d="M3 18h.01"></path>
                </svg>
                Loan List
            </a>
            @endif

            @if($canMenu('due_loan_list'))
            <a href="{{ route('loans.due') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('loans.due') ? 'active' : '' }}" style="order: {{ $menuOrder('due_loan_list', 4) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 3"></path>
                </svg>
                Due Loan List
            </a>
            @endif

            @if($canMenu('loan_payments'))
            <a href="{{ route('loan-payments.index') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('loan-payments.*') ? 'active' : '' }}" style="order: {{ $menuOrder('loan_payments', 5) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 10h18"></path>
                </svg>
                Loan Payments
            </a>
            @endif

            @if($canMenu('user_loan_history'))
            <a href="{{ route('loan-history.index') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('loan-history.*') ? 'active' : '' }}" style="order: {{ $menuOrder('user_loan_history', 6) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 12a9 9 0 1 0 3-6.7"></path><path d="M3 3v6h6"></path><path d="M12 7v5l4 2"></path>
                </svg>
                User Loan History
            </a>
            @endif
                </div>
            </details>
        </div>
        @endif

        <!-- Zakat Menu -->
        @if($canMenu('zakat_dashboard') || $canMenu('zakat_heads') || $canMenu('give_zakat') || $canMenu('zakat_approval') || $canMenu('zakat_history') || $canMenu('zakat_report'))
        @php
            $zakatActive = request()->routeIs('zakat.dashboard')
                || request()->routeIs('zakat-heads.*')
                || request()->routeIs('zakat.create')
                || request()->routeIs('zakat.approval')
                || request()->routeIs('zakat.history')
                || request()->routeIs('zakat.report');
        @endphp
        <div class="sidebar-section">
            <details class="sidebar-submenu-group" {{ $zakatActive ? 'open' : '' }}>
                <summary class="sidebar-link sidebar-parent-link {{ $zakatActive ? 'active' : '' }}">
                    <span class="currency-icon" aria-hidden="true">৳</span>
                    <span>Zakat</span>
                    <svg class="sidebar-parent-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </summary>
                <div class="sidebar-submenu">

            @if($canMenu('zakat_dashboard'))
            <a href="{{ route('zakat.dashboard') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('zakat.dashboard') ? 'active' : '' }}" style="order: {{ $menuOrder('zakat_dashboard', 1) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"></path><path d="M7 14l3-3 3 2 5-7"></path></svg>
                Zakat Dashboard
            </a>
            @endif

            @if($canMenu('zakat_heads'))
            <a href="{{ route('zakat-heads.index') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('zakat-heads.*') ? 'active' : '' }}" style="order: {{ $menuOrder('zakat_heads', 2) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16"></path><path d="M4 12h16"></path><path d="M4 18h10"></path></svg>
                Zakat Head Management
            </a>
            @endif

            @if($canMenu('give_zakat'))
            <a href="{{ route('zakat.create') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('zakat.create') ? 'active' : '' }}" style="order: {{ $menuOrder('give_zakat', 3) }};">
                <span class="currency-icon" aria-hidden="true">৳</span>
                Give Zakat
            </a>
            @endif

            @if($canMenu('zakat_approval'))
            <a href="{{ route('zakat.approval') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('zakat.approval') ? 'active' : '' }}" style="order: {{ $menuOrder('zakat_approval', 4) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><path d="M9 12l2 2 4-4"></path></svg>
                Zakat Approval
            </a>
            @endif

            @if($canMenu('zakat_history'))
            <a href="{{ route('zakat.history') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('zakat.history') ? 'active' : '' }}" style="order: {{ $menuOrder('zakat_history', 5) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 3-6.7"></path><path d="M3 3v6h6"></path><path d="M12 7v5l4 2"></path></svg>
                Zakat History
            </a>
            @endif

            @if($canMenu('zakat_report'))
            <a href="{{ route('zakat.report') }}" class="sidebar-link sidebar-submenu-link {{ request()->routeIs('zakat.report') ? 'active' : '' }}" style="order: {{ $menuOrder('zakat_report', 6) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"></path><path d="M8 9h8"></path><path d="M8 13h8"></path><path d="M8 17h5"></path></svg>
                Zakat Report
            </a>
            @endif
                </div>
            </details>
        </div>
        @endif

        <!-- Admin Menu -->
        <div class="sidebar-section" style="display:flex; flex-direction:column;">
            <div class="sidebar-section-title" style="order:0;">Administration</div>
            @if($canMenu('users'))
            <a href="{{ route($dashboardRoute::name('users.index')) }}" class="sidebar-link {{ request()->routeIs($dashboardRoute::pattern('users.*')) ? 'active' : '' }}" style="order: {{ $menuOrder('users', 10) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Users
            </a>
            @endif

            @if($canMenu('donor_lists'))
            <a href="{{ route('donor-lists.index') }}" class="sidebar-link {{ request()->routeIs('donor-lists.*') ? 'active' : '' }}" style="order: {{ $menuOrder('donor_lists', 11) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 8v6"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M23 11h-6"></path>
                </svg>
                Donor List
            </a>
            @endif

            @if($canMenu('due_donor_lists'))
            <a href="{{ route('due-donor-lists.index') }}" class="sidebar-link {{ request()->routeIs('due-donor-lists.*') ? 'active' : '' }}" style="order: {{ $menuOrder('due_donor_lists', 12) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 11h4"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9v4"></path>
                </svg>
                Due Donor List
            </a>
            @endif

            @if($canMenu('advance_balance_donor_lists'))
            <a href="{{ route('advance-balance-donor-lists.index') }}" class="sidebar-link {{ request()->routeIs('advance-balance-donor-lists.*') ? 'active' : '' }}" style="order: {{ $menuOrder('advance_balance_donor_lists', 13) }};">
                <span class="currency-icon" aria-hidden="true">৳</span>
                Advance Balance Donor List
            </a>
            @endif

            @if($canMenu('roles'))
            <a href="{{ route($dashboardRoute::name('roles.index')) }}" class="sidebar-link {{ request()->routeIs($dashboardRoute::pattern('roles.*')) ? 'active' : '' }}" style="order: {{ $menuOrder('roles', 13) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                Roles
            </a>
            @endif

            @if($canMenu('role_menu_permissions'))
            <a href="{{ route('role-menus.index') }}" class="sidebar-link {{ request()->routeIs('role-menus.*') ? 'active' : '' }}" style="order: {{ $menuOrder('role_menu_permissions', 20) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h2m6-14h2a2 2 0 012 2v10a2 2 0 01-2 2h-2M9 12h6" />
                </svg>
                Role Menu Permissions
            </a>
            @endif

            @if($canMenu('privileges'))
            <a href="{{ route($dashboardRoute::name('privileges.index')) }}" class="sidebar-link {{ request()->routeIs($dashboardRoute::pattern('privileges.*')) ? 'active' : '' }}" style="order: {{ $menuOrder('privileges', 14) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
                Privileges
            </a>
            @endif

            @if($canMenu('app_info'))
            <a href="{{ route('app-info.edit') }}" class="sidebar-link {{ request()->routeIs('app-info.*') ? 'active' : '' }}" style="order: {{ $menuOrder('app_info', 15) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                App Info
            </a>
            @endif

            @if($canMenu('email_setup'))
            <a href="{{ route('email-setup.edit') }}" class="sidebar-link {{ request()->routeIs('email-setup.*') ? 'active' : '' }}" style="order: {{ $menuOrder('email_setup', 16) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m22 8-10 6L2 8" />
                </svg>
                Email Setup
            </a>
            @endif

            @if($canMenu('payment_methods'))
            <a href="{{ route('payment-methods.index') }}" class="sidebar-link {{ request()->routeIs('payment-methods.*') ? 'active' : '' }}" style="order: {{ $menuOrder('payment_methods', 17) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 7h20" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V5a2 2 0 012-2z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 11h5" />
                </svg>
                Payment Method
            </a>
            @endif

            @if($canMenu('special_transaction_heads'))
            <a href="{{ route('special-transaction-heads.index') }}" class="sidebar-link {{ request()->routeIs('special-transaction-heads.*') ? 'active' : '' }}" style="order: {{ $menuOrder('special_transaction_heads', 17) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 16h6" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 8h6" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z" />
                </svg>
                Special Transaction Head
            </a>
            @endif

            @if($canMenu('memorendum'))
            <a href="{{ route('memorendum.edit') }}" class="sidebar-link {{ request()->routeIs('memorendum.*') ? 'active' : '' }}" style="order: {{ $menuOrder('memorendum', 18) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h13" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 18h13" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h.01M3 12h.01M3 18h.01" />
                </svg>
                Memorendum
            </a>
            @endif

            @if($canMenu('necessary_files'))
            <a href="{{ route('necessary-files.index') }}" class="sidebar-link {{ request()->routeIs('necessary-files.*') ? 'active' : '' }}" style="order: {{ $menuOrder('necessary_files', 19) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 2v6h6" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 13h8" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h5" />
                </svg>
                Necessary PDF/Image File List
            </a>
            @endif

            @if(config('tyro-dashboard.features.invitation_system', true) && $canMenu('invitations_admin'))
            <a href="{{ route($dashboardRoute::name('invitations.admin.index')) }}" class="sidebar-link {{ request()->routeIs($dashboardRoute::pattern('invitations.admin.*')) ? 'active' : '' }}" style="order: {{ $menuOrder('invitations_admin', 22) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                </svg>
                Invitation Links
            </a>
            @endif

            @if($canMenu('income_receipt_list'))
            <a href="{{ route('income-receipt-list.index') }}" class="sidebar-link {{ request()->routeIs('income-receipt-list.*') ? 'active' : '' }}" style="order: {{ $menuOrder('income_receipt_list', 23) }};">
                <span class="currency-icon" aria-hidden="true">৳</span>
                Income / Receipt List
            </a>
            @endif

            @if($canMenu('expense_payment'))
            <a href="{{ route('expense-payment.index') }}" class="sidebar-link {{ request()->routeIs('expense-payment.*') ? 'active' : '' }}" style="order: {{ $menuOrder('expense_payment', 24) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3v4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 3v4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 13h4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 17h4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z" />
                </svg>
                Expense / Payment
            </a>
            @endif

            @php
                $showAuditLogsMenu = false;
                if (config('tyro-dashboard.features.audit_logs', true) && config('tyro.audit.enabled', true) && class_exists('\HasinHayder\Tyro\Models\AuditLog')) {
                    try {
                        $showAuditLogsMenu = \Illuminate\Support\Facades\Schema::hasTable(config('tyro.tables.audit_logs', 'tyro_audit_logs'));
                    } catch (\Throwable $e) {
                        $showAuditLogsMenu = false;
                    }
                }
            @endphp

            @if($showAuditLogsMenu && $canMenu('audits'))
            <a href="{{ route($dashboardRoute::name('audits.index')) }}" class="sidebar-link {{ request()->routeIs($dashboardRoute::pattern('audits.*')) ? 'active' : '' }}" style="order: {{ $menuOrder('audits', 21) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Audit Logs
            </a>
            @endif

            @if(!empty($adminMenuItems))
                @foreach($adminMenuItems as $item)
                    <a href="{{ route($item['route'] ?? '#') }}" class="sidebar-link {{ request()->routeIs($item['route'] ?? '') ? 'active' : '' }}" style="order: {{ 300 + $loop->iteration }};">
                        @if(isset($item['icon']))
                            {!! $item['icon'] !!}
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        @endif
                        {{ $item['title'] ?? 'Menu Item' }}
                    </a>
                @endforeach
            @endif


        </div>

        @if(!empty($allResources ?? config('tyro-dashboard.resources')))
        <div class="sidebar-section" style="display:flex; flex-direction:column;">
            <div class="sidebar-section-title">Resources</div>
            @foreach($allResources ?? config('tyro-dashboard.resources', []) as $key => $resource)
                @php
                    // Check access (logic duplicated from Controller for view)
                    $canAccess = true;
                    if (isset($resource['roles']) && !empty($resource['roles'])) {
                        $canAccess = false;
                        $user = auth()->user();
                        if ($user && method_exists($user, 'tyroRoleSlugs')) {
                            $userRoles = $user->tyroRoleSlugs();
                            // Check allowed roles
                            foreach ($resource['roles'] as $role) {
                                if (in_array($role, $userRoles)) {
                                    $canAccess = true;
                                    break;
                                }
                            }
                            // Check readonly roles (if not already allowed)
                            if (!$canAccess && isset($resource['readonly']) && !empty($resource['readonly'])) {
                                foreach ($resource['readonly'] as $role) {
                                    if (in_array($role, $userRoles)) {
                                        $canAccess = true;
                                        break;
                                    }
                                }
                            }
                        }
                    }
                @endphp
                
                @if($canAccess)
                <a href="{{ route($dashboardRoute::name('resources.index'), $key) }}" class="sidebar-link {{ request()->is('*resources/'.$key.'*') ? 'active' : '' }}">
                    @if(isset($resource['icon']))
                        {!! $resource['icon'] !!}
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    @endif
                    {{ $resource['title'] }}
                </a>
                @endif
            @endforeach
        </div>
        @endif

        @if(!config('tyro-dashboard.disable_examples', false) && !app()->environment('production'))
        <div class="sidebar-section" style="display:flex; flex-direction:column;">
            @if($canMenu('dashboard_components'))
            <a href="{{ route($dashboardRoute::name('components')) }}" class="sidebar-link {{ (request()->routeIs($dashboardRoute::pattern('components')) || request()->routeIs($dashboardRoute::pattern('examples.components'))) ? 'active' : '' }}" style="order: {{ $menuOrder('dashboard_components', 5) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H6a2 2 0 01-2-2V6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 6a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2V6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 15a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H6a2 2 0 01-2-2v-3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 15a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2v-3z" />
                </svg>
                Dashboard Components
            </a>
            @endif

            @if($canMenu('widgets'))
            <a href="{{ route($dashboardRoute::name('widgets')) }}" class="sidebar-link {{ (request()->routeIs($dashboardRoute::pattern('widgets')) || request()->routeIs($dashboardRoute::pattern('examples.widgets'))) ? 'active' : '' }}" style="order: {{ $menuOrder('widgets', 6) }};">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5h6v6H5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 13h6v6h-6z" />
                </svg>
                Widgets
            </a>
            @endif

            @if(class_exists('HasinHayder\\TyroDashboardComponents\\TyroDashboardComponentsServiceProvider'))
            <a href="{{ route($dashboardRoute::name('x-components')) }}" class="sidebar-link {{ request()->routeIs($dashboardRoute::pattern('x-components')) ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Form Components
            </a>
            @endif
        </div>
        @endif
    </nav>
</aside>
