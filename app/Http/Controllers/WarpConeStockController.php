<?php

namespace App\Http\Controllers;

use App\Models\WarpConeStock;
use App\Models\Supplier;
use App\Models\WarpMan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarpConeStockController extends Controller
{
    public function index()
    {
        $transactions = WarpConeStock::with(['supplier', 'warpMan'])
            ->latest('transaction_date')->paginate(25);
        $suppliers    = Supplier::where('status', 'active')->get(['id','name']);
        $warpMen      = WarpMan::where('status', 'active')->get(['id','name']);

        // Running balance summary per cone_type + color
        $summary = WarpConeStock::select(
                'cone_type', 'count', 'color',
                DB::raw("SUM(CASE WHEN transaction_type='stock_in' OR transaction_type='returned' THEN cones ELSE -cones END) as balance_cones"),
                DB::raw("SUM(CASE WHEN transaction_type='stock_in' OR transaction_type='returned' THEN weight_kg ELSE -weight_kg END) as balance_weight")
            )
            ->groupBy('cone_type', 'count', 'color')
            ->get();

        return view('warp-cone-stock.index', compact('transactions', 'suppliers', 'warpMen', 'summary'));
    }

    /** Stock-in: new cones received from supplier */
    public function stockIn(Request $request)
    {
        $request->validate([
            'lot_no'           => 'nullable|string|max:30',
            'cone_type'        => 'required|string',
            'count'            => 'nullable|string|max:20',
            'color'            => 'nullable|string|max:50',
            'supplier_id'      => 'nullable|exists:suppliers,id',
            'cones'            => 'required|numeric|min:0.01',
            'weight_kg'        => 'required|numeric|min:0.001',
            'transaction_date' => 'required|date',
            'reference_no'     => 'nullable|string|max:50',
            'notes'            => 'nullable|string',
        ]);

        $balance = $this->runningBalance($request->cone_type, $request->count, $request->color);

        WarpConeStock::create([
            'lot_no'           => $request->lot_no,
            'cone_type'        => $request->cone_type,
            'count'            => $request->count,
            'color'            => $request->color,
            'supplier_id'      => $request->supplier_id,
            'transaction_type' => 'stock_in',
            'warp_man_id'      => null,
            'cones'            => $request->cones,
            'weight_kg'        => $request->weight_kg,
            'balance_cones'    => $balance['cones'] + $request->cones,
            'balance_weight_kg'=> $balance['weight'] + $request->weight_kg,
            'transaction_date' => $request->transaction_date,
            'reference_no'     => $request->reference_no,
            'notes'            => $request->notes,
        ]);

        return response()->json(['success' => true, 'message' => 'Stock-in recorded.']);
    }

    /** Issue cones to a warp man */
    public function issue(Request $request)
    {
        $request->validate([
            'cone_type'        => 'required|string',
            'count'            => 'nullable|string|max:20',
            'color'            => 'nullable|string|max:50',
            'warp_man_id'      => 'required|exists:warp_men,id',
            'cones'            => 'required|numeric|min:0.01',
            'weight_kg'        => 'required|numeric|min:0.001',
            'transaction_date' => 'required|date',
            'reference_no'     => 'nullable|string|max:50',
            'notes'            => 'nullable|string',
        ]);

        $balance = $this->runningBalance($request->cone_type, $request->count, $request->color);

        if ($balance['cones'] < $request->cones) {
            return response()->json(['success' => false, 'message' => 'Insufficient stock. Available: ' . $balance['cones'] . ' cones.'], 400);
        }

        WarpConeStock::create([
            'cone_type'        => $request->cone_type,
            'count'            => $request->count,
            'color'            => $request->color,
            'transaction_type' => 'issued',
            'warp_man_id'      => $request->warp_man_id,
            'cones'            => $request->cones,
            'weight_kg'        => $request->weight_kg,
            'balance_cones'    => $balance['cones'] - $request->cones,
            'balance_weight_kg'=> $balance['weight'] - $request->weight_kg,
            'transaction_date' => $request->transaction_date,
            'reference_no'     => $request->reference_no,
            'notes'            => $request->notes,
        ]);

        return response()->json(['success' => true, 'message' => 'Cones issued to warp man.']);
    }

    private function runningBalance(string $coneType, ?string $count, ?string $color): array
    {
        $row = WarpConeStock::where('cone_type', $coneType)
            ->where('count', $count)
            ->where('color', $color)
            ->latest('transaction_date')
            ->first();

        return [
            'cones'  => $row ? (float)$row->balance_cones     : 0,
            'weight' => $row ? (float)$row->balance_weight_kg  : 0,
        ];
    }
}
