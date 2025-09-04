<?php
include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:home.php');
    exit();
}

$current_user_query = mysqli_query($conn, "SELECT * FROM `users` WHERE user_id = '$user_id'") or die('query failed');
$current_user = mysqli_fetch_assoc($current_user_query);
$current_member_id = $current_user['member_id'];
$current_member_plan = $current_user['member_plan'];

if (isset($_POST['change_membership'])) {
   $plan_name = $_POST['plan_name'];
   $plan_id = $_POST['plan_id'];

   // Determine points based on selected plan
   if ($plan_name == 'Basic Brew') {
       $points = 150;
   } elseif ($plan_name == 'Premium Roast') {
       $points = 250;
   } elseif ($plan_name == 'Elite Espresso') {
       $points = 400;
   }

   $current_points_query = mysqli_query($conn, "SELECT points FROM `users` WHERE user_id = '$user_id'") or die('query failed');
   $current_points = mysqli_fetch_assoc($current_points_query)['points'];

   $new_points = $current_points + $points;

   mysqli_query($conn, "UPDATE `users` SET member_id = '$plan_id', member_plan = '$plan_name', points = '$new_points' WHERE user_id = '$user_id'") or die('query failed');
   
   header('Location: ' . $_SERVER['PHP_SELF']);
   exit();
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

<?php include 'header.php'; ?>

<section class="home">
   <div class="content">
      <h3>Find the Perfect Membership Plan for You!</h3>
      <p>Choose a plan that suits your needs and enjoy the benefits every month.</p>
   </div>
</section>

<?php
   if (isset($_SESSION['message'])) {
      echo '<div class="message-box">'.$_SESSION['message'].'</div>';
      unset($_SESSION['message']);  
   }
?>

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

            <?php if ($current_member_id == $basic_plan['membership_id']) { ?>
               <div class="current-plan-text">Current Plan</div>
            <?php } else { ?>
               <input type="submit" name="change_membership" value="Select Plan" class="btn">
            <?php } ?>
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

            <?php if ($current_member_id == $premium_plan['membership_id']) { ?>
               <div class="current-plan-text">Current Plan</div>
            <?php } else { ?>
               <input type="submit" name="change_membership" value="Select Plan" class="btn">
            <?php } ?>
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

            <?php if ($current_member_id == $vip_plan['membership_id']) { ?>
               <div class="current-plan-text">Current Plan</div>
            <?php } else { ?>
               <input type="submit" name="change_membership" value="Select Plan" class="btn">
            <?php } ?>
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

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
