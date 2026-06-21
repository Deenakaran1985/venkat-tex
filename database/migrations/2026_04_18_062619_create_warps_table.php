<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warps', function (Blueprint $table) {
            $table->id();
            $table->string('warp_no')->unique();
            $table->foreignId('warp_man_id')->constrained('warp_men')->onDelete('cascade');
            $table->foreignId('design_id')->constrained('designs')->onDelete('cascade');
            $table->decimal('beam_paper_weight', 10, 2);
            $table->decimal('total_weight', 10, 2);
            $table->decimal('warp_weight', 10, 2);
            $table->decimal('total_meters', 10, 2);
            $table->date('date');
            $table->time('time');
            $table->enum('status', ['pending', 'with_loom', 'completed'])->default('pending');
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
            
            // Add indexes for better performance
            $table->index('warp_no');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warps');
    }
};