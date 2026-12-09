<?php

namespace App\Http\Controllers;

use App\Http\Resources\BrandResource;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        // Eager loading relasi 'gears' + Pagination
        $brands = Brand::with('gears')->paginate(10);
        return BrandResource::collection($brands);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:brands,name',
            'country' => 'required|string|max:100',
        ]);

        $brand = Brand::create($validated);

        return (new BrandResource($brand))
            ->response()
            ->setStatusCode(201); // 201 Created
    }

    public function show(Brand $brand)
    {
        // Load relasi saat detail dipanggil agar whenLoaded('gears') aktif
        $brand->load('gears');
        return new BrandResource($brand);
    }

    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:100|unique:brands,name,' . $brand->id,
            'country' => 'sometimes|required|string|max:100',
        ]);

        $brand->update($validated);
        return new BrandResource($brand);
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();
        return response()->json([
            'message' => 'Brand berhasil dihapus.'
        ], 200);
    }
}