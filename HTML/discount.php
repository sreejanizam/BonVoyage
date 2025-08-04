<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bon_voyage";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Assuming booking_id is known (from the session or passed as a parameter)
$booking_id = $_SESSION['booking_id'];  // This should be passed from the previous page or session

// Fetch the trip type (category) associated with the selected booking ID
$trip_type_query = "SELECT trip_category FROM custom_trips WHERE booking_id = '$booking_id'";
$result = $conn->query($trip_type_query);

// Check if a trip category exists for this booking ID
if ($result->num_rows > 0) {
    // Get the trip type (category)
    $trip_type = $result->fetch_assoc()['trip_category'];

    // Fetch the discount for the selected trip type from the discount table
    $discount_query = "SELECT total_discount FROM discount WHERE trip_type = '$trip_type'";
    $discount_result = $conn->query($discount_query);

    // Check if discount exists for this trip type
    if ($discount_result->num_rows > 0) {
        $discount = $discount_result->fetch_assoc()['total_discount'];
        echo "<p>Your trip category: <strong>$trip_type</strong></p>";
        echo "<p>Congrats! You've earned a discount of ₹$discount on your next trip.</p>";
    } else {
        echo "<p>Sorry, no discount available for your selected trip category ($trip_type).</p>";
    }
} else {
    echo "<p>Booking not found. Please check your booking ID.</p>";
}

// Close the connection
$conn->close();
?>

