
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bon Voyage - Customise Your Trip</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            
			background:url("Coconut-Palm.jpg") no-repeat center center fixed;
;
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

        nav {
            margin: 3px 0;
        }

        nav a {
            color: #ffffff;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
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

        input[type="text"], input[type="number"], select, textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px 0;
            border: 1px solid #b2dfdb; /* Pastel teal border */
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
            <div class="form-section">
                <h3>Personal Details</h3>
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

                <label for="phone">Phone Number:</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
            </div>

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
        <label for="camping-gear">Camping equipment</label>
        <input type="checkbox" name="facilities[]" id="trekking-kit"  value="trekking-kit">
        <label for="trekking-kit">Trekking Kit</label>
        <input type="checkbox" name="facilities[]" id="rafting-gear"  value="rafting-gear">
        <label for="rafting-gear"> River Rafting Gear</label>
    </div>

    <!-- Medical Assistance -->
    <div>
        <h5>Medical Assistance:</h5>
        <input type="checkbox" name="facilities[]" id="first-aid"  value="first-aid">
        <label for="first-aid">First Aid Kit</label>
        <input type="checkbox" name="facilities[]" id="emergency-support"  value="emergency-support">
        <label for="emergency-support">Emergency Support Team</label>
        <input type="checkbox" name="facilities[]" id="insurance"  value="insurance">
        <label for="insurance">Adventure Travel Insurance</label>
    </div>

    <!-- Nightlife & Party Options -->
    <div>
        <h5>Nightlife & Party Options:</h5>
        <input type="checkbox" id="campfire" name="facilities[]" value="campfire">
        <label for="campfire">Campfire Party</label>
        <input type="checkbox" id="music-festival" name="facilities[]" value="music-festival">
        <label for="music-festival">Music Festival</label>
        <input type="checkbox" id="pub-night" name="facilities[]" value="pub-night">
        <label for="pub-night">Local Pub Night</label>
    </div>

    <!-- Adventure Activities -->
    <div>
        <h5>Adventure Activities:</h5>
        <input type="checkbox" id="bungee-jumping" name="facilities[]" value="bungee-jumping">
        <label for="bungee-jumping">Bungee Jumping</label>
        <input type="checkbox" id="scuba-diving" name="facilities[]" value="scuba-diving">
        <label for="scuba-diving">Scuba Diving</label>
        <input type="checkbox" id="skydiving" name="facilities[]" value="skydiving">
        <label for="skydiving">Skydiving</label>
        <input type="checkbox" id="paragliding" name="facilities[]" value="paragliding">
        <label for="paragliding">Paragliding</label>
    </div>

    <!-- Accommodation Preferences -->
    <div>
        <h5>Accommodation Preferences:</h5>
        <input type="checkbox" id="camping-site" name="facilities[]" value="camping-site">
        <label for="camping-site">Camping Site</label>
        <input type="checkbox" id="mountain-lodge" name="facilities[]" value="mountain-lodge">
        <label for="mountain-lodge">Mountain Lodge</label>
        <input type="checkbox" id="budget-hotel" name="facilities[]" value="budget-hotel">
        <label for="budget-hotel">Budget Hotel</label>
    </div>

    <!-- Travel & Transport Preferences -->
    <div>
        <h5>Travel & Transport Preferences:</h5>
        <input type="checkbox" id="off-road-jeep" name="facilities[]" value="off-road-jeep">
        <label for="off-road-jeep">Off-Road Jeep Safari</label>
        <input type="checkbox" id="helicopter-ride" name="facilities[]" value="helicopter-ride">
        <label for="helicopter-ride">Helicopter Ride</label>
        <input type="checkbox" id="bike-rental" name="facilities[]" value="bike-rental">
        <label for="bike-rental">Bike Rental</label>
    </div>

    <!-- Food & Drinks -->
    <div>
        <h5>Food & Drinks:</h5>
        <input type="checkbox" id="bbq-dinner" name="facilities[]" value="bbq-dinner">
        <label for="bbq-dinner">BBQ Dinner</label>
        <input type="checkbox" id="local-cuisine" name="facilities[]" value="local-cuisine">
        <label for="local-cuisine">Local Cuisine Tasting</label>
        <input type="checkbox" id="energy-food" name="facilities[]" value="energy-food">
        <label for="energy-food">Energy Meals for Treks</label>
    </div>

    <!-- Relaxation & Recovery -->
    <div>
        <h5>Relaxation & Recovery:</h5>
        <input type="checkbox" id="spa-massage" name="facilities[]" value="spa-massage">
        <label for="spa-massage">Spa & Massage</label>
        <input type="checkbox" id="hot-spring" name="facilities[]" value="hot-spring">
        <label for="hot-spring">Hot Spring Bath</label>
        <input type="checkbox" id="yoga" name="facilities[]" value="yoga">
        <label for="yoga">Yoga & Meditation</label>
    </div>

    <!-- Games & Entertainment -->
    <div>
        <h5>Games & Entertainment:</h5>
        <input type="checkbox" id="beach-volleyball" name="facilities[]" value="beach-volleyball">
        <label for="beach-volleyball">Beach Volleyball</label>
        <input type="checkbox" id="survival-games" name="facilities[]" value="survival-games">
        <label for="survival-games">Survival Games</label>
        <input type="checkbox" id="campfire-stories" name="facilities[]" value="campfire-stories">
        <label for="campfire-stories">Campfire Storytelling</label>
    </div>

    <!-- Photography & Memories -->
    <div>
        <h5>Photography & Memories:</h5>
        <input type="checkbox" id="drone-footage" name="facilities[]" value="drone-footage">
        <label for="drone-footage">Drone Footage</label>
        <input type="checkbox" id="professional-photoshoot" name="facilities[]" value="professional-photoshoot">
        <label for="professional-photoshoot">Professional Photoshoot</label>
        <input type="checkbox" id="video-documentary" name="facilities[]" value="video-documentary">
        <label for="video-documentary">Video Documentary of the Trip</label>
    </div>
</div>

                <!-- Pilgrimage -->
                <div id="pilgrimage-options" class="trip-options" style="display: none;">
                    <h4>Pilgrimage Options</h4>
                    <div>
                        <input type="checkbox" id="temple-visits" name="facilities[]" value="temple-visits">
                        <label for="temple-visits">Temple Visits</label>
                    </div>
                    <div>
                        <input type="checkbox" id="local-guide" name="facilities[]" value="local-guide">
                        <label for="local-guide">Local Guide</label>
                    </div>
                </div>

                <!-- School Trip -->
                <div id="school-options" class="trip-options" style="display: none;">
                    <h4>School Trip Options</h4>
                    <div>
                        <input type="checkbox" id="educational-tours" name="facilities[]" value="educational-tours">
                        <label for="educational-tours">Educational Tours</label>
                    </div>
                    <div>
                        <input type="checkbox" id="group-activities" name="facilities[]" value="group-activities">
                        <label for="group-activities">Group Activities</label>
                    </div>
                </div>

                <!-- Bachelor Party -->
                <div id="bachelor-options" class="trip-options" style="display: none;">
                    <h4>Bachelor Party Options</h4>
                    <div>
                        <input type="checkbox" id="nightlife" name="facilities[]" value="nightlife">
                        <label for="nightlife">Nightlife</label>
                    </div>
                    <div>
                        <input type="checkbox" id="party-venues" name="facilities[]" value="party-venues">
                        <label for="party-venues">Party Venues</label>
                    </div>
                </div>

                <!-- Honeymoon -->
              
<div id="honeymoon-options" class="trip-options" style="display: none;">
    <h4>Honeymoon Options</h4>
   <!-- Honeymoon -->
<div id="honeymoon-options" class="trip-options" style="display: none;">
    
        <input type="checkbox" id="romantic-dinner" name="facilities[]" value="romantic-dinner">
        <label for="romantic-dinner">Romantic Dinner</label>
    </div>
    <div>
        <input type="checkbox" id="private-tours" name="facilities[]" value="private-tours">
        <label for="private-tours">Private Tours</label>
    </div>
    <div>
        <h5>Accommodation Preferences:</h5>
        <input type="checkbox" id="luxury-suite" name="facilities[]" value="luxury-suite">
        <label for="luxury-suite">Luxury Suite</label>
        <input type="checkbox" id="beachfront-room" name="facilities[]" value="beachfront-room">
        <label for="beachfront-room">Beachfront Room</label>
    </div>
    <div>
        <h5>Activities:</h5>
        <input type="checkbox" id="couples-spa" name="facilities[]" value="couples-spa">
        <label for="couples-spa">Couples Spa Treatment</label>
        <input type="checkbox" id="sunset-cruise" name="facilities[]" value="sunset-cruise">
        <label for="sunset-cruise">Sunset Cruise</label>
        <input type="checkbox" id="wine-tasting" name="facilities[]" value="wine-tasting">
        <label for="wine-tasting">Wine Tasting</label>
    </div>
    <div>
        <h5>Special Services:</h5>
        <input type="checkbox" id="champagne-on-arrival" name="facilities[]" value="champagne-on-arrival">
        <label for="champagne-on-arrival">Champagne on Arrival</label>
        <input type="checkbox" id="personalized-gifts" name="facilities[]" value="personalized-gifts">
        <label for="personalized-gifts">Personalized Gifts</label>
    </div>
    
    <!-- Travel Preferences -->
    <div>
        <h5>Travel Preferences:</h5>
        <input type="checkbox" id="flight" name="travel_preferences[]" value="flight">
        <label for="flight">Flight</label>
        <input type="checkbox" id="car" name="travel_preferences[]" value="car">
        <label for="car">Car Rental</label>
        <input type="checkbox" id="train" name="travel_preferences[]" value="train">
        <label for="train">AC Train</label>
        
    </div>

    <div>
        <h5>Private Spots:</h5>
        <input type="checkbox" id="secluded-beach" name="facilities[]" value="secluded-beach">
        <label for="secluded-beach">Secluded Beach</label>
        <input type="checkbox" id="private-garden" name="facilities[]" value="private-garden">
        <label for="private-garden">Private Garden</label>
    </div>
    <div>
        <h5>Photoshoot Options:</h5>
        <input type="checkbox" id="professional-photoshoot" name="facilities[]" value="professional-photoshoot">
        <label for="professional-photoshoot">Professional Photoshoot</label>
        <input type="checkbox" id="candid-photoshoot" name="facilities[]" value="candid-photoshoot">
        <label for="candid-photoshoot">Candid Photoshoot</label>
    </div>
    <div>
        <h5>Proposal Spot:</h5>
        <input type="checkbox" id="romantic-proposal" name="facilities[]" value="romantic-proposal">
        <label for="romantic-proposal">Romantic Proposal Spot</label>
    </div>
    <div>
        <h5>Wedding Dress Trials:</h5>
        <input type="checkbox" id="dress-trial" name="facilities[]" value="dress-trial">
        <label for="dress-trial">Wedding Dress Trials</label>
    </div>
</div>

                <!-- Family Trip -->
                <div id="family-options" class="trip-options" style="display: none;">
                    <h4>Family Trip Options</h4>
                    <div>
                        <input type="checkbox" id="kid-friendly" name="facilities[]" value="kid-friendly">
                        <label for="kid-friendly">Kid-Friendly Activities</label>
                    </div>
                    <div>
                        <input type="checkbox" id="senior-friendly" name="facilities[]" value="senior-friendly">
                        <label for="senior-friendly">Senior-Friendly Services</label>
                    </div>
                    <div>
                        <h5>Meal Preferences:</h5>
                        <input type="checkbox" id="veg-meals" name="facilities[]" value="veg-meals">
                        <label for="veg-meals">Vegetarian</label>
                        <input type="checkbox" id="non-veg-meals" name="facilities[]" value="non-veg-meals">
                        <label for="non-veg-meals">Non-Vegetarian</label>
                    </div>
                    <div>
                        <h5>Hotel Preferences:</h5>
                        <input type="checkbox" id="budget-hotel" name="facilities[]" value="budget-hotel">
                        <label for="budget-hotel">Budget Hotel</label>
                        <input type="checkbox" id="luxury-hotel" name="facilities[]" value="luxury-hotel">
                        <label for="luxury-hotel">Luxury Hotel</label>
                        <input type="checkbox" id="suite" name="facilities[]" value="suite">
                        <label for="suite">Suite</label>
                    </div>
                    <div>
                        <h5>Travel Preferences:</h5>
                        <input type="checkbox" id="bus-travel" name="facilities[]" value="bus-travel">
                        <label for="bus-travel">Bus</label>
                        <input type="checkbox" id="train-travel" name="facilities[]" value="train-travel">
                        <label for="train-travel">Train</label>
                        <input type="checkbox" id="flight-travel" name="facilities[]" value="flight-travel">
                        <label for="flight-travel">Flight</label>
                    </div>
                    <div>
                        <h5>Activities and Entertainment:</h5>
                        <input type="checkbox" id="theme-park" name="facilities[]" value="theme-park">
                        <label for="theme-park">Visit to Theme Parks</label>
                        <input type="checkbox" id="movie-night" name="facilities[]" value="movie-night">
                        <label for="movie-night">Movie Nights</label>
                        <input type="checkbox" id="local-events" name="facilities[]" value="local-events">
                        <label for="local-events">Attend Local Events</label>
                    </div>
                    <div>
                        <h5>Tour Guide and Language Help:</h5>
                        <input type="checkbox" id="english-guide" name="facilities[]" value="english-guide">
                        <label for="english-guide">English-Speaking Guide</label>
                        <input type="checkbox" id="local-language-guide" name="facilities[]" value="local-language-guide">
                        <label for="local-language-guide">Local Language Guide</label>
                        <input type="checkbox" id="multi-language" name="facilities[]" value="multi-language">
                        <label for="multi-language">Multi-Language Assistance</label>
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


