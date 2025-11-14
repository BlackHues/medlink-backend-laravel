<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\HospitalAuthController;
use App\Http\Controllers\Api\HospitalController;

// ✅ Test Route - Use this to verify backend is accessible
Route::get('/test', function () {
    return response()->json([
        'message' => 'API routes working ✅',
        'timestamp' => now()->toDateTimeString(),
        'server_ip' => request()->server('SERVER_ADDR'),
        'client_ip' => request()->ip(),
    ]);
});

// ✅ Public Routes (No auth needed)
// Doctor routes
Route::post('/doctor/register', [AuthController::class, 'register']);
Route::post('/doctor/login', [AuthController::class, 'login']);

// Hospital routes
Route::post('/hospital/register', [HospitalAuthController::class, 'register']);
Route::post('/hospital/login', [HospitalAuthController::class, 'login']);

// Public: Get all active job requirements (for doctors to see)
Route::get('/job-requirements', function () {
    $requirements = \App\Models\JobRequirement::where('is_active', true)
        ->with('hospital:id,name,address,latitude,longitude')
        ->orderBy('created_at', 'desc')
        ->get();
    
    return response()->json([
        'requirements' => $requirements,
    ]);
});

// ✅ Protected Routes (Need auth:sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    // Doctor routes
    Route::get('/doctor/profile', [AuthController::class, 'profile']);
    Route::post('/doctor/logout', [AuthController::class, 'logout']);
    Route::get('/doctor/me', [DoctorController::class, 'profile']);
    Route::post('/doctor/update-profile', [DoctorController::class, 'updateProfile']);
    
    // Doctor job application routes
    Route::post('/doctor/apply', [DoctorController::class, 'applyToJob']);
    Route::get('/doctor/applications', [DoctorController::class, 'getMyApplications']);
    Route::get('/doctor/job-requirements', [DoctorController::class, 'getJobRequirementsWithStatus']);
    
    // Hospital routes
    Route::get('/hospital/profile', [HospitalAuthController::class, 'profile']);
    Route::post('/hospital/logout', [HospitalAuthController::class, 'logout']);
    
    // Hospital job requirements management
    Route::get('/hospital/my-requirements', [HospitalController::class, 'myRequirements']);
    Route::post('/hospital/requirements', [HospitalController::class, 'createRequirement']);
    Route::put('/hospital/requirements/{id}', [HospitalController::class, 'updateRequirement']);
    Route::delete('/hospital/requirements/{id}', [HospitalController::class, 'deleteRequirement']);
    
    // Hospital workflow endpoints
    Route::get('/hospital/requirements/{requirementId}/applications', [HospitalController::class, 'getApplications']);
    Route::put('/hospital/applications/{applicationId}/status', [HospitalController::class, 'updateApplicationStatus']);
    Route::post('/hospital/select-doctors', [HospitalController::class, 'selectDoctors']);
    Route::post('/hospital/sessions/{sessionId}/confirm', [HospitalController::class, 'confirmSession']);
    Route::post('/hospital/rate-doctor', [HospitalController::class, 'rateDoctor']);
    Route::get('/hospital/sessions', [HospitalController::class, 'getSessions']);
});
