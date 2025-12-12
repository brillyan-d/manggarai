<x-layouts.web>
    <!-- Header -->
    <div class="bg-primary text-white pt-32 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-serif text-4xl font-bold mb-4">Kamar & Suite Kami</h1>
            <p class="text-white text-opacity-80 max-w-2xl mx-auto">Temukan koleksi akomodasi mewah yang dirancang untuk kenyamanan utama Anda.</p>
        </div>
    </div>

    <div class="py-12 bg-secondary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filter -->
            <div class="bg-white p-6 rounded-none shadow-sm border border-gray-100 mb-12 -mt-20 relative z-10">
                <form method="GET" action="{{ route('rooms.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Tipe Kamar</label>
                        <select name="type" class="w-full border-b border-gray-300 focus:border-primary focus:ring-0 text-gray-800 py-2">
                            <option value="">Semua Tipe</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>{{ $type->type_name }}</option>
                            @endforeach
                        </select>
                    </div>
                     <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Harga Min</label>
                        <div class="relative">
                            <span class="absolute left-0 top-2 text-gray-500 text-sm">Rp</span>
                            <input type="number" name="price_min" value="{{ request('price_min') }}" class="pl-8 w-full border-b border-gray-300 focus:border-primary focus:ring-0 text-gray-800 py-2 placeholder-gray-300">
                        </div>
                    </div>
                     <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Harga Max</label>
                         <div class="relative">
                            <span class="absolute left-0 top-2 text-gray-500 text-sm">Rp</span>
                            <input type="number" name="price_max" value="{{ request('price_max') }}" class="pl-8 w-full border-b border-gray-300 focus:border-primary focus:ring-0 text-gray-800 py-2 placeholder-gray-300">
                        </div>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full btn-primary py-2 text-sm shadow-md">
                            Cari Kamar
                        </button>
                    </div>
                </form>
            </div>

            <!-- List -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                 @foreach($rooms as $room)
                    <div class="bg-white overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <div class="relative h-64 overflow-hidden">
                            <img src="{{ $room->image ? asset('storage/'.$room->image) : 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" alt="{{ $room->room_number }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute top-0 right-0 bg-primary text-white text-xs font-bold px-3 py-1">
                                {{ $room->type->type_name }}
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-serif text-2xl font-bold text-gray-900 mb-2">{{ $room->type->type_name }}</h3>
                             <p class="text-sm text-gray-400 mb-3 uppercase tracking-wider font-semibold">Kamar No: {{ $room->room_number }}</p>
                            <p class="text-gray-600 mb-6 text-sm line-clamp-2 leading-relaxed">{{ $room->description }}</p>
                            
                            <div class="flex flex-col gap-4 mt-auto">
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div class="text-primary">
                                        <span class="text-lg font-bold">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                                        <span class="text-xs text-gray-400">/malam</span>
                                    </div>
                                    <a href="{{ route('rooms.show', $room) }}" class="inline-flex items-center text-gray-500 font-semibold text-sm hover:text-primary transition">
                                        Lihat Detail
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-12">
                {{ $rooms->links() }}
            </div>
        </div>
    </div>
</x-layouts.web>
