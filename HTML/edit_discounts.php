<?php
session_start();
include 'db_connect.php'; // Ensure this file contains database connection details

// Check if user is logged in as admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php"); // Redirect to login if not logged in
    exit();
}

// Handle adding a new trip category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $trip_category = $_POST['trip_category'];
    $total_discount = $_POST['total_discount'];

    $insert_query = "INSERT INTO discount (trip_type, total_discount) VALUES (?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("sd", $trip_category, $total_discount);
    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Trip category added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error adding trip category: " . $conn->error . "</div>";
    }
}

// Fetch existing discounts
$discounts_query = "SELECT * FROM discount";
$result = $conn->query($discounts_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Discounts</title>
	<a href="admin_home.php" class="btn btn-secondary mb-3">Back to Home</a>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h2>Edit Discounts</h2>

    <h3>Add New Trip Category</h3>
    <form method="POST" action="">
        <div class="form-group">
            <label for="trip_category">Trip Category</label>
            <input type="text" class="form-control" name="trip_category" required>
        </div>
        <div class="form-group">
            <label for="total_discount">Total Discount (₹)</label>
            <input type="number" class="form-control" name="total_discount" step="0.01" required>
        </div>
        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
    </form>

    <h3>Existing Discounts</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Trip Type</th>
                <th>Total Discount</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['trip_type']); ?></td>
                    <td><?php echo htmlspecialchars($row['total_discount']); ?></td>
                    <td>
                        <a href="edit_discount_form.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                        <a href="delete_discount.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$conn->close(); // Close the database connection
?>