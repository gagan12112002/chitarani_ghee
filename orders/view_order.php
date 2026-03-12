<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";

/* User must be logged in */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: my_orders.php");
    exit;
}

$order_id = (int) $_GET['id'];

/* Fetch order (security check) */
$orderResult = mysqli_query(
    $conn,
    "SELECT * FROM orders 
     WHERE id = '$order_id' AND user_id = '$user_id'"
);

if (!$orderResult || mysqli_num_rows($orderResult) === 0) {
    echo "<h3>Order not found or access denied.</h3>";
    exit;
}

$order = mysqli_fetch_assoc($orderResult);

/* Fetch items */
$itemsResult = mysqli_query(
    $conn,
    "SELECT 
        oi.quantity,
        oi.price,
        p.name AS product_name
     FROM order_items oi
     JOIN products p ON p.id = oi.product_id
     WHERE oi.order_id = '$order_id'"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Details | Chitrani Ghee</title>

<style>
body { font-family: Arial; background:#f7f7f7; }
.container {
    max-width:900px;
    margin:40px auto;
    background:#fff;
    padding:25px;
    box-shadow:0 0 10px #ddd;
}
h2 { color:#2f6b3c; }

.timeline {
    display:flex;
    justify-content:space-between;
    margin:25px 0;
}
.step {
    text-align:center;
    flex:1;
}
.circle {
    width:30px;
    height:30px;
    border-radius:50%;
    margin:0 auto 8px;
    line-height:30px;
    background:#ddd;
    color:#fff;
}
.active .circle {
    background:#2f6b3c;
}
.active span {
    font-weight:bold;
    color:#2f6b3c;
}

table {
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th, td {
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}
th { background:#2f6b3c; color:#fff; }

.total {
    text-align:right;
    font-size:18px;
    font-weight:bold;
    margin-top:15px;
}
.back {
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:#2f6b3c;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="container">

<h2>Order Details</h2>

<p><b>Order ID:</b> <?= $order['order_code'] ?></p>
<p><b>Order Date:</b> <?= date("d M Y", strtotime($order['created_at'])) ?></p>
<p><b>Payment Method:</b> <?= strtoupper($order['payment_method']) ?></p>

<?php if ($order['order_status'] == 'Cancelled') { ?>

<div style="background:#ffe5e5; padding:15px; border-left:5px solid red; margin:20px 0;">
    <strong>Order Cancelled</strong><br>
    This order has been cancelled.
</div>

<?php } else { ?>

<?php
$statusSteps = ['Pending','Processing','Shipped','Delivered'];
$currentStatus = $order['order_status'];
$completed = true;
?>

<div class="timeline">
<?php foreach ($statusSteps as $step) { ?>
    <div class="step <?= $completed ? 'active' : '' ?>">
        <div class="circle">✔</div>
        <span><?= $step ?></span>
    </div>
<?php 
    if ($step == $currentStatus) $completed = false;
} ?>
</div>

<?php
/* Delivery message */
echo "<div style='background:#f5f5f5;padding:12px;border-radius:6px;'>";

if ($currentStatus == 'Pending') {
    echo "Your order has been received and is awaiting confirmation.";
}
elseif ($currentStatus == 'Processing') {
    echo "Your order is being prepared for shipment.";
}
elseif ($currentStatus == 'Shipped') {
    echo "Your order has been shipped. Delivery expected within 3-5 working days.";
}
elseif ($currentStatus == 'Delivered') {
    echo "Your order has been successfully delivered. Thank you for shopping with us!";
}

echo "</div>";
?>

<?php } ?>

<p><b>Delivery Address:</b><br><?= nl2br($order['address']) ?></p>

<h3>Products</h3>

<table>
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>

<?php
$grand = 0;
while ($item = mysqli_fetch_assoc($itemsResult)) {
    $sub = $item['price'] * $item['quantity'];
    $grand += $sub;
?>
<tr>
<td><?= $item['product_name'] ?></td>
<td>₹<?= $item['price'] ?></td>
<td><?= $item['quantity'] ?></td>
<td>₹<?= $sub ?></td>
</tr>
<?php } ?>

</table>

<div class="total">
Grand Total: ₹<?= $grand ?>
</div>

<br>

<a href="../invoice/generate_invoice.php?order_id=<?= $order['id'] ?>"
   style="padding:10px 15px;background:#2f6b3c;color:#fff;text-decoration:none;border-radius:4px;">
Download Invoice (PDF)
</a>

<br><br>

<a class="back" href="my_orders.php">← Back to My Orders</a>

</div>

</body>
</html>
