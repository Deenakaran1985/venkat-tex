<?php
// database/migrations/2024_01_01_000014_add_weft_tracking_to_warps_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warps', function (Blueprint $table) {
            if (!Schema::hasColumn('warps', 'assigned_loom_man_id')) {
                $table->foreignId('assigned_loom_man_id')->nullable()->constrained('loom_men')->onDelete('set null');
            }
            if (!Schema::hasColumn('warps', 'weft_balance')) {
                $table->decimal('weft_balance', 10, 2)->default(0)->after('assigned_loom_man_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('warps', function (Blueprint $table) {
            $table->dropForeign(['assigned_loom_man_id']);
            $table->dropColumn(['assigned_loom_man_id', 'weft_balance']);
        });
    }
};