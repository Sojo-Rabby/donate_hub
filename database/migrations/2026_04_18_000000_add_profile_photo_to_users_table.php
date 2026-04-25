<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'profile_photo_path')) {
                $table->string('profile_photo_path', 2048)->nullable()->after('password');
            }

            if (! Schema::hasColumn('users', 'use_gravatar')) {
                $table->boolean('use_gravatar')->default(false)->after('profile_photo_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('users', 'profile_photo_path')) {
                $columns[] = 'profile_photo_path';
            }

            if (Schema::hasColumn('users', 'use_gravatar')) {
                $columns[] = 'use_gravatar';
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
