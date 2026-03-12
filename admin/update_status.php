<?php
include "auth_check.php";
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $order_id = (int) $_POST['order_id'];
    $new_status = $_POST['status'];

    /* Get current order */
    $orderRes = mysqli_query($conn,
        "SELECT order_status FROM orders WHERE id='$order_id'"
    );

    $order = mysqli_fetch_assoc($orderRes);

    /* If changing to Cancelled */
    if ($new_status == 'Cancelled' && $order['order_status'] != 'Cancelled') {

        /* Get order items */
        $items = mysqli_query($conn,
            "SELECT product_id, quantity FROM order_items WHERE order_id='$order_id'"
        );

        while ($item = mysqli_fetch_assoc($items)) {

            /* Return stock */
            mysqli_query($conn,
                "UPDATE products 
                 SET stock = stock + {$item['quantity']},
                     status = 1
                 WHERE id = {$item['product_id']}"
            );
        }
    }

    /* Update order status */
    mysqli_query($conn,
        "UPDATE orders SET order_status='$new_status' WHERE id='$order_id'"
    );
}

header("Location: orders.php");
exit;
