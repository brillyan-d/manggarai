<x-layouts.web>
    <div class="py-12 pt-32 bg-secondary min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg flex flex-col lg:flex-row">
                <!-- Image Section -->
                <div class="lg:w-3/5 relative h-96 lg:h-auto overflow-hidden group">
                     <img src="{{ $room->image ? asset('storage/'.$room->image) : 'https://images.unsplash.com/photo-1590490360182-c33d57733427?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80' }}" alt="{{ $room->room_number }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                </div>
                
                <!-- Details Section -->
                <div class="p-8 lg:p-12 lg:w-2/5 flex flex-col justify-center">
                    <div class="mb-2 text-gray-400 font-bold uppercase tracking-widest text-xs">{{ $room->type->type_name }}</div>
                    <h2 class="font-serif text-4xl font-bold mb-6 text-gray-900">{{ $room->type->type_name }} {{ $room->room_number }}</h2>
                    
                    <div class="flex items-center gap-4 mb-8 text-sm text-gray-500 border-b border-gray-100 pb-8">
                        <span class="flex items-center gap-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg> Pemandangan Kota</span>
                        <span class="flex items-center gap-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Layanan 24 Jam</span>
                    </div>

                    <p class="text-gray-600 mb-8 leading-relaxed">{{ $room->description }}</p>

                     <div class="mb-8">
                        <span class="text-3xl font-bold text-primary">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</span> 
                        <span class="text-gray-400">/ malam</span>
                    </div>

                    @auth
                        @if(auth()->user()->role !== 'admin')
                            <div class="bg-gray-50 p-6 border border-gray-100">
                                <h3 class="text-lg font-serif font-bold mb-4 text-gray-800">Pesan Kamar Ini</h3>
                                @if($errors->any())
                                    <div class="bg-red-50 text-red-600 p-3 text-sm mb-4 border border-red-100">
                                        {{ $errors->first() }}
                                    </div>
                                @endif
                                <form action="{{ route('bookings.store', $room) }}" method="POST">
                                    @csrf
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Check In</label>
                                            <input type="date" name="check_in" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 bg-transparent text-gray-800" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Check Out</label>
                                            <input type="date" name="check_out" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 bg-transparent text-gray-800" required>
                                        </div>
                                        <button type="submit" class="w-full btn-primary py-3 px-4 shadow-lg text-sm mt-4">
                                            Konfirmasi Pesanan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @else
                           <div class="bg-blue-50 text-blue-800 p-4 text-center text-sm">
                                Anda melihat halaman ini sebagai <strong>Admin</strong>.
                            </div>
                        @endif
                    @else
                        <div class="bg-secondary p-6 text-center border border-gray-100">
                            <p class="text-gray-600 mb-4 text-sm">Bergabunglah dengan kami untuk memesan.</p>
                            <a href="{{ route('login') }}" class="inline-block w-full btn-outline py-3 px-4">
                                Login untuk Memesan
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-layouts.web>
