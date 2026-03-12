<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";

/* User must be logged in */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Fetch user orders */
$q = mysqli_query(
    $conn,
    "SELECT * FROM orders 
     WHERE user_id = '$user_id'
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders | Chitrani Ghee</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="orders-wrapper">

    <h2>My Orders</h2>

    <?php if (mysqli_num_rows($q) == 0) { ?>
        <p>You have not placed any orders yet.</p>
    <?php } else { ?>

        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($row = mysqli_fetch_assoc($q)) { ?>
                <tr>
                    <td><?= $row['order_code'] ?></td>
                    <td><?= date("d M Y", strtotime($row['created_at'])) ?></td>
                    <td>₹<?= number_format($row['total_amount'], 2) ?></td>
                    <td><?= strtoupper($row['payment_method']) ?></td>
                    <td class="status"><?= ucfirst($row['order_status']) ?></td>
                    <td>
                        <a href="view_order.php?id=<?= $row['id'] ?>" class="view-btn">
                            View
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php } ?>

</div>

</body>
</html>
