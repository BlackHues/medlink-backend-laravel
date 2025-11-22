<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Get all doctors with full details
     */
    public function getDoctors(Request $request)
    {
        $doctors = Doctor::orderBy('created_at', 'desc')
            ->withCount(['jobApplications', 'jobSessions', 'ratings'])
            ->get();

        // Format file URLs
        $doctors = $doctors->map(function ($doctor) {
            return $this->formatDoctorData($doctor);
        });

        return response()->json([
            'status' => true,
            'doctors' => $doctors,
            'total' => $doctors->count(),
        ]);
    }

    /**
     * Get single doctor details
     */
    public function getDoctor($id)
    {
        $doctor = Doctor::with(['jobApplications.jobRequirement.hospital', 'jobSessions', 'ratings'])
            ->findOrFail($id);

        return response()->json([
            'status' => true,
            'doctor' => $this->formatDoctorData($doctor, true),
        ]);
    }

    /**
     * Create doctor
     */
    public function createDoctor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:doctors',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'current_location' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            
            // Professional fields
            'professional_achievements' => 'nullable|string',
            'medical_council_reg_no' => 'nullable|string|max:255',
            'qualifications' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'current_hospital' => 'nullable|string|max:255',
            'preferred_work_type' => 'nullable|string|max:255',
            'preferred_location' => 'nullable|string|max:255',
            
            // Document fields
            'degree_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
            'id_proof' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
            'medical_registration_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
        ]);

        $data = $validated;
        $data['password'] = Hash::make($validated['password']);

        // Handle file uploads
        $data = $this->handleDoctorFileUploads($request, $data);

        $doctor = Doctor::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Doctor created successfully!',
            'doctor' => $this->formatDoctorData($doctor),
        ], 201);
    }

    /**
     * Update doctor
     */
    public function updateDoctor(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:doctors,email,' . $id,
            'password' => 'sometimes|nullable|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'current_location' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            
            // Professional fields
            'professional_achievements' => 'nullable|string',
            'medical_council_reg_no' => 'nullable|string|max:255',
            'qualifications' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'current_hospital' => 'nullable|string|max:255',
            'preferred_work_type' => 'nullable|string|max:255',
            'preferred_location' => 'nullable|string|max:255',
            
            // Document fields
            'degree_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
            'id_proof' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
            'medical_registration_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
        ]);

        $data = $validated;

        // Hash password if provided
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Handle file uploads (delete old files if new ones are uploaded)
        $data = $this->handleDoctorFileUploads($request, $data, $doctor);

        $doctor->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Doctor updated successfully!',
            'doctor' => $this->formatDoctorData($doctor),
        ]);
    }

    /**
     * Delete doctor
     */
    public function deleteDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);

        // Delete associated files
        $this->deleteDoctorFiles($doctor);

        $doctor->delete();

        return response()->json([
            'status' => true,
            'message' => 'Doctor deleted successfully!',
        ]);
    }

    /**
     * Get all hospitals with full details
     */
    public function getHospitals(Request $request)
    {
        $hospitals = Hospital::orderBy('created_at', 'desc')
            ->withCount(['jobRequirements', 'jobSessions', 'payments'])
            ->get();

        // Format file URLs
        $hospitals = $hospitals->map(function ($hospital) {
            return $this->formatHospitalData($hospital);
        });

        return response()->json([
            'status' => true,
            'hospitals' => $hospitals,
            'total' => $hospitals->count(),
        ]);
    }

    /**
     * Get single hospital details
     */
    public function getHospital($id)
    {
        $hospital = Hospital::with(['jobRequirements', 'jobSessions', 'payments'])
            ->findOrFail($id);

        return response()->json([
            'status' => true,
            'hospital' => $this->formatHospitalData($hospital, true),
        ]);
    }

    /**
     * Create hospital
     */
    public function createHospital(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:hospitals',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|text',
            'logo_path' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'license_number' => 'nullable|string|max:255',
            'license_status' => 'nullable|in:pending,verified,rejected',
            'license_document' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
        ]);

        $data = $validated;
        $data['password'] = Hash::make($validated['password']);

        // Handle file uploads
        $data = $this->handleHospitalFileUploads($request, $data);

        $hospital = Hospital::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Hospital created successfully!',
            'hospital' => $this->formatHospitalData($hospital),
        ], 201);
    }

    /**
     * Update hospital
     */
    public function updateHospital(Request $request, $id)
    {
        $hospital = Hospital::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:hospitals,email,' . $id,
            'password' => 'sometimes|nullable|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|text',
            'logo_path' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'license_number' => 'nullable|string|max:255',
            'license_status' => 'nullable|in:pending,verified,rejected',
            'license_document' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
        ]);

        $data = $validated;

        // Hash password if provided
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Handle file uploads (delete old files if new ones are uploaded)
        $data = $this->handleHospitalFileUploads($request, $data, $hospital);

        $hospital->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Hospital updated successfully!',
            'hospital' => $this->formatHospitalData($hospital),
        ]);
    }

    /**
     * Delete hospital
     */
    public function deleteHospital($id)
    {
        $hospital = Hospital::findOrFail($id);

        // Delete associated files
        $this->deleteHospitalFiles($hospital);

        $hospital->delete();

        return response()->json([
            'status' => true,
            'message' => 'Hospital deleted successfully!',
        ]);
    }

    /**
     * Get dashboard statistics
     */
    public function getDashboardStats()
    {
        return response()->json([
            'status' => true,
            'stats' => [
                'total_doctors' => Doctor::count(),
                'total_hospitals' => Hospital::count(),
                'total_applications' => \App\Models\JobApplication::count(),
                'total_job_requirements' => \App\Models\JobRequirement::count(),
                'total_job_sessions' => \App\Models\JobSession::count(),
                'pending_verifications' => Doctor::where('verification_status', 'pending')->count() + Hospital::where('verification_status', 'pending')->count(),
                'recent_doctors' => Doctor::orderBy('created_at', 'desc')->limit(5)->count(),
                'recent_hospitals' => Hospital::orderBy('created_at', 'desc')->limit(5)->count(),
            ],
        ]);
    }

    /**
     * Get all applications with statuses (applied, approved, rejected)
     */
    public function getAllApplications(Request $request)
    {
        $applications = \App\Models\JobApplication::with([
            'doctor:id,name,email,phone_number,specialization,profile_photo',
            'jobRequirement.hospital:id,name,address,phone_number,email',
            'jobRequirement:id,department,work_type,work_required_date,start_time,end_time,salary_range_min,salary_range_max',
            'jobSession:id,status,check_in_time,check_in_verified,check_out_time,session_date,payment_amount'
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        // Format doctor profile photo URLs
        $baseUrl = $request->getSchemeAndHttpHost();
        $applications->each(function ($application) use ($baseUrl) {
            if ($application->doctor && $application->doctor->profile_photo) {
                $storageUrl = Storage::url($application->doctor->profile_photo);
                $application->doctor->profile_photo_url = str_starts_with($storageUrl, '/')
                    ? $baseUrl . $storageUrl
                    : $storageUrl;
            }
        });

        // Group by status
        $grouped = [
            'applied' => $applications->where('status', 'pending')->values(),
            'approved' => $applications->where('status', 'selected')->values(),
            'rejected' => $applications->where('status', 'rejected')->values(),
            'all' => $applications,
        ];

        return response()->json([
            'status' => true,
            'applications' => $grouped,
            'counts' => [
                'total' => $applications->count(),
                'applied' => $grouped['applied']->count(),
                'approved' => $grouped['approved']->count(),
                'rejected' => $grouped['rejected']->count(),
            ],
        ]);
    }

    /**
     * Get all doctors with their application statuses
     */
    public function getDoctorsWithStatus(Request $request)
    {
        $doctors = Doctor::with([
            'jobApplications' => function ($query) {
                $query->with(['jobRequirement.hospital:id,name']);
            },
            'jobSessions' => function ($query) {
                $query->with(['jobRequirement:id,department']);
            }
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        // Format and add status information
        $doctors = $doctors->map(function ($doctor) use ($request) {
            $doctorData = $this->formatDoctorData($doctor);
            
            // Count applications by status
            $doctorData['applications_count'] = $doctor->jobApplications->count();
            $doctorData['approved_applications'] = $doctor->jobApplications->where('status', 'selected')->count();
            $doctorData['rejected_applications'] = $doctor->jobApplications->where('status', 'rejected')->count();
            $doctorData['pending_applications'] = $doctor->jobApplications->where('status', 'pending')->count();
            
            // Count job sessions
            $doctorData['total_sessions'] = $doctor->jobSessions->count();
            $doctorData['completed_sessions'] = $doctor->jobSessions->where('status', 'completed')->count();
            $doctorData['in_progress_sessions'] = $doctor->jobSessions->where('status', 'in_progress')->count();
            
            // Get rating stats
            $ratingStats = $doctor->getRatingStats();
            $doctorData['average_rating'] = $ratingStats['average_rating'];
            $doctorData['total_ratings'] = $ratingStats['total_ratings'];
            
            return $doctorData;
        });

        return response()->json([
            'status' => true,
            'doctors' => $doctors,
            'total' => $doctors->count(),
        ]);
    }

    /**
     * Get all job sessions
     */
    public function getAllJobSessions(Request $request)
    {
        $sessions = \App\Models\JobSession::with([
            'doctor:id,name,email,phone_number,specialization,profile_photo',
            'jobRequirement.hospital:id,name,email,phone_number',
            'jobRequirement:id,department,work_type,work_required_date',
            'payment:id,amount,status'
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        // Format doctor profile photo URLs
        $baseUrl = $request->getSchemeAndHttpHost();
        $sessions->each(function ($session) use ($baseUrl) {
            if ($session->doctor && $session->doctor->profile_photo) {
                $storageUrl = Storage::url($session->doctor->profile_photo);
                $session->doctor->profile_photo_url = str_starts_with($storageUrl, '/')
                    ? $baseUrl . $storageUrl
                    : $storageUrl;
            }
        });

        // Group by status
        $grouped = [
            'scheduled' => $sessions->where('status', 'scheduled')->values(),
            'in_progress' => $sessions->where('status', 'in_progress')->values(),
            'completed' => $sessions->where('status', 'completed')->values(),
            'cancelled' => $sessions->where('status', 'cancelled')->values(),
            'all' => $sessions,
        ];

        return response()->json([
            'status' => true,
            'sessions' => $grouped,
            'counts' => [
                'total' => $sessions->count(),
                'scheduled' => $grouped['scheduled']->count(),
                'in_progress' => $grouped['in_progress']->count(),
                'completed' => $grouped['completed']->count(),
                'cancelled' => $grouped['cancelled']->count(),
            ],
        ]);
    }

    /**
     * Get all payment history
     */
    public function getPaymentHistory(Request $request)
    {
        $payments = \App\Models\Payment::with([
            'doctor:id,name,email,phone_number',
            'hospital:id,name,email,phone_number',
            'jobSession.jobRequirement:id,department'
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        // Format payment data
        $payments = $payments->map(function ($payment) {
            return [
                'id' => $payment->id,
                'amount' => $payment->amount,
                'status' => $payment->status,
                'escrow_date' => $payment->escrow_date,
                'released_date' => $payment->release_date, // Note: column is release_date
                'doctor' => $payment->doctor ? [
                    'id' => $payment->doctor->id,
                    'name' => $payment->doctor->name,
                    'email' => $payment->doctor->email,
                    'phone_number' => $payment->doctor->phone_number,
                ] : null,
                'hospital' => $payment->hospital ? [
                    'id' => $payment->hospital->id,
                    'name' => $payment->hospital->name,
                    'email' => $payment->hospital->email,
                    'phone_number' => $payment->hospital->phone_number,
                ] : null,
                'job_session' => $payment->jobSession ? [
                    'id' => $payment->jobSession->id,
                    'department' => $payment->jobSession->jobRequirement->department ?? 'N/A',
                    'status' => $payment->jobSession->status,
                ] : null,
                'created_at' => $payment->created_at,
                'updated_at' => $payment->updated_at,
            ];
        });

        // Group by status
        $grouped = [
            'in_escrow' => $payments->where('status', 'in_escrow')->values(),
            'released' => $payments->where('status', 'released')->values(),
            'refunded' => $payments->where('status', 'refunded')->values(),
            'all' => $payments,
        ];

        // Calculate totals
        $totals = [
            'total_amount' => $payments->sum('amount'),
            'escrow_amount' => $grouped['in_escrow']->sum('amount'),
            'released_amount' => $grouped['released']->sum('amount'),
            'refunded_amount' => $grouped['refunded']->sum('amount'),
        ];

        return response()->json([
            'status' => true,
            'payments' => $grouped,
            'counts' => [
                'total' => $payments->count(),
                'in_escrow' => $grouped['in_escrow']->count(),
                'released' => $grouped['released']->count(),
                'refunded' => $grouped['refunded']->count(),
            ],
            'totals' => $totals,
        ]);
    }

    /**
     * Verify doctor account
     */
    public function verifyDoctor(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'notes' => 'nullable|string|max:1000',
        ]);

        $doctor = Doctor::findOrFail($id);
        $admin = $request->user();

        $doctor->update([
            'verification_status' => $validated['status'],
            'verification_notes' => $validated['notes'] ?? null,
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => "Doctor verification {$validated['status']}",
            'doctor' => $this->formatDoctorData($doctor),
        ]);
    }

    /**
     * Verify hospital account
     */
    public function verifyHospital(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'notes' => 'nullable|string|max:1000',
        ]);

        $hospital = Hospital::findOrFail($id);
        $admin = $request->user();

        $hospital->update([
            'verification_status' => $validated['status'],
            'verification_notes' => $validated['notes'] ?? null,
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => "Hospital verification {$validated['status']}",
            'hospital' => $this->formatHospitalData($hospital),
        ]);
    }

    /**
     * Get pending verifications
     */
    public function getPendingVerifications()
    {
        $pendingDoctors = Doctor::where('verification_status', 'pending')
            ->with('verifiedBy')
            ->get()
            ->map(function ($doctor) {
                return $this->formatDoctorData($doctor);
            });

        $pendingHospitals = Hospital::where('verification_status', 'pending')
            ->with('verifiedBy')
            ->get()
            ->map(function ($hospital) {
                return $this->formatHospitalData($hospital);
            });

        return response()->json([
            'status' => true,
            'pending_doctors' => $pendingDoctors,
            'pending_hospitals' => $pendingHospitals,
        ]);
    }

    // ==================== Helper Methods ====================

    /**
     * Handle doctor file uploads with organized folder structure
     */
    private function handleDoctorFileUploads(Request $request, array $data, ?Doctor $doctor = null): array
    {
        $doctorId = $doctor ? $doctor->id : 'new';
        $timestamp = now()->format('Ymd_His');

        // Profile photo
        if ($request->hasFile('profile_photo')) {
            if ($doctor && $doctor->profile_photo) {
                Storage::disk('public')->delete($doctor->profile_photo);
            }
            $file = $request->file('profile_photo');
            $extension = $file->getClientOriginalExtension();
            $filename = "profile_{$doctorId}_{$timestamp}." . $extension;
            $data['profile_photo'] = $file->storeAs("uploads/doctors/{$doctorId}/profile", $filename, 'public');
        }

        // Documents
        $documentFields = ['degree_certificate', 'id_proof', 'medical_registration_certificate'];
        foreach ($documentFields as $field) {
            if ($request->hasFile($field)) {
                if ($doctor && $doctor->$field) {
                    Storage::disk('public')->delete($doctor->$field);
                }
                $file = $request->file($field);
                $extension = $file->getClientOriginalExtension();
                $filename = Str::snake($field) . "_{$doctorId}_{$timestamp}." . $extension;
                $data[$field] = $file->storeAs("uploads/doctors/{$doctorId}/documents", $filename, 'public');
            }
        }

        return $data;
    }

    /**
     * Handle hospital file uploads with organized folder structure
     */
    private function handleHospitalFileUploads(Request $request, array $data, ?Hospital $hospital = null): array
    {
        $hospitalId = $hospital ? $hospital->id : 'new';
        $timestamp = now()->format('Ymd_His');

        // Logo
        if ($request->hasFile('logo_path')) {
            if ($hospital && $hospital->logo_path) {
                Storage::disk('public')->delete($hospital->logo_path);
            }
            $file = $request->file('logo_path');
            $extension = $file->getClientOriginalExtension();
            $filename = "logo_{$hospitalId}_{$timestamp}." . $extension;
            $data['logo_path'] = $file->storeAs("uploads/hospitals/{$hospitalId}/logo", $filename, 'public');
        }

        // License document
        if ($request->hasFile('license_document')) {
            if ($hospital && $hospital->license_document) {
                Storage::disk('public')->delete($hospital->license_document);
            }
            $file = $request->file('license_document');
            $extension = $file->getClientOriginalExtension();
            $filename = "license_{$hospitalId}_{$timestamp}." . $extension;
            $data['license_document'] = $file->storeAs("uploads/hospitals/{$hospitalId}/documents", $filename, 'public');
        }

        return $data;
    }

    /**
     * Delete doctor files
     */
    private function deleteDoctorFiles(Doctor $doctor)
    {
        $files = [
            $doctor->profile_photo,
            $doctor->degree_certificate,
            $doctor->id_proof,
            $doctor->medical_registration_certificate,
        ];

        foreach ($files as $file) {
            if ($file) {
                Storage::disk('public')->delete($file);
            }
        }
    }

    /**
     * Delete hospital files
     */
    private function deleteHospitalFiles(Hospital $hospital)
    {
        $files = [
            $hospital->logo_path,
            $hospital->license_document,
        ];

        foreach ($files as $file) {
            if ($file) {
                Storage::disk('public')->delete($file);
            }
        }
    }

    /**
     * Format doctor data with full URLs
     */
    private function formatDoctorData(Doctor $doctor, bool $includeRelations = false)
    {
        $data = [
            'id' => $doctor->id,
            'name' => $doctor->name,
            'email' => $doctor->email,
            'phone_number' => $doctor->phone_number,
            'current_location' => $doctor->current_location,
            'profile_photo' => $doctor->profile_photo ? Storage::url($doctor->profile_photo) : null,
            'professional_achievements' => $doctor->professional_achievements,
            'medical_council_reg_no' => $doctor->medical_council_reg_no,
            'qualifications' => $doctor->qualifications,
            'specialization' => $doctor->specialization,
            'experience' => $doctor->experience,
            'current_hospital' => $doctor->current_hospital,
            'preferred_work_type' => $doctor->preferred_work_type,
            'preferred_location' => $doctor->preferred_location,
            'degree_certificate' => $doctor->degree_certificate ? Storage::url($doctor->degree_certificate) : null,
            'id_proof' => $doctor->id_proof ? Storage::url($doctor->id_proof) : null,
            'medical_registration_certificate' => $doctor->medical_registration_certificate ? Storage::url($doctor->medical_registration_certificate) : null,
            'created_at' => $doctor->created_at,
            'updated_at' => $doctor->updated_at,
        ];

        if (isset($doctor->job_applications_count)) {
            $data['job_applications_count'] = $doctor->job_applications_count;
        }
        if (isset($doctor->job_sessions_count)) {
            $data['job_sessions_count'] = $doctor->job_sessions_count;
        }
        if (isset($doctor->ratings_count)) {
            $data['ratings_count'] = $doctor->ratings_count;
        }

        if ($includeRelations) {
            $data['job_applications'] = $doctor->jobApplications;
            $data['job_sessions'] = $doctor->jobSessions;
            $data['ratings'] = $doctor->ratings;
        }

        return $data;
    }

    /**
     * Format hospital data with full URLs
     */
    private function formatHospitalData(Hospital $hospital, bool $includeRelations = false)
    {
        $data = [
            'id' => $hospital->id,
            'name' => $hospital->name,
            'email' => $hospital->email,
            'phone_number' => $hospital->phone_number,
            'address' => $hospital->address,
            'logo_path' => $hospital->logo_path ? Storage::url($hospital->logo_path) : null,
            'latitude' => $hospital->latitude,
            'longitude' => $hospital->longitude,
            'license_number' => $hospital->license_number,
            'license_status' => $hospital->license_status,
            'license_verified_at' => $hospital->license_verified_at,
            'license_document' => $hospital->license_document ? Storage::url($hospital->license_document) : null,
            'created_at' => $hospital->created_at,
            'updated_at' => $hospital->updated_at,
        ];

        if (isset($hospital->job_requirements_count)) {
            $data['job_requirements_count'] = $hospital->job_requirements_count;
        }
        if (isset($hospital->job_sessions_count)) {
            $data['job_sessions_count'] = $hospital->job_sessions_count;
        }
        if (isset($hospital->payments_count)) {
            $data['payments_count'] = $hospital->payments_count;
        }

        if ($includeRelations) {
            $data['job_requirements'] = $hospital->jobRequirements;
            $data['job_sessions'] = $hospital->jobSessions;
            $data['payments'] = $hospital->payments;
        }

        return $data;
    }
}

