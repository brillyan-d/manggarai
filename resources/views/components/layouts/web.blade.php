<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Hotel Manggarai') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-accent antialiased bg-white">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="bg-white border-b border-gray-100 py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Left Nav -->
                    <div class="flex space-x-8 items-center hidden md:flex">
                        <a href="{{ route('home') }}#about" class="text-sm uppercase tracking-widest hover:text-primary transition">Tentang Kami</a>
                        <a href="{{ route('home') }}#rooms" class="text-sm uppercase tracking-widest hover:text-primary transition">Semua Kamar</a>
                    </div>

                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center justify-center">
                        <a href="{{ route('home') }}" class="font-serif text-3xl font-bold text-primary tracking-tighter">
                            Hotel Manggarai
                        </a>
                    </div>

                    <!-- Right Nav -->
                    <div class="flex space-x-8 items-center hidden md:flex">
                        <a href="{{ route('home') }}#contact" class="text-sm uppercase tracking-widest hover:text-primary transition">Kontak</a>
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm uppercase tracking-widest hover:text-primary transition">Dashboard</a>
                             <form method="POST" action="{{ route('logout') }}" class="inline">
        @csrf
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault();
                    this.closest('form').submit();"
           class="text-sm uppercase tracking-widest hover:text-primary transition">
            Logout
        </a>
    </form>
                        @else
                            <a href="{{ route('login') }}" class="text-sm uppercase tracking-widest hover:text-primary transition">Login</a>
                        @endauth
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="flex items-center md:hidden">
                        <button class="text-gray-500 hover:text-gray-700 focus:outline-none">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-grow">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-secondary py-12 border-t border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                    <div>
                        <h4 class="font-serif text-lg mb-4">Hotel Manggarai</h4>
                        <p class="text-sm text-gray-500">Kenyamanan Mewah di Jantung Kota.</p>
                    </div>
                    <div>
                        <h4 class="font-serif text-lg mb-4">Lokasi</h4>
                        <p class="text-sm text-gray-500">Jl. Contoh No. 123, Jakarta</p>
                    </div>
                    <div>
                        <h4 class="font-serif text-lg mb-4">Hubungi Kami</h4>
                        <p class="text-sm text-gray-500">+62 21 1234 5678</p>
                        <p class="text-sm text-gray-500">info@hotelmanggarai.com</p>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-gray-300 text-center text-xs text-gray-400">
                    &copy; {{ date('Y') }} Hotel Manggarai. All rights reserved.
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
