<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobRequirement;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DoctorController extends Controller
{
    /**
     * Get doctor profile
     */
    public function profile(Request $request)
    {
        return response()->json([
            'doctor' => $request->user(),
        ]);
    }

    /**
     * Update doctor profile
     */
    public function updateProfile(Request $request)
    {
        try {
            $doctor = $request->user();

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|string|email|max:255|unique:doctors,email,' . $doctor->id,
                'phone_number' => 'nullable|string|max:20',
                'current_location' => 'nullable|string|max:255',
                'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
                'professional_achievements' => 'nullable|string',
                'medical_council_reg_no' => 'nullable|string|max:255',
                'qualifications' => 'nullable|string|max:255',
                'specialization' => 'nullable|string|max:255',
                'experience' => 'nullable|string|max:255',
                'current_hospital' => 'nullable|string|max:255',
                'preferred_work_type' => 'nullable|string|max:255',
                'preferred_location' => 'nullable|string|max:255',
                'degree_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:4096',
                'id_proof' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:4096',
                'medical_registration_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:4096',
            ]);

            // Handle file uploads
            if ($request->hasFile('profile_photo')) {
                $validated['profile_photo'] = $request->file('profile_photo')->store('uploads/doctors', 'public');
            }

            foreach (['degree_certificate', 'id_proof', 'medical_registration_certificate'] as $fileField) {
                if ($request->hasFile($fileField)) {
                    $validated[$fileField] = $request->file($fileField)->store('uploads/doctors', 'public');
                }
            }

            $doctor->update($validated);

            return response()->json([
                'message' => 'Profile updated successfully',
                'doctor' => $doctor->fresh(),
            ]);
        } catch (\Exception $e) {
            Log::error('Profile update error: ' . $e->getMessage());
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
            $doctor = $request->user();

            $validated = $request->validate([
                'job_requirement_id' => 'required|exists:job_requirements,id',
                'cover_letter' => 'nullable|string|max:2000',
                'proposed_rate' => 'nullable|numeric|min:0',
                'available_date' => 'nullable|date',
            ]);

            // Check if job requirement exists and is active
            $requirement = JobRequirement::where('id', $validated['job_requirement_id'])
                ->where('is_active', true)
                ->firstOrFail();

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

            return response()->json([
                'message' => 'Application submitted successfully',
                'application' => $application->load('jobRequirement'),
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
                ->with(['jobRequirement.hospital'])
                ->orderBy('created_at', 'desc')
                ->get();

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
     * Get job requirements with application status
     */
    public function getJobRequirementsWithStatus(Request $request)
    {
        try {
            $doctor = $request->user();

            $requirements = JobRequirement::where('is_active', true)
                ->with('hospital:id,name,address,latitude,longitude')
                ->with(['applications' => function ($query) use ($doctor) {
                    $query->where('doctor_id', $doctor->id);
                }])
                ->orderBy('created_at', 'desc')
                ->get();

            // Add application status to each requirement
            $requirements->map(function ($requirement) use ($doctor) {
                $application = $requirement->applications->first();
                $requirement->has_applied = $application ? true : false;
                $requirement->application_status = $application ? $application->status : null;
                $requirement->application = $application;
                // Clean up the applications collection
                unset($requirement->applications);
                return $requirement;
            });

            return response()->json([
                'requirements' => $requirements,
            ]);
        } catch (\Exception $e) {
            Log::error('Get job requirements with status error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get job requirements: ' . $e->getMessage(),
            ], 500);
        }
    }
}
