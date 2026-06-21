<?php
// app/Http/Controllers/WarpManController.php

namespace App\Http\Controllers;

use App\Models\WarpMan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class WarpManController extends Controller
{
    /**
     * Display a listing of warp men.
     */
    public function index()
    {
        $warpMen = WarpMan::latest()->paginate(10);
        return view('warp-men.index', compact('warpMen'));
    }

    /**
     * Store a newly created warp man.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|unique:warp_men',
                'email' => 'required|email|unique:warp_men',
                'address' => 'required|string',
                'experience_years' => 'required|numeric|min:0',
                'status' => 'in:active,inactive'
            ]);

            WarpMan::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Warp Man created successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified warp man.
     */
    public function show($id)
    {
        try {
            $warpMan = WarpMan::with('warps')->findOrFail($id);
            return response()->json($warpMan);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Warp Man not found'
            ], 404);
        }
    }

    /**
     * Update the specified warp man.
     */
    public function update(Request $request, $id)
    {
        try {
            $warpMan = WarpMan::findOrFail($id);
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|unique:warp_men,phone,' . $id,
                'email' => 'required|email|unique:warp_men,email,' . $id,
                'address' => 'required|string',
                'experience_years' => 'required|numeric|min:0',
                'status' => 'in:active,inactive'
            ]);

            $warpMan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Warp Man updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified warp man.
     */
    public function destroy($id)
    {
        try {
            $warpMan = WarpMan::findOrFail($id);
            
            // Check if warp man has associated warps
            if ($warpMan->warps()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete! This Warp Man has ' . $warpMan->warps()->count() . ' associated warps.'
                ], 400);
            }
            
            $warpMan->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Warp Man deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Quick-create a warp person from the warp entry form (minimal fields).
     */
    public function quickStore(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'  => 'required|string|max:255',
                'phone' => 'required|string|max:20|unique:warp_men,phone',
                'email' => 'nullable|email|max:255|unique:warp_men,email',
            ]);

            $email = !empty($request->email)
                ? $request->email
                : $validated['phone'] . '@warpman.local';

            $warpMan = WarpMan::create([
                'name'             => $validated['name'],
                'phone'            => $validated['phone'],
                'email'            => $email,
                'address'          => $request->address ?: 'N/A',
                'experience_years' => max(0, (int) $request->experience_years),
                'status'           => 'active',
            ]);

            return response()->json([
                'success'          => true,
                'message'          => 'Warp Man added successfully!',
                'id'               => $warpMan->id,
                'name'             => $warpMan->name,
                'experience_years' => $warpMan->experience_years,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get warp man data for editing (AJAX).
     */
    public function editData($id)
    {
        try {
            $warpMan = WarpMan::findOrFail($id);
            return response()->json($warpMan);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Warp Man not found'
            ], 404);
        }
    }

    /**
     * Get warp man view modal content (AJAX).
     */
    public function viewModal($id)
    {
        try {
            $warpMan = WarpMan::with('warps.design')->findOrFail($id);
            return View::make('warp-men.view-modal', compact('warpMan'))->render();
        } catch (\Exception $e) {
            return '<div class="alert alert-danger">Error loading details: ' . $e->getMessage() . '</div>';
        }
    }
}