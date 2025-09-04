<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:login.php');
    exit;
}

$grand_total = 0;

if (isset($_POST['update_cart'])) {
    $cart_id = $_POST['cart_id'];
    $cart_quantity = $_POST['cart_quantity'];
    $product_name = $_POST['product_name'];

    $check_stock = mysqli_query($conn, "SELECT stock FROM `products` WHERE product_name = '$product_name'") or die('Query failed');
    $stock_data = mysqli_fetch_assoc($check_stock);
    $stock_quantity = isset($stock_data['stock']) ? $stock_data['stock'] : 0; 

    if ($cart_quantity > $stock_quantity) {
        $message[] = 'Not enough stock available!';
    }

    if (empty($message)) {
        $update_cart_query = "UPDATE `cart` SET quantity = '$cart_quantity' WHERE id = '$cart_id' AND user_id = '$user_id'";
        mysqli_query($conn, $update_cart_query) or die('Query failed');
    }
}

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];

    $delete_query = "DELETE FROM `cart` WHERE id = '$delete_id' AND user_id = '$user_id'";
    mysqli_query($conn, $delete_query) or die('Query failed');

    header('location:cart.php');
    exit;
}

$select_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id'") or die('Query failed');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>

    <!-- Font Awesome CDN link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS file link -->
    <link rel="stylesheet" href="css/css_user.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="heading">
        <h3>Shopping Cart</h3>
        <p><a href="home.php">Home</a> / Cart</p>
    </div>

    <section class="shopping-cart">

        <h1 class="title">Products Added</h1>

        <div class="box-container">
            <?php
            if (mysqli_num_rows($select_cart) > 0) {
                while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
                    $product_name = $fetch_cart['name'];
                    $check_stock = mysqli_query($conn, "SELECT stock FROM `products` WHERE product_name = '$product_name'") or die('Query failed');
                    $stock_data = mysqli_fetch_assoc($check_stock);
                    $stock_quantity = isset($stock_data['stock']) ? $stock_data['stock'] : 0;
            ?>
                    <div class="box">
                        <a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" class="fas fa-times" onclick="return confirm('Delete this from cart?');"></a>
                        <img src="uploaded_img/<?php echo $fetch_cart['image']; ?>" alt="">
                        <div class="name"><?php echo $fetch_cart['name']; ?></div>
                        <div class="price">RM<?php echo $fetch_cart['price']; ?></div>
                        <div class="stock">Stock available: <?php echo $stock_quantity; ?></div>
                        <form action="" method="post">
                            <input type="hidden" name="cart_id" value="<?php echo $fetch_cart['id']; ?>">
                            <input type="number" min="1" name="cart_quantity" value="<?php echo $fetch_cart['quantity']; ?>" max="<?php echo $stock_quantity; ?>">
                            <input type="hidden" name="product_name" value="<?php echo $fetch_cart['name']; ?>">
                            <input type="submit" name="update_cart" value="Update" class="option-btn">
                        </form>
                        <div class="sub-total">Subtotal: <span>RM<?php echo $sub_total = ($fetch_cart['quantity'] * $fetch_cart['price']); ?></span></div>
                        
                    </div>
            <?php
                    $grand_total += $sub_total;
                }
            } else {
                echo '<p class="empty">Your cart is empty</p>';
            }
            ?>
        </div>

        <div class="cart-total">
            <p>Grand Total: <span id="grand-total">RM<?php echo number_format($grand_total, 2); ?></span></p>
            <div class="flex">
                <a href="shop.php" class="option-btn">Continue Shopping</a>
                <a href="checkout.php" class="btn <?php echo ($grand_total > 1) ? '' : 'disabled'; ?>">Proceed to Checkout</a>
            </div>
        </div>

    </section>

    <?php include 'footer.php'; ?>

    <!-- Custom JS file link -->
    <script src="js/script.js"></script>
</body>

</html>
