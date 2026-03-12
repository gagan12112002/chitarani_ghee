<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$total = 0;
$items = [];

foreach ($_SESSION['cart'] as $pid => $qty) {

    $p = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT * FROM products WHERE id='$pid'")
    );

    if(!$p) continue;

    $sub = $p['price'] * $qty;
    $total += $sub;

    $items[] = [
        "name" => $p['name'],
        "price" => $p['price'],
        "qty" => $qty,
        "sub" => $sub
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Checkout - Chitrani Ghee</title>

    <!-- ✅ Correct CSS Path -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<?php include "../includes/header.php"; ?>



<div class="checkout-wrapper">

    <div class="checkout-left">

        <h2>Shipping Address</h2>

        <?php
        /* ===== DUPLICATE ORDER TOKEN ===== */
        $_SESSION['order_token'] = bin2hex(random_bytes(32));
        ?>

        <form method="POST" action="place_order.php">

            <!-- Duplicate Order Protection -->
            <input type="hidden" name="order_token" value="<?= $_SESSION['order_token'] ?>">

            <input name="phone" required placeholder="Phone Number">

            <textarea name="address" required placeholder="Full Address"></textarea>

            <h2>Payment Method</h2>

            <div class="payment-box">
                <label>
                    <input type="radio" name="payment" value="razorpay" required>
                    Pay Online (UPI / Card / NetBanking)
                </label>
            </div>

            <div class="payment-box">
                <label>
                    <input type="radio" name="payment" value="cod">
                    Cash on Delivery
                </label>
            </div>

            <button class="place-btn">Place your order</button>

        </form>

    </div>

    <div class="checkout-right">

        <h3>Order Summary</h3>

        <?php foreach($items as $item){ ?>
            <div class="summary-item">
                <span><?= $item['name'] ?> × <?= $item['qty'] ?></span>
                <span>₹<?= $item['sub'] ?></span>
            </div>
        <?php } ?>

        <div class="total-box">
            Total: ₹<?= $total ?>
        </div>

    </div>

</div>

<script src="../assets/js/main.js"></script>

</body>
</html>
