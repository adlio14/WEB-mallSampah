<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MallSampah') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 bg-emerald-700 text-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 lg:inset-0 shadow-xl">
            <div class="flex items-center justify-center h-20 border-b border-emerald-600 bg-emerald-800">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-12 w-auto mr-3">
                <span class="text-3xl font-bold tracking-wider">Mall<span class="text-emerald-300">Sampah</span></span>
            </div>
            <nav class="mt-5 px-2">
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-2 py-2 text-base leading-6 font-medium rounded-md hover:bg-emerald-600 focus:outline-none focus:bg-emerald-600 transition ease-in-out duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600' : '' }}">
                        <svg class="mr-4 h-6 w-6 text-emerald-200 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        Dashboard Admin
                    </a>
                    <a href="{{ route('admin.wastes.index') }}" class="mt-1 group flex items-center px-2 py-2 text-base leading-6 font-medium rounded-md hover:bg-emerald-600 focus:outline-none focus:bg-emerald-600 transition ease-in-out duration-150 {{ request()->routeIs('admin.wastes.*') ? 'bg-emerald-600' : '' }}">
                        <svg class="mr-4 h-6 w-6 text-emerald-200 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Verifikasi Sampah
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="mt-1 group flex items-center px-2 py-2 text-base leading-6 font-medium rounded-md hover:bg-emerald-600 focus:outline-none focus:bg-emerald-600 transition ease-in-out duration-150 {{ request()->routeIs('admin.products.*') ? 'bg-emerald-600' : '' }}">
                        <svg class="mr-4 h-6 w-6 text-emerald-200 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Kelola Produk
                    </a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="group flex items-center px-2 py-2 text-base leading-6 font-medium rounded-md hover:bg-emerald-600 focus:outline-none focus:bg-emerald-600 transition ease-in-out duration-150 {{ request()->routeIs('user.dashboard') ? 'bg-emerald-600' : '' }}">
                        <svg class="mr-4 h-6 w-6 text-emerald-200 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('user.wastes.create') }}" class="mt-1 group flex items-center px-2 py-2 text-base leading-6 font-medium rounded-md hover:bg-emerald-600 focus:outline-none focus:bg-emerald-600 transition ease-in-out duration-150 {{ request()->routeIs('user.wastes.create') ? 'bg-emerald-600' : '' }}">
                        <svg class="mr-4 h-6 w-6 text-emerald-200 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Ajukan Setor Sampah
                    </a>
                    <a href="{{ route('user.reports.index') }}" class="mt-1 group flex items-center px-2 py-2 text-base leading-6 font-medium rounded-md hover:bg-emerald-600 focus:outline-none focus:bg-emerald-600 transition ease-in-out duration-150 {{ request()->routeIs('user.reports.*') ? 'bg-emerald-600' : '' }}">
                        <svg class="mr-4 h-6 w-6 text-emerald-200 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 00-4-4H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm10 0v-2a4 4 0 00-4-4h-1a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zM9 7a4 4 0 11-8 0 4 4 0 018 0zm10 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        Riwayat Aktivitas
                    </a>
                    <a href="{{ route('user.products.index') }}" class="mt-1 group flex items-center px-2 py-2 text-base leading-6 font-medium rounded-md hover:bg-emerald-600 focus:outline-none focus:bg-emerald-600 transition ease-in-out duration-150 {{ request()->routeIs('user.products.*') || request()->routeIs('user.checkout.*') ? 'bg-emerald-600' : '' }}">
                        <svg class="mr-4 h-6 w-6 text-emerald-200 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Beli Produk
                    </a>
                    <a href="{{ route('user.vouchers.index') }}" class="mt-1 group flex items-center px-2 py-2 text-base leading-6 font-medium rounded-md hover:bg-emerald-600 focus:outline-none focus:bg-emerald-600 transition ease-in-out duration-150 {{ request()->routeIs('user.vouchers.index') ? 'bg-emerald-600' : '' }}">
                        <svg class="mr-4 h-6 w-6 text-emerald-200 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                        Tukar Voucher
                    </a>
                    <a href="{{ route('user.vouchers.my') }}" class="mt-1 group flex items-center px-2 py-2 text-base leading-6 font-medium rounded-md hover:bg-emerald-600 focus:outline-none focus:bg-emerald-600 transition ease-in-out duration-150 {{ request()->routeIs('user.vouchers.my') ? 'bg-emerald-600' : '' }}">
                        <svg class="mr-4 h-6 w-6 text-emerald-200 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Voucher Saya
                    </a>
                @endif
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col w-0 overflow-hidden">
            <!-- Topbar -->
            <header class="flex-shrink-0 relative h-16 bg-white shadow flex items-center justify-between px-4 sm:px-6 lg:px-8 z-20">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 focus:outline-none focus:text-gray-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    @isset($header)
                        <h1 class="ml-4 text-2xl font-semibold text-gray-900">{{ $header }}</h1>
                    @endisset
                </div>
                <div class="flex items-center">
                    <!-- Profile Dropdown -->
                    <div x-data="{ dropdownOpen: false }" class="relative ml-3">
                        <div>
                            <button @click="dropdownOpen = !dropdownOpen" class="flex items-center max-w-xs text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500" id="user-menu" aria-haspopup="true">
                                <span class="sr-only">Open user menu</span>
                                <div class="h-8 w-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="ml-3 text-gray-700 text-sm font-medium">{{ Auth::user()->name }}</span>
                                <svg class="ml-1 h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5" role="menu" aria-orientation="vertical" aria-labelledby="user-menu">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main view -->
            <main class="flex-1 relative overflow-y-auto focus:outline-none bg-gray-50">
                <div class="py-6">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                        @if(session('success'))
                            <div class="mb-4 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded relative" role="alert">
                                <span class="block sm:inline">{{ session('success') }}</span>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                                <span class="block sm:inline">{{ session('error') }}</span>
                            </div>
                        @endif

                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
