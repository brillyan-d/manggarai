<x-layouts.admin>
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-serif font-bold text-gray-800">Room Types</h2>
            <p class="text-gray-500 mt-1">Manage room categories and descriptions.</p>
        </div>
        <a href="{{ route('admin.room-types.create') }}" class="px-4 py-2 bg-black text-white rounded-lg hover:bg-primary-800 flex items-center gap-2 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Type
        </a>
    </div>

    <!-- Types Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Type Name</th>
                        <th class="px-6 py-4">Description</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($types as $type)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $type->type_name }}</td>
                            <td class="px-6 py-4">{{ $type->description }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.room-types.edit', $type) }}" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                                    <form action="{{ route('admin.room-types.destroy', $type) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
        </div>
    </div>
</x-layouts.admin>
