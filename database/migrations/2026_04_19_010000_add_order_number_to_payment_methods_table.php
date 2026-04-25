<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->unsignedInteger('order_number')->default(1)->after('id');
        });

        $paymentMethods = DB::table('payment_methods')->orderBy('id')->get(['id']);

        foreach ($paymentMethods as $index => $paymentMethod) {
            DB::table('payment_methods')
                ->where('id', $paymentMethod->id)
                ->update(['order_number' => $index + 1]);
        }
    }

    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->dropColumn('order_number');
        });
    }
};
