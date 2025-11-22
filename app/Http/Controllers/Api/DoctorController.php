<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobRequirement;
use App\Models\JobApplication;
use App\Models\JobSession;
use App\Models\Department;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DoctorController extends Controller
{
    /**
     * Get doctor profile
     */
    public function profile(Request $request)
    {
        $doctor = $request->user()->load('department');
        
        // Format profile photo and document URLs to full URLs
        $doctorData = $doctor->toArray();
        
        // Get base URL from request or APP_URL env variable
        $baseUrl = $request->getSchemeAndHttpHost(); // Returns http://192.168.0.145:8000
        
        // Convert relative paths to full URLs
        if ($doctor->profile_photo) {
            $storageUrl = Storage::url($doctor->profile_photo);
            // Ensure it's a full URL (Storage::url might return relative path)
            if (str_starts_with($storageUrl, '/')) {
                $doctorData['profile_photo'] = $baseUrl . $storageUrl;
            } else {
                $doctorData['profile_photo'] = $storageUrl;
            }
        }
        if ($doctor->degree_certificate) {
            $storageUrl = Storage::url($doctor->degree_certificate);
            if (str_starts_with($storageUrl, '/')) {
                $doctorData['degree_certificate'] = $baseUrl . $storageUrl;
            } else {
                $doctorData['degree_certificate'] = $storageUrl;
            }
        }
        if ($doctor->id_proof) {
            $storageUrl = Storage::url($doctor->id_proof);
            if (str_starts_with($storageUrl, '/')) {
                $doctorData['id_proof'] = $baseUrl . $storageUrl;
            } else {
                $doctorData['id_proof'] = $storageUrl;
            }
        }
        if ($doctor->medical_registration_certificate) {
            $storageUrl = Storage::url($doctor->medical_registration_certificate);
            if (str_starts_with($storageUrl, '/')) {
                $doctorData['medical_registration_certificate'] = $baseUrl . $storageUrl;
            } else {
                $doctorData['medical_registration_certificate'] = $storageUrl;
            }
        }
        
        // Calculate average rating from hospital ratings using centralized method
        $ratingStats = $doctor->getRatingStats();
        $doctorData['average_rating'] = $ratingStats['average_rating'];
        $doctorData['total_ratings'] = $ratingStats['total_ratings'];
        
        // Count completed jobs/appointments that are confirmed by hospital
        $completedJobsCount = \App\Models\JobSession::where('doctor_id', $doctor->id)
            ->where('status', 'completed')
            ->where('hospital_confirmed', true)
            ->count();
        $doctorData['completed_jobs_count'] = $completedJobsCount;
        
        return response()->json([
            'doctor' => $doctorData,
        ]);
    }

    /**
     * Update doctor profile
     */
    public function updateProfile(Request $request)
    {
        try {
            $doctor = $request->user();

            // Build validation rules - only validate files if they're actually being uploaded
            $rules = [
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|string|email|max:255|unique:doctors,email,' . $doctor->id,
                'phone_number' => 'nullable|string|max:20',
                'current_location' => 'nullable|string|max:255',
                'professional_achievements' => 'nullable|string',
                'medical_council_reg_no' => 'nullable|string|max:255',
                'qualifications' => 'nullable|string|max:255',
                'specialization' => 'nullable|string|max:255', // Keep for backward compatibility
                'department_id' => 'nullable|exists:departments,id', // New: Department selection
                'experience' => 'nullable|string|max:255',
                'current_hospital' => 'nullable|string|max:255',
                'preferred_work_type' => 'nullable|string|max:255',
                'preferred_location' => 'nullable|string|max:255',
            ];

            // Only validate file fields if they're actually files (not URLs/strings)
            if ($request->hasFile('profile_photo')) {
                $rules['profile_photo'] = 'sometimes|nullable|image|mimes:jpeg,png,jpg,webp|max:5120';
            }
            
            $messages = [
                'profile_photo.max' => 'Profile photo must not be larger than 5MB. Please compress your image and try again.',
                'profile_photo.image' => 'Profile photo must be an image file (jpeg, png, jpg, or webp).',
            ];
            if ($request->hasFile('degree_certificate')) {
                $rules['degree_certificate'] = 'sometimes|nullable|file|mimes:pdf,jpg,png,jpeg|max:4096';
            }
            if ($request->hasFile('id_proof')) {
                $rules['id_proof'] = 'sometimes|nullable|file|mimes:pdf,jpg,png,jpeg|max:4096';
            }
            if ($request->hasFile('medical_registration_certificate')) {
                $rules['medical_registration_certificate'] = 'sometimes|nullable|file|mimes:pdf,jpg,png,jpeg|max:4096';
            }

            $validated = $request->validate($rules, $messages ?? []);

            // Prepare update data - exclude files first
            $updateData = $validated;
            unset($updateData['profile_photo']);
            unset($updateData['degree_certificate']);
            unset($updateData['id_proof']);
            unset($updateData['medical_registration_certificate']);

            // Handle file uploads with organized folder structure
            $doctorId = $doctor->id;
            $timestamp = now()->format('Ymd_His');
            
            // Handle profile photo upload
            if ($request->hasFile('profile_photo')) {
                // Delete old profile photo if exists
                if ($doctor->profile_photo) {
                    Storage::disk('public')->delete($doctor->profile_photo);
                }
                $file = $request->file('profile_photo');
                $extension = $file->getClientOriginalExtension();
                $filename = "profile_{$doctorId}_{$timestamp}." . $extension;
                // Store file path in database
                $filePath = $file->storeAs("uploads/doctors/{$doctorId}/profile", $filename, 'public');
                $updateData['profile_photo'] = $filePath; // Store relative path in database
            }

            // Handle document uploads
            foreach (['degree_certificate', 'id_proof', 'medical_registration_certificate'] as $fileField) {
                if ($request->hasFile($fileField)) {
                    // Delete old document if exists
                    if ($doctor->$fileField) {
                        Storage::disk('public')->delete($doctor->$fileField);
                    }
                    $file = $request->file($fileField);
                    $extension = $file->getClientOriginalExtension();
                    $filename = Str::snake($fileField) . "_{$doctorId}_{$timestamp}." . $extension;
                    // Store file path in database
                    $filePath = $file->storeAs("uploads/doctors/{$doctorId}/documents", $filename, 'public');
                    $updateData[$fileField] = $filePath; // Store relative path in database
                }
            }

            // Update doctor with all data (including file paths)
            $doctor->update($updateData);

        // Format the updated doctor data with full URLs for response
        $updatedDoctor = $doctor->fresh();
        $doctorData = $updatedDoctor->toArray();
        
        // Get base URL from request
        $baseUrl = $request->getSchemeAndHttpHost();
        
        // Convert relative paths to full URLs for API response
        if ($updatedDoctor->profile_photo) {
            $storageUrl = Storage::url($updatedDoctor->profile_photo);
            $doctorData['profile_photo'] = str_starts_with($storageUrl, '/') 
                ? $baseUrl . $storageUrl 
                : $storageUrl;
        }
        if ($updatedDoctor->degree_certificate) {
            $storageUrl = Storage::url($updatedDoctor->degree_certificate);
            $doctorData['degree_certificate'] = str_starts_with($storageUrl, '/') 
                ? $baseUrl . $storageUrl 
                : $storageUrl;
        }
        if ($updatedDoctor->id_proof) {
            $storageUrl = Storage::url($updatedDoctor->id_proof);
            $doctorData['id_proof'] = str_starts_with($storageUrl, '/') 
                ? $baseUrl . $storageUrl 
                : $storageUrl;
        }
        if ($updatedDoctor->medical_registration_certificate) {
            $storageUrl = Storage::url($updatedDoctor->medical_registration_certificate);
            $doctorData['medical_registration_certificate'] = str_starts_with($storageUrl, '/') 
                ? $baseUrl . $storageUrl 
                : $storageUrl;
        }

        // Calculate average rating from hospital ratings using centralized method
        $ratingStats = $updatedDoctor->getRatingStats();
        $doctorData['average_rating'] = $ratingStats['average_rating'];
        $doctorData['total_ratings'] = $ratingStats['total_ratings'];
        
        // Count completed jobs/appointments that are confirmed by hospital
        $completedJobsCount = \App\Models\JobSession::where('doctor_id', $updatedDoctor->id)
            ->where('status', 'completed')
            ->where('hospital_confirmed', true)
            ->count();
        $doctorData['completed_jobs_count'] = $completedJobsCount;

            return response()->json([
                'message' => 'Profile updated successfully',
                'doctor' => $doctorData,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Profile update validation error: ' . json_encode($e->errors()));
            return response()->json([
                'message' => 'Validation failed: ' . implode(', ', array_map(function($errors) {
                    return implode(', ', $errors);
                }, $e->errors())),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Profile update error: ' . $e->getMessage());
            Log::error('Profile update error trace: ' . $e->getTraceAsString());
            return response()->json([
                'message' => 'Failed to update profile: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Apply to a job requirement
     */
    public function applyToJob(Request $request)
    {
        try {
            $doctor = $request->user()->load('department');

            // Check if doctor is verified
            if (!$doctor->isVerified()) {
                $statusMessage = $doctor->isPendingVerification() 
                    ? 'Your account is pending verification. Please wait for admin approval before applying to jobs.'
                    : 'Your account verification has been rejected. Please contact admin for more information.';
                
                return response()->json([
                    'message' => $statusMessage,
                    'verification_status' => $doctor->verification_status,
                ], 403);
            }

            $validated = $request->validate([
                'job_requirement_id' => 'required|exists:job_requirements,id',
                'cover_letter' => 'nullable|string|max:2000',
                'proposed_rate' => 'nullable|numeric|min:0',
                'available_date' => 'nullable|date',
            ]);

            // Check if job requirement exists and is active, load department relationship
            $requirement = JobRequirement::where('id', $validated['job_requirement_id'])
                ->where('is_active', true)
                ->with('departmentRelation')
                ->firstOrFail();

            // Check if doctor has a department assigned
            if (!$doctor->department_id) {
                return response()->json([
                    'message' => 'Please update your profile with a department/specialization before applying to jobs.',
                ], 400);
            }

            // Check if doctor's department matches job requirement's department
            if ($requirement->department_id && $doctor->department_id && $doctor->department_id !== $requirement->department_id) {
                $doctorDept = $doctor->department ? $doctor->department->name : 'your department';
                $jobDept = $requirement->departmentRelation ? $requirement->departmentRelation->name : ($requirement->department ?? 'Unknown');
                
                return response()->json([
                    'message' => "Department mismatch: This job is for {$jobDept}, but your department is {$doctorDept}. You can only apply to jobs in your department.",
                    'doctor_department' => $doctorDept,
                    'job_department' => $jobDept,
                ], 400);
            }

            // Check if doctor has already applied
            $existingApplication = JobApplication::where('job_requirement_id', $validated['job_requirement_id'])
                ->where('doctor_id', $doctor->id)
                ->first();

            if ($existingApplication) {
                return response()->json([
                    'message' => 'You have already applied to this job requirement',
                    'application' => $existingApplication,
                ], 400);
            }

            // Create application
            $application = JobApplication::create([
                'job_requirement_id' => $validated['job_requirement_id'],
                'doctor_id' => $doctor->id,
                'status' => 'pending',
                'cover_letter' => $validated['cover_letter'] ?? null,
                'proposed_rate' => $validated['proposed_rate'] ?? null,
                'available_date' => $validated['available_date'] ?? null,
            ]);

            // Load requirement with hospital
            $application->load(['jobRequirement.hospital']);

            // Notify hospital about new application
            $hospital = $requirement->hospital;
            if ($hospital) {
                \App\Models\Notification::create([
                    'user_type' => 'hospital',
                    'user_id' => $hospital->id,
                    'type' => 'new_application',
                    'title' => 'New Application Received',
                    'message' => "{$doctor->name} applied for {$requirement->department} position",
                    'data' => [
                        'job_requirement_id' => $requirement->id,
                        'job_application_id' => $application->id,
                        'doctor_id' => $doctor->id,
                        'doctor_name' => $doctor->name,
                        'department' => $requirement->department,
                    ],
                    'sender_type' => 'doctor',
                    'sender_id' => $doctor->id,
                ]);
            }

            return response()->json([
                'message' => 'Application submitted successfully',
                'application' => $application,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Job application error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to submit application: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get doctor's applications
     */
    public function getMyApplications(Request $request)
    {
        try {
            $doctor = $request->user();

            $applications = JobApplication::where('doctor_id', $doctor->id)
                ->with(['jobRequirement.hospital:id,name,address,latitude,longitude,logo_path,phone_number'])
                ->orderBy('created_at', 'desc')
                ->get();

            // Get base URL for image URLs
            $baseUrl = $request->getSchemeAndHttpHost();

            // Load job sessions separately and attach to applications
            // Match by both job_requirement_id AND doctor_id to ensure correct session
            $jobSessions = JobSession::whereIn('job_requirement_id', $applications->pluck('job_requirement_id'))
                ->where('doctor_id', $doctor->id)
                ->get();

            // Attach job sessions to applications and format hospital logo URL
            $applications->each(function ($application) use ($jobSessions, $baseUrl) {
                // Get session by job_requirement_id and doctor_id to ensure correct match
                $session = $jobSessions->first(function ($session) use ($application) {
                    return $session->job_requirement_id == $application->job_requirement_id 
                        && $session->doctor_id == $application->doctor_id;
                });
                $application->job_session = $session;
                
                // Format hospital logo URL if exists
                if ($application->jobRequirement && 
                    $application->jobRequirement->hospital && 
                    $application->jobRequirement->hospital->logo_path) {
                    $storageUrl = Storage::url($application->jobRequirement->hospital->logo_path);
                    $application->jobRequirement->hospital->logo_url = str_starts_with($storageUrl, '/')
                        ? $baseUrl . $storageUrl
                        : $storageUrl;
                } else if ($application->jobRequirement && $application->jobRequirement->hospital) {
                    $application->jobRequirement->hospital->logo_url = null;
                }
            });

            return response()->json([
                'applications' => $applications,
            ]);
        } catch (\Exception $e) {
            Log::error('Get applications error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get applications: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get doctor notifications
     */
    public function getNotifications(Request $request)
    {
        try {
            $doctor = $request->user();

            $notifications = \App\Models\Notification::where('user_type', 'doctor')
                ->where('user_id', $doctor->id)
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            return response()->json([
                'notifications' => $notifications->items(),
                'total' => $notifications->total(),
                'current_page' => $notifications->currentPage(),
                'last_page' => $notifications->lastPage(),
            ]);
        } catch (\Exception $e) {
            Log::error('Get notifications error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get notifications: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get unread notifications count
     */
    public function getUnreadNotificationsCount(Request $request)
    {
        try {
            $doctor = $request->user();

            $count = \App\Models\Notification::where('user_type', 'doctor')
                ->where('user_id', $doctor->id)
                ->where('is_read', false)
                ->count();

            return response()->json([
                'unread_count' => $count,
            ]);
        } catch (\Exception $e) {
            Log::error('Get unread count error: ' . $e->getMessage());
            return response()->json([
                'unread_count' => 0,
            ]);
        }
    }

    /**
     * Mark notification as read
     */
    public function markNotificationAsRead(Request $request, $id)
    {
        try {
            $doctor = $request->user();

            $notification = \App\Models\Notification::where('id', $id)
                ->where('user_type', 'doctor')
                ->where('user_id', $doctor->id)
                ->firstOrFail();

            $notification->markAsRead();

            return response()->json([
                'message' => 'Notification marked as read',
                'notification' => $notification,
            ]);
        } catch (\Exception $e) {
            Log::error('Mark notification as read error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to mark notification as read: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markAllNotificationsAsRead(Request $request)
    {
        try {
            $doctor = $request->user();

            \App\Models\Notification::where('user_type', 'doctor')
                ->where('user_id', $doctor->id)
                ->where('is_read', false)
                ->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);

            return response()->json([
                'message' => 'All notifications marked as read',
            ]);
        } catch (\Exception $e) {
            Log::error('Mark all notifications as read error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to mark all notifications as read: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get job requirements with application status
     */
    public function getJobRequirementsWithStatus(Request $request)
    {
        try {
            $doctor = $request->user()->load('department');

            // Filter by doctor's department if they have one assigned
            $query = JobRequirement::where('is_active', true)
                ->with('hospital:id,name,address,latitude,longitude,logo_path')
                ->with(['applications' => function ($query) use ($doctor) {
                    $query->where('doctor_id', $doctor->id);
                }]);

            // Load department relation
            $query->with('departmentRelation:id,name');

            // Only show jobs matching doctor's department
            // If doctor has no department_id, show all jobs (but they should set their department)
            if ($doctor->department_id) {
                $query->where('department_id', $doctor->department_id);
            }
            // If no department_id, show all active jobs (doctor should set department in profile)

            $requirements = $query->orderBy('created_at', 'desc')->get();

            // Get base URL for image URLs
            $baseUrl = $request->getSchemeAndHttpHost();

            // Add application status to each requirement and format hospital logo URL
            $requirements->transform(function ($requirement) use ($doctor, $baseUrl) {
                $application = $requirement->applications->first();
                $requirement->has_applied = $application ? true : false;
                $requirement->application_status = $application ? $application->status : null;
                $requirement->application = $application;
                
                // Add department name from relation or fallback to department field
                if ($requirement->departmentRelation) {
                    $requirement->department = $requirement->departmentRelation->name;
                } elseif (!$requirement->department) {
                    $requirement->department = 'General';
                }
                
                // Format hospital logo URL if exists
                if ($requirement->hospital && $requirement->hospital->logo_path) {
                    $storageUrl = Storage::url($requirement->hospital->logo_path);
                    $requirement->hospital->logo_url = str_starts_with($storageUrl, '/')
                        ? $baseUrl . $storageUrl
                        : $storageUrl;
                } else {
                    $requirement->hospital->logo_url = null;
                }
                
                // Clean up the applications collection
                unset($requirement->applications);
                return $requirement;
            });

            Log::info('Job requirements loaded', [
                'doctor_id' => $doctor->id,
                'doctor_department_id' => $doctor->department_id,
                'requirements_count' => $requirements->count(),
            ]);

            return response()->json([
                'requirements' => $requirements,
            ]);
        } catch (\Exception $e) {
            Log::error('Get job requirements with status error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'message' => 'Failed to get job requirements: ' . $e->getMessage(),
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get doctor's job sessions
     */
    public function getMyJobSessions(Request $request)
    {
        try {
            $doctor = $request->user();

            $sessions = JobSession::where('doctor_id', $doctor->id)
                ->with([
                    'jobRequirement.hospital:id,name,address,latitude,longitude,logo_path,phone_number',
                    'payments',
                    'ratings',
                    'attendance'
                ])
                ->orderBy('session_date', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();

            // Format hospital logo URLs
            $baseUrl = $request->getSchemeAndHttpHost();
            $sessions->each(function ($session) use ($baseUrl) {
                if ($session->jobRequirement && 
                    $session->jobRequirement->hospital && 
                    $session->jobRequirement->hospital->logo_path) {
                    $storageUrl = Storage::url($session->jobRequirement->hospital->logo_path);
                    $session->jobRequirement->hospital->logo_url = str_starts_with($storageUrl, '/')
                        ? $baseUrl . $storageUrl
                        : $storageUrl;
                }
            });

            return response()->json([
                'sessions' => $sessions,
            ]);
        } catch (\Exception $e) {
            Log::error('Get job sessions error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get job sessions: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get single session by ID
     */
    public function getSession(Request $request, $sessionId)
    {
        try {
            $doctor = $request->user();

            $session = JobSession::where('id', $sessionId)
                ->where('doctor_id', $doctor->id)
                ->with(['jobRequirement.hospital:id,name,address,latitude,longitude,logo_path,phone_number', 'payments', 'ratings'])
                ->first();

            if (!$session) {
                Log::warning('Session not found', [
                    'session_id' => $sessionId,
                    'doctor_id' => $doctor->id,
                ]);
                return response()->json([
                    'message' => 'Job session not found or you do not have access to this session.',
                ], 404);
            }

            // Format hospital logo URL
            $baseUrl = $request->getSchemeAndHttpHost();
            if ($session->jobRequirement && 
                $session->jobRequirement->hospital && 
                $session->jobRequirement->hospital->logo_path) {
                $storageUrl = Storage::url($session->jobRequirement->hospital->logo_path);
                $session->jobRequirement->hospital->logo_url = str_starts_with($storageUrl, '/')
                    ? $baseUrl . $storageUrl
                    : $storageUrl;
            }

            return response()->json([
                'session' => $session,
            ]);
        } catch (\Exception $e) {
            Log::error('Get session error: ' . $e->getMessage(), [
                'session_id' => $sessionId,
                'doctor_id' => $request->user()->id ?? null,
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Failed to get session: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update doctor's current location (for live tracking)
     */
    public function updateLocation(Request $request)
    {
        try {
            $doctor = $request->user();

            $validated = $request->validate([
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'job_session_id' => 'nullable|exists:job_sessions,id',
            ]);

            // Update doctor's current location
            $doctor->update([
                'current_latitude' => $validated['latitude'],
                'current_longitude' => $validated['longitude'],
                'location_updated_at' => now(),
            ]);

            // If session ID provided, also update session location
            if (isset($validated['job_session_id'])) {
                $session = JobSession::where('id', $validated['job_session_id'])
                    ->where('doctor_id', $doctor->id)
                    ->first();
                
                if ($session) {
                    $session->update([
                        'current_latitude' => $validated['latitude'],
                        'current_longitude' => $validated['longitude'],
                        'location_updated_at' => now(),
                    ]);
                }
            }

            return response()->json([
                'message' => 'Location updated successfully',
                'location' => [
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Update location error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to update location: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check in for approved application
     */
    public function checkIn(Request $request)
    {
        try {
            $doctor = $request->user();

            $validated = $request->validate([
                'job_session_id' => 'required|exists:job_sessions,id',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
            ]);

            $session = JobSession::where('id', $validated['job_session_id'])
                ->where('doctor_id', $doctor->id)
                ->whereIn('status', ['scheduled', 'in_progress']) // Allow check-in for scheduled or in_progress sessions
                ->first();
            
            if (!$session) {
                Log::warning('Check-in session not found', [
                    'job_session_id' => $validated['job_session_id'],
                    'doctor_id' => $doctor->id,
                ]);
                return response()->json([
                    'message' => 'Job session not found or not available for check-in. Please ensure the session exists and is in scheduled or in-progress status.',
                ], 404);
            }

            // Check if already checked in
            if ($session->check_in_time) {
                return response()->json([
                    'message' => 'You have already checked in for this session',
                    'check_in_time' => $session->check_in_time,
                ], 400);
            }

            // Check if session is approved
            if (!$session->approved_at) {
                return response()->json([
                    'message' => 'Session approval time not found',
                ], 400);
            }

            // Load hospital location for verification
            $session->load('jobRequirement.hospital');
            $hospital = $session->jobRequirement->hospital;
            $requirement = $session->jobRequirement;
            
            // Use job requirement coordinates if hospital coordinates aren't available
            $hospitalLat = $hospital->latitude ?? $requirement->latitude;
            $hospitalLng = $hospital->longitude ?? $requirement->longitude;
            
            if (!$hospitalLat || !$hospitalLng) {
                return response()->json([
                    'message' => 'Hospital location coordinates are not set. Please contact the hospital to set their location.',
                ], 400);
            }
            
            // Verify location (within 100 meters / 0.1 km of hospital)
            $distance = $this->calculateDistance(
                $validated['latitude'],
                $validated['longitude'],
                $hospitalLat,
                $hospitalLng
            );

            $isWithinRange = $distance <= 0.1; // 100 meters

            // Only allow check-in if within 100 meters
            if (!$isWithinRange) {
                return response()->json([
                    'message' => 'Check-in failed. You must be within 100 meters of the hospital location. Current distance: ' . round($distance * 1000, 0) . ' meters.',
                    'distance_km' => round($distance, 2),
                    'distance_meters' => round($distance * 1000, 0),
                    'is_within_range' => false,
                ], 400);
            }

            // Update check-in - only if within range
            $session->update([
                'check_in_time' => now(),
                'check_in_latitude' => $validated['latitude'],
                'check_in_longitude' => $validated['longitude'],
                'check_in_verified' => true,
                'status' => 'in_progress',
            ]);

            // Reload session to get fresh data
            $session->refresh();
            
            return response()->json([
                'message' => 'Check-in confirmed! You are within 100 meters of the hospital location.',
                'check_in_time' => $session->check_in_time,
                'distance_km' => round($distance, 2),
                'distance_meters' => round($distance * 1000, 0),
                'is_within_range' => true,
                'check_in_verified' => true,
                'session_id' => $session->id, // Include session ID for navigation
                'session' => $session->load(['jobRequirement.hospital']), // Include session data
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Check-in error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to check in: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Calculate distance between two coordinates in kilometers (Haversine formula)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Radius of the earth in km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        return $distance;
    }

    /**
     * Complete job session (stop timer and mark as completed)
     */
    public function completeSession(Request $request, $sessionId)
    {
        try {
            $doctor = $request->user();

            $validated = $request->validate([
                'duration_seconds' => 'nullable|integer|min:0', // Optional: frontend can send exact duration
            ]);

            $session = JobSession::where('id', $sessionId)
                ->where('doctor_id', $doctor->id)
                ->where('status', 'in_progress')
                ->first();
            
            if (!$session) {
                Log::warning('Complete session not found', [
                    'session_id' => $sessionId,
                    'doctor_id' => $doctor->id,
                ]);
                return response()->json([
                    'message' => 'Job session not found or is not in progress. Please ensure the session exists and is currently in progress.',
                ], 404);
            }

            // Check if already checked in
            if (!$session->check_in_time) {
                return response()->json([
                    'message' => 'You must check in before completing the session',
                ], 400);
            }

            // Calculate work duration - use provided duration_seconds if available, otherwise calculate
            $endTime = now();
            $durationSeconds = 0;
            
            if (isset($validated['duration_seconds']) && $validated['duration_seconds'] > 0) {
                // Use provided duration from frontend timer
                $durationSeconds = $validated['duration_seconds'];
            } else {
                // Calculate from check-in time
                $checkInTime = new \DateTime($session->check_in_time);
                $diff = $checkInTime->diff($endTime);
                $durationSeconds = ($diff->days * 24 * 60 * 60) + ($diff->h * 60 * 60) + ($diff->i * 60) + $diff->s;
            }
            
            $durationMinutes = round($durationSeconds / 60, 2);

            // Update session status with duration
            $session->update([
                'status' => 'completed',
                'end_time' => $endTime,
                'doctor_confirmed' => true,
                'work_duration_minutes' => $durationMinutes, // Store duration if column exists
            ]);

            // Load hospital for notification
            $session->load('jobRequirement.hospital');
            $hospital = $session->jobRequirement->hospital;

            // Notify hospital that work is completed
            if ($hospital) {
                \App\Models\Notification::create([
                    'user_type' => 'hospital',
                    'user_id' => $hospital->id,
                    'type' => 'work_completed',
                    'title' => 'Work Completed',
                    'message' => "Dr. {$doctor->name} has completed the work for {$session->jobRequirement->department}. Please review and approve.",
                    'data' => [
                        'job_session_id' => $session->id,
                        'doctor_id' => $doctor->id,
                        'doctor_name' => $doctor->name,
                        'department' => $session->jobRequirement->department,
                        'duration_minutes' => $durationMinutes,
                    ],
                    'sender_type' => 'doctor',
                    'sender_id' => $doctor->id,
                ]);
            }

            return response()->json([
                'message' => 'Work session completed successfully',
                'session' => $session->fresh(['jobRequirement.hospital']),
                'duration_minutes' => $durationMinutes,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Complete session error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to complete session: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get approved applications that need check-in
     */
    public function getApprovedApplications(Request $request)
    {
        try {
            $doctor = $request->user();

            $applications = JobApplication::where('doctor_id', $doctor->id)
                ->where('status', 'selected')
                ->with(['jobRequirement.hospital:id,name,address,latitude,longitude,logo_path,phone_number'])
                ->orderBy('created_at', 'desc')
                ->get();

            $baseUrl = $request->getSchemeAndHttpHost();

            // Load job sessions and calculate check-in status
            $jobSessions = JobSession::whereIn('job_requirement_id', $applications->pluck('job_requirement_id'))
                ->where('doctor_id', $doctor->id)
                ->get()
                ->keyBy('job_requirement_id');

            $applications->each(function ($application) use ($jobSessions, $baseUrl) {
                $session = $jobSessions->get($application->job_requirement_id);
                $application->job_session = $session;

                // Check if check-in is needed (no time restriction)
                if ($session && $session->approved_at && !$session->check_in_time) {
                    $application->check_in_minutes_remaining = null;
                    $application->check_in_expired = false;
                } else {
                    $application->check_in_minutes_remaining = null;
                    $application->check_in_expired = false;
                }

                // Format hospital logo URL
                if ($application->jobRequirement && 
                    $application->jobRequirement->hospital && 
                    $application->jobRequirement->hospital->logo_path) {
                    $storageUrl = Storage::url($application->jobRequirement->hospital->logo_path);
                    $application->jobRequirement->hospital->logo_url = str_starts_with($storageUrl, '/')
                        ? $baseUrl . $storageUrl
                        : $storageUrl;
                } else if ($application->jobRequirement && $application->jobRequirement->hospital) {
                    $application->jobRequirement->hospital->logo_url = null;
                }
            });

            return response()->json([
                'applications' => $applications,
            ]);
        } catch (\Exception $e) {
            Log::error('Get approved applications error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get approved applications: ' . $e->getMessage(),
            ], 500);
        }
    }
}
