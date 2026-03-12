<?php
include "auth_check.php";
include "../config/db.php";

if (!isset($_GET['id'])) {
    header("Location: manage_products.php");
    exit;
}

$id = (int) $_GET['id'];

$product = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM products WHERE id='$id'")
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $status = $_POST['status'];

    mysqli_query($conn, "
        UPDATE products 
        SET price='$price',
            stock='$stock',
            status='$status'
        WHERE id='$id'
    ");

    header("Location: manage_products.php");
    exit;
}
?>

<h2>Edit Product</h2>

<form method="POST">
    <label>Price:</label><br>
    <input type="number" name="price" value="<?= $product['price']; ?>" required><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" value="<?= $product['stock']; ?>" required><br><br>

    <label>Status:</label><br>
    <select name="status">
        <option value="1" <?= $product['status'] ? 'selected' : '' ?>>Active</option>
        <option value="0" <?= !$product['status'] ? 'selected' : '' ?>>Disabled</option>
    </select><br><br>

    <button type="submit">Update Product</button>
</form>
