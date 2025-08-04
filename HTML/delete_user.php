<?php
session_start();
include 'db_connect.php'; // Ensure this file contains the correct database connection

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Delete user from the database
    $delete_query = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('User  deleted successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting user!'); window.location.href='admin_dashboard.php';</script>";
    }
} else {
    echo "<script>alert('No user ID provided!'); window.location.href='admin_dashboard.php';</script>";
}

$conn->close(); // Close the database connection
?>