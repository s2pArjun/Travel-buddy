<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: wheat;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 40px;
        }

        .about-section {
            background-color: #fff;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .team {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }

        .team-member {
            background-color: #fff;
            padding: 20px;
            margin: 10px;
            width: 30%;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            border-radius: 5px;
        }

        .team-member img {
            border-radius: 50%;
            max-width: 150px;
        }

        .team-member h3 {
            margin: 10px 0;
            color: #333;
        }

        footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 10px;
            margin-top: 50px;
        }

    </style>
</head>
<body>

    <header>
        <h1>About Us</h1>
    </header>

    <div class="container">
        <div class="about-section">
            <h2>Who We Are</h2>
            <p>We are passionate travelers dedicated to helping others explore the world. Our platform provides a seamless way to find and book flights, hotels, and discover exciting places. We believe in making travel accessible to everyone and aim to provide the best user experience possible.</p>
        </div>

        <h2>Our Team</h2>
        <div class="team">
            <div class="team-member">
                <img src="profile.jpg" alt="Team Member">
                <h3>Arjun kumar</h3>
                <p>Founder & CEO & Lead Developer</p>
            </div>
            <div class="team-member">
                <img src="profile.jpg" alt="Team Member">
                <h3>Ashutosh</h3>
                <p>Developer</p>
            </div>
            <div class="team-member">
                <img src="profile.jpg" alt="Team Member">
                <h3>Shubham kumar</h3>
                <p>Lead Developer</p>
            </div>
            <div class="team-member">
                <img src="profile.jpg" alt="Team Member">
                <h3>Mehal Bhatnagar</h3>
                <p>Head of Front End</p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Travel Website. All Rights Reserved.</p>
    </footer>

</body>
</html>
