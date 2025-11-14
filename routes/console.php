<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ✅ Test route
Route::get('/test', function () {
    return response()->json(['message' => 'API routes working ✅']);
});

// ✅ Public routes (no token needed)
Route::post('/doctor/register', [AuthController::class, 'register']);
Route::post('/doctor/login', [AuthController::class, 'login']);

// ✅ Protected routes (token required)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/doctor/profile', [AuthController::class, 'profile']);
    Route::post('/doctor/logout', [AuthController::class, 'logout']);
});
