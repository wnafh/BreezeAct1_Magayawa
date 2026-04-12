<!DOCTYPE html>
<html lang="en">
<head>
    <title>Rooms View</title>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Available Rooms</h2><br>

            @forelse($rooms as $room)
                <div>
                    <h3>{{ $room->type }}</h3>
                    <p>Room Number: {{ $room->room_number }}</p>
                    <p>Price: ₱{{ number_format($room->price_per_night, 2) }} / night</p>
                    <p>Max: {{ $room->max_guests }} guest(s)</p>
                    <p>Status: {{ ucfirst($room->status) }}</p>
                    <a href="{{ route('bookingView') }}">Book Now</a>
                </div>
                <hr>
            @empty
                <p>No rooms available at the moment.</p>
            @endforelse

            <br><br>
            <a href="{{ route('dashboard') }}">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>