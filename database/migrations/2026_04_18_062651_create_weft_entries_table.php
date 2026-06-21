<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weft_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('warp_id');
            $table->unsignedBigInteger('loom_man_id');
            $table->decimal('weft_kgs', 10, 2);
            $table->date('date');
            $table->time('time');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Add foreign keys with explicit column definitions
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
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weft_entries');
    }
};