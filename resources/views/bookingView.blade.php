<!DOCTYPE html>
<html lang="en">
<head>
    <title>Booking View</title>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Room Booking</h2><br>
            
            @if(session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('booking.store') }}">
                @csrf
                Room Type:
                <br><select name="type" required>
                    <option value="">Select Room Type</option>
                    <option value="Single Room">Single Room - ₱1,500/night</option>
                    <option value="Double Room">Double Room - ₱2,500/night</option>
                    <option value="Suite">Suite - ₱5,000/night</option>
                </select>
                <br><br>

                Check-in Date:
                <br><input type="date" name="indate" required><br><br>

                Check-out Date:
                <br><input type="date" name="outdate" required><br><br>

                <button type="submit" name="submit">Confirm Booking</button><br>
            </form>

            <a href="{{ route('dashboard') }}" class="link">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>