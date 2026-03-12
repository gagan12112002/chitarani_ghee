<?php
include "auth_check.php";
include "../config/db.php";

/* Total Orders */
$totalOrders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders")
)['total'];

/* Total Revenue */
$totalRevenue = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(total_amount) AS revenue FROM orders WHERE order_status!='Cancelled'")
)['revenue'] ?? 0;

/* Pending Orders */
$pending = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE order_status='Pending'")
)['total'];

/* Low Stock Products */
$lowStockQuery = mysqli_query($conn,
    "SELECT * FROM products WHERE stock <= 5 AND stock > 0"
);
?>

<h2>Admin Dashboard</h2>

<div style="display:flex; gap:20px;">

<div style="background:#2f6b3c; color:#fff; padding:20px;">
    <h3>Total Orders</h3>
    <h1><?= $totalOrders ?></h1>
</div>

<div style="background:#444; color:#fff; padding:20px;">
    <h3>Total Revenue</h3>
    <h1>₹<?= $totalRevenue ?></h1>
</div>

<div style="background:#b8860b; color:#fff; padding:20px;">
    <h3>Pending Orders</h3>
    <h1><?= $pending ?></h1>
</div>

</div>

<!-- LOW STOCK ALERT -->
<?php if (mysqli_num_rows($lowStockQuery) > 0) { ?>
<div style="background:#fff3cd; padding:15px; margin-top:25px; border:1px solid #ffeeba;">
    <h3 style="color:#856404;">⚠ Low Stock Alert</h3>
    <ul>
        <?php while ($p = mysqli_fetch_assoc($lowStockQuery)) { ?>
            <li>
                <?= $p['name']; ?> — Only <?= $p['stock']; ?> left
            </li>
        <?php } ?>
    </ul>
</div>
<?php } ?>

<br>
<a href="manage_products.php">Manage Products</a> |
<a href="orders.php">View Orders</a> |
<a href="logout.php">Logout</a>
