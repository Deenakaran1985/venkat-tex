<?php
// app/Http/Controllers/WeftAdjustmentController.php

namespace App\Http\Controllers;

use App\Models\Warp;
use App\Models\WeftEntry;
use App\Models\LoomMan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class WeftAdjustmentController extends Controller
{
    /**
     * Show weft adjustment form
     */
    public function create($warpId)
    {
        $sourceWarp = Warp::findOrFail($warpId);
        $targetWarps = Warp::where('id', '!=', $warpId)
                           ->where('status', '!=', 'completed')
                           ->where('is_completed', false)
                           ->get();
        $loomMen = LoomMan::where('status', 'active')->get();
        
        return View::make('weft.adjustment-modal', compact('sourceWarp', 'targetWarps', 'loomMen'))->render();
    }
    
    /**
     * Process weft adjustment from one warp to another
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'source_warp_id' => 'required|exists:warps,id',
                'target_warp_id' => 'required|exists:warps,id|different:source_warp_id',
                'adjustment_kgs' => 'required|numeric|min:0.01',
                'loom_man_id' => 'required|exists:loom_men,id',
                'date' => 'required|date',
                'time' => 'required',
                'notes' => 'nullable|string'
            ]);
            
            DB::beginTransaction();
            
            $sourceWarp = Warp::findOrFail($request->source_warp_id);
            $targetWarp = Warp::findOrFail($request->target_warp_id);
            $adjustmentKgs = $request->adjustment_kgs;
            
            // Check if source warp has enough weft balance
            if (($sourceWarp->weft_balance ?? 0) < $adjustmentKgs) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient weft balance in source warp. Available: ' . ($sourceWarp->weft_balance ?? 0) . ' kg'
                ], 422);
            }
            
            // Create weft entry for source warp (negative adjustment)
            WeftEntry::create([
                'warp_id' => $sourceWarp->id,
                'loom_man_id' => $request->loom_man_id,
                'weft_kgs' => -$adjustmentKgs,
                'date' => $request->date,
                'time' => $request->time,
                'notes' => "Weft adjusted to warp: {$targetWarp->warp_no}. " . ($request->notes ?? ''),
                'type' => 'adjusted_out'
            ]);
            
            // Create weft entry for target warp (positive adjustment)
            WeftEntry::create([
                'warp_id' => $targetWarp->id,
                'loom_man_id' => $request->loom_man_id,
                'weft_kgs' => $adjustmentKgs,
                'date' => $request->date,
                'time' => $request->time,
                'notes' => "Weft adjusted from warp: {$sourceWarp->warp_no}. " . ($request->notes ?? ''),
                'type' => 'adjusted_in'
            ]);
            
            // Update weft balances
            $sourceWarp->decrement('weft_balance', $adjustmentKgs);
            $targetWarp->increment('weft_balance', $adjustmentKgs);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => "{$adjustmentKgs} kg weft adjusted from {$sourceWarp->warp_no} to {$targetWarp->warp_no} successfully!"
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}