<?php
include 'db.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true ) {
    // Redirect to login page if user is not logged in
    header("Location: signup.php");
    exit;
}




// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $useremail = $_SESSION['email']?? null;

    // Sanitize and fetch form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));


    // Validate inputs
    if (empty($name) || empty($email)) {
        echo "All fields are required.";
        exit;
    }

    // Prepare the SQL update query
    $sql = "UPDATE users SET name = ?, email = ? WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind parameters to prevent SQL injection
        $stmt->bind_param("sss", $name, $email, $useremail);

        // Execute the query
        if ($stmt->execute()) {
            echo "Profile updated successfully!";
            header("Location: logout.php");
        } else {
            echo "Error updating profile: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Failed to prepare the SQL statement: " . $conn->error;
    }
} else {
    echo "Invalid request method.";
}

// Close the database connection
$conn->close();
?>
