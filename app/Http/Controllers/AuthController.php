<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Doctor Registration
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:doctors',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'current_location' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            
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
            'degree_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:4096',
            'id_proof' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:4096',
            'medical_registration_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:4096',
        ]);

        // Handle file uploads
        $data = $validated;
        
        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('uploads/doctors', 'public');
        }
        
        // Handle document uploads
        foreach (['degree_certificate', 'id_proof', 'medical_registration_certificate'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $data[$fileField] = $request->file($fileField)->store('uploads/doctors', 'public');
            }
        }
        
        // Hash password
        $data['password'] = Hash::make($request->password);
        
        // Create doctor
        $doctor = Doctor::create($data);

        $token = $doctor->createToken('doctor_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Doctor registered successfully!',
            'token' => $token,
            'doctor' => $doctor->fresh()
        ], 201);
    }

    /**
     * Doctor Login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $doctor = Doctor::where('email', $request->email)->first();

        if (! $doctor || ! Hash::check($request->password, $doctor->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $doctor->createToken('doctor_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful!',
            'token' => $token,
            'doctor' => $doctor
        ]);
    }

    /**
     * Doctor Profile (Authenticated)
     */
    public function profile(Request $request)
    {
        return response()->json([
            'status' => true,
            'doctor' => $request->user(),
        ]);
    }

    /**
     * Logout - Clear all tokens for the doctor
     */
    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            // Delete all tokens for this doctor (more secure - clears all sessions)
            $deletedCount = $user->tokens()->delete();

            Log::info('Doctor logout successful', [
                'doctor_id' => $user->id,
                'doctor_email' => $user->email,
                'tokens_deleted' => $deletedCount
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Logged out successfully. All tokens cleared.',
                'tokens_deleted' => $deletedCount
            ]);
        } catch (\Exception $e) {
            Log::error('Doctor logout error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Logout failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
