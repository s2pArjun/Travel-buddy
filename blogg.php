<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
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
            padding: 10px;
            text-align: center;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
        }

        .post {
            background-color: #fff;
            border-radius: 5px;
            margin-bottom: 20px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .post img {
            max-width: 100%;
            border-radius: 5px;
        }

        .post h2 {
            color: #333;
        }

        .post p {
            line-height: 1.6;
            color: #555;
        }

        .post .read-more {
            display: inline-block;
            margin-top: 10px;
            color: #007BFF;
            text-decoration: none;
        }

        .post .read-more:hover {
            text-decoration: underline;
        }

        footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .center{
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .center-text {
            text-align: center;
            padding: 50px 0; /* Adds space above and below the text */
            background: linear-gradient(135deg, #007BFF, #00c6ff); /* Gradient background */
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .center-text h1 {
            font-size: 48px; /* Larger font size for emphasis */
            letter-spacing: 4px; /* Adds space between letters */
            text-transform: uppercase; /* Makes the text uppercase */
            margin: 0;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3); /* Adds shadow to text */
            animation: fadeInUp 2s ease-in-out; /* Animation to bring text from the bottom */
        }

        .center-text p {
            margin: 0;
            font-size: 18px;
        }

        /* Animation */
        @keyframes fadeInUp {
            0% {
                transform: translateY(30px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

    </style>
</head>
<body>

    <header>
        <h1>Travel Blog</h1>
    </header>

    <div class="center-text">
        <h1>Explore, Dream, Discover</h1>
    </div>

    <div class="container">
        <div class="post">
            <img src="your-image.jpg" alt="Travel Destination">
            <h2>Exploring the Beauty of Bali</h2>
            <p>Bali is known for its forested volcanic mountains, iconic rice paddies, beaches, and coral reefs...A Tropical Paradise Awaits: Experience Bali’s Rich Culture, Stunning Beaches, and Spiritual Serenity!</p>
            <a href="https://www.bali.com/" target="_blank" class="read-more">Read More</a>
        </div>

        <div class="post">
            <img src="your-image.jpg" alt="Travel Destination">
            <h2>Discover the Culture of Kyoto</h2>
            <p>"Where Tradition Meets Tranquility: Wander Through Zen Gardens and Majestic Temples of Japan's Ancient Capital Kyoto, once the capital of Japan, is a city known for its classical Buddhist temples, as well as gardens...</p>
            <a href="https://www.japan.travel/en/uk/regions/kyoto/" target="_blank" class="read-more">Read More</a>
        </div>

        <div class="post">
            <img src="your-image.jpg" alt="Travel Destination">
            <h2>Discover the Culture of Rajasthan</h2>
            <p>Experience the Royal Splendor: Where Every Fort Whispers Tales of Valor and Romance!"</p>
            <a href="https://www.royalrajasthan.com/" target="_blank" class="read-more">Read More</a>
        </div>


        <div class="post">
            <img src="your-image.jpg" alt="Travel Destination">
            <h2>Get lost in the beauty of berlin</h2>
            <p>A City of Contrasts: From Prussian Palaces to Modern Marvels, Discover the Pulse of History!"</p>
            <a href="https://www.visitberlin.de/en/berlin" target="_blank" class="read-more">Read More</a>
        </div>


        <div class="post">
            <img src="your-image.jpg" alt="Travel Destination">
            <h2>Discover the Culture of Honshu Islandh2</h2>
            <p> "Nature and Tradition Unite: Explore Japan's Heart, Where Cherry Blossoms Dance Amidst Ancient Temples!"</p>
            <a href="https://www.japan.travel/en/uk/regions/honshu/" target="_blank" class="read-more">Read More</a>
        </div>


        <div class="post">
            <img src="your-image.jpg" alt="Travel Destination">
            <h2>Get mesmerised in the beauty of Switzerland</h2>
            <p>A Symphony of Peaks and Valleys: Discover the Land of Chocolate, Watches, and Timeless Beauty!" </p>
            <a href="https://www.myswitzerland.com/en/destinations/" target="_blank" class="read-more">Read More</a>
        </div>

        <!-- Add more blog posts here -->
    </div>

    <footer>
        <p>&copy; 2024 Travel Website. All Rights Reserved.</p>
    </footer>

</body>
</html>
