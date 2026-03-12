<?php
require_once __DIR__ . "/../config/error.php";

session_start();
require "../config/razorpay.php";
include "../config/db.php";

use Razorpay\Api\Errors\SignatureVerificationError;

if (!isset($_SESSION['razorpay_order'])) {
    die("Invalid access");
}

try {

    $attributes = [
        'razorpay_order_id' => $_POST['razorpay_order_id'],
        'razorpay_payment_id' => $_POST['razorpay_payment_id'],
        'razorpay_signature' => $_POST['razorpay_signature']
    ];

    $api->utility->verifyPaymentSignature($attributes);

} catch(SignatureVerificationError $e) {

    header("Location: ../checkout/checkout.php?payment=failed");
    exit;
}

$order_id = $_SESSION['razorpay_order']['order_id'];

/* Prevent duplicate payment */

$check = mysqli_query($conn,"
SELECT payment_status 
FROM orders 
WHERE id='$order_id'
LIMIT 1
");

$data = mysqli_fetch_assoc($check);

if($data['payment_status'] == 'Paid'){
    
    $order_code = $_SESSION['razorpay_order']['order_code'];
    
    unset($_SESSION['razorpay_order']);
    
    header("Location: ../orders/thank_you.php?order=".$order_code);
    exit;
}

/* Reduce stock after payment */

$items = mysqli_query($conn,"
SELECT product_id, quantity
FROM order_items
WHERE order_id='$order_id'
");

while($item = mysqli_fetch_assoc($items)){

    mysqli_query($conn,"
        UPDATE products
        SET stock = stock - {$item['quantity']}
        WHERE id = {$item['product_id']}
    ");
}

/* Update payment */

mysqli_query($conn,"
UPDATE orders
SET razorpay_payment_id='{$_POST['razorpay_payment_id']}',
payment_status='Paid',
order_status='Processing'
WHERE id='$order_id'
");

/* Get order code */

$result = mysqli_query($conn,"
SELECT order_code
FROM orders
WHERE id='$order_id'
LIMIT 1
");

$order = mysqli_fetch_assoc($result);

$order_code = $order['order_code'];

unset($_SESSION['razorpay_order']);
unset($_SESSION['cart']);

header("Location: ../orders/thank_you.php?order=".$order_code);
exit;