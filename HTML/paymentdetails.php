<?php
session_start();
require 'config.php'; 

// Check if booking_id is set in the session
if (!isset($_SESSION['booking_id'])) {
    echo "<script>alert('You must have a valid booking ID to view payment details.'); window.location.href='loginmain.php';</script>";
    exit();
}

// Fetch the booking_id from the session
$booking_id = $_SESSION['booking_id'];

// Fetch payment details for the given booking_id
$payment_query = "SELECT * FROM payments WHERE booking_id = ?";
$stmt = $conn->prepare($payment_query);
$stmt->bind_param("i", $booking_id); // Assuming booking_id is an integer
$stmt->execute();
$result = $stmt->get_result();
$payments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch the trip type associated with the selected booking ID
$trip_type_query = "SELECT trip_type FROM custom_trips WHERE booking_id = ?";
$stmt = $conn->prepare($trip_type_query);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$trip_result = $stmt->get_result();
$trip_type = $trip_result->fetch_assoc()['trip_type'] ?? null; // Fetch trip_type
$stmt->close();

// Initialize discount variables
$discount_percentage = 0; // Default discount percentage
$total_discount = 0; // Default total discount

// Fetch the total_discount for the selected trip type from the discount table
if ($trip_type) {
    $discount_query = "SELECT total_discount FROM discount WHERE trip_type = ?";
    $stmt = $conn->prepare($discount_query);
    $stmt->bind_param("s", $trip_type);
    $stmt->execute();
    $discount_result = $stmt->get_result();

    // Check if discount exists for this trip type
    if ($discount_result->num_rows > 0) {
        $total_discount = $discount_result->fetch_assoc()['total_discount'];
        
        // Calculate the discount percentage based on the total amount of the trip
        if (!empty($payments)) {
            $total_amount = $payments[0]['total_amount']; // Assuming total_amount is in the first payment record
            if ($total_amount > 0) { // Ensure total_amount is greater than zero to avoid division by zero
                $discount_percentage = ($total_discount / $total_amount) * 100; // Calculate percentage
            }
        }
    }
}

// Debugging: Check the values being fetched
error_log("Booking ID: " . $booking_id);
error_log("Trip Type: " . $trip_type);
error_log("Total Discount: " . $total_discount);
error_log("Discount Percentage: " . $discount_percentage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #4CAF50; /* Green background */
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .no-data {
            text-align: center;
            font-size: 18px;
            color: #777;
            margin-top: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #777;
        }
        .discount-message {
            margin-top: 20            text-align: center;
            font-size: 18px;
            color: #4CAF50; /* Green color for discount message */
        }
        .discount-details {
            margin-top: 10px;
            font-size: 16px;
            color: #333; /* Darker color for details */
        }
        .pay-now {
            margin-top: 20px;
            text-align: center;
        }
        .pay-now a {
            text-decoration: none;
            padding: 10px 20px;
            background-color: #ffab91; /* Pastel orange */
            color: white;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div style="display: flex; justify-content: center; align-items: center; margin-bottom: -20px;">
    <a href="#">
        <img src="images/logo2.png" height="100px" width="100px" alt="Logo">
    </a>
</div>

<div class="container">
    <h1>Payment Details</h1>

    <?php if (empty($payments)): ?>
        <p class="no-data">No payment details found for your booking ID.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Name</th>
                    <th>Base Price</th>
                    <th>Total Amount</th>
                    <th>Final Amount</th>
                    <th>Payment Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($payment['booking_id']); ?></td>
                        <td><?php echo htmlspecialchars($payment['name']); ?></td>
                        <td>₹<?php echo number_format($payment['base_price'], 2); ?></td>
                        <td>₹<?php echo number_format($payment['total_amount'], 2); ?></td>
                        <td>₹<?php echo number_format($payment['final_amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($payment['payment_status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if ($discount_percentage > 0): ?>
        <div class="discount-message">
            <p>Congrats! If you complete the brownie points missions for this trip, you'll earn a discount of <strong><?php echo number_format($discount_percentage, 2); ?>%</strong> on your next trip.</p>
            <div class="discount-details">
                <p>Trip Type: <strong><?php echo htmlspecialchars($trip_type); ?></strong></p>
                <p>Total Discount: <strong>₹<?php echo number_format($total_discount, 2); ?></strong></p>
            </div>
            <p><a href="Brownie Points.html" style="text-decoration: none; padding: 10px 15px; background-color: #4CAF50; color: white; border-radius: 5px;">View Brownie Points Missions</a></p>
        </div>
    <?php endif; ?>
</div>

<div class="pay-now">
    <a href="payredirect.php">Pay Now</a>
</div>

</body>
</html>