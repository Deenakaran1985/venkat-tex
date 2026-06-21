<?php
// database/migrations/2024_01_01_000017_create_loom_weft_assignments_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loom_weft_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loom_man_id')->constrained('loom_men')->onDelete('cascade');
            $table->foreignId('warp_id')->constrained('warps')->onDelete('cascade');
            $table->foreignId('weft_master_id')->constrained('weft_master')->onDelete('cascade');
            $table->decimal('assigned_quantity', 10, 2);
            $table->decimal('used_quantity', 10, 2)->default(0);
            $table->decimal('balance_quantity', 10, 2);
            $table->date('assignment_date');
            $table->time('assignment_time');
            $table->date('completion_date')->nullable();
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('loom_man_id');
            $table->index('warp_id');
            $table->index('weft_master_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loom_weft_assignments');
    }
};