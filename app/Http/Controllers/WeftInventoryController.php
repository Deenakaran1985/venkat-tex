<?php

namespace App\Http\Controllers;

use App\Models\WeftMaster;
use App\Models\WeftPurchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WeftInventoryController extends Controller
{
    public function index()
    {
        $weftMasters  = WeftMaster::with('supplier')->latest()->paginate(20);
        $allWeftItems = WeftMaster::where('status', 'active')->orderBy('weft_code')
                            ->get(['id','weft_code','weft_type','count','color','current_balance']);
        $suppliers    = Supplier::where('status', 'active')->orderBy('name')->get(['id','name']);
        $totalStock   = WeftMaster::sum('current_balance');
        $lowStock     = WeftMaster::where('status', 'active')->where('current_balance', '<', 100)->count();

        return view('weft-inventory.index',
            compact('weftMasters', 'allWeftItems', 'suppliers', 'totalStock', 'lowStock'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'weft_code'       => 'required|string|unique:weft_master,weft_code',
            'weft_type'       => 'required|string',
            'quality'         => 'nullable|string',
            'count'           => 'nullable|string',
            'color'           => 'nullable|string',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'opening_balance' => 'required|numeric|min:0',
            'unit'            => 'nullable|string',
            'description'     => 'nullable|string',
        ]);

        $weft = WeftMaster::create([
            'weft_code'       => strtoupper($request->weft_code),
            'weft_type'       => $request->weft_type,
            'quality'         => $request->quality,
            'count'           => $request->count,
            'color'           => $request->color,
            'supplier_id'     => $request->supplier_id,
            'opening_balance' => $request->opening_balance,
            'current_balance' => $request->opening_balance,
            'unit'            => $request->unit ?? 'kg',
            'description'     => $request->description,
            'status'          => 'active',
        ]);

        return response()->json(['success' => true, 'message' => 'Weft item added.', 'weft' => $weft]);
    }

    /** Record a purchase — increases current_balance. */
    public function purchase(Request $request)
    {
        $request->validate([
            'weft_master_id' => 'required|exists:weft_master,id',
            'supplier_id'    => 'required|exists:suppliers,id',
            'quantity'       => 'required|numeric|min:0.001',
            'price_per_kg'   => 'nullable|numeric|min:0',
            'purchase_date'  => 'required|date',
            'invoice_no'     => 'nullable|string|max:50',
            'notes'          => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $weft = WeftMaster::findOrFail($request->weft_master_id);

            WeftPurchase::create([
                'invoice_no'    => $request->invoice_no,
                'weft_master_id'=> $weft->id,
                'supplier_id'   => $request->supplier_id,
                'quantity'      => $request->quantity,
                'price_per_kg'  => $request->price_per_kg,
                'total_amount'  => $request->price_per_kg
                                    ? round($request->quantity * $request->price_per_kg, 2)
                                    : null,
                'purchase_date' => $request->purchase_date,
                'notes'         => $request->notes,
            ]);

            $weft->increment('current_balance', $request->quantity);
        });

        return response()->json(['success' => true, 'message' => 'Purchase recorded. Stock updated.']);
    }

    /** Purchase history for one weft item. */
    public function purchaseHistory(WeftMaster $weft)
    {
        $purchases = $weft->purchases()->with('supplier')->latest('purchase_date')->get();
        return response()->json($purchases);
    }

    public function editData(WeftMaster $weft)
    {
        return response()->json($weft->load('supplier'));
    }

    public function update(Request $request, WeftMaster $weft)
    {
        $request->validate([
            'weft_type'  => 'required|string',
            'quality'    => 'nullable|string',
            'count'      => 'nullable|string',
            'color'      => 'nullable|string',
            'supplier_id'=> 'nullable|exists:suppliers,id',
            'status'     => 'required|in:active,inactive',
            'description'=> 'nullable|string',
        ]);

        $weft->update($request->only('weft_type','quality','count','color','supplier_id','status','description'));

        return response()->json(['success' => true, 'message' => 'Weft item updated.']);
    }
}
