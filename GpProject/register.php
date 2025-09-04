<?php
include 'config.php';

session_start();

if (isset($_SESSION['user_id'])) {
    header('location:home.php');
    exit();
}

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, md5($_POST['password']));
    $confirm_password = mysqli_real_escape_string($conn, md5($_POST['confirm_password']));
    $plan_id = mysqli_real_escape_string($conn, $_POST['plan_id']);

    $user_check_query = mysqli_query($conn, "SELECT * FROM `users` WHERE user_email = '$email'") or die('Query failed');

    if (mysqli_num_rows($user_check_query) > 0) {
        $message[] = 'User already exists!';
    } else {
        if ($password != $confirm_password) {
            $message[] = 'Passwords do not match!';
        } else {
            $plan_query = mysqli_query($conn, "SELECT * FROM `membership_plans` WHERE membership_id = '$plan_id'") or die('Query failed');

            if (mysqli_num_rows($plan_query) > 0) {
                $plan = mysqli_fetch_assoc($plan_query);
                $plan_name = $plan['membership_name'];
                $points = $plan['membership_points'];

                $insert_user_query = "INSERT INTO `users` (user_name, user_email, user_pass, member_id, member_plan, points, status)
                                      VALUES ('$name', '$email', '$password', '$plan_id', '$plan_name', '$points', 'active')";
                mysqli_query($conn, $insert_user_query) or die('Query failed');

                $_SESSION['message'] = 'Registration successful! Please log in.';
                header('location:login.php');
                exit();
            } else {
                $message[] = 'Invalid membership plan selected!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/css_user.css">
</head>
<body>

<?php
if (isset($message)) {
    foreach ($message as $msg) {
        echo '<div class="message-box">' . $msg . '</div>';
    }
}
?>

<section class="form-container">
    <form action="" method="post">
        <h3>Register</h3>
        <input type="text" name="name" placeholder="Enter your name" required class="box">
        <input type="email" name="email" placeholder="Enter your email" required class="box">
        <input type="password" name="password" placeholder="Enter your password" required class="box">
        <input type="password" name="confirm_password" placeholder="Confirm your password" required class="box">

        <div class="membership-plans">
            <h4>Select a Membership Plan:</h4>
            <?php
            $plans_query = mysqli_query($conn, "SELECT * FROM `membership_plans`") or die('Query failed');
            if (mysqli_num_rows($plans_query) > 0) {
                while ($plan = mysqli_fetch_assoc($plans_query)) {
                    echo '
                    <label class="plan-option">
                        <input type="radio" name="plan_id" value="' . $plan['membership_id'] . '" required>
                        <div class="plan-details">
                            <h5>' . $plan['membership_name'] . '</h5>
                            <p>Price: RM' . $plan['membership_price'] . '/month</p>
                        </div>
                    </label>
                    ';
                }
            } else {
                echo '<p class="empty">No membership plans available!</p>';
            }
            ?>
        </div>

        <input type="submit" name="register" value="Register" class="btn">
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
</section>

</body>
</html>
