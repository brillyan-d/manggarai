<x-layouts.web>
    <div class="py-12 pt-32 bg-accent-light min-h-screen flex items-center justify-center">
        <div class="max-w-lg w-full px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl rounded-2xl border border-gray-100">
                <div class="bg-primary-900 px-8 py-6 text-white text-center">
                    <h2 class="font-serif text-2xl font-bold">Secure Payment</h2>
                    <p class="text-primary-200 text-sm mt-1">Complete your booking for room {{ $booking->room->room_number }}</p>
                </div>
                
                <div class="p-8">
                    <div class="text-center mb-8">
                        <p class="text-gray-500 text-sm uppercase tracking-wide mb-1">Total Amount</p>
                        <p class="text-4xl font-bold text-primary-700">Rp {{ number_format($booking->total_price) }}</p>
                    </div>

                    <form action="{{ route('bookings.process-payment', $booking) }}" method="POST">
                        @csrf
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Card Number</label>
                                <div class="relative">
                                     <input type="text" class="w-full border-gray-200 rounded-lg bg-gray-50 text-gray-500 pl-10" value="4242 4242 4242 4242" readonly>
                                     <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Card Holder Name</label>
                                <input type="text" name="card_holder" class="w-full border-gray-200 rounded-lg focus:border-primary-500 focus:ring-primary-500 transition-colors" placeholder="Name on card" required>
                            </div>
                            
                            <div class="flex gap-4">
                                <div class="w-1/2">
                                     <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Expiry Date</label>
                                     <input type="text" placeholder="MM/YY" class="w-full border-gray-200 rounded-lg focus:border-primary-500 focus:ring-primary-500 transition-colors">
                                </div>
                                <div class="w-1/2">
                                     <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">CVC</label>
                                     <input type="text" placeholder="123" class="w-full border-gray-200 rounded-lg focus:border-primary-500 focus:ring-primary-500 transition-colors">
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3.5 px-4 rounded-lg transition duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center gap-2 mt-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Pay Now
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-6 text-center text-xs text-gray-400">
                        <p class="flex items-center justify-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            Payments are secure and encrypted.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.web>
