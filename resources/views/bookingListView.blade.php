<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Booking</title>
</head>
<body>
<div class="container">
        <div class="card">
            <h2>My Booking</h2>
            
            @if(session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            @if(isset($bookings) && count($bookings) > 0)
                @foreach($bookings as $booking)
                    <div class="booking-details">
                        <p><strong>Room Type:</strong> {{ $booking->room_type }}</p>
                        <p><strong>Check-in Date:</strong> {{ $booking->check_in_date }}</p>
                        <p><strong>Check-out Date:</strong> {{ $booking->check_out_date }}</p>
                        <p><strong>Total Price:</strong> ₱{{ number_format($booking->total_price, 2) }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
                        
                        @if($booking->status == 'pending')
                            <a href="{{ route('paymentView', ['booking_id' => $booking->id]) }}" class="pay-btn">Pay Now</a>
                            <form method="POST" action="{{ route('booking.cancel', $booking->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" name="cancel" class="cancel-btn" onclick="return confirm('Cancel this booking?')">Cancel Booking</button>
                            </form>
                        @elseif($booking->status == 'confirmed')
                            <p class="paid">✓ Paid</p>
                        @elseif($booking->status == 'cancelled')
                            <p class="cancelled">Cancelled</p>
                        @endif
                    </div>
                    <hr>
                @endforeach
            @else
                <p>No booking found.</p>
            @endif
            
            <br>
            <a href="{{ route('bookingView') }}" class="link">+ Make New Booking</a><br>
            <a href="{{ route('dashboard') }}" class="link">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>