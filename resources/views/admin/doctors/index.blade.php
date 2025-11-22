@extends('admin.layout')

@section('title', 'Doctors')

@section('content')
<div>
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center text-sm text-gray-600 mb-2">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-900">Dashboard</a>
            <span class="mx-2">›</span>
            <span>Doctors</span>
        </div>
        <div class="flex justify-between items-center">
            <h1 class="text-4xl font-bold text-gray-900">Doctors Management</h1>
            <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
                Add Doctor
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Profile</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Specialization</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Verification</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Registered</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($doctors as $doctor)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($doctor['profile_photo'])
                            <img src="{{ $doctor['profile_photo'] }}" alt="{{ $doctor['name'] }}" class="h-12 w-12 rounded-full object-cover border-2 border-gray-200">
                            @else
                            <div class="h-12 w-12 rounded-full bg-gray-100 flex items-center justify-center border-2 border-gray-200">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-base font-semibold text-gray-900">{{ $doctor['name'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-base text-gray-700">{{ $doctor['email'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($doctor['specialization'])
                            <span class="text-sm font-medium text-gray-900 bg-gray-100 px-3 py-1.5 rounded-full">{{ $doctor['specialization'] }}</span>
                            @else
                            <span class="text-sm text-gray-500">N/A</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($doctor['verification_status'] === 'approved')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-green-100 text-gray-900">
                                <svg class="w-3 h-3 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Verified
                            </span>
                            @elseif($doctor['verification_status'] === 'rejected')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-900">
                                <svg class="w-3 h-3 mr-1 text-gray-900" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                Rejected
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-gray-50 text-gray-900 border border-gray-300">
                                <svg class="w-3 h-3 mr-1 text-gray-900" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                                Pending
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($doctor['created_at'])->format('M d, Y') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.doctors.show', $doctor['id']) }}" class="btn btn-outline btn-sm">View</a>
                                <a href="{{ route('admin.doctors.edit', $doctor['id']) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form action="{{ route('admin.doctors.delete', $doctor['id']) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this doctor?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <p class="text-gray-500 text-lg mb-2 font-medium">No doctors found.</p>
                                <a href="{{ route('admin.doctors.create') }}" class="text-gray-700 hover:text-gray-900 font-medium inline-flex items-center">Add your first doctor <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

