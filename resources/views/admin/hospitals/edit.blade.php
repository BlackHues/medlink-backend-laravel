@extends('admin.layout')

@section('title', 'Edit Hospital')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <div class="flex items-center text-sm text-gray-600">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-900">Dashboard</a>
            <span class="mx-2">›</span>
            <a href="{{ route('admin.hospitals') }}" class="hover:text-gray-900">Hospitals</a>
            <span class="mx-2">›</span>
            <span>Edit Hospital</span>
        </div>
    </div>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Hospital</h1>
        <p class="text-gray-600 mt-2">Update hospital information</p>
    </div>

    <form action="{{ route('admin.hospitals.update', $hospital['id']) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
        @csrf
        @method('PUT')

        <!-- Basic Information -->
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">Basic Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Hospital Name *</label>
                    <input type="text" id="name" name="name" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition"
                           value="{{ old('name', $hospital['name']) }}">
                    @error('name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                    <input type="email" id="email" name="email" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition"
                           value="{{ old('email', $hospital['email']) }}">
                    @error('email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password (Leave blank to keep current)</label>
                    <input type="password" id="password" name="password" minlength="6"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition">
                    @error('password')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone_number" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                    <input type="text" id="phone_number" name="phone_number" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition"
                           value="{{ old('phone_number', $hospital['phone_number']) }}">
                    @error('phone_number')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Address</label>
                    <textarea id="address" name="address" rows="3" 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition">{{ old('address', $hospital['address']) }}</textarea>
                    @error('address')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="logo_path" class="block text-sm font-semibold text-gray-700 mb-2">Hospital Logo</label>
                    @if($hospital['logo_path'])
                    <div class="mb-3">
                        <img src="{{ $hospital['logo_path'] }}" alt="Current logo" class="w-20 h-20 rounded-lg object-cover border-2 border-gray-200">
                        <p class="text-xs text-gray-600 mt-2 font-medium">Current logo</p>
                    </div>
                    @endif
                    <input type="file" id="logo_path" name="logo_path" accept="image/*" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition">
                    @error('logo_path')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Location Information -->
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">Location Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="latitude" class="block text-sm font-semibold text-gray-700 mb-2">Latitude</label>
                    <input type="number" id="latitude" name="latitude" step="any" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition"
                           value="{{ old('latitude', $hospital['latitude']) }}">
                    @error('latitude')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="longitude" class="block text-sm font-semibold text-gray-700 mb-2">Longitude</label>
                    <input type="number" id="longitude" name="longitude" step="any" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition"
                           value="{{ old('longitude', $hospital['longitude']) }}">
                    @error('longitude')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- License Information -->
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200">License Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="license_number" class="block text-sm font-semibold text-gray-700 mb-2">License Number</label>
                    <input type="text" id="license_number" name="license_number" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition"
                           value="{{ old('license_number', $hospital['license_number']) }}">
                    @error('license_number')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="license_status" class="block text-sm font-semibold text-gray-700 mb-2">License Status</label>
                    <select id="license_status" name="license_status" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition">
                        <option value="pending" {{ old('license_status', $hospital['license_status'] ?? 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ old('license_status', $hospital['license_status']) == 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ old('license_status', $hospital['license_status']) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    @error('license_status')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="license_document" class="block text-sm font-semibold text-gray-700 mb-2">License Document (PDF/Image)</label>
                    @if($hospital['license_document'])
                    <div class="mb-3">
                        <a href="{{ $hospital['license_document'] }}" target="_blank" class="text-gray-700 hover:text-gray-900 text-sm font-medium inline-flex items-center">
                            View Current Document <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                    @endif
                    <input type="file" id="license_document" name="license_document" accept=".pdf,image/*" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition">
                    @error('license_document')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Save Button at Bottom -->
        <div class="flex justify-end gap-4 pt-8 mt-8 border-t border-gray-200">
            <a href="{{ route('admin.hospitals') }}" class="btn btn-outline">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                Update Hospital
            </button>
        </div>
    </form>
</div>
@endsection

