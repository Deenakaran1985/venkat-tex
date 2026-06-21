<?php
// database/migrations/2024_01_01_000015_create_weft_master_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weft_master', function (Blueprint $table) {
            $table->id();
            $table->string('weft_code')->unique();
            $table->string('weft_type');
            $table->string('quality');
            $table->decimal('count', 10, 2);
            $table->string('color')->nullable();
            $table->decimal('opening_balance', 10, 2)->default(0);
            $table->decimal('current_balance', 10, 2)->default(0);
            $table->string('unit')->default('kg');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            
            $table->index('weft_code');
            $table->index('weft_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weft_master');
    }
};