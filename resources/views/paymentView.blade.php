<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payment View</title>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Payment</h2><br>

            @if($booking ?? false)
                <div>
                    <p><strong>Booking #:</strong> {{ $booking->booking_number }}</p>
                    <p><strong>Room:</strong> {{ $booking->room->type ?? 'N/A' }}</p>
                    <p><strong>Check-in:</strong> {{ date('M d, Y', strtotime($booking->check_in_date)) }}</p>
                    <p><strong>Check-out:</strong> {{ date('M d, Y', strtotime($booking->check_out_date)) }}</p>
                    <p><strong>Total Amount:</strong> ₱{{ number_format($booking->total_price, 2) }}</p>
                </div>
                <br>

                <form method="POST" action="{{ route('payment.process') }}">
                    @csrf
                    Payment Type:
                    <br><select name="payment_type" required>
                        <option value="">Select Payment Type</option>
                        <option value="Card Payment">Card Payment</option>
                        <option value="Cash Payment">Cash Payment</option>
                    </select>
                    <br><br>

                    <button type="submit">Confirm Payment</button>
                </form>
            @else
                <p style="color: red;">No pending bookings found.</p>
                <a href="{{ route('bookingView') }}">Make a Booking</a>
            @endif

            <br><br>
            <a href="{{ route('bookingListView') }}">Back to Bookings</a>
        </div>
    </div>
</body>
</html>