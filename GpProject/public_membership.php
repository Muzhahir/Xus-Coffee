<?php
include 'config.php';

session_start();



if (isset($_POST['change_membership'])) {
    header('location:register.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Choose Your Membership Plan</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/css_user.css">
</head>
<body>

<?php include 'public_header.php'; ?>

<section class="home">
   <div class="content">
      <h3>Find the Perfect Membership Plan for You!</h3>
      <p>Choose a plan that suits your needs and enjoy the benefits every month.</p>
   </div>
</section>

<section class="membership-plans">
   <h1 class="title">Membership Plans</h1>

   <div class="box-container">
      <?php  
         $basic_plan_query = mysqli_query($conn, "SELECT * FROM `membership_plans` WHERE membership_name = 'Basic Brew'") or die('query failed');
         if (mysqli_num_rows($basic_plan_query) > 0) {
            $basic_plan = mysqli_fetch_assoc($basic_plan_query);
      ?>
      <div class="plan-container" style="background-image: url('images/basic.jpg'); margin: 20px 0;">
   <form action="" method="post" class="box">
      <img class="image" src="uploaded_img/<?php echo $basic_plan['membership_image']; ?>" alt="">
      <div class="name"><?php echo $basic_plan['membership_name']; ?></div>
      <div class="price">RM<?php echo $basic_plan['membership_price']; ?> per month</div>
      
      <ul class="features">
         <li><i class="fas fa-check-circle"></i> Access to exclusive member-only discounts.</li>
         <li><i class="fas fa-check-circle"></i> Monthly newsletter with brewing tips, recipes, and coffee news.</li>
         <li><i class="fas fa-check-circle"></i> Early access to new product launches.</li>
        <li><i class="fas fa-check-circle"></i> 150 points reward.</li>

         
      </ul>

      <input type="hidden" name="plan_name" value="<?php echo $basic_plan['membership_name']; ?>">
      <input type="hidden" name="plan_id" value="<?php echo $basic_plan['membership_id']; ?>">

      
         <input type="submit" name="change_membership" value="Select Plan" class="btn">
   </form>
</div>

      <?php } else { echo '<p class="empty">Basic plan is not available!</p>'; } ?>

      <?php  
         $premium_plan_query = mysqli_query($conn, "SELECT * FROM `membership_plans` WHERE membership_name = 'Premium Roast'") or die('query failed');
         if (mysqli_num_rows($premium_plan_query) > 0) {
            $premium_plan = mysqli_fetch_assoc($premium_plan_query);
      ?>
      <div class="plan-container" style="background-image: url('images/premium.jpg'); margin: 20px 0;">
   <form action="" method="post" class="box">
      <img class="image" src="uploaded_img/<?php echo $premium_plan['membership_image']; ?>" alt="">
      <div class="name"><?php echo $premium_plan['membership_name']; ?></div>
      <div class="price">RM<?php echo $premium_plan['membership_price']; ?> per month</div>
      <div class="duration">Duration: <?php echo $premium_plan['membership_duration']; ?> month</div>
      
      <ul class="features">
         <li><i class="fas fa-check-circle"></i> All benefits from the Basic Brew Plan</li>
         <li><i class="fas fa-check-circle"></i> One free bag of coffee delivered monthly.</li>
         <li><i class="fas fa-check-circle"></i> Free shipping on all orders.</li>
         <li><i class="fas fa-check-circle"></i> Invitations to virtual coffee-tasting events.</li>
         <li><i class="fas fa-check-circle"></i> 250 points reward.</li>

      </ul>

      <input type="hidden" name="plan_name" value="<?php echo $premium_plan['membership_name']; ?>">
      <input type="hidden" name="plan_id" value="<?php echo $premium_plan['membership_id']; ?>">


         <input type="submit" name="change_membership" value="Select Plan" class="btn">
   </form>
</div>

      <?php } else { echo '<p class="empty">Premium plan is not available!</p>'; } ?>

      <?php  
         $vip_plan_query = mysqli_query($conn, "SELECT * FROM `membership_plans` WHERE membership_name = 'Elite Espresso'") or die('query failed');
         if (mysqli_num_rows($vip_plan_query) > 0) {
            $vip_plan = mysqli_fetch_assoc($vip_plan_query);
      ?>
      <div class="plan-container" style="background-image: url('images/elite.jpg'); margin: 20px 0;">
   <form action="" method="post" class="box">
      <img class="image" src="uploaded_img/<?php echo $vip_plan['membership_image']; ?>" alt="">
      <div class="name"><?php echo $vip_plan['membership_name']; ?></div>
      <div class="price">RM<?php echo $vip_plan['membership_price']; ?> per month</div>
      <div class="duration">Duration: <?php echo $vip_plan['membership_duration']; ?> month</div>
      
      <ul class="features">
         <li><i class="fas fa-check-circle"></i> All benefits from the Basic Brew Plan</li>
         <li><i class="fas fa-check-circle"></i> One free bag of coffee delivered monthly.</li>
         <li><i class="fas fa-check-circle"></i> Free shipping on all orders.</li>
         <li><i class="fas fa-check-circle"></i> Invitations to virtual coffee-tasting events.</li>
        <li><i class="fas fa-check-circle"></i> 400 points reward.</li>

      </ul>

      <input type="hidden" name="plan_name" value="<?php echo $vip_plan['membership_name']; ?>">
      <input type="hidden" name="plan_id" value="<?php echo $vip_plan['membership_id']; ?>">

         <input type="submit" name="change_membership" value="Select Plan" class="btn">
     
   </form>
</div>
      <?php } else { echo '<p class="empty">Elite plan is not available!</p>'; } ?>
   </div>
</section>




<section class="home-contact">
   <div class="content">
      <h3>Have any questions?</h3>
      <p>Feel free to reach out to us if you need assistance choosing the right plan for you!</p>
      <a href="contact.php" class="white-btn">Contact Us</a>
   </div>
</section>

<?php include 'public_footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
