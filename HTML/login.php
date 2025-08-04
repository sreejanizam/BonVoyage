<?php
session_start();
$servername = "localhost:3306";
$username = "root"; // Change if needed
$password = ""; // Change if needed
$dbname = "bon_voyage";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_or_email = $_POST["username_or_email"];
    $password = $_POST["password"];

    // Check if user exists
    $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username_or_email, $username_or_email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $username, $email, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION["user_id"] = $id;
            $_SESSION["username"] = $username;
            echo "Login successful! Redirecting...";
            header("refresh:2;url=index.html"); // Redirect after 2 seconds
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "No user found with that username or email!";
    }

    $stmt->close();
}

$conn->close();
?>
