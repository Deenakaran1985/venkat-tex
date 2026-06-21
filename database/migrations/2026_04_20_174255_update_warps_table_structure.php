<?php
// database/migrations/2024_01_01_000011_update_warps_table_structure.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('warps', function (Blueprint $table) {
            // Check if columns exist and rename them
            if (Schema::hasColumn('warps', 'beam_paper_weight') && !Schema::hasColumn('warps', 'paper_weight')) {
                $table->renameColumn('beam_paper_weight', 'paper_weight');
            }
            
            if (Schema::hasColumn('warps', 'warp_weight') && !Schema::hasColumn('warps', 'beam_weight')) {
                $table->renameColumn('warp_weight', 'beam_weight');
            }
            
            // Add new columns if they don't exist
            if (!Schema::hasColumn('warps', 'beam_no')) {
                $table->string('beam_no')->nullable()->after('warp_no');
            }
            
            // Modify column types for precision
            if (Schema::hasColumn('warps', 'paper_weight')) {
                $table->decimal('paper_weight', 10, 2)->default(0)->change();
            }
            
            if (Schema::hasColumn('warps', 'beam_weight')) {
                $table->decimal('beam_weight', 10, 2)->default(0)->change();
            }
            
            if (Schema::hasColumn('warps', 'total_weight')) {
                $table->decimal('total_weight', 10, 2)->default(0)->change();
            }
            
            if (Schema::hasColumn('warps', 'total_meters')) {
                $table->decimal('total_meters', 10, 2)->default(0)->change();
            }
        });
        
        // Update existing records: Set beam_weight from warp_weight if needed
        if (Schema::hasColumn('warps', 'beam_weight') && Schema::hasColumn('warps', 'paper_weight')) {
            DB::table('warps')->whereNull('beam_weight')->orWhere('beam_weight', 0)->update([
                'beam_weight' => DB::raw('paper_weight')
            ]);
        }
        
        // Generate beam numbers for existing records if needed
        DB::table('warps')->whereNull('beam_no')->update([
            'beam_no' => DB::raw("CONCAT('BEAM-', LPAD(id, 6, '0'))")
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warps', function (Blueprint $table) {
            // Rename columns back
            if (Schema::hasColumn('warps', 'paper_weight') && !Schema::hasColumn('warps', 'beam_paper_weight')) {
                $table->renameColumn('paper_weight', 'beam_paper_weight');
            }
            
            if (Schema::hasColumn('warps', 'beam_weight') && !Schema::hasColumn('warps', 'warp_weight')) {
                $table->renameColumn('beam_weight', 'warp_weight');
            }
            
            // Drop new columns
            if (Schema::hasColumn('warps', 'beam_no')) {
                $table->dropColumn('beam_no');
            }
        });
    }
};