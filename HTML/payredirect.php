  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Options</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 {
            margin-bottom: 20px;
        }
        .button {
            padding: 10px 20px;
            margin: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none; /* Remove underline from links */
            color: white; /* Text color */
        }
        .qr-button {
            background-color: #4CAF50;
        }
        .card-button {
            background-color: #008CBA;
        }
        .payment-method {
            display: none;
            margin-top: 15px;
        }
        img {
            width: 300px; /* Decrease the size of the image */
            height: 150px; /* Maintain aspect ratio */
            margin: 0 auto; /* Center the image */
            display: block; /* Make the image a block element */
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Select Payment Method</h1>
    <img src="https://www.pay4biz.com/Images/cards.jpg" alt="Payment Options"> <!-- Updated image source -->
    <a href="qr.html" class="button qr-button">Pay with QR Code</a>
    <a href="card.html" class="button card-button">Pay with Card</a>

    <div id="payment-method" class="payment-method">
        <div id="qr" style="display: none;">
            <h2>Scan the QR Code</h2>
            <img src="path_to_your_qr_code_image.png" alt="QR Code" style="width: 200px; height: 200px;">
        </div>
        <div id="card" style="display: none;">
            <h2>Enter Card Details</h2>
            <form>
                <input type="text" placeholder="Card Number" required><br><br>
                <input type="text" placeholder="Cardholder Name" required><br><br>
                <input type="text" placeholder="Expiry Date (MM/YY)" required><br><br>
                <input type="text" placeholder="CVV" required><br><br>
                <button type="submit" class="button">Pay Now</button>
            </form>
        </div>
    </div>
</div>

<script>
    function showPaymentMethod(method) {
        document.getElementById('payment-method').style.display = 'block';
        document.getElementById('qr').style.display = 'none';
        document.getElementById('card').style.display = 'none';

        if (method === 'qr') {
            document.getElementById('qr').style.display = 'block';
        } else if (method === 'card') {
            document.getElementById('card').style.display = 'block';
        }
    }
</script>

</body>
</html>
<?php
// Database connection
$host = 'localhost'; // Database host
$username = 'root'; // Database username
$password = ''; // Database password
$dbname = 'bon_voyage'; // Database name

// Create connection
$con = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Fetch booking_id from the payments table
$sql = "SELECT booking_id FROM payments LIMIT 1"; // Adjust the query as needed to fetch the correct booking_id
$result = $con->query($sql);

if ($result->num_rows > 0) {
    // Fetch the booking_id
    $row = $result->fetch_assoc();
    $booking_id = $row['booking_id'];

    // Check if the form was submitted and payment_method is set
    if (isset($_POST['payment_method'])) {
        // Retrieve payment_method from POST request
        $payment_method = $_POST['payment_method'];

        // Sanitize inputs to prevent SQL injection
        $booking_id = $con->real_escape_string($booking_id);
        $payment_method = $con->real_escape_string($payment_method);

        // Prepare SQL statement to insert into payredirect table
        $insert_sql = "INSERT INTO payredirect (booking_id, payment_method) VALUES ('$booking_id', '$payment_method')";

        // Execute the query
        if ($con->query($insert_sql) === TRUE) {
            echo "Payment method recorded successfully.";
        } else {
            echo "Error: " . $insert_sql . "<br>" . $con->error;
        }
    }
} else {
    echo "No booking ID found.";
}

// Close the database connection
$con->close();
?>