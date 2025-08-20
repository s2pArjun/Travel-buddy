<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Redirect to login page if user is not logged in
    header("Location: signup.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            color: #444;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }
        input, select {
            width: 100%;
            padding: 10px;
            font-size: 1em;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .details {
            padding: 10px;
            background-color: #eee;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .btn {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            border: none;
            color: white;
            font-size: 1.1em;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- Booking form -->
        <form action="SqlBooking.php" method="POST">
        <div class="form-group">
                <label for="user_email">user_email</label>
                <input type="text" id="user_email" name="user_email" required>
            </div>    
        
            <div class="form-group">
                <label for="destination">Destination</label>
                <input type="text" id="destination" name="destination" required>
            </div>


            <div class="form-group">
                <label for="origin">Starting Location</label>
                <input type="text" id="origin" name="origin" value="London" required>
            </div>

            <div class="form-group">
                <label for="travel_date">Travel Date</label>
                <input type="date" id="travel_date" name="travel_date" required>
            </div>

            <div class="form-group">
                <label for="flight_choice">Flight_code</label>
                <input type="text" id="flight_choice" name="flight_choice" required>
            </div>

            <div class="form-group">
                <label for="hotel_choice">Hotel_code</label>
                <input type="text" id="hotel_choice" name="hotel_choice" required>
            </div>

            <div class="form-group">
                <label for="family_members">Number of Family Members</label>
                <input type="number" id="family_members" name="family_members" min="1" required>
            </div>


            <button type="submit" class="btn">Book</button>
        </form>
    </div>
</body>

</html>



