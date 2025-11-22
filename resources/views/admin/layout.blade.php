<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Alverstone MedLink</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inria+Sans:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&family=Quicksand:wght@300..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Quicksand', 'Inria Sans', 'Roboto', sans-serif;
        }
        body {
            font-family: 'Quicksand', 'Inria Sans', 'Roboto', sans-serif;
            background-color: #ffffff;
            font-size: 15px;
            line-height: 1.6;
        }
        /* Improved Typography for Readability */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 600;
            line-height: 1.4;
        }
        p, span, div, label {
            color: #1f2937;
        }
        .text-gray-600 {
            color: #4b5563 !important;
        }
        .text-gray-700 {
            color: #374151 !important;
        }
        .text-gray-900 {
            color: #111827 !important;
        }
        .sidebar {
            background: #1a1f2e;
        }
        .sidebar-link {
            transition: all 0.2s ease;
            position: relative;
            color: #ffffff !important;
            margin-bottom: 0.25rem;
        }
        .sidebar-link svg {
            color: #ffffff !important;
        }
        .sidebar-link span {
            color: #ffffff !important;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.12);
        }
        .sidebar-link.active {
            background-color: rgba(34, 197, 94, 0.2);
            border-left: 3px solid #22c55e;
        }
        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background-color: #22c55e;
            border-radius: 0 2px 2px 0;
        }
        .sidebar-link.active svg {
            color: #22c55e !important;
        }
        .sidebar-link.active span {
            color: #ffffff !important;
            font-weight: 600;
        }
        .user-popup {
            background: #ffffff;
            border-left: 1px solid #e5e7eb;
        }
        .avatar-circle {
            background: #22c55e;
        }
        /* Three Color System: Dark, White, Green */
        /* Card Styles */
        .stat-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 1.5rem;
            transition: all 0.2s ease;
        }
        .stat-card:hover {
            border-color: #22c55e;
            box-shadow: 0 1px 3px rgba(34, 197, 94, 0.1);
        }
        .stat-card-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            background: #f0fdf4;
            color: #22c55e;
        }
        
        /* Unified Button Styles - Only Dark, White, Green */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            border: none;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
            line-height: 1.5;
        }
        .btn:focus {
            outline: none;
            ring: 2px;
            ring-offset: 2px;
        }
        /* Primary - Green */
        .btn-primary {
            background: #22c55e;
            color: #ffffff;
        }
        .btn-primary:hover {
            background: #16a34a;
        }
        /* Success - Green (same as primary) */
        .btn-success {
            background: #22c55e;
            color: #ffffff;
        }
        .btn-success:hover {
            background: #16a34a;
        }
        /* Danger - Dark */
        .btn-danger {
            background: #1a1f2e;
            color: #ffffff;
        }
        .btn-danger:hover {
            background: #0f1419;
        }
        /* Warning - Dark with green border */
        .btn-warning {
            background: #ffffff;
            color: #1a1f2e;
            border: 1px solid #22c55e;
        }
        .btn-warning:hover {
            background: #f0fdf4;
            border-color: #16a34a;
        }
        /* Secondary - Dark */
        .btn-secondary {
            background: #1a1f2e;
            color: #ffffff;
        }
        .btn-secondary:hover {
            background: #0f1419;
        }
        /* Outline - White with dark border */
        .btn-outline {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            color: #1a1f2e;
        }
        .btn-outline:hover {
            background: #f9fafb;
            border-color: #22c55e;
            color: #22c55e;
        }
        /* Link - Green */
        .btn-link {
            background: transparent;
            color: #22c55e;
            padding: 0.5rem 0.75rem;
        }
        .btn-link:hover {
            color: #16a34a;
            text-decoration: underline;
        }
        .btn-sm {
            padding: 0.625rem 1.25rem;
            font-size: 0.875rem;
        }
        .btn-lg {
            padding: 0.875rem 1.75rem;
            font-size: 1rem;
        }
        .btn-full {
            width: 100%;
        }
    </style>
</head>
<body class="bg-white">
    @if(session('admin_id'))
    <div class="flex h-screen overflow-hidden">
        <!-- Dark Sidebar -->
        <aside class="w-64 sidebar text-white z-10 flex flex-col">
            <!-- Logo Section -->
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg bg-green-500 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-white">Accounts</h1>
                        <p class="text-sm text-white/80">Admin Panel</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 mt-6 px-3 space-y-2 overflow-y-auto">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link block px-4 py-3.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="flex items-center">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <span class="font-medium text-base">Dashboard</span>
                        </span>
                    </a>

                <!-- Security Section -->
                    <div class="mt-8 mb-3">
                        <p class="px-4 text-sm font-semibold text-white uppercase tracking-wider mb-3">Management</p>
                    </div>

                    <!-- Doctors -->
                    <a href="{{ route('admin.doctors') }}" class="sidebar-link block px-4 py-3.5 rounded-lg {{ request()->routeIs('admin.doctors*') ? 'active' : '' }}">
                        <span class="flex items-center">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="font-medium text-base">Doctors</span>
                            @if(request()->routeIs('admin.doctors*'))
                            <span class="ml-auto w-2 h-2 bg-green-500 rounded-full"></span>
                            @endif
                        </span>
                    </a>

                    <!-- Hospitals -->
                    <a href="{{ route('admin.hospitals') }}" class="sidebar-link block px-4 py-3.5 rounded-lg {{ request()->routeIs('admin.hospitals*') ? 'active' : '' }}">
                        <span class="flex items-center">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="font-medium text-base">Hospitals</span>
                            @if(request()->routeIs('admin.hospitals*'))
                            <span class="ml-auto w-2 h-2 bg-green-500 rounded-full"></span>
                            @endif
                        </span>
                    </a>

            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 overflow-y-auto bg-white">
            <!-- Top Bar -->
            <div class="sticky top-0 z-20 bg-white border-b border-gray-200 px-8 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">@yield('title', 'Dashboard')</h1>
                        <p class="text-sm text-gray-600 mt-1">@yield('subtitle', '')</p>
                    </div>
                    <button onclick="toggleUserPopup()" class="flex items-center space-x-3 hover:bg-gray-50 px-4 py-2 rounded-lg transition">
                        <div class="avatar-circle w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold">
                            {{ strtoupper(substr(session('admin_name'), 0, 1)) }}
                        </div>
                        <div class="text-left hidden md:block">
                            <p class="text-sm font-semibold text-gray-900">{{ session('admin_name') }}</p>
                            <p class="text-xs text-gray-600">{{ session('admin_email') }}</p>
                        </div>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-gray-900 px-4 py-3 rounded mb-6 shadow-sm">
                    <div class="flex items-center">
                        <svg class="mr-2 w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="bg-gray-50 border-l-4 border-gray-900 text-gray-900 px-4 py-3 rounded mb-6 shadow-sm">
                    <div class="flex items-center">
                        <svg class="mr-2 w-5 h-5 text-gray-900" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                </div>
                @endif

                @yield('content')
            </div>
        </div>

        <!-- User Profile Popup (Right Side) -->
        <div id="userPopup" class="hidden fixed right-0 top-0 h-full w-80 user-popup shadow-2xl z-30">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-gray-900">Account</h2>
                    <button onclick="toggleUserPopup()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- User Info -->
                <div class="mb-6">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="avatar-circle w-16 h-16 rounded-full flex items-center justify-center text-white font-bold text-xl">
                            {{ strtoupper(substr(session('admin_name'), 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">{{ session('admin_name') }}</h3>
                            <p class="text-sm text-gray-600">{{ session('admin_email') }}</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 mb-4">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                            </svg>
                            <p class="text-sm text-gray-900 font-medium">Your account is in the India data center.</p>
                        </div>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-full">
                            Sign Out
                        </button>
                    </form>
                </div>

                <!-- Help Documents -->
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">HELP DOCUMENTS</h3>
                    <div class="space-y-3">
                        <a href="#" class="flex items-center space-x-3 text-gray-700 hover:text-gray-900 py-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <span class="text-sm font-medium">User Guide</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 text-gray-700 hover:text-gray-900 py-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                            <span class="text-sm font-medium">Developer Guide</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 text-gray-700 hover:text-gray-900 py-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                            <span class="text-sm font-medium">FAQs</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 text-gray-700 hover:text-gray-900 py-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <span class="text-sm font-medium">Best Practices for Security</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleUserPopup() {
            const popup = document.getElementById('userPopup');
            if (popup) {
                popup.classList.toggle('hidden');
            }
        }

        // Close popup when clicking outside
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('click', function(event) {
                const popup = document.getElementById('userPopup');
                if (popup) {
                    const button = event.target.closest('[onclick="toggleUserPopup()"]');
                    if (!popup.contains(event.target) && !button && !popup.classList.contains('hidden')) {
                        popup.classList.add('hidden');
                    }
                }
            });
        });
    </script>
    @else
        @yield('content')
    @endif
</body>
</html>

