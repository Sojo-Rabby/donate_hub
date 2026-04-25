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
        if (! Schema::hasTable('menus') || ! Schema::hasTable('menu_role')) {
            return;
        }

        $menu = Menu::query()->where('key', 'necessary_files')->first();
        $donorRole = Role::query()->where('slug', 'donor')->first();

        if (! $menu || ! $donorRole) {
            return;
        }

        DB::table('menu_role')->updateOrInsert(
            ['menu_id' => $menu->id, 'role_id' => $donorRole->id],
            ['created_at' => now(), 'updated_at' => now()]
        );

        app(MenuPermissionService::class)->clearCache();
    }

    public function down(): void
    {
        if (! Schema::hasTable('menus') || ! Schema::hasTable('menu_role')) {
            return;
        }

        $menu = Menu::query()->where('key', 'necessary_files')->first();
        $donorRole = Role::query()->where('slug', 'donor')->first();

        if ($menu && $donorRole) {
            DB::table('menu_role')
                ->where('menu_id', $menu->id)
                ->where('role_id', $donorRole->id)
                ->delete();
        }

        if (app()->bound(MenuPermissionService::class)) {
            app(MenuPermissionService::class)->clearCache();
        }
    }
};
