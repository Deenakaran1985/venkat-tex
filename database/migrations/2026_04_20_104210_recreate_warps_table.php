<?php
// database/migrations/2024_01_01_000012_recreate_warps_table.php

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
        // Drop existing foreign keys first
        Schema::table('weft_entries', function (Blueprint $table) {
            $table->dropForeign(['warp_id']);
        });
        
        Schema::table('productions', function (Blueprint $table) {
            $table->dropForeign(['warp_id']);
        });
        
        // Drop the existing table
        Schema::dropIfExists('warps');
        
        // Create new table with updated structure
        Schema::create('warps', function (Blueprint $table) {
            $table->id();
            $table->string('warp_no')->unique();
            $table->string('beam_no')->nullable();
            $table->foreignId('warp_man_id')->constrained('warp_men')->onDelete('cascade');
            $table->foreignId('design_id')->constrained('designs')->onDelete('cascade');
            $table->decimal('beam_weight', 10, 2)->default(0);
            $table->decimal('paper_weight', 10, 2)->default(0);
            $table->decimal('total_weight', 10, 2)->default(0);
            $table->decimal('total_meters', 10, 2)->default(0);
            $table->date('date');
            $table->time('time');
            $table->enum('status', ['pending', 'with_loom', 'completed'])->default('pending');
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            // Add indexes for better performance
            $table->index('warp_no');
            $table->index('beam_no');
            $table->index('status');
            $table->index('date');
        });
        
        // Re-add foreign keys to child tables
        Schema::table('weft_entries', function (Blueprint $table) {
            $table->foreign('warp_id')->references('id')->on('warps')->onDelete('cascade');
        });
        
        Schema::table('productions', function (Blueprint $table) {
            $table->foreign('warp_id')->references('id')->on('warps')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign keys
        Schema::table('weft_entries', function (Blueprint $table) {
            $table->dropForeign(['warp_id']);
        });
        
        Schema::table('productions', function (Blueprint $table) {
            $table->dropForeign(['warp_id']);
        });
        
        // Drop the table
        Schema::dropIfExists('warps');
        
        // Recreate old structure if needed (you can define your old schema here)
        // This is optional - you might want to restore from backup instead
    }
};