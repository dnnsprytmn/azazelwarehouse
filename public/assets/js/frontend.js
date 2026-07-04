/**
 * frontend.js — AzazeL Warehouse Custom Frontend JS
 * Vanilla JS, no jQuery dependency.
 * Complements the inline scripts in layouts/app.blade.php
 */
(function () {
    "use strict";

    /* =============================================
       1. PRELOADER — hide after window load
       ============================================= */
    function initPreloader() {
        const preloader = document.getElementById("js-preloader");
        if (!preloader) return;
        window.addEventListener("load", function () {
            preloader.classList.add("preloader-deactivate");
            // Remove from DOM after transition ends to free memory
            preloader.addEventListener(
                "transitionend",
                function () {
                    preloader.remove();
                },
                { once: true },
            );
            // Fallback in case transitionend doesn't fire
            setTimeout(function () {
                if (preloader.parentNode) preloader.remove();
            }, 1500);
        });
    }

    /* =============================================
       2. STICKY HEADER — handled in app.blade.php, skip
       ============================================= */

    /* =============================================
       3. MENU MOBILE TOGGLE
       ============================================= */
    function initMobileMenu() {
        const trigger = document.querySelector(".menu-trigger");
        const nav = document.querySelector(".main-nav .nav");
        if (!trigger || !nav) return;

        trigger.addEventListener("click", function () {
            const expanded = trigger.getAttribute("aria-expanded") === "true";
            trigger.setAttribute("aria-expanded", String(!expanded));
            nav.classList.toggle("nav--open");
            trigger.classList.toggle("is-open");
        });

        // Close menu when a nav link is clicked
        nav.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                nav.classList.remove("nav--open");
                trigger.setAttribute("aria-expanded", "false");
                trigger.classList.remove("is-open");
            });
        });

        // Close menu on outside click
        document.addEventListener("click", function (e) {
            if (!trigger.contains(e.target) && !nav.contains(e.target)) {
                nav.classList.remove("nav--open");
                trigger.setAttribute("aria-expanded", "false");
                trigger.classList.remove("is-open");
            }
        });
    }

    /* =============================================
       4. CART BADGE — handled in app.blade.php, skip
       ============================================= */

    /* =============================================
       5. TOAST SYSTEM — handled in app.blade.php, skip
       ============================================= */

    /* =============================================
       6. PAYMENT METHOD SELECTION (checkout)
       ============================================= */
    function initPaymentMethodSelection() {
        const methods = document.querySelectorAll(".payment-method");
        if (!methods.length) return;

        methods.forEach(function (method) {
            method.addEventListener("click", function () {
                methods.forEach(function (m) {
                    m.classList.remove("active");
                });
                method.classList.add("active");
                const radio = method.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
            });
        });
    }

    /* =============================================
       7. FORM SUBMIT GUARD (checkout)
          Disable submit button on submit to prevent
          double submissions; show loading state.
       ============================================= */
    function initCheckoutSubmitGuard() {
        const form = document.getElementById("checkoutForm");
        const submitBtn = document.getElementById("submitBtn");
        if (!form || !submitBtn) return;

        form.addEventListener("submit", function (e) {
            // Basic required-field check
            const requiredIds = [
                "customer_name",
                "customer_email",
                "customer_phone",
                "shipping_address",
                "shipping_city",
                "shipping_postal_code",
            ];
            const hasEmpty = requiredIds.some(function (id) {
                const el = document.getElementById(id);
                return el && !el.value.trim();
            });

            if (hasEmpty) {
                e.preventDefault();
                if (typeof Toast !== "undefined") {
                    Toast.error(
                        "⚠️ Periksa Form",
                        "Mohon isi semua field yang wajib diisi.",
                    );
                }
                return;
            }

            // Guard: disable button & show spinner
            submitBtn.disabled = true;
            submitBtn.innerHTML =
                '<i class="fa fa-spinner fa-spin me-2" aria-hidden="true"></i> Processing...';
        });
    }

    /* =============================================
       8. REMOVE CART MODAL
       ============================================= */
    function initRemoveCartModal() {
        // showRemoveModal / closeRemoveModal / confirmRemove are exposed to global
        // scope so inline onclick attributes in cart.blade.php continue to work.
        var _removeItemId = null;

        window.showRemoveModal = function (id, name) {
            _removeItemId = id;
            var nameEl = document.getElementById("modalProductName");
            if (nameEl) nameEl.textContent = name;

            var modal = document.getElementById("removeModal");
            if (!modal) return;
            modal.classList.add("show");
            document.body.style.overflow = "hidden";

            var confirmBtn = document.getElementById("confirmRemoveBtn");
            if (confirmBtn) confirmBtn.focus();
        };

        window.closeRemoveModal = function () {
            var modal = document.getElementById("removeModal");
            if (modal) modal.classList.remove("show");
            document.body.style.overflow = "";
            _removeItemId = null;
        };

        window.confirmRemove = function () {
            if (_removeItemId !== null) {
                window.location.href = "/remove-from-cart/" + _removeItemId;
            }
        };

        // Wire up confirm button (may not exist on non-cart pages)
        var confirmBtn = document.getElementById("confirmRemoveBtn");
        if (confirmBtn) {
            confirmBtn.addEventListener("click", function () {
                window.confirmRemove();
            });
        }

        // Close on backdrop click
        var modal = document.getElementById("removeModal");
        if (modal) {
            modal.addEventListener("click", function (e) {
                if (e.target === modal) window.closeRemoveModal();
            });
        }

        // Close on Escape key
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape") window.closeRemoveModal();
        });
    }

    /* =============================================
       9. STATS COUNTER ANIMATION (about page)
          Animates .stat-number elements from 0 to
          their data-count value when they enter
          the viewport.
       ============================================= */
    function initStatsCounter() {
        var counters = document.querySelectorAll(".stat-number[data-count]");
        if (!counters.length) return;

        var easeOut = function (t) {
            return 1 - Math.pow(1 - t, 3);
        };

        function animateCounter(el) {
            var target = parseFloat(el.getAttribute("data-count"));
            var isFloat = target % 1 !== 0;
            var duration = 1800; // ms
            var start = null;

            function step(timestamp) {
                if (!start) start = timestamp;
                var elapsed = timestamp - start;
                var progress = Math.min(elapsed / duration, 1);
                var current = easeOut(progress) * target;

                el.textContent = isFloat
                    ? current.toFixed(1)
                    : Math.floor(current).toLocaleString("id-ID");

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = isFloat
                        ? target.toFixed(1)
                        : target.toLocaleString("id-ID");
                }
            }
            requestAnimationFrame(step);
        }

        // Use IntersectionObserver if available, otherwise just animate
        if ("IntersectionObserver" in window) {
            var observer = new IntersectionObserver(
                function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.3 },
            );

            counters.forEach(function (el) {
                observer.observe(el);
            });
        } else {
            counters.forEach(animateCounter);
        }
    }

    /* =============================================
       10. SMOOTH SCROLL — for anchor links (#)
       ============================================= */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener("click", function (e) {
                var target = document.querySelector(this.getAttribute("href"));
                if (!target) return;
                e.preventDefault();
                var headerH = document.querySelector(".header-area")
                    ? document.querySelector(".header-area").offsetHeight
                    : 70;
                var top =
                    target.getBoundingClientRect().top +
                    window.scrollY -
                    headerH -
                    12;
                window.scrollTo({ top: top, behavior: "smooth" });
            });
        });
    }

    /* =============================================
       11. AUTO-DISMISS BOOTSTRAP ALERTS (5 seconds)
       ============================================= */
    function initAutoDismissAlerts() {
        var alerts = document.querySelectorAll(".alert.alert-dismissible");
        alerts.forEach(function (alert) {
            setTimeout(function () {
                // Use Bootstrap's dismiss if available
                if (window.bootstrap && window.bootstrap.Alert) {
                    var bsAlert = new window.bootstrap.Alert(alert);
                    bsAlert.close();
                } else {
                    alert.style.transition = "opacity 0.5s ease";
                    alert.style.opacity = "0";
                    setTimeout(function () {
                        if (alert.parentNode) alert.remove();
                    }, 500);
                }
            }, 5000);
        });
    }

    /* =============================================
       INIT on DOMContentLoaded
       ============================================= */
    document.addEventListener("DOMContentLoaded", function () {
        initPreloader();
        initMobileMenu();
        initPaymentMethodSelection();
        initCheckoutSubmitGuard();
        initRemoveCartModal();
        initStatsCounter();
        initSmoothScroll();
        initAutoDismissAlerts();
    });
})();
