<?php
// database/migrations/2024_01_01_000016_create_weft_transactions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weft_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_no')->unique();
            $table->foreignId('weft_master_id')->constrained('weft_master')->onDelete('cascade');
            $table->foreignId('warp_id')->nullable()->constrained('warps')->onDelete('set null');
            $table->foreignId('loom_man_id')->nullable()->constrained('loom_men')->onDelete('set null');
            $table->enum('transaction_type', ['purchase', 'received', 'issued', 'adjusted_in', 'adjusted_out', 'waste', 'return']);
            $table->decimal('quantity', 10, 2);
            $table->decimal('balance_before', 10, 2);
            $table->decimal('balance_after', 10, 2);
            $table->date('transaction_date');
            $table->time('transaction_time');
            $table->string('reference_no')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->index('transaction_no');
            $table->index('transaction_type');
            $table->index('transaction_date');
            $table->index('weft_master_id');
            $table->index('warp_id');
            $table->index('loom_man_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weft_transactions');
    }
};