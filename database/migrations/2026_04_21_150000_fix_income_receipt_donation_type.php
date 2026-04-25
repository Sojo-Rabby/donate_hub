<?php

use App\Models\Donation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('donations')
            ->where('donation_type', Donation::TYPE_SPECIAL)
            ->whereNotNull('income_receipt_head_id')
            ->update([
                'donation_type' => Donation::TYPE_INCOME,
            ]);
    }

    public function down(): void
    {
        DB::table('donations')
            ->where('donation_type', Donation::TYPE_INCOME)
            ->whereNotNull('income_receipt_head_id')
            ->update([
                'donation_type' => Donation::TYPE_SPECIAL,
            ]);
    }
};
