<?php
session_start();
require 'config.php'; // Database connection file

// Facility prices (define this array to calculate the total based on selected facilities)
$facilityPrices = [
    "camping-gear" => 500, "trekking-kit" => 300, "rafting-gear" => 400, "first-aid" => 150,
    "emergency-support" => 350, "insurance" => 250, "campfire" => 200, "music-festival" => 500,
    "pub-night" => 150, "bungee-jumping" => 2000, "scuba-diving" => 3500, "skydiving" => 6000,
    "paragliding" => 3000, "camping-site" => 1000, "mountain-lodge" => 2000, "budget-hotel" => 1500,
    "off-road-jeep" => 1500, "helicopter-ride" => 5000, "bike-rental" => 500, "bbq-dinner" => 300,
    "local-cuisine" => 200, "energy-food" => 150, "spa-massage" => 700, "hot-spring" => 600,
    "yoga" => 350, "beach-volleyball" => 100, "survival-games" => 250, "campfire-stories" => 150,
    "drone-footage" => 1000, "professional-photoshoot" => 2000, "video-documentary" => 3000,
    "temple-visits" => 300, "local-guide" => 400, "educational-tours" => 500, "group-activities" => 300,
    "nightlife" => 400, "party-venues" => 700, "romantic-dinner" => 1000, "private-tours" => 1500,
    "kid-friendly" => 200, "senior-friendly" => 250, "veg-meals" => 150, "non-veg-meals" => 200,
    "luxury-hotel" => 4000, "suite" => 5000, "bus-travel" => 500, "train-travel" => 800,
    "flight-travel" => 5000, "theme-park" => 1000, "movie-night" => 300, "local-events" => 250,
    "english-guide" => 350, "local-language-guide" => 400, "multi-language" => 500
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user inputs
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $trip_type = mysqli_real_escape_string($conn, $_POST['trip-type']);

    // Process selected facilities
    $facilities_str = "";
    $totalAmount = 0;

    if (!empty($_POST['facilities']) && is_array($_POST['facilities'])) {
        $selectedFacilities = $_POST['facilities'];
        $facilities_str = implode(", ", $selectedFacilities);

        // Calculate the total cost based on selected facilities
        foreach ($selectedFacilities as $facility) {
            if (isset($facilityPrices[$facility])) {
                $totalAmount += $facilityPrices[$facility];
            }
        }
    }

    // Fetch booking details
    $booking_query = "SELECT id, base_price FROM book_form WHERE email = ? AND phone = ? ORDER BY id DESC LIMIT 1";
    $stmt = $conn->prepare($booking_query);
    $stmt->bind_param("ss", $email, $phone);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();

    if ($booking) {
        $booking_id = $booking['id'];
        $base_price = $booking['base_price'];

        // Insert customization details into the database
        $insert_query = "INSERT INTO custom_trips (booking_id, name, email, phone, trip_type, facilities, base_price, total_amount) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("isssssdd", $booking_id, $name, $email, $phone, $trip_type, $facilities_str, $base_price, $totalAmount);

        if ($stmt->execute()) {
            echo "<script>alert('Trip customization submitted successfully!'); window.location.href='payment.html';</script>";
        } else {
            echo "<script>alert('Error: Could not submit customization. Please try again.'); window.location.href='customize.html';</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('No booking found for this email and phone. Please book first!'); window.location.href='book.html';</script>";
    }

    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='customize.html';</script>";
}
?>
