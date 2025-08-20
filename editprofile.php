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

<p><strong><h2> Update your Profile </h2></strong></p>
<form action="edit_profile.php" method="post">
    <label for="name"> Enter name </label>
    <input type = "text" name = "name" id = "name" required><br><Br>

    <label for="email"> Enter email </label>
    <input type = "text" name = "email" id = "email" required><br><Br>

    <button type="submit">Update Details </button>
</form>
</div>



<div class="profile-container">
<form action="upload.php" method="post" enctype="multipart/form-data">
    <label for="profile_photo">Upload Profile Photo:</label>
    <input type="file" name="profile_photo" id="profile_photo" accept="image/*" required>
    <button type="submit">Upload</button>
</form>
</div>

</body>
</html>