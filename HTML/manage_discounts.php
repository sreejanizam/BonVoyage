<?php
session_start();
require 'config.php'; // Ensure database connection file is included

// Check if the user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); // Redirect to login if not logged in
    exit();
}

// Fetch all trip categories and their corresponding discounts
$discount_query = "SELECT trip_type, total_discount FROM discount";
$result = $conn->query($discount_query);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_discount'])) {
    // Update discount prices based on form submission
    foreach ($_POST['discount'] as $trip_type => $discount) {
        $update_query = "UPDATE discount SET total_discount = ? WHERE trip_type = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ds", $discount, $trip_type); // 'd' for double, 's' for string
        $stmt->execute();
    }
    echo "<div class='alert alert-success'>Discounts updated successfully!</div>";
}

// Handle adding a new trip category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $new_trip_category = $_POST['new_trip_category'];
    $new_discount = $_POST['new_discount'];

    $insert_query = "INSERT INTO discount (trip_type, total_discount) VALUES (?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("sd", $new_trip_category, $new_discount);
    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>New trip category added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error adding trip category: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Discounts</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #a8c0ff, #3f2b96); /* Lighter gradient */
            color: #333; /* Darker text for better contrast */
        }
        .container {
            max-width: 800px; /* Limit the width of the container */
            margin: 50px auto; /* Center the container */
            background-color: rgba(255, 255, 255, 0.9); /* Slightly transparent white background */
            padding: 20px; /* Padding for the container */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }
        h2, h3 {
            color: #3f2b96; /* Darker color for headings */
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Manage Discounts</h2>
<a href="admin_home.php" class="btn btn-secondary mb-3">Back to Home</a>
    <!-- Form to Add New Trip Category -->
    <h3>Add New Trip Category</h3>
    <form method="POST" action="">
        <div class="form-group">
            <label for="new_trip_category">Trip Category</label>
            <input type="text" class="form-control" name="new_trip_category" required>
        </div>
        <div class="form-group">
            <label for="new_discount">Total Discount (₹)</label>
            <input type="number" class="form-control" name="new_discount" step="0.01" required>
        </div>
        <button type="submit" name="add_category" class="btn btn-success">Add Category</button>
    </form>

    <hr>

    <!-- Form to Update Existing Discounts -->
    <h3>Update Existing Discounts</h3>
    <form method="POST" action="">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Trip Category</th>
                    <th>Current Discount (₹)</th>
                    <th>New Discount (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>                        <td><?php echo htmlspecialchars($row['trip_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['total_discount']); ?></td>
                        <td>
                            <input type="number" name="discount[<?php echo htmlspecialchars($row['trip_type']); ?>]" class="form-control" step="0.01" value="<?php echo htmlspecialchars($row['total_discount']); ?>">
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <button type="submit" name="update_discount" class="btn btn-primary">Update Discounts</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$conn->close(); // Close the database connection
?>