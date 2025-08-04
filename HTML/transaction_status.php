<?php
session_start();
require 'config.php'; // Ensure database connection file is included

// Check if the user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); // Redirect to login if not logged in
    exit();
}

// Initialize search variable
$search = "";

// Check if the search form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $search = $_POST['search_query'];
}

// Fetch all payment records from the payments table with optional search
$payment_query = "SELECT * FROM payments WHERE booking_id LIKE ? OR name LIKE ? OR payment_status LIKE ?";
$search_param = "%" . $search . "%"; // Prepare search parameter for LIKE
$stmt = $conn->prepare($payment_query);
$stmt->bind_param("sss", $search_param, $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Status</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc); /* Gradient from purple to blue */
        }
        .container {
            margin-top: 50px; /* Space from the top */
            background-color: rgba(255, 255, 255, 0.8); /* Slightly transparent white background for the container */
            padding: 20px; /* Padding for the container */
            border-radius: 10px; /* Rounded corners for the container */
        }
        h2 {
            color: #0078ff; /* Header color */
            margin-bottom: 20px; /* Space below the header */
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Transaction Status</h2>
<a href="admin_home.php" class="btn btn-secondary mb-3">Back to Home</a>
    <!-- Search Form -->
    <form method="POST" action="">
        <div class="input-group mb-3">
            <input type="text" class="form-control" name="search_query" placeholder="Search by Booking ID, Name, or Status" value="<?php echo htmlspecialchars($search); ?>">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit" name="search">Search</button>
            </div>
        </div>
    </form>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Name</th>
                    <th>Base Price</th>
                    <th>Total Amount</th>
                    <th>Final Amount</th>
                    <th>Payment Status</th>
                    <th>Actions</th> <!-- New Actions Column -->
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['booking_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo number_format($row['base_price'], 2); ?></td>
                        <td><?php echo number_format($row['total_amount'], 2); ?></td>
                        <td><?php echo number_format($row['final_amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['payment_status']); ?></td>
                        <td>
                            <a href="edit_payment.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="complete_payment.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Complete</a>
                            <a href="delete_payment.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No payment records found.</div>
    <?php endif; ?>

</div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$stmt->close(); // Close the prepared statement
$conn->close(); // Close the database connection
?>