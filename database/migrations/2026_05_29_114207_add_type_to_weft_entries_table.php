<?php
// database/migrations/2024_01_01_000015_add_type_to_weft_entries_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('weft_entries', function (Blueprint $table) {
            if (!Schema::hasColumn('weft_entries', 'type')) {
                $table->string('type')->default('received')->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('weft_entries', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};