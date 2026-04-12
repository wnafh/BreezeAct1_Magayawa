<!DOCTYPE html>
<html lang="en">
<head>
    <title>Customer View</title>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Customer / Guest Information</h2><br>

            @if(session('success'))
                <div style="color: green;">{{ session('success') }}</div>
            @endif

            <div>
                <h3>Current Profile</h3>
                <p><strong>Name:</strong> {{ $customer->first_name ?? 'N/A' }} {{ $customer->last_name ?? '' }}</p>
                <p><strong>Email:</strong> {{ $customer->email ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $customer->phone ?? 'Not set' }}</p>
                <p><strong>Address:</strong> {{ $customer->address ?? 'Not set' }}</p>
                <p><strong>Member Since:</strong> {{ date('F d, Y', strtotime($customer->member_since ?? now())) }}</p>
                <p><strong>Total Bookings:</strong> {{ $stats['total_bookings'] ?? 0 }}</p>
                <p><strong>Total Spent:</strong> ₱{{ number_format($stats['total_spent'] ?? 0, 2) }}</p>
            </div>

            <h3>Update Profile Information</h3>
        
            <form method="POST" action="{{ route('customer.update') }}">
                @csrf
                First Name:
                <br><input type="text" name="first_name" value="{{ $customer->first_name ?? '' }}" required><br><br>

                Last Name:
                <br><input type="text" name="last_name" value="{{ $customer->last_name ?? '' }}" required><br><br>

                Email Address:
                <br><input type="email" name="email" value="{{ $customer->email ?? '' }}" required><br><br>

                Phone Number:
                <br><input type="text" name="phone" value="{{ $customer->phone ?? '' }}" placeholder="Optional"><br><br>

                Address:
                <br><textarea name="address" rows="3">{{ $customer->address ?? '' }}</textarea><br><br>

                <button type="submit">Update Information</button>
            </form>

            <h3>Booking History Summary</h3>
            <table border="1">
                <tr>
                    <th>Total Bookings</th>
                    <th>Completed</th>
                    <th>Cancelled</th>
                    <th>Upcoming</th>
                </tr>
                <tr>
                    <td>{{ $stats['total_bookings'] ?? 0 }}</td>
                    <td>{{ $stats['completed'] ?? 0 }}</td>
                    <td>{{ $stats['cancelled'] ?? 0 }}</td>
                    <td>{{ $stats['upcoming'] ?? 0 }}</td>
                </tr>
            </table>

            <br>
            <a href="{{ route('dashboard') }}">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>