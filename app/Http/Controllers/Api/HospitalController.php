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

            $validated = $request->validate([
                'department' => 'required|string|max:255',
                'work_type' => 'required|in:full-time,part-time,locum,contract',
                'required_sessions' => 'required|integer|min:1',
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

            // Calculate average rating for each doctor
            $applications->map(function ($application) {
                $doctor = $application->doctor;
                if ($doctor) {
                    $ratings = \App\Models\Rating::where('doctor_id', $doctor->id)
                        ->where('rated_by', 'hospital')
                        ->get();
                    
                    if ($ratings->count() > 0) {
                        $doctor->average_rating = round($ratings->avg('rating'), 1);
                        $doctor->total_ratings = $ratings->count();
                    } else {
                        $doctor->average_rating = 0;
                        $doctor->total_ratings = 0;
                    }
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
            
            Log::info('Application status updated', [
                'application_id' => $application->id,
                'new_status' => $validated['status'],
            ]);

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
                ->with(['doctor', 'jobRequirement', 'payments', 'ratings'])
                ->orderBy('session_date', 'desc')
                ->get();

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
}

