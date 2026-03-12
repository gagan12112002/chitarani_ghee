<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";
require "../config/razorpay.php";

/* ===== DUPLICATE ORDER PROTECTION ===== */

if (!isset($_POST['order_token']) || $_POST['order_token'] !== $_SESSION['order_token']) {
    die("Duplicate order blocked.");
}
unset($_SESSION['order_token']);

/* ===== LOGIN CHECK ===== */

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

/* ===== CART CHECK ===== */

if (empty($_SESSION['cart'])) {
    header("Location: ../cart/view_cart.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$address = mysqli_real_escape_string($conn, $_POST['address']);
$phone   = mysqli_real_escape_string($conn, $_POST['phone']);
$payment = $_POST['payment'];

mysqli_begin_transaction($conn);

try {

$total = 0;
$order_items = [];

/* ===== VALIDATE STOCK ===== */

foreach ($_SESSION['cart'] as $pid => $qty) {

    $res = mysqli_query($conn,"SELECT price, stock FROM products WHERE id='$pid'");
    $product = mysqli_fetch_assoc($res);

    if (!$product || $qty > $product['stock']) {
        throw new Exception("Stock issue");
    }

    $price = $product['price'];

    $total += $price * $qty;

    $order_items[] = [
        "product_id"=>$pid,
        "price"=>$price,
        "qty"=>$qty
    ];
}

/* ===== INSERT ORDER ===== */

mysqli_query($conn,"
INSERT INTO orders
(user_id,address,phone,total_amount,payment_method,order_status,payment_status)
VALUES
('$user_id','$address','$phone','$total','$payment','Pending','Pending')
");

$order_id = mysqli_insert_id($conn);

/* ===== INSERT ORDER ITEMS ===== */

foreach ($order_items as $item) {

    $pid = $item['product_id'];
    $qty = $item['qty'];
    $price = $item['price'];

    mysqli_query($conn,"
        INSERT INTO order_items
        (order_id,product_id,quantity,price)
        VALUES
        ('$order_id','$pid','$qty','$price')
    ");
}

/* ===== GENERATE ORDER CODE ===== */

$year = date("Y");

$res = mysqli_query($conn,"
SELECT COUNT(*) as total
FROM orders
WHERE YEAR(created_at)='$year'
FOR UPDATE
");

$data = mysqli_fetch_assoc($res);

$next = $data['total'] + 1;

$order_code = "CHT-" . $year . "-" . str_pad($next,4,"0",STR_PAD_LEFT);

mysqli_query($conn,"
UPDATE orders
SET order_code='$order_code'
WHERE id='$order_id'
");

/* ===== COD FLOW ===== */

if ($payment === 'cod') {

    /* REDUCE STOCK */

    foreach ($order_items as $item) {

        $pid = $item['product_id'];
        $qty = $item['qty'];

        mysqli_query($conn,"
        UPDATE products
        SET stock = stock - $qty
        WHERE id = $pid
        ");
    }

    mysqli_commit($conn);

    unset($_SESSION['cart']);

    header("Location: ../orders/thank_you.php?order=$order_code");
    exit;

}

/* ===== RAZORPAY FLOW ===== */

$razorpayOrder = $api->order->create([
    'receipt'  => $order_code,
    'amount'   => $total * 100,
    'currency' => 'INR'
]);

$razorpay_order_id = $razorpayOrder['id'];

mysqli_query($conn,"
UPDATE orders
SET razorpay_order_id='$razorpay_order_id'
WHERE id='$order_id'
");

$_SESSION['razorpay_order'] = [
    "order_id"=>$order_id,
    "order_code"=>$order_code,
    "amount"=>$total,
    "name"=>$_SESSION['user_name'],
    "phone"=>$phone,
    "razorpay_order_id"=>$razorpay_order_id
];

mysqli_commit($conn);

header("Location: ../payment/razorpay.php");
exit;

} catch(Exception $e) {

mysqli_rollback($conn);

header("Location: ../cart/view_cart.php?error=stock");
exit;

}