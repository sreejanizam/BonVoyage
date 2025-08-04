<?php
session_start();
include 'db_connect.php'; // Ensure this file contains database connection details

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $selected_role = trim($_POST['role']); // Capture the role from form

    if (empty($username) || empty($password) || empty($selected_role)) {
        echo "<script>alert('Please fill in all fields.'); window.location.href='loginmain.php';</script>";
        exit();
    }

    // Query to check user credentials
    $query = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $row['password'])) {
            // Check if role matches
            if ($row['role'] != $selected_role) {
                echo "<script>alert('Invalid role selection! Please select the correct role.'); window.location.href='loginmain.php';</script>";
                exit();
            }

            $_SESSION['user_id'] = $row['id']; 
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role']; 

            // Redirect based on role
            if ($row['role'] == 'admin') {
                echo "<script>alert('Welcome Admin! Redirecting...'); window.location.href='admin_home.php';</script>";
            } else {
                echo "<script>alert('Login successful! Redirecting...'); window.location.href='homemain.php';</script>";
            }
            exit();
        } else {
            echo "<script>alert('Invalid username or password!'); window.location.href='loginmain.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Invalid username or password!'); window.location.href='loginmain.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - Bon Voyage</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: url('https://media.cnn.com/api/v1/images/stellar/prod/170117152835-beautiful-india-hawa-mahal-jaipur-132721224.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 350px;
        }

        .login-container h2 {
            font-size: 1.8rem;
            color: #0078ff;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
            text-align: left;
        }

        .form-group label {
            font-size: 1rem;
            color: #333;
            display: block;
            margin-bottom: 0.3rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.7rem;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .role-btns {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
        }

        .role-btn {
            width: 48%;
            background: #0078ff;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 0.8rem;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .role-btn:hover {
            background: #005bb5;
        }

        .signup-link {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #555;
        }

        .signup-link a {
            color: #0078ff;
            text-decoration: none;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>

    <script>
        function setRole(role) {
            document.getElementById("role").value = role;
            document.getElementById("loginForm").submit();
        }
    </script>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <form id="loginForm" action="loginmain.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>

            <!-- Hidden field to store selected role -->
            <input type="hidden" name="role" id="role" value="">

            <div class="role-btns">
                <button type="button" class="role-btn" onclick="setRole('user')">User  Login</button>
                <button type="button" class="role-btn" onclick="setRole('admin')">Admin Login</button>
            </div>
        </form>

        <p class="signup-link">Don't have an account? <a href="signupmain.php">Sign Up</a></p>
    </div>
</body>
</html>


