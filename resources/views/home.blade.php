<x-layouts.web>
    <!-- Hero Section -->
    <div class="relative h-[80vh] bg-gray-900 overflow-hidden">
        <!-- Background Image (Placeholder until real images are uploaded) -->
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Hotel Interior" class="w-full h-full object-cover opacity-60">
        </div>
        
        <div class="relative h-full flex flex-col items-center justify-center text-center px-4">
            <span class="text-white text-sm md:text-base tracking-[0.2em] uppercase mb-4 animate-fade-in-up">Selamat Datang di</span>
            <h1 class="font-serif text-5xl md:text-7xl text-white font-bold mb-6 tracking-wide animate-fade-in-up delay-100">Executive</h1>
            <p class="text-gray-200 max-w-2xl mx-auto text-lg font-light mb-10 animate-fade-in-up delay-200">
                Rasakan kenyamanan dan kemewahan sejati di jantung Jakarta. Pelayanan terbaik untuk pengalaman menginap tak terlupakan.
            </p>
        </div>
    </div>

    <!-- Booking Form Section -->
    <div class="relative -mt-24 z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <form action="{{ route('rooms.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Check In</label>
                    <input type="date" name="check_in" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 px-0 py-2 text-gray-900 font-serif placeholder-gray-400" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Check Out</label>
                    <input type="date" name="check_out" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 px-0 py-2 text-gray-900 font-serif placeholder-gray-400" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Tamu</label>
                    <select name="guests" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 px-0 py-2 text-gray-900 font-serif">
                        <option value="1">1 Dewasa</option>
                        <option value="2">2 Dewasa</option>
                        <option value="3">3 Dewasa</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full btn-outline py-3 text-sm">
                        Cek Ketersediaan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Featured Rooms -->
    <section id="rooms" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-primary text-sm tracking-widest uppercase font-semibold">Akomodasi</span>
                <h2 class="font-serif text-4xl text-gray-900 mt-2">Kamar Pilihan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                @foreach($featuredRooms as $room)
                <div class="group">
                    <div class="relative h-64 overflow-hidden mb-6">
                        @if($room->image)
                            <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->type->type_name }}" class="w-full h-full object-cover transition duration-700 ease-in-out transform group-hover:scale-110">
                        @else
                            <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80" alt="Placeholder" class="w-full h-full object-cover transition duration-700 ease-in-out transform group-hover:scale-110">
                        @endif
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition duration-500"></div>
                    </div>
                    
                    <h3 class="font-serif text-2xl text-gray-900 mb-2">{{ $room->type->type_name ?? 'Kamar Standard' }}</h3>
                    
                    <!-- Static Amenities for visual feel -->
                    <div class="flex items-center space-x-4 text-xs text-gray-500 mb-4 uppercase tracking-wide">
                        <span class="flex items-center"><span class="mr-1">🛏</span> 1 King Bed</span>
                        <span class="flex items-center"><span class="mr-1">📏</span> 40 m²</span>
                    </div>

                    <p class="text-gray-600 mb-6 line-clamp-2">{{ $room->description }}</p>

                    <div class="flex items-center justify-between border-t border-gray-100 pt-6">
                        <span class="font-serif text-xl text-gray-900">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                        <a href="{{ route('rooms.show', $room) }}" class="btn-primary text-xs py-2 px-6 rounded-full">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('rooms.index') }}" class="inline-block border-b border-primary text-primary pb-1 hover:text-primary-dark transition">Lihat Semua Kamar</a>
            </div>
        </div>
    </section>

    <!-- Amenities Section -->
    <section class="py-20 bg-secondary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-serif text-3xl text-gray-900 mb-12">Fasilitas Unggulan</h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center mb-4 text-primary shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" /></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-600">Premium Wifi</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center mb-4 text-primary shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-600">Layanan 24 Jam</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center mb-4 text-primary shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-600">Pembayaran Mudah</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center mb-4 text-primary shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-600">Ramah Keluarga</span>
                </div>
                 <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center mb-4 text-primary shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z" /></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-600">Restoran</span>
                </div>
            </div>
        </div>
    </section>
</x-layouts.web>
