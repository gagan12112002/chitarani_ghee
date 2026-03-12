function openLoginModal() {
    document.getElementById("loginModal").classList.add("active");
}

function closeLoginModal() {
    document.getElementById("loginModal").classList.remove("active");
}


document.addEventListener("DOMContentLoaded", function() {

    const loginForm = document.getElementById("loginForm");

    if (loginForm) {
        loginForm.addEventListener("submit", function(e) {

            e.preventDefault();

            let formData = new FormData(loginForm);

            fetch("../auth/login_ajax.php", {
                method: "POST",
                body: formData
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

});

function addToCart(id) {

    fetch("../cart/add_to_cart_ajax.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === "not_logged_in") {
            openLoginModal();
            return;
        }

        if (data.status === "success") {
            location.reload();
        }

    });
}


/* ================= POLICY MODAL ================= */

function openPolicyModal(file) {

    const modal = document.getElementById("policyModal");
    modal.classList.add("active");

    fetch("../policies/" + file)
        .then(res => res.text())
        .then(data => {
            document.getElementById("policyModalContent").innerHTML = data;
        });
}

function closePolicyModal() {
    document.getElementById("policyModal").classList.remove("active");
}


/* ================= REGISTER ================= */

document.addEventListener("DOMContentLoaded", function() {

    const registerForm = document.getElementById("registerForm");

    if (registerForm) {

        registerForm.addEventListener("submit", function(e) {

            e.preventDefault();

            let formData = new FormData(registerForm);

            fetch("../auth/register_ajax.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {

                if(data.status === "success"){

                    alert("Registration successful. Please login.");

                    closeRegisterModal();
                    openLoginModal();

                } else {

                    document.getElementById("registerError").innerText = data.message;

                }

            });

        });

    }

});