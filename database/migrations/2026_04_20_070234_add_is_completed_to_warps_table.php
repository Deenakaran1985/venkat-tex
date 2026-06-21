<?php
// database/migrations/2024_01_01_000009_add_is_completed_to_warps_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warps', function (Blueprint $table) {
            if (!Schema::hasColumn('warps', 'is_completed')) {
                $table->boolean('is_completed')->default(false)->after('status');
            }
            if (!Schema::hasColumn('warps', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('is_completed');
            }
        });
    }

    public function down(): void
    {
        Schema::table('warps', function (Blueprint $table) {
            $table->dropColumn(['is_completed', 'completed_at']);
        });
    }
};