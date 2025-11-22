<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class UploadController extends Controller
{
    /**
     * Upload doctor profile photo
     */
    public function uploadDoctorPhoto(Request $request)
    {
        try {
            $doctor = $request->user();
            
            Log::info('Doctor photo upload started', [
                'doctor_id' => $doctor->id,
                'has_file' => $request->hasFile('profile_photo'),
            ]);

            $validated = $request->validate([
                'profile_photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            ], [
                'profile_photo.max' => 'Profile photo must not be larger than 5MB. Please compress your image and try again.',
                'profile_photo.image' => 'Profile photo must be an image file (jpeg, png, jpg, or webp).',
            ]);

            $file = $request->file('profile_photo');
            Log::info('File received', [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
            ]);

            // Delete old profile photo if exists
            if ($doctor->profile_photo && Storage::disk('public')->exists($doctor->profile_photo)) {
                Storage::disk('public')->delete($doctor->profile_photo);
                Log::info('Old photo deleted', ['path' => $doctor->profile_photo]);
            }

            $extension = $file->getClientOriginalExtension();
            $timestamp = now()->format('Ymd_His');
            $filename = "profile_{$doctor->id}_{$timestamp}." . $extension;
            $directory = "uploads/doctors/{$doctor->id}/profile";
            
            // Store file path in database
            $filePath = $file->storeAs($directory, $filename, 'public');
            Log::info('File stored', ['path' => $filePath]);
            
            // Update doctor with file path
            $updateResult = $doctor->update(['profile_photo' => $filePath]);
            Log::info('Doctor updated', ['result' => $updateResult, 'profile_photo' => $filePath]);

            $fullUrl = Storage::disk('public')->url($filePath);
            return response()->json([
                'message' => 'Profile photo uploaded successfully',
                'profile_photo' => $filePath,
                'profile_photo_url' => $fullUrl,
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Doctor photo upload validation error', [
                'errors' => $e->errors(),
                'input' => $request->all(),
            ]);
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Doctor photo upload error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Failed to upload photo: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload doctor document (certificate, ID, registration)
     */
    public function uploadDoctorDocument(Request $request)
    {
        try {
            $doctor = $request->user();
            
            Log::info('Doctor document upload started', [
                'doctor_id' => $doctor->id,
                'has_file' => $request->hasFile('document'),
            ]);

            $validated = $request->validate([
                'document_type' => 'required|in:degree_certificate,id_proof,medical_registration_certificate',
                'document' => 'required|file|mimes:pdf,jpg,png,jpeg|max:5120',
            ]);

            $documentType = $validated['document_type'];
            $file = $request->file('document');
            
            Log::info('Document received', [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
                'document_type' => $documentType,
            ]);

            $extension = $file->getClientOriginalExtension();
            $timestamp = now()->format('Ymd_His');
            $filename = Str::snake($documentType) . "_{$doctor->id}_{$timestamp}." . $extension;

            // Delete old document if exists
            if ($doctor->$documentType && Storage::disk('public')->exists($doctor->$documentType)) {
                Storage::disk('public')->delete($doctor->$documentType);
                Log::info('Old document deleted', ['path' => $doctor->$documentType]);
            }

            // Store file path in database
            $directory = "uploads/doctors/{$doctor->id}/documents";
            $filePath = $file->storeAs($directory, $filename, 'public');
            Log::info('Document stored', ['path' => $filePath]);
            
            // Update doctor with file path
            $updateResult = $doctor->update([$documentType => $filePath]);
            Log::info('Doctor updated', ['result' => $updateResult, 'field' => $documentType]);

            $fullUrl = Storage::disk('public')->url($filePath);
            return response()->json([
                'message' => ucfirst(str_replace('_', ' ', $documentType)) . ' uploaded successfully',
                'document_type' => $documentType,
                'document_path' => $filePath,
                'document_url' => $fullUrl,
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Doctor document upload validation error', [
                'errors' => $e->errors(),
                'input' => $request->all(),
            ]);
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Doctor document upload error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Failed to upload document: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload hospital logo
     */
    public function uploadHospitalLogo(Request $request)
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
            Log::error('Hospital logo upload validation error: ' . json_encode($e->errors()));
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Hospital logo upload error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to upload logo: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload hospital license document
     */
    public function uploadHospitalLicense(Request $request)
    {
        try {
            $hospital = $request->user();

            $validated = $request->validate([
                'license_document' => 'required|file|mimes:pdf,jpg,png,jpeg|max:4096',
            ]);

            $file = $request->file('license_document');
            $extension = $file->getClientOriginalExtension();
            $timestamp = now()->format('Ymd_His');
            $filename = "license_{$hospital->id}_{$timestamp}." . $extension;

            // Delete old license document if exists
            if ($hospital->license_document) {
                Storage::disk('public')->delete($hospital->license_document);
            }

            // Store file path in database
            $filePath = $file->storeAs("uploads/hospitals/{$hospital->id}/license", $filename, 'public');
            $hospital->update(['license_document' => $filePath]);

            return response()->json([
                'message' => 'License document uploaded successfully',
                'document_path' => $filePath,
                'document_url' => Storage::url($filePath),
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Hospital license upload validation error: ' . json_encode($e->errors()));
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Hospital license upload error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to upload license: ' . $e->getMessage(),
            ], 500);
        }
    }
}
