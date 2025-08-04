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

    // Fetch the payment details from the database
    $payment_query = "SELECT * FROM payments WHERE id = ?";
    $stmt = $conn->prepare($payment_query);
    $stmt->bind_param("i", $payment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $payment = $result->fetch_assoc();
    $stmt->close();

    // Check if payment record exists
    if (!$payment) {
        echo "<script>alert('Payment record not found.'); window.location.href='transaction_status.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='transaction_status.php';</script>";
    exit();
}

// Check if the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize user inputs
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $base_price = floatval($_POST['base_price']);
    $total_amount = floatval($_POST['total_amount']);
    $final_amount = floatval($_POST['final_amount']);
    $payment_status = mysqli_real_escape_string($conn, trim($_POST['payment_status']));

    // Update the payment details in the database
    $update_query = "UPDATE payments SET name = ?, base_price = ?, total_amount = ?, final_amount = ?, payment_status = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("sddssi", $name, $base_price, $total_amount, $final_amount, $payment_status, $payment_id);

    if ($stmt->execute()) {
        echo "<script>alert('Payment details updated successfully!'); window.location.href='transaction_status.php';</script>";
    } else {
        echo "<script>alert('Error updating payment details. Please try again.'); window.location.href='edit_payment.php?id=$payment_id';</script>";
    }

    $stmt->close();
}

$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment Details</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h2>Edit Payment Details</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($payment['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="base_price">Base Price</label>
            <input type="number" class="form-control" name="base_price" value="<?php echo htmlspecialchars($payment['base_price']); ?>" step="0.01" required>
        </div>
        <div class="form-group">
            <label for="total_amount">Total Amount</label>
            <input type="number" class="form-control" name="total_amount" value="<?php echo htmlspecialchars($payment['total_amount']); ?>" step="0.01" required>
        </div>
        <div class="form-group">
            <label for="final_amount">Final Amount</label>
            <input type="number" class="form-control" name="final_amount" value="<?php echo htmlspecialchars($payment['final_amount']); ?>" step="0.01" required>
        </div>
        <div class="form-group">
            <label for="payment_status">Payment Status</label>
            <select class="form-control" name="payment_status" required>
                <option value="Pending" <?php echo ($payment['payment_status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="Completed" <?php echo ($payment['payment_status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                <option value="Failed" <?php echo ($payment['payment_status'] == 'Failed') ? 'selected' : ''; ?>>Failed</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Payment</button>
        <a href="transaction_status.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>