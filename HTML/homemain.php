<?php
session_start();
include 'db_connect.php'; // Ensure this file contains database connection details

// Check if user is logged in
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Guest";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Bon Voyage - Home</title>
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
		#mapContainer {
    display: none; /* Initially hidden, no space */
    opacity: 0;
    transform: translateY(-20px);
    transition: opacity 0.5s ease-in-out, transform 0.5s ease-in-out;
    text-align: center;
    padding: 20px;
    background-color: rgba(0, 0, 0, 0.7);
    width: 80%;
    max-width: 900px;
    margin: 0 auto; /* Centers horizontally */
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
}

/* When map is shown */
#mapContainer.show {
    display: block; /* Now takes space */
    opacity: 1;
    transform: translateY(0);
}


/* Smooth scrolling effect */
html {
    scroll-behavior: smooth;
}


/* Animation for smooth sliding */
@keyframes slideIn {
    from {
        transform: translate(-50%, -70%);
        opacity: 0;
    }
    to {
        transform: translate(-50%, -50%);
        opacity: 1;
    }
}

.slide-down {
    display: block !important;
    animation: slideIn 0.5s ease-in-out;
}
    </style>
	<script type="text/javascript" src="https://www.google.com/jsapi"></script>
    <script>
        google.load('visualization', '1', { 'packages': ['geochart'] });
        google.setOnLoadCallback(drawVisualization);

        function drawVisualization() {
            var data = google.visualization.arrayToDataTable([
                ['State Code', 'State', 'AQI PM2.5'],
                ['IN-UP', 'Uttar Pradesh', 780],
                ['IN-MH', 'Maharashtra', 920],
                ['IN-WB', 'West Bengal', 620],
                ['IN-TN', 'Tamil Nadu', 930],
                ['IN-RJ', 'Rajasthan', 1030],
                ['IN-KA', 'Karnataka', 1290],
                ['IN-GJ', 'Gujarat', 1304],
                ['IN-AP', 'Andhra Pradesh', 320],
                ['IN-TG', 'Telangana', 233],
                ['IN-KL', 'Kerala', 311],
                ['IN-PB', 'Punjab', 300],
                ['IN-JK', 'Jammu & Kashmir', 200],
                ['IN-UT', 'Uttarakhand', 208],
                ['IN-HP', 'Himachal Pradesh', 107],
                ['IN-ML', 'Meghalaya', 210],
                ['IN-GA', 'Goa', 1121],
            ]);

         var opts = {
    region: 'IN',
    displayMode: 'regions',
    colorAxis: { colors: ['#008000', '#FFFF00', '#0000FF'] },
    resolution: 'provinces',
    backgroundColor: 'transparent', // Remove background
    datalessRegionColor: 'transparent', // Hide other countries
    defaultColor: 'white',
    width: 800,
    height: 600,
};


            var geochart = new google.visualization.GeoChart(document.getElementById('visualization'));
            geochart.draw(data, opts);

            // Click event to navigate to a state's page
            google.visualization.events.addListener(geochart, 'select', function () {
                var selection = geochart.getSelection();
                if (selection.length > 0) {
                    var selectedState = data.getValue(selection[0].row, 1);
                    window.location.href = selectedState.toLowerCase().replace(/\s+/g, '-') + '.html';
                }
            });
        }

        // Function to show the map
       function showMap() {
    var mapContainer = document.getElementById('mapContainer');

    if (!mapContainer.classList.contains('show')) {
        mapContainer.style.display = 'block'; // Make it visible
        setTimeout(() => {
            mapContainer.classList.add('show'); // Apply fade-in effect
        }, 10); // Tiny delay to allow transition effect
        
        // Smoothly scroll to the map
        mapContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}


    </script>
</head>
<body>

<header>
    <a href="index.php" class="logo">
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
            <li><a href="booking.php">Booking</a></li>
            <li><a href="customization.php">Customize your trip</a></li>
            <li><a href="Brownie Points.html">Brownie Points</a></li>
            <li><a href="gallery.html">Gallery</a></li>
            <li><a href="contact.html">Contact Us</a></li>
        </ul>
    </nav>
</header>

<marquee>Venture and Capture the magic with Bon Voyage - Your adventure awaits!</marquee>

<section>
    <h2>Welcome to Bon Voyage</h2>
    <p>Explore, book, and enjoy your dream vacations.</p>
    <button onclick="showMap()">Start Your Journey</button>
</section>

<div id="mapContainer" style="display: none;">
    <h2>Explore India</h2>
    <div id="visualization"></div>
</div>

<section class="footer">
    <p>&copy; 2025 Bon Voyage. All Rights Reserved.</p>
</section>

</body>
</html>
