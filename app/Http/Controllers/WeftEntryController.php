<?php
// app/Http/Controllers/WeftEntryController.php

namespace App\Http\Controllers;

use App\Models\WeftEntry;
use App\Models\Warp;
use App\Models\LoomMan;
use Illuminate\Http\Request;

class WeftEntryController extends Controller
{
    /**
     * Show form for creating weft entry.
     */
    public function create($warpId)
    {
        $warp = Warp::findOrFail($warpId);
        $loomMen = LoomMan::where('status', 'active')->get();
        return view('weft-entries.create', compact('warp', 'loomMen'));
    }

    /**
     * Store a newly created weft entry.
     */
    public function store(Request $request, $warpId)
    {
        try {
            $warp = Warp::findOrFail($warpId);
            
            $validated = $request->validate([
                'loom_man_id' => 'required|exists:loom_men,id',
                'weft_kgs' => 'required|numeric|min:0.01',
                'date' => 'required|date',
                'time' => 'required',
                'notes' => 'nullable|string'
            ]);
            
            $validated['warp_id'] = $warp->id;
            
            WeftEntry::create($validated);
            
            // Update warp status
            if ($warp->status == 'pending') {
                $warp->update(['status' => 'with_loom']);
            }
            
            return redirect()
                ->route('warps.show', $warp)
                ->with('success', 'Weft entry added successfully!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove weft entry.
     */
    public function destroy($id)
    {
        try {
            $weftEntry = WeftEntry::findOrFail($id);
            $weftEntry->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Weft entry deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}