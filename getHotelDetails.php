<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cityCode = htmlspecialchars($_POST['cityCode']);
    $radius = intval($_POST['radius']);

    // Fetch the access token
    $accessToken = getAccessToken("elPAXmyBGbSOGOs5YgErrEFEG9mttzGQ", "GZKKES8NzUcXLm53");

    // Set the Amadeus API endpoint
    $url = "https://test.api.amadeus.com/v1/reference-data/locations/hotels/by-city?cityCode={$cityCode}&radius={$radius}&radiusUnit=KM";
    
    // Initialize cURL session
    $ch = curl_init($url);
    
    // Set options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$accessToken}"
    ]);
    
    // Execute API request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    // Close cURL session
    curl_close($ch);
    
    // Process the API response
    if ($httpCode == 200) {
        $data = json_decode($response, true);
        
        if (isset($data['data'])) {
            echo "<h1>Hotel Details for {$cityCode}</h1><ul>";
            
            foreach ($data['data'] as $hotel) {
                $name = $hotel['name'];
                $distance = $hotel['distance']['value'];
                $unit = $hotel['distance']['unit'];
                $latitude = $hotel['geoCode']['latitude'];
                $longitude = $hotel['geoCode']['longitude'];
                $hotelid = $hotel['hotelId'];
                
                echo "<li><strong>$name</strong><br>";
                echo "Distance: $distance $unit<br>";
                echo "Location: ($latitude, $longitude)</li>";
                echo " hotel id: $hotelid<br><br>";
            }
            echo "</ul>";
        } else {
            echo "<p>No hotels found for this location.</p>";
        }
    } else {
        echo "<p>Failed to retrieve data. HTTP Code: $httpCode</p>";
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
