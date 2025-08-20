                                                   <!-- FOR GETTING FLIGHT DETAILS -->
                                                   <!-- FOR GETTING FLIGHT DETAILS -->
                                                   <!-- FOR GETTING FLIGHT DETAILS -->
                                                    
                                                   <?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Redirect to login page if user is not logged in
    header("Location: login.php");
    exit;
}

// 2. Capture form data sent from the homepage
//sanitizing the user input to prevent malicious input
$destination = htmlspecialchars($_POST['destination']);
$travel_date =date('Y-m-d', strtotime($_POST['travel_date']));// This is in dd-mm-yyyy format
$preference = htmlspecialchars($_POST['preference']);// fastest, cheapest, expensive, longest


// Input validation
if (empty($destination) || empty($travel_date) || empty($preference)) {
    echo "All fields are required. Please make sure to provide a valid destination, date, and preference.";
    exit;
}


// Debug: Log the destination input
error_log("Destination input: " . $destination); // Log the input to the error log

// 3. Load the Amadeus API (you need to install Amadeus SDK via Composer)
require 'vendor/autoload.php';
use Amadeus\Amadeus;
use Amadeus\Exceptions\ResponseException;

// 4. Initialize Amadeus client with your API keys
$amadeus = Amadeus::builder("EY5DeWyhiGFOwRuRb4KyBH7KR7c3GSD2","WlE47pylutNrmAsT")->build();

// 5. Fetch flight data from Amadeus based on the user's input
$filteredFlights = []; // Initialize as an empty array
$response = []; // Initialize response variable

    // Map user-friendly names to IATA codes
    $destinationMapping = [
        'London' => 'LHR', // London Heathrow
        'New York' => 'JFK', // John F. Kennedy International Airport
        'Beijing' => 'PEK', // Beijing Capital International Airport
        'Delhi' => 'DEL', // Indira Gandhi International Airport
        'Toronto' => 'YYZ', // Toronto Pearson International Airport
        'Nice' => 'NCE', // Nice Côte d'Azur Airport (closest to Monaco)
        'Paris' => 'CDG', // Charles de Gaulle Airport
        'Tokyo' => 'NRT', // Narita International Airport
        'Zurich' => 'ZRH', // Zurich Airport
        'Seoul' => 'ICN', // Incheon International Airport
    ];

    // Get the correct IATA code
    $destinationCode = $destinationMapping[$destination] ?? null;

    if (!$destinationCode) {
        echo "Invalid destination. Please choose from: " . implode(', ', array_keys($destinationMapping));
        exit;
    }

    $originMapping = [
        'London' => 'LHR', // London Heathrow
    ];

    // Ensure the origin is also properly mapped
$originCode = $originMapping['London']; // Assuming London is always the origin

try{
    // Fetch flight data
    $response = $amadeus->getShopping()->getFlightOffers()->get([
        'originLocationCode' => 'LHR',  // Assuming London Heathrow as the origin
        'destinationLocationCode' => $destinationCode,  // Mapped IATA code
        'departureDate' => $travel_date,  // Travel date from form
        'adults' => 1, // Assuming 1 adult for now
    ]);

    // Log the full response for debugging
    // Debug: Log the API request parameters

    // Check if response contains flight offers
    if (is_array($response) && !empty($response)) {
        foreach ($response as $flightOffer) {
            // Assuming $flightOffer is an instance of Amadeus\Resources\FlightOffer
            // Use the public method to get the price
            $price = $flightOffer->getPrice()->getTotal(); // Total price
            $currency = $flightOffer->getPrice()->getCurrency(); // Currency
            
            // Access carrier code
            $segments = $flightOffer->getItineraries()[0]->getSegments(); // Get the first itinerary's segments
            $carrier = $segments[0]->getCarrierCode(); // Airline code

            // Output the flight offer details
            echo "Price: $price $currency<br>";
            echo "Carrier: $carrier<br>";
            echo "-----------------------------------<br>";
        }
    } else {
        echo "No flight data found.";
    }

} catch (ResponseException $e) {
    // Log error to the server log
    error_log("Amadeus API Error: " . $e->getMessage());
    echo "Sorry, we couldn't retrieve flight data at the moment. Please try again later.";
}

//parsing function to convert duration from iso 8601 to seconds
function parseDuration($duration) {
    preg_match('/PT((\d+)H)?((\d+)M)?/', $duration, $matches);
    $hours = isset($matches[2]) ? (int)$matches[2] : 0;
    $minutes = isset($matches[4]) ? (int)$matches[4] : 0;
    return $hours * 3600 + $minutes * 60;
}


// 7. Function to filter flights based on user's preference
// Updated filter function
function filterFlightsByPreference($flights, $preference) {
    switch ($preference) {
        case 'fastest':
            usort($flights, function ($a, $b) {
                return parseDuration($a['itineraries'][0]['duration']) <=> parseDuration($b['itineraries'][0]['duration']);
            });
            break;
        case 'cheapest':
            usort($flights, function ($a, $b) {
                return $a['price']['total'] <=> $b['price']['total'];
            });
            break;
        case 'expensive':
            usort($flights, function ($a, $b) {
                return $b['price']['total'] <=> $a['price']['total'];
            });
            break;
            case 'longest':
                usort($flights, function ($a, $b) {
                    return parseDuration($b['itineraries'][0]['duration']) <=> parseDuration($a['itineraries'][0]['duration']);
                });
                break;
            
    }
    return $flights;
}


// 8. Display the filtered flight results
// Display the filtered flight results
if (!empty($filteredFlights)) {
    echo "<h2>Available Flights:</h2>";
    foreach ($filteredFlights as $flight) {
        echo "<div>";
        echo "Flight from " . $flight->itineraries[0]->segments[0]->departure->iataCode . " to " . $flight->itineraries[0]->segments[0]->arrival->iataCode . "<br>";
        echo "Price: $" . $flight->price->total . "<br>";
        echo "Duration: " . $flight->itineraries[0]->duration . "<br>";
        echo "Departure: " . $flight->itineraries[0]->segments[0]->departure->at . "<br>";
        echo "</div><br>";
    }
} else {
    echo "No flights available based on your criteria.";
}


?>
