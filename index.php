<?php
require_once __DIR__ . "/config/error.php";

include "config/db.php";
$products = mysqli_query($conn, "
    SELECT * FROM products 
    WHERE status = 1 AND stock > 0
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chitrani Ghee</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>



<!-- ================= ANNOUNCEMENT STRIP ================= -->
<div class="announcement-slider">
    <div class="announcement-track">
        <span>Taste of tradition, delivered fresh</span>
        <span>From farm to kitchen: pure, slow-crafted ghee</span>
        <span>Free shipping on orders above ₹500</span>

        <!-- repeat -->
        <span>Taste of tradition, delivered fresh</span>
        <span>From farm to kitchen: pure, slow-crafted ghee</span>
        <span>Free shipping on orders above ₹500</span>
    </div>
</div>

<!-- HOME ANCHOR -->
<div id="home"></div>

<!-- ================= HEADER ================= -->
<?php include "includes/header.php"; ?>


<!-- ================= HERO BANNER ================= -->
<section class="hero-banner">
    <div class="banner-slider">

        <div class="banner-track">

            <div class="banner-slide">
                <img src="assets/images/banners/banner1.png" alt="">
            </div>

            <div class="banner-slide">
                <img src="assets/images/banners/banner2.png" alt="">
            </div>

            <div class="banner-slide">
                <img src="assets/images/banners/banner3.png" alt="">
            </div>

        </div>

        <!-- DOTS -->
        <div class="banner-dots"></div>

        <button class="banner-btn prev">&#10094;</button>
        <button class="banner-btn next">&#10095;</button>

    </div>
</section>


<!-- ================= PRODUCTS ================= -->
<section class="section" id="products">
    <h2 class="section-title">Our Golden Treasures</h2>

    <div class="product-grid">
<?php while($row = mysqli_fetch_assoc($products)) { ?>
    <div class="product-box">

        <?php if($row['discount_percent'] > 0) { ?>
            <span class="offer-badge">
                <?= $row['discount_percent']; ?>% OFF
            </span>
        <?php } ?>

        <img src="<?= $row['image']; ?>" alt="<?= $row['name']; ?>">

        <h3><?= $row['name']; ?></h3>
        <p class="variant"><?= $row['variant']; ?></p>

        <div class="rating">
            ⭐ <?= $row['rating']; ?> · <?= $row['rating_count']; ?>
        </div>

        <div class="price">
            <span class="current">₹<?= $row['price']; ?></span>

            <?php if($row['original_price'] > $row['price']) { ?>
                <span class="old">₹<?= $row['original_price']; ?></span>
                <span class="save">
                    Save ₹<?= ($row['original_price'] - $row['price']); ?>
                </span>
            <?php } ?>
        </div>

        <p class="desc"><?= $row['description']; ?></p>

        <?php if ($row['stock'] > 0) { ?>

    <div class="product-buttons">


        <!-- ADD TO CART (AJAX) -->
        <button class="add-btn"
            onclick="addToCart(<?= $row['id'] ?>)">
            Add to Cart
        </button>

        <!-- BUY NOW (DIRECT REDIRECT) -->
        <button class="buy-btn"
            onclick="buyNow(<?= $row['id'] ?>)">
            Buy Now
        </button>

    </div>

    <?php if ($row['stock'] <= 5) { ?>
        <p class="stock-low">

            ⚠ Only <?= $row['stock'] ?> left!
        </p>
    <?php } else { ?>
        <p style="color:green; font-size:14px;">
            ✔ In Stock
        </p>
    <?php } ?>

<?php } else { ?>

    <button disabled style="background:#ccc; padding:8px 12px;">
        Out of Stock
    </button>

<?php } ?>


    </div>
<?php } ?>
</div>

</section>

<!-- ================= OUR PROCESS ================= -->
<section class="process-section" id="about">
  <h2 class="section-title">Our Process</h2>

  <div class="process-item">
    <div class="process-img">
      <img src="assets/images/process/process1.png">
      <span class="step">01</span>
    </div>
    <div class="process-content">
      <h3>Milking with Care</h3>
      <p>A2 desi cows are hand-milked, respecting Ayurvedic traditions for purity and authenticity.</p>
    </div>
  </div>

  <div class="process-item reverse">
    <div class="process-img">
      <img src="assets/images/process/process2.png">
      <span class="step">02</span>
    </div>
    <div class="process-content">
      <h3>Preparing Curd</h3>
      <p>Warm milk is cultured overnight in clay pots to form probiotic-rich curd.</p>
    </div>
  </div>

  <div class="process-item">
    <div class="process-img">
      <img src="assets/images/process/process3.png">
      <span class="step">03</span>
    </div>
    <div class="process-content">
      <h3>Traditionally Wood Churned</h3>
      <p>Curd is churned using a wooden bilona to gently extract makkhan.</p>
    </div>
  </div>

  <div class="process-item reverse">
    <div class="process-img">
      <img src="assets/images/process/process4.png">
      <span class="step">04</span>
    </div>
    <div class="process-content">
      <h3>Slow Cooking</h3>
      <p>Makkhan is slow-cooked to develop nutty aroma and grainy texture.</p>
    </div>
  </div>

  <div class="process-item">
    <div class="process-img">
      <img src="assets/images/process/process5.png">
      <span class="step">05</span>
    </div>
    <div class="process-content">
      <h3>Filter & Pack Fresh</h3>
      <p>Golden ghee is filtered and sealed to lock freshness and goodness.</p>
    </div>
  </div>
</section>




<!-- ================= AVAILABLE ON ================= -->
<section class="available-section">
    <h2 class="section-title">Available On</h2>

    <div class="platform-slider">
        <div class="platform-track">
            <!-- ORIGINAL SET -->
            <img src="assets/images/platforms/amazon.png">
            <img src="assets/images/platforms/flipkart.png">
            <img src="assets/images/platforms/bigbasket.png">
            <img src="assets/images/platforms/jiomart.png">
            <img src="assets/images/platforms/zepto.png">
            <img src="assets/images/platforms/blinkit.png">

            <!-- DUPLICATE SET (IMPORTANT for continuous scroll) -->
            <img src="assets/images/platforms/amazon.png">
            <img src="assets/images/platforms/flipkart.png">
            <img src="assets/images/platforms/bigbasket.png">
            <img src="assets/images/platforms/jiomart.png">
            <img src="assets/images/platforms/zepto.png">
            <img src="assets/images/platforms/blinkit.png">
        </div>
    </div>
</section>


<!-- ================= OUR STORY ================= -->
<section class="story-section">

    <h2 class="section-title">Our Story</h2>

    <div class="story-container">

        <!-- Left Logo Card -->
        <div class="story-logo">
            <div class="logo-card">
                <img src="assets/images/logo/logo.png" alt="Chit Arani Logo">
            </div>
        </div>

        <!-- Right Content -->
        <div class="story-text">
            <h3 class="story-main-title">
                Rooted in Tradition, Crafted with Love
            </h3>

            <p>
                At Chitrani Ghee, we bring back the warmth and purity of home kitchens. Our mission is to revive the timeless art of bilona ghee—slow, careful, and honest.

We partner with local farmers who practice ethical, sustainable dairy. Every jar reflects small-batch care—from first drop of milk to the final golden spoonful.
            </p>
        </div>

    </div>
</section>



<!-- ================= SUPPORT ================= -->
<section id="support" class="help-section">
    <h2 class="section-title">Help & Support</h2>

    <div class="help-container">

        <!-- LEFT -->
        <div class="help-left">
            <h3>Get in Touch</h3>
            <p>Have a question? We’re here to help.</p>

            <div class="contact-item">
                <i class="fab fa-whatsapp"></i>
                <span>Chat with us on WhatsApp</span>
            </div>

            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <span>info@chitrani@gmail.com</span>
            </div>

            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <span>+91 76765 47358</span>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="help-right">
            <h3>Request a Call Back</h3>

            <form id="callbackForm">
                <label>Name</label>
                <input type="text" id="name" required>

                <label>Phone Number</label>
                <input type="tel" id="phone" required>

                <button type="submit">Request Call</button>
            </form>
        </div>

    </div>
</section>



<!-- ================= customer ================= -->
<section class="testimonial-section">
  <h2 class="section-title">What Our Customers Say</h2>

  <div class="testimonial-grid">
    <div class="testimonial-card">
      “Chitrani Ghee reminds me of my grandmother’s cooking — pure aroma and texture.”
      <span>— Anjali Rao, Bangalore</span>
    </div>

    <div class="testimonial-card">
      “Perfect for kids’ meals — light on stomach, great taste.”
      <span>— Ramesh Kumar, Mysore</span>
    </div>

    <div class="testimonial-card">
      “Finally a ghee that tastes like homemade. Superb quality!”
      <span>— Priya Menon, Hyderabad</span>
    </div>
  </div>
</section>


<!-- ================= FAQ ================= -->
<section class="faq-section">
  <h2 class="section-title">Frequently Asked Questions</h2>

  <details>
    <summary>What is A2 ghee and why choose it?</summary>
    <p>A2 ghee is made from milk containing A2 beta-casein protein.</p>
  </details>

  <details>
    <summary>What does “bilona” mean?</summary>
    <p>Traditional slow churning using a wooden bilona.</p>
  </details>

  <details>
    <summary>Is buffalo ghee a good option?</summary>
    <p>Buffalo ghee is creamier and robust.</p>
  </details>

  <details>
    <summary>Do you add preservatives or colors?</summary>
    <p>No. Chitrani Ghee is free from artificial additives.</p>
  </details>

  <details>
    <summary>How can I trust the quality?</summary>
    <p>We follow transparent sourcing and batch-level checks.</p>
  </details>
</section>


<!-- ================= FOOTER ================= -->
<footer class="main-footer">
    <div class="footer-container">

        <!-- LEFT SECTION -->
        <div>
            <h4>Chitrani Foods</h4>
            <p>No.138, jora Rajputo ka was, Bhagli</p>
            <p>Sindhian, Jalor, Rajasthan – 343001</p>
            <p><b>GSTIN:</b> 08CXBPK6435R1ZT</p>
            <p><b>FSSAI:</b> 12225029000168</p>
            <p><b>Email:</b> info@chitrani@gmail.com</p>
        </div>

        <!-- NAVIGATION -->
        <div>
            <h4>Navigation</h4>
            <p><a href="index.php#home">Home</a></p>
            <p><a href="index.php#products">Our Products</a></p>
            <p><a href="index.php#about">Our Process</a></p>
            <p><a href="index.php#support">Help & Support</a></p>
            <!-- <p><a href="index.php#testimonials">Testimonials</a></p> -->
            <!-- <p><a href="index.php#faq">FAQs</a></p> -->
        </div>

        <!-- POLICIES -->
        <div>
            <h4>Policies</h4>
            <p><a href="#" onclick="openPolicyModal('privacy_policy.php')">Privacy Policy</a></p>
<p><a href="#" onclick="openPolicyModal('refund_policy.php')">Return & Refund Policy</a></p>
<p><a href="#" onclick="openPolicyModal('shipping_policy.php')">Shipping & Delivery Policy</a></p>
<p><a href="#" onclick="openPolicyModal('terms.php')">Terms & Conditions</a></p>

        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2025 K Y MARKETING. All Rights Reserved.</p>
    </div>
</footer>



<script src="assets/js/slider.js"></script>
<script src="assets/js/whatsapp.js"></script>
<script src="assets/js/main.js"></script>

<script>

function addToCart(id) {

    fetch("cart/add_to_cart_ajax.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + id
    })
    .then(res => res.json())
    .then(data => {

       if (data.status === "login") {
    openLoginModal();
    return;
}


        if (data.status === "success") {

            // Update cart badge
            let badge = document.getElementById("cart-count");
            if (badge) {
                badge.innerText = data.count;
                badge.style.display = "inline-block";
            }

            showCartPopup("✅ Added to cart");

        } else {
            alert(data.message);
        }

    });
}


function buyNow(id) {

    fetch("cart/add_to_cart_ajax.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + id
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === "login") {
            openLoginModal();
            return;
        }

        if (data.status === "success") {
            window.location.href = "cart/view_cart.php";
        }

    });
}


function showForgot(){
    document.getElementById("loginBox").style.display="none";
    document.getElementById("forgotBox").style.display="block";
}


function sendReset(){

    let email = document.getElementById("forgotEmail").value;

    fetch("auth/forgot_ajax.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"email="+email
    })
    .then(res=>res.json())
    .then(data=>{
        document.getElementById("forgotMsg").innerText = data.message;
    });
}



function showCartPopup(message) {

    let popup = document.createElement("div");
    popup.innerHTML = message;

    popup.style.position = "fixed";
    popup.style.top = "20px";
    popup.style.right = "20px";
    popup.style.background = "#2f6b3c";
    popup.style.color = "#fff";
    popup.style.padding = "10px 15px";
    popup.style.borderRadius = "5px";
    popup.style.zIndex = "9999";
    popup.style.boxShadow = "0 5px 15px rgba(0,0,0,0.2)";

    document.body.appendChild(popup);

    setTimeout(() => {
        popup.remove();
    }, 2000);
}



function showRegister() {
    document.getElementById("loginBox").style.display = "none";
    document.getElementById("registerBox").style.display = "block";
}

function showLogin() {
    document.getElementById("registerBox").style.display = "none";
    document.getElementById("loginBox").style.display = "block";
}

document.addEventListener("DOMContentLoaded", function () {

    /* LOGIN */
    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            e.preventDefault();

            fetch("auth/login_ajax.php", {
                method: "POST",
                body: new FormData(loginForm)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    location.reload();
                } else {
                    document.getElementById("loginError").innerText = data.message;
                }
            });
        });
    }

    /* REGISTER */
    const registerForm = document.getElementById("registerForm");
    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            e.preventDefault();

            fetch("auth/register_ajax.php", {
                method: "POST",
                body: new FormData(registerForm)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    location.reload();
                } else {
                    document.getElementById("registerError").innerText = data.message;
                }
            });
        });
    }

});

document.addEventListener("input", function(e){

    if(e.target.name === "password"){

        let val = e.target.value;
        let strength = 0;

        if(val.length >= 8) strength++;
        if(/[A-Z]/.test(val)) strength++;
        if(/[0-9]/.test(val)) strength++;
        if(/[^A-Za-z0-9]/.test(val)) strength++;

        let text = ["Weak","Medium","Strong","Very Strong"];
        let colors = ["red","orange","green","darkgreen"];

        if(strength > 0){
            document.getElementById("strengthText").innerText = text[strength-1];
            document.getElementById("strengthText").style.color = colors[strength-1];
        } else {
            document.getElementById("strengthText").innerText = "";
        }
    }
});

function toggleMenu() {
    document.getElementById("navMenu").classList.toggle("active");
}

</script>


<!-- ================= POLICY MODAL ================= -->
<div id="policyModal">
    <div class="policy-modal-box">

        <span class="policy-close" onclick="closePolicyModal()">✖</span>

        <div id="policyModalContent">
            <!-- Policy content loads here -->
        </div>

    </div>
</div>


</body>
</html>
