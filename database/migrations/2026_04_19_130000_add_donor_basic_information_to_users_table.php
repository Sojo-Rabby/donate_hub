<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'father_name')) {
                $table->string('father_name')->nullable()->after('email');
            }
            if (! Schema::hasColumn('users', 'ssc_batch_year')) {
                $table->unsignedSmallInteger('ssc_batch_year')->nullable()->after('father_name');
            }
            if (! Schema::hasColumn('users', 'occupation')) {
                $table->string('occupation')->nullable()->after('ssc_batch_year');
            }
            if (! Schema::hasColumn('users', 'ssc_school_name')) {
                $table->string('ssc_school_name')->nullable()->after('occupation');
            }
            if (! Schema::hasColumn('users', 'hsc_college_name')) {
                $table->string('hsc_college_name')->nullable()->after('ssc_school_name');
            }
            if (! Schema::hasColumn('users', 'present_address')) {
                $table->text('present_address')->nullable()->after('hsc_college_name');
            }
            if (! Schema::hasColumn('users', 'permanent_address')) {
                $table->text('permanent_address')->nullable()->after('present_address');
            }
            if (! Schema::hasColumn('users', 'phone_number')) {
                $table->string('phone_number', 30)->nullable()->after('permanent_address');
            }
            if (! Schema::hasColumn('users', 'monthly_subscription_amount')) {
                $table->decimal('monthly_subscription_amount', 10, 2)->nullable()->after('phone_number');
            }
            if (! Schema::hasColumn('users', 'basic_information_completed_at')) {
                $table->timestamp('basic_information_completed_at')->nullable()->after('monthly_subscription_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'father_name',
                'ssc_batch_year',
                'occupation',
                'ssc_school_name',
                'hsc_college_name',
                'present_address',
                'permanent_address',
                'phone_number',
                'monthly_subscription_amount',
                'basic_information_completed_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
