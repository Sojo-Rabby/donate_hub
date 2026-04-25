<?php

use App\Models\Menu;
use App\Services\MenuPermissionService;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menus')) {
            return;
        }

        $menus = [
            ['name' => 'Loan Dashboard', 'key' => 'loan_dashboard', 'route_name' => 'loans.dashboard', 'section' => 'loan_info', 'sort_order' => 1],
            ['name' => 'Give Loan', 'key' => 'give_loan', 'route_name' => 'loans.create', 'section' => 'loan_info', 'sort_order' => 2],
            ['name' => 'Loan List', 'key' => 'loan_list', 'route_name' => 'loans.index', 'section' => 'loan_info', 'sort_order' => 3],
            ['name' => 'Due Loan List', 'key' => 'due_loan_list', 'route_name' => 'loans.due', 'section' => 'loan_info', 'sort_order' => 4],
            ['name' => 'Loan Payments', 'key' => 'loan_payments', 'route_name' => 'loan-payments.*', 'section' => 'loan_info', 'sort_order' => 5],
            ['name' => 'User Loan History', 'key' => 'user_loan_history', 'route_name' => 'loan-history.*', 'section' => 'loan_info', 'sort_order' => 6],
        ];

        foreach ($menus as $menuData) {
            $menu = Menu::query()->updateOrCreate(
                ['key' => $menuData['key']],
                array_merge($menuData, ['is_active' => true])
            );

            $roleSlugs = in_array($menuData['key'], ['loan_payments', 'user_loan_history'], true)
                ? ['admin', 'sub-admin', 'donor']
                : ['admin', 'sub-admin'];

            Role::query()->whereIn('slug', $roleSlugs)->get()->each(function (Role $role) use ($menu) {
                DB::table('menu_role')->updateOrInsert(
                    ['menu_id' => $menu->id, 'role_id' => $role->id],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            });
        }

        app(MenuPermissionService::class)->clearCache();
    }

    public function down(): void
    {
        if (! Schema::hasTable('menus')) {
            return;
        }

        $keys = ['loan_dashboard', 'give_loan', 'loan_list', 'due_loan_list', 'loan_payments', 'user_loan_history'];
        $menus = Menu::query()->whereIn('key', $keys)->get();

        if (Schema::hasTable('menu_role')) {
            DB::table('menu_role')->whereIn('menu_id', $menus->pluck('id'))->delete();
        }

        Menu::query()->whereIn('key', $keys)->delete();
        app(MenuPermissionService::class)->clearCache();
    }
};
