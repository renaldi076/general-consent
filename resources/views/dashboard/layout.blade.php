<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - RS Tk.IV Guntur</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar-expanded { width: 256px; }
        .sidebar-collapsed { width: 70px; }
        .main-expanded { margin-left: 256px; }
        .main-collapsed { margin-left: 70px; }
        .sidebar-transition { transition: width 0.3s ease; }
        .main-transition { transition: margin-left 0.3s ease; }
        @media (max-width: 1023px) {
            .main-expanded, .main-collapsed { margin-left: 0; }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased"
      x-data="{ sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true', mobileOpen: false }"
      x-init="$watch('sidebarCollapsed', val => localStorage.setItem('sidebarCollapsed', val))">
    <div class="min-h-screen flex">

        <!-- Mobile Overlay -->
        <div x-show="mobileOpen" @click="mobileOpen = false" class="fixed inset-0 bg-black/40 z-40 lg:hidden" x-transition.opacity></div>

        <!-- Sidebar -->
        <aside class="sidebar-transition fixed h-full z-50 bg-white border-r border-gray-200 flex flex-col"
               :class="[sidebarCollapsed ? 'sidebar-collapsed' : 'sidebar-expanded', mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']">

            <!-- Header -->
            <div class="p-4 border-b border-gray-200 flex items-center" :class="sidebarCollapsed ? 'justify-center' : 'justify-between'">
                <div class="flex items-center space-x-2" x-show="!sidebarCollapsed">
                    <div class="w-8 h-8 bg-blue-700 rounded-lg flex items-center justify-center shrink-0">
<img src="{{ asset('assets/img/rsc_white_1.png') }}" alt="Logo RS Guntur" class="w-6 h-6 object-contain">
                    </div>
                    <div class="min-w-0">
                        <span class="font-bold text-gray-800 text-sm block truncate">Rumah Sakit</span>
                        <span class="font-bold text-gray-800 text-xs block truncate">Guntur</span>
                    </div>
                </div>
                <div x-show="sidebarCollapsed" class="w-8 h-8 bg-blue-700 rounded-lg flex items-center justify-center">
                    <img src="{{ asset('assets/img/rsc_white_1.png') }}" alt="Logo RS Guntur" class="w-6 h-6 object-contain">
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-3 space-y-1 overflow-y-auto" x-data="{ openData: {{ request()->routeIs('dashboard.consent-forms*') ? 'true' : 'false' }}, openForm: {{ request()->routeIs('dashboard.form*') ? 'true' : 'false' }} }">

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-100' }}" :title="sidebarCollapsed ? 'Dashboard' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="ml-3" x-show="!sidebarCollapsed">Dashboard</span>
                </a>

                <!-- Menu Data -->
                <div>
                    <button @click="openData = !openData" class="w-full flex items-center justify-between px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('dashboard.consent-forms*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-100' }}" :title="sidebarCollapsed ? 'Data' : ''">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                            <span class="ml-3" x-show="!sidebarCollapsed">Data</span>
                        </div>
                        <svg x-show="!sidebarCollapsed" :class="openData ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openData && !sidebarCollapsed" x-collapse class="ml-8 mt-1 space-y-1">
                        <a href="{{ route('dashboard.consent-forms') }}" class="block px-3 py-2 text-sm rounded-lg {{ request()->routeIs('dashboard.consent-forms*') ? 'text-blue-700 font-medium bg-blue-50' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-700' }}">
                            Data General Consent
                        </a>
                        <span class="block px-3 py-2 text-sm text-gray-400 cursor-default">Data Lainnya (segera)</span>
                    </div>
                </div>

                <!-- Menu Form -->
                <div>
                    <button @click="openForm = !openForm" class="w-full flex items-center justify-between px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('dashboard.form*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-100' }}" :title="sidebarCollapsed ? 'Form' : ''">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span class="ml-3" x-show="!sidebarCollapsed">Form</span>
                        </div>
                        <svg x-show="!sidebarCollapsed" :class="openForm ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openForm && !sidebarCollapsed" x-collapse class="ml-8 mt-1 space-y-1">
                        <a href="{{ route('consent.create') }}" target="_blank" class="block px-3 py-2 text-sm rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700">
                            Form General Consent
                        </a>
                        <span class="block px-3 py-2 text-sm text-gray-400 cursor-default">Form Lainnya (segera)</span>
                    </div>
                </div>

                <!-- Kelola User (admin only) -->
                @if(Auth::user()->isAdmin())
                <a href="{{ route('dashboard.users') }}" class="flex items-center px-3 py-2.5 text-sm rounded-lg {{ request()->routeIs('dashboard.users*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-100' }}" :title="sidebarCollapsed ? 'Kelola User' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span class="ml-3" x-show="!sidebarCollapsed">Kelola User</span>
                </a>
                @endif
            </nav>

            <!-- Footer / User Info -->
            <div class="p-3 border-t border-gray-200">
                <div class="flex items-center" :class="sidebarCollapsed ? 'justify-center' : 'justify-between'">
                    <div x-show="!sidebarCollapsed">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition" title="Keluar">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 main-transition" :class="sidebarCollapsed ? 'main-collapsed' : 'main-expanded'">
            <!-- Top bar -->
            <div class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <!-- Toggle Sidebar Button -->
                    <button @click="sidebarCollapsed = !sidebarCollapsed" class="hidden lg:flex p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition" title="Toggle Sidebar">
                        <svg x-show="!sidebarCollapsed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
                        <svg x-show="sidebarCollapsed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                    </button>
                    <!-- Mobile Toggle -->
                    <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-lg font-semibold text-gray-800">@yield('title', 'Dashboard')</h1>
                </div>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="mx-6 mt-4">
                <div class="bg-green-50 border border-green-200 rounded-lg p-3 flex items-center justify-between">
                    <span class="text-sm text-green-800">{{ session('success') }}</span>
                    <button @click="show = false" class="text-green-600 hover:text-green-800"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
                </div>
            </div>
            @endif
            @if(session('error'))
            <div x-data="{ show: true }" x-show="show" class="mx-6 mt-4">
                <div class="bg-red-50 border border-red-200 rounded-lg p-3 flex items-center justify-between">
                    <span class="text-sm text-red-800">{{ session('error') }}</span>
                    <button @click="show = false" class="text-red-600 hover:text-red-800"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg></button>
                </div>
            </div>
            @endif

            <div class="p-6">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
