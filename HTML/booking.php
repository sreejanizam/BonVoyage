<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Bon Voyage</title>

   <!-- swiper css link  -->
   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
   <script>
      $(document).ready(function(){
          $(".scroll-top").click(function() {
              $("html, body").animate({ 
                  scrollTop: 0 
              }, "slow");
              return false;
          });
      });
   </script>

</head>
<body>
   
<!-- header section starts  -->

<section class="header">


<a href="index.html" ><img src="images/logo2.png" height=100px width=100px></a>
   <nav class="navbar">
      
      <a href="homemain.php">home</a>
      <a href="contact.html">Contact Us</a>
      <a href="customization.php">Customize</a>
      <a href="Brownie Points.html" class="active">Brownie Points</a>
   </nav>

   <div id="menu-btn" class="fas fa-bars"></div>

</section>

<!-- header section ends -->

<div class="heading" style="background:url(images/header-bg-1.png) no-repeat">
   <h1>book now</h1>
</div>

<!-- booking section starts  -->

<section class="booking">

   <h1 class="heading-title">book your trip!</h1>

   <?php if (isset($_SESSION['success_message']) && !empty($_SESSION['success_message'])) { ?>
      <div class="success-message" style="margin-bottom: 20px;font-size: 20px;color: green;"><?php echo $_SESSION['success_message']; ?></div>
      <?php
      unset($_SESSION['success_message']);
   }
   ?>
<form action="book_form.php" method="post" class="book-form">


      <div class="flex">
         <div class="inputBox">
            <span>name :</span>
            <input type="text" placeholder="enter your name" name="name">
         </div>
         <div class="inputBox">
            <span>email :</span>
            <input type="email" placeholder="enter your email" name="email">
         </div>
         <div class="inputBox">
            <span>phone :</span>
            <input type="number" placeholder="enter your number" name="phone">
         </div>
         <div class="inputBox">
            <span>address :</span>
            <input type="text" placeholder="enter your address" name="address">
         </div>
 <div class="inputBox">
    <span>Where to :</span>
    <select name="location" required style="width: 100%; padding:1.2rem 1.4rem; font-size: 1.6rem; color:var(--light-black); margin-top: 1.5rem; border:var(--border); background: var(--light-bg);">
        <option value="jammu and kashmir">Jammu and Kashmir</option>
        <option value="himachal pradesh">Himachal Pradesh</option>
        <option value="punjab">Punjab</option>
        <option value="rajasthan">Rajasthan</option>
        <option value="uttar pradesh">Uttar Pradesh</option>
        <option value="west bengal">West Bengal</option>
        <option value="gujarat">Gujarat</option>
        <option value="uttarakhand">Uttarakhand</option>
        <option value="meghalaya">Meghalaya</option>
        <option value="maharastra">Maharashtra</option>
        <option value="goa">Goa</option>
        <option value="telangana">Telangana</option>
        <option value="tamil nadu">Tamil Nadu</option>
        <option value="kerala">Kerala</option>
        <option value="karnataka">Karnataka</option>
    </select>
</div>

<div class="inputBox">
    <span>How many:</span>
    <input type="number" placeholder="Number of guests" name="guests" required>
</div>
<div class="inputBox">
    <span>Arrivals:</span>
    <input type="date" id="arrivalDate" name="arrivals" min="" required>
</div>
<div class="inputBox">
    <span>Leaving:</span>
    <input type="date" id="leavingDate" name="leaving" min="" required>
</div>

<script>
    // Set the minimum date for arrivals and leaving to today
    const today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
    document.getElementById('arrivalDate').setAttribute('min', today);
    document.getElementById('leavingDate').setAttribute('min', today);
</script>

      <input type="submit" value="submit" class="btn" name="send">

   </form>
</section>
<button type="button" class="scroll-top"><i class="fa fa-angle-double-up" aria-hidden="true"></i></button>
<!-- booking section ends -->
<!-- footer section starts  -->
<section class="footer">
   <div class="box-container">
      <div class="box">
         <h3>quick links</h3>
         <a href="index.html"> <i class="fas fa-angle-right"></i> Home</a>
         <a href="Contact.html"> <i class="fas fa-angle-right"></i> Contact Us</a>
         <a href="Customize.html"> <i class="fas fa-angle-right"></i> Customise your trip</a>
         <a href="Brownie Points.html"> <i class="fas fa-angle-right"></i> Brownie Points</a>
      </div>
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