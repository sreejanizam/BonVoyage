<?php
session_start();
require 'config.php'; // Ensure database connection file is included

// Check if the user is redirected from customization.php
if (!isset($_SESSION['booking_id'])) {
    echo "<script>alert('No booking ID found. Please customize your trip first.'); window.location.href='customization.php';</script>";
    exit();
}

$booking_id = $_SESSION['booking_id'];

// Fetch data from custom_trips table
$custom_trip_query = "SELECT name, base_price, total_amount FROM custom_trips WHERE booking_id = ?";
$stmt = $conn->prepare($custom_trip_query);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$custom_trip = $result->fetch_assoc();
$stmt->close();

if (!$custom_trip) {
    echo "<script>alert('No custom trip found for this booking ID.'); window.location.href='customization.php';</script>";
    exit();
}

// Calculate final amount
$base_price = $custom_trip['base_price'];
$total_amount = $custom_trip['total_amount'];
$final_amount = $base_price + $total_amount;

// Check if payment already exists for this booking_id
$payment_check_query = "SELECT * FROM payments WHERE booking_id = ?";
$stmt = $conn->prepare($payment_check_query);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$payment_result = $stmt->get_result();
$stmt->close();

if ($payment_result->num_rows > 0) {
    // Payment already exists, update the existing record
    $payment_update_query = "UPDATE payments SET name = ?, base_price = ?, total_amount = ?, final_amount = ?, payment_status = 'pending' WHERE booking_id = ?";
    $stmt = $conn->prepare($payment_update_query);
    $stmt->bind_param("ssddi", $custom_trip['name'], $base_price, $total_amount, $final_amount, $booking_id);

    if ($stmt->execute()) {
        echo "<script>alert('Payment details updated successfully!'); window.location.href='paymentdetails.php';</script>";
    } else {
        echo "<script>alert('Error: Could not update payment details. Please try again.'); window.location.href='customization.php';</script>";
    }
} else {
    // Insert new payment details into the payment table
    $payment_query = "INSERT INTO payments (booking_id, name, base_price, total_amount, final_amount, payment_status) 
                      VALUES (?, ?, ?, ?, ?, 'pending')";
    $stmt = $conn->prepare($payment_query);
    $stmt->bind_param("issdd", $booking_id, $custom_trip['name'], $base_price, $total_amount, $final_amount);

    if ($stmt->execute()) {
        echo "<script>alert('Payment details saved successfully!'); window.location.href='paymentdetails.php';</script>";
    } else {
        echo "<script>alert('Error: Could not save payment details. Please try again.'); window.location.href='customization.php';</script>";
    }
}

$stmt->close();
$conn->close();
?>