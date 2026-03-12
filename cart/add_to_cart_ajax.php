<?php
session_start();
include "../config/db.php";

header("Content-Type: application/json");

$id = (int) $_POST['id'];

/* Not logged in */
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "login"
    ]);
    exit;
}

/* Check stock */
$res = mysqli_query($conn,"SELECT stock FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($res);

if (!$product || $product['stock'] <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Out of stock"
    ]);
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;

/* Count cart */
$count = 0;
foreach ($_SESSION['cart'] as $qty) {
    $count += $qty;
}

echo json_encode([
    "status" => "success",
    "count" => $count
]);
