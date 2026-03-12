<?php
session_start();
include "../config/db.php";

$id = $_POST['id'];

unset($_SESSION['cart'][$id]);

$total = 0;
foreach($_SESSION['cart'] as $pid=>$q){
    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT price FROM products WHERE id='$pid'"));
    $total += $p['price'] * $q;
}

echo json_encode(["total"=>$total]);
