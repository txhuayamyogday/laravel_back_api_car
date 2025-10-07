<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    Bin15MinController,
    CameraController,
    DetectionController,
    CountController
};

// API Routes for Bin15Min, Camera, Detection, and Count resources
Route::apiResource('bins', Bin15MinController::class);
Route::apiResource('cameras', CameraController::class);
Route::apiResource('detections', DetectionController::class);
Route::apiResource('counts', CountController::class);
