@extends('admin.layout')

@section('title', 'Create Doctor')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <div class="flex items-center text-sm text-gray-600">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-900">Dashboard</a>
            <span class="mx-2">›</span>
            <a href="{{ route('admin.doctors') }}" class="hover:text-gray-900">Doctors</a>
            <span class="mx-2">›</span>
            <span>Create Doctor</span>
        </div>
    </div>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Create New Doctor</h1>
        <p class="text-gray-600 mt-2">Add a new doctor to the system</p>
    </div>

    <form action="{{ route('admin.doctors.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        @csrf

        <!-- Basic Information -->
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">Basic Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Name *</label>
                    <input type="text" id="name" name="name" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('name') }}">
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">Email *</label>
                    <input type="email" id="email" name="email" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('email') }}">
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-900 mb-2">Password *</label>
                    <input type="password" id="password" name="password" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                </div>
                <div>
                    <label for="phone_number" class="block text-sm font-semibold text-gray-900 mb-2">Phone Number</label>
                    <input type="text" id="phone_number" name="phone_number" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('phone_number') }}">
                </div>
                <div>
                    <label for="current_location" class="block text-sm font-semibold text-gray-900 mb-2">Current Location</label>
                    <input type="text" id="current_location" name="current_location" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('current_location') }}">
                </div>
                <div>
                    <label for="profile_photo" class="block text-sm font-semibold text-gray-900 mb-2">Profile Photo</label>
                    <input type="file" id="profile_photo" name="profile_photo" accept="image/*" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                </div>
            </div>
        </div>

        <!-- Professional Information -->
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">Professional Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="qualifications" class="block text-sm font-semibold text-gray-900 mb-2">Qualifications</label>
                    <input type="text" id="qualifications" name="qualifications" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('qualifications') }}">
                </div>
                <div>
                    <label for="specialization" class="block text-sm font-semibold text-gray-900 mb-2">Specialization</label>
                    <input type="text" id="specialization" name="specialization" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('specialization') }}">
                </div>
                <div>
                    <label for="experience" class="block text-sm font-semibold text-gray-900 mb-2">Experience</label>
                    <input type="text" id="experience" name="experience" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('experience') }}">
                </div>
                <div>
                    <label for="medical_council_reg_no" class="block text-sm font-semibold text-gray-900 mb-2">Medical Council Reg No</label>
                    <input type="text" id="medical_council_reg_no" name="medical_council_reg_no" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('medical_council_reg_no') }}">
                </div>
                <div>
                    <label for="current_hospital" class="block text-sm font-semibold text-gray-900 mb-2">Current Hospital</label>
                    <input type="text" id="current_hospital" name="current_hospital" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('current_hospital') }}">
                </div>
                <div>
                    <label for="preferred_work_type" class="block text-sm font-semibold text-gray-900 mb-2">Preferred Work Type</label>
                    <input type="text" id="preferred_work_type" name="preferred_work_type" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('preferred_work_type') }}">
                </div>
                <div>
                    <label for="preferred_location" class="block text-sm font-semibold text-gray-900 mb-2">Preferred Location</label>
                    <input type="text" id="preferred_location" name="preferred_location" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                           value="{{ old('preferred_location') }}">
                </div>
                <div class="md:col-span-2">
                    <label for="professional_achievements" class="block text-sm font-semibold text-gray-900 mb-2">Professional Achievements</label>
                    <textarea id="professional_achievements" name="professional_achievements" rows="4" 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">{{ old('professional_achievements') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100">Documents</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="degree_certificate" class="block text-sm font-semibold text-gray-900 mb-2">Degree Certificate (PDF/Image)</label>
                    <input type="file" id="degree_certificate" name="degree_certificate" accept=".pdf,image/*" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                </div>
                <div>
                    <label for="id_proof" class="block text-sm font-semibold text-gray-900 mb-2">ID Proof (PDF/Image)</label>
                    <input type="file" id="id_proof" name="id_proof" accept=".pdf,image/*" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                </div>
                <div>
                    <label for="medical_registration_certificate" class="block text-sm font-semibold text-gray-900 mb-2">Medical Registration Certificate (PDF/Image)</label>
                    <input type="file" id="medical_registration_certificate" name="medical_registration_certificate" accept=".pdf,image/*" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                </div>
            </div>
        </div>

        <!-- Save Button at Bottom -->
        <div class="flex justify-end gap-4 pt-8 mt-8 border-t border-gray-100">
            <a href="{{ route('admin.doctors') }}" class="btn btn-outline">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                Save Doctor
            </button>
        </div>
    </form>
</div>
@endsection

