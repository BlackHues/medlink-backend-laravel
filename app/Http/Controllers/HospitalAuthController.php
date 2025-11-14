<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hospital;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class HospitalAuthController extends Controller
{
    /**
     * Hospital Registration
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:hospitals',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'logo_path' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $data = $validated;
        $data['password'] = Hash::make($validated['password']);

        // Handle logo upload
        if ($request->hasFile('logo_path')) {
            $data['logo_path'] = $request->file('logo_path')->store('uploads/hospitals', 'public');
        }

        $hospital = Hospital::create($data);
        $token = $hospital->createToken('hospital-token')->plainTextToken;

        return response()->json([
            'message' => 'Hospital registered successfully',
            'token' => $token,
            'hospital' => $hospital,
        ], 201);
    }

    /**
     * Hospital Login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $hospital = Hospital::where('email', $request->email)->first();

        if (!$hospital || !Hash::check($request->password, $hospital->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $hospital->createToken('hospital-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'hospital' => $hospital,
        ]);
    }

    /**
     * Hospital Logout - Clear all tokens for the hospital
     */
    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Hospital not authenticated'
                ], 401);
            }

            // Delete all tokens for this hospital (more secure - clears all sessions)
            $deletedCount = $user->tokens()->delete();

            Log::info('Hospital logout successful', [
                'hospital_id' => $user->id,
                'hospital_email' => $user->email,
                'tokens_deleted' => $deletedCount
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Logged out successfully. All tokens cleared.',
                'tokens_deleted' => $deletedCount
            ]);
        } catch (\Exception $e) {
            Log::error('Hospital logout error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Logout failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Hospital Profile
     */
    public function profile(Request $request)
    {
        return response()->json([
            'hospital' => $request->user(),
        ]);
    }
}

