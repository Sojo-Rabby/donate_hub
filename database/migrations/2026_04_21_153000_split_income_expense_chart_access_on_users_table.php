<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('can_view_income_chart')
                ->default(false)
                ->after('monthly_subscription_amount');

            $table->boolean('can_view_expense_chart')
                ->default(false)
                ->after('can_view_income_chart');
        });

        if (Schema::hasColumn('users', 'can_view_income_expense_chart')) {
            DB::table('users')
                ->where('can_view_income_expense_chart', true)
                ->update([
                    'can_view_income_chart' => true,
                    'can_view_expense_chart' => true,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['can_view_income_chart', 'can_view_expense_chart']);
        });
    }
};
