<?php

namespace App\Http\Controllers;

use App\Models\Warp;
use App\Models\WarpMan;
use App\Models\Design;
use App\Models\LoomMan;
use App\Models\WeftEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class WarpController extends Controller
{
    public function index()
    {
        $warps   = Warp::with(['warpMan', 'design', 'assignedLoomMan', 'weftEntries', 'productions'])
                       ->latest()
                       ->paginate(10);
        $warpMen = WarpMan::where('status', 'active')->get();
        $loomMen = LoomMan::where('status', 'active')->get();
        $designs = Design::all();

        return view('warp-entry.index', compact('warps', 'warpMen', 'loomMen', 'designs'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'warp_no'      => 'required|string|unique:warps',
                'beam_no'      => 'required|string',
                'warp_man_id'  => 'required|exists:warp_men,id',
                'design_id'    => 'required|exists:designs,id',
                'beam_weight'  => 'required|numeric|min:0',
                'paper_weight' => 'required|numeric|min:0',
                'warp_weight'  => 'required|numeric|min:0',
                'total_meters' => 'required|numeric|min:0',
                'date'         => 'required|date',
                'time'         => 'required',
            ]);

            $totalWeight = $request->beam_weight + $request->paper_weight + $request->warp_weight;

            $warp = Warp::create([
                'warp_no'      => $request->warp_no,
                'beam_no'      => $request->beam_no,
                'warp_man_id'  => $request->warp_man_id,
                'design_id'    => $request->design_id,
                'beam_weight'  => $request->beam_weight,
                'paper_weight' => $request->paper_weight,
                'warp_weight'  => $request->warp_weight,
                'total_weight' => $totalWeight,
                'total_meters' => $request->total_meters,
                'date'         => $request->date,
                'time'         => $request->time,
                'status'       => 'pending',
                'is_completed' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Warp entry created successfully!',
                'warp'    => $warp,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $warp = Warp::with(['warpMan', 'design', 'assignedLoomMan', 'weftEntries.loomMan', 'productions.loomMan'])
                        ->findOrFail($id);
            return response()->json($warp);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Warp entry not found'], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $warp = Warp::findOrFail($id);

            if ($warp->status === 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot edit a completed warp entry.',
                ], 400);
            }

            $request->validate([
                'warp_no'      => 'required|string|unique:warps,warp_no,' . $id,
                'beam_no'      => 'required|string',
                'warp_man_id'  => 'required|exists:warp_men,id',
                'design_id'    => 'required|exists:designs,id',
                'beam_weight'  => 'required|numeric|min:0',
                'paper_weight' => 'required|numeric|min:0',
                'warp_weight'  => 'required|numeric|min:0',
                'total_meters' => 'required|numeric|min:0',
                'date'         => 'required|date',
                'time'         => 'required',
            ]);

            $totalWeight = $request->beam_weight + $request->paper_weight + $request->warp_weight;

            $warp->update([
                'warp_no'      => $request->warp_no,
                'beam_no'      => $request->beam_no,
                'warp_man_id'  => $request->warp_man_id,
                'design_id'    => $request->design_id,
                'beam_weight'  => $request->beam_weight,
                'paper_weight' => $request->paper_weight,
                'warp_weight'  => $request->warp_weight,
                'total_weight' => $totalWeight,
                'total_meters' => $request->total_meters,
                'date'         => $request->date,
                'time'         => $request->time,
            ]);

            return response()->json(['success' => true, 'message' => 'Warp entry updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $warp = Warp::findOrFail($id);

            if ($warp->weftEntries()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete! This warp has ' . $warp->weftEntries()->count() . ' weft entries.',
                ], 400);
            }

            if ($warp->productions()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete! This warp has ' . $warp->productions()->count() . ' production entries.',
                ], 400);
            }

            $warp->delete();

            return response()->json(['success' => true, 'message' => 'Warp entry deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Render the close-warp modal (shows production summary + optional weft closing balance).
     */
    public function closeModal($id)
    {
        try {
            $warp = Warp::with(['warpMan', 'assignedLoomMan', 'productions', 'weftEntries'])
                        ->findOrFail($id);

            $totalProduced  = $warp->productions->sum('quantity');
            $totalWeftGiven = $warp->weftEntries->sum('weft_kgs');

            return View::make('warp-entry.close-modal', compact(
                'warp', 'totalProduced', 'totalWeftGiven'
            ))->render();
        } catch (\Exception $e) {
            return '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    }

    /**
     * Mark warp as completed / closed.
     * Accepts optional weft_closing_balance.
     */
    public function markComplete(Request $request, $id)
    {
        try {
            $warp = Warp::findOrFail($id);

            if ($warp->status === 'completed') {
                return response()->json(['success' => false, 'message' => 'Warp is already completed.'], 400);
            }

            $request->validate([
                'weft_closing_balance' => 'nullable|numeric|min:0',
            ]);

            $warp->update([
                'is_completed'         => true,
                'status'               => 'completed',
                'completed_at'         => now(),
                'weft_closing_balance' => $request->weft_closing_balance,
            ]);

            return response()->json(['success' => true, 'message' => 'Warp marked as completed!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Render the assign-loom-man modal for a warp.
     */
    public function assignLoomModal($id)
    {
        try {
            $warp    = Warp::with(['warpMan', 'assignedLoomMan'])->findOrFail($id);
            $loomMen = LoomMan::where('status', 'active')->get();
            return View::make('warp-entry.assign-loom-modal', compact('warp', 'loomMen'))->render();
        } catch (\Exception $e) {
            return '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    }

    /**
     * Save the loom man assignment for a warp.
     */
    public function assignLoom(Request $request, $id)
    {
        try {
            $warp = Warp::findOrFail($id);

            if ($warp->status === 'completed') {
                return response()->json(['success' => false, 'message' => 'Cannot reassign a completed warp.'], 400);
            }

            $request->validate([
                'loom_man_id' => 'required|exists:loom_men,id',
                'assigned_loom_no' => 'required|string|max:50',
            ]);

            $warp->update([
                'assigned_loom_man_id' => $request->loom_man_id,
                'assigned_loom_no'     => strtoupper(trim($request->assigned_loom_no)),
                'status'               => $warp->status === 'pending' ? 'with_loom' : $warp->status,
            ]);

            $loomMan = LoomMan::find($request->loom_man_id);

            return response()->json([
                'success' => true,
                'message' => 'Warp assigned to ' . $loomMan->name . ' successfully!',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function editData($id)
    {
        try {
            $warp    = Warp::with(['warpMan', 'design', 'assignedLoomMan'])->findOrFail($id);
            $warpMen = WarpMan::where('status', 'active')->get();
            $designs = Design::all();

            return response()->json([
                'warp'    => $warp,
                'warpMen' => $warpMen,
                'designs' => $designs,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Warp entry not found'], 404);
        }
    }

    public function viewModal($id)
    {
        try {
            $warp = Warp::with(['warpMan', 'design', 'assignedLoomMan', 'weftEntries.loomMan', 'productions.loomMan'])
                        ->findOrFail($id);

            $totalWeftGiven        = $warp->weftEntries->sum('weft_kgs');
            $totalProduction       = $warp->productions->sum('quantity');
            $totalProductionWeight = $warp->productions->sum('weight');
            $remainingMeters       = $warp->total_meters - $totalProduction;
            $completionPercentage  = $warp->total_meters > 0
                ? ($totalProduction / $warp->total_meters) * 100
                : 0;

            return View::make('warp-entry.view-modal', compact(
                'warp',
                'totalWeftGiven',
                'totalProduction',
                'totalProductionWeight',
                'remainingMeters',
                'completionPercentage'
            ))->render();
        } catch (\Exception $e) {
            return '<div class="alert alert-danger">Error loading details: ' . $e->getMessage() . '</div>';
        }
    }

    public function weftCreate($id)
    {
        try {
            $warp    = Warp::findOrFail($id);
            $loomMen = LoomMan::where('status', 'active')->get();
            return View::make('warp-entry.weft-modal', compact('warp', 'loomMen'))->render();
        } catch (\Exception $e) {
            return '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    }

    public function weftStore(Request $request, $id)
    {
        try {
            $warp = Warp::findOrFail($id);

            $validated = $request->validate([
                'loom_man_id' => 'required|exists:loom_men,id',
                'weft_kgs'    => 'required|numeric|min:0.01',
                'color'       => 'nullable|string|max:100',
                'date'        => 'required|date',
                'time'        => 'required',
                'notes'       => 'nullable|string',
            ]);

            $validated['warp_id'] = $warp->id;
            $validated['type']    = 'received';

            WeftEntry::create($validated);

            $warp->increment('weft_balance', $request->weft_kgs);

            if ($warp->status === 'pending') {
                $warp->update(['status' => 'with_loom']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Weft entry added! Current balance: ' . number_format($warp->fresh()->weft_balance, 2) . ' kg',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
