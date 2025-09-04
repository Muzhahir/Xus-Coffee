<?php
include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:home.php');
    exit();
}

$current_points_query = mysqli_query($conn, "SELECT points FROM users WHERE user_id = '$user_id'") or die('query failed');
$current_points = mysqli_fetch_assoc($current_points_query)['points'];

if (isset($_POST['redeem_reward'])) {
    $reward_id = $_POST['reward_id'];
    $reward_name = $_POST['reward_name'];
    $points_required = $_POST['points_required'];

    if ($current_points >= $points_required) {
        $new_points = $current_points - $points_required;
        mysqli_query($conn, "UPDATE users SET points = '$new_points' WHERE user_id = '$user_id'") or die('query failed');
        $_SESSION['message'] = "<p>Successfully redeemed. Scan this QR code at our nearest store to claim your reward!</p>
                                <img src='images/frame.png'width='100px'height='100px'>";
        
        $_SESSION['redeemed_reward'] = [
            'reward_name' => $reward_name,
            'points_used' => $points_required
        ];

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    } else {
        $_SESSION['message'] = "You don't have enough points!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Reward Page - Xus Coffee</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/css_user.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="home">
   <div class="content">
      <h3>Reward Yourself with Xus Coffee Merchandise!</h3>
      <p>Choose your favorite item and redeem it with your points.</p>
   </div>
</section>

<?php
   if (isset($_SESSION['message'])) {
      echo '<div class="message-box error">'.$_SESSION['message'].'</div>';
      unset($_SESSION['message']);  
   }

   if (isset($_SESSION['redeemed_reward'])) {
      echo '<div class="message-box success">
               You have successfully redeemed ' . $_SESSION['redeemed_reward']['reward_name'] . '! 
               <br>Points used: ' . $_SESSION['redeemed_reward']['points_used'] . ' points.
            </div>';
      unset($_SESSION['redeemed_reward']);
   }
?>

<section class="reward-items">
   <h1 class="title">Xus Coffee Merchandise</h1>

   <div class="box-container">
      <?php
         $merchandise_query = mysqli_query($conn, "SELECT * FROM products WHERE product_type = 'merchandise'") or die('query failed');
         
         if (mysqli_num_rows($merchandise_query) > 0) {
            while ($product = mysqli_fetch_assoc($merchandise_query)) {
                switch ($product['product_name']) {
                    case 'Xus Totebag':
                        $points_required = 300;
                        break;
                    case 'Xus Cap':
                        $points_required = 400;
                        break;
                    case 'Xus Tumbler':
                        $points_required = 550;
                        break;
                    default:
                        $points_required = 0; 
                        break;
                }
      ?>
      <div class="item-container">
         <form action="" method="post" class="box">
            <img src="uploaded_img/<?php echo $product['product_image']; ?>" alt="<?php echo $product['product_name']; ?>" class="item-image">
            <div class="item-name"><?php echo $product['product_name']; ?></div>
            <div class="item-points">Points Required: <?php echo $points_required; ?></div>
            <input type="hidden" name="reward_id" value="<?php echo $product['product_id']; ?>">
            <input type="hidden" name="reward_name" value="<?php echo $product['product_name']; ?>">
            <input type="hidden" name="points_required" value="<?php echo $points_required; ?>">
            <input type="submit" name="redeem_reward" value="Redeem" class="btn">
         </form>
      </div>
      <?php
            }
         } else {
            echo '<p class="empty">No merchandise items available at the moment!</p>';
         }
      ?>
   </div>
</section>



<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
