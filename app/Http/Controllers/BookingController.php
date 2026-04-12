<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bookings;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function bookingView()
    {
        return view('bookingView');
    }

    public function bookingListView()
    {
        $bookings = Bookings::where('user_id', Auth::id())->get();
        return view('bookingListView', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'indate' => 'required|date|after_or_equal:today',
            'outdate' => 'required|date|after:indate',
        ]);

        $roomPrices = [
            'Single Room' => 1500,
            'Double Room' => 2500,
            'Suite' => 5000,
        ];

        $check_in = new \DateTime($request->indate);
        $check_out = new \DateTime($request->outdate);
        $days = $check_in->diff($check_out)->days;
        $total_price = $days * $roomPrices[$request->type];

        $customer = Customer::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'first_name' => Auth::user()->name,
                'last_name' => '',
                'email' => Auth::user()->email,
                'member_since' => now()
            ]
        );

        Booking::create([
            'user_id' => Auth::id(),
            'customer_id' => $customer->id,
            'room_id' => null,
            'room_type' => $request->type,  // ← ADD THIS
            'booking_number' => 'BK' . time() . rand(100, 999),
            'check_in_date' => $request->indate,
            'check_out_date' => $request->outdate,
            'guests' => 1,
            'total_price' => $total_price,
            'status' => 'pending'
        ]);

        return redirect()->route('bookingListView')->with('success', 'Booking created successfully!');
    }
    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);
        
        if ($booking->user_id == Auth::id()) {
            $booking->update(['status' => 'cancelled']);
        }

        return redirect()->route('bookingListView')->with('success', 'Booking cancelled successfully!');
    }
}