<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\JobSession;
use Illuminate\Support\Facades\Log;

class AttendanceController extends Controller
{
    /**
     * Check-in for a job session (GPS or QR)
     */
    public function checkIn(Request $request)
    {
        try {
            $doctor = $request->user();

            $validated = $request->validate([
                'job_session_id' => 'required|exists:job_sessions,id',
                'method' => 'required|in:gps,qr_code,manual',
                'latitude' => 'required_if:method,gps|numeric',
                'longitude' => 'required_if:method,gps|numeric',
                'qr_code' => 'required_if:method,qr_code|string',
                'notes' => 'nullable|string|max:500',
            ]);

            $session = JobSession::findOrFail($validated['job_session_id']);

            // Verify doctor is assigned to this session
            if ($session->doctor_id !== $doctor->id) {
                return response()->json([
                    'message' => 'You are not assigned to this session',
                ], 403);
            }

            // Check if already checked in
            $existingAttendance = Attendance::where('job_session_id', $validated['job_session_id'])->first();
            if ($existingAttendance && $existingAttendance->check_in_time) {
                return response()->json([
                    'message' => 'Already checked in',
                    'attendance' => $existingAttendance,
                ], 400);
            }

            // Create or update attendance
            $attendance = Attendance::updateOrCreate(
                ['job_session_id' => $validated['job_session_id']],
                [
                    'doctor_id' => $doctor->id,
                    'hospital_id' => $session->hospital_id,
                    'check_in_method' => $validated['method'],
                    'check_in_time' => now(),
                    'check_in_latitude' => $validated['latitude'] ?? null,
                    'check_in_longitude' => $validated['longitude'] ?? null,
                    'check_in_qr_code' => $validated['qr_code'] ?? null,
                    'check_in_notes' => $validated['notes'] ?? null,
                    'status' => 'checked_in',
                ]
            );

            // Update session status
            $session->update(['status' => 'in_progress']);

            return response()->json([
                'message' => 'Checked in successfully',
                'attendance' => $attendance->load(['jobSession', 'hospital']),
            ], 201);
        } catch (\Exception $e) {
            Log::error('Check-in error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to check in: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check-out from a job session
     */
    public function checkOut(Request $request)
    {
        try {
            $doctor = $request->user();

            $validated = $request->validate([
                'job_session_id' => 'required|exists:job_sessions,id',
                'method' => 'required|in:gps,qr_code,manual',
                'latitude' => 'required_if:method,gps|numeric',
                'longitude' => 'required_if:method,gps|numeric',
                'qr_code' => 'required_if:method,qr_code|string',
                'notes' => 'nullable|string|max:500',
            ]);

            $session = JobSession::findOrFail($validated['job_session_id']);

            // Verify doctor is assigned
            if ($session->doctor_id !== $doctor->id) {
                return response()->json([
                    'message' => 'You are not assigned to this session',
                ], 403);
            }

            // Get attendance record
            $attendance = Attendance::where('job_session_id', $validated['job_session_id'])->firstOrFail();

            if (!$attendance->check_in_time) {
                return response()->json([
                    'message' => 'Must check in before checking out',
                ], 400);
            }

            if ($attendance->check_out_time) {
                return response()->json([
                    'message' => 'Already checked out',
                    'attendance' => $attendance,
                ], 400);
            }

            // Update check-out
            $attendance->update([
                'check_out_method' => $validated['method'],
                'check_out_time' => now(),
                'check_out_latitude' => $validated['latitude'] ?? null,
                'check_out_longitude' => $validated['longitude'] ?? null,
                'check_out_qr_code' => $validated['qr_code'] ?? null,
                'check_out_notes' => $validated['notes'] ?? null,
                'status' => 'checked_out',
            ]);

            // Update session status
            $session->update(['status' => 'completed']);

            return response()->json([
                'message' => 'Checked out successfully',
                'attendance' => $attendance->load(['jobSession', 'hospital']),
            ]);
        } catch (\Exception $e) {
            Log::error('Check-out error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to check out: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get attendance record for a session
     */
    public function getAttendance(Request $request, $sessionId)
    {
        try {
            $user = $request->user();
            $session = JobSession::findOrFail($sessionId);

            // Verify user has access (doctor or hospital)
            if ($session->doctor_id !== $user->id && $session->hospital_id !== $user->id) {
                return response()->json([
                    'message' => 'Unauthorized access',
                ], 403);
            }

            $attendance = Attendance::where('job_session_id', $sessionId)
                ->with(['jobSession', 'doctor', 'hospital'])
                ->first();

            return response()->json([
                'attendance' => $attendance,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to get attendance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hospital verifies attendance
     */
    public function verifyAttendance(Request $request, $attendanceId)
    {
        try {
            $hospital = $request->user();

            $validated = $request->validate([
                'verified' => 'required|boolean',
                'notes' => 'nullable|string|max:500',
            ]);

            $attendance = Attendance::findOrFail($attendanceId);

            // Verify hospital owns this session
            if ($attendance->hospital_id !== $hospital->id) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 403);
            }

            $attendance->update([
                'hospital_verified' => $validated['verified'],
                'verification_notes' => $validated['notes'] ?? null,
            ]);

            return response()->json([
                'message' => 'Attendance verification updated',
                'attendance' => $attendance->load(['jobSession', 'doctor']),
            ]);
        } catch (\Exception $e) {
            Log::error('Verify attendance error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to verify attendance: ' . $e->getMessage(),
            ], 500);
        }
    }
}

