<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payment View</title>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Payment</h2><br>
            
            <form method="POST">
                Payment Type:
                <br><select name="type" required>
                    <option value="">Select Payment Type</option>
                    <option value="Card Room">Card Payment</option>
                    <option value="Cash Room">Cash Payment</option>
                    <option value="Online">Online</option>
                </select>
                <br><br>

               

                <button type="submit" name="submit">Confirm Payment</button><br>
            </form>

            
        </div>
    </div>
</body>
</html>