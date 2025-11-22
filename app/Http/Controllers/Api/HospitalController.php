<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobRequirement;
use App\Models\JobApplication;
use App\Models\JobSession;
use App\Models\Payment;
use App\Models\Rating;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class HospitalController extends Controller
{
    /**
     * Get all job requirements posted by the authenticated hospital
     */
    public function myRequirements(Request $request)
    {
        $hospital = $request->user();
        $requirements = JobRequirement::where('hospital_id', $hospital->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'requirements' => $requirements,
        ]);
    }

    /**
     * Create a new job requirement
     */
    public function createRequirement(Request $request)
    {
        try {
            // Get authenticated user - should be Hospital model
            $user = $request->user();
            
            // Debug: Log user info
            Log::info('Creating requirement - User info:', [
                'user_id' => $user->id ?? 'NULL',
                'user_email' => $user->email ?? 'NULL',
                'user_type' => get_class($user),
                'user_table' => $user->getTable() ?? 'NULL',
            ]);

            // Verify it's a Hospital model
            if (!$user || !($user instanceof \App\Models\Hospital)) {
                Log::error('Invalid user type for hospital requirement:', [
                    'user_type' => $user ? get_class($user) : 'NULL',
                    'expected' => 'App\Models\Hospital',
                ]);
                return response()->json([
                    'message' => 'Invalid authentication. Hospital token required.',
                    'error' => 'User is not a Hospital instance',
                ], 401);
            }

            $hospital = $user;
            
            // Verify hospital exists in database
            $hospitalExists = \App\Models\Hospital::where('id', $hospital->id)->exists();
            if (!$hospitalExists) {
                Log::error('Hospital ID does not exist in database:', ['hospital_id' => $hospital->id]);
                return response()->json([
                    'message' => 'Hospital not found in database',
                ], 404);
            }

            // Check if hospital is verified
            if (!$hospital->isVerified()) {
                $statusMessage = $hospital->isPendingVerification() 
                    ? 'Your account is pending verification. Please wait for admin approval before posting job requirements.'
                    : 'Your account verification has been rejected. Please contact admin for more information.';
                
                return response()->json([
                    'message' => $statusMessage,
                    'verification_status' => $hospital->verification_status,
                ], 403);
            }

            $validated = $request->validate([
                'department' => 'nullable|string|max:255', // Keep for backward compatibility
                'department_id' => 'required|exists:departments,id', // New: Department selection
                'work_type' => 'required|in:full-time,part-time,locum,contract',
                'required_sessions' => 'required|integer|min:1',
                'work_required_date' => 'required|date|after_or_equal:today',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i|after:start_time',
                'duration_hours' => 'required|numeric|min:0.5|max:24', // Allow decimals (0.5, 1.5, etc.)
                'description' => 'nullable|string',
                'location_name' => 'nullable|string|max:255',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'address' => 'nullable|string',
                'salary_range_min' => 'nullable|numeric|min:0',
                'salary_range_max' => 'nullable|numeric|min:0',
            ]);

            $validated['hospital_id'] = (int) $hospital->id;
            $validated['is_active'] = true;

            // Ensure required_sessions is integer
            $validated['required_sessions'] = (int) $validated['required_sessions'];
            
            // Ensure duration_hours is numeric (can be decimal)
            $validated['duration_hours'] = (float) $validated['duration_hours'];
            
            // Set department name from department_id if not provided
            if (isset($validated['department_id']) && !isset($validated['department'])) {
                $department = \App\Models\Department::find($validated['department_id']);
                if ($department) {
                    $validated['department'] = $department->name;
                } else {
                    Log::warning('Department not found for department_id: ' . $validated['department_id']);
                    // Still allow creation, but use a default
                    $validated['department'] = 'General';
                }
            }

            // Log the data being inserted
            Log::info('Job requirement data before insert:', $validated);
            
            // Verify hospital_id exists before inserting
            $hospitalCheck = \App\Models\Hospital::find($validated['hospital_id']);
            if (!$hospitalCheck) {
                Log::error('Hospital not found:', ['hospital_id' => $validated['hospital_id']]);
                return response()->json([
                    'message' => 'Hospital not found. Please login again.',
                ], 404);
            }

            $requirement = JobRequirement::create($validated);
            
            Log::info('Job requirement created successfully:', ['requirement_id' => $requirement->id]);

            // Notify only doctors in the same department about new job posting
            $departmentId = $validated['department_id'];
            $department = \App\Models\Department::find($departmentId);
            $departmentName = $department ? $department->name : ($validated['department'] ?? 'Unknown');
            
            // Get only doctors with matching department_id
            $doctors = \App\Models\Doctor::where('department_id', $departmentId)
                ->where('verification_status', 'approved') // Only notify verified doctors
                ->get();
            
            foreach ($doctors as $doctor) {
                \App\Models\Notification::create([
                    'user_type' => 'doctor',
                    'user_id' => $doctor->id,
                    'type' => 'new_job_posting',
                    'title' => 'New Job Opportunity',
                    'message' => "New {$departmentName} position available at {$hospital->name}",
                    'data' => [
                        'job_requirement_id' => $requirement->id,
                        'hospital_id' => $hospital->id,
                        'hospital_name' => $hospital->name,
                        'department' => $departmentName,
                        'department_id' => $departmentId,
                        'work_type' => $validated['work_type'],
                    ],
                    'sender_type' => 'hospital',
                    'sender_id' => $hospital->id,
                ]);
            }

            return response()->json([
                'message' => 'Job requirement posted successfully',
                'requirement' => $requirement->load('hospital'),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (QueryException $e) {
            // Handle database errors (foreign key, constraint violations, etc.)
            Log::error('Database error creating job requirement:', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'sql_state' => $e->errorInfo[0] ?? 'N/A',
            ]);
            
            $errorMessage = 'Failed to create job requirement';
            if (str_contains($e->getMessage(), 'foreign key constraint') || str_contains($e->getMessage(), '23000')) {
                $errorMessage = 'Hospital not found. Please login again.';
            } elseif (str_contains($e->getMessage(), 'Duplicate entry')) {
                $errorMessage = 'This requirement already exists.';
            }
            
            return response()->json([
                'message' => $errorMessage,
                'error' => 'Database constraint violation',
            ], 500);
        } catch (\Exception $e) {
            Log::error('Job requirement creation error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'message' => 'Failed to create job requirement: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a job requirement
     */
    public function updateRequirement(Request $request, $id)
    {
        try {
            $hospital = $request->user();
            $requirement = JobRequirement::where('id', $id)
                ->where('hospital_id', $hospital->id)
                ->firstOrFail();

            $validated = $request->validate([
                'department' => 'sometimes|string|max:255',
                'work_type' => 'sometimes|in:full-time,part-time,locum,contract',
                'required_sessions' => 'sometimes|integer|min:1',
                'description' => 'nullable|string',
                'location_name' => 'nullable|string|max:255',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'address' => 'nullable|string',
                'salary_range_min' => 'nullable|numeric|min:0',
                'salary_range_max' => 'nullable|numeric|min:0',
                'is_active' => 'sometimes|boolean',
            ]);

            $requirement->update($validated);

            return response()->json([
                'message' => 'Job requirement updated successfully',
                'requirement' => $requirement->load('hospital'),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Job requirement not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Job requirement update error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to update job requirement: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a job requirement
     */
    public function deleteRequirement(Request $request, $id)
    {
        try {
            $hospital = $request->user();
            $requirement = JobRequirement::where('id', $id)
                ->where('hospital_id', $hospital->id)
                ->firstOrFail();

            $requirement->delete();

            return response()->json([
                'message' => 'Job requirement deleted successfully',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Job requirement not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Job requirement delete error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to delete job requirement: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get applications for a specific job requirement
     */
    public function getApplications(Request $request, $requirementId)
    {
        try {
            $hospital = $request->user();
            
            $requirement = JobRequirement::where('id', $requirementId)
                ->where('hospital_id', $hospital->id)
                ->firstOrFail();

            $applications = JobApplication::where('job_requirement_id', $requirementId)
                ->with(['doctor' => function ($query) {
                    $query->withCount('ratings');
                }])
                ->get();

            // Calculate average rating for each doctor using centralized method
            $applications->map(function ($application) {
                $doctor = $application->doctor;
                if ($doctor) {
                    $ratingStats = $doctor->getRatingStats();
                    $doctor->average_rating = $ratingStats['average_rating'];
                    $doctor->total_ratings = $ratingStats['total_ratings'];
                }
                return $application;
            });

            return response()->json([
                'applications' => $applications,
                'requirement' => $requirement,
            ]);
        } catch (\Exception $e) {
            Log::error('Get applications error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get applications: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Accept or reject an application
     */
    public function updateApplicationStatus(Request $request, $applicationId)
    {
        try {
            $hospital = $request->user();
            
            Log::info('Update application status request', [
                'application_id' => $applicationId,
                'hospital_id' => $hospital->id,
                'request_data' => $request->all(),
            ]);

            $validated = $request->validate([
                'status' => 'required|in:selected,rejected',
            ]);

            $application = JobApplication::where('id', $applicationId)
                ->with('jobRequirement')
                ->firstOrFail();

            Log::info('Application found', [
                'application_id' => $application->id,
                'current_status' => $application->status,
                'requirement_hospital_id' => $application->jobRequirement->hospital_id,
            ]);

            // Verify the job requirement belongs to this hospital
            if ($application->jobRequirement->hospital_id != $hospital->id) {
                Log::warning('Unauthorized application status update attempt', [
                    'application_id' => $applicationId,
                    'hospital_id' => $hospital->id,
                    'requirement_hospital_id' => $application->jobRequirement->hospital_id,
                ]);
                return response()->json([
                    'message' => 'Unauthorized - This application does not belong to your hospital',
                ], 403);
            }

            $application->update(['status' => $validated['status']]);
            
            // Load relationships for notification
            $application->load(['doctor', 'jobRequirement']);
            
            Log::info('Application status updated', [
                'application_id' => $application->id,
                'new_status' => $validated['status'],
            ]);

            // Notify doctor about application status change
            if ($validated['status'] === 'rejected') {
                \App\Models\Notification::create([
                    'user_type' => 'doctor',
                    'user_id' => $application->doctor_id,
                    'type' => 'application_rejected',
                    'title' => 'Application Update',
                    'message' => "Your application for {$application->jobRequirement->department} at {$hospital->name} has been rejected",
                    'data' => [
                        'job_requirement_id' => $application->job_requirement_id,
                        'job_application_id' => $application->id,
                        'hospital_id' => $hospital->id,
                        'hospital_name' => $hospital->name,
                        'department' => $application->jobRequirement->department,
                        'status' => 'rejected',
                    ],
                    'sender_type' => 'hospital',
                    'sender_id' => $hospital->id,
                ]);
            } elseif ($validated['status'] === 'selected') {
                // Check if job session already exists for this application
                $existingSession = JobSession::where('job_requirement_id', $application->job_requirement_id)
                    ->where('doctor_id', $application->doctor_id)
                    ->first();
                
                $session = $existingSession;
                
                if (!$existingSession) {
                    // Create job session automatically when application is accepted
                    $requirement = $application->jobRequirement;
                    
                    // Use job requirement date and timings, or defaults
                    $sessionDate = $requirement->work_required_date ?? now()->toDateString();
                    $startTime = $requirement->start_time ? date('H:i:s', strtotime($requirement->start_time)) : null;
                    $endTime = $requirement->end_time ? date('H:i:s', strtotime($requirement->end_time)) : null;
                    
                    // Calculate payment amount (use proposed rate or default)
                    $paymentAmount = $application->proposed_rate ?? ($requirement->salary_range_min ?? 1000);
                    
                    $session = JobSession::create([
                        'job_requirement_id' => $application->job_requirement_id,
                        'doctor_id' => $application->doctor_id,
                        'hospital_id' => $hospital->id,
                        'session_date' => $sessionDate,
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'status' => 'scheduled',
                        'payment_amount' => $paymentAmount,
                        'payment_status' => 'pending',
                        'approved_at' => now(),
                    ]);
                    
                    // Create payment in escrow
                    Payment::create([
                        'job_session_id' => $session->id,
                        'hospital_id' => $hospital->id,
                        'doctor_id' => $application->doctor_id,
                        'amount' => $paymentAmount,
                        'status' => 'in_escrow',
                        'escrow_date' => now(),
                    ]);
                    
                    Log::info('Job session created automatically', [
                        'session_id' => $session->id,
                        'application_id' => $application->id,
                    ]);
                }
                
                // Notify doctor about application approval
                \App\Models\Notification::create([
                    'user_type' => 'doctor',
                    'user_id' => $application->doctor_id,
                    'type' => 'job_approved',
                    'title' => 'Application Approved',
                    'message' => "Your application for {$application->jobRequirement->department} at {$hospital->name} has been approved! You can now check in when you arrive.",
                    'data' => [
                        'job_requirement_id' => $application->job_requirement_id,
                        'job_application_id' => $application->id,
                        'job_session_id' => $session->id,
                        'hospital_id' => $hospital->id,
                        'hospital_name' => $hospital->name,
                    ],
                    'sender_type' => 'hospital',
                    'sender_id' => $hospital->id,
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'Application ' . $validated['status'] . ' successfully',
                'application' => $application->fresh()->load('doctor'),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error updating application status', [
                'errors' => $e->errors(),
            ]);
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Application not found', [
                'application_id' => $applicationId,
            ]);
            return response()->json([
                'status' => false,
                'message' => 'Application not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Update application status error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'status' => false,
                'message' => 'Failed to update application status: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Select doctor(s) from applications and create session with payment
     */
    public function selectDoctors(Request $request)
    {
        try {
            $hospital = $request->user();

            $validated = $request->validate([
                'job_requirement_id' => 'required|exists:job_requirements,id',
                'doctor_ids' => 'required|array|min:1',
                'doctor_ids.*' => 'required|exists:doctors,id',
                'session_date' => 'required|date',
                'start_time' => 'nullable|date_format:H:i',
                'end_time' => 'nullable|date_format:H:i',
                'payment_amount' => 'required|numeric|min:0',
                'payment_method' => 'nullable|in:card,bank_transfer,wallet,other',
            ]);

            $requirement = JobRequirement::where('id', $validated['job_requirement_id'])
                ->where('hospital_id', $hospital->id)
                ->firstOrFail();

            // Verify all doctors have applied
            $applications = JobApplication::where('job_requirement_id', $validated['job_requirement_id'])
                ->whereIn('doctor_id', $validated['doctor_ids'])
                ->where('status', 'pending')
                ->get();

            if ($applications->count() !== count($validated['doctor_ids'])) {
                return response()->json([
                    'message' => 'Some doctors have not applied or are already selected',
                ], 400);
            }

            $sessions = [];
            $payments = [];

            foreach ($applications as $application) {
                // Create job session
                $session = JobSession::create([
                    'job_requirement_id' => $validated['job_requirement_id'],
                    'doctor_id' => $application->doctor_id,
                    'hospital_id' => $hospital->id,
                    'session_date' => $validated['session_date'],
                    'start_time' => $validated['start_time'] ?? null,
                    'end_time' => $validated['end_time'] ?? null,
                    'status' => 'scheduled',
                    'payment_amount' => $validated['payment_amount'],
                    'payment_status' => 'pending',
                    'approved_at' => now(), // Set approval time for 1-hour check-in limit
                ]);

                // Create payment in escrow
                $payment = Payment::create([
                    'job_session_id' => $session->id,
                    'hospital_id' => $hospital->id,
                    'doctor_id' => $application->doctor_id,
                    'amount' => $validated['payment_amount'],
                    'status' => 'in_escrow',
                    'payment_method' => $validated['payment_method'] ?? null,
                    'escrow_date' => now(),
                ]);

                // Update application status
                $application->update(['status' => 'selected']);

                // Create notification for doctor
                \App\Models\Notification::create([
                    'user_type' => 'doctor',
                    'user_id' => $application->doctor_id,
                    'type' => 'job_approved',
                    'title' => 'Application Approved',
                    'message' => "Your application for {$requirement->department} at {$hospital->name} has been approved!",
                    'data' => [
                        'job_requirement_id' => $requirement->id,
                        'job_application_id' => $application->id,
                        'job_session_id' => $session->id,
                        'hospital_id' => $hospital->id,
                        'hospital_name' => $hospital->name,
                    ],
                    'sender_type' => 'hospital',
                    'sender_id' => $hospital->id,
                ]);

                $sessions[] = $session->load('doctor');
                $payments[] = $payment;
            }

            return response()->json([
                'message' => 'Doctors selected and payment placed in escrow',
                'sessions' => $sessions,
                'payments' => $payments,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Select doctors error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to select doctors: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Confirm job session completion
     */
    public function confirmSession(Request $request, $sessionId)
    {
        try {
            $hospital = $request->user();

            $session = JobSession::where('id', $sessionId)
                ->where('hospital_id', $hospital->id)
                ->firstOrFail();

            if ($session->status !== 'completed') {
                return response()->json([
                    'message' => 'Session must be marked as completed first',
                ], 400);
            }

            $session->update([
                'hospital_confirmed' => true,
            ]);

            // Load doctor for notification
            $session->load('doctor');

            // Notify admin that hospital has approved the job
            \App\Models\Notification::create([
                'user_type' => 'admin',
                'user_id' => 1, // Assuming admin user ID is 1, adjust as needed
                'type' => 'job_approved_by_hospital',
                'title' => 'Job Approved by Hospital',
                'message' => "{$hospital->name} has approved the completed work by Dr. {$session->doctor->name} for {$session->jobRequirement->department}.",
                'data' => [
                    'job_session_id' => $session->id,
                    'hospital_id' => $hospital->id,
                    'hospital_name' => $hospital->name,
                    'doctor_id' => $session->doctor_id,
                    'doctor_name' => $session->doctor->name,
                    'department' => $session->jobRequirement->department,
                ],
                'sender_type' => 'hospital',
                'sender_id' => $hospital->id,
            ]);

            // If both confirmed, release payment from escrow
            if ($session->hospital_confirmed && $session->doctor_confirmed) {
                $payment = Payment::where('job_session_id', $sessionId)->first();
                if ($payment && $payment->status === 'in_escrow') {
                    $payment->update([
                        'status' => 'released',
                        'release_date' => now(),
                    ]);

                    $session->update(['payment_status' => 'paid']);
                }
            }

            return response()->json([
                'message' => 'Session confirmed successfully',
                'session' => $session->load(['doctor', 'jobRequirement']),
            ]);
        } catch (\Exception $e) {
            Log::error('Confirm session error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to confirm session: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Rate doctor after job completion
     */
    public function rateDoctor(Request $request)
    {
        try {
            $hospital = $request->user();

            $validated = $request->validate([
                'job_session_id' => 'required|exists:job_sessions,id',
                'rating' => 'required|integer|min:1|max:5',
                'review' => 'nullable|string|max:1000',
            ]);

            $session = JobSession::where('id', $validated['job_session_id'])
                ->where('hospital_id', $hospital->id)
                ->where('status', 'completed')
                ->firstOrFail();

            // Check if already rated
            $existingRating = Rating::where('job_session_id', $validated['job_session_id'])
                ->where('rated_by', 'hospital')
                ->first();

            if ($existingRating) {
                return response()->json([
                    'message' => 'You have already rated this doctor',
                ], 400);
            }

            $rating = Rating::create([
                'job_session_id' => $validated['job_session_id'],
                'hospital_id' => $hospital->id,
                'doctor_id' => $session->doctor_id,
                'rating' => $validated['rating'],
                'review' => $validated['review'] ?? null,
                'rated_by' => 'hospital',
            ]);

            // Notify admin that hospital has rated the doctor
            \App\Models\Notification::create([
                'user_type' => 'admin',
                'user_id' => 1, // Assuming admin user ID is 1, adjust as needed
                'type' => 'doctor_rated_by_hospital',
                'title' => 'Doctor Rated by Hospital',
                'message' => "{$hospital->name} has rated Dr. {$session->doctor->name} with {$validated['rating']} stars.",
                'data' => [
                    'job_session_id' => $validated['job_session_id'],
                    'rating_id' => $rating->id,
                    'hospital_id' => $hospital->id,
                    'hospital_name' => $hospital->name,
                    'doctor_id' => $session->doctor_id,
                    'doctor_name' => $session->doctor->name,
                    'rating' => $validated['rating'],
                ],
                'sender_type' => 'hospital',
                'sender_id' => $hospital->id,
            ]);

            return response()->json([
                'message' => 'Doctor rated successfully',
                'rating' => $rating->load('doctor'),
            ], 201);
        } catch (\Exception $e) {
            Log::error('Rate doctor error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to rate doctor: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all sessions for the hospital
     */
    public function getSessions(Request $request)
    {
        try {
            $hospital = $request->user();

            $sessions = JobSession::where('hospital_id', $hospital->id)
                ->with(['doctor:id,name,profile_photo,specialization,current_location,phone_number,email', 'jobRequirement:id,department', 'payments', 'ratings'])
                ->orderBy('session_date', 'desc')
                ->get();

            // Format doctor profile photo URLs
            $baseUrl = $request->getSchemeAndHttpHost();
            $sessions->each(function ($session) use ($baseUrl) {
                if ($session->doctor && $session->doctor->profile_photo) {
                    $storageUrl = Storage::url($session->doctor->profile_photo);
                    $session->doctor->profile_photo = str_starts_with($storageUrl, '/')
                        ? $baseUrl . $storageUrl
                        : $storageUrl;
                }
            });

            return response()->json([
                'sessions' => $sessions,
            ]);
        } catch (\Exception $e) {
            Log::error('Get sessions error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get sessions: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get single session by ID for hospital
     */
    public function getSession(Request $request, $sessionId)
    {
        try {
            $hospital = $request->user();

            $session = JobSession::where('id', $sessionId)
                ->where('hospital_id', $hospital->id)
                ->with(['doctor:id,name,profile_photo,specialization,current_location,phone_number,email', 'jobRequirement:id,department', 'payments', 'ratings'])
                ->first();

            if (!$session) {
                return response()->json([
                    'message' => 'Job session not found or you do not have access to this session.',
                ], 404);
            }

            // Format doctor profile photo URL
            $baseUrl = $request->getSchemeAndHttpHost();
            if ($session->doctor && $session->doctor->profile_photo) {
                $storageUrl = Storage::url($session->doctor->profile_photo);
                $session->doctor->profile_photo = str_starts_with($storageUrl, '/')
                    ? $baseUrl . $storageUrl
                    : $storageUrl;
            }

            return response()->json([
                'session' => $session,
            ]);
        } catch (\Exception $e) {
            Log::error('Get session error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get session: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get doctor profile for hospital view (with hidden phone)
     */
    public function getDoctorProfile(Request $request, $doctorId)
    {
        try {
            $hospital = $request->user();

            $doctor = \App\Models\Doctor::findOrFail($doctorId);

            // Get base URL for image URLs
            $baseUrl = $request->getSchemeAndHttpHost();

            // Format profile photo URL
            $doctorData = $doctor->toArray();
            if ($doctor->profile_photo) {
                $storageUrl = Storage::url($doctor->profile_photo);
                $doctorData['profile_photo'] = str_starts_with($storageUrl, '/')
                    ? $baseUrl . $storageUrl
                    : $storageUrl;
            }

            // Hide phone number - show only last 5 digits
            if ($doctor->phone_number) {
                $phone = $doctor->phone_number;
                if (strlen($phone) > 5) {
                    $doctorData['phone_number'] = '*****' . substr($phone, -5);
                } else {
                    $doctorData['phone_number'] = '*****';
                }
            }

            // Calculate average rating from hospital ratings using centralized method
            $ratingStats = $doctor->getRatingStats();
            $doctorData['average_rating'] = $ratingStats['average_rating'];
            $doctorData['total_ratings'] = $ratingStats['total_ratings'];

            // Count completed jobs that are confirmed by hospital
            $completedJobsCount = JobSession::where('doctor_id', $doctor->id)
                ->where('status', 'completed')
                ->where('hospital_confirmed', true)
                ->count();
            $doctorData['completed_jobs_count'] = $completedJobsCount;

            return response()->json([
                'doctor' => $doctorData,
            ]);
        } catch (\Exception $e) {
            Log::error('Get doctor profile error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get doctor profile: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get live doctor locations for active sessions
     */
    public function getLiveDoctorLocations(Request $request)
    {
        try {
            $hospital = $request->user();

            if (!$hospital) {
                return response()->json([
                    'message' => 'Hospital not authenticated',
                ], 401);
            }

            // Get active sessions (scheduled or in_progress) for this hospital
            $sessions = JobSession::where('hospital_id', $hospital->id)
                ->whereIn('status', ['scheduled', 'in_progress'])
                ->whereNotNull('approved_at')
                ->with(['doctor:id,name,profile_photo,current_latitude,current_longitude,location_updated_at', 'jobRequirement:id,department'])
                ->get();

            $doctors = [];
            foreach ($sessions as $session) {
                try {
                    if (!$session->doctor) {
                        continue;
                    }
                    
                    $doctor = $session->doctor;
                    
                    // Use session location if available, otherwise use doctor's current location
                    $latitude = $session->current_latitude ?? $doctor->current_latitude ?? null;
                    $longitude = $session->current_longitude ?? $doctor->current_longitude ?? null;
                    $locationUpdatedAt = $session->location_updated_at ?? $doctor->location_updated_at ?? null;

                    // Only include if location exists and was updated in last 30 minutes
                    if ($latitude && $longitude && $locationUpdatedAt) {
                        try {
                            // Handle both string and Carbon instances
                            $locationUpdated = $locationUpdatedAt instanceof \Carbon\Carbon 
                                ? $locationUpdatedAt 
                                : \Carbon\Carbon::parse($locationUpdatedAt);
                            $minutesSinceUpdate = now()->diffInMinutes($locationUpdated);
                            
                            // Include doctors with location updated within last 30 minutes
                            if ($minutesSinceUpdate <= 30) {
                                $doctors[] = [
                                    'doctor_id' => $doctor->id,
                                    'doctor_name' => $doctor->name,
                                    'session_id' => $session->id,
                                    'department' => $session->jobRequirement->department ?? 'General',
                                    'latitude' => (float) $latitude,
                                    'longitude' => (float) $longitude,
                                    'location_updated_at' => $locationUpdatedAt instanceof \Carbon\Carbon 
                                        ? $locationUpdatedAt->toIso8601String() 
                                        : (is_string($locationUpdatedAt) ? $locationUpdatedAt : now()->toIso8601String()),
                                    'status' => $session->status,
                                    'check_in_time' => $session->check_in_time ? ($session->check_in_time instanceof \Carbon\Carbon 
                                        ? $session->check_in_time->toIso8601String() 
                                        : (is_string($session->check_in_time) ? $session->check_in_time : null)) : null,
                                    'check_in_verified' => $session->check_in_verified ?? false,
                                ];
                            }
                        } catch (\Exception $dateError) {
                            // Skip this doctor if date parsing fails
                            Log::warning('Failed to parse location_updated_at for doctor', [
                                'doctor_id' => $doctor->id,
                                'session_id' => $session->id,
                                'location_updated_at' => $locationUpdatedAt,
                                'error' => $dateError->getMessage(),
                            ]);
                            continue;
                        }
                    }
                } catch (\Exception $sessionError) {
                    // Log but continue processing other sessions
                    Log::warning('Error processing session for live locations', [
                        'session_id' => $session->id ?? null,
                        'error' => $sessionError->getMessage(),
                    ]);
                    continue;
                }
            }

            return response()->json([
                'doctors' => $doctors,
                'hospital' => [
                    'id' => $hospital->id,
                    'name' => $hospital->name ?? 'Hospital',
                    'latitude' => $hospital->latitude ?? null,
                    'longitude' => $hospital->longitude ?? null,
                    'address' => $hospital->address ?? null,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Get live doctor locations error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'hospital_id' => $request->user()->id ?? null,
            ]);
            return response()->json([
                'message' => 'Failed to get live doctor locations',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }

    /**
     * Upload hospital logo/profile photo
     */
    public function uploadLogo(Request $request)
    {
        try {
            $hospital = $request->user();

            $validated = $request->validate([
                'logo' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            ]);

            // Delete old logo if exists
            if ($hospital->logo_path) {
                Storage::disk('public')->delete($hospital->logo_path);
            }

            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $timestamp = now()->format('Ymd_His');
            $filename = "logo_{$hospital->id}_{$timestamp}." . $extension;
            
            // Store file path in database
            $filePath = $file->storeAs("uploads/hospitals/{$hospital->id}/logo", $filename, 'public');
            $hospital->update(['logo_path' => $filePath]);

            return response()->json([
                'message' => 'Logo uploaded successfully',
                'logo_path' => $filePath,
                'logo_url' => Storage::url($filePath),
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Logo upload validation error: ' . json_encode($e->errors()));
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Logo upload error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to upload logo: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get hospital notifications
     */
    public function getNotifications(Request $request)
    {
        try {
            $hospital = $request->user();

            $notifications = \App\Models\Notification::where('user_type', 'hospital')
                ->where('user_id', $hospital->id)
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
            $hospital = $request->user();

            $count = \App\Models\Notification::where('user_type', 'hospital')
                ->where('user_id', $hospital->id)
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
            $hospital = $request->user();

            $notification = \App\Models\Notification::where('id', $id)
                ->where('user_type', 'hospital')
                ->where('user_id', $hospital->id)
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
            $hospital = $request->user();

            \App\Models\Notification::where('user_type', 'hospital')
                ->where('user_id', $hospital->id)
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
}


