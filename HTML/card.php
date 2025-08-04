<?php
session_start();
require 'config.php'; // Ensure database connection file is included

// Check if booking_id is set in the session
if (!isset($_SESSION['booking_id'])) {
    die("No booking ID found. Please complete the payment first.");
}

// Get the booking ID from the session
$booking_id = $_SESSION['booking_id'];

// Initialize a variable to hold the success message
$successMessage = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize
    $card_name = $conn->real_escape_string(trim($_POST['name']));
    $card_cvv = $conn->real_escape_string(trim($_POST['cvv']));
    $card_number = $conn->real_escape_string(trim($_POST['cardNumber']));
    $card_expiry = $conn->real_escape_string(trim($_POST['expiryDate']));
    $card_transaction = uniqid(); // Generate a unique transaction ID

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO cards (booking_id, card_name, card_cvv, card_number, card_expiry, card_transaction) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $booking_id, $card_name, $card_cvv, $card_number, $card_expiry, $card_transaction);

    // Execute the statement
    if ($stmt->execute()) {
        $successMessage = "Transaction successful!"; // Set success message
    } else {
        $successMessage = "Error: " . $stmt->error; // Set error message
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Result</title>
</head>
<body>
    <h1>Transaction Result</h1>
    <div>
        <?php if ($successMessage): ?>
            <p><?php echo $successMessage; ?></p>
        <?php endif; ?>
        <a href="homemain.php">Go back to Home Page</a>
    </div>
</body>
</html>