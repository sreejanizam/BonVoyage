<?php
session_start();
require 'config.php'; // Ensure database connection file is included

// Facility prices array
$facilityPrices = [
    "camping-gear" => 500, "trekking-kit" => 300, "rafting-gear" => 400, "first-aid" => 150, "emergency-support" => 350,
    "insurance" => 250, "campfire" => 200, "music-festival" => 500, "pub-night" => 150, "bungee-jumping" => 2000,
    "scuba-diving" => 3500, "skydiving" => 6000, "paragliding" => 3000, "camping-site" => 1000, "mountain-lodge" => 2000,
    "budget-hotel" => 1500, "off-road-jeep" => 1500, "helicopter-ride" => 5000, "bike-rental" => 500, "bbq-dinner" => 300,
    "local-cuisine" => 200, "energy-food" => 150, "spa-massage" => 700, "hot-spring" => 600, "yoga" => 350,
    "beach-volleyball" => 100, "survival-games" => 250, "campfire-stories" => 150, "drone-footage" => 1000,
    "professional-photoshoot" => 2000, "video-documentary" => 3000, "temple-visits" => 300, "local-guide" => 400,
    "educational-tours" => 500, "group-activities" => 300, "nightlife" => 400, "party-venues" => 700,
    "romantic-dinner" => 1000, "private-tours" => 1500, "kid-friendly" => 200, "senior-friendly" => 250,
    "veg-meals" => 150, "non-veg-meals" => 200, "luxury-hotel" => 4000, "suite" => 5000, "bus-travel" => 500,
    "train-travel" => 800, "flight-travel" => 5000, "theme-park" => 1000, "movie-night" => 300, "local-events" => 250,
    "english-guide" => 350, "local-language-guide" => 400, "multi-language" => 500, "luxury-suite" => 500,
    "beachfront-room" => 400, "couples-spa" => 250, "sunset-cruise" => 350, "wine-tasting" => 200,
    "champagne-on-arrival" => 100, "personalized-gifts" => 80, "flight" => 2000, "car" => 500, "train" => 300,
    "secluded-beach" => 300, "private-garden" => 250, "candid-photoshoot" => 400, "romantic-proposal" => 700,
    "dress-trial" => 150
];

// Check if the user is redirected from the booking form
if (!isset($_SESSION['booking_id'])) {
    echo "<script>alert('No booking ID found. Please book your trip first.'); window.location.href='booking.php';</script>";
    exit();
}

// Fetch the latest booking ID from the session
$booking_id = $_SESSION['booking_id'];

// Fetch data from book_form table to pre-fill user details
$booking_query = "SELECT name, email, phone, base_price FROM book_form WHERE id = ?";
$stmt = $conn->prepare($booking_query);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();
$stmt->close();

if (!$booking) {
    echo "<script>alert('No booking found for this ID. Please book your trip first.'); window.location.href='booking.php';</script>";
    exit();
}

// Pre-fill user details
$name = $booking['name'];
$email = $booking['email'];
$phone = $booking['phone'];
$base_price = $booking['base_price']; // Fetch base price

// Check if form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate required fields
    if (!isset($_POST['trip-type'])) {
        echo "<script>alert('Missing required fields. Please fill in all details.'); window.location.href='customization.php';</script>";
        exit();
    }

    // Sanitize user inputs
    $trip_type = mysqli_real_escape_string($conn, trim($_POST['trip-type']));

    // Process selected facilities
    $facilities_str = "";
    $totalAmount = 0;

    if (!empty($_POST['facilities']) && is_array($_POST['facilities'])) {
        $selectedFacilities = array_map('trim', $_POST['facilities']); // Sanitize array values
        $facilities_str = implode(", ", $selectedFacilities);

        // Calculate total facility cost
        foreach ($selectedFacilities as $facility) {
            if (isset($facilityPrices[$facility])) {
                $totalAmount += $facilityPrices[$facility];
            }
        }
    }

    // Debugging: Log the selected facilities and total amount
    error_log("Selected Facilities: " . $facilities_str);
    error_log("Total Amount: " . $totalAmount);

    // Insert customization details into custom_trips table
    $insert_query = "INSERT INTO custom_trips (booking_id, name, email, phone, trip_type, facilities, total_amount, base_price) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("issssdds", $booking_id, $name, $email, $phone, $trip_type, $facilities_str, $totalAmount, $base_price);

    // After inserting into custom_trips
    if ($stmt->execute()) {
        echo "<script>alert('Trip customization submitted successfully! Redirecting to payment page.'); window.location.href='payment.php';</script>";
    } else {
        echo "<script>alert('Error: Could not submit customization. Please try again.'); window.location.href='customization.php';</script>";
    }

    $stmt->close();
}
?>
   
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bon Voyage - Customize Your Trip</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: url("Coconut-Palm.jpg") no-repeat center center fixed;
        }

        header {
            background-color: #a5d6a7; /* Pastel green */
            color: #ffffff;
            text-align: center;
            padding: 1rem 0;
        }

        header img {
            height: 75px;
            width: 80px;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            background: #ffffff; /* White background for the form */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h1, h2, h3 {
            color: #4caf50; /* Pastel green */
        }

        form {
            display: flex;
            flex-direction: column;
        }

      
           label {
            font-weight: bold;
            margin-top: 15px;
            color: #4caf50; /* Pastel green */
        }

        input[type="text"], input[type="email"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="checkbox"] {
            margin-right: 10px;
        }

        .form-section {
            margin-bottom: 20px;
        }

        .form-section h3 {
            margin-bottom: 10px;
            color: #4caf50; /* Pastel green */
        }

        .form-section div {
            margin-bottom: 10px;
        }

        button {
            background-color: #ffab91; /* Pastel orange */
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #ff8a65; /* Darker pastel orange on hover */
        }

        .trip-options {
            background-color: #ffe0b2; /* Light pastel orange background for trip options */
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }

        .trip-options h4 {
            color: #4caf50; /* Pastel green for trip option headers */
        }

        /* Message styling */
        .message {
            background: #81c784; /* Pastel green */
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            border-radius: 5px;
            margin: 20px 0;
        }
		 
 a {
            color: black; /* Change anchor link color to a darker gray */
            text-decoration: none; /* Remove underline from links */
            margin-right: 25px; /* Increase space to the right of each link */
        }

        a:hover {
            color: #ffffff; /* Change color on hover for better visibility */
        }

        /* Optional: Control the logo size */
        .logo {
            height: 100px; /* Set the desired height */
            width: auto; /* Maintain aspect ratio */
        }
    </style>
</head>
<body>
    <header>
         <h1>Bon Voyage - Customize Your Trip</h1>
        <a href="#"><img src="images/logo2.png" class="logo" alt="Logo"></a>
    </header>

    <div class="container">
    
        <form action="customization.php" method="post">
        <!-- Personal Details -->
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>

            <!-- Trip Type -->
            <div class="form-section">
                <h3>Select Trip Type</h3>
                <select id="trip-type" name="trip-type" required>
                    <option value="">-- Select Trip Type --</option>
                    <option value="adventure">Adventure Trip</option>
                    <option value="pilgrimage">Pilgrimage</option>
                    <option value="school">School Trip</option>
                    <option value="bachelor-party">Bachelor Party</option>
                    <option value="honeymoon">Honeymoon</option>
                    <option value="family">Family Trip</option>
                </select>
            </div>

            <!-- Facilities -->
            <div class="form-section">
                <h3>Include/Exclude Facilities</h3>

                <!-- Adventure Trip -->
                <div id="adventure-options" class="trip-options" style="display: none;">
                    <h4>Adventure Trip Options</h4>
                    
            
    <!-- Adventure Equipment -->
    <div>
        <h5>Adventure Equipment:</h5>
        <input type="checkbox" name="facilities[]" id="camping-gear"  value="camping-gear">
        <label for="camping-gear">Camping equipment (₹400)</label>
        <input type="checkbox" name="facilities[]" id="trekking-kit"  value="trekking-kit">
        <label for="trekking-kit">Trekking Kit (₹500)</label>
        <input type="checkbox" name="facilities[]" id="rafting-gear"  value="rafting-gear">
        <label for="rafting-gear"> River Rafting Gear (₹500)</label>
    </div>

    <!-- Medical Assistance -->
    <div>
        <h5>Medical Assistance:</h5>
        <input type="checkbox" name="facilities[]" id="first-aid"  value="first-aid">
        <label for="first-aid">First Aid Kit (₹200)</label>
        <input type="checkbox" name="facilities[]" id="emergency-support"  value="emergency-support">
        <label for="emergency-support">Emergency Support Team (₹1000)</label>
        <input type="checkbox" name="facilities[]" id="insurance"  value="insurance">
        <label for="insurance">Adventure Travel Insurance (₹500)</label>
    </div>

    <!-- Nightlife & Party Options -->
    <div>
        <h5>Nightlife & Party Options:</h5>
        <input type="checkbox" id="campfire" name="facilities[]" value="campfire">
        <label for="campfire">Campfire Party (₹500)</label>
        <input type="checkbox" id="music-festival" name="facilities[]" value="music-festival">
        <label for="music-festival">Music Festival (₹1000)</label>
        <input type="checkbox" id="pub-night" name="facilities[]" value="pub-night">
        <label for="pub-night">Local Pub Night (₹1000)</label>
    </div>

    <!-- Adventure Activities -->
    <div>
        <h5>Adventure Activities:</h5>
        <input type="checkbox" id="bungee-jumping" name="facilities[]" value="bungee-jumping">
        <label for="bungee-jumping">Bungee Jumping (₹1500)</label>
        <input type="checkbox" id="scuba-diving" name="facilities[]" value="scuba-diving">
        <label for="scuba-diving">Scuba Diving (₹3000)</label>
        <input type="checkbox" id="skydiving" name="facilities[]" value="skydiving">
        <label for="skydiving">Skydiving (₹5000)</label>
        <input type="checkbox" id="paragliding" name="facilities[]" value="paragliding">
        <label for="paragliding">Paragliding (₹4500)</label>
    </div>

    <!-- Accommodation Preferences -->
    <div>
        <h5>Accommodation Preferences:</h5>
        <input type="checkbox" id="camping-site" name="facilities[]" value="camping-site">
        <label for="camping-site">Camping Site (₹500)</label>
        <input type="checkbox" id="mountain-lodge" name="facilities[]" value="mountain-lodge">
        <label for="mountain-lodge">Mountain Lodge (₹2000)</label>
        <input type="checkbox" id="budget-hotel" name="facilities[]" value="budget-hotel">
        <label for="budget-hotel">Budget Hotel (₹2500)</label>
    </div>

    <!-- Travel & Transport Preferences -->
    <div>
        <h5>Travel & Transport Preferences:</h5>
        <input type="checkbox" id="off-road-jeep" name="facilities[]" value="off-road-jeep">
        <label for="off-road-jeep">Off-Road Jeep Safari (₹500)</label>
        <input type="checkbox" id="helicopter-ride" name="facilities[]" value="helicopter-ride">
        <label for="helicopter-ride">Helicopter Ride (₹3000)</label>
        <input type="checkbox" id="bike-rental" name="facilities[]" value="bike-rental">
        <label for="bike-rental">Bike Rental (₹700)</label>
    </div>

    <!-- Food & Drinks -->
    <div>
        <h5>Food & Drinks:</h5>
        <input type="checkbox" id="bbq-dinner" name="facilities[]" value="bbq-dinner">
        <label for="bbq-dinner">BBQ Dinner (₹350)</label>
        <input type="checkbox" id="local-cuisine" name="facilities[]" value="local-cuisine">
        <label for="local-cuisine">Local Cuisine Tasting (₹500)</label>
        <input type="checkbox" id="energy-food" name="facilities[]" value="energy-food">
        <label for="energy-food">Energy Meals for Treks (₹400)</label>
    </div>

    <!-- Relaxation & Recovery -->
    <div>
        <h5>Relaxation & Recovery:</h5>
        <input type="checkbox" id="spa-massage" name="facilities[]" value="spa-massage">
        <label for="spa-massage">Spa & Massage (₹1000)</label>
        <input type="checkbox" id="hot-spring" name="facilities[]" value="hot-spring">
        <label for="hot-spring">Hot Spring Bath (₹500)</label>
        <input type="checkbox" id="yoga" name="facilities[]" value="yoga">
        <label for="yoga">Yoga & Meditation (₹700)</label>
    </div>

    <!-- Games & Entertainment -->
    <div>
        <h5>Games & Entertainment:</h5>
        <input type="checkbox" id="beach-volleyball" name="facilities[]" value="beach-volleyball">
        <label for="beach-volleyball">Beach Volleyball (₹200)</label>
        <input type="checkbox" id="survival-games" name="facilities[]" value="survival-games">
        <label for="survival-games">Survival Games (₹450)</label>
        <input type="checkbox" id="campfire-stories" name="facilities[]" value="campfire-stories">
        <label for="campfire-stories">Campfire Storytelling (₹150)</label>
    </div>

    <!-- Photography & Memories -->
    <div>
        <h5>Photography & Memories:</h5>
        <input type="checkbox" id="drone-footage" name="facilities[]" value="drone-footage">
        <label for="drone-footage">Drone Footage (₹1500)</label>
        <input type="checkbox" id="professional-photoshoot" name="facilities[]" value="professional-photoshoot">
        <label for="professional-photoshoot">Professional Photoshoot (₹2000)</label>
        <input type="checkbox" id="video-documentary" name="facilities[]" value="video-documentary">
        <label for="video-documentary">Video Documentary of the Trip (₹3500)</label>
    </div>
</div>

                <!-- Pilgrimage -->
                <div id="pilgrimage-options" class="trip-options" style="display: none;">
                    <h4>Pilgrimage Options</h4>
                    <div>
                        <input type="checkbox" id="temple-visits" name="facilities[]" value="temple-visits">
                        <label for="temple-visits">Temple Visits (₹800)</label>
                    </div>
                    <div>
                        <input type="checkbox" id="local-guide" name="facilities[]" value="local-guide">
                        <label for="local-guide">Local Guide (₹300)</label>
                    </div>
                </div>

                <!-- School Trip -->
                <div id="school-options" class="trip-options" style="display: none;">
                    <h4>School Trip Options</h4>
                    <div>
                        <input type="checkbox" id="educational-tours" name="facilities[]" value="educational-tours">
                        <label for="educational-tours">Educational Tours (₹350)</label>
                    </div>
                    <div>
                        <input type="checkbox" id="group-activities" name="facilities[]" value="group-activities">
                        <label for="group-activities">Group Activities (₹400)</label>
                    </div>
                </div>

                <!-- Bachelor Party -->
                <div id="bachelor-options" class="trip-options" style="display: none;">
                    <h4>Bachelor Party Options</h4>
                    <div>
                        <input type="checkbox" id="nightlife" name="facilities[]" value="nightlife">
                        <label for="nightlife">Nightlife (₹300)</label>
                    </div>
                    <div>
                        <input type="checkbox" id="party-venues" name="facilities[]" value="party-venues">
                        <label for="party-venues">Party Venues (₹350)</label>
                    </div>
                </div>

                <!-- Honeymoon -->
              
<div id="honeymoon-options" class="trip-options" style="display: none;">
    <h4>Honeymoon Options</h4>
   <!-- Honeymoon -->
<div id="honeymoon-options" class="trip-options" style="display: none;">
    
        <input type="checkbox" id="romantic-dinner" name="facilities[]" value="romantic-dinner">
        <label for="romantic-dinner">Romantic Dinner (₹2000)</label>
    </div>
    <div>
        <input type="checkbox" id="private-tours" name="facilities[]" value="private-tours">
        <label for="private-tours">Private Tours (₹500)</label>
    </div>
    <div>
        <h5>Accommodation Preferences:</h5>
        <input type="checkbox" id="luxury-suite" name="facilities[]" value="luxury-suite">
        <label for="luxury-suite">Luxury Suite (₹2500)</label>
        <input type="checkbox" id="beachfront-room" name="facilities[]" value="beachfront-room">
        <label for="beachfront-room">Beachfront Room (₹3000)</label>
    </div>
    <div>
        <h5>Activities:</h5>
        <input type="checkbox" id="couples-spa" name="facilities[]" value="couples-spa">
        <label for="couples-spa">Couples Spa Treatment (₹1800)</label>
        <input type="checkbox" id="sunset-cruise" name="facilities[]" value="sunset-cruise">
        <label for="sunset-cruise">Sunset Cruise (₹500)</label>
        <input type="checkbox" id="wine-tasting" name="facilities[]" value="wine-tasting">
        <label for="wine-tasting">Wine Tasting (₹350)</label>
    </div>
    <div>
        <h5>Special Services:</h5>
        <input type="checkbox" id="champagne-on-arrival" name="facilities[]" value="champagne-on-arrival">
        <label for="champagne-on-arrival">Champagne on Arrival (₹250)</label>
        <input type="checkbox" id="personalized-gifts" name="facilities[]" value="personalized-gifts">
        <label for="personalized-gifts">Personalized Gifts (₹1500)</label>
    </div>
    
    <!-- Travel Preferences -->
    <div>
        <h5>Travel Preferences:</h5>
        <input type="checkbox" id="flight" name="travel_preferences[]" value="flight">
        <label for="flight">Flight (₹6000)</label>
        <input type="checkbox" id="car" name="travel_preferences[]" value="car">
        <label for="car">Car Rental (₹2000)</label>
        <input type="checkbox" id="train" name="travel_preferences[]" value="train">
        <label for="train">AC Train (₹2500)</label>
        
    </div>

    <div>
        <h5>Private Spots:</h5>
        <input type="checkbox" id="secluded-beach" name="facilities[]" value="secluded-beach">
        <label for="secluded-beach">Secluded Beach (₹1000)</label>
        <input type="checkbox" id="private-garden" name="facilities[]" value="private-garden">
        <label for="private-garden">Private Garden (₹500)</label>
    </div>
    <div>
        <h5>Photoshoot Options:</h5>
        <input type="checkbox" id="professional-photoshoot" name="facilities[]" value="professional-photoshoot">
        <label for="professional-photoshoot">Professional Photoshoot (₹2000)</label>
        <input type="checkbox" id="candid-photoshoot" name="facilities[]" value="candid-photoshoot">
        <label for="candid-photoshoot">Candid Photoshoot (₹1500)</label>
    </div>
    <div>
        <h5>Proposal Spot:</h5>
        <input type="checkbox" id="romantic-proposal" name="facilities[]" value="romantic-proposal">
        <label for="romantic-proposal">Romantic Proposal Spot (₹3000)</label>
    </div>
    <div>
        <h5>Wedding Dress Trials:</h5>
        <input type="checkbox" id="dress-trial" name="facilities[]" value="dress-trial">
        <label for="dress-trial">Wedding Dress Trials (₹1000)</label>
    </div>
</div>

                <!-- Family Trip -->
                <div id="family-options" class="trip-options" style="display: none;">
                    <h4>Family Trip Options</h4>
                    <div>
                        <input type="checkbox" id="kid-friendly" name="facilities[]" value="kid-friendly">
                        <label for="kid-friendly">Kid-Friendly Activities (₹500)</label>
                    </div>
                    <div>
                        <input type="checkbox" id="senior-friendly" name="facilities[]" value="senior-friendly">
                        <label for="senior-friendly">Senior-Friendly Services (₹600)</label>
                    </div>
                    <div>
                        <h5>Meal Preferences:</h5>
                        <input type="checkbox" id="veg-meals" name="facilities[]" value="veg-meals">
                        <label for="veg-meals">Vegetarian (₹500)</label>
                        <input type="checkbox" id="non-veg-meals" name="facilities[]" value="non-veg-meals">
                        <label for="non-veg-meals">Non-Vegetarian (₹1000)</label>
                    </div>
                    <div>
                        <h5>Hotel Preferences:</h5>
                        <input type="checkbox" id="budget-hotel" name="facilities[]" value="budget-hotel">
                        <label for="budget-hotel">Budget Hotel (₹1500)</label>
                        <input type="checkbox" id="luxury-hotel" name="facilities[]" value="luxury-hotel">
                        <label for="luxury-hotel">Luxury Hotel (₹2500)</label>
                        <input type="checkbox" id="suite" name="facilities[]" value="suite">
                        <label for="suite">Suite (₹5000)</label>
                    </div>
                    <div>
                        <h5>Travel Preferences:</h5>
                        <input type="checkbox" id="bus-travel" name="facilities[]" value="bus-travel">
                        <label for="bus-travel">Bus (₹500)</label>
                        <input type="checkbox" id="train-travel" name="facilities[]" value="train-travel">
                        <label for="train-travel">Train (₹750)</label>
                        <input type="checkbox" id="flight-travel" name="facilities[]" value="flight-travel">
                        <label for="flight-travel">Flight (₹2000)</label>
                    </div>
                    <div>
                        <h5>Activities and Entertainment:</h5>
                        <input type="checkbox" id="theme-park" name="facilities[]" value="theme-park">
                        <label for="theme-park">Visit to Theme Parks (₹500)</label>
                        <input type="checkbox" id="movie-night" name="facilities[]" value="movie-night">
                        <label for="movie-night">Movie Nights (₹250)</label>
                        <input type="checkbox" id="local-events" name="facilities[]" value="local-events">
                        <label for="local-events">Attend Local Events (₹200)</label>
                    </div>
                    <div>
                        <h5>Tour Guide and Language Help:</h5>
                        <input type="checkbox" id="english-guide" name="facilities[]" value="english-guide">
                        <label for="english-guide">English-Speaking Guide (₹250)</label>
                        <input type="checkbox" id="local-language-guide" name="facilities[]" value="local-language-guide">
                        <label for="local-language-guide">Local Language Guide (₹150)</label>
                        <input type="checkbox" id="multi-language" name="facilities[]" value="multi-language">
                        <label for="multi-language">Multi-Language Assistance (₹400)</label>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit">Submit Custom Trip</button>
        </form>
    </div>


<!-- Add this in your HTML where you want to show the total amount -->



    <script>
        document.getElementById('trip-type').addEventListener('change', function() {
            const options = document.querySelectorAll('.trip-options');
            options.forEach(option => option.style.display = 'none');

            const selectedType = this.value;
            if (selectedType) {
                const selectedOptions = document.getElementById(`${selectedType}-options`);
                if (selectedOptions) {
                    selectedOptions.style.display = 'block';
                }
            }
        });
		
    function getQueryParam(param) {
        let params = new URLSearchParams(window.location.search);
        return params.get(param);
    }

    let message = getQueryParam("message");
    if (message) {
        let messageDiv = document.createElement("div");
        messageDiv.style.background = "green";
        messageDiv.style.color = "white";
        messageDiv.style.padding = "15px";
        messageDiv.style.textAlign = "center";
        messageDiv.style.fontSize = "18px";
        messageDiv.style.fontWeight = "bold";
        messageDiv.style.borderRadius = "5px";
        messageDiv.innerText = message;

        document.body.insertBefore(messageDiv, document.body.firstChild);

        setTimeout(() => {
            messageDiv.style.display = "none";
        }, 5000);
    }
</script>
</body>
</html>
