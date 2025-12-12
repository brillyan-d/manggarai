<x-layouts.admin>
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-serif font-bold text-gray-800">Edit Kamar</h2>
            <p class="text-gray-500 mt-1">Ubah informasi kamar.</p>
        </div>
    </div>

    <div class="max-w-3xl">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2 font-bold">Nomor Kamar</label>
                        <input type="text" name="room_number" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring-0 text-gray-800" value="{{ old('room_number', $room->room_number) }}" required>
                         @error('room_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2 font-bold">Tipe Kamar</label>
                        <select name="room_type_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring-0 text-gray-800">
                            @foreach($types as $type)
                                <option value="{{ $type->id }}" {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>{{ $type->type_name }}</option>
                            @endforeach
                        </select>
                         @error('room_type_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                     <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2 font-bold">Harga per Malam</label>
                        <div class="relative">
                             <span class="absolute left-3 top-2 text-gray-500 font-bold text-sm">Rp</span>
                             <input type="number" name="price_per_night" class="w-full border-gray-300 rounded-lg shadow-sm pl-10 focus:border-primary focus:ring-0 text-gray-800" value="{{ old('price_per_night', $room->price_per_night) }}" required>
                        </div>
                         @error('price_per_night') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                     <div>
                        <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2 font-bold">Status</label>
                        <select name="status" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring-0 text-gray-800">
                            <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="booked" {{ old('status', $room->status) == 'booked' ? 'selected' : '' }}>Dipesan</option>
                            <option value="maintenance" {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>Perbaikan</option>
                        </select>
                         @error('status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2 font-bold">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring-0 text-gray-800">{{ old('description', $room->description) }}</textarea>
                     @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2 font-bold">Foto Kamar (Opsional)</label>
                    @if($room->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $room->image) }}" alt="Current Image" class="h-20 w-20 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-dark cursor-pointer">
                     @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 flex items-center gap-4">
                     <button type="submit" class="btn-primary py-2 px-6 rounded-lg shadow-md">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.rooms.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
