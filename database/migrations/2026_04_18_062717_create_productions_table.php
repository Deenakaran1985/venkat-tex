<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('warp_id');
            $table->unsignedBigInteger('loom_man_id');
            $table->string('loom_number');
            $table->decimal('quantity', 10, 2);
            $table->decimal('weight', 10, 2);
            $table->date('date');
            $table->time('time');
            $table->timestamps();
            
            // Add foreign keys
            $table->foreign('warp_id')
                  ->references('id')
                  ->on('warps')
                  ->onDelete('cascade');
                  
            $table->foreign('loom_man_id')
                  ->references('id')
                  ->on('loom_men')
                  ->onDelete('cascade');
            
            // Add indexes
            $table->index('warp_id');
            $table->index('loom_man_id');
            $table->index('loom_number');
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productions');
    }
};