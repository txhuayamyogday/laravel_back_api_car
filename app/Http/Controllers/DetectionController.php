<?php

namespace App\Http\Controllers;

use App\Models\Detection;
use Illuminate\Http\Request;

class DetectionController extends Controller
{
    // GET /api/detections
    public function index()
    {
        return response()->json(Detection::with(['camera', 'bin15min'])->get());
    }

    // POST /api/detections
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ts' => 'required|date',
            'camera_id' => 'required|integer|exists:cameras,camera_id',
            'bin_15min_id' => 'nullable|integer|exists:bins_15min,bin_15min_id',
            'track_id' => 'required|integer',
            'vehicle_class' => 'required|string|max:50',
            'conf' => 'required|numeric',
            'x1' => 'required|integer',
            'y1' => 'required|integer',
            'x2' => 'required|integer',
            'y2' => 'required|integer',
            'direction' => 'nullable|string|max:50',
            'lane' => 'nullable|string|max:50',
            'snapshot_path' => 'nullable|string|max:512'
        ]);

        $detection = Detection::create($validated);
        return response()->json($detection, 201);
    }

    // GET /api/detections/{id}
    public function show($id)
    {
        $detection = Detection::with(['camera', 'bin15min'])->findOrFail($id);
        return response()->json($detection);
    }

    // PUT /api/detections/{id}
    public function update(Request $request, $id)
    {
        $detection = Detection::findOrFail($id);
        $detection->update($request->all());
        return response()->json($detection);
    }

    // DELETE /api/detections/{id}
    public function destroy($id)
    {
        Detection::destroy($id);
        return response()->json(null, 204);
    }
}
