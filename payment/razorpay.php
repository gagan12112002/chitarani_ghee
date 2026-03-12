<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/razorpay.php";

if (!isset($_SESSION['razorpay_order'])) {
    header("Location: ../index.php");
    exit;
}

$order  = $_SESSION['razorpay_order'];
$amount = (int)($order['amount'] * 100);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pay Now</title>
    <meta charset="utf-8">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>

<script>
var options = {
    key: "<?= RAZORPAY_KEY_ID ?>",
    amount: <?= $amount ?>,
    currency: "INR",
    name: "Chitrani Ghee",
    description: "Order <?= $order['order_code'] ?>",
    order_id: "<?= $order['razorpay_order_id'] ?>",

    handler: function (response) {


        var form = document.createElement("form");
        form.method = "POST";
        form.action = "verify_payment.php";

        var fields = {
            razorpay_payment_id: response.razorpay_payment_id,
            razorpay_order_id: response.razorpay_order_id,
            razorpay_signature: response.razorpay_signature
        };

        for (var key in fields) {
            var input = document.createElement("input");
            input.type = "hidden";
            input.name = key;
            input.value = fields[key];
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    },

    modal: {
        ondismiss: function(){
            window.location.href = "../checkout/checkout.php";
        }
    },

    prefill: {
        name: "<?= htmlspecialchars($order['name']) ?>",
        contact: "<?= htmlspecialchars($order['phone']) ?>"
    },

    theme: {
        color: "#2f6b3c"
    }
};

var rzp = new Razorpay(options);
rzp.open();
</script>

</body>
</html>
