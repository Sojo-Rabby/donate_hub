<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('necessary_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('order_number')->default(1);
            $table->string('title');
            $table->string('file_path');
            $table->string('file_type', 20);
            $table->string('original_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('necessary_files');
    }
};
