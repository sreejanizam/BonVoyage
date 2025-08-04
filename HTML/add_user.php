<?php
session_start();
include 'db_connect.php'; // Ensure this file contains the correct database connection

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: admin_login.php"); // Redirect to login if not logged in
    exit();
}

// Verify if the logged-in user is an admin
$admin_username = $_SESSION['username'];
$query = "SELECT * FROM admin_users WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $admin_username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: admin_login.php"); // Redirect to login if not an admin
    exit();
}

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validate input fields
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "Please fill in all fields.";
        $toastClass = "#dc3545"; // Danger color
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
        $toastClass = "#dc3545"; // Danger color
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match!";
        $toastClass = "#dc3545"; // Danger color
    } else {
        // Check if username already exists
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "Username already exists! Choose another.";
            $toastClass = "#dc3545"; // Danger color
        } else {
            // Check if email already exists
            $query = "SELECT * FROM users WHERE email = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $message = "Email already exists! Choose another.";
                $toastClass = "#dc3545"; // Danger color
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert new user
                $insert_query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($insert_query);
                $stmt->bind_param("sss", $username, $email, $hashed_password);

                if ($stmt->execute()) {
                    $message = "User  added successfully!";
                    $toastClass = "#28a745"; // Success color
                } else {
                    $message = "Error adding user! Please try again.";
                    $toastClass = "#dc3545"; // Danger color
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New User</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('admin.jpeg'); /* Your background image */
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif; /* Set a professional font */
        }
        .container {
            background-color: rgba(255, 255, 255, 0.8); /* Semi-transparent white background */
            padding: 1.5rem; /* Reduced padding */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); /* Subtle shadow */
            max-width: 400px; /* Set a maximum width for the form */
            margin: auto; /* Center the form */
        }
        h1 {
            color: #333; /* Darker color for the heading */
            font-size: 1.5rem; /* Smaller heading size */
        }
        label {
            color: #333; /* Darker color for labels */
        }
        .alert {
            color: white; /* Ensure alert text is white */
        }
        .form-control {
            font-size: 0.9rem; /* Smaller font size for input fields */
        }
    </style>
</head>

<body>
<div class="container mt-5">
    <h1>Add New User</h1>
    <?php if ($message): ?>
        <div class="alert" style="background-color: <?php echo $toastClass; ?>;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn btn-primary">Add User</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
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