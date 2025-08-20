                                                   <!-- FOR GETTING HOTELS DETAILS -->
                                                   <!-- FOR GETTING HOTELS DETAILS -->
                                                   <!-- FOR GETTING HOTELS DETAILS -->
<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Redirect to login page if the user is not logged in
    header("Location: signup.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Booking</title>
    <style>
<style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #FFF8E7; /* Warm background color */
            color: #4A2C2A; /* Warm text color */
        }
        header {
            background-color: #FFAB76; /* Warm header color */
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        header h1 {
            margin: 0;
            color: #fff;
            font-size: 2rem;
        }
        main {
            padding: 20px;
        }
        h2 {
            color: #D65A31;
            border-bottom: 2px solid #D65A31;
            padding-bottom: 5px;
            display: inline-block;
        }
        form {
            background-color: #FFE4C4; /* Light warm form background */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #4A2C2A;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #D65A31;
            border-radius: 5px;
            font-size: 1rem;
        }
        button {
            background-color: #D65A31;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #FF5722;
        }
        #hotelList ul {
            list-style: none;
            padding-left: 0;
        }
        #hotelList ul li {
            background-color: #FFDAB9; /* Light peach background */
            margin: 5px 0;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        pre {
            background-color: #FFF4E3; /* Subtle background for result area */
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #FFDAB9;
            overflow-x: auto;
            font-size: 1rem;
        }
        footer {
            text-align: center;
            padding: 10px;
            background-color: #FFAB76;
            color: white;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
    </style>
</head>
<body>
    <!-- Search Hotels by City -->
    <h1>Find Hotels by City</h1>
    <form action="getHotelDetails.php" method="POST">
        <label for="cityCode">City Code:</label>
        <input type="text" id="cityCode" name="cityCode" required><br>

        <label for="radius">Radius (km):</label>
        <input type="number" id="radius" name="radius" value="5" required><br>
        </select><br>

        <button type="submit">Find Hotels</button>
    </form>

    <h1>Hotel Booking System</h1>


    <!-- Hotel Booking Form -->
    <h2>Book Hotels // CURRENTLY NOT WORKING</h2>
    <!-- <form id="hotelForm" method = "post" action = "processHotelBooking.php"> -->
    <label for="hotelIds">Hotel IDs (comma-separated):</label>
    <input type="text" id="hotelIds" name="hotelIds" required><br>

    <label for="adults">Number of Adults:</label>
    <input type="number" id="adults" name="adults" min="1" max="9" required><br>

    <label for="checkInDate">Check-in Date:</label>
    <input type="date" id="checkInDate" name="checkInDate" required><br>

    <label for="checkOutDate">Check-out Date:</label>
    <input type="date" id="checkOutDate" name="checkOutDate" required><br>

    <label for="roomQuantity">Number of Rooms:</label>
    <input type="number" id="roomQuantity" name="roomQuantity" min="1" max="9" required><br>

    <label for="countryOfResidence">Country of Residence:</label>
    <input type="text" id="countryOfResidence" name="countryOfResidence" required><br>

        <label for="priceRange">Price Range:</label>
        <input type="text" id="priceRange" name="priceRange" placeholder="200-300"><br>

        <label for="currency">Currency:</label>
        <input type="text" id="currency" name="currency" maxlength="3" placeholder="USD"><br>

        <label for="paymentPolicy">Payment Policy:</label>
        <select id="paymentPolicy" name="paymentPolicy">
            <option value="NONE">None</option>
            <option value="GUARANTEE">Guarantee</option>
            <option value="DEPOSIT">Deposit</option>
        </select><br>

        <label for="boardType">Board Type:</label>
        <select id="boardType" name="boardType">
            <option value="ROOM_ONLY">Room Only</option>
            <option value="BREAKFAST">Breakfast</option>
            <option value="HALF_BOARD">Half Board</option>
            <option value="FULL_BOARD">Full Board</option>
            <option value="ALL_INCLUSIVE">All Inclusive</option>
        </select><br>

        <button type="submit">BOOK</button>
    </form>



    <script>
    // Predefined hotel data
    const hotelData = {
        US: [
            { hotelId: "US001", name: "Hotel California" },
            { hotelId: "US002", name: "New York Grand Hotel" },
            { hotelId: "US003", name: "Miami Beach Resort" },
            { hotelId: "US004", name: "Las Vegas Luxury Suites" }
        ],
        GB: [
            { hotelId: "GB001", name: "London Marriott" },
            { hotelId: "GB002", name: "Manchester Royal" },
            { hotelId: "GB003", name: "Edinburgh Castle Hotel" },
            { hotelId: "GB004", name: "Oxford City Lodge" }
        ],
        FR: [
            { hotelId: "FR001", name: "Paris Eiffel View" },
            { hotelId: "FR002", name: "Lyon Luxury Suites" },
            { hotelId: "FR003", name: "Nice Beach Hotel" },
            { hotelId: "FR004", name: "Cannes Riviera Resort" }
        ],
        IN: [
            { hotelId: "IN001", name: "Taj Mahal Palace" },
            { hotelId: "IN002", name: "Leela Ambience" },
            { hotelId: "IN003", name: "ITC Maurya Delhi" },
            { hotelId: "IN004", name: "Oberoi Udaivilas" }
        ],
        CN: [
            { hotelId: "CN001", name: "Beijing Grand Palace" },
            { hotelId: "CN002", name: "Shanghai Skyline Hotel" },
            { hotelId: "CN003", name: "Guangzhou Pearl River Suites" },
            { hotelId: "CN004", name: "Xi'an Terracotta Hotel" }
        ],
        CA: [
            { hotelId: "CA001", name: "Toronto Skyline Inn" },
            { hotelId: "CA002", name: "Vancouver Harbor Hotel" },
            { hotelId: "CA003", name: "Montreal City Lodge" },
            { hotelId: "CA004", name: "Banff Mountain Resort" }
        ],
        JP: [
            { hotelId: "JP001", name: "Tokyo Tower Inn" },
            { hotelId: "JP002", name: "Kyoto Imperial Suites" },
            { hotelId: "JP003", name: "Osaka Castle Hotel" },
            { hotelId: "JP004", name: "Hokkaido Snow Lodge" }
        ],
        CH: [
            { hotelId: "CH001", name: "Zurich Lake View" },
            { hotelId: "CH002", name: "Geneva Luxury Suites" },
            { hotelId: "CH003", name: "Interlaken Alpine Lodge" },
            { hotelId: "CH004", name: "Lucerne Riverside Hotel" }
        ],
        KR: [
            { hotelId: "KR001", name: "Seoul City Grand" },
            { hotelId: "KR002", name: "Busan Beach Resort" },
            { hotelId: "KR003", name: "Incheon Airport Hotel" },
            { hotelId: "KR004", name: "Jeju Island Paradise" }
        ]
    };

    // Update hotel list based on selected country
    document.getElementById('countrySelect').addEventListener('change', (event) => {
        const countryCode = event.target.value;
        const hotelListDiv = document.getElementById('hotelList');

        // Clear the hotel list
        hotelListDiv.innerHTML = '';

        if (hotelData[countryCode]) {
            const hotelList = hotelData[countryCode];
            const ul = document.createElement('ul');
            hotelList.forEach(hotel => {
                const li = document.createElement('li');
                li.textContent = `${hotel.name} (ID: ${hotel.hotelId})`;
                ul.appendChild(li);
            });
            hotelListDiv.appendChild(ul);
        } else {
            hotelListDiv.textContent = 'No hotels found for this country.';
        }
    });


    </script>
</body>
</html>

