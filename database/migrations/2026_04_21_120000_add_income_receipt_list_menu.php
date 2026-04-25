<?php

use App\Models\Menu;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menus')) {
            return;
        }

        Menu::query()->updateOrCreate(
            ['key' => 'income_receipt_list'],
            [
                'name' => 'Income / Receipt List',
                'route_name' => 'income-receipt-list.*',
                'section' => 'administration',
                'sort_order' => 23,
                'is_active' => true,
            ]
        );
    }

    public function down(): void
    {
        if (! Schema::hasTable('menus')) {
            return;
        }

        Menu::query()->where('key', 'income_receipt_list')->delete();
    }
};
