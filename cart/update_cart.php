<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";

$id = $_POST['id'];
$action = $_POST['action'];

if (!isset($_SESSION['cart'][$id])) {
    echo json_encode([]);
    exit;
}

/* ===== UPDATE QUANTITY ===== */

if ($action == "increase") {
    $_SESSION['cart'][$id]++;
}

if ($action == "decrease") {
    $_SESSION['cart'][$id]--;

    if ($_SESSION['cart'][$id] <= 0) {
        unset($_SESSION['cart'][$id]);

        /* Recalculate total after removing item */
        $total = 0;

        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $pid => $q) {

                $res = mysqli_query($conn,"SELECT price FROM products WHERE id='$pid'");
                $p = mysqli_fetch_assoc($res);

                $total += $p['price'] * $q;
            }
        }

        echo json_encode([
            "removed" => true,
            "total" => $total
        ]);
        exit;
    }
}

/* ===== GET PRODUCT PRICE ===== */

$product = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT price FROM products WHERE id='$id'")
);

$qty = $_SESSION['cart'][$id];
$subtotal = $product['price'] * $qty;

/* ===== RECALCULATE CART TOTAL ===== */

$total = 0;

foreach ($_SESSION['cart'] as $pid => $q){

    $res = mysqli_query($conn,"SELECT price FROM products WHERE id='$pid'");
    $p = mysqli_fetch_assoc($res);

    $total += $p['price'] * $q;
}

/* ===== RETURN RESPONSE ===== */

echo json_encode([
    "qty" => $qty,
    "subtotal" => $subtotal,
    "total" => $total
]);