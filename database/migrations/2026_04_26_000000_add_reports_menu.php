<?php

use App\Models\Menu;
use App\Services\MenuPermissionService;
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

        Menu::query()->updateOrCreate(
            ['key' => 'reports'],
            [
                'name' => 'Reports',
                'route_name' => 'reports.*',
                'section' => 'main',
                'sort_order' => 8,
                'is_active' => true,
            ]
        );

        app(MenuPermissionService::class)->clearCache();
    }

    public function down(): void
    {
        if (! Schema::hasTable('menus')) {
            return;
        }

        $menu = Menu::query()->where('key', 'reports')->first();

        if ($menu && Schema::hasTable('menu_role')) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
        }

        $menu?->delete();

        app(MenuPermissionService::class)->clearCache();
    }
};
