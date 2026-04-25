<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zakat_heads', function (Blueprint $table) {
            $table->id();
            $table->string('head_name');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('status');
        });

        DB::table('zakat_heads')->insert([
            ['head_name' => 'Poor Fund', 'description' => 'Zakat support for poor and needy people.', 'status' => 'active', 'created_by' => null, 'created_at' => now(), 'updated_at' => now()],
            ['head_name' => 'Medical Aid', 'description' => 'Zakat support for medical assistance.', 'status' => 'active', 'created_by' => null, 'created_at' => now(), 'updated_at' => now()],
            ['head_name' => 'Orphan Support', 'description' => 'Zakat support for orphan care.', 'status' => 'active', 'created_by' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('zakat_heads');
    }
};
