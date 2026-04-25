<?php

use App\Models\Menu;
use App\Services\MenuPermissionService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Menu::query()
            ->where('key', 'donations')
            ->update([
                'name' => 'Transaction',
                'updated_at' => now(),
            ]);

        app(MenuPermissionService::class)->clearCache();
    }

    public function down(): void
    {
        Menu::query()
            ->where('key', 'donations')
            ->update([
                'name' => 'Donations',
                'updated_at' => now(),
            ]);

        app(MenuPermissionService::class)->clearCache();
    }
};
