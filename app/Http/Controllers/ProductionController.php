<?php
// app/Http/Controllers/ProductionController.php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\Warp;
use App\Models\LoomMan;
use App\Models\WeftEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ProductionController extends Controller
{
    /**
     * Display a listing of productions.
     */
    public function index()
    {
        $productions = Production::with(['warp', 'loomMan', 'warp.design'])
                                 ->latest()
                                 ->paginate(15);
        
        $warps   = Warp::where('status', '!=', 'completed')
                       ->with(['design', 'assignedLoomMan'])
                       ->get();
        $loomMen = LoomMan::where('status', 'active')->get();

        return view('productions.index', compact('productions', 'warps', 'loomMen'));
    }

    /**
     * Show form for single production entry.
     */
    public function create()
    {
        $warps = Warp::where('status', '!=', 'completed')->get();
        $loomMen = LoomMan::where('status', 'active')->get();
        return view('productions.create', compact('warps', 'loomMen'));
    }

    /**
     * Store a single production entry.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'warp_id' => 'required|exists:warps,id',
                'loom_man_id' => 'required|exists:loom_men,id',
                'loom_number' => 'required|string',
                'quantity' => 'required|numeric|min:0.01',
                'weight' => 'required|numeric|min:0.01',
                'date' => 'required|date',
                'time' => 'required',
            ]);

            Production::create($validated);

            return redirect()->route('productions.index')
                ->with('success', 'Production entry added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display a single production entry.
     */
    public function show($id)
    {
        $production = Production::with(['warp', 'loomMan', 'warp.design'])->findOrFail($id);
        return view('productions.show', compact('production'));
    }

    /**
     * Show form for editing production entry.
     */
    public function edit($id)
    {
        $production = Production::findOrFail($id);
        $warps = Warp::where('status', '!=', 'completed')->get();
        $loomMen = LoomMan::where('status', 'active')->get();
        return view('productions.edit', compact('production', 'warps', 'loomMen'));
    }

    /**
     * Update a production entry (AJAX — does not change warp or loom person).
     */
    public function update(Request $request, $id)
    {
        try {
            $production = Production::findOrFail($id);

            $validated = $request->validate([
                'pieces'      => 'required|integer|min:0',
                'quantity'    => 'required|numeric|min:0.01',
                'weight'      => 'required|numeric|min:0.01',
                'loom_number' => 'required|string|max:50',
                'date'        => 'required|date',
                'time'        => 'required|string',
            ]);

            $production->update($validated);

            return response()->json(['success' => true, 'message' => 'Production entry updated successfully!']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $msg = implode(' ', array_merge(...array_values($e->errors())));
            return response()->json(['success' => false, 'message' => $msg], 422);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show bulk production entry form (loom-person-first flow).
     */
    public function bulkCreate()
    {
        $loomMen = LoomMan::where('status', 'active')->get();

        // All active warps for the "add extra row" select
        $allWarps = Warp::where('status', '!=', 'completed')
                        ->with('design')
                        ->get()
                        ->map(fn($w) => [
                            'id'                   => $w->id,
                            'warp_no'              => $w->warp_no,
                            'design_name'          => $w->design->name ?? 'N/A',
                            'design_code'          => $w->design->code ?? 'N/A',
                            'assigned_loom_man_id' => $w->assigned_loom_man_id,
                            'assigned_loom_no'     => $w->assigned_loom_no,
                            'meter_per_qty'        => $w->design->meter_per_qty ?? 0,
                            'weight_per_qty'       => $w->design->weight_per_qty ?? 0,
                        ]);

        return view('productions.bulk-create', compact('loomMen', 'allWarps'));
    }

    /**
     * Return warps assigned to a loom person (for AJAX).
     */
    public function warpsForLoom($loomManId)
    {
        $warps = Warp::where('assigned_loom_man_id', $loomManId)
                     ->where('status', '!=', 'completed')
                     ->with('design')
                     ->get()
                     ->map(fn($w) => [
                         'id'              => $w->id,
                         'warp_no'         => $w->warp_no,
                         'beam_no'         => $w->beam_no,
                         'assigned_loom_no'=> $w->assigned_loom_no,
                         'total_meters'    => $w->total_meters,
                         'design_name'     => $w->design->name ?? 'N/A',
                         'design_code'     => $w->design->code ?? 'N/A',
                         'meter_per_qty'   => $w->design->meter_per_qty ?? 0,
                         'weight_per_qty'  => $w->design->weight_per_qty ?? 0,
                     ]);
        return response()->json($warps);
    }

    /**
     * Return a single production record as JSON for the edit modal.
     */
    public function editData($id)
    {
        try {
            $p = Production::with(['warp.design', 'loomMan'])->findOrFail($id);
            return response()->json([
                'id'          => $p->id,
                'loom_number' => $p->loom_number,
                'pieces'      => $p->pieces,
                'quantity'    => $p->quantity,
                'weight'      => $p->weight,
                'date'        => $p->date,
                'time'        => $p->time,
                'warp'        => [
                    'warp_no' => $p->warp->warp_no ?? 'N/A',
                    'beam_no' => $p->warp->beam_no ?? '—',
                    'design'  => [
                        'name'           => $p->warp->design->name ?? 'N/A',
                        'code'           => $p->warp->design->code ?? 'N/A',
                        'meter_per_qty'  => $p->warp->design->meter_per_qty ?? 0,
                        'weight_per_qty' => $p->warp->design->weight_per_qty ?? 0,
                    ],
                ],
                'loom_man' => ['name' => $p->loomMan->name ?? 'N/A'],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Not found'], 404);
        }
    }

    /**
     * Store multiple production entries (form submit).
     * Pieces are entered; meters (quantity) and weight are derived or overridden.
     */
    public function bulkStore(Request $request)
    {
        try {
            $request->validate([
                'entries'                => 'required|array|min:1',
                'entries.*.warp_id'      => 'required|exists:warps,id',
                'entries.*.loom_man_id'  => 'required|exists:loom_men,id',
                'entries.*.loom_number'  => 'required|string',
                'entries.*.pieces'       => 'required|integer|min:1',
                'entries.*.quantity'     => 'required|numeric|min:0.01',
                'entries.*.weight'       => 'required|numeric|min:0.01',
                'entries.*.date'         => 'nullable|date',
                'entries.*.time'         => 'nullable|string',
            ]);

            $firstEntry = $request->entries[0];
            $slipNumber = $this->generateSlipNumber(
                (int) $firstEntry['loom_man_id'],
                $firstEntry['date'] ?? now()->toDateString()
            );

            $count = 0;
            foreach ($request->entries as $entry) {
                Production::create([
                    'warp_id'     => $entry['warp_id'],
                    'loom_man_id' => $entry['loom_man_id'],
                    'loom_number' => $entry['loom_number'],
                    'slip_number' => $slipNumber,
                    'pieces'      => $entry['pieces'],
                    'quantity'    => $entry['quantity'],
                    'weight'      => $entry['weight'],
                    'date'        => $entry['date'] ?? now()->toDateString(),
                    'time'        => $entry['time'] ?? now()->format('H:i'),
                ]);
                $count++;
            }

            return redirect()->route('productions.index')
                ->with('success', "$count production entries added — Slip: $slipNumber");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Store multiple productions via AJAX (modal).
     */
    public function bulkStoreAjax(Request $request)
    {
        try {
            $request->validate([
                'entries'                => 'required|array|min:1',
                'entries.*.warp_id'      => 'required|exists:warps,id',
                'entries.*.loom_man_id'  => 'required|exists:loom_men,id',
                'entries.*.loom_number'  => 'required|string',
                'entries.*.pieces'       => 'required|integer|min:1',
                'entries.*.quantity'     => 'required|numeric|min:0.01',
                'entries.*.weight'       => 'required|numeric|min:0.01',
                'entries.*.date'         => 'required|date',
                'entries.*.time'         => 'required',
            ]);

            // All entries share one loom man and date — generate one slip for the batch.
            $firstEntry = $request->entries[0];
            $slipNumber = $this->generateSlipNumber(
                (int) $firstEntry['loom_man_id'],
                $firstEntry['date']
            );

            $count = 0;
            foreach ($request->entries as $entry) {
                Production::create([
                    'warp_id'     => $entry['warp_id'],
                    'loom_man_id' => $entry['loom_man_id'],
                    'loom_number' => $entry['loom_number'],
                    'slip_number' => $slipNumber,
                    'pieces'      => $entry['pieces'],
                    'quantity'    => $entry['quantity'],
                    'weight'      => $entry['weight'],
                    'date'        => $entry['date'] ?? now()->toDateString(),
                    'time'        => $entry['time'] ?? now()->format('H:i'),
                ]);
                $count++;
            }

            return response()->json([
                'success'     => true,
                'slip_number' => $slipNumber,
                'message'     => "$count production entries saved — Slip: $slipNumber",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate a unique slip number for a loom man on a given date.
     * Format: SLP-{YYMMDD}-{LM:03d}-{SEQ:02d}
     * e.g. SLP-260613-003-02 = 13 Jun 2026, loom man #3, 2nd slip of the day.
     */
    private function generateSlipNumber(int $loomManId, string $date): string
    {
        $dateStr = Carbon::parse($date)->format('ymd');
        $existing = Production::where('loom_man_id', $loomManId)
            ->whereDate('date', $date)
            ->whereNotNull('slip_number')
            ->distinct()
            ->count('slip_number');
        $seq   = str_pad($existing + 1, 2, '0', STR_PAD_LEFT);
        $lmPad = str_pad($loomManId,    3, '0', STR_PAD_LEFT);
        return "SLP-{$dateStr}-{$lmPad}-{$seq}";
    }

    /**
     * Get modal content for quick production entry.
     */
    public function quickModal()
    {
        $warps   = Warp::where('status', '!=', 'completed')
                       ->with(['design', 'assignedLoomMan'])
                       ->get();
        $loomMen = LoomMan::where('status', 'active')->get();
        return View::make('productions.quick-modal', compact('warps', 'loomMen'))->render();
    }

    /**
     * Remove production entry.
     */
    public function destroy($id)
    {
        try {
            $production = Production::findOrFail($id);
            $production->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Production entry deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    /**
 * Get production details for modal view
 */
 public function details($id)
    {
        try {
            $production = Production::with(['warp', 'loomMan', 'warp.design', 'warp.warpMan', 'warp.weftEntries'])
                                    ->findOrFail($id);
            
            // Get additional statistics
            $totalProductionForWarp = Production::where('warp_id', $production->warp_id)->sum('quantity');
            $totalWeftGiven = WeftEntry::where('warp_id', $production->warp_id)->sum('weft_kgs');
            $remainingMeters = ($production->warp->total_meters ?? 0) - $totalProductionForWarp;
            $completionPercentage = ($production->warp->total_meters ?? 0) > 0 
                ? ($totalProductionForWarp / ($production->warp->total_meters ?? 1)) * 100 
                : 0;
            
            return View::make('productions.details-modal', compact(
                'production', 
                'totalProductionForWarp', 
                'totalWeftGiven', 
                'remainingMeters', 
                'completionPercentage'
            ))->render();
        } catch (\Exception $e) {
            return '<div class="alert alert-danger">Error loading details: ' . $e->getMessage() . '</div>';
        }
    }
}