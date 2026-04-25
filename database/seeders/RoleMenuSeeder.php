<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Services\MenuPermissionService;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleMenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['name' => 'Dashboard', 'key' => 'dashboard', 'route_name' => 'tyro-dashboard.index', 'section' => 'main', 'sort_order' => 1],
            ['name' => 'Profile', 'key' => 'profile', 'route_name' => 'tyro-dashboard.profile*', 'section' => 'main', 'sort_order' => 2],
            ['name' => 'Transaction', 'key' => 'donations', 'route_name' => 'donations.*', 'section' => 'main', 'sort_order' => 3],
            ['name' => 'Special Transaction', 'key' => 'special_transactions', 'route_name' => 'special-transactions.*', 'section' => 'main', 'sort_order' => 4],
            ['name' => 'Due Payment', 'key' => 'due_payments', 'route_name' => 'due-payments.*', 'section' => 'main', 'sort_order' => 5],
            ['name' => 'Dashboard Components', 'key' => 'dashboard_components', 'route_name' => 'tyro-dashboard.*components*', 'section' => 'main', 'sort_order' => 6],
            ['name' => 'Widgets', 'key' => 'widgets', 'route_name' => 'tyro-dashboard.*widgets*', 'section' => 'main', 'sort_order' => 7],
            ['name' => 'Reports', 'key' => 'reports', 'route_name' => 'reports.*', 'section' => 'main', 'sort_order' => 8],
            ['name' => 'Users', 'key' => 'users', 'route_name' => 'tyro-dashboard.users.*', 'section' => 'administration', 'sort_order' => 10],
            ['name' => 'Donor List', 'key' => 'donor_lists', 'route_name' => 'donor-lists.*', 'section' => 'administration', 'sort_order' => 11],
            ['name' => 'Due Donor List', 'key' => 'due_donor_lists', 'route_name' => 'due-donor-lists.*', 'section' => 'administration', 'sort_order' => 12],
            ['name' => 'Advance Balance Donor List', 'key' => 'advance_balance_donor_lists', 'route_name' => 'advance-balance-donor-lists.*', 'section' => 'administration', 'sort_order' => 12],
            ['name' => 'Roles', 'key' => 'roles', 'route_name' => 'tyro-dashboard.roles.*', 'section' => 'administration', 'sort_order' => 13],
            ['name' => 'Privileges', 'key' => 'privileges', 'route_name' => 'tyro-dashboard.privileges.*', 'section' => 'administration', 'sort_order' => 14],
            ['name' => 'App Info', 'key' => 'app_info', 'route_name' => 'app-info.*', 'section' => 'administration', 'sort_order' => 15],
            ['name' => 'Email Setup', 'key' => 'email_setup', 'route_name' => 'email-setup.*', 'section' => 'administration', 'sort_order' => 16],
            ['name' => 'Payment Method', 'key' => 'payment_methods', 'route_name' => 'payment-methods.*', 'section' => 'administration', 'sort_order' => 17],
            ['name' => 'Special Transaction Head', 'key' => 'special_transaction_heads', 'route_name' => 'special-transaction-heads.*', 'section' => 'administration', 'sort_order' => 18],
            ['name' => 'Memorendum', 'key' => 'memorendum', 'route_name' => 'memorendum.*', 'section' => 'administration', 'sort_order' => 19],
            ['name' => 'Necessary PDF/Image File List', 'key' => 'necessary_files', 'route_name' => 'necessary-files.*', 'section' => 'administration', 'sort_order' => 20],
            ['name' => 'Role Menu Permissions', 'key' => 'role_menu_permissions', 'route_name' => 'role-menus.*', 'section' => 'administration', 'sort_order' => 21],
            ['name' => 'Audit Logs', 'key' => 'audits', 'route_name' => 'tyro-dashboard.audits.*', 'section' => 'administration', 'sort_order' => 22],
            ['name' => 'Invitation Admin', 'key' => 'invitations_admin', 'route_name' => 'tyro-dashboard.invitations.admin.*', 'section' => 'administration', 'sort_order' => 23],
            ['name' => 'Income / Receipt List', 'key' => 'income_receipt_list', 'route_name' => 'income-receipt-list.*', 'section' => 'administration', 'sort_order' => 24],
            ['name' => 'Expense / Payment', 'key' => 'expense_payment', 'route_name' => 'expense-payment.*', 'section' => 'administration', 'sort_order' => 25],
            ['name' => 'Invitation User', 'key' => 'invitations_user', 'route_name' => 'tyro-dashboard.invitations.*', 'section' => 'main', 'sort_order' => 4],
            ['name' => 'Loan Dashboard', 'key' => 'loan_dashboard', 'route_name' => 'loans.dashboard', 'section' => 'loan_info', 'sort_order' => 1],
            ['name' => 'Give Loan', 'key' => 'give_loan', 'route_name' => 'loans.create', 'section' => 'loan_info', 'sort_order' => 2],
            ['name' => 'Loan List', 'key' => 'loan_list', 'route_name' => 'loans.index', 'section' => 'loan_info', 'sort_order' => 3],
            ['name' => 'Due Loan List', 'key' => 'due_loan_list', 'route_name' => 'loans.due', 'section' => 'loan_info', 'sort_order' => 4],
            ['name' => 'Loan Payments', 'key' => 'loan_payments', 'route_name' => 'loan-payments.*', 'section' => 'loan_info', 'sort_order' => 5],
            ['name' => 'User Loan History', 'key' => 'user_loan_history', 'route_name' => 'loan-history.*', 'section' => 'loan_info', 'sort_order' => 6],
            ['name' => 'Zakat Dashboard', 'key' => 'zakat_dashboard', 'route_name' => 'zakat.dashboard', 'section' => 'zakat', 'sort_order' => 1],
            ['name' => 'Zakat Head Management', 'key' => 'zakat_heads', 'route_name' => 'zakat-heads.*', 'section' => 'zakat', 'sort_order' => 2],
            ['name' => 'Give Zakat', 'key' => 'give_zakat', 'route_name' => 'zakat.create', 'section' => 'zakat', 'sort_order' => 3],
            ['name' => 'Zakat Approval', 'key' => 'zakat_approval', 'route_name' => 'zakat.approval', 'section' => 'zakat', 'sort_order' => 4],
            ['name' => 'Zakat History', 'key' => 'zakat_history', 'route_name' => 'zakat.history', 'section' => 'zakat', 'sort_order' => 5],
            ['name' => 'Zakat Report', 'key' => 'zakat_report', 'route_name' => 'zakat.report', 'section' => 'zakat', 'sort_order' => 6],
        ];

        foreach ($menus as $menuData) {
            Menu::query()->updateOrCreate(
                ['key' => $menuData['key']],
                array_merge($menuData, ['is_active' => true])
            );
        }

        $adminRole = Role::query()->where('slug', 'admin')->first();
        $subAdminRole = Role::query()->where('slug', 'sub-admin')->first();
        $donorRole = Role::query()->where('slug', 'donor')->first();

        $menuIdsByKey = Menu::query()->pluck('id', 'key');

        if ($adminRole) {
            DB::table('menu_role')->where('role_id', $adminRole->id)->delete();
            foreach ($menuIdsByKey as $key => $menuId) {
                if ($key === 'reports') {
                    continue;
                }

                DB::table('menu_role')->updateOrInsert(
                    ['menu_id' => $menuId, 'role_id' => $adminRole->id],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }

        if ($subAdminRole) {
            $allowedKeys = ['dashboard', 'profile', 'donations', 'special_transactions', 'due_payments', 'dashboard_components', 'widgets', 'users', 'donor_lists', 'due_donor_lists', 'advance_balance_donor_lists', 'roles', 'app_info', 'email_setup', 'payment_methods', 'special_transaction_heads', 'memorendum', 'necessary_files', 'invitations_admin', 'income_receipt_list', 'expense_payment', 'loan_dashboard', 'give_loan', 'loan_list', 'due_loan_list', 'loan_payments', 'user_loan_history', 'zakat_dashboard', 'zakat_heads', 'give_zakat', 'zakat_approval', 'zakat_history', 'zakat_report'];
            DB::table('menu_role')->where('role_id', $subAdminRole->id)->delete();

            foreach ($allowedKeys as $key) {
                if (! isset($menuIdsByKey[$key])) {
                    continue;
                }

                DB::table('menu_role')->updateOrInsert(
                    ['menu_id' => $menuIdsByKey[$key], 'role_id' => $subAdminRole->id],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }

        if ($donorRole) {
            $allowedKeys = ['dashboard', 'profile', 'donations', 'special_transactions', 'due_payments', 'memorendum', 'necessary_files', 'dashboard_components', 'widgets', 'invitations_user', 'loan_payments', 'user_loan_history', 'give_zakat', 'zakat_history'];
            DB::table('menu_role')->where('role_id', $donorRole->id)->delete();

            foreach ($allowedKeys as $key) {
                if (! isset($menuIdsByKey[$key])) {
                    continue;
                }

                DB::table('menu_role')->updateOrInsert(
                    ['menu_id' => $menuIdsByKey[$key], 'role_id' => $donorRole->id],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }

        app(MenuPermissionService::class)->clearCache();
    }
}
