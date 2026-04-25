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

        $menu = Menu::query()->updateOrCreate(
            ['key' => 'special_transaction_heads'],
            [
                'name' => 'Special Transaction Head',
                'route_name' => 'special-transaction-heads.*',
                'section' => 'administration',
                'sort_order' => 14,
                'is_active' => true,
            ]
        );

        if (! Schema::hasTable('menu_role')) {
            return;
        }

        $adminRole = Role::query()->where('slug', 'admin')->first();
        $subAdminRole = Role::query()->where('slug', 'sub-admin')->first();

        foreach ([$adminRole, $subAdminRole] as $role) {
            if (! $role) {
                continue;
            }

            DB::table('menu_role')->updateOrInsert(
                ['menu_id' => $menu->id, 'role_id' => $role->id],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        app(MenuPermissionService::class)->clearCache();
    }

    public function down(): void
    {
        if (! Schema::hasTable('menus')) {
            return;
        }

        $menu = Menu::query()->where('key', 'special_transaction_heads')->first();

        if ($menu && Schema::hasTable('menu_role')) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
        }

        if ($menu) {
            $menu->delete();
        }

        if (app()->bound(MenuPermissionService::class)) {
            app(MenuPermissionService::class)->clearCache();
        }
    }
};
