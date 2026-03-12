<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";

/* BASE PATH (same as header) */
$base = "/chitrani_ghee/";

$order_code = $_GET['order'] ?? '';

if (!$order_code) {
    echo "Invalid order.";
    exit;
}

/* Fetch order */
$q = mysqli_query(
    $conn,
    "SELECT * FROM orders WHERE order_code = '$order_code'"
);

$order = mysqli_fetch_assoc($q);

if(!$order){
    echo "Order not found.";
    exit;
}

/* Fetch items */
$items_q = mysqli_query(
    $conn,
    "SELECT oi.quantity, oi.price, p.name 
     FROM order_items oi
     JOIN products p ON p.id = oi.product_id
     WHERE oi.order_id = '{$order['id']}'"
);

/* Build WhatsApp message */
$msg  = "🛒 New Order Received\n\n";
$msg .= "Order ID: {$order['order_code']}\n";
$msg .= "Payment: {$order['payment_method']}\n";
$msg .= "Total: ₹{$order['total_amount']}\n\n";
$msg .= "Delivery Address:\n{$order['address']}\n\n";
$msg .= "Items:\n";

while ($i = mysqli_fetch_assoc($items_q)) {
    $msg .= "- {$i['name']} × {$i['quantity']} (₹{$i['price']})\n";
}

$admin_phone = "917676547358";
$wa_link = "https://wa.me/$admin_phone?text=" . urlencode($msg);
?>

<!DOCTYPE html>
<html>
<head>
<title>Thank You | Chitrani Ghee</title>

<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">

</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="thankyou-wrapper">
<div class="thankyou-card">

<h1>Thank You 🎉</h1>

<p>
Your order 
<span class="order-number">
<?= htmlspecialchars($order['order_code']) ?>
</span> 
has been placed successfully.
</p>

<p>We’ll process it shortly.</p>

<a href="<?= $base ?>orders/my_orders.php" class="thankyou-btn">
View My Orders
</a>

</div>
</div>

<script>
setTimeout(function(){
window.open("<?= $wa_link ?>", "_blank");
},1000);
</script>

</body>
</html>