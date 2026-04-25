<?php

namespace App\Providers;

use App\Console\Commands\GenerateMonthlySubscriptionsFromAdvance;
use App\Models\AppSetting;
use App\Models\Donation;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Services\LoanService;
use App\Services\MenuPermissionService;
use HasinHayder\TyroDashboard\Support\DashboardRoute;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $dashboardBranding = config('tyro-dashboard.branding', []);
        $loginBranding = config('tyro-login.branding', []);

        $defaultAppName = $dashboardBranding['app_name']
            ?? $loginBranding['app_name']
            ?? config('app.name', 'Laravel');

        $defaultLogo = $dashboardBranding['logo'] ?? $loginBranding['logo'] ?? null;

        $appName = $defaultAppName;
        $appLogo = $defaultLogo;
        $appFooter = $dashboardBranding['app_footer'] ?? null;

        if (Schema::hasTable('app_settings')) {
            $appName = AppSetting::getValue('app_name', $defaultAppName);
            $appLogo = AppSetting::getValue('app_logo', $defaultLogo);
            $appFooter = AppSetting::getValue('app_footer', $appFooter);

            config([
                'mail.default' => AppSetting::getValue('mail_mailer', config('mail.default', 'log')),
                'mail.mailers.smtp.host' => AppSetting::getValue('mail_host', config('mail.mailers.smtp.host')),
                'mail.mailers.smtp.port' => (int) AppSetting::getValue('mail_port', (string) config('mail.mailers.smtp.port')),
                'mail.mailers.smtp.username' => AppSetting::getValue('mail_username', config('mail.mailers.smtp.username')),
                'mail.mailers.smtp.password' => AppSetting::getValue('mail_password', config('mail.mailers.smtp.password')),
                'mail.mailers.smtp.scheme' => AppSetting::getValue('mail_scheme', config('mail.mailers.smtp.scheme')),
                'mail.from.address' => AppSetting::getValue('mail_from_address', config('mail.from.address')),
                'mail.from.name' => AppSetting::getValue('mail_from_name', config('mail.from.name', $appName)),
            ]);
        }

        $branding = array_merge($dashboardBranding, [
            'app_name' => $appName,
            'app_footer' => $appFooter,
            'logo' => $appLogo,
            'favicon' => $appLogo,
        ]);

        config([
            'tyro-dashboard.branding.app_name' => $appName,
            'tyro-dashboard.branding.app_footer' => $appFooter,
            'tyro-dashboard.branding.logo' => $appLogo,
            'tyro-dashboard.branding.favicon' => $appLogo,
            'tyro-login.branding.app_name' => $appName,
            'tyro-login.branding.logo' => $appLogo,
        ]);

        View::share('branding', $branding);

        View::composer(['donations.*', 'special-transactions.*', 'due-payments.*', 'reports.*', 'role-menus.*', 'donor-lists.*', 'due-donor-lists.*', 'advance-balance-donor-lists.*', 'app-info.*', 'email-setup.*', 'memorendum.*', 'necessary-files.*', 'payment-methods.*', 'special-transaction-heads.*', 'donor-basic-info.*', 'income-receipt-list.*', 'expense-payment.*', 'loans.*', 'zakat.*'], function ($view) use ($branding) {
            $authUser = Auth::user();
            $isAdmin = false;

            if ($authUser && method_exists($authUser, 'tyroRoleSlugs')) {
                $roleSlugs = (array) call_user_func([$authUser, 'tyroRoleSlugs']);
                $isAdmin = in_array('admin', $roleSlugs, true)
                    || in_array('super-admin', $roleSlugs, true)
                    || in_array('sub-admin', $roleSlugs, true);
            }

            $view->with('branding', $branding);
            $view->with('dashboardRoute', DashboardRoute::class);
            $view->with('user', $authUser);
            $view->with('isAdmin', $isAdmin);
        });

        View::composer([
            'tyro-dashboard::layouts.user',
            'tyro-dashboard::layouts.app',
            'tyro-dashboard::partials.user-sidebar',
            'tyro-dashboard::partials.topbar',
            'tyro-dashboard::dashboard.user',
        ], function ($view) {
            $authUser = Auth::user();
            $isDonor = $authUser?->isDonor() ?? false;
            $needsBasicInformation = $isDonor && ! $authUser->hasCompletedBasicInformation();

            $view->with('isDonor', $isDonor);
            $view->with('needsBasicInformation', $needsBasicInformation);
            $view->with('donorBasicInfoRoute', route('donor-basic-info.edit'));
        });

        View::composer(['tyro-dashboard::partials.admin-sidebar', 'tyro-dashboard::partials.user-sidebar'], function ($view) {
            $menuPermissionService = app(MenuPermissionService::class);
            $authUser = Auth::user();
            $accessibleMenus = $menuPermissionService->getAccessibleMenusForUser($authUser);
            $hasPermissionMenus = $menuPermissionService->getActiveMenus()->isNotEmpty();

            $view->with('menuPermissionService', $menuPermissionService);
            $view->with('authorizedMenus', $accessibleMenus->groupBy('section'));
            $view->with('authorizedMenuKeys', $accessibleMenus->pluck('key')->all());
            $view->with('hasPermissionMenus', $hasPermissionMenus);
        });

        View::composer(['tyro-dashboard::users.index', 'tyro-dashboard::users.create', 'tyro-dashboard::users.edit'], function ($view) {
            if (! User::authenticatedUserIsRestrictedSubAdmin()) {
                return;
            }

            $roles = $view->getData()['roles'] ?? null;

            if ($roles) {
                $view->with('roles', $roles->reject(
                    fn ($role) => in_array($role->slug, User::protectedAdminRoleSlugs(), true)
                ));
            }
        });

        View::composer(['tyro-dashboard::dashboard.admin', 'tyro-dashboard::dashboard.user'], function ($view) {
            $request = request();
            $user = Auth::user();
            $roleSlugs = $user && method_exists($user, 'tyroRoleSlugs')
                ? (array) call_user_func([$user, 'tyroRoleSlugs'])
                : [];
            $isAdminDashboard = in_array('admin', $roleSlugs, true)
                || in_array('super-admin', $roleSlugs, true)
                || in_array('sub-admin', $roleSlugs, true);
            $getUserDueMonths = function (User $user): array {
                $monthlySubscription = (float) ($user->monthly_subscription_amount ?? 0);
                if ($monthlySubscription <= 0) {
                    return [];
                }

                $currentMonth = now()->startOfMonth();
                $firstTrackedMonth = Donation::query()
                    ->where('user_id', $user->id)
                    ->where('donation_type', Donation::TYPE_MONTHLY)
                    ->whereNotNull('payment_month')
                    ->min('payment_month');

                $startMonth = $firstTrackedMonth
                    ? Carbon::parse($firstTrackedMonth)->startOfMonth()
                    : ($user->created_at ? $user->created_at->copy()->startOfMonth() : $currentMonth->copy());

                if ($startMonth->gt($currentMonth)) {
                    return [];
                }

                $monthlyTransactionStatuses = Donation::query()
                    ->where('user_id', $user->id)
                    ->where('donation_type', Donation::TYPE_MONTHLY)
                    ->whereNotNull('payment_month')
                    ->get(['payment_month', 'status'])
                    ->groupBy(fn (Donation $donation) => Carbon::parse($donation->payment_month)->format('Y-m'));

                $dueMonths = [];
                $cursor = $startMonth->copy();
                while ($cursor->lte($currentMonth)) {
                    $monthKey = $cursor->format('Y-m');
                    $monthTransactions = $monthlyTransactionStatuses->get($monthKey, collect());
                    $hasApprovedPayment = $monthTransactions->contains(function (Donation $donation) {
                        return $donation->status === 'approved';
                    });

                    if (! $hasApprovedPayment) {
                        $dueMonths[] = $monthKey;
                    }

                    $cursor->addMonth();
                }

                return $dueMonths;
            };
            $buildPieChartSlices = function ($items, string $emptyLabel, array $colors): array {
                $rows = collect($items)
                    ->filter(fn ($row) => (float) ($row->total ?? 0) > 0)
                    ->values();

                if ($rows->isEmpty()) {
                    return [
                        'slices' => [[
                            'label' => $emptyLabel,
                            'amount' => 0.0,
                            'pct' => 100,
                            'color' => '#cbd5e1',
                        ]],
                        'total' => 0.0,
                    ];
                }

                $total = (float) $rows->sum(fn ($row) => (float) $row->total);

                $slices = $rows->values()->map(function ($row, $index) use ($total, $colors) {
                    $amount = (float) $row->total;
                    $pct = $total > 0 ? round(($amount / $total) * 100) : 0;

                    return [
                        'label' => (string) $row->name,
                        'amount' => $amount,
                        'pct' => (int) $pct,
                        'color' => $colors[$index % count($colors)],
                    ];
                })->all();

                $diff = 100 - array_sum(array_column($slices, 'pct'));
                if (! empty($slices)) {
                    $slices[count($slices) - 1]['pct'] += $diff;
                }

                return [
                    'slices' => $slices,
                    'total' => $total,
                ];
            };

            $donationStats = [
                'total_amount' => 0,
                'total_count' => 0,
                'total_donors' => 0,
                'recent_donations' => collect(),
                'my_total_amount' => 0,
                'my_total_count' => 0,
                'my_recent_donations' => collect(),
            ];
            $dashboardMetrics = [
                'last_payment_month' => null,
                'monthly_subscription' => 0,
                'due_month_count' => 0,
                'total_due' => 0,
                'total_monthly_deposit' => 0,
                'total_special_deposit' => 0,
                'total_deposit' => 0,
                'current_advance_balance' => 0,
                'current_balance_without_advance' => 0,
                'current_balance_with_advance' => 0,
                'total_income' => 0,
                'total_donors' => 0,
                'summary_total_monthly_deposit' => 0,
                'summary_total_special_deposit' => 0,
                'summary_total_income' => 0,
                'summary_total_deposit' => 0,
                'summary_total_expenses' => 0,
                'summary_current_balance_without_advance' => 0,
                'summary_current_advance_balance' => 0,
                'summary_current_balance_with_advance' => 0,
                'auto_subscription_this_month_count' => 0,
                'auto_subscription_this_month_amount' => 0,
                'auto_due_payment_this_month_count' => 0,
                'auto_due_payment_this_month_amount' => 0,
            ];
            $dashboardCharts = [
                'income' => [
                    'slices' => [[
                        'label' => 'No Income',
                        'amount' => 0.0,
                        'pct' => 100,
                        'color' => '#cbd5e1',
                    ]],
                    'total' => 0.0,
                ],
                'expense' => [
                    'slices' => [[
                        'label' => 'No Expense',
                        'amount' => 0.0,
                        'pct' => 100,
                        'color' => '#cbd5e1',
                    ]],
                    'total' => 0.0,
                ],
            ];
            $dashboardPaymentMethodBalances = [
                'items' => [],
                'total' => 0.0,
            ];
            $dashboardLoanSummary = [
                'total_given' => 0.0,
                'total_recovered' => 0.0,
                'total_due' => 0.0,
                'overdue_count' => 0,
            ];
            $currentYear = (int) now()->year;
            $selectedYear = $request->filled('year') ? (int) $request->integer('year') : $currentYear;
            $fromDate = $request->date('from_date');
            $toDate = $request->date('to_date');
            $isCustomRange = $fromDate || $toDate;

            if (! $fromDate && ! $toDate) {
                $fromDate = Carbon::create($selectedYear, 1, 1)->startOfDay();
                $toDate = Carbon::create($selectedYear, 12, 31)->endOfDay();
            } else {
                $fromDate = $fromDate ? $fromDate->startOfDay() : null;
                $toDate = $toDate ? $toDate->endOfDay() : null;
            }

            if ($fromDate && $toDate && $fromDate->gt($toDate)) {
                [$fromDate, $toDate] = [$toDate->copy()->startOfDay(), $fromDate->copy()->endOfDay()];
            }

            $dashboardFilters = [
                'year' => $selectedYear,
                'from_date' => $fromDate?->toDateString(),
                'to_date' => $toDate?->toDateString(),
                'is_custom_range' => $isCustomRange,
                'year_options' => [$currentYear],
            ];
            $memorendum = null;

            if (Schema::hasTable('app_settings')) {
                $memorendum = AppSetting::getValue('memorendum');
            }

            if (Schema::hasTable('donations')) {
                $approvedDonations = Donation::query()->where('status', 'approved');

                if ($fromDate) {
                    $approvedDonations->whereDate('donation_date', '>=', $fromDate->toDateString());
                }

                if ($toDate) {
                    $approvedDonations->whereDate('donation_date', '<=', $toDate->toDateString());
                }

                $yearOptions = Donation::query()
                    ->selectRaw('YEAR(donation_date) as year')
                    ->whereNotNull('donation_date')
                    ->distinct()
                    ->orderByDesc('year')
                    ->pluck('year')
                    ->filter()
                    ->map(fn ($year) => (int) $year)
                    ->values()
                    ->all();

                if (! in_array($currentYear, $yearOptions, true)) {
                    array_unshift($yearOptions, $currentYear);
                }

                $dashboardFilters['year_options'] = array_values(array_unique($yearOptions));

                $donationStats['total_amount'] = (float) (clone $approvedDonations)->sum('amount');
                $donationStats['total_count'] = (int) (clone $approvedDonations)->count();
                $donationStats['total_donors'] = (int) (clone $approvedDonations)->distinct('user_id')->count('user_id');
                $donationStats['recent_donations'] = (clone $approvedDonations)
                    ->with('user:id,name')
                    ->latest('donation_date')
                    ->latest('id')
                    ->take(5)
                    ->get();

                $adminIncomeChartQuery = Donation::query()
                    ->selectRaw('income_receipt_heads.name as name, SUM(donations.amount) as total')
                    ->join('income_receipt_heads', 'income_receipt_heads.id', '=', 'donations.income_receipt_head_id')
                    ->where('donations.status', 'approved')
                    ->where('donations.donation_type', Donation::TYPE_INCOME);

                $adminExpenseChartQuery = Donation::query()
                    ->selectRaw('expense_payment_heads.name as name, SUM(donations.amount) as total')
                    ->join('expense_payment_heads', 'expense_payment_heads.id', '=', 'donations.expense_payment_head_id')
                    ->where('donations.status', 'approved')
                    ->where('donations.donation_type', Donation::TYPE_EXPENSE);

                if ($fromDate) {
                    $adminIncomeChartQuery->whereDate('donations.donation_date', '>=', $fromDate->toDateString());
                    $adminExpenseChartQuery->whereDate('donations.donation_date', '>=', $fromDate->toDateString());
                }

                if ($toDate) {
                    $adminIncomeChartQuery->whereDate('donations.donation_date', '<=', $toDate->toDateString());
                    $adminExpenseChartQuery->whereDate('donations.donation_date', '<=', $toDate->toDateString());
                }

                $overallDashboardCharts = [
                    'income' => $buildPieChartSlices(
                        $adminIncomeChartQuery->groupBy('income_receipt_heads.name')->orderByDesc('total')->get(),
                        'No Income',
                        ['#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6', '#14b8a6']
                    ),
                    'expense' => $buildPieChartSlices(
                        $adminExpenseChartQuery->groupBy('expense_payment_heads.name')->orderByDesc('total')->get(),
                        'No Expense',
                        ['#ef4444', '#f97316', '#eab308', '#8b5cf6', '#06b6d4', '#22c55e']
                    ),
                ];

                if (Schema::hasTable('payment_methods')) {
                    $paymentMethodBalanceRows = Donation::query()
                        ->selectRaw("
                            payment_method_id,
                            SUM(
                                CASE
                                    WHEN donation_type = 'monthly_transaction' THEN amount
                                    WHEN donation_type = 'special_transaction' THEN amount
                                    WHEN donation_type = 'income' THEN amount
                                    WHEN donation_type = 'advance_payment' THEN advance_payment
                                    WHEN donation_type = 'expense' THEN -amount
                                    ELSE 0
                                END
                            ) as balance
                        ")
                        ->where('status', 'approved')
                        ->whereNotNull('payment_method_id');

                    if ($fromDate) {
                        $paymentMethodBalanceRows->whereDate('donation_date', '>=', $fromDate->toDateString());
                    }

                    if ($toDate) {
                        $paymentMethodBalanceRows->whereDate('donation_date', '<=', $toDate->toDateString());
                    }

                    $paymentMethodBalanceMap = $paymentMethodBalanceRows
                        ->groupBy('payment_method_id')
                        ->pluck('balance', 'payment_method_id');

                    $paymentMethodItems = PaymentMethod::query()
                        ->orderBy('order_number')
                        ->orderBy('id')
                        ->get()
                        ->reject(fn (PaymentMethod $paymentMethod) => $paymentMethod->isFromAdvance())
                        ->map(function (PaymentMethod $paymentMethod) use ($paymentMethodBalanceMap) {
                            return [
                                'id' => $paymentMethod->id,
                                'name' => $paymentMethod->name,
                                'amount' => (float) ($paymentMethodBalanceMap[$paymentMethod->id] ?? 0),
                            ];
                        })
                        ->values()
                        ->all();

                    $dashboardPaymentMethodBalances = [
                        'items' => $paymentMethodItems,
                        'total' => (float) collect($paymentMethodItems)->sum('amount'),
                    ];
                }

                $activeDonorsQuery = User::query()
                    ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'));

                if (Schema::hasColumn('users', 'suspended_at')) {
                    $activeDonorsQuery->whereNull('suspended_at');
                }

                $activeDonorIds = (clone $activeDonorsQuery)->pluck('id');
                $approvedDonorDonations = Donation::query()
                    ->where('status', 'approved')
                    ->whereIn('user_id', $activeDonorIds);

                if ($fromDate) {
                    $approvedDonorDonations->whereDate('donation_date', '>=', $fromDate->toDateString());
                }

                if ($toDate) {
                    $approvedDonorDonations->whereDate('donation_date', '<=', $toDate->toDateString());
                }

                $approvedDonorMonthlyDonations = (clone $approvedDonorDonations)
                    ->where('donation_type', Donation::TYPE_MONTHLY);
                $approvedDonorAdvanceDonations = (clone $approvedDonorDonations)
                    ->where('donation_type', Donation::TYPE_ADVANCE);
                $approvedDonorSpecialDonations = (clone $approvedDonorDonations)
                    ->where('donation_type', Donation::TYPE_SPECIAL);
                $approvedDonorIncomeDonations = (clone $approvedDonorDonations)
                    ->where('donation_type', Donation::TYPE_INCOME);
                $approvedDonorExpenseDonations = (clone $approvedDonorDonations)
                    ->where('donation_type', Donation::TYPE_EXPENSE);
                $approvedDonorFromAdvanceMonthlyDonations = (clone $approvedDonorMonthlyDonations)
                    ->whereHas('paymentMethod', fn ($query) => $query->where('name', 'From Advance'));

                $overallSummaryTotalMonthlyDeposit = (float) (clone $approvedDonorMonthlyDonations)->sum('amount');
                $overallSummaryTotalSpecialDeposit = (float) (clone $approvedDonorSpecialDonations)->sum('amount');
                $overallSummaryTotalIncome = (float) (clone $approvedDonations)
                    ->where('donation_type', Donation::TYPE_INCOME)
                    ->sum('amount');
                $overallSummaryTotalExpenses = (float) (clone $approvedDonations)
                    ->where('donation_type', Donation::TYPE_EXPENSE)
                    ->sum('amount');
                $overallSummaryCurrentAdvanceBalance = max(
                    0,
                    (float) (clone $approvedDonorAdvanceDonations)->sum('advance_payment')
                    - (float) (clone $approvedDonorFromAdvanceMonthlyDonations)->sum('amount')
                );
                $overallSummaryTotalDeposit = $overallSummaryTotalMonthlyDeposit
                    + $overallSummaryTotalSpecialDeposit
                    + $overallSummaryTotalIncome;
                $overallSummaryCurrentBalanceWithoutAdvance = $overallSummaryTotalDeposit - $overallSummaryTotalExpenses;
                $overallSummaryCurrentBalanceWithAdvance = $overallSummaryCurrentBalanceWithoutAdvance + $overallSummaryCurrentAdvanceBalance;

                if ($user && ! $isAdminDashboard) {
                    $myApprovedDonations = Donation::query()
                        ->where('user_id', $user->id)
                        ->where('status', 'approved');

                    if ($fromDate) {
                        $myApprovedDonations->whereDate('donation_date', '>=', $fromDate->toDateString());
                    }

                    if ($toDate) {
                        $myApprovedDonations->whereDate('donation_date', '<=', $toDate->toDateString());
                    }

                    $donationStats['my_total_amount'] = (float) (clone $myApprovedDonations)->sum('amount');
                    $donationStats['my_total_count'] = (int) (clone $myApprovedDonations)->count();
                    $donationStats['my_recent_donations'] = (clone $myApprovedDonations)
                        ->latest('donation_date')
                        ->latest('id')
                        ->take(5)
                        ->get();

                    $monthlySubscription = (float) ($user->monthly_subscription_amount ?? 0);
                    $approvedMonthlyDonations = (clone $myApprovedDonations)
                        ->where('donation_type', Donation::TYPE_MONTHLY);
                    $approvedAdvanceDonations = (clone $myApprovedDonations)
                        ->where('donation_type', Donation::TYPE_ADVANCE);
                    $approvedSpecialDonations = (clone $myApprovedDonations)
                        ->where('donation_type', Donation::TYPE_SPECIAL);
                    $approvedIncomeDonations = (clone $myApprovedDonations)
                        ->where('donation_type', Donation::TYPE_INCOME);
                    $approvedExpenseDonations = (clone $myApprovedDonations)
                        ->where('donation_type', Donation::TYPE_EXPENSE);
                    $approvedFromAdvanceMonthlyDonations = (clone $approvedMonthlyDonations)
                        ->whereHas('paymentMethod', fn ($query) => $query->where('name', 'From Advance'));

                    $lastPaymentMonth = (clone $approvedMonthlyDonations)->max('payment_month');
                    $lastPaymentMonthDate = $lastPaymentMonth ? Carbon::parse($lastPaymentMonth)->startOfMonth() : null;
                    $allDueMonths = $getUserDueMonths($user);
                    $dueMonthCount = count($allDueMonths);

                    $totalMonthlyDeposit = (float) (clone $approvedMonthlyDonations)->sum('amount');
                    $totalSpecialDeposit = (float) (clone $approvedSpecialDonations)->sum('amount');
                    $totalIncomeAmount = (float) (clone $approvedIncomeDonations)->sum('amount');
                    $totalExpenseAmount = (float) (clone $approvedExpenseDonations)->sum('amount');
                    $totalApprovedAdvancePayment = (float) (clone $approvedAdvanceDonations)->sum('advance_payment');
                    $currentAdvanceBalance = max(
                        0,
                        $totalApprovedAdvancePayment
                        - (float) (clone $approvedFromAdvanceMonthlyDonations)->sum('amount')
                    );
                    $totalDue = max(0, $dueMonthCount * $monthlySubscription);
                    $currentDepositWithoutAdvance = $totalMonthlyDeposit + $totalSpecialDeposit;
                    $currentDepositWithAdvance = $currentDepositWithoutAdvance + $currentAdvanceBalance;
                    $dashboardMetrics = [
                        'last_payment_month' => $lastPaymentMonthDate,
                        'monthly_subscription' => $monthlySubscription,
                        'due_month_count' => $dueMonthCount,
                        'total_due' => $totalDue,
                        'total_monthly_deposit' => $totalMonthlyDeposit,
                        'total_special_deposit' => $totalSpecialDeposit,
                        'total_deposit' => $currentDepositWithoutAdvance,
                        'current_advance_balance' => $currentAdvanceBalance,
                        'current_balance_without_advance' => $currentDepositWithoutAdvance,
                        'current_balance_with_advance' => $currentDepositWithAdvance,
                        'total_income' => (float) ((clone $approvedDonations)->sum('amount') + (clone $approvedDonations)->sum('advance_payment')),
                        'total_donors' => Schema::hasColumn('users', 'suspended_at')
                            ? User::query()
                                ->whereNull('suspended_at')
                                ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
                                ->count()
                            : User::query()
                                ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
                                ->count(),
                        'summary_total_monthly_deposit' => $overallSummaryTotalMonthlyDeposit,
                        'summary_total_special_deposit' => $overallSummaryTotalSpecialDeposit,
                        'summary_total_income' => $overallSummaryTotalIncome,
                        'summary_total_deposit' => $overallSummaryTotalDeposit,
                        'summary_total_expenses' => $overallSummaryTotalExpenses,
                        'summary_current_balance_without_advance' => $overallSummaryCurrentBalanceWithoutAdvance,
                        'summary_current_advance_balance' => $overallSummaryCurrentAdvanceBalance,
                        'summary_current_balance_with_advance' => $overallSummaryCurrentBalanceWithAdvance,
                        'auto_subscription_this_month_count' => 0,
                        'auto_subscription_this_month_amount' => 0,
                        'auto_due_payment_this_month_count' => 0,
                        'auto_due_payment_this_month_amount' => 0,
                    ];

                    $dashboardCharts = $overallDashboardCharts;
                } elseif ($isAdminDashboard) {
                    $approvedMonthlyDonations = (clone $approvedDonorDonations)
                        ->where('donation_type', Donation::TYPE_MONTHLY);
                    $approvedAdvanceDonations = (clone $approvedDonorDonations)
                        ->where('donation_type', Donation::TYPE_ADVANCE);
                    $approvedSpecialDonations = (clone $approvedDonorDonations)
                        ->where('donation_type', Donation::TYPE_SPECIAL);
                    $approvedIncomeDonations = (clone $approvedDonorDonations)
                        ->where('donation_type', Donation::TYPE_INCOME);
                    $approvedExpenseDonations = (clone $approvedDonorDonations)
                        ->where('donation_type', Donation::TYPE_EXPENSE);
                    $approvedFromAdvanceMonthlyDonations = (clone $approvedMonthlyDonations)
                        ->whereHas('paymentMethod', fn ($query) => $query->where('name', 'From Advance'));

                    $totalMonthlyDeposit = (float) (clone $approvedMonthlyDonations)->sum('amount');
                    $totalSpecialDeposit = (float) (clone $approvedSpecialDonations)->sum('amount');
                    $totalIncomeAmount = (float) (clone $approvedIncomeDonations)->sum('amount');
                    $totalExpenseAmount = (float) (clone $approvedExpenseDonations)->sum('amount');
                    $totalDeposit = $totalMonthlyDeposit + $totalSpecialDeposit;
                    $totalApprovedAdvancePayment = (float) (clone $approvedAdvanceDonations)->sum('advance_payment');
                    $currentAdvanceBalance = max(
                        0,
                        $totalApprovedAdvancePayment
                        - (float) (clone $approvedFromAdvanceMonthlyDonations)->sum('amount')
                    );
                    $dashboardMetrics = [
                        'last_payment_month' => null,
                        'monthly_subscription' => (float) (clone $activeDonorsQuery)->sum('monthly_subscription_amount'),
                        'due_month_count' => 0,
                        'total_due' => 0,
                        'total_monthly_deposit' => $totalMonthlyDeposit,
                        'total_special_deposit' => $totalSpecialDeposit,
                        'total_deposit' => $totalDeposit,
                        'current_advance_balance' => $currentAdvanceBalance,
                        'current_balance_without_advance' => $totalDeposit,
                        'current_balance_with_advance' => $totalDeposit + $currentAdvanceBalance,
                        'total_income' => (float) ((clone $approvedDonorDonations)->sum('amount') + (clone $approvedDonorDonations)->sum('advance_payment')),
                        'total_donors' => (int) (clone $activeDonorsQuery)->count(),
                        'summary_total_monthly_deposit' => $overallSummaryTotalMonthlyDeposit,
                        'summary_total_special_deposit' => $overallSummaryTotalSpecialDeposit,
                        'summary_total_income' => $overallSummaryTotalIncome,
                        'summary_total_deposit' => $overallSummaryTotalDeposit,
                        'summary_total_expenses' => $overallSummaryTotalExpenses,
                        'summary_current_balance_without_advance' => $overallSummaryCurrentBalanceWithoutAdvance,
                        'summary_current_advance_balance' => $overallSummaryCurrentAdvanceBalance,
                        'summary_current_balance_with_advance' => $overallSummaryCurrentBalanceWithAdvance,
                        'auto_subscription_this_month_count' => (int) Donation::query()
                            ->where('donation_type', Donation::TYPE_MONTHLY)
                            ->whereIn('status', ['pending', 'approved'])
                            ->whereBetween('donation_date', [
                                now()->startOfMonth()->toDateString(),
                                now()->endOfMonth()->toDateString(),
                            ])
                            ->where('note', GenerateMonthlySubscriptionsFromAdvance::AUTO_NOTE.' (Current Month)')
                            ->count(),
                        'auto_subscription_this_month_amount' => (float) Donation::query()
                            ->where('donation_type', Donation::TYPE_MONTHLY)
                            ->whereIn('status', ['pending', 'approved'])
                            ->whereBetween('donation_date', [
                                now()->startOfMonth()->toDateString(),
                                now()->endOfMonth()->toDateString(),
                            ])
                            ->where('note', GenerateMonthlySubscriptionsFromAdvance::AUTO_NOTE.' (Current Month)')
                            ->sum('amount'),
                        'auto_due_payment_this_month_count' => (int) Donation::query()
                            ->where('donation_type', Donation::TYPE_MONTHLY)
                            ->whereIn('status', ['pending', 'approved'])
                            ->whereBetween('donation_date', [
                                now()->startOfMonth()->toDateString(),
                                now()->endOfMonth()->toDateString(),
                            ])
                            ->where('note', 'like', GenerateMonthlySubscriptionsFromAdvance::AUTO_NOTE.' (Due Payment:%')
                            ->count(),
                        'auto_due_payment_this_month_amount' => (float) Donation::query()
                            ->where('donation_type', Donation::TYPE_MONTHLY)
                            ->whereIn('status', ['pending', 'approved'])
                            ->whereBetween('donation_date', [
                                now()->startOfMonth()->toDateString(),
                                now()->endOfMonth()->toDateString(),
                            ])
                            ->where('note', 'like', GenerateMonthlySubscriptionsFromAdvance::AUTO_NOTE.' (Due Payment:%')
                            ->sum('amount'),
                    ];

                    $dashboardCharts = $overallDashboardCharts;
                }
            }

            if (Schema::hasTable('loans')) {
                $loanService = app(LoanService::class);
                $dashboardLoanSummary = $loanService->summary();
                $loanOutstanding = (float) ($dashboardLoanSummary['total_due'] ?? 0);

                foreach (['current_balance_with_advance', 'summary_current_balance_with_advance'] as $metricKey) {
                    $dashboardMetrics[$metricKey] = max(0, (float) ($dashboardMetrics[$metricKey] ?? 0) - $loanOutstanding);
                }
            }

            $view->with('donationStats', $donationStats);
            $view->with('dashboardMetrics', $dashboardMetrics);
            $view->with('dashboardCharts', $dashboardCharts);
            $view->with('dashboardPaymentMethodBalances', $dashboardPaymentMethodBalances);
            $view->with('dashboardLoanSummary', $dashboardLoanSummary);
            $view->with('dashboardFilters', $dashboardFilters);
            $view->with('memorendum', $memorendum);
        });
    }
}
