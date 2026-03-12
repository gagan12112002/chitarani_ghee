<?php
session_start();
include "../config/db.php";

$order_id = $_GET['order_id'] ?? 0;
if (!$order_id) {
    header("Location: ../index.php");
    exit;
}

/* Fetch order */
$order = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id")
);

/* Fetch order items */
$items = mysqli_query($conn, "
    SELECT 
        p.name AS product_name,
        oi.price,
        oi.quantity
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $order_id
");

/* Clear cart */
unset($_SESSION['cart']);
?>

<h2>Thank You for Your Order!</h2>

<p><strong>Order ID:</strong> <?= $order['order_code'] ?></p>
<p><strong>Payment Method:</strong> Cash on Delivery</p>
<p><strong>Total:</strong> ₹<?= $order['total_amount'] ?></p>

<h3>Order Items</h3>
<ul>
<?php while ($row = mysqli_fetch_assoc($items)) { ?>
    <li>
        <?= $row['product_name'] ?> × <?= $row['quantity'] ?> — ₹<?= $row['price'] * $row['quantity'] ?>
    </li>
<?php } ?>
</ul>

<p>We will contact you shortly on WhatsApp.</p>
<a href="../index.php">Continue Shopping</a>
