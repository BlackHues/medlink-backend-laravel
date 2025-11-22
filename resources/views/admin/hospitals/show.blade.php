@extends('admin.layout')

@section('title', 'Hospital Details')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <div class="flex items-center text-sm text-gray-600">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-900">Dashboard</a>
            <span class="mx-2">›</span>
            <a href="{{ route('admin.hospitals') }}" class="hover:text-gray-900">Hospitals</a>
            <span class="mx-2">›</span>
            <span>Hospital Details</span>
        </div>
    </div>

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">Hospital Details</h1>
            <p class="text-base text-gray-700 mt-2">Complete hospital profile and information.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.hospitals') }}" class="btn btn-outline">
                Back
            </a>
            <a href="{{ route('admin.hospitals.edit', $hospital['id']) }}" class="btn btn-primary">
                Edit Hospital
            </a>
        </div>
    </div>

    <!-- Profile Header Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-8">
        <div class="flex items-center gap-6">
            @if($hospital['logo_path'])
            <img src="{{ $hospital['logo_path'] }}" alt="{{ $hospital['name'] }}" class="w-24 h-24 rounded-lg object-cover border-4 border-gray-200 shadow-sm">
            @else
            <div class="w-24 h-24 rounded-lg bg-gray-100 flex items-center justify-center border-4 border-gray-200 shadow-sm">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            @endif
            <div class="flex-1">
                <h2 class="text-2xl font-bold text-gray-900 mb-1">{{ $hospital['name'] }}</h2>
                <p class="text-gray-600 mb-2">ID: HOS-{{ str_pad($hospital['id'], 6, '0', STR_PAD_LEFT) }}</p>
                @php
                    $statusColors = [
                        'verified' => 'bg-green-100 text-gray-900',
                        'pending' => 'bg-gray-50 text-gray-900 border border-gray-300',
                        'rejected' => 'bg-gray-100 text-gray-900',
                    ];
                    $statusColor = $statusColors[$hospital['license_status'] ?? 'pending'] ?? 'bg-gray-50 text-gray-900 border border-gray-300';
                @endphp
                <span class="inline-flex items-center px-4 py-1 rounded-full text-sm font-semibold mt-1 {{ $statusColor }}">
                    @if(($hospital['license_status'] ?? 'pending') === 'verified')
                    <svg class="w-3 h-3 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    @endif
                    License: {{ ucfirst($hospital['license_status'] ?? 'Pending') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Contact Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">Contact Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Email Address</label>
                        <p class="text-gray-900 font-medium">{{ $hospital['email'] }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Phone Number</label>
                        <p class="text-gray-900 font-medium">{{ $hospital['phone_number'] ?? 'N/A' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Address</label>
                        <p class="text-gray-900 font-medium">{{ $hospital['address'] ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- Location Information -->
            @if($hospital['latitude'] || $hospital['longitude'])
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">Location Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Latitude</label>
                        <p class="text-gray-900 font-medium">{{ $hospital['latitude'] ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Longitude</label>
                        <p class="text-gray-900 font-medium">{{ $hospital['longitude'] ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- License Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">License Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">License Number</label>
                        <p class="text-gray-900 font-medium">{{ $hospital['license_number'] ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">License Status</label>
                        @php
                            $statusColors = [
                                'verified' => 'bg-green-100 text-gray-900',
                                'pending' => 'bg-gray-50 text-gray-900 border border-gray-300',
                                'rejected' => 'bg-gray-100 text-gray-900',
                            ];
                            $statusColor = $statusColors[$hospital['license_status'] ?? 'pending'] ?? 'bg-gray-50 text-gray-900 border border-gray-300';
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $statusColor }}">
                            @if(($hospital['license_status'] ?? 'pending') === 'verified')
                            <svg class="w-3 h-3 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            @endif
                            {{ ucfirst($hospital['license_status'] ?? 'Pending') }}
                        </span>
                    </div>
                    @if($hospital['license_verified_at'])
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Verified At</label>
                        <p class="text-gray-900 font-medium">{{ \Carbon\Carbon::parse($hospital['license_verified_at'])->format('M d, Y h:i A') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Documents -->
            @if($hospital['license_document'])
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex justify-between items-center mb-6 pb-3 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900">Documents</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 hover:bg-gray-100 transition">
                        <p class="text-sm font-semibold text-gray-900 mb-2">License Document</p>
                        <a href="{{ $hospital['license_document'] }}" target="_blank" class="text-gray-700 hover:text-gray-900 text-sm font-medium inline-flex items-center">
                            View Document <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="space-y-8">
            <!-- Quick Info Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Information</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase tracking-wide mb-1">Registered</p>
                        <p class="text-gray-900 font-medium">{{ \Carbon\Carbon::parse($hospital['created_at'])->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase tracking-wide mb-1">Last Updated</p>
                        <p class="text-gray-900 font-medium">{{ \Carbon\Carbon::parse($hospital['updated_at'])->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase tracking-wide mb-1">Verification Status</p>
                        @if($hospital['verification_status'] === 'approved')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-gray-900">
                            <svg class="w-3 h-3 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Verified
                        </span>
                        @elseif($hospital['verification_status'] === 'rejected')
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
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Verification Actions</h3>
                    <div class="space-y-3">
                        @if($hospital['verification_status'] !== 'approved')
                        <form action="{{ route('admin.hospitals.verify', $hospital['id']) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="btn btn-success btn-full">
                                Approve Verification
                            </button>
                        </form>
                        @endif
                        @if($hospital['verification_status'] !== 'rejected')
                        <form action="{{ route('admin.hospitals.verify', $hospital['id']) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to reject this hospital?');">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="btn btn-danger btn-full">
                                Reject Verification
                            </button>
                        </form>
                        @endif
                        @if($hospital['verification_status'] === 'approved')
                        <form action="{{ route('admin.hospitals.verify', $hospital['id']) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to revoke verification?');">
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

