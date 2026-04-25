<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->foreignId('paid_to_user_id')
                ->nullable()
                ->after('paid_from_non_user')
                ->constrained('users')
                ->nullOnDelete();

            $table->string('paid_to_non_user')
                ->nullable()
                ->after('paid_to_user_id');

            $table->foreignId('expense_payment_head_id')
                ->nullable()
                ->after('income_receipt_head_id')
                ->constrained('expense_payment_heads')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('paid_to_user_id');
            $table->dropColumn('paid_to_non_user');
            $table->dropConstrainedForeignId('expense_payment_head_id');
        });
    }
};
