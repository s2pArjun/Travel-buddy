<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user inputs from the form
    $hotelIds = htmlspecialchars($_POST['hotelIds']); // Single or comma-separated hotel IDs
    $adults = intval($_POST['adults']);
    $checkInDate = htmlspecialchars($_POST['checkInDate']);
    $checkOutDate = htmlspecialchars($_POST['checkOutDate']);
    $roomQuantity = intval($_POST['roomQuantity']);
    $countryOfResidence = htmlspecialchars($_POST['countryOfResidence']);
    $priceRange = htmlspecialchars($_POST['priceRange']);
    $currency = htmlspecialchars($_POST['currency']);
    $paymentPolicy = htmlspecialchars($_POST['paymentPolicy']);
    $boardType = htmlspecialchars($_POST['boardType']);

    // Fetch the access token
    $accessToken = getAccessToken("elPAXmyBGbSOGOs5YgErrEFEG9mttzGQ", "GZKKES8NzUcXLm53");

    // Construct the API URL with user inputs
    $url = "https://test.api.amadeus.com/v3/shopping/hotel-offers?" . http_build_query([
        'hotelIds' => $hotelIds,
        'adults' => $adults,
        'checkInDate' => $checkInDate,
        'checkOutDate' => $checkOutDate,
        'roomQuantity' => $roomQuantity,
        'countryOfResidence' => $countryOfResidence,
        'priceRange' => $priceRange,
        'currency' => $currency,
        'paymentPolicy' => $paymentPolicy,
        'boardType' => $boardType,
    ]);

    // Initialize cURL session
    $ch = curl_init($url);

    // Set options for the cURL session
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$accessToken}"
    ]);

    // Execute API request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Close the cURL session
    curl_close($ch);

    // Process the API response
    if ($httpCode == 200) {
        $data = json_decode($response, true);

        if (isset($data['data'])) {
            echo "<h1>Hotel Offers</h1><ul>";

            foreach ($data['data'] as $offer) {
                $hotel = $offer['hotel'];
                $name = $hotel['name'];
                $latitude = $hotel['latitude'];
                $longitude = $hotel['longitude'];
                $price = $offer['offers'][0]['price']['total'];
                $currency = $offer['offers'][0]['price']['currency'];
                $checkIn = $offer['offers'][0]['checkInDate'];
                $checkOut = $offer['offers'][0]['checkOutDate'];

                echo "<li><strong>$name</strong><br>";
                echo "Location: ($latitude, $longitude)<br>";
                echo "Price: $price $currency<br>";
                echo "Check-In: $checkIn<br>";
                echo "Check-Out: $checkOut</li><br>";
            }
            echo "</ul>";
        } else {
            echo "<p>No offers found for the provided criteria.</p>";
        }
    } else {
        echo "<p>Failed to retrieve offers. HTTP Code: $httpCode</p>";
        echo "<p>Response: $response</p>";
    }
}

function getAccessToken($clientId, $clientSecret) {
    $url = "https://test.api.amadeus.com/v1/security/oauth2/token";
    $data = [
        "grant_type" => "client_credentials",
        "client_id" => $clientId,
        "client_secret" => $clientSecret
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/x-www-form-urlencoded"
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode == 200) {
        $result = json_decode($response, true);
        return $result['access_token'];
    } else {
        die("Failed to get access token.");
    }
}
?>
