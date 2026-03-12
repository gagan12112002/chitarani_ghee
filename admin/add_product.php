<?php
include "auth_check.php";
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'];
    $price = $_POST['price'];

    mysqli_query($conn, "
        INSERT INTO products (name, price, status)
        VALUES ('$name', '$price', 1)
    ");

    header("Location: manage_products.php");
    exit;
}
?>

<h2>Add Product</h2>

<form method="POST">
    <input name="name" placeholder="Product Name" required><br><br>
    <input name="price" placeholder="Price" required><br><br>
    <button>Add Product</button>
</form>

<a href="manage_products.php">← Back</a>
