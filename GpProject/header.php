<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <div class="header-2">
      <div class="flex">
         <a href="home.php" class="logo">XusCoffee</a>

         <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="shop.php">Products</a>
            <a href="membership.php">Membership</a>
            <a href="orders.php">Orders</a>
            <a href="rewards.php">Rewards</a>

         </nav>

         <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>

            <div id="user-btn" class="fas fa-user"></div>
            <?php
               $select_cart_number = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
               $cart_rows_number = mysqli_num_rows($select_cart_number); 
            ?>
            <a href="cart.php"> <i class="fas fa-shopping-cart"></i> <span>(<?php echo $cart_rows_number; ?>)</span> </a>
         </div>

         <div class="user-box">
    <p>username : <span><?php echo $_SESSION['user_name']; ?></span></p>
    <p>email : <span><?php echo $_SESSION['user_email']; ?></span></p>

    <?php
    // Query to get the user's points
    $select_user_points = mysqli_query($conn, "SELECT points FROM `users` WHERE user_id = '$user_id'") or die('Query failed');
    $user_data = mysqli_fetch_assoc($select_user_points);
    $user_points = $user_data['points']; // Storing the user's points in a variable
    ?>

    <!-- Display points -->
    <p>points : <span><?php echo $user_points; ?></span></p>

    <a href="logout.php" class="delete-btn">logout</a>
</div>

      </div>
   </div>

</header>