<?php

include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
   header('location:login.php');
}

if (isset($_GET['deactivate'])) {
   $deactivate_id = $_GET['deactivate'];

   $query = "UPDATE `users` SET `status` = 'inactive' WHERE `user_id` = '$deactivate_id'";
   if (mysqli_query($conn, $query)) {
      header('location:admin_users.php?msg=User successfully deactivated');
   } else {
      die('Query failed: ' . mysqli_error($conn));
   }
}

if (isset($_GET['reactivate'])) {
  $reactivate_id = $_GET['reactivate'];

  $query = "UPDATE `users` SET `status` = 'active' WHERE `user_id` = '$reactivate_id'";

  if (mysqli_query($conn, $query)) {
    header('location:admin_users.php?msg=User successfully reactivated');
 } else {
    die('Query failed: ' . mysqli_error($conn));
 }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>users</title>

    <!-- Bootstrap -->
   <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/css_admin.css">

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="users container my-5">
   <h1 class="title text-center mb-4">User Accounts</h1>

   <table class="table table-bordered table-striped table-hover">
      <thead class="thead-dark">
         <tr>
            <td>User ID</td>
            <td>Username</td>
            <td>Email</td>
            <td>Status</td>
            <td>Action</td>
         </tr>
      </thead>
      <tbody>
         <?php
         $select_users = mysqli_query($conn, "SELECT * FROM `users`") or die('query failed');
         while($fetch_users = mysqli_fetch_assoc($select_users)){
         ?>
         <tr>
            <td><?php echo $fetch_users['user_id']; ?></td>
            <td><?php echo $fetch_users['user_name']; ?></td>
            <td><?php echo $fetch_users['user_email']; ?></td>
            <td>
               <span style="color: <?php echo ($fetch_users['status'] == 'inactive') ? 'red' : '#28a745'; ?>;">
                  <?php echo $fetch_users['status']; ?>
               </span>
            </td>
            <td>
               <?php if ($fetch_users['status'] == 'inactive') { ?>
               <a href="admin_users.php?reactivate=<?php echo $fetch_users['user_id']; ?>" 
                  onclick="return confirm('Reactivate this user?');" 
                  class="btn btn-success btn-sm">Reactivate</a>
               <?php } else { ?>
               <a href="admin_users.php?deactivate=<?php echo $fetch_users['user_id']; ?>" 
                  onclick="return confirm('Deactivate this user?');" 
                  class="btn btn-danger btn-sm">Deactivate</a>
               <?php } ?>
            </td>
         </tr>
         <?php }; ?>
      </tbody>
   </table>
</section>

<!-- Bootstrap JS, Popper.js (optional) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

<!-- custom admin js file link  -->
<script src="js/admin_script.js"></script>

</body>
</html>