<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dispute;
use App\Models\JobSession;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DisputeController extends Controller
{
    /**
     * Create a new dispute
     */
    public function createDispute(Request $request)
    {
        try {
            $user = $request->user();
            $userType = $this->getUserType($user);

            $validated = $request->validate([
                'job_session_id' => 'required|exists:job_sessions,id',
                'payment_id' => 'nullable|exists:payments,id',
                'dispute_type' => 'required|in:payment,attendance,quality,other',
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:2000',
                'evidence' => 'nullable|array',
                'evidence.*' => 'file|mimes:pdf,jpg,png,jpeg|max:5120',
            ]);

            $session = JobSession::findOrFail($validated['job_session_id']);

            // Verify user is part of this session
            if ($userType === 'doctor' && $session->doctor_id !== $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            if ($userType === 'hospital' && $session->hospital_id !== $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            // Check if dispute already exists for this session
            $existingDispute = Dispute::where('job_session_id', $validated['job_session_id'])
                ->where('status', '!=', 'closed')
                ->first();

            if ($existingDispute) {
                return response()->json([
                    'message' => 'A dispute already exists for this session',
                    'dispute' => $existingDispute,
                ], 400);
            }

            // Handle evidence file uploads
            $evidencePaths = [];
            if ($request->hasFile('evidence')) {
                foreach ($request->file('evidence') as $file) {
                    $path = $file->store('disputes/evidence', 'public');
                    $evidencePaths[] = $path;
                }
            }

            $dispute = Dispute::create([
                'job_session_id' => $validated['job_session_id'],
                'payment_id' => $validated['payment_id'] ?? null,
                'hospital_id' => $session->hospital_id,
                'doctor_id' => $session->doctor_id,
                'raised_by' => $userType,
                'dispute_type' => $validated['dispute_type'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'evidence' => $evidencePaths,
                'status' => 'open',
            ]);

            return response()->json([
                'message' => 'Dispute created successfully',
                'dispute' => $dispute->load(['jobSession', 'hospital', 'doctor']),
            ], 201);
        } catch (\Exception $e) {
            Log::error('Create dispute error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to create dispute: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get disputes for the authenticated user
     */
    public function getMyDisputes(Request $request)
    {
        try {
            $user = $request->user();
            $userType = $this->getUserType($user);

            $query = Dispute::with(['jobSession', 'hospital', 'doctor', 'payment']);

            if ($userType === 'doctor') {
                $query->where('doctor_id', $user->id);
            } else {
                $query->where('hospital_id', $user->id);
            }

            $disputes = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'disputes' => $disputes,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to get disputes: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a specific dispute
     */
    public function getDispute(Request $request, $id)
    {
        try {
            $user = $request->user();
            $userType = $this->getUserType($user);

            $dispute = Dispute::with(['jobSession', 'hospital', 'doctor', 'payment', 'resolver'])
                ->findOrFail($id);

            // Verify user has access
            if ($userType === 'doctor' && $dispute->doctor_id !== $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            if ($userType === 'hospital' && $dispute->hospital_id !== $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            return response()->json([
                'dispute' => $dispute,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to get dispute: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Helper to determine user type
     */
    private function getUserType($user)
    {
        if ($user instanceof \App\Models\Doctor) {
            return 'doctor';
        }
        if ($user instanceof \App\Models\Hospital) {
            return 'hospital';
        }
        return 'admin';
    }
}

