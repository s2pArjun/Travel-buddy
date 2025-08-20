<?php
// Replace with your access token function
$accessToken = getAccessToken("elPAXmyBGbSOGOs5YgErrEFEG9mttzGQ", "GZKKES8NzUcXLm53");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cityCode = htmlspecialchars($_POST['cityCode']);
    $radius = intval($_POST['radius']);
}

// Fetch hotels in the specified area
$url = "https://test.api.amadeus.com/v1/reference-data/locations/hotels/by-city?cityCode={$cityCode}&radius={$radius}&radiusUnit=KM";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer {$accessToken}"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    $data = json_decode($response, true);
    foreach ($data['data'] as $hotel) {
        echo "Hotel ID: " . $hotel['hotelId'] . " - Name: " . $hotel['name'] . "<br>";
    }
} else {
    echo "Failed to fetch hotels. HTTP Code: $httpCode";
}

// Access token function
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
