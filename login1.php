<?php
include 'db.php';  // Database connection file
session_start(); //start the session

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if the email exists in the users table
    $check_email = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($check_email);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            //  // After successful login
             $_SESSION['loggedin'] = true;
             $_SESSION['username'] = $user['name']; // Store username or any other identifier
             $_SESSION['email'] = $email;

            
            header("Location: index.php?success=login_successful");
            exit();
            // // You can start a session and redirect the user to a dashboard page
        } else {
            // Invalid password
            header("Location: index.php?error=invalid_credentials");
            exit();
        }
    } else {
        // Email does not exist
        header("Location: index.php?error=email_not_found");
        exit();
    }
}
?>