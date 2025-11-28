<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display a listing of resource.
     */
    public function index()
    {
        $brands = Brand::orderBy('name')->get();
        return response()->json([
            'success' => true,
            'data' => $brands
        ]);
    }

    /**
     * Get brands by item type.
     */
    public function getByItemType(Request $request)
    {
        $itemType = $request->input('item_type');
        
        $query = Brand::where('is_active', true);
        
        if ($itemType) {
            $query->where(function($q) use ($itemType) {
                $q->where('item_type', 'like', '%' . $itemType . '%')
                  ->orWhere('item_type', null);
            });
        }
        
        $brands = $query->orderBy('name')->get();
        
        return response()->json([
            'success' => true,
            'data' => $brands
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'item_type' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $brand = Brand::create($request->all());
        return response()->json($brand, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $brand = Brand::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'item_type' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $brand->update($request->all());
        return response()->json($brand);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();
        return response()->json(null, 204);
    }
}
