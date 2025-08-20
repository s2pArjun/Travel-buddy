<?php
session_start(); // Start the session

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Optionally, you can redirect the user to a confirmation page or home page
header("Location: index.php?success=logout_successful");
exit();
?>
