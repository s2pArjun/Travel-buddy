<?php
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_photo'])) {
    $email = $_SESSION['email']; // Assuming the user's email is stored in the session
    $target_dir = "uploads/";
    $file = $_FILES['profile_photo'];
    $target_file = $target_dir . basename($file["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if the file is an actual image
    $check = getimagesize($file["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        echo "File is not an image.";
        $uploadOk = 0;
    }

    // Check file size (5MB limit)
    if ($file["size"] > 5000000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if upload is allowed
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        // Move the uploaded file to the target directory
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            // Update the database with the new profile photo
            $sql = "UPDATE users SET profile_photo = ? WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $target_file, $email);

            if ($stmt->execute()) {
                echo "The file " . htmlspecialchars(basename($file["name"])) . " has been uploaded.";
                header("Location: profile.php"); // Redirect back to the profile page
            } else {
                echo "Sorry, there was an error updating your profile.";
            }
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}
?>
