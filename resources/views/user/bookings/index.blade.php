<x-layouts.web>
    <div class="py-12 pt-32 bg-accent-light min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h1 class="font-serif text-3xl font-bold text-primary-900">My Bookings</h1>
            </div>

            <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    @if($bookings->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            <p class="mt-4 text-gray-500 text-lg">You have no bookings yet.</p>
                            <a href="{{ route('rooms.index') }}" class="mt-6 inline-block bg-primary-700 hover:bg-primary-800 text-white font-bold py-2 px-6 rounded-full transition duration-300">
                                Find a Room
                            </a>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach($bookings as $booking)
                                <div class="bg-white border rounded-xl p-6 transition-all duration-300 hover:shadow-md border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 {{ $booking->payment_status === 'pending' ? 'ring-1 ring-secondary-200' : '' }}">
                                    <div class="flex items-start gap-6">
                                        <div class="w-20 h-20 rounded-lg overflow-hidden shrink-0 hidden sm:block">
                                             <img src="{{ $booking->room->image ? asset('storage/'.$booking->room->image) : 'https://via.placeholder.com/150' }}" alt="Room" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2 mb-1">
                                                <h3 class="font-serif font-bold text-xl text-primary-900">{{ $booking->room->type->type_name }} {{ $booking->room->room_number }}</h3>
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wide {{ 
                                                    $booking->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 
                                                    ($booking->payment_status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') 
                                                }}">
                                                    {{ ucfirst($booking->payment_status) }}
                                                </span>
                                            </div>
                                            <p class="text-gray-500 text-sm mb-2 flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                {{ date('M d, Y', strtotime($booking->check_in)) }} - {{ date('M d, Y', strtotime($booking->check_out)) }}
                                            </p>
                                            <p class="text-primary-700 font-bold">Total: Rp {{ number_format($booking->total_price) }}</p>
                                        </div>
                                    </div>
                                    @if($booking->payment_status === 'pending')
                                        <a href="{{ route('bookings.pay', $booking) }}" class="w-full md:w-auto text-center bg-secondary-400 hover:bg-secondary-500 text-white px-6 py-2.5 rounded-lg transition duration-300 font-medium shadow-sm">
                                            Complete Payment
                                        </a>
                                    @else
                                        <button disabled class="w-full md:w-auto text-center bg-gray-100 text-gray-400 px-6 py-2.5 rounded-lg cursor-not-allowed font-medium">
                                            Confirmed
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.web>
