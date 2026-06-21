<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('productions', function (Blueprint $table) {
            // pieces = the entered count; quantity stores derived meters; weight stores derived kg
            $table->unsignedInteger('pieces')->default(0)->after('loom_number');
        });
    }

    public function down(): void
    {
        Schema::table('productions', function (Blueprint $table) {
            $table->dropColumn('pieces');
        });
    }
};
