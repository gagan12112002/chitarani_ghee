<?php
require_once __DIR__ . "/../config/error.php";

require "../config/razorpay.php";
include "../config/db.php";

$webhookSecret = "Chitarani@2025";

$input = file_get_contents("php://input");
$signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

$expectedSignature = hash_hmac('sha256', $input, $webhookSecret);

if (!hash_equals($expectedSignature, $signature)) {
    http_response_code(400);
    exit;
}

$data = json_decode($input, true);

if (!isset($data['event'])) {
    http_response_code(400);
    exit;
}

if ($data['event'] === "payment.captured" || $data['event'] === "order.paid") {

    $payment = $data['payload']['payment']['entity'];
    $payment_id = $payment['id'];
    $razorpay_order_id = $payment['order_id'];

    mysqli_begin_transaction($conn);

    try {

        // 🔒 Lock order row
        $orderResult = mysqli_query($conn,"
            SELECT * FROM orders
            WHERE razorpay_order_id='$razorpay_order_id'
            FOR UPDATE
        ");

        $order = mysqli_fetch_assoc($orderResult);

        if (!$order) {
            throw new Exception("Order not found");
        }

        // 🔒 Idempotency protection
        if ($order['payment_status'] === 'Paid') {
            mysqli_commit($conn);
            http_response_code(200);
            exit;
        }

        $order_id = $order['id'];

        // 🔒 Deduct stock safely
        $items = mysqli_query($conn,"
            SELECT product_id, quantity
            FROM order_items
            WHERE order_id='$order_id'
        ");

        while ($item = mysqli_fetch_assoc($items)) {

            $pid = $item['product_id'];
            $qty = $item['quantity'];

            $stockCheck = mysqli_query($conn,"
                SELECT stock FROM products
                WHERE id='$pid'
                FOR UPDATE
            ");

            $stockRow = mysqli_fetch_assoc($stockCheck);

            if ($stockRow['stock'] < $qty) {
                throw new Exception("Stock insufficient");
            }

            mysqli_query($conn,"
                UPDATE products
                SET stock = stock - $qty
                WHERE id='$pid'
            ");
        }

        mysqli_query($conn,"
            UPDATE orders
            SET payment_status='Paid',
                order_status='Processing',
                razorpay_payment_id='$payment_id'
            WHERE id='$order_id'
        ");

        mysqli_commit($conn);

    } catch(Exception $e) {

        mysqli_rollback($conn);
        http_response_code(500);
        exit;
    }
}

http_response_code(200);
