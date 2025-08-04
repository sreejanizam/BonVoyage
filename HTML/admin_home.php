<?php
session_start();
include 'db_connect.php'; // Ensure this file contains database connection details

// Check if user is logged in as admin
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Guest";
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; // Check if the user is an admin
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Bon Voyage - Admin Home</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            background: url('https://i.pinimg.com/736x/36/3c/fd/363cfd3005eef80bb9627fe0a9f4967a.jpg') no-repeat center center fixed;
            background-size: cover;
            color: beige;
            margin: 0;
            padding: 0;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
			background: linear-gradient(to right, #FFD3A5, #FD6585);
        }

        header {
            background: rgba(450, 423, 443, 0.5);
            color: black;
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #b0c4de;
        }

        header .title h1 {
            font-size: 24px;
        }

        nav ul {
            list-style-type: none;
            padding: 0;
        }

        nav ul li {
            display: inline;
            margin-right: 15px;
        }

        nav ul li a {
            color: black;
            text-decoration: none;
            font-size: 18px;
            font-weight: 700;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: red;
        }

        marquee {
            font-size: 20px;
            font-weight: 600;
            color: beige;
            padding: 10px;
        }

        section {
            padding: 60px 20px;
            text-align: center;
        }

        h2 {
            font-size: 40px;
            color: white;
        }

        button {
            background-color: green;
            color: white;
            font-size: 18px;
            padding: 12px 30px;
            border: none;
            cursor: pointer;
            border-radius: 25px;
        }

        button:hover {
            background-color: darkgreen;
        }

        .footer {
            background: linear-gradient(to bottom, #4a5568, #2d3748);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<header>
    <a href="admin_home.php" class="logo">
        <img src="images/logo2.png" height="150px" width="150px">
    </a>
    
    <div class="title">
        <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
    </div>

    <nav>
        <ul>
            <?php if ($username == "Guest"): ?>
                <li><a href="loginmain.php">Login</a></li>
                <li><a href="signupmain.php">Sign Up</a></li>
            <?php else: ?>
                <li><a href="logout.php">Logout</a></li>
            <?php endif; ?>
            <li><a href="admin_dashboard.php">User  Management</a></li>
            <li><a href="admin_bookings.php">Booking Management</a></li>
            <li><a href="manage_customizations.php">Manage Customization</a></li>
          
			<li><a href="manage_discounts.php">Manage Discounts</a></li>
            <li><a href="transaction_status.php">view transactions</a></li>
        </ul>
    </nav>
</header>

<marquee>Welcome to the Admin Dashboard - Manage your users and bookings efficiently!</marquee>

<section>
    <h2>Admin Dashboard</h2>
    <p>Manage users, bookings, and more.</p>
    <button onclick="window.location.href='admin_dashboard.php'">Manage Users</button>
    <button onclick="window.location.href='booking_management.php'">Manage Bookings</button>
</section>

<section class="footer">
    <p>&copy; 2025 Bon Voyage. All Rights Reserved.</p>
</section>

</body>