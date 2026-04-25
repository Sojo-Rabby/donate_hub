<?php

use App\Models\AppSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('app_settings')) {
            return;
        }

        AppSetting::setValue('auto_txn_mode', AppSetting::getValue('auto_txn_mode', 'monthly'));
        AppSetting::setValue('auto_txn_day', AppSetting::getValue('auto_txn_day', '1'));
        AppSetting::setValue('auto_txn_time', AppSetting::getValue('auto_txn_time', '00:05'));
    }

    public function down(): void
    {
        if (! Schema::hasTable('app_settings')) {
            return;
        }

        AppSetting::query()
            ->whereIn('key', ['auto_txn_mode', 'auto_txn_day', 'auto_txn_time', 'auto_txn_last_run_at'])
            ->delete();
    }
};
