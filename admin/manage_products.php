<?php
include "auth_check.php";
include "../config/db.php";

/* Update stock if submitted */
if (isset($_POST['update_stock'])) {

    $pid = (int) $_POST['product_id'];
    $stock = (int) $_POST['stock'];

    // If stock is 0 → disable
    if ($stock <= 0) {
        mysqli_query($conn,
            "UPDATE products SET stock=0, status=0 WHERE id='$pid'"
        );
    } 
    // If stock more than 0 → enable
    else {
        mysqli_query($conn,
            "UPDATE products SET stock='$stock', status=1 WHERE id='$pid'"
        );
    }
}


/* Fetch products */
$q = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<h2>Manage Products</h2>

<a href="add_product.php">➕ Add Product</a>

<table border="1" cellpadding="10" cellspacing="0" style="margin-top:15px;">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Status</th>
    <th>Update Stock</th>
</tr>

<?php while ($p = mysqli_fetch_assoc($q)) { ?>
<tr>
    <td><?= $p['id']; ?></td>
    <td><?= $p['name']; ?></td>
    <td>₹<?= $p['price']; ?></td>
    <td><?= $p['stock']; ?></td>
    <td>
        <?= $p['status'] ? 
            '<span style="color:green;">Active</span>' : 
            '<span style="color:red;">Disabled</span>'; ?>
    </td>

    <td>
        <form method="POST">
            <input type="hidden" name="product_id" value="<?= $p['id']; ?>">
            <input type="number" name="stock" value="<?= $p['stock']; ?>" min="0" required>
            <button type="submit" name="update_stock">Save</button>
        </form>
    </td>
</tr>
<?php } ?>
</table>
