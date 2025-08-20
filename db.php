<?php
// Database configuration
session_start();

$servername = "localhost"; // Your server name
$username = "root"; // Your database username
$password = ""; // Your database password (default for XAMPP is an empty string)
$database = "user_db"; // Replace with your actual database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Database connection successful!";
}
?>

