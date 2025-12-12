<x-layouts.admin>
    <div class="mb-8">
        <h2 class="font-serif text-3xl font-bold text-gray-800">Dashboard</h2>
        <p class="text-gray-500">Ringkasan aktivitas hotel Anda.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Rooms -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-primary">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Total Kamar</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_rooms'] }}</h3>
                </div>
                <div class="p-2 bg-primary bg-opacity-10 rounded-full text-primary">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                </div>
            </div>
        </div>

        <!-- Available Rooms -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Kamar Tersedia</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['available_rooms'] }}</h3>
                </div>
                <div class="p-2 bg-green-500 bg-opacity-10 rounded-full text-green-500">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
        </div>

        <!-- Total Bookings -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
             <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Total Pesanan</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_bookings'] }}</h3>
                </div>
                <div class="p-2 bg-blue-500 bg-opacity-10 rounded-full text-blue-500">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
            </div>
        </div>

        <!-- Revenue -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500">
             <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Pendapatan</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</h3>
                </div>
                <div class="p-2 bg-yellow-500 bg-opacity-10 rounded-full text-yellow-500">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions (Optional) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-serif text-lg font-bold mb-4">Aksi Cepat</h3>
            <div class="space-y-4">
                <a href="{{ route('admin.bookings.index') }}" class="block w-full text-center py-2 px-4 border border-primary text-primary rounded hover:bg-primary hover:text-white transition">Kelola Pesanan</a>
                <a href="{{ route('admin.rooms.index') }}" class="block w-full text-center py-2 px-4 border border-gray-300 text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800 transition">Kelola Kamar</a>
            </div>
        </div>
    </div>
</x-layouts.admin>
