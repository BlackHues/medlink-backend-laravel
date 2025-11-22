@extends('admin.layout')

@section('title', 'Admin Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-lg shadow-lg border border-gray-200">
        <div class="text-center">
            <div class="mx-auto h-16 w-16 bg-gray-900 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">
                Admin Login
            </h2>
            <p class="mt-2 text-sm text-gray-600 font-medium">
                MedLink Administration Panel
            </p>
        </div>
        <form class="mt-8 space-y-6" action="{{ route('admin.login') }}" method="POST">
            @csrf
            @if($errors->any())
            <div class="bg-gray-50 border-l-4 border-gray-900 text-gray-900 px-4 py-3 rounded">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required 
                           class="appearance-none relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-400 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 sm:text-sm transition" 
                           placeholder="admin@medlink.com" value="{{ old('email', 'admin@medlink.com') }}">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required 
                           class="appearance-none relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-400 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 sm:text-sm transition" 
                           placeholder="Enter your password" value="{{ old('password', 'Admin@MedLink2024!') }}">
                </div>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <p class="text-sm text-gray-700">
                    <strong class="font-semibold">Default Credentials:</strong><br>
                    <span class="mt-2 inline-block">Email: <code class="bg-gray-100 px-2 py-1 rounded text-gray-800">admin@medlink.com</code></span><br>
                    <span class="mt-1 inline-block">Password: <code class="bg-gray-100 px-2 py-1 rounded text-gray-800">Admin@MedLink2024!</code></span>
                </p>
            </div>

            <div>
                <button type="submit" class="btn btn-primary btn-full">
                    Sign in
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

