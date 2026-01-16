<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - Santos Facility Management')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Add mobile sidebar toggle state with Alpine.js -->
        <div x-data="{ sidebarOpen: false }" class="flex w-full">
            <!-- Sidebar -->
            <div :class="{'flex': sidebarOpen, 'hidden md:flex': !sidebarOpen}" class="fixed md:relative z-40 flex-col w-64 bg-gray-900 text-white h-screen md:h-auto">
                <div class="flex items-center gap-2 p-6 border-b border-gray-800">
                    <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                        <span class="font-bold">S</span>
                    </div>
                    <span class="font-bold text-lg">Santos Admin</span>
                </div>

                <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                    <a href="/admin" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-primary-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/>
                            <path d="M3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6z"/>
                            <path d="M14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                        </svg>
                        Dashboard
                    </a>

                    <a href="/admin/services" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.services*') ? 'bg-primary-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                        </svg>
                        Serviços
                    </a>

                    <a href="/admin/projects" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.projects*') ? 'bg-primary-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM15 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2h-2zM5 13a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM15 13a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2h-2z"/>
                        </svg>
                        Projetos
                    </a>

                    <a href="/admin/contactos" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.contacts*') ? 'bg-primary-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                        </svg>
                        Contactos
                    </a>

                    <a href="/admin/orcamentos" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.quotes*') ? 'bg-primary-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1m0-4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1m0-4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                        </svg>
                        Orçamentos
                    </a>
                </nav>

                <!-- User Menu -->
                <div class="border-t border-gray-800 p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email ?? 'admin@santos.de' }}</p>
                        </div>
                        <!-- Improved logout button styling -->
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-2 hover:bg-gray-800 rounded-lg transition-colors duration-200" title="Terminar Sessão">
                                <svg class="w-5 h-5 text-red-400 hover:text-red-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 001 1h12a1 1 0 001-1V4a1 1 0 00-1-1H3zm9 5a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col overflow-hidden w-full">
                <!-- Top Bar -->
                <div class="bg-white border-b border-gray-200 px-4 md:px-6 py-4 flex items-center justify-between">
                    <!-- Add hamburger menu toggle for mobile -->
                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <h1 class="text-2xl font-bold text-gray-900">@yield('header', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="/" class="text-gray-600 hover:text-gray-900 text-sm md:text-base">Ver Site</a>
                    </div>
                </div>

                <!-- Content -->
                <div class="flex-1 overflow-auto p-4 md:p-6">
                    {{ $slot }}
                </div>
            </div>

            <!-- Mobile overlay when sidebar is open -->
            <div @click="sidebarOpen = false" :class="{'block': sidebarOpen, 'hidden': !sidebarOpen}" class="fixed inset-0 bg-black bg-opacity-50 z-30 md:hidden"></div>
        </div>
    </div>

    @livewireScripts
    <!-- Include Alpine.js for interactive sidebar toggle -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
