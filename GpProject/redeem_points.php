<?php
include 'config.php';
session_start();

$response = ['status' => 'error', 'message' => 'Invalid request'];

if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'User not logged in';
    echo json_encode($response);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['redeem_points'])) {
    $redeem_points = (int)$_POST['redeem_points'];

    $user_query = mysqli_query($conn, "SELECT points FROM `users` WHERE user_id = '$user_id'") or die('Query failed');
    $user_data = mysqli_fetch_assoc($user_query);
    $user_points = $user_data['points'];

    if ($redeem_points > 0 && $redeem_points <= $user_points) {
        $discount = $redeem_points * 0.10;
        $updated_points = $user_points - $redeem_points;

        mysqli_query($conn, "UPDATE `users` SET points = '$updated_points' WHERE user_id = '$user_id'") or die('Query failed');

        $grand_total = 0;
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('Query failed');
        while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
            $grand_total += $fetch_cart['price'] * $fetch_cart['quantity'];
        }

        $grand_total = max(0, $grand_total - $discount);

        $response = [
            'status' => 'success',
            'message' => "Successfully redeemed $redeem_points points!",
            'updated_points' => $updated_points,
            'grand_total' => number_format($grand_total, 2),
            'discount' => number_format($discount, 2),
        ];
    } else {
        $response['message'] = 'Invalid redemption amount';
    }
}

echo json_encode($response);
