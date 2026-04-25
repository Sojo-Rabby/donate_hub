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
            ['key' => 'expense_payment'],
            [
                'name' => 'Expense / Payment',
                'route_name' => 'expense-payment.*',
                'section' => 'administration',
                'sort_order' => 24,
                'is_active' => true,
            ]
        );
    }

    public function down(): void
    {
        if (! Schema::hasTable('menus')) {
            return;
        }

        Menu::query()->where('key', 'expense_payment')->delete();
    }
};
