<?php

use App\Models\Menu;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->foreignId('special_transaction_head_id')
                ->nullable()
                ->after('advance_payment')
                ->constrained('special_transaction_heads')
                ->nullOnDelete();
        });

        Menu::query()->updateOrCreate(
            ['key' => 'special_transactions'],
            [
                'name' => 'Special Transaction',
                'route_name' => 'special-transactions.*',
                'section' => 'main',
                'sort_order' => 4,
                'is_active' => true,
            ]
        );

        $menu = Menu::query()->where('key', 'special_transactions')->first();
        if (! $menu) {
            return;
        }

        $roles = Role::query()->whereIn('slug', ['admin', 'sub-admin', 'donor'])->get();
        foreach ($roles as $role) {
            DB::table('menu_role')->updateOrInsert(
                ['menu_id' => $menu->id, 'role_id' => $role->id],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('donations', 'special_transaction_head_id')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->dropConstrainedForeignId('special_transaction_head_id');
            });
        }

        $menu = Menu::query()->where('key', 'special_transactions')->first();
        if ($menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->delete();
        }
    }
};
