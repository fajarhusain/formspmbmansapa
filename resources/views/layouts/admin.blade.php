<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">

        <!-- Backdrop for Mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            x-transition:enter="transition-all ease-in-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition-all ease-in-out duration-300"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm z-20 md:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-72 bg-gradient-to-b from-gray-900 to-gray-800 text-white transition-all duration-300 ease-in-out md:translate-x-0 md:static md:inset-0 md:flex md:flex-col transform shadow-xl">

            <!-- Sidebar Header -->
            <div class="relative p-5 border-b border-gray-700/50">
                <!-- Background Pattern -->
                <div class="absolute inset-0 bg-gradient-to-br from-blue-600/10 to-purple-600/10 opacity-30"></div>

                <div class="relative flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <!-- Logo with Glow Effect -->
                        <div class="relative">
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full blur opacity-30 animate-pulse">
                            </div>
                            <img src="{{ asset('images/' . \App\Models\Setting::getValue('app_logo', 'default.png')) }}"
                                class="relative h-12 w-12 rounded-full object-cover ring-2 ring-gray-800 shadow-lg"
                                alt="Logo">
                        </div>

                        <div>
                            <h1
                                class="text-lg font-bold leading-tight bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                                SPMB Admin
                            </h1>
                            <p class="text-xs text-gray-300 leading-none font-medium">
                                {{ \App\Models\Setting::getValue('school_name') }}
                            </p>
                        </div>
                    </div>

                    <!-- Close Button (Mobile) -->
                    <button @click="sidebarOpen = false"
                        class="md:hidden p-2 bg-gray-800/50 rounded-lg hover:bg-gray-700 transition-colors">
                        <x-heroicon-o-x-mark class="w-5 h-5 text-gray-300 hover:text-white" />
                    </button>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 overflow-y-auto py-6 px-3">
                <div class="space-y-1">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 
                      {{ request()->routeIs('admin.dashboard') 
                         ? 'bg-gradient-to-r from-blue-600 to-blue-700 shadow-lg shadow-blue-500/20' 
                         : 'hover:bg-gray-800/50 hover:translate-x-1' }}">
                        <div
                            class="relative p-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : 'bg-gray-800 group-hover:bg-blue-500/20' }} mr-3">
                            <x-heroicon-o-squares-2x2 class="w-5 h-5" />
                        </div>
                        <span class="font-medium">Dashboard</span>
                        @if(request()->routeIs('admin.dashboard'))
                        <div class="ml-auto w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                        @endif
                    </a>

                    <!-- Data Pendaftar -->
                    <a href="{{ route('admin.registrants.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 
                      {{ request()->routeIs('admin.registrants.*') 
                         ? 'bg-gradient-to-r from-green-600 to-emerald-700 shadow-lg shadow-green-500/20' 
                         : 'hover:bg-gray-800/50 hover:translate-x-1' }}">
                        <div
                            class="relative p-2 rounded-lg {{ request()->routeIs('admin.registrants.*') ? 'bg-white/20' : 'bg-gray-800 group-hover:bg-green-500/20' }} mr-3">
                            <x-heroicon-o-user-group class="w-5 h-5" />
                        </div>
                        <span class="font-medium">Data Pendaftar</span>
                        @if(request()->routeIs('admin.registrants.*'))
                        <div class="ml-auto w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        @endif
                    </a>

                    <!-- Kelola Jalur -->
                    <a href="{{ route('admin.majors.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 
                      {{ request()->routeIs('admin.majors.*') 
                         ? 'bg-gradient-to-r from-purple-600 to-indigo-700 shadow-lg shadow-purple-500/20' 
                         : 'hover:bg-gray-800/50 hover:translate-x-1' }}">
                        <div
                            class="relative p-2 rounded-lg {{ request()->routeIs('admin.majors.*') ? 'bg-white/20' : 'bg-gray-800 group-hover:bg-purple-500/20' }} mr-3">
                            <x-heroicon-o-academic-cap class="w-5 h-5" />
                        </div>
                        <span class="font-medium">Kelola Jalur</span>
                        @if(request()->routeIs('admin.majors.*'))
                        <div class="ml-auto w-2 h-2 bg-purple-400 rounded-full animate-pulse"></div>
                        @endif
                    </a>

                    <!-- Pengumuman -->
                    <a href="{{ route('admin.announcements.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 
                      {{ request()->routeIs('admin.announcements.*') 
                         ? 'bg-gradient-to-r from-yellow-600 to-amber-700 shadow-lg shadow-yellow-500/20' 
                         : 'hover:bg-gray-800/50 hover:translate-x-1' }}">
                        <div
                            class="relative p-2 rounded-lg {{ request()->routeIs('admin.announcements.*') ? 'bg-white/20' : 'bg-gray-800 group-hover:bg-yellow-500/20' }} mr-3">
                            <x-heroicon-o-megaphone class="w-5 h-5" />
                        </div>
                        <span class="font-medium">Pengumuman</span>
                        @if(request()->routeIs('admin.announcements.*'))
                        <div class="ml-auto w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></div>
                        @endif
                    </a>

                    <!-- Pengaturan -->
                    <a href="{{ route('admin.settings.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 
                      {{ request()->routeIs('admin.settings.*') 
                         ? 'bg-gradient-to-r from-gray-600 to-gray-700 shadow-lg shadow-gray-500/20' 
                         : 'hover:bg-gray-800/50 hover:translate-x-1' }}">
                        <div
                            class="relative p-2 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-white/20' : 'bg-gray-800 group-hover:bg-gray-500/20' }} mr-3">
                            <x-heroicon-o-cog-6-tooth class="w-5 h-5" />
                        </div>
                        <span class="font-medium">Pengaturan</span>
                        @if(request()->routeIs('admin.settings.*'))
                        <div class="ml-auto w-2 h-2 bg-gray-400 rounded-full animate-pulse"></div>
                        @endif
                    </a>
                </div>

                <!-- Divider -->
                <div class="my-6 px-4">
                    <div class="h-px bg-gradient-to-r from-transparent via-gray-600 to-transparent"></div>
                </div>

                <!-- Logout Button -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="group w-full flex items-center px-4 py-3 rounded-xl transition-all duration-300 
                           hover:bg-gradient-to-r hover:from-red-600/20 hover:to-red-700/20 
                           hover:border hover:border-red-500/30 hover:translate-x-1">
                        <div class="relative p-2 rounded-lg bg-gray-800 group-hover:bg-red-500/20 mr-3">
                            <x-heroicon-o-arrow-left-on-rectangle class="w-5 h-5" />
                        </div>
                        <span class="font-medium text-gray-300 group-hover:text-red-300">Logout</span>
                        <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                            <x-heroicon-o-arrow-right class="w-4 h-4 text-red-400" />
                        </div>
                    </button>
                </form>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-gray-700/50 bg-gray-900/30">
                <div class="text-center">
                    <p class="text-xs text-gray-400 font-medium">
                        SPMB {{ \App\Models\Setting::getValue('academic_year') }}
                    </p>
                    <div class="mt-2 flex items-center justify-center gap-1">
                        <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></div>
                        <p class="text-[10px] text-gray-500">Admin Panel</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Floating Toggle Button (Mobile Only) -->
        <button @click="sidebarOpen = !sidebarOpen"
            class="md:hidden fixed bottom-6 left-6 z-40 p-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-full shadow-2xl hover:shadow-3xl transition-all duration-300 hover:scale-110">
            <x-heroicon-o-bars-3 class="w-6 h-6" />
        </button>

        <style>
        /* Custom Scrollbar for Sidebar */
        nav::-webkit-scrollbar {
            width: 4px;
        }

        nav::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        nav::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
            border-radius: 10px;
        }

        /* Smooth transitions */
        .transition-all {
            transition-property: all;
        }

        /* Gradient text animation */
        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .animate-gradient-text {
            background-size: 200% auto;
            animation: gradientShift 3s ease-in-out infinite;
        }
        </style>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header
                class="backdrop-blur-md bg-white/80 shadow-sm h-16 flex items-center justify-between px-6 sticky top-0 z-20 border-b border-gray-200">
                <!-- Left Section -->
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = true"
                        class="text-gray-600 hover:text-blue-600 focus:outline-none md:hidden transition">
                        <x-heroicon-o-bars-3 class="w-7 h-7" />
                    </button>

                    <h2 class="text-xl font-extrabold text-gray-800 tracking-tight">
                        @yield('title', 'Dashboard')
                    </h2>
                </div>

                <!-- Right Section (User Dropdown) -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.outside="open = false"
                        class="flex items-center space-x-3 focus:outline-none group">

                        <!-- User Name + Email -->
                        <div class="text-right hidden sm:block">
                            <div
                                class="text-sm font-bold text-gray-800 leading-tight group-hover:text-blue-600 transition">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ Auth::user()->email }}
                            </div>
                        </div>

                        <!-- Avatar -->
                        <div
                            class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold shadow-md group-hover:scale-105 transition-transform">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>

                        <!-- Arrow Icon -->
                        <x-heroicon-o-chevron-down x-show="!open"
                            class="w-4 h-4 text-gray-500 group-hover:text-blue-500 transition" />
                        <x-heroicon-o-chevron-up x-show="open" class="w-4 h-4 text-gray-600" style="display: none;" />
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" x-transition
                        class="absolute right-0 mt-3 w-60 rounded-xl shadow-xl bg-white/90 backdrop-blur-md ring-1 ring-black/5 z-30 overflow-hidden"
                        style="display: none;">
                        <div class="py-2">

                            <!-- Profile -->
                            <a href="{{ route('profile.edit') }}" @click="open = false"
                                class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 transition-colors">
                                <x-heroicon-o-user class="w-5 h-5 mr-2 text-blue-500" />
                                Kelola Profil
                            </a>

                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" @click="open = false"
                                    class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <x-heroicon-o-arrow-left-on-rectangle class="w-5 h-5 mr-2 text-red-500" />
                                    Keluar (Logout)
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                <div class="p-4 sm:p-6">
                    @yield('content')
                </div>
            </main>

            <!-- Page Footer -->
            <footer class="bg-white border-t border-gray-200 py-4 px-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <!-- Left Section -->
                    <div class="text-center sm:text-left">
                        <p class="text-sm text-gray-600">
                            &copy; {{ date('Y') }}
                            <span class="font-semibold text-blue-600">
                                {{ \App\Models\Setting::getValue('school_name') }}
                            </span>
                            • SPMB {{ \App\Models\Setting::getValue('academic_year') }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            <a href="https://patitech.id" target="_blank" class="text-blue-400 hover:text-blue-300">
                                PATITECH.ID
                            </a>
                            • {{ config('app.name', 'Laravel') }}
                        </p>

                    </div>

                    <!-- Center Section: Stats -->
                    <!-- <div class="hidden md:flex items-center gap-6 text-sm text-gray-600">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <span>
                                <span class="font-semibold">{{ \App\Models\Registrant::count() }}</span> Pendaftar
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <span>
                                <span
                                    class="font-semibold">{{ \App\Models\Registrant::where('status', 'approved')->count() }}</span>
                                Diterima
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></div>
                            <span>
                                <span
                                    class="font-semibold">{{ \App\Models\Registrant::where('status', 'pending')->count() }}</span>
                                Pending
                            </span>
                        </div>
                    </div> -->

                    <!-- Right Section -->
                    <div class="text-center sm:text-right">
                        <div class="flex items-center justify-center sm:justify-end gap-4">
                            <!-- Server Time -->
                            <div class="text-sm text-gray-600 font-mono bg-gray-100 px-3 py-1 rounded-lg">
                                <span id="server-time">{{ now()->format('H:i:s') }}</span>
                            </div>

                            <!-- Status Indicator -->
                            <div class="flex items-center gap-2 text-xs">
                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-gray-500">System Online</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Stats (Hidden on desktop) -->
                <!-- <div class="md:hidden mt-4 pt-4 border-t border-gray-100">
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <div class="text-lg font-bold text-blue-600">{{ \App\Models\Registrant::count() }}</div>
                            <div class="text-xs text-gray-500">Total</div>
                        </div>
                        <div>
                            <div class="text-lg font-bold text-green-600">
                                {{ \App\Models\Registrant::where('status', 'approved')->count() }}</div>
                            <div class="text-xs text-gray-500">Diterima</div>
                        </div>
                        <div>
                            <div class="text-lg font-bold text-yellow-600">
                                {{ \App\Models\Registrant::where('status', 'pending')->count() }}</div>
                            <div class="text-xs text-gray-500">Pending</div>
                        </div>
                    </div>
                </div> -->
            </footer>
        </div>
    </div>

    <!-- JavaScript for Live Server Time -->
    <script>
    function updateServerTime() {
        const now = new Date();
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        const seconds = now.getSeconds().toString().padStart(2, '0');
        document.getElementById('server-time').textContent = `${hours}:${minutes}:${seconds}`;
    }

    // Update time immediately
    updateServerTime();

    // Update time every second
    setInterval(updateServerTime, 1000);
    </script>

</body>

</html>