<?php

namespace App\Http\Controllers;

use App\Models\Count;
use Illuminate\Http\Request;

class CountController extends Controller
{
    // GET /api/counts
    public function index()
    {
        return response()->json(Count::with(['camera', 'bin15min'])->get());
    }

    // POST /api/counts
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bin_15min_id' => 'required|integer|exists:bins_15min,bin_15min_id',
            'camera_id' => 'required|integer|exists:cameras,camera_id',
            'motorcycle_tuk_tuk' => 'nullable|integer',
            'sedan_pickup_suv' => 'nullable|integer',
            'van' => 'nullable|integer',
            'minibus_bus' => 'nullable|integer',
            'truck6_truck10_trailer' => 'nullable|integer',
        ]);

        $count = Count::create($validated);
        return response()->json($count, 201);
    }

    // GET /api/counts/{id}
    public function show($id)
    {
        $count = Count::with(['camera', 'bin15min'])->findOrFail($id);
        return response()->json($count);
    }

    // PUT /api/counts/{id}
    public function update(Request $request, $id)
    {
        $count = Count::findOrFail($id);
        $count->update($request->all());
        return response()->json($count);
    }

    // DELETE /api/counts/{id}
    public function destroy($id)
    {
        Count::destroy($id);
        return response()->json(null, 204);
    }
}
