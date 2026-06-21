<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount(['weftPurchases', 'coneStocks'])
            ->latest()->paginate(20);
        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'phone'  => 'nullable|string|max:20',
            'email'  => 'nullable|email|max:100',
            'address'=> 'nullable|string',
            'gst_no' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
        ]);

        $supplier = Supplier::create($request->only('name','phone','email','address','gst_no','status'));

        return response()->json(['success' => true, 'message' => 'Supplier added.', 'supplier' => $supplier]);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'phone'  => 'nullable|string|max:20',
            'email'  => 'nullable|email|max:100',
            'address'=> 'nullable|string',
            'gst_no' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
        ]);

        $supplier->update($request->only('name','phone','email','address','gst_no','status'));

        return response()->json(['success' => true, 'message' => 'Supplier updated.']);
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->weftPurchases()->count() || $supplier->coneStocks()->count()) {
            return response()->json(['success' => false, 'message' => 'Cannot delete — supplier has transactions.'], 400);
        }
        $supplier->delete();
        return response()->json(['success' => true, 'message' => 'Supplier deleted.']);
    }

    public function editData(Supplier $supplier)
    {
        return response()->json($supplier);
    }

    /** Return active suppliers as JSON (for select dropdowns in other modules). */
    public function list()
    {
        return response()->json(Supplier::where('status', 'active')->get(['id','name','phone']));
    }
}
