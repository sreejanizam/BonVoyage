<?php
session_start();
include 'config.php'; // Ensure this file contains your database connection
?>


<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Bon Voyage - Home</title>
    <style>
        /* Apply a soft pastel gradient background with an image overlay */
        body {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            background: url('https://i.pinimg.com/736x/36/3c/fd/363cfd3005eef80bb9627fe0a9f4967a.jpg') no-repeat center center fixed; /* Replace with your image path */
            background-size: cover;
            color: beige;
            margin: 0;
            padding: 0;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
        }

        /* Header Section with subtle background */
        header {
            background:rgba(450, 423, 443, 0.5); /* Semi-transparent light blue /; / Subtle light blue */
            color: black; /* Dark text for contrast */
            padding: 1px 1px; /* Reduced padding for smaller height */
            text-align: center;
            border-bottom: 1px solid #b0c4de; /* Subtle border for emphasis */
        }

        header .logo h1 {
            font-size: 20px; /* Smaller font size for the title */
            font-weight: 700; /* Highlighted text with bolder weight */
            letter-spacing: 1px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2); /* Subtle shadow for emphasis */
        }

        header .logo p {
            font-size: 20px; /* Reduced font size for the subtitle */
            font-weight: 500; /* Highlighted subtitle with slightly bolder weight */
        }

        /* Navigation Menu */
        header nav ul {
            list-style-type: none;
            margin-top: 5px;
        }

        header nav ul li {
            display: inline;
            margin-right: 15px;
        }

        header nav ul li a {
            color: black; /* Match header text color */
            text-decoration: none;
            font-size: 18px; /* Slightly smaller font for navigation */
            font-weight: 700;
            transition: color 0.3s;
        }

        header nav ul li a:hover {
            color: red ; /* after click color on hover */
        }

        /* Marquee Text */
         marquee {
    font-size: 20px;
    font-weight: 600;
    color: beige; /* Vibrant coral for emphasis */
    padding: 10px ;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.9); /* Subtle shadow for contrast */
}


        /* Section Styles */
        section {
            padding: 60px 20px;
            text-align: center;
        }

        h2 {
    font-size: 40px;
    font-weight: 600;
    color: white; /* Soft dark blue */
    margin-bottom: 20px;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.9); /* Subtle shadow */
}

        }

        p {
            font-size: 0px;
            font-weight: 300;
            color: yellow; /* Darker gray for text readability */
            margin-bottom: 30px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.9); 
        }

        /* Button Styles */
        button {
            background-color: green; /* Coreenral color */
            color: white;
            font-size: 18px;
            padding: 12px 30px;
            border: none;
            cursor: pointer;
            border-radius: 25px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: green; /* Lighter orange on hover */
        }
.footer {
   background: linear-gradient(to bottom, #4a5568, #2d3748); /* Bluish-grey gradient */
   background-size: cover;
   background-position: center;
   color: white;
   font-family: 'Roboto', sans-serif;
   padding: 30px 20px; /* Reduced padding for a smaller footer */
}

.footer .box-container {
   display: grid;
   grid-template-columns: repeat(auto-fit, minmax(20rem, 1fr)); /* Smaller columns */
   gap: 2rem;
}

.footer .box-container .box h3 {
   color: white;
   font-size: 1.8rem; /* Smaller heading */
   padding-bottom: 1.5rem;
   font-weight: 600;
}

.footer .box-container .box a {
   color: white;
   font-size: 1.2rem; /* Smaller link text */
   padding-bottom: 1rem;
   display: block;
   text-decoration: none;
   transition: color 0.3s;
   font-weight: 400;
}

.footer .box-container .box a:hover {
   color: #63b3ed; /* Light blue hover effect */
}

.footer .credit {
   text-align: center;
   padding-top: 2rem;
   margin-top: 2rem;
   border-top: 1px solid rgba(255, 255, 255, 0.2);
   font-size: 1.4rem; /* Smaller text */
   color: white;
   font-weight: 400;
}

.footer .credit span {
   color: #63b3ed; /* Light blue accent */
   font-weight: 500;
}

        /* General styles */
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

        /* Section styles */
        section {
            padding: 60px 20px;
            text-align: center;
        }

        /* Button Styles */
        button {
            background-color: green;
            color: white;
            font-size: 18px;
            padding: 12px 30px;
            border: none;
            cursor: pointer;
            border-radius: 25px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: darkgreen;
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

<!-- Header Section Starts -->
<header class="header">
    <a href="index.html" class="logo">
        <img src="images/logo2.png" height="150px" width="150px">
    </a>
    
    <div class="title">
        <h1 style="font-size: 24px;">Your Journey begins here!</h1>

        
    </div>

    <nav class="navbar">
        <ul>
            <li><a href="login.html">login</a></li>
			<li><a href="signup.html">sign up</a></li>
            <li><a href="booking.php">Booking</a></li>
            <li><a href="customize.html">Customize your trip</a></li>
            <li><a href="Brownie Points.html">Brownie Points</a></li>
			<li><a href="gallery.html">Gallery</a></li>
            <li><a href="contact.html">Contact Us</a></li>
			<li><a href="payment.html">Contact Us</a></li>
        </ul>
    </nav>
</header>


    <!-- Marquee Section -->
    <marquee> Venture and Capture the magic with Bon Voyage-Your adventure awaits! </marquee>
	<section>
         <h2>Welcome to Bon Voyage</h2>
        <p>Explore, book, and enjoy your dream vacations.</p>
        <button onclick="showMap()">Start Your Journey</button>
    </section>

    <!-- Hidden Map Section -->
    <div id="mapContainer">
        <h2>Explore India</h2>
        <div id="visualization"></div>
    </div>

    <!-- Home Section -->
   
     
	<section class="footer">
   <div class="box-container">
      
      <div class="box">
         <h3>extra links</h3>
         <a href="#"> <i class="fas fa-angle-right"></i> about us</a>
         <a href="#"> <i class="fas fa-angle-right"></i> ask questions</a>
         <a href="#"> <i class="fas fa-angle-right"></i> terms of use</a>
         <a href="#"> <i class="fas fa-angle-right"></i> privacy policy</a>
      </div>
      <div class="box">
         <h3>contact info</h3>
         <a href="#"> <i class="fas fa-phone"></i> +91 6309297435 </a>
         <a href="#"> <i class="fas fa-phone"></i> +91 8341053878 </a>
         <a href="#"> <i class="fas fa-envelope"></i> bonvoyage@gmail.com </a>
         <a href="#"> <i class="fas fa-map"></i> Telangana, India </a>
      </div>
      <div class="box">
         <h3>follow us</h3>
         <a href="#"> <i class="fab fa-linkedin"></i> linkedin </a>
         <a href="#"> <i class="fab fa-facebook-f"></i> facebook </a>
         <a href="#"> <i class="fab fa-instagram"></i> instagram </a>
         <a href="#"> <i class="fab fa-twitter"></i> twitter </a>
      </div>
   </div>

</section>

<!-- footer section ends -->
<!-- swiper js link  -->
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>
</body>
</html>