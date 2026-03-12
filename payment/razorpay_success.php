<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['razorpay_order'])) {
    header("Location: ../index.php");
    exit;
}

$payment_id = $_GET['payment_id'];
$orderData = $_SESSION['razorpay_order'];

$order_id = $orderData['order_id'];
$order_number = $orderData['order_number'];

// Update order status
mysqli_query($conn, "
    UPDATE orders SET 
    payment_status='paid',
    razorpay_payment_id='$payment_id'
    WHERE id='$order_id'
");

// Fetch order details
$order = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM orders WHERE id='$order_id'")
);

$itemsQ = mysqli_query(
    $conn, "SELECT * FROM order_items WHERE order_id='$order_id'"
);

$msg = "🛒 NEW PAID ORDER\n\n";
$msg .= "Order ID: {$order['order_number']}\n";
$msg .= "Name: {$order['name']}\n";
$msg .= "Phone: {$order['phone']}\n";
$msg .= "Address: {$order['address']}\n\nProducts:\n";

while ($i = mysqli_fetch_assoc($itemsQ)) {
    $msg .= "- {$i['product_name']} x {$i['quantity']} (₹{$i['price']})\n";
}

$msg .= "\nTotal: ₹{$order['total_amount']}";
$msg .= "\nPayment: Razorpay (PAID)";

unset($_SESSION['cart']);
unset($_SESSION['razorpay_order']);

$whatsapp = "https://wa.me/917676547358?text=" . urlencode($msg);

header("Location: ../orders/thank-you.php?order={$order_number}&wa={$whatsapp}");
exit;
