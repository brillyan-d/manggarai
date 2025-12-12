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
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex bg-white">
        <!-- Left Side: Image/Branding -->
        <div class="hidden lg:flex w-1/2 items-center justify-center relative overflow-hidden bg-gray-900">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Background" class="absolute inset-0 w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-black opacity-40"></div>
            <div class="z-10 text-white text-center p-12 drop-shadow-lg">
                <h1 class="font-serif text-5xl font-bold mb-4 text-white">Hotel Manggarai</h1>
                <p class="text-xl font-light tracking-wider">Pengalaman Menginap yang Tak Terlupakan</p>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-12 bg-white">
            <div class="w-full max-w-md">
                <div class="mb-8 text-center lg:text-left">
                     <a href="/" class="lg:hidden font-serif text-3xl font-bold text-primary">Hotel Manggarai</a>
                </div>
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
