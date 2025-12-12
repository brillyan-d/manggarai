<x-layouts.admin>
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-serif font-bold text-gray-800">Bookings</h2>
            <p class="text-gray-500 mt-1">View and manage customer reservations.</p>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Guest</th>
                        <th class="px-6 py-4">Room</th>
                        <th class="px-6 py-4">Check In/Out</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($bookings as $booking)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $booking->user->name }}
                                <div class="text-xs text-gray-400 font-normal">{{ $booking->user->email }}</div>
                            </td>
                            <td class="px-6 py-4">{{ $booking->room->type->type_name }} - {{ $booking->room->room_number }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium">{{ $booking->check_in }}</div>
                                <div class="text-xs text-gray-400">to {{ $booking->check_out }}</div>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800">Rp {{ number_format($booking->total_price) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ 
                                    $booking->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 
                                    ($booking->payment_status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') 
                                }}">
                                    {{ ucfirst($booking->payment_status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="text-xs border-gray-200 rounded-lg focus:ring-primary-500 focus:border-primary-500 py-1 pl-2 pr-6">
                                        <option value="pending" {{ $booking->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ $booking->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="cancelled" {{ $booking->payment_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <button type="submit" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold py-1 px-3 rounded">Update</button>
                                </form>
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
