<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";

$id = (int) $_GET['id'];
$redirect = $_GET['redirect'] ?? 'cart';

/* If not logged in → send to login first */
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php?return=../cart/add_to_cart.php?id=$id&redirect=$redirect");
    exit;
}

/* Check stock */
$res = mysqli_query($conn,"SELECT stock FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($res);

if (!$product || $product['stock'] <= 0) {
    exit("Product out of stock.");
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;

/* After adding */
if ($redirect == "cart") {
    header("Location: view_cart.php");
} else {
    header("Location: ../index.php");
}

exit;
