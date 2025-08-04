<?php
$host = "localhost";
$user = "root"; // Change if using a different user
$password = ""; // Change if your database has a password
$database = "bon_voyage"; // Your database name

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
