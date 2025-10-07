<?php

namespace App\Http\Controllers;

use App\Models\Bin15Min;
use Illuminate\Http\Request;

class Bin15MinController extends Controller
{
    // GET /api/bins
    public function index()
    {
        return response()->json(Bin15Min::all());
    }

    // POST /api/bins
    public function store(Request $request)
    {
        $validated = $request->validate([
            'start_ts' => 'required|date',
            'end_ts'   => 'required|date|after:start_ts',
        ]);

        $bin = Bin15Min::create($validated);
        return response()->json($bin, 201);
    }

    // GET /api/bins/{id}
    public function show($id)
    {
        return response()->json(Bin15Min::findOrFail($id));
    }

    // PUT /api/bins/{id}
    public function update(Request $request, $id)
    {
        $bin = Bin15Min::findOrFail($id);
        $validated = $request->validate([
            'start_ts' => 'nullable|date',
            'end_ts'   => 'nullable|date|after:start_ts',
        ]);

        $bin->update($validated);
        return response()->json($bin);
    }

    // DELETE /api/bins/{id}
    public function destroy($id)
    {
        Bin15Min::destroy($id);
        return response()->json(null, 204);
    }
}
