<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . "/../config/db.php";
include __DIR__ . "/../config/base.php";

/* ================= CART COUNT ================= */
$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cartCount += $qty;
    }
}
?>

<header class="main-header">
    <div class="header-container">

        <!-- LOGO -->
        <div class="brand">
            <img src="<?= $BASE ?>assets/images/logo.png" alt="Chitrani Ghee">
            <span class="brand-name">Chitrani Ghee</span>
        </div>

        <!-- NAVIGATION -->
       <!-- MOBILE MENU BUTTON -->
<div class="menu-toggle" onclick="toggleMenu()">
    <i class="fas fa-bars"></i>
</div>

<nav class="nav-menu" id="navMenu">

    <a href="<?= $BASE ?>index.php#home">Home</a>
    <a href="<?= $BASE ?>index.php#products">Our Products</a>
    <a href="<?= $BASE ?>index.php#about">Our Process</a>
    <a href="<?= $BASE ?>index.php#support">Help & Support</a>

    <a href="<?= $BASE ?>cart/view_cart.php" style="position:relative;">
        Cart
        <span id="cart-count"
            style="
                position:absolute;
                top:-8px;
                right:-12px;
                background:red;
                color:#fff;
                border-radius:50%;
                padding:2px 6px;
                font-size:12px;
                <?= $cartCount == 0 ? 'display:none;' : '' ?>
            ">
            <?= $cartCount ?>
        </span>
    </a>

    <?php if (isset($_SESSION['user_id'])) { ?>
        <a href="<?= $BASE ?>orders/my_orders.php">My Orders</a>
        <a href="<?= $BASE ?>auth/logout.php">Logout</a>
    <?php } else { ?>
        <a href="#" onclick="openLoginModal()">Login</a>
    <?php } ?>

</nav>


    </div>
</header>



<!-- ================= LOGIN / REGISTER MODAL ================= -->

<div id="loginModal">

    <div>

        <span onclick="closeLoginModal()"
              style="position:absolute;top:15px;right:18px;cursor:pointer;font-size:18px;">
            ✖
        </span>

        <!-- LOGIN BOX -->
        <div id="loginBox">

            <h2>Sign In</h2>

            <form id="loginForm">

                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>

                <label style="font-size:13px;">
                    <input type="checkbox" name="remember" value="1">
                    Remember Me
                </label>

                <button type="submit">Login</button>
            </form>

            <div id="loginError" style="color:red;margin-top:10px;"></div>

            <p style="margin-top:15px;font-size:14px;">
                <a href="#" onclick="showForgot()">Forgot Password?</a>
            </p>

            <p style="margin-top:10px;font-size:14px;">
                New to Chitrani?
                <a href="#" onclick="showRegister()">Create your account</a>
            </p>
        </div>


        <!-- REGISTER BOX -->
        <div id="registerBox" style="display:none;">

            <h2>Create Account</h2>

            <form id="registerForm">

                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>

                <div id="strengthText" style="font-size:13px;"></div>

                <button type="submit">Create Account</button>
            </form>

            <div id="registerError" style="color:red;margin-top:10px;"></div>

            <p style="margin-top:15px;font-size:14px;">
                Already have an account?
                <a href="#" onclick="showLogin()">Sign In</a>
            </p>
        </div>


        <!-- FORGOT PASSWORD -->
        <div id="forgotBox" style="display:none;">

            <h2>Reset Password</h2>

            <input type="email" id="forgotEmail" placeholder="Enter your email">

            <button onclick="sendReset()">Send Reset Link</button>

            <div id="forgotMsg" style="margin-top:10px;"></div>

            <p style="margin-top:15px;font-size:14px;">
                <a href="#" onclick="showLogin()">Back to Login</a>
            </p>
        </div>

    </div>

</div>
