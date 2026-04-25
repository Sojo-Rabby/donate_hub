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
            ['name' => 'Zakat Dashboard', 'key' => 'zakat_dashboard', 'route_name' => 'zakat.dashboard', 'section' => 'zakat', 'sort_order' => 1],
            ['name' => 'Zakat Head Management', 'key' => 'zakat_heads', 'route_name' => 'zakat-heads.*', 'section' => 'zakat', 'sort_order' => 2],
            ['name' => 'Give Zakat', 'key' => 'give_zakat', 'route_name' => 'zakat.create', 'section' => 'zakat', 'sort_order' => 3],
            ['name' => 'Zakat Approval', 'key' => 'zakat_approval', 'route_name' => 'zakat.approval', 'section' => 'zakat', 'sort_order' => 4],
            ['name' => 'Zakat History', 'key' => 'zakat_history', 'route_name' => 'zakat.history', 'section' => 'zakat', 'sort_order' => 5],
            ['name' => 'Zakat Report', 'key' => 'zakat_report', 'route_name' => 'zakat.report', 'section' => 'zakat', 'sort_order' => 6],
        ];

        foreach ($menus as $menuData) {
            $menu = Menu::query()->updateOrCreate(
                ['key' => $menuData['key']],
                array_merge($menuData, ['is_active' => true])
            );

            $roleSlugs = in_array($menuData['key'], ['give_zakat', 'zakat_history'], true)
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

        $keys = ['zakat_dashboard', 'zakat_heads', 'give_zakat', 'zakat_approval', 'zakat_history', 'zakat_report'];
        $menus = Menu::query()->whereIn('key', $keys)->get();

        if (Schema::hasTable('menu_role')) {
            DB::table('menu_role')->whereIn('menu_id', $menus->pluck('id'))->delete();
        }

        Menu::query()->whereIn('key', $keys)->delete();
        app(MenuPermissionService::class)->clearCache();
    }
};
