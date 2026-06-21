<?php
// database/migrations/2024_01_01_000012_add_warp_weight_to_warps_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warps', function (Blueprint $table) {
            if (!Schema::hasColumn('warps', 'warp_weight')) {
                $table->decimal('warp_weight', 10, 2)->default(0)->after('paper_weight');
            }
        });
    }

    public function down(): void
    {
        Schema::table('warps', function (Blueprint $table) {
            if (Schema::hasColumn('warps', 'warp_weight')) {
                $table->dropColumn('warp_weight');
            }
        });
    }
};