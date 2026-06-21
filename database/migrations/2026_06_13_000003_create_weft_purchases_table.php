<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Link a default/primary supplier to each weft master item
        Schema::table('weft_master', function (Blueprint $table) {
            $table->unsignedBigInteger('supplier_id')->nullable()->after('weft_code');
            $table->foreign('supplier_id')->references('id')->on('suppliers')->nullOnDelete();
        });

        // Purchase receipts: each time stock arrives from a supplier
        Schema::create('weft_purchases', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no', 50)->nullable();
            $table->unsignedBigInteger('weft_master_id');
            $table->unsignedBigInteger('supplier_id');
            $table->decimal('quantity', 10, 3);           // kg received
            $table->decimal('price_per_kg', 10, 2)->nullable();
            $table->decimal('total_amount', 12, 2)->nullable();
            $table->date('purchase_date');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('weft_master_id')->references('id')->on('weft_master')->onDelete('cascade');
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('restrict');
            $table->index('purchase_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weft_purchases');
        Schema::table('weft_master', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
        });
    }
};
