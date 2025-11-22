<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminWebController extends Controller
{
    /**
     * Show admin login page
     */
    public function showLogin()
    {
        return view('admin.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = \App\Models\Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }

        if (!$admin->is_active) {
            return back()->withErrors(['email' => 'Your account has been deactivated'])->withInput();
        }

        session(['admin_id' => $admin->id, 'admin_name' => $admin->name, 'admin_email' => $admin->email]);

        return redirect()->route('admin.dashboard');
    }

    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total_doctors' => Doctor::count(),
            'total_hospitals' => Hospital::count(),
            'total_applications' => \App\Models\JobApplication::count(),
            'total_job_requirements' => \App\Models\JobRequirement::count(),
            'total_job_sessions' => \App\Models\JobSession::count(),
            'recent_doctors' => Doctor::orderBy('created_at', 'desc')->limit(5)->get(),
            'recent_hospitals' => Hospital::orderBy('created_at', 'desc')->limit(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Show all doctors
     */
    public function doctors()
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $doctors = Doctor::orderBy('created_at', 'desc')->get()->map(function ($doctor) {
            return $this->formatDoctorData($doctor);
        });

        return view('admin.doctors.index', compact('doctors'));
    }

    /**
     * Show doctor details
     */
    public function showDoctor($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $doctor = Doctor::findOrFail($id);
        $doctor = $this->formatDoctorData($doctor, true);

        return view('admin.doctors.show', compact('doctor'));
    }

    /**
     * Show create doctor form
     */
    public function createDoctor()
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.doctors.create');
    }

    /**
     * Store new doctor
     */
    public function storeDoctor(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:doctors',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'current_location' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'professional_achievements' => 'nullable|string',
            'medical_council_reg_no' => 'nullable|string|max:255',
            'qualifications' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'current_hospital' => 'nullable|string|max:255',
            'preferred_work_type' => 'nullable|string|max:255',
            'preferred_location' => 'nullable|string|max:255',
            'degree_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
            'id_proof' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
            'medical_registration_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
        ]);

        $data = $validated;
        $data['password'] = Hash::make($validated['password']);

        $doctor = Doctor::create($data);
        $doctorId = $doctor->id;
        $timestamp = now()->format('Ymd_His');

        // Handle file uploads
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $extension = $file->getClientOriginalExtension();
            $filename = "profile_{$doctorId}_{$timestamp}." . $extension;
            $profilePhotoPath = $file->storeAs("uploads/doctors/{$doctorId}/profile", $filename, 'public');
            $doctor->update(['profile_photo' => $profilePhotoPath]);
        }

        foreach (['degree_certificate', 'id_proof', 'medical_registration_certificate'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $file = $request->file($fileField);
                $extension = $file->getClientOriginalExtension();
                $filename = \Illuminate\Support\Str::snake($fileField) . "_{$doctorId}_{$timestamp}." . $extension;
                $documentPath = $file->storeAs("uploads/doctors/{$doctorId}/documents", $filename, 'public');
                $doctor->update([$fileField => $documentPath]);
            }
        }

        return redirect()->route('admin.doctors')->with('success', 'Doctor created successfully!');
    }

    /**
     * Show edit doctor form
     */
    public function editDoctor($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $doctor = Doctor::findOrFail($id);
        $doctor = $this->formatDoctorData($doctor);

        return view('admin.doctors.edit', compact('doctor'));
    }

    /**
     * Update doctor
     */
    public function updateDoctor(Request $request, $id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $doctor = Doctor::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:doctors,email,' . $id,
            'password' => 'sometimes|nullable|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'current_location' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'professional_achievements' => 'nullable|string',
            'medical_council_reg_no' => 'nullable|string|max:255',
            'qualifications' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'current_hospital' => 'nullable|string|max:255',
            'preferred_work_type' => 'nullable|string|max:255',
            'preferred_location' => 'nullable|string|max:255',
            'degree_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
            'id_proof' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
            'medical_registration_certificate' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
        ]);

        $data = $validated;

        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $doctorId = $doctor->id;
        $timestamp = now()->format('Ymd_His');

        // Handle file uploads
        if ($request->hasFile('profile_photo')) {
            if ($doctor->profile_photo) {
                Storage::disk('public')->delete($doctor->profile_photo);
            }
            $file = $request->file('profile_photo');
            $extension = $file->getClientOriginalExtension();
            $filename = "profile_{$doctorId}_{$timestamp}." . $extension;
            $data['profile_photo'] = $file->storeAs("uploads/doctors/{$doctorId}/profile", $filename, 'public');
        }

        foreach (['degree_certificate', 'id_proof', 'medical_registration_certificate'] as $fileField) {
            if ($request->hasFile($fileField)) {
                if ($doctor->$fileField) {
                    Storage::disk('public')->delete($doctor->$fileField);
                }
                $file = $request->file($fileField);
                $extension = $file->getClientOriginalExtension();
                $filename = \Illuminate\Support\Str::snake($fileField) . "_{$doctorId}_{$timestamp}." . $extension;
                $data[$fileField] = $file->storeAs("uploads/doctors/{$doctorId}/documents", $filename, 'public');
            }
        }

        $doctor->update($data);

        return redirect()->route('admin.doctors')->with('success', 'Doctor updated successfully!');
    }

    /**
     * Delete doctor
     */
    public function deleteDoctor($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $doctor = Doctor::findOrFail($id);

        // Delete associated files
        foreach (['profile_photo', 'degree_certificate', 'id_proof', 'medical_registration_certificate'] as $field) {
            if ($doctor->$field) {
                Storage::disk('public')->delete($doctor->$field);
            }
        }

        $doctor->delete();

        return redirect()->route('admin.doctors')->with('success', 'Doctor deleted successfully!');
    }

    /**
     * Show all hospitals
     */
    public function hospitals()
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $hospitals = Hospital::orderBy('created_at', 'desc')->get()->map(function ($hospital) {
            return $this->formatHospitalData($hospital);
        });

        return view('admin.hospitals.index', compact('hospitals'));
    }

    /**
     * Show hospital details
     */
    public function showHospital($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $hospital = Hospital::findOrFail($id);
        $hospital = $this->formatHospitalData($hospital, true);

        return view('admin.hospitals.show', compact('hospital'));
    }

    /**
     * Show create hospital form
     */
    public function createHospital()
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.hospitals.create');
    }

    /**
     * Store new hospital
     */
    public function storeHospital(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:hospitals',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'logo_path' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'license_number' => 'nullable|string|max:255',
            'license_status' => 'nullable|in:pending,verified,rejected',
            'license_document' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
        ]);

        $data = $validated;
        $data['password'] = Hash::make($validated['password']);

        $hospital = Hospital::create($data);
        $hospitalId = $hospital->id;
        $timestamp = now()->format('Ymd_His');

        // Handle file uploads
        if ($request->hasFile('logo_path')) {
            $file = $request->file('logo_path');
            $extension = $file->getClientOriginalExtension();
            $filename = "logo_{$hospitalId}_{$timestamp}." . $extension;
            $logoPath = $file->storeAs("uploads/hospitals/{$hospitalId}/logo", $filename, 'public');
            $hospital->update(['logo_path' => $logoPath]);
        }

        if ($request->hasFile('license_document')) {
            $file = $request->file('license_document');
            $extension = $file->getClientOriginalExtension();
            $filename = "license_{$hospitalId}_{$timestamp}." . $extension;
            $licensePath = $file->storeAs("uploads/hospitals/{$hospitalId}/documents", $filename, 'public');
            $hospital->update(['license_document' => $licensePath]);
        }

        return redirect()->route('admin.hospitals')->with('success', 'Hospital created successfully!');
    }

    /**
     * Show edit hospital form
     */
    public function editHospital($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $hospital = Hospital::findOrFail($id);
        $hospital = $this->formatHospitalData($hospital);

        return view('admin.hospitals.edit', compact('hospital'));
    }

    /**
     * Update hospital
     */
    public function updateHospital(Request $request, $id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $hospital = Hospital::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:hospitals,email,' . $id,
            'password' => 'sometimes|nullable|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'logo_path' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'license_number' => 'nullable|string|max:255',
            'license_status' => 'nullable|in:pending,verified,rejected',
            'license_document' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:5120',
        ]);

        $data = $validated;

        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $hospitalId = $hospital->id;
        $timestamp = now()->format('Ymd_His');

        // Handle file uploads
        if ($request->hasFile('logo_path')) {
            if ($hospital->logo_path) {
                Storage::disk('public')->delete($hospital->logo_path);
            }
            $file = $request->file('logo_path');
            $extension = $file->getClientOriginalExtension();
            $filename = "logo_{$hospitalId}_{$timestamp}." . $extension;
            $data['logo_path'] = $file->storeAs("uploads/hospitals/{$hospitalId}/logo", $filename, 'public');
        }

        if ($request->hasFile('license_document')) {
            if ($hospital->license_document) {
                Storage::disk('public')->delete($hospital->license_document);
            }
            $file = $request->file('license_document');
            $extension = $file->getClientOriginalExtension();
            $filename = "license_{$hospitalId}_{$timestamp}." . $extension;
            $data['license_document'] = $file->storeAs("uploads/hospitals/{$hospitalId}/documents", $filename, 'public');
        }

        $hospital->update($data);

        return redirect()->route('admin.hospitals')->with('success', 'Hospital updated successfully!');
    }

    /**
     * Delete hospital
     */
    public function deleteHospital($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $hospital = Hospital::findOrFail($id);

        // Delete associated files
        foreach (['logo_path', 'license_document'] as $field) {
            if ($hospital->$field) {
                Storage::disk('public')->delete($hospital->$field);
            }
        }

        $hospital->delete();

        return redirect()->route('admin.hospitals')->with('success', 'Hospital deleted successfully!');
    }

    /**
     * Verify doctor
     */
    public function verifyDoctor(Request $request, $id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,pending',
            'notes' => 'nullable|string|max:1000',
        ]);

        $doctor = Doctor::findOrFail($id);
        $adminId = session('admin_id');

        $doctor->update([
            'verification_status' => $validated['status'],
            'verification_notes' => $validated['notes'] ?? null,
            'verified_at' => $validated['status'] === 'approved' ? now() : null,
            'verified_by' => $validated['status'] === 'approved' ? $adminId : null,
        ]);

        $statusMessage = $validated['status'] === 'approved' 
            ? 'Doctor verified successfully!' 
            : ($validated['status'] === 'rejected' ? 'Doctor verification rejected.' : 'Doctor verification revoked.');

        return redirect()->route('admin.doctors.show', $id)->with('success', $statusMessage);
    }

    /**
     * Verify hospital
     */
    public function verifyHospital(Request $request, $id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,pending',
            'notes' => 'nullable|string|max:1000',
        ]);

        $hospital = Hospital::findOrFail($id);
        $adminId = session('admin_id');

        $hospital->update([
            'verification_status' => $validated['status'],
            'verification_notes' => $validated['notes'] ?? null,
            'verified_at' => $validated['status'] === 'approved' ? now() : null,
            'verified_by' => $validated['status'] === 'approved' ? $adminId : null,
        ]);

        $statusMessage = $validated['status'] === 'approved' 
            ? 'Hospital verified successfully!' 
            : ($validated['status'] === 'rejected' ? 'Hospital verification rejected.' : 'Hospital verification revoked.');

        return redirect()->route('admin.hospitals.show', $id)->with('success', $statusMessage);
    }

    /**
     * Admin logout
     */
    public function logout()
    {
        session()->forget(['admin_id', 'admin_name', 'admin_email']);
        return redirect()->route('admin.login')->with('success', 'Logged out successfully!');
    }

    // Helper methods
    private function formatDoctorData(Doctor $doctor, bool $includeRelations = false)
    {
        $data = [
            'id' => $doctor->id,
            'name' => $doctor->name,
            'email' => $doctor->email,
            'phone_number' => $doctor->phone_number,
            'current_location' => $doctor->current_location,
            'profile_photo' => $doctor->profile_photo ? Storage::url($doctor->profile_photo) : null,
            'professional_achievements' => $doctor->professional_achievements,
            'medical_council_reg_no' => $doctor->medical_council_reg_no,
            'qualifications' => $doctor->qualifications,
            'specialization' => $doctor->specialization,
            'experience' => $doctor->experience,
            'current_hospital' => $doctor->current_hospital,
            'preferred_work_type' => $doctor->preferred_work_type,
            'preferred_location' => $doctor->preferred_location,
            'degree_certificate' => $doctor->degree_certificate ? Storage::url($doctor->degree_certificate) : null,
            'id_proof' => $doctor->id_proof ? Storage::url($doctor->id_proof) : null,
            'medical_registration_certificate' => $doctor->medical_registration_certificate ? Storage::url($doctor->medical_registration_certificate) : null,
            'verification_status' => $doctor->verification_status ?? 'pending',
            'verification_notes' => $doctor->verification_notes,
            'verified_at' => $doctor->verified_at,
            'verified_by' => $doctor->verified_by,
            'created_at' => $doctor->created_at,
            'updated_at' => $doctor->updated_at,
        ];

        if ($includeRelations) {
            $data['job_applications'] = $doctor->jobApplications;
            $data['job_sessions'] = $doctor->jobSessions;
            $data['ratings'] = $doctor->ratings;
        }

        return $data;
    }

    private function formatHospitalData(Hospital $hospital, bool $includeRelations = false)
    {
        $data = [
            'id' => $hospital->id,
            'name' => $hospital->name,
            'email' => $hospital->email,
            'phone_number' => $hospital->phone_number,
            'address' => $hospital->address,
            'logo_path' => $hospital->logo_path ? Storage::url($hospital->logo_path) : null,
            'latitude' => $hospital->latitude,
            'longitude' => $hospital->longitude,
            'license_number' => $hospital->license_number,
            'license_status' => $hospital->license_status,
            'license_verified_at' => $hospital->license_verified_at,
            'license_document' => $hospital->license_document ? Storage::url($hospital->license_document) : null,
            'verification_status' => $hospital->verification_status ?? 'pending',
            'verification_notes' => $hospital->verification_notes,
            'verified_at' => $hospital->verified_at,
            'verified_by' => $hospital->verified_by,
            'created_at' => $hospital->created_at,
            'updated_at' => $hospital->updated_at,
        ];

        if ($includeRelations) {
            $data['job_requirements'] = $hospital->jobRequirements;
            $data['job_sessions'] = $hospital->jobSessions;
            $data['payments'] = $hospital->payments;
        }

        return $data;
    }
}

