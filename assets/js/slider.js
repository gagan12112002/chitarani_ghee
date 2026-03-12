console.log("Slider JS Loaded");

document.addEventListener("DOMContentLoaded", function () {

    /* ===================================================== */
    /* ================= BANNER SLIDER ===================== */
    /* ===================================================== */

    const track = document.querySelector('.banner-track');
    const slides = document.querySelectorAll('.banner-slide');
    const nextBtn = document.querySelector('.banner-btn.next');
    const prevBtn = document.querySelector('.banner-btn.prev');
    const dotsContainer = document.querySelector('.banner-dots');

    if (!track || slides.length === 0) {
        console.log("Slider elements not found");
        return;
    }

    let index = 0;

    /* ===== CREATE DOTS ===== */
    if (dotsContainer) {
        slides.forEach((_, i) => {
            const dot = document.createElement('span');

            if (i === 0) {
                dot.classList.add('active');
            }

            dot.addEventListener('click', function () {
                index = i;
                updateBanner();
            });

            dotsContainer.appendChild(dot);
        });
    }

    const dots = document.querySelectorAll('.banner-dots span');

    function updateBanner() {
        track.style.transform = `translateX(-${index * 100}%)`;

        if (dots.length > 0) {
            dots.forEach(dot => dot.classList.remove('active'));
            dots[index].classList.add('active');
        }
    }

    /* ===== NEXT BUTTON ===== */
    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            index = (index + 1) % slides.length;
            updateBanner();
        });
    }

    /* ===== PREV BUTTON ===== */
    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            index = (index - 1 + slides.length) % slides.length;
            updateBanner();
        });
    }

    /* ===== AUTO SLIDE ===== */
    setInterval(function () {
        index = (index + 1) % slides.length;
        updateBanner();
    }, 5000);


    /* ===================================================== */
    /* ================= FAQ SECTION ======================= */
    /* ===================================================== */

    document.querySelectorAll('.faq-question').forEach(function(btn) {
        btn.addEventListener('click', function () {
            const ans = btn.nextElementSibling;
            ans.style.display =
                ans.style.display === 'block' ? 'none' : 'block';
        });
    });


    /* ===================================================== */
    /* ================= CALLBACK FORM ===================== */
    /* ===================================================== */

    const callbackForm = document.getElementById("callbackForm");

    if (callbackForm) {
        callbackForm.addEventListener("submit", function(e) {
            e.preventDefault();

            const name = document.getElementById("name").value;
            const phone = document.getElementById("phone").value;

            const message = `Hello Chitrani Ghee 👋%0A
Name: ${name}%0A
Phone: ${phone}%0A
Please call me back.`;

            const whatsappNumber = "917676547358";
            const url = `https://wa.me/${whatsappNumber}?text=${message}`;

            window.open(url, "_blank");
        });
    }

});
