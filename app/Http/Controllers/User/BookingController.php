<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = auth()->user()->bookings()->with(['room.type', 'payment'])->latest()->get();
        return view('user.bookings.index', compact('bookings'));
    }

    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'check_in' => 'required|date|after:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        // Check availability
        $exists = Booking::where('room_id', $room->id)
            ->where(function ($query) use ($validated) {
                $query->whereBetween('check_in', [$validated['check_in'], $validated['check_out']])
                      ->orWhereBetween('check_out', [$validated['check_in'], $validated['check_out']]);
            })
            ->where('payment_status', '!=', 'cancelled')
            ->exists();

        if ($exists) {
            return back()->withErrors(['check_in' => 'Room is already booked for these dates.']);
        }

        // Calculate days
        $in = Carbon::parse($validated['check_in']);
        $out = Carbon::parse($validated['check_out']);
        $days = $in->diffInDays($out);
        $totalPrice = $days * $room->price_per_night;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'total_price' => $totalPrice,
            'payment_status' => 'pending',
        ]);

        return redirect()->route('bookings.pay', $booking);
    }

    public function payment(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }
        if ($booking->payment_status === 'paid') {
            return redirect()->route('user.bookings');
        }
        return view('user.bookings.payment', compact('booking'));
    }

    public function processPayment(Request $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) abort(403);

        // Dummy Payment Logic
        Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => 'Credit Card (Dummy)',
            'amount' => $booking->total_price,
            'payment_date' => now(),
            'payment_status' => 'success',
        ]);

        $booking->update(['payment_status' => 'paid']);

        return redirect()->route('user.bookings')->with('success', 'Payment successful!');
    }
}
