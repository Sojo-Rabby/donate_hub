<?php

use App\Models\Menu;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $menu = Menu::query()->updateOrCreate(
            ['key' => 'advance_balance_donor_lists'],
            [
                'name' => 'Advance Balance Donor List',
                'route_name' => 'advance-balance-donor-lists.*',
                'section' => 'administration',
                'sort_order' => 12,
                'is_active' => true,
            ]
        );

        $roles = Role::query()->whereIn('slug', ['admin', 'sub-admin'])->get();

        foreach ($roles as $role) {
            DB::table('menu_role')->updateOrInsert(
                ['menu_id' => $menu->id, 'role_id' => $role->id],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        $menu = Menu::query()->where('key', 'advance_balance_donor_lists')->first();

        if ($menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->delete();
        }
    }
};
