<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\HospitalAuthController;
use App\Http\Controllers\Api\HospitalController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\DisputeController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;

// Include debug routes
require __DIR__.'/debug.php';

// ✅ Test Route - Use this to verify backend is accessible
Route::get('/test', function () {
    return response()->json([
        'message' => 'API routes working ✅',
        'timestamp' => now()->toDateTimeString(),
        'server_ip' => request()->server('SERVER_ADDR'),
        'client_ip' => request()->ip(),
    ]);
});

// ✅ Storage Diagnostics Route
Route::get('/storage-test', function () {
    $storagePublicPath = storage_path('app/public');
    $publicStorageLink = public_path('storage');
    $uploadsDir = $storagePublicPath . '/uploads';
    
    return response()->json([
        'storage_path' => $storagePublicPath,
        'storage_exists' => is_dir($storagePublicPath),
        'storage_writable' => is_writable($storagePublicPath),
        'public_storage_link' => $publicStorageLink,
        'public_storage_link_exists' => file_exists($publicStorageLink),
        'public_storage_is_link' => is_link($publicStorageLink),
        'uploads_dir' => $uploadsDir,
        'uploads_dir_exists' => is_dir($uploadsDir),
        'uploads_dir_writable' => is_writable($uploadsDir),
        'disk_public_driver' => config('filesystems.disks.public.driver'),
        'disk_public_root' => config('filesystems.disks.public.root'),
        'disk_public_url' => config('filesystems.disks.public.url'),
    ]);
});

// ✅ Public Routes (No auth needed)
// Email Verification Routes
Route::post('/send-otp', [AuthController::class, 'sendOtp']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);

// Doctor routes
Route::post('/doctor/register', [AuthController::class, 'register']);
Route::post('/doctor/login', [AuthController::class, 'login']);

// Hospital routes
Route::post('/hospital/register', [HospitalAuthController::class, 'register']);
Route::post('/hospital/login', [HospitalAuthController::class, 'login']);

// Public: Get all active departments
Route::get('/departments', [DepartmentController::class, 'index']);
Route::get('/departments/{id}', [DepartmentController::class, 'show']);

// Public: Get all active job requirements (for doctors to see)
// Note: This route is deprecated - doctors should use /doctor/job-requirements which filters by department
Route::get('/job-requirements', function () {
    $requirements = \App\Models\JobRequirement::where('is_active', true)
        ->with('hospital:id,name,address,latitude,longitude')
        ->with('departmentRelation:id,name')
        ->orderBy('created_at', 'desc')
        ->get();
    
    return response()->json([
        'requirements' => $requirements,
    ]);
});

// ✅ Protected Routes (Need auth:sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    // ==================== File Upload Routes ====================
    // Doctor photo and document uploads
    Route::post('/doctor/upload/photo', [UploadController::class, 'uploadDoctorPhoto']);
    Route::post('/doctor/upload/document', [UploadController::class, 'uploadDoctorDocument']);
    
    // Hospital logo and license uploads
    Route::post('/hospital/upload/logo', [UploadController::class, 'uploadHospitalLogo']);
    Route::post('/hospital/upload/license', [UploadController::class, 'uploadHospitalLicense']);

    // Doctor routes
    Route::get('/doctor/profile', [AuthController::class, 'profile']);
    Route::post('/doctor/logout', [AuthController::class, 'logout']);
    Route::get('/doctor/me', [DoctorController::class, 'profile']);
    Route::post('/doctor/update-profile', [DoctorController::class, 'updateProfile']);
    
    // Doctor job application routes
    Route::post('/doctor/apply', [DoctorController::class, 'applyToJob']);
    Route::get('/doctor/applications', [DoctorController::class, 'getMyApplications']);
    Route::get('/doctor/approved-applications', [DoctorController::class, 'getApprovedApplications']);
    Route::post('/doctor/check-in', [DoctorController::class, 'checkIn']);
    Route::get('/doctor/job-requirements', [DoctorController::class, 'getJobRequirementsWithStatus']);
    Route::get('/doctor/sessions', [DoctorController::class, 'getMyJobSessions']);
    Route::get('/doctor/sessions/{sessionId}', [DoctorController::class, 'getSession']);
    Route::post('/doctor/sessions/{sessionId}/complete', [DoctorController::class, 'completeSession']);
    Route::post('/doctor/update-location', [DoctorController::class, 'updateLocation']);
    
    // Doctor notification routes
    Route::get('/doctor/notifications', [DoctorController::class, 'getNotifications']);
    Route::get('/doctor/notifications/unread-count', [DoctorController::class, 'getUnreadNotificationsCount']);
    Route::put('/doctor/notifications/{id}/read', [DoctorController::class, 'markNotificationAsRead']);
    Route::put('/doctor/notifications/read-all', [DoctorController::class, 'markAllNotificationsAsRead']);
    
    // Doctor attendance routes
    Route::post('/doctor/attendance/check-in', [AttendanceController::class, 'checkIn']);
    Route::post('/doctor/attendance/check-out', [AttendanceController::class, 'checkOut']);
    Route::get('/doctor/attendance/{sessionId}', [AttendanceController::class, 'getAttendance']);
    
    // Doctor wallet routes
    Route::get('/doctor/wallet', [WalletController::class, 'getWallet']);
    Route::get('/doctor/wallet/transactions', [WalletController::class, 'getTransactions']);
    Route::post('/doctor/wallet/withdraw', [WalletController::class, 'requestWithdrawal']);
    
    // Doctor payment routes
    Route::get('/doctor/payments', [PaymentController::class, 'getMyPayments']);
    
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
    Route::get('/hospital/doctors/{doctorId}/profile', [HospitalController::class, 'getDoctorProfile']);
    Route::post('/hospital/select-doctors', [HospitalController::class, 'selectDoctors']);
    Route::post('/hospital/sessions/{sessionId}/confirm', [HospitalController::class, 'confirmSession']);
    Route::post('/hospital/rate-doctor', [HospitalController::class, 'rateDoctor']);
    Route::get('/hospital/sessions', [HospitalController::class, 'getSessions']);
    Route::get('/hospital/sessions/{sessionId}', [HospitalController::class, 'getSession']);
    Route::get('/hospital/live-doctor-locations', [HospitalController::class, 'getLiveDoctorLocations']);
    
    // Hospital attendance verification
    Route::get('/hospital/attendance/{sessionId}', [AttendanceController::class, 'getAttendance']);
    Route::post('/hospital/attendance/{attendanceId}/verify', [AttendanceController::class, 'verifyAttendance']);
    
    // Hospital payment routes
    Route::post('/hospital/payments/escrow', [PaymentController::class, 'createEscrowPayment']);
    Route::post('/hospital/payments/{paymentId}/release', [PaymentController::class, 'releasePayment']);
    Route::get('/hospital/payments', [PaymentController::class, 'getMyPayments']);
    
    // Hospital notification routes
    Route::get('/hospital/notifications', [HospitalController::class, 'getNotifications']);
    Route::get('/hospital/notifications/unread-count', [HospitalController::class, 'getUnreadNotificationsCount']);
    Route::put('/hospital/notifications/{id}/read', [HospitalController::class, 'markNotificationAsRead']);
    Route::put('/hospital/notifications/read-all', [HospitalController::class, 'markAllNotificationsAsRead']);
    
    // Dispute routes (both doctor and hospital)
    Route::post('/disputes', [DisputeController::class, 'createDispute']);
    Route::get('/disputes', [DisputeController::class, 'getMyDisputes']);
    Route::get('/disputes/{id}', [DisputeController::class, 'getDispute']);
});

// ==================== Admin Routes ====================
// Admin Authentication (Public)
Route::post('/admin/login', [AdminAuthController::class, 'login']);

// Admin Protected Routes
Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    // Admin Profile
    Route::get('/profile', [AdminAuthController::class, 'profile']);
    Route::post('/logout', [AdminAuthController::class, 'logout']);
    
    // Dashboard Stats
    Route::get('/dashboard/stats', [AdminController::class, 'getDashboardStats']);
    
    // Doctors CRUD
    Route::get('/doctors', [AdminController::class, 'getDoctors']);
    Route::get('/doctors/{id}', [AdminController::class, 'getDoctor']);
    Route::post('/doctors', [AdminController::class, 'createDoctor']);
    Route::put('/doctors/{id}', [AdminController::class, 'updateDoctor']);
    Route::delete('/doctors/{id}', [AdminController::class, 'deleteDoctor']);
    
    // Hospitals CRUD
    Route::get('/hospitals', [AdminController::class, 'getHospitals']);
    Route::get('/hospitals/{id}', [AdminController::class, 'getHospital']);
    Route::post('/hospitals', [AdminController::class, 'createHospital']);
    Route::put('/hospitals/{id}', [AdminController::class, 'updateHospital']);
    Route::delete('/hospitals/{id}', [AdminController::class, 'deleteHospital']);
    
    // Account Verification
    Route::get('/verifications/pending', [AdminController::class, 'getPendingVerifications']);
    Route::post('/doctors/{id}/verify', [AdminController::class, 'verifyDoctor']);
    Route::post('/hospitals/{id}/verify', [AdminController::class, 'verifyHospital']);
    
    // Applications Management
    Route::get('/applications', [AdminController::class, 'getAllApplications']);
    
    // Job Sessions Management
    Route::get('/job-sessions', [AdminController::class, 'getAllJobSessions']);
    
    // Doctors with Status
    Route::get('/doctors-with-status', [AdminController::class, 'getDoctorsWithStatus']);
    
    // Payment Management
    Route::get('/payments', [AdminController::class, 'getPaymentHistory']);
    Route::post('/payments/{paymentId}/refund', [PaymentController::class, 'refundPayment']);
});
