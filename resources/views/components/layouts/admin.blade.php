<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Hotel Manggarai') }} - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-secondary">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-primary text-white flex-shrink-0 hidden md:block">
            <div class="h-16 flex items-center justify-center border-b border-primary-dark">
                <h1 class="font-serif text-xl font-bold tracking-wider">H. Manggarai</h1>
            </div>
            <nav class="mt-8 px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded hover:bg-primary-dark transition {{ request()->routeIs('admin.dashboard') ? 'bg-primary-dark' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-3 rounded hover:bg-primary-dark transition {{ request()->routeIs('admin.bookings.*') ? 'bg-primary-dark' : '' }}">
                    Pemesanan
                </a>
                 <a href="{{ route('admin.rooms.index') }}" class="block px-4 py-3 rounded hover:bg-primary-dark transition {{ request()->routeIs('admin.rooms.*') ? 'bg-primary-dark' : '' }}">
                    Kamar
                </a>
                <a href="{{ route('admin.room-types.index') }}" class="block px-4 py-3 rounded hover:bg-primary-dark transition {{ request()->routeIs('admin.room-types.*') ? 'bg-primary-dark' : '' }}">
                    Tipe Kamar
                </a>
            </nav>
            <div class="absolute bottom-0 w-64 p-4 border-t border-primary-dark">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-primary-dark rounded transition text-sm">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Topbar (Mobile only mostly, plus User Profile) -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shadow-sm">
                <div class="md:hidden">
                    <button class="text-gray-500 hover:text-gray-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
                <div class="ml-auto flex items-center">
                    <span class="text-sm text-gray-700 mr-4">{{ Auth::user()->name }}</span>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-secondary p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
