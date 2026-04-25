<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->foreignId('payment_method_id')->nullable()->after('user_id')->constrained('payment_methods')->nullOnDelete();
            $table->date('payment_month')->nullable()->after('donation_date');
            $table->string('recipient_account_no')->nullable()->after('payment_month');
            $table->string('transaction_id')->nullable()->after('recipient_account_no');
            $table->decimal('advance_payment', 12, 2)->default(0)->after('amount');
            $table->string('status')->default('pending')->after('note');
            $table->foreignId('approved_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('approved_by');
        });

        DB::table('donations')->update([
            'payment_month' => DB::raw('donation_date'),
            'status' => 'approved',
        ]);
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_method_id');
            $table->dropConstrainedForeignId('approved_by');
            $table->dropColumn([
                'payment_month',
                'recipient_account_no',
                'transaction_id',
                'advance_payment',
                'status',
                'approved_at',
            ]);
        });
    }
};
