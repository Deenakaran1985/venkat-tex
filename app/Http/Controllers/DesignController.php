<?php

namespace App\Http\Controllers;

use App\Models\Design;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class DesignController extends Controller
{
    public function index()
    {
        $designs = Design::latest()->paginate(20);
        return view('designs.index', compact('designs'));
    }

    public function create()
    {
        return redirect()->route('designs.index');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'             => 'required|string|max:255',
                'code'             => 'required|string|unique:designs',
                'meters_per_kg'    => 'nullable|numeric|min:0',
                'weight_per_meter' => 'nullable|numeric|min:0',
                'meter_per_qty'    => 'required|numeric|min:0.0001',
                'weight_per_qty'   => 'required|numeric|min:0.0001',
                'description'      => 'nullable|string',
            ]);

            Design::create($validated);

            return response()->json(['success' => true, 'message' => 'Design created successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $design = Design::with('warps')->findOrFail($id);
            return response()->json($design);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Design not found'], 404);
        }
    }

    public function edit($id)
    {
        try {
            return response()->json(Design::findOrFail($id));
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Design not found'], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $design = Design::findOrFail($id);

            $validated = $request->validate([
                'name'             => 'required|string|max:255',
                'code'             => 'required|string|unique:designs,code,' . $id,
                'meters_per_kg'    => 'nullable|numeric|min:0',
                'weight_per_meter' => 'nullable|numeric|min:0',
                'meter_per_qty'    => 'required|numeric|min:0.0001',
                'weight_per_qty'   => 'required|numeric|min:0.0001',
                'description'      => 'nullable|string',
            ]);

            $design->update($validated);

            return response()->json(['success' => true, 'message' => 'Design updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $design = Design::findOrFail($id);

            if ($design->warps()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete! This design has ' . $design->warps()->count() . ' associated warps.',
                ], 400);
            }

            $design->delete();
            return response()->json(['success' => true, 'message' => 'Design deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function quickStore(Request $request)
    {
        try {
            $request->validate([
                'name'           => 'required|string|max:255',
                'code'           => 'required|string|max:50|unique:designs,code',
                'meter_per_qty'  => 'required|numeric|min:0.0001',
                'weight_per_qty' => 'required|numeric|min:0.0001',
                'meters_per_kg'  => 'nullable|numeric|min:0',
            ]);

            $design = Design::create([
                'name'             => $request->name,
                'code'             => strtoupper($request->code),
                'meter_per_qty'    => $request->meter_per_qty,
                'weight_per_qty'   => $request->weight_per_qty,
                'meters_per_kg'    => $request->meters_per_kg ?? 0,
                'weight_per_meter' => 0,
                'description'      => $request->description,
            ]);

            return response()->json([
                'success'        => true,
                'message'        => 'Design created successfully!',
                'id'             => $design->id,
                'name'           => $design->name,
                'code'           => $design->code,
                'meter_per_qty'  => $design->meter_per_qty,
                'weight_per_qty' => $design->weight_per_qty,
                'label'          => $design->name . ' (' . $design->code . ') — ' . $design->meter_per_qty . ' m/pc',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function editData($id)
    {
        try {
            return response()->json(Design::findOrFail($id));
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Design not found'], 404);
        }
    }

    public function viewModal($id)
    {
        try {
            $design = Design::with('warps')->findOrFail($id);
            return View::make('designs.view-modal', compact('design'))->render();
        } catch (\Exception $e) {
            return '<div class="alert alert-danger">Error loading details: ' . $e->getMessage() . '</div>';
        }
    }
}
