<?php

use App\Models\Menu;
use App\Services\MenuPermissionService;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $menu = Menu::query()->updateOrCreate(
            ['key' => 'due_payments'],
            [
                'name' => 'Due Payment',
                'route_name' => 'due-payments.*',
                'section' => 'main',
                'sort_order' => 4,
                'is_active' => true,
            ]
        );

        $roleSlugs = ['admin', 'sub-admin', 'donor'];
        $roles = Role::query()->whereIn('slug', $roleSlugs)->get(['id']);

        foreach ($roles as $role) {
            DB::table('menu_role')->updateOrInsert(
                ['menu_id' => $menu->id, 'role_id' => $role->id],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        app(MenuPermissionService::class)->clearCache();
    }

    public function down(): void
    {
        $menu = Menu::query()->where('key', 'due_payments')->first();

        if ($menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->delete();
        }

        app(MenuPermissionService::class)->clearCache();
    }
};
