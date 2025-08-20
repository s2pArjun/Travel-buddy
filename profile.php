<?php
include 'db.php'; // Include your database connection file

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true ) {
    // Redirect to login page if user is not logged in
    header("Location: signup.php");
    exit;
}

$email = $_SESSION['email'] ?? null;
$user_email = $_SESSION['email'] ?? null;

// Fetch user details
$query_user = "SELECT name, email, profile_photo FROM users WHERE email = ?";
$stmt_user = $conn->prepare($query_user);
$stmt_user->bind_param("s", $email);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user = $result_user->fetch_assoc();

// Fetch booking details
$query_booking = "SELECT 
                    COUNT(*) AS total_trips, 
                    family_members AS total_family,
                    destination 
                  FROM user_booking 
                  WHERE user_email = ?";

$stmt_booking = $conn->prepare($query_booking);
$stmt_booking->bind_param("s", $user_email);
$stmt_booking->execute();
$result_booking = $stmt_booking->get_result();
$booking = $result_booking->fetch_assoc();

$stmt_user->close();
$stmt_booking->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to your CSS file -->
    <style>
        body {
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to bottom, #fef3e6, #ffddc1);
            color: #333;
        }

        .profile-container {
            width: 60%;
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }

        h1 {
            color: #ff7b54;
            font-size: 28px;
            text-align: center;
            margin-bottom: 20px;
        }

        p {
            text-align: center;

            font-size: 16px;
            margin: 10px 0;
            line-height: 1.6;
        }

        .profile-container strong {
            color: #555;
        }

        .btn-container {
            text-align: center;
            margin-top: 20px;
        }

        button {
            display: inline-block;
            padding: 12px 25px;
            font-size: 16px;
            color: #fff;
            background: #ff7b54;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #e06643;
        }

        /* Add some responsive design */
        @media (max-width: 768px) {
            .profile-container {
                width: 90%;
            }

            h1 {
                font-size: 24px;
            }

            p {
                font-size: 14px;
            }

            button {
                font-size: 14px;
                padding: 10px 20px;
            }
        }

        #pfp {
            width: 100px;
            height: auto;
            align: "center"

        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>
        <img src="<?php echo htmlspecialchars($user['profile_photo'] ?? 'uploads/profile.jpg'); ?>" alt="Profile Photo" style="width:150px; height:150px; border-radius:50%;">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Total Trips:</strong> <?php echo $booking['total_trips'] ?? 0; ?></p>
        <p><strong>Destinations traveled:</strong> <?php echo $booking['destination'] ?? 0; ?></p>
        <p><strong>Total Family Members:</strong> <?php echo $booking['total_family'] ?? 0; ?></p>
    </div>


<div class = "btn-container">
<form action="editprofile.php">
    <button type="submit" >EDIT YOUR PROFILE</button>
</form>
</div>


</body>
</html>
