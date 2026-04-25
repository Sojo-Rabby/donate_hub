<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('necessary_files', function (Blueprint $table) {
            $table->string('external_link')->nullable()->after('title');
        });
    }

    public function down(): void
    {
        Schema::table('necessary_files', function (Blueprint $table) {
            $table->dropColumn('external_link');
        });
    }
};
