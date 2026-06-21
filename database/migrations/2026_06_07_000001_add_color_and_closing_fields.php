<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add color to weft_entries
        Schema::table('weft_entries', function (Blueprint $table) {
            if (!Schema::hasColumn('weft_entries', 'color')) {
                $table->string('color')->nullable()->after('weft_kgs');
            }
        });

        // Add weft_closing_balance to warps
        Schema::table('warps', function (Blueprint $table) {
            if (!Schema::hasColumn('warps', 'weft_closing_balance')) {
                $table->decimal('weft_closing_balance', 10, 2)->nullable()->after('weft_balance');
            }
        });
    }

    public function down(): void
    {
        Schema::table('weft_entries', function (Blueprint $table) {
            $table->dropColumn('color');
        });

        Schema::table('warps', function (Blueprint $table) {
            $table->dropColumn('weft_closing_balance');
        });
    }
};
