<?php
// app/Http/Controllers/LoomManController.php

namespace App\Http\Controllers;

use App\Models\LoomMan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class LoomManController extends Controller
{
    public function index()
    {
        $loomMen = LoomMan::latest()->paginate(10);
        return view('loom.index', compact('loomMen'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|unique:loom_men',
                'email' => 'required|email|unique:loom_men',
                'address' => 'required|string',
                'number_of_looms' => 'required|integer|min:1',
                'loom_types' => 'required|array|min:1',
                'experience_years' => 'required|numeric|min:0',
                'status' => 'in:active,inactive'
            ]);

            $validated['loom_types'] = json_encode($request->loom_types);
            LoomMan::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Loom Man created successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $loomMan = LoomMan::with(['weftEntries', 'productions'])->findOrFail($id);
            return response()->json($loomMan);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loom Man not found'
            ], 404);
        }
    }

    public function edit($id)
    {
        try {
            $loomMan = LoomMan::findOrFail($id);
            return response()->json($loomMan);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loom Man not found'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $loomMan = LoomMan::findOrFail($id);
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|unique:loom_men,phone,' . $id,
                'email' => 'required|email|unique:loom_men,email,' . $id,
                'address' => 'required|string',
                'number_of_looms' => 'required|integer|min:1',
                'loom_types' => 'required|array|min:1',
                'experience_years' => 'required|numeric|min:0',
                'status' => 'in:active,inactive'
            ]);

            $validated['loom_types'] = json_encode($request->loom_types);
            $loomMan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Loom Man updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $loomMan = LoomMan::findOrFail($id);
            
            // Check if loom man has associated records
            if ($loomMan->weftEntries()->count() > 0 || $loomMan->productions()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete! This Loom Man has associated weft entries or productions.'
                ], 400);
            }
            
            $loomMan->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Loom Man deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Quick-create a loom person from the warp entry form (minimal fields).
    public function quickStore(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'  => 'required|string|max:255',
                'phone' => 'required|string|max:20|unique:loom_men,phone',
                'email' => 'nullable|email|max:255|unique:loom_men,email',
            ]);

            $email = !empty($request->email)
                ? $request->email
                : $validated['phone'] . '@loomman.local';

            $loomMan = LoomMan::create([
                'name'             => $validated['name'],
                'phone'            => $validated['phone'],
                'email'            => $email,
                'address'          => $request->address ?: 'N/A',
                'number_of_looms'  => 1,
                'loom_types'       => json_encode(['handloom']),
                'experience_years' => 0,
                'status'           => 'active',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Loom Man added successfully!',
                'id'      => $loomMan->id,
                'name'    => $loomMan->name,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // Custom method for edit data
    public function editData($id)
    {
        try {
            $loomMan = LoomMan::findOrFail($id);
            return response()->json($loomMan);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loom Man not found'
            ], 404);
        }
    }

    // Custom method for view modal content
    public function viewModal($id)
    {
        try {
            $loomMan = LoomMan::with(['weftEntries', 'productions'])->findOrFail($id);
            return View::make('loom.view-modal', compact('loomMan'))->render();
        } catch (\Exception $e) {
            return '<div class="alert alert-danger">Error loading details: ' . $e->getMessage() . '</div>';
        }
    }
}