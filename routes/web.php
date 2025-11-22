<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminWebController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Admin Panel Routes
Route::prefix('admin')->group(function () {
    // Admin Login (Public)
    Route::get('/login', [AdminWebController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminWebController::class, 'login']);

    // Admin Dashboard (Protected)
    Route::get('/dashboard', [AdminWebController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/logout', [AdminWebController::class, 'logout'])->name('admin.logout');

    // Doctors Management (Protected)
    Route::get('/doctors', [AdminWebController::class, 'doctors'])->name('admin.doctors');
    Route::get('/doctors/create', [AdminWebController::class, 'createDoctor'])->name('admin.doctors.create');
    Route::post('/doctors', [AdminWebController::class, 'storeDoctor'])->name('admin.doctors.store');
    Route::get('/doctors/{id}', [AdminWebController::class, 'showDoctor'])->name('admin.doctors.show');
    Route::get('/doctors/{id}/edit', [AdminWebController::class, 'editDoctor'])->name('admin.doctors.edit');
    Route::match(['put', 'patch'], '/doctors/{id}', [AdminWebController::class, 'updateDoctor'])->name('admin.doctors.update');
    Route::delete('/doctors/{id}', [AdminWebController::class, 'deleteDoctor'])->name('admin.doctors.delete');

    // Hospitals Management (Protected)
    Route::get('/hospitals', [AdminWebController::class, 'hospitals'])->name('admin.hospitals');
    Route::get('/hospitals/create', [AdminWebController::class, 'createHospital'])->name('admin.hospitals.create');
    Route::post('/hospitals', [AdminWebController::class, 'storeHospital'])->name('admin.hospitals.store');
    Route::get('/hospitals/{id}', [AdminWebController::class, 'showHospital'])->name('admin.hospitals.show');
    Route::get('/hospitals/{id}/edit', [AdminWebController::class, 'editHospital'])->name('admin.hospitals.edit');
    Route::match(['put', 'patch'], '/hospitals/{id}', [AdminWebController::class, 'updateHospital'])->name('admin.hospitals.update');
    Route::delete('/hospitals/{id}', [AdminWebController::class, 'deleteHospital'])->name('admin.hospitals.delete');
    
    // Verification Routes
    Route::post('/doctors/{id}/verify', [AdminWebController::class, 'verifyDoctor'])->name('admin.doctors.verify');
    Route::post('/hospitals/{id}/verify', [AdminWebController::class, 'verifyHospital'])->name('admin.hospitals.verify');
});
