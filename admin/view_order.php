<?php
include "auth_check.php";
include "../config/db.php";

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$id = (int) $_GET['id'];

/* Fetch order + user info (NO phone from users table) */
$orderResult = mysqli_query(
    $conn,
    "SELECT o.*, 
            u.name AS customer_name, 
            u.email
     FROM orders o
     JOIN users u ON u.id = o.user_id
     WHERE o.id = $id"
);

if (!$orderResult || mysqli_num_rows($orderResult) == 0) {
    echo "Order not found.";
    exit;
}

$order = mysqli_fetch_assoc($orderResult);

/* Fetch order items with product name */
$items = mysqli_query(
    $conn,
    "SELECT 
        oi.quantity,
        oi.price,
        p.name AS product_name
     FROM order_items oi
     JOIN products p ON p.id = oi.product_id
     WHERE oi.order_id = $id"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - View Order</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; }
        .container {
            max-width:1000px;
            margin:40px auto;
            background:#fff;
            padding:25px;
            box-shadow:0 0 10px #ccc;
        }
        h2 { color:#2f6b3c; }
        table { width:100%; border-collapse: collapse; margin-top:15px; }
        th, td { border:1px solid #ddd; padding:10px; text-align:center; }
        th { background:#2f6b3c; color:#fff; }
        .total { font-weight:bold; font-size:18px; text-align:right; margin-top:10px; }
        .badge {
            background:#2f6b3c;
            color:#fff;
            padding:5px 10px;
            border-radius:4px;
            font-size:12px;
        }
        .btn {
            display:inline-block;
            padding:8px 12px;
            background:#2f6b3c;
            color:#fff;
            text-decoration:none;
            border-radius:4px;
            margin-top:10px;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Order: <?= $order['order_code']; ?></h2>

<p><b>Customer:</b> <?= $order['customer_name']; ?></p>
<p><b>Email:</b> <?= $order['email']; ?></p>

<!-- PHONE FROM ORDERS TABLE -->
<p><b>Phone:</b> <?= !empty($order['phone']) ? $order['phone'] : 'Not Provided'; ?></p>

<p><b>Payment Method:</b> <?= strtoupper($order['payment_method']); ?></p>

<p><b>Order Status:</b> 
    <span class="badge"><?= $order['order_status']; ?></span>
</p>

<p><b>Total Amount:</b> ₹<?= $order['total_amount']; ?></p>
<p><b>Order Date:</b> <?= date("d M Y H:i", strtotime($order['created_at'])); ?></p>
<p><b>Delivery Address:</b><br><?= nl2br($order['address']); ?></p>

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
while ($i = mysqli_fetch_assoc($items)) {
    $sub = $i['price'] * $i['quantity'];
    $grand += $sub;
?>
<tr>
    <td><?= $i['product_name']; ?></td>
    <td>₹<?= $i['price']; ?></td>
    <td><?= $i['quantity']; ?></td>
    <td>₹<?= $sub; ?></td>
</tr>
<?php } ?>
</table>

<div class="total">
Grand Total: ₹<?= $grand; ?>
</div>

<br>

<a class="btn" href="../invoice/generate_invoice.php?order_id=<?= $order['id']; ?>">
Download Invoice
</a>

<br><br>
<a href="orders.php">← Back to Orders</a>

</div>

</body>
</html>
