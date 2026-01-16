<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Santos Facility Management')</title>
    <meta name="description" content="@yield('meta_description', 'Professionelle Facility Management und Reinigungslösungen für Unternehmen in Deutschland')">
    
    {{-- Added AOS CDN for scroll animations --}}
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
    <!-- Added Alpine.js for hero slider functionality -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-white text-gray-900">
    <x-header />
    
    <main class="min-h-screen">
        {{ $slot }}
    </main>

    <x-footer />

    {{-- Initialize AOS for scroll animations --}}
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: false,
            offset: 100,
        });
    </script>

    @livewireScripts
    <script>
        // Smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';
    </script>
</body>
</html>
