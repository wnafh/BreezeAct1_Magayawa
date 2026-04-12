<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function paymentView($booking_id = null)
    {
        if ($booking_id) {
            $booking = Booking::where('id', $booking_id)
                ->where('user_id', Auth::id())
                ->first();
        } else {
            $booking = Booking::where('user_id', Auth::id())
                ->where('status', 'pending')
                ->latest()
                ->first();
        }
        
        if (!$booking) {
            return redirect()->route('bookingView')->with('error', 'No pending bookings found!');
        }
        
        return view('paymentView', compact('booking'));
    }
    
    public function processPayment(Request $request)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->latest()
            ->first();
        
        if (!$booking) {
            return redirect()->route('bookingView')->with('error', 'No pending bookings found!');
        }
        
        Payment::create([
            'booking_id' => $booking->id,
            'payment_number' => 'PAY' . time() . rand(100, 999),
            'payment_type' => $request->payment_type,
            'amount' => $booking->total_price,
            'status' => 'completed',
            'transaction_id' => 'TXN' . time() . rand(1000, 9999)
        ]);
        
        $booking->update(['status' => 'confirmed']);
        
        $room = Room::find($booking->room_id);
        if ($room) {
            $room->update(['status' => 'booked']);
        }
        
        return redirect()->route('bookingListView')->with('success', 'Payment successful! Booking confirmed.');
    }
}