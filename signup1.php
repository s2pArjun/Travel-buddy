<?php
include 'db.php';  // Database connection file
// session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Password validation
    if ($password !== $confirm_password) {
        header("Location: index.php?error=password_mismatch");
        exit();
    }

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if the email already exists in the database
    $check_email = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($check_email);

    if ($result->num_rows > 0) {
        header("Location: index.php?error=email_exists");
        exit();
    } else {
        // Insert new user into the users table
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            header("Location: index.php?success=registration_successful");
            exit();
        } else {
            header("Location: index.php?error=registration_failed");
            exit();
        }
    }

    $conn->close();
}
?>
