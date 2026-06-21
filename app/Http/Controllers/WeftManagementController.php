<?php
// app/Http/Controllers/WeftManagementController.php

namespace App\Http\Controllers;

use App\Models\WeftMaster;
use App\Models\WeftTransaction;
use App\Models\LoomWeftAssignment;
use App\Models\Warp;
use App\Models\LoomMan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class WeftManagementController extends Controller
{
    /**
     * Display weft master list
     */
    public function index()
    {
        $weftMasters = WeftMaster::latest()->paginate(15);
        return view('weft.index', compact('weftMasters'));
    }

    /**
     * Show weft creation form
     */
    public function create()
    {
        return view('weft.create');
    }

    /**
     * Store new weft master
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'weft_code' => 'required|unique:weft_master',
                'weft_type' => 'required',
                'quality' => 'required',
                'count' => 'required|numeric|min:0',
                'color' => 'nullable',
                'opening_balance' => 'required|numeric|min:0',
                'description' => 'nullable'
            ]);

            $validated['current_balance'] = $validated['opening_balance'];
            
            WeftMaster::create($validated);

            return redirect()->route('weft.index')
                ->with('success', 'Weft added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Issue weft to loom man for a specific warp
     */
    public function issueWeft(Request $request)
    {
        try {
            $request->validate([
                'weft_master_id' => 'required|exists:weft_master,id',
                'warp_id' => 'required|exists:warps,id',
                'loom_man_id' => 'required|exists:loom_men,id',
                'quantity' => 'required|numeric|min:0.01',
                'date' => 'required|date',
                'time' => 'required',
                'notes' => 'nullable'
            ]);

            DB::beginTransaction();

            $weftMaster = WeftMaster::findOrFail($request->weft_master_id);
            
            // Check if enough balance
            if ($weftMaster->current_balance < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient weft balance. Available: ' . $weftMaster->current_balance . ' kg'
                ], 422);
            }

            // Create transaction
            WeftTransaction::create([
                'weft_master_id' => $request->weft_master_id,
                'warp_id' => $request->warp_id,
                'loom_man_id' => $request->loom_man_id,
                'transaction_type' => 'issued',
                'quantity' => $request->quantity,
                'balance_before' => $weftMaster->current_balance,
                'balance_after' => $weftMaster->current_balance - $request->quantity,
                'transaction_date' => $request->date,
                'transaction_time' => $request->time,
                'notes' => $request->notes,
                'created_by' => auth()->id()
            ]);

            // Update weft balance
            $weftMaster->decrement('current_balance', $request->quantity);

            // Create or update loom assignment
            $assignment = LoomWeftAssignment::where('warp_id', $request->warp_id)
                ->where('loom_man_id', $request->loom_man_id)
                ->where('weft_master_id', $request->weft_master_id)
                ->where('status', 'active')
                ->first();

            if ($assignment) {
                $assignment->increment('assigned_quantity', $request->quantity);
                $assignment->increment('balance_quantity', $request->quantity);
            } else {
                LoomWeftAssignment::create([
                    'loom_man_id' => $request->loom_man_id,
                    'warp_id' => $request->warp_id,
                    'weft_master_id' => $request->weft_master_id,
                    'assigned_quantity' => $request->quantity,
                    'used_quantity' => 0,
                    'balance_quantity' => $request->quantity,
                    'assignment_date' => $request->date,
                    'assignment_time' => $request->time,
                    'status' => 'active',
                    'notes' => $request->notes
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Weft issued successfully! New balance: ' . number_format($weftMaster->current_balance, 2) . ' kg'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get weft balance for a warp
     */
    public function getWarpWeftBalance($warpId)
    {
        $assignments = LoomWeftAssignment::with('weftMaster')
            ->where('warp_id', $warpId)
            ->where('status', 'active')
            ->get();

        $totalBalance = $assignments->sum('balance_quantity');
        
        return response()->json([
            'success' => true,
            'balance' => $totalBalance,
            'details' => $assignments
        ]);
    }

    /**
     * Show weft history for a warp
     */
    public function weftHistory($warpId)
    {
        $transactions = WeftTransaction::with(['weftMaster', 'loomMan'])
            ->where('warp_id', $warpId)
            ->orderBy('transaction_date', 'desc')
            ->orderBy('transaction_time', 'desc')
            ->get();

        return View::make('weft.history-modal', compact('transactions', 'warpId'))->render();
    }

    /**
     * Get weft transaction history
     */
    public function transactionHistory(Request $request)
    {
        $query = WeftTransaction::with(['weftMaster', 'warp', 'loomMan']);
        
        if ($request->weft_master_id) {
            $query->where('weft_master_id', $request->weft_master_id);
        }
        if ($request->date_from) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }
        
        $transactions = $query->latest()->paginate(20);
        return view('weft.transactions', compact('transactions'));
    }
}