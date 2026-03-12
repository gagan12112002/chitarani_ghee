<?php
require_once __DIR__ . "/../config/error.php";

session_start();

/* Safety check */
if (!isset($_GET['id'])) {
    header("Location: view_cart.php");
    exit;
}

$id = $_GET['id'];

/* Remove item if exists */
if (isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

/* If cart becomes empty, optionally unset it */
if (empty($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}

/* Redirect back to cart */
header("Location: view_cart.php");
exit;
