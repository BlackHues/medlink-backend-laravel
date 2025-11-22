<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\EmailVerification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Mail\OtpVerificationMail;

class AuthController extends Controller
{
    /**
     * Helper method to convert storage path to full URL
     */
    private function getFullStorageUrl($path, Request $request)
    {
        if (!$path) {
            return null;
        }
        
        $storageUrl = Storage::url($path);
        // Get base URL from request (e.g., http://192.168.0.145:8000)
        $baseUrl = $request->getSchemeAndHttpHost();
        
        // If Storage::url returns a relative path (starts with /), prepend base URL
        if (str_starts_with($storageUrl, '/')) {
            return $baseUrl . $storageUrl;
        }
        
        // If it's already a full URL, return as is
        return $storageUrl;
    }

    /**
     * Send OTP for email verification
     */
    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email|max:255',
            'type' => 'nullable|string|in:doctor,hospital',
        ]);

        $email = $validated['email'];
        $type = $validated['type'] ?? 'doctor';

        // Check if email already exists
        if ($type === 'doctor') {
            $exists = Doctor::where('email', $email)->exists();
        } else {
            $exists = \App\Models\Hospital::where('email', $email)->exists();
        }

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Email already registered',
            ], 422);
        }

        try {
            // Create or update OTP
            $verification = EmailVerification::createOrUpdateOtp($email, $type);

            // Send OTP email
            try {
                Mail::to($email)->send(new OtpVerificationMail($verification->otp, '', $type));
                Log::info('OTP email sent successfully', [
                    'email' => $email,
                    'type' => $type,
                    'otp' => $verification->otp,
                    'mailer' => config('mail.default'),
                ]);
            } catch (\Exception $mailException) {
                Log::error('Email sending failed', [
                    'email' => $email,
                    'error' => $mailException->getMessage(),
                    'mailer' => config('mail.default'),
                ]);
                // Continue - OTP is still created in database
            }

            // In development, return OTP for testing
            $response = [
                'status' => true,
                'message' => 'OTP sent successfully to your email',
                'expires_at' => $verification->expires_at->toDateTimeString(),
            ];

            // Include OTP in response if in development mode
            if (config('app.env') === 'local' || config('app.debug')) {
                $response['otp'] = $verification->otp;
                $response['debug'] = true;
                $response['mailer'] = config('mail.default');
            }

            return response()->json($response);
        } catch (\Exception $e) {
            Log::error('Failed to send OTP', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to send OTP. Please try again.',
            ], 500);
        }
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email|max:255',
            'otp' => 'required|string|size:6',
            'type' => 'nullable|string|in:doctor,hospital',
        ]);

        $email = $validated['email'];
        $otp = $validated['otp'];
        $type = $validated['type'] ?? 'doctor';

        $isValid = EmailVerification::verifyOtp($email, $otp, $type);

        if (!$isValid) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP',
            ], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Email verified successfully',
        ]);
    }

    /**
     * Doctor Registration (after OTP verification)
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:doctors',
            'password' => 'required|string|min:6',
            'otp' => 'required|string|size:6',
            'phone_number' => 'nullable|string|max:20',
            'current_location' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            
            // Professional fields
            'professional_achievements' => 'nullable|string',
            'medical_council_reg_no' => 'nullable|string|max:255',
            'qualifications' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255', // Keep for backward compatibility
            'department_id' => 'nullable|exists:departments,id', // New: Department selection
            'experience' => 'nullable|string|max:255',
            'current_hospital' => 'nullable|string|max:255',
            'preferred_work_type' => 'nullable|string|max:255',
            'preferred_location' => 'nullable|string|max:255',
            
            // Document fields
            'degree_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:4096',
            'id_proof' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:4096',
            'medical_registration_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:4096',
        ], [
            'profile_photo.max' => 'Profile photo must not be larger than 5MB. Please compress your image and try again.',
            'profile_photo.image' => 'Profile photo must be an image file (jpeg, png, jpg, or webp).',
        ]);

        // Verify OTP before registration (allow verified OTPs too)
        $email = $validated['email'];
        $otp = $validated['otp'];
        
        // Check if OTP is valid for registration (can be verified or unverified, but not expired)
        $isOtpValid = EmailVerification::isValidForRegistration($email, $otp, 'doctor');
        
        if (!$isOtpValid) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP. Please verify your email first.',
            ], 422);
        }

        // Mark as verified if not already verified
        $verification = EmailVerification::where('email', $email)
            ->where('otp', $otp)
            ->where('type', 'doctor')
            ->first();
        
        if ($verification && !$verification->verified) {
            $verification->markAsVerified();
        }

        // Prepare data - exclude files first
        $data = $validated;
        $data['password'] = Hash::make($validated['password']);
        $data['verification_status'] = 'pending'; // Set to pending by default
        unset($data['profile_photo']);
        unset($data['degree_certificate']);
        unset($data['id_proof']);
        unset($data['medical_registration_certificate']);
        
        // Create doctor first to get ID for folder structure
        $doctor = Doctor::create($data);
        $doctorId = $doctor->id;
        $timestamp = now()->format('Ymd_His');
        
        // Handle profile photo upload and store path in database
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $extension = $file->getClientOriginalExtension();
            $filename = "profile_{$doctorId}_{$timestamp}." . $extension;
            // Store file and save path in database
            $profilePhotoPath = $file->storeAs("uploads/doctors/{$doctorId}/profile", $filename, 'public');
            $doctor->update(['profile_photo' => $profilePhotoPath]); // Store relative path in database
        }
        
        // Handle document uploads and store paths in database
        foreach (['degree_certificate', 'id_proof', 'medical_registration_certificate'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $file = $request->file($fileField);
                $extension = $file->getClientOriginalExtension();
                $filename = Str::snake($fileField) . "_{$doctorId}_{$timestamp}." . $extension;
                // Store file and save path in database
                $documentPath = $file->storeAs("uploads/doctors/{$doctorId}/documents", $filename, 'public');
                $doctor->update([$fileField => $documentPath]); // Store relative path in database
            }
        }
        
        // Format doctor data with full URLs for response
        $doctor = $doctor->fresh()->load('department');
        $doctorData = $doctor->toArray();
        
        // Convert relative paths to full URLs using helper method
        if ($doctor->profile_photo) {
            $doctorData['profile_photo'] = $this->getFullStorageUrl($doctor->profile_photo, $request);
        }
        if ($doctor->degree_certificate) {
            $doctorData['degree_certificate'] = $this->getFullStorageUrl($doctor->degree_certificate, $request);
        }
        if ($doctor->id_proof) {
            $doctorData['id_proof'] = $this->getFullStorageUrl($doctor->id_proof, $request);
        }
        if ($doctor->medical_registration_certificate) {
            $doctorData['medical_registration_certificate'] = $this->getFullStorageUrl($doctor->medical_registration_certificate, $request);
        }
        
        $token = $doctor->createToken('doctor_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Doctor registered successfully!',
            'token' => $token,
            'doctor' => $doctorData // Return with full URLs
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

        // Format doctor data with full URLs for file paths
        $doctorData = $doctor->toArray();
        
        // Convert relative paths to full URLs using helper method
        if ($doctor->profile_photo) {
            $doctorData['profile_photo'] = $this->getFullStorageUrl($doctor->profile_photo, $request);
        }
        if ($doctor->degree_certificate) {
            $doctorData['degree_certificate'] = $this->getFullStorageUrl($doctor->degree_certificate, $request);
        }
        if ($doctor->id_proof) {
            $doctorData['id_proof'] = $this->getFullStorageUrl($doctor->id_proof, $request);
        }
        if ($doctor->medical_registration_certificate) {
            $doctorData['medical_registration_certificate'] = $this->getFullStorageUrl($doctor->medical_registration_certificate, $request);
        }

        $token = $doctor->createToken('doctor_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful!',
            'token' => $token,
            'doctor' => $doctorData // Return with full URLs
        ]);
    }

    /**
     * Doctor Profile (Authenticated)
     */
    public function profile(Request $request)
    {
        $doctor = $request->user();
        
        // Format doctor data with full URLs for file paths
        $doctorData = $doctor->toArray();
        
        // Convert relative paths to full URLs using helper method
        if ($doctor->profile_photo) {
            $doctorData['profile_photo'] = $this->getFullStorageUrl($doctor->profile_photo, $request);
        }
        if ($doctor->degree_certificate) {
            $doctorData['degree_certificate'] = $this->getFullStorageUrl($doctor->degree_certificate, $request);
        }
        if ($doctor->id_proof) {
            $doctorData['id_proof'] = $this->getFullStorageUrl($doctor->id_proof, $request);
        }
        if ($doctor->medical_registration_certificate) {
            $doctorData['medical_registration_certificate'] = $this->getFullStorageUrl($doctor->medical_registration_certificate, $request);
        }
        
        // Calculate average rating from hospital ratings using centralized method
        $ratingStats = $doctor->getRatingStats();
        $doctorData['average_rating'] = $ratingStats['average_rating'];
        $doctorData['total_ratings'] = $ratingStats['total_ratings'];
        
        return response()->json([
            'status' => true,
            'doctor' => $doctorData, // Return with full URLs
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
