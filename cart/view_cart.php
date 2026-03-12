<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart - Chitrani Ghee</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include "../includes/header.php"; ?>

<div class="cart-container">

<?php
/* ===== STOCK ERROR MESSAGE ===== */
if(isset($_GET['error'])){
    echo "<p style='color:red;font-weight:bold;margin-bottom:15px;'>
    Some items are out of stock. Please update your cart.
    </p>";
}

/* ================= EMPTY CART ================= */
if (empty($_SESSION['cart'])) {
?>
    <div class="cart-empty">
        <h2>Your Cart is Empty 🛒</h2>
        <p>Looks like you haven’t added anything yet.</p>
        <a href="../index.php#products" class="checkout-btn">
            Continue Shopping
        </a>
    </div>
<?php
    exit;
}

/* ================= CART ITEMS ================= */
$total = 0;
?>

<h2 class="cart-title">Your Cart</h2>

<?php
foreach ($_SESSION['cart'] as $pid => $qty) {

    $pid = (int)$pid;

    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$pid LIMIT 1");
    $product = mysqli_fetch_assoc($result);

    if (!$product) continue;

    $sub = $product['price'] * $qty;
    $total += $sub;
?>

<div class="cart-row" id="row-<?= $pid ?>">

    <div class="cart-product">
        <img src="../<?= $product['image']; ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        <div>
            <b><?= htmlspecialchars($product['name']) ?></b><br>
            ₹<?= $product['price'] ?>
        </div>
    </div>

    <div class="qty-box">
        <button class="qty-btn" onclick="updateQty(<?= $pid ?>,'decrease')">-</button>
        <span id="qty-<?= $pid ?>"><?= $qty ?></span>
        <button class="qty-btn" onclick="updateQty(<?= $pid ?>,'increase')">+</button>
    </div>

    <div class="cart-subtotal">
        ₹<span id="sub-<?= $pid ?>"><?= $sub ?></span><br>
        <span class="remove" onclick="removeItem(<?= $pid ?>)">Remove</span>
    </div>

</div>

<?php } ?>

<div class="total-box">
    <h3>Total: ₹<span id="cart-total"><?= $total ?></span></h3>

    <?php if(!isset($_SESSION['user_id'])){ ?>
        <button class="checkout-btn" onclick="openLoginModal()">
            Login to Checkout
        </button>
    <?php } else { ?>
        <a class="checkout-btn" href="../checkout/checkout.php">
            Proceed to Checkout
        </a>
    <?php } ?>
</div>

</div>

<script src="../assets/js/main.js"></script>

<script>
function updateQty(id, action) {

    fetch("update_cart.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id + "&action=" + action
    })
    .then(res => res.json())
    .then(data => {

        if(data.removed){
            document.getElementById("row-"+id).remove();
        } else {
            document.getElementById("qty-"+id).innerText = data.qty;
            document.getElementById("sub-"+id).innerText = data.subtotal;
        }

        document.getElementById("cart-total").innerText = data.total;
    });
}

function removeItem(id){
    fetch("remove_item_ajax.php", {
        method:"POST",
        headers:{ "Content-Type":"application/x-www-form-urlencoded" },
        body:"id="+id
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("row-"+id).remove();
        document.getElementById("cart-total").innerText = data.total;
    });
}
</script>

</body>
</html>