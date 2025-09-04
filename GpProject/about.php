<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:home.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About Us - Xus Coffee</title>

   <!-- font awesome cdn link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link -->
   <link rel="stylesheet" href="css/css_user.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="about"><div class="about-section">
   <div class="about-content">
      <div class="text">
         <h1>About Xus Coffee</h1>
         <p>
            Welcome to Xus Coffee, where quality meets satisfaction. At Xus Coffee, we offer premium coffee made with the finest beans, along with a range of exclusive merchandise that you can earn through our loyalty program. We're more than just a coffee shop - we're a community focused on delivering an exceptional experience to our valued customers.
         </p>
      </div>
</div>


<div class="mission-section">
   <div class="mission-content">
      <div class="text">
         <h2>Our Mission</h2>
         <p>
            Our mission is to create a welcoming space for coffee lovers and to provide the highest quality products. We aim to reward our loyal customers with great benefits through our point-based rewards program, offering a range of unique merchandise.
         </p>
      </div>
      <div class="image"></div>
   </div>
</div>

<div class="why-choose-section">
   <div class="why-content">
      <div class="text">
         <h2>Why Choose Xus Coffee?</h2>
         <ul>
            <li><strong>Quality Coffee:</strong> We only use the best beans to craft rich, flavorful coffee to suit every taste.</li>
            <li><strong>Loyalty Rewards:</strong> Our rewards program allows you to earn points with every purchase, which you can redeem for exciting merchandise.</li>
            <li><strong>Community-Centric:</strong> We are committed to being a part of our local community, supporting events and causes that make a difference.</li>
         </ul>
      </div>
      <div class="image"></div>
   </div>
</div>

<div class="story-section">
   <div class="story-content">
      <div class="text">
         <h2>Our Story</h2>
         <p>
            Founded with a love for coffee and a desire to create a space for community, Xus Coffee has grown into a beloved brand that serves not only quality beverages but also a rewarding experience for all customers. Our journey is just beginning, and we're excited for you to be a part of it.
         </p>
      </div>
      <div class="image"></div>
   </div>
</div>

<div class="contact-section">
   <div class="contact-content">
      <div class="text">
         <h2>Contact Us</h2>
         <p>If you have any questions or want to know more about our products, feel free to reach out. We're always happy to hear from you!</p>
         <p>+011-3141 0225</p>
         <p>+111-222-3333</p>
         <p>xuscoffee@gmail.com</p>
         <p>Arau, Perlis - 02600</p>
      </div>
      <div class="image">
         
      </div>
   </div>
</div>







<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
