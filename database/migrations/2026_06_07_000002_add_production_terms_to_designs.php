<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('designs', function (Blueprint $table) {
            $table->decimal('meter_per_qty', 10, 4)->default(0)->after('weight_per_meter')
                ->comment('Meters per piece (for production calculation)');
            $table->decimal('weight_per_qty', 10, 4)->default(0)->after('meter_per_qty')
                ->comment('Weight (kg) per piece (for production calculation)');
        });
    }

    public function down(): void
    {
        Schema::table('designs', function (Blueprint $table) {
            $table->dropColumn(['meter_per_qty', 'weight_per_qty']);
        });
    }
};
