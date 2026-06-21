<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('warps', function (Blueprint $table) {
            $table->string('assigned_loom_no', 50)->nullable()->after('assigned_loom_man_id');
        });
    }

    public function down(): void
    {
        Schema::table('warps', function (Blueprint $table) {
            $table->dropColumn('assigned_loom_no');
        });
    }
};
