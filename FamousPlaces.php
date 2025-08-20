<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Famous Places</title>
    <style>
        /* Container styling */
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background-color: #f9f9f9;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
        }
        
        /* Title styling */
        h1 {
            text-align: center;
            color: #333;
        }
        
        /* Form styling */
        form {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        select, button {
            padding: 10px;
            font-size: 1em;
            border-radius: 4px;
            border: 1px solid #ccc;
            margin-top: 10px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }

        /* Famous places list styling */
        .places-list {
            margin-top: 20px;
        }
        .place-item {
            padding: 10px;
            background-color: #e9f5ff;
            border-radius: 4px;
            margin: 10px 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .place-item img {
            width: 100px;
            height: 80px;
            border-radius: 4px;
            object-fit: cover;
        }
        .place-name {
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Select a Country to Explore Famous Places</h1>
        
        <!-- Form for selecting a country -->
        <form id="countryForm" onsubmit="showFamousPlaces(event)">
            <label for="country">Choose a Country:</label>
            <select id="country" name="country" required>
                <option value="">--Select--</option>
                <option value="France">France</option>
                <option value="Italy">Italy</option>
                <option value="Japan">Japan</option>
                <option value="India">India</option>
                <option value="Australia">Australia</option>
                <option value="Mexico">Mexico</option>
                <option value="Bhutan">Bhutan</option>
                <option value="Nepal">Nepal</option>
            </select>
            <button type="submit">Explore</button>
        </form>
        
        <!-- Famous places list -->
        <div id="places" class="places-list"></div>
    </div>

    <script>
        function showFamousPlaces(event) {
            event.preventDefault();
            
            // Get selected country
            const country = document.getElementById("country").value;
            const placesDiv = document.getElementById("places");
            placesDiv.innerHTML = ""; // Clear previous places

// Define famous places with images for each country
const places = {
                France: [
                    { name: "Eiffel Tower", img: "https://www.etsy.com/in-en/listing/582252286/the-eiffel-tower-paris-france-sunset" },
                    { name: "Louvre Museum", img: "https://example.com/louvre.jpg" },
                    { name: "Notre-Dame Cathedral", img: "https://example.com/notre-dame.jpg" }
                ],
                Italy: [
                    { name: "Colosseum", img: "https://example.com/colosseum.jpg" },
                    { name: "Venice Canals", img: "https://example.com/venice.jpg" },
                    { name: "Leaning Tower of Pisa", img: "https://example.com/pisa.jpg" }
                ],
                Japan: [
                    { name: "Mount Fuji", img: "https://example.com/mount-fuji.jpg" },
                    { name: "Tokyo Tower", img: "https://example.com/tokyo-tower.jpg" },
                    { name: "Fushimi Inari Shrine", img: "https://example.com/fushimi-inari.jpg" }
                ],
                India: [
                    { name: "Taj Mahal", img: "https://example.com/taj-mahal.jpg" },
                    { name: "Jaipur City Palace", img: "https://example.com/jaipur-palace.jpg" },
                    { name: "Varanasi Ghats", img: "https://example.com/varanasi-ghats.jpg" }
                ],
                Australia: [
                    { name: "Sydney Opera House", img: "https://example.com/sydney-opera.jpg" },
                    { name: "Great Barrier Reef", img: "https://example.com/great-barrier-reef.jpg" },
                    { name: "Uluru", img: "https://example.com/uluru.jpg" }
                ],
                Mexico: [
                    { name: "Chichen Itza", img: "https://example.com/chichen-itza.jpg" },
                    { name: "Teotihuacan", img: "https://example.com/teotihuacan.jpg" },
                    { name: "Tulum Ruins", img: "https://example.com/tulum.jpg" }
                ],
                Bhutan: [
                    { name: "Tiger's Nest Monastery", img: "https://example.com/tigers-nest.jpg" },
                    { name: "Punakha Dzong", img: "https://example.com/punakha-dzong.jpg" },
                    { name: "Buddha Dordenma", img: "https://example.com/buddha-dordenma.jpg" }
                ],
                Nepal: [
                    { name: "Mount Everest", img: "https://example.com/everest.jpg" },
                    { name: "Pashupatinath Temple", img: "https://example.com/pashupatinath.jpg" },
                    { name: "Boudhanath Stupa", img: "https://example.com/boudhanath.jpg" }
                ]
            };

            // Generate the list of places
            if (country && places[country]) {
                places[country].forEach(place => {
                    const placeItem = document.createElement("div");
                    placeItem.className = "place-item";
                    
                    // Add image
                    const img = document.createElement("img");
                    img.src = place.img;
                    img.alt = place.name;

                    // Add place name
                    const name = document.createElement("div");
                    name.className = "place-name";
                    name.textContent = place.name;

                    // Append image and name to the place item
                    placeItem.appendChild(img);
                    placeItem.appendChild(name);
                    placesDiv.appendChild(placeItem);
                });
            } else {
                placesDiv.innerHTML = "<p>No places found for the selected country.</p>";
            }
        }
    </script>
</body>
</html>
