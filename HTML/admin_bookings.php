<?php
session_start();
include 'db_connect.php'; 

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); 
    exit();
}

// Initialize search variable
$search = "";

// Check if the search form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $search = mysqli_real_escape_string($conn, $_POST['search_query']);
}

// Fetch bookings with optional search
$query = "SELECT * FROM book_form WHERE name LIKE ? OR email LIKE ? OR phone LIKE ?";
$search_param = "%" . $search . "%"; // Prepare search parameter for LIKE
$stmt = $conn->prepare($query);
$stmt->bind_param("sss", $search_param, $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $guests = mysqli_real_escape_string($conn, $_POST['guests']);
    $arrivals = mysqli_real_escape_string($conn, $_POST['arrivals']);
    $leaving = mysqli_real_escape_string($conn, $_POST['leaving']);
    $base_price = mysqli_real_escape_string($conn, $_POST['base_price']);

    $update_query = "UPDATE book_form SET name='$name', email='$email', phone='$phone', address='$address', location='$location', guests='$guests', arrivals='$arrivals', leaving='$leaving', base_price='$base_price' WHERE id='$booking_id'";

    if (mysqli_query($conn, $update_query)) {
        $_SESSION['success_message'] = "Booking updated successfully!";
        header("Location: admin_bookings.php");
        exit();
    } else {
        die("Error updating booking: " . mysqli_error($conn));
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);

    $delete_query = "DELETE FROM book_form WHERE id='$booking_id'";

    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['success_message'] = "Booking deleted successfully!";
        header("Location: admin_bookings.php");
        exit();
    } else {
        die("Error deleting booking: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Bookings</title>
	<a href="admin_home.php" class="btn btn-secondary mb-3">Back to Home</a>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('admin2.jpg'); 
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif; 
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9); 
            border-radius: 10px; 
            padding: 20px; 
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); 
            margin-top: 50px; 
        }

        h2 {
            color: #0078ff; 
            margin-bottom: 20px; 
        }

        table {
            margin-top: 20px; 
            border-collapse: collapse; 
        }

        th {
            background-color: #0078ff; 
            color: white; 
            padding: 10px; 
        }

        td {
            padding: 10px; 
            border: 1px solid #ddd; 
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;           
        }

        tr:hover {
            background-color: #e0e0e0; 
        }

        .btn-primary {
            background-color: #0078ff; 
            border: none; 
        }

        .btn-primary:hover {
            background-color: #0056b3; 
        }

        .btn-danger {
            background-color: #dc3545; 
            border: none; 
        }

        .btn-danger:hover {
            background-color: #c82333; 
        }

           .alert {
            margin-top: 20px; 
        }

        .search-bar {
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Manage Bookings</h2>

    <form class="search-bar" method="POST" action="">
        <div class="input-group">
            <input type="text" class="form-control" name="search_query" placeholder="Search by name or email" value="<?php echo htmlspecialchars($search); ?>">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit" name="search">Search</button>
            </div>
        </div>
    </form>

    <?php
$search = "";
	if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Location</th>
                <th>Guests</th>
                <th>Arrivals</th>
                <th>Leaving</th>
                <th>Base Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['address']; ?></td>
                    <td><?php echo $row['location']; ?></td>
                    <td><?php echo $row['guests']; ?></td>
                    <td><?php echo $row['arrivals']; ?></td>
                    <td><?php echo $row['leaving']; ?></td>
                    <td><?php echo $row['base_price']; ?></td>
                    <td>
                        <form method="post" action="admin_bookings.php" style="display:inline;">
                            <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</button>
                        </form>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#editModal<?php echo $row['id']; ?>">Edit</button>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Edit Booking</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="admin_bookings.php" method="post">
                                    <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                    <div class="form-group">
                                        <label for="name">Name</label>
                                        <input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="text" class="form-control" name="phone" value="<?php echo $row['phone']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for                                        <label for="address">Address</label>
                                        <input type="text" class="form-control" name="address" value="<?php echo $row['address']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="location">Location</label>
                                        <input type="text" class="form-control" name="location" value="<?php echo $row['location']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="guests">Number of Guests</label>
                                        <input type="number" class="form-control" name="guests" value="<?php echo $row['guests']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="arrivals">Arrival Date</label>
                                        <input type="date" class="form-control" name="arrivals" value="<?php echo $row['arrivals']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="leaving">Leaving Date</label>
                                        <input type="date" class="form-control" name="leaving" value="<?php echo $row['leaving']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="base_price">Base Price</label>
                                        <input type="number" class="form-control" name="base_price" value="<?php echo $row['base_price']; ?>" required>
                                    </div>
                                    <button type="submit" name="update" class="btn btn-success">Update Booking</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="add_booking.php" class="btn btn-primary">Add New Booking</a>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>