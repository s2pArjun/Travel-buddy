<?php
include 'db.php';  // Database connection file
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true ) {
    // Redirect to login page if user is not logged in
    header("Location: signup.php");
    exit;
}



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve user inputs from the form
    $user_email = $_POST['user_email']; 
    $destination = $_POST['destination'];
    $origin = $_POST['origin'];
    $travel_date = $_POST['travel_date'];
    $flight_choice = $_POST['flight_choice'];
    $hotel_choice = $_POST['hotel_choice'];
    $family_members = $_POST['family_members'];

    // Validate required fields
    if (empty($destination) || empty($origin) || empty($travel_date) || empty($flight_choice) || empty($hotel_choice) || empty($family_members)) {
        header("Location: index.php?error=missing_fields");
        exit();
    }

    // Insert booking data into the bookings table
    $sql = "INSERT INTO user_booking (user_email, destination, origin, travel_date, flight_choice, hotel_choice, family_members)
            VALUES ('$user_email', '$destination', '$origin', '$travel_date', '$flight_choice', '$hotel_choice', '$family_members')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?success=booking_successful");
        exit();
    } else {
        header("Location: index.php?error=booking_failed");
        exit();
    }

    $conn->close();
}
?>
