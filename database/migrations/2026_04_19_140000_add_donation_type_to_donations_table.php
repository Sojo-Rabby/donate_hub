<?php

use App\Models\Donation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            if (! Schema::hasColumn('donations', 'donation_type')) {
                $table->string('donation_type')->default(Donation::TYPE_MONTHLY)->after('payment_method_id');
            }
        });

        DB::table('donations')
            ->where('advance_payment', '>', 0)
            ->update(['donation_type' => Donation::TYPE_ADVANCE]);

        DB::table('donations')
            ->whereNull('donation_type')
            ->orWhere('donation_type', '')
            ->update(['donation_type' => Donation::TYPE_MONTHLY]);
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            if (Schema::hasColumn('donations', 'donation_type')) {
                $table->dropColumn('donation_type');
            }
        });
    }
};
