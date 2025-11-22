@extends('admin.layout')

@section('title', 'Doctor Details')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <div class="flex items-center text-sm text-gray-600">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-900">Dashboard</a>
            <span class="mx-2">›</span>
            <a href="{{ route('admin.doctors') }}" class="hover:text-gray-900">Doctors</a>
            <span class="mx-2">›</span>
            <span>Doctor Details</span>
        </div>
    </div>

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">Doctor Details</h1>
            <p class="text-base text-gray-700 mt-2">Complete doctor profile and information.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.doctors') }}" class="btn btn-outline">
                Back
            </a>
            <a href="{{ route('admin.doctors.edit', $doctor['id']) }}" class="btn btn-primary">
                Edit Doctor
            </a>
        </div>
    </div>

    <!-- Profile Header Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 mb-8">
        <div class="flex items-center gap-6">
            @if($doctor['profile_photo'])
            <img src="{{ $doctor['profile_photo'] }}" alt="{{ $doctor['name'] }}" class="w-24 h-24 rounded-full object-cover border-4 border-gray-200 shadow-sm">
            @else
            <div class="w-24 h-24 rounded-full bg-green-100 flex items-center justify-center border-4 border-green-200 shadow-sm">
                <span class="text-4xl">👨‍⚕️</span>
            </div>
            @endif
            <div class="flex-1">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">{{ $doctor['name'] }}</h2>
                <p class="text-base text-gray-700 mb-3">ID: DOC-{{ str_pad($doctor['id'], 6, '0', STR_PAD_LEFT) }}</p>
                @if($doctor['specialization'])
                <span class="inline-block bg-green-100 text-gray-900 px-4 py-2 rounded-full text-base font-semibold mt-1">{{ $doctor['specialization'] }}</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Personal Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">Personal Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Email Address</label>
                        <p class="text-base text-gray-900 font-medium">{{ $doctor['email'] }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Phone Number</label>
                        <p class="text-base text-gray-900 font-medium">{{ $doctor['phone_number'] ?? 'N/A' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Current Location</label>
                        <p class="text-base text-gray-900 font-medium">{{ $doctor['current_location'] ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">Professional Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Qualifications</label>
                        <p class="text-base text-gray-900 font-medium">{{ $doctor['qualifications'] ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Experience</label>
                        <p class="text-base text-gray-900 font-medium">{{ $doctor['experience'] ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Medical Council Reg No</label>
                        <p class="text-base text-gray-900 font-medium">{{ $doctor['medical_council_reg_no'] ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Current Hospital</label>
                        <p class="text-base text-gray-900 font-medium">{{ $doctor['current_hospital'] ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Preferred Work Type</label>
                        <p class="text-base text-gray-900 font-medium">{{ $doctor['preferred_work_type'] ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Preferred Location</label>
                        <p class="text-base text-gray-900 font-medium">{{ $doctor['preferred_location'] ?? 'N/A' }}</p>
                    </div>
                    @if($doctor['professional_achievements'])
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Professional Achievements</label>
                        <p class="text-base text-gray-900 leading-relaxed">{{ $doctor['professional_achievements'] }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Documents -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex justify-between items-center mb-6 pb-3 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900">Documents</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @if($doctor['degree_certificate'])
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 hover:bg-gray-100 transition">
                        <p class="text-base font-semibold text-gray-900 mb-2">📄 Degree Certificate</p>
                        <a href="{{ $doctor['degree_certificate'] }}" target="_blank" class="text-green-500 hover:text-green-600 text-base font-semibold inline-flex items-center">
                            View Document <span class="ml-1">→</span>
                        </a>
                    </div>
                    @endif
                    @if($doctor['id_proof'])
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 hover:bg-gray-100 transition">
                        <p class="text-base font-semibold text-gray-900 mb-2">🆔 ID Proof</p>
                        <a href="{{ $doctor['id_proof'] }}" target="_blank" class="text-green-500 hover:text-green-600 text-base font-semibold inline-flex items-center">
                            View Document <span class="ml-1">→</span>
                        </a>
                    </div>
                    @endif
                    @if($doctor['medical_registration_certificate'])
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 hover:bg-gray-100 transition">
                        <p class="text-base font-semibold text-gray-900 mb-2">📋 Medical Registration</p>
                        <a href="{{ $doctor['medical_registration_certificate'] }}" target="_blank" class="text-green-500 hover:text-green-600 text-base font-semibold inline-flex items-center">
                            View Document <span class="ml-1">→</span>
                        </a>
                    </div>
                    @endif
                    @if(!$doctor['degree_certificate'] && !$doctor['id_proof'] && !$doctor['medical_registration_certificate'])
                    <div class="md:col-span-3 text-center py-8">
                        <p class="text-gray-400 text-sm">No documents uploaded</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-8">
            <!-- Quick Info Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Quick Information</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-700 font-semibold uppercase tracking-wide mb-2">Registered</p>
                        <p class="text-base text-gray-900 font-medium">{{ \Carbon\Carbon::parse($doctor['created_at'])->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-700 font-semibold uppercase tracking-wide mb-2">Last Updated</p>
                        <p class="text-base text-gray-900 font-medium">{{ \Carbon\Carbon::parse($doctor['updated_at'])->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-700 font-semibold uppercase tracking-wide mb-2">Verification Status</p>
                        @if($doctor['verification_status'] === 'approved')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-gray-900">
                            <svg class="w-3 h-3 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Verified
                        </span>
                        @elseif($doctor['verification_status'] === 'rejected')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-900">
                            <svg class="w-3 h-3 mr-1 text-gray-900" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            Rejected
                        </span>
                        @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-50 text-gray-900 border border-gray-300">
                            <svg class="w-3 h-3 mr-1 text-gray-900" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Pending
                        </span>
                        @endif
                    </div>
                </div>
                
                <!-- Verification Actions -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Verification Actions</h3>
                    <div class="space-y-3">
                        @if($doctor['verification_status'] !== 'approved')
                        <form action="{{ route('admin.doctors.verify', $doctor['id']) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="btn btn-success btn-full">
                                Approve Verification
                            </button>
                        </form>
                        @endif
                        @if($doctor['verification_status'] !== 'rejected')
                        <form action="{{ route('admin.doctors.verify', $doctor['id']) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to reject this doctor?');">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="btn btn-danger btn-full">
                                Reject Verification
                            </button>
                        </form>
                        @endif
                        @if($doctor['verification_status'] === 'approved')
                        <form action="{{ route('admin.doctors.verify', $doctor['id']) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to revoke verification?');">
                            @csrf
                            <input type="hidden" name="status" value="pending">
                            <button type="submit" class="btn btn-warning btn-full">
                                Revoke Verification
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

