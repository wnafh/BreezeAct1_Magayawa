<!DOCTYPE html>
<html lang="en">
<head>
    <title>Customer View</title>
</head>
<body>

    <div class="container">
        <div class="card">
            <h2>Customer / Guest Information</h2><br>

            <div>
                <h3>Current Profile</h3>
                <p><strong>Name:</strong> John Doe</p>
                <p><strong>Email:</strong> john@example.com</p>
                <p><strong>Member Since:</strong> January 1, 2024</p>
                <p><strong>Total Bookings:</strong> 3</p>
                <p><strong>Total Spent:</strong> ₱16,500.00</p>
            </div>

            <h3>Update Profile Information</h3>
        
            <form method="POST">
                Full Name:
                <br><input type="text" name="name" value="John Doe" required><br><br>

                Email Address:
                <br><input type="email" name="email" value="john@example.com" required><br><br>

                Phone Number:
                <br><input type="text" name="phone" placeholder="Optional"><br><br>

                Address:
                <br><textarea name="address" rows="3"></textarea><br><br>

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
                    <td>3</td>
                    <td>1</td>
                    <td>0</td>
                    <td>2</td>
                </tr>
            </table>

            <br>
            <a href="/dashboard">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>