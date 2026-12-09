<?php

namespace App\Http\Controllers;

use App\Http\Resources\GearResource;
use App\Models\Gear;
use Illuminate\Http\Request;

class GearController extends Controller
{
    public function index()
    {
        // Eager loading relasi 'brand' + Pagination
        $gears = Gear::with('brand')->paginate(10);
        return GearResource::collection($gears);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'model_name' => 'required|string|max:150',
            'category' => 'required|in:IEM,DAC/Amp,Headphone,TWS',
            'driver_config' => 'nullable|string|max:100',
            'price_idr' => 'required|integer|min:0',
        ]);

        $gear = Gear::create($validated);
        $gear->load('brand');

        return (new GearResource($gear))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Gear $gear)
    {
        $gear->load('brand');
        return new GearResource($gear);
    }

    public function update(Request $request, Gear $gear)
    {
        $validated = $request->validate([
            'brand_id' => 'sometimes|required|exists:brands,id',
            'model_name' => 'sometimes|required|string|max:150',
            'category' => 'sometimes|required|in:IEM,DAC/Amp,Headphone,TWS',
            'driver_config' => 'nullable|string|max:100',
            'price_idr' => 'sometimes|required|integer|min:0',
        ]);

        $gear->update($validated);
        $gear->load('brand');

        return new GearResource($gear);
    }

    public function destroy(Gear $gear)
    {
        $gear->delete();
        return response()->json([
            'message' => 'Data gear berhasil dihapus.'
        ], 200);
    }
}