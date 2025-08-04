<?php
session_start();
require 'config.php'; // Ensure database connection file is included

// Check if the user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); // Redirect to login if not logged in
    exit();
}

$facilityPrices = [
    "camping-gear" => 500, "trekking-kit" => 300, "rafting-gear" => 400, "first-aid" => 150, "emergency-support" => 350,
    "insurance" => 250, "campfire" => 200, "music-festival" => 500, "pub-night" => 150, "bungee-jumping" => 2000,
    "scuba-diving" => 3500, "skydiving" => 6000, "paragliding" => 3000, "camping-site" => 1000, "mountain-lodge" => 2000,
    "budget-hotel" => 1500, "off-road-jeep" => 1500, "helicopter-ride" => 5000, "bike-rental" => 500, "bbq-dinner" => 300,
    "local-cuisine" => 200, "energy-food" => 150, "spa-massage" => 700, "hot-spring" => 600, "yoga" => 350,
    "beach-volleyball" => 100, "survival-games" => 250, "campfire-stories" => 150, "drone-footage" => 1000,
    "professional-photoshoot" => 2000, "video-documentary" => 3000, "temple-visits" => 300, "local-guide" => 400,
    "educational-tours" => 500, "group-activities" => 300, "nightlife" => 400, "party-venues" => 700,
    "romantic-dinner" => 1000, "private-tours" => 1500, "kid-friendly" => 200, "senior-friendly" => 250,
    "veg-meals" => 150, "non-veg-meals" => 200, "luxury-hotel" => 4000, "suite" => 5000, "bus-travel" => 500,
    "train-travel" => 800, "flight-travel" => 5000, "theme-park" => 1000, "movie-night" => 300, "local-events" => 250,
    "english-guide" => 350, "local-language-guide" => 400, "multi-language" => 500, "luxury-suite" => 500,
    "beachfront-room" => 400, "couples-spa" => 250, "sunset-cruise" => 350, "wine-tasting" => 200,
    "champagne-on-arrival" => 100, "personalized-gifts" => 80, "flight" => 2000, "car" => 500, "train" => 300,
    "secluded-beach" => 300, "private-garden" => 250, "candid-photoshoot" => 400, "romantic-proposal" => 700,
    "dress-trial" => 150
];

// Handle adding a new customization option
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_option'])) {
    $option_name = mysqli_real_escape_string($conn, trim($_POST['option_name']));
    $option_price = mysqli_real_escape_string($conn, trim($_POST['option_price']));

    // Add new option to the array
    $facilityPrices[$option_name] = $option_price; 
    echo "<div class='alert alert-success'>Customization option added successfully!</div>";
}

// Handle removing a customization option
if (isset($_GET['remove_option'])) {
    $option_name = $_GET['remove_option'];
    if (array_key_exists($option_name, $facilityPrices)) {
        unset($facilityPrices[$option_name]);
        echo "<div class='alert alert-success'>Customization option removed successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: Option does not exist.</div>";
    }
}
// Handle updating a customization option
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_option'])) {
    $option_name = mysqli_real_escape_string($conn, trim($_POST['option_name']));
    $option_price = mysqli_real_escape_string($conn, trim($_POST['option_price']));

    // Update the option in the array
    if (array_key_exists($option_name, $facilityPrices)) {
        $facilityPrices[$option_name] = $option_price;
        echo "<div class='alert alert-success'>Customization option updated successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: Option does not exist.</div>";
    }
}

// Display the current facility prices
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customizations</title>
	<a href="admin_home.php" class="btn btn-secondary mb-3">Back to Home</a>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #a8c0ff, #3f2b96);
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Manage Customization Options</h2>

    <!-- Form to Add New Customization Option -->
    <h3>Add New Customization Option</h3>
    <form method="POST" action="">
        <div class="form-group">
            <label for="option_name">Option Name</label>
            <input type="text" class="form-control" name="option_name" required>
        </div>
        <div class="form-group">
            <label for="option_price">Option Price (₹)</label>
            <input type="number" class="form-control" name="option_price" step="0.01" required>
        </div>
        <button type="submit" name="add_option" class="btn btn-success">Add Option</button>
    </form>

    <hr>

    <!-- Display Existing Customization Options -->
    <h3>Existing Customization Options</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Option Name</th>
                <th>Price (₹)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($facilityPrices as $name => $price): ?>
                <tr>
                    <td><?php echo htmlspecialchars($name); ?></td>
                    <td><?php echo htmlspecialchars($price); ?></td>
                    <td>
                        <a href="manage_customizations.php?remove_option=<?php echo urlencode($name); ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to remove this option?');">Remove</a>
                        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#editModal<?php echo htmlspecialchars($name); ?>">Edit</button>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?php echo htmlspecialchars($name); ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Edit Customization Option</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form method="POST" action="">
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="option_name">Option Name</label>
                                        <input type="text" class="form-control" name="option_name" value="<?php echo htmlspecialchars($name); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="option_price">Option Price (₹)</label>
                                        <input type="number" class="form-control" name="option_price" value="<?php echo htmlspecialchars($price); ?>" step="0.01" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" name="update_option" class="btn btn-primary">Update Option</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>