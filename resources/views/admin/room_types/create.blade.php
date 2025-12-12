<x-layouts.admin>
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-serif font-bold text-gray-800">Tambah Tipe Kamar</h2>
            <p class="text-gray-500 mt-1">Buat kategori kamar baru.</p>
        </div>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('admin.room-types.store') }}" method="POST" class="p-8 space-y-6">
                @csrf

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2 font-bold">Nama Tipe</label>
                    <input type="text" name="type_name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring-0 text-gray-800" value="{{ old('type_name') }}" required placeholder="Contoh: Deluxe Room">
                    @error('type_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2 font-bold">Harga Dasar</label>
                    <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500 font-bold text-sm">Rp</span>
                            <input type="number" name="base_price" class="w-full border-gray-300 rounded-lg shadow-sm pl-10 focus:border-primary focus:ring-0 text-gray-800" value="{{ old('base_price') }}" required>
                    </div>
                    @error('base_price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2 font-bold">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring-0 text-gray-800">{{ old('description') }}</textarea>
                    @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 flex items-center gap-4">
                        <button type="submit" class="btn-primary py-2 px-6 rounded-lg shadow-md">
                        Simpan Tipe
                    </button>
                    <a href="{{ route('admin.room-types.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
