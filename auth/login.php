<?php
require_once __DIR__ . "/../config/error.php";

session_start();
include "../config/db.php";

/* Already logged in */
if (isset($_SESSION['user_id'])) {
    $return = $_GET['return'] ?? '../index.php';
    header("Location: $return");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($q);

    /* LOAD CART FROM DATABASE */
$cartRes = mysqli_query($conn,
    "SELECT product_id, quantity 
     FROM user_cart 
     WHERE user_id='{$user['id']}'"
);

$_SESSION['cart'] = [];

while ($c = mysqli_fetch_assoc($cartRes)) {
    $_SESSION['cart'][$c['product_id']] = $c['quantity'];
}


    if ($user && password_verify($pass, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        /* ==============================
           LOAD CART FROM DATABASE
        ================================= */
        $_SESSION['cart'] = [];

        $cartDB = mysqli_query($conn, "
            SELECT * FROM user_cart 
            WHERE user_id='{$user['id']}'
        ");

        while ($item = mysqli_fetch_assoc($cartDB)) {
            $_SESSION['cart'][$item['product_id']] = $item['quantity'];
        }

        /* Redirect */
        $return = $_POST['return'] ?? '../index.php';
        header("Location: $return");
        exit;

    } else {
        $error = "Invalid login";
    }
}
?>

<form method="POST">
    <h2>Login</h2>

    <?= isset($error) ? "<p style='color:red'>$error</p>" : '' ?>

    <input name="email" type="email" required placeholder="Email">
    <input name="password" type="password" required placeholder="Password">

    <input type="hidden" name="return" 
        value="<?= $_GET['return'] ?? '../index.php' ?>">

    <button>Login</button>
</form>

<p>
    New user?
    <a href="register.php?return=<?= urlencode($_GET['return'] ?? '../index.php') ?>">
        Create an account
    </a>
</p>
