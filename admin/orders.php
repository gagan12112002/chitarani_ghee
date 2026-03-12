<?php
include "auth_check.php";
include "../config/db.php";

$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

$where = "WHERE 1=1";

if ($search) {
    $where .= " AND order_code LIKE '%$search%'";
}

if ($status_filter) {
    $where .= " AND order_status = '$status_filter'";
}

$q = mysqli_query($conn, "
    SELECT * FROM orders
    $where
    ORDER BY id DESC
");
?>

<h2>All Orders</h2>

<form method="GET" style="margin-bottom:15px;">
    <input type="text" name="search" placeholder="Search Order ID"
           value="<?= htmlspecialchars($search) ?>">

    <select name="status">
        <option value="">All Status</option>
        <?php
        $statuses = ['Pending','Processing','Shipped','Delivered','Cancelled'];
        foreach ($statuses as $s) {
            $sel = ($status_filter == $s) ? 'selected' : '';
            echo "<option $sel>$s</option>";
        }
        ?>
    </select>

    <button type="submit">Filter</button>
</form>

<table border="1" cellpadding="10" cellspacing="0">
<tr>
    <th>Order ID</th>
    <th>User ID</th>
    <th>Total</th>
    <th>Payment</th>
    <th>Status</th>
    <th>Details</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($q)) { ?>
<tr>
    <td><?= $row['order_code'] ?></td>
    <td><?= $row['user_id'] ?></td>
    <td>₹<?= $row['total_amount'] ?></td>
    <td><?= strtoupper($row['payment_method']) ?></td>
    <td><?= $row['order_status'] ?></td>

    <td>
        <a href="view_order.php?id=<?= $row['id'] ?>">View</a>
    </td>

    <td>
        <form method="POST" action="update_status.php">
            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
            <select name="status">
                <?php
                foreach ($statuses as $s) {
                    $sel = ($row['order_status'] == $s) ? 'selected' : '';
                    echo "<option $sel>$s</option>";
                }
                ?>
            </select>
            <button type="submit">Update</button>
        </form>
    </td>
</tr>
<?php } ?>
</table>
