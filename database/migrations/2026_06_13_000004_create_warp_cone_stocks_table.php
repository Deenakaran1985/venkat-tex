<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('warp_cone_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('lot_no', 30)->nullable();
            $table->string('cone_type');                       // e.g. Cotton, Polyester, Blended
            $table->string('count', 20)->nullable();           // e.g. 2/40s
            $table->string('color', 50)->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->enum('transaction_type', ['stock_in', 'issued', 'returned', 'adjusted']);
            $table->unsignedBigInteger('warp_man_id')->nullable(); // who received the cones
            $table->decimal('cones', 10, 2);                   // number of cones
            $table->decimal('weight_kg', 10, 3);               // total weight
            $table->decimal('balance_cones', 10, 2)->default(0);
            $table->decimal('balance_weight_kg', 10, 3)->default(0);
            $table->date('transaction_date');
            $table->string('reference_no', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('supplier_id')->references('id')->on('suppliers')->nullOnDelete();
            $table->foreign('warp_man_id')->references('id')->on('warp_men')->nullOnDelete();
            $table->index('transaction_date');
            $table->index('transaction_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warp_cone_stocks');
    }
};
