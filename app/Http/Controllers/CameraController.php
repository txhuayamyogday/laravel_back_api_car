<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use Illuminate\Http\Request;

class CameraController extends Controller
{
    public function index()
    {
        return response()->json(Camera::all());
    }

    public function store(Request $request)
    {
        $camera = Camera::create($request->all());
        
        return response()->json($camera, 201);
    }

    public function show($id)
    {
        return response()->json(Camera::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $camera = Camera::findOrFail($id);
        $camera->update($request->all());
        return response()->json($camera);
    }

    public function destroy($id)
    {
        Camera::destroy($id);
        return response()->json(null, 204);
    }
}
