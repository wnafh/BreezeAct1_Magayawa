<!DOCTYPE html>
<html lang="en">
<head>
    <title>Booking View</title>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Room Booking</h2><br>
            
            <form method="POST">
                Room Type:
                <br><select name="type" required>
                    <option value="">Select Room Type</option>
                    <option value="Single Room">Single Room</option>
                    <option value="Double Room">Double Room</option>
                    <option value="Suite">Suite</option>
                </select>
                <br><br>

                Check-in Date:
                <br><input type="date" name="indate" required><br><br>

                Check-out Date:
                <br><input type="date" name="outdate" required><br><br>

                <button type="submit" name="submit">Confirm Booking</button><br>
            </form>

            <a href="index.php" class="link">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>