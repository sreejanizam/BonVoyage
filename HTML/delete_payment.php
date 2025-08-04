<?php
session_start();
require 'config.php'; // Ensure database connection file is included

// Check if the user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); // Redirect to login if not logged in
    exit();
}

// Check if the ID is set in the URL
if (isset($_GET['id'])) {
    $payment_id = intval($_GET['id']); // Get the payment ID from the URL

    // Delete the payment record
    $delete_query = "DELETE FROM payments WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $payment_id);

    if ($stmt->execute()) {
        echo "<script>alert('Payment record deleted successfully!'); window.location.href='transaction_status.php';</script>";
    } else {
        echo "<script>alert('Error deleting payment record. Please try again.'); window.location.href='transaction_status.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='transaction_status.php';</script>";
}

$conn->close(); // Close the database connection
?>