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
         <a href="index.php" class="logo">XusCoffee</a>

         <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="public_about.php">About</a>
            <a href="public_shop.php">Products</a>
            <a href="public_membership.php">Membership</a>
         </nav>

         <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="user-btn" class="fas fa-user"></div>
         </div>

         <div class="user-box">
         <a href="login.php" class = "btn">Sign In</a>
         <a href="register.php" class = "btn">Sign Up</a>


         
         </div>
      </div>
   </div>

</header>