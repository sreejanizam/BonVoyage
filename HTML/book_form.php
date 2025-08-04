<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect to the database
$connection = mysqli_connect('localhost', 'root', '', 'bon_voyage');

// Check connection
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Define base prices for each location
$location_base_prices = [
    "jammu and kashmir" => 10000,
    "himachal pradesh" => 9000,
    "punjab" => 8000,
    "rajasthan" => 7000,
    "uttar pradesh" => 9500,
    "west bengal" => 9500,
    "gujarat" => 9000,
    "uttarakhand" => 8500,
    "meghalaya" => 9000,
    "maharashtra" => 8000,  // Fixed typo from "maharastra"
    "goa" => 8000,
    "telangana" => 7500,
    "tamil nadu" => 8500,
    "kerala" => 10000,
    "karnataka" => 7500,
];

// Ensure the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send'])) {
    // Validate input fields
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['phone']) || empty($_POST['address']) || empty($_POST['location']) || empty($_POST['guests']) || empty($_POST['arrivals']) || empty($_POST['leaving'])) {
        die("All fields are required!");
    }

    // Escape user inputs to prevent SQL injection
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $phone = mysqli_real_escape_string($connection, $_POST['phone']);
    $address = mysqli_real_escape_string($connection, $_POST['address']);
    $location = strtolower(trim($_POST['location'])); // Normalize location input
    $guests = mysqli_real_escape_string($connection, $_POST['guests']);
    $arrivals = mysqli_real_escape_string($connection, $_POST['arrivals']);
    $leaving = mysqli_real_escape_string($connection, $_POST['leaving']);

    // Get the base price for the selected location
    $base_price = $location_base_prices[$location] ?? 0; // Use null coalescing to avoid errors

    // Debugging: Print values (remove this after testing)
    echo "Name: $name <br>";
    echo "Email: $email <br>";
    echo "Phone: $phone <br>";
    echo "Address: $address <br>";
    echo "Location: $location <br>";
    echo "Guests: $guests <br>";
    echo "Arrivals: $arrivals <br>";
    echo "Leaving: $leaving <br>";
    echo "Base Price: $base_price <br>";

    // Insert data into the database
    $query = "INSERT INTO book_form (name, email, phone, address, location, guests, arrivals, leaving, base_price) 
              VALUES ('$name', '$email', '$phone', '$address', '$location', '$guests', '$arrivals', '$leaving', '$base_price')";

    if (mysqli_query($connection, $query)) {
        // Get the last inserted ID
        $booking_id = mysqli_insert_id($connection);
        // Set the booking_id in the session
        session_start();
        $_SESSION['booking_id'] = $booking_id;

        header("Location: customization.php?message=" . urlencode("Booked successfully, please customize your trip!"));
        exit();
    } else {
        die("Database error: " . mysqli_error($connection));
    }
}
?>