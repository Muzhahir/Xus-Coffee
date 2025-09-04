<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
}

$user_query = mysqli_query($conn, "SELECT points FROM users WHERE user_id = '$user_id'") or die('Query failed');
if (mysqli_num_rows($user_query) > 0) {
    $user_data = mysqli_fetch_assoc($user_query);
    $user_points = $user_data['points'];
} else {
    $user_points = 0; 
}

if (isset($_POST['order_btn'])) {
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $number = $_POST['number'];
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $address = mysqli_real_escape_string($conn, 'house no. '. $_POST['house'].', '. $_POST['street'].', '. $_POST['city'].', - '. $_POST['pin_code']);
   $placed_on = date('Y-m-d H:i:s'); 
   $method = mysqli_real_escape_string($conn,$_POST['payment']);

   $cart_total = 0;
   $cart_products = [];

   $cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id'") or die('query failed');
   if (mysqli_num_rows($cart_query) > 0) {
      while ($cart_item = mysqli_fetch_assoc($cart_query)) {
         $cart_products[] = $cart_item['name'].' ('.$cart_item['quantity'].') ';
         $sub_total = ($cart_item['price'] * $cart_item['quantity']);
         $cart_total += $sub_total;
      }
   }

   $total_products = implode(', ', $cart_products);

   $redeemed_points = isset($_POST['redeemed_points']) ? intval($_POST['redeemed_points']) : 0;
   $discounted_price = isset($_POST['discounted_price']) ? floatval($_POST['discounted_price']) : $cart_total;

   if ($cart_total == 0) {
      $message[] = 'Your cart is empty';
   } else {
      $order_query = mysqli_query($conn, "SELECT * FROM orders WHERE name = '$name' AND number = '$number' AND email = '$email' AND address = '$address' AND total_products = '$total_products' AND total_price = '$cart_total'") or die('Query failed');

      if (mysqli_num_rows($order_query) > 0) {
         $message[] = 'Order already placed!';
      } else {
         if ($redeemed_points > 0 && $redeemed_points <= $user_points) {
            $new_points = $user_points - $redeemed_points;
            mysqli_query($conn, "UPDATE users SET points = '$new_points' WHERE user_id = '$user_id'") or die('Query failed');
         }

         mysqli_query($conn, "INSERT INTO orders(user_id, name, number, email, method, address, total_products, total_price, placed_on) VALUES('$user_id', '$name', '$number', '$email','$method', '$address', '$total_products', '$discounted_price', '$placed_on')") or die('Query failed');

         // Add earned points (50% of discounted price)
         $earned_points = $discounted_price * 0.5;
         $new_user_points = $user_points - $redeemed_points + $earned_points;

         mysqli_query($conn, "UPDATE users SET points = '$new_user_points' WHERE user_id = '$user_id'") or die('Query failed');

         $message[] = 'Order placed successfully! You earned ' . round($earned_points) . ' points.';
         
         mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'") or die('Query failed');
         
         mysqli_data_seek($cart_query, 0);  
         while ($cart_item = mysqli_fetch_assoc($cart_query)) {
            $product_name = $cart_item['name'];
            $quantity = $cart_item['quantity'];
            
            $stock_query = mysqli_query($conn, "SELECT stock FROM products WHERE product_name = '$product_name'") or die('Query failed');
            $stock_data = mysqli_fetch_assoc($stock_query);
            $stock_quantity = $stock_data['stock'];

            if ($stock_quantity >= $quantity) {
               $new_stock_quantity = $stock_quantity - $quantity;
               mysqli_query($conn, "UPDATE products SET stock = '$new_stock_quantity' WHERE product_name = '$product_name'") or die('Query failed');
            } else {
               $message[] = 'Not enough stock for ' . $product_name;
            }
         }
      }
   }

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/css_user.css">
</head>
<body>
   
<?php include 'header.php'; ?>

<div class="heading">
   <h3>Checkout</h3>
   <p> <a href="home.php">Home</a> / Checkout </p>
</div>

<section class="display-order">
   <?php  
      $grand_total = 0;
      $select_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id'") or die('query failed');
      if (mysqli_num_rows($select_cart) > 0) {
         while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
            $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
            $grand_total += $total_price;
   ?>
   <p><?php echo $fetch_cart['name']; ?> <span>(<?php echo 'RM'.$fetch_cart['price'].' x '. $fetch_cart['quantity']; ?>)</span></p>
   <?php
         }
      } else {
         echo '<p class="empty">Your cart is empty</p>';
      }
   ?>
   <div class="grand-total">Original Price: <span>RM<?php echo $grand_total; ?></span></div>
   <div class="grand-total">Discounted Price: <span id="discounted-price">RM<?php echo $grand_total; ?></span></div>
</section>

<section class="checkout">
   <div class="redeem-section">
      <h2>Redeem Your Points</h2>
      <p>You have <strong id="user-points"><?php echo $user_points; ?></strong> points. (1 point = RM0.10)</p>
      <form id="redeem-form" onsubmit="return redeemPoints()">
         <input 
            type="number" 
            id="redeem-input" 
            placeholder="Enter points to redeem" 
            min="0" 
            max="<?php echo $user_points; ?>" 
            required
            oninput="updateDiscount()"
         >
         <button type="submit" class="redeem-btn">Redeem</button>
      </form>
      <p id="redeem-message" class="message"></p>
   </div>

   <form action="" method="post">
      <h3>Place Your Order</h3>
      <div class="flex">
         <div class="inputBox">
            <span>Your name:</span>
            <input type="text" name="name" required placeholder="Enter your name">
         </div>
         <div class="inputBox">
            <span>Your number:</span>
            <input type="tel" name="number" required placeholder="Enter your number">
         </div>
         <div class="inputBox">
            <span>Your email:</span>
            <input type="email" name="email" required placeholder="Enter your email">
         </div>
         <div class="inputBox">
            <span>House No:</span>
            <input type="number" min="0" name="house" required placeholder="e.g., House No.">
         </div>
         <div class="inputBox">
            <span>Street:</span>
            <input type="text" name="street" required placeholder="e.g., Street Name">
         </div>
         <div class="inputBox">
            <span>City:</span>
            <input type="text" name="city" required placeholder="e.g., City Name">
         </div>
         <div class="inputBox">
            <span>Postcode:</span>
            <input type="number" min="0" name="pin_code" required placeholder="e.g., 123456">
         </div>
      </div>
    <div class="payment-options">
    <label>
        <img src="images/cod.png" alt="Cash on Delivery">
        <input type="radio" name="payment" value="cod">
        Cash on Delivery
    </label>
    <label>
        <img src="images/visa.webp" alt="Credit Card">
        <input type="radio" name="payment" value="credit-card">
        Credit Card
    </label>
    <label>
        <img src="images/paypal.png" alt="PayPal">
        <input type="radio" name="payment" value="paypal">
        PayPal
    </label>
    <label>
        <img src="images/bank.jpg" alt="Online Banking">
        <input type="radio" name="payment" value="online-banking">
        Online Banking
    </label>
</div>
      <input type="hidden" name="discounted_price" id="discounted-price-hidden" value="<?php echo $grand_total; ?>">
      <input type="hidden" name="redeemed_points" id="redeemed-points" value="0">

      <input type="submit" value="Order Now" class="btn" name="order_btn">
   </form>
</section>

<?php include 'footer.php'; ?>

<script>
var grandTotal = <?php echo $grand_total; ?>;
var userPoints = <?php echo $user_points; ?>;
var pointsValue = 0.10;

function updateDiscount() {
   var points = document.getElementById('redeem-input').value;
   if (points > userPoints) points = userPoints;
   var discount = points * pointsValue;
   var discountedPrice = grandTotal - discount;
   if (discountedPrice < 0) discountedPrice = 0;
   document.getElementById('discounted-price').textContent = 'RM' + discountedPrice.toFixed(2);
   document.getElementById('discounted-price-hidden').value = discountedPrice.toFixed(2);
}

function redeemPoints() {
   var points = parseInt(document.getElementById('redeem-input').value || 0);
   if (points > userPoints) points = userPoints;
   document.getElementById('redeemed-points').value = points;
   updateDiscount();
   
   
   document.getElementById('redeem-message').textContent = 'You have redeemed ' + points + ' points.';
   document.getElementById('redeemed-points').value = points;
   return false;
}
</script>

</body>
</html>
