// ============================================================
//  wallet.js — TravelEase Wallet Page Scripts
//  Handles Quick Amounts selection and Top Up Validation
// ============================================================

document.addEventListener("DOMContentLoaded", () => {
    const quickBtns = document.querySelectorAll(".quick-btn");
    const amountInput = document.getElementById("amountInput");
    const topupForm = document.getElementById("topupForm");

    // 1. Quick Amount Button Selection
    quickBtns.forEach(btn => {
        btn.addEventListener("click", function() {
            // Remove active from all other quick buttons
            quickBtns.forEach(b => b.classList.remove("active"));
            
            // Add active to current button
            this.classList.add("active");

            // Set input value
            const value = this.getAttribute("data-value");
            amountInput.value = value;
        });
    });

    // 2. Custom Amount Typing
    if (amountInput) {
        amountInput.addEventListener("input", function() {
            const currentVal = this.value;

            // Remove active state from quick buttons if value doesn't match
            let matched = false;
            quickBtns.forEach(btn => {
                if (btn.getAttribute("data-value") === currentVal) {
                    btn.classList.add("active");
                    matched = true;
                } else {
                    btn.classList.remove("active");
                }
            });
        });
    }

    // 3. Form Validation before submission
    if (topupForm && amountInput) {
        topupForm.addEventListener("submit", function(e) {
            const amount = parseInt(amountInput.value, 10) || 0;

            if (amount < 10000) {
                e.preventDefault();
                if (typeof window.showToast === "function") {
                    window.showToast("Minimal pengisian top up adalah Rp 10.000!", "warning");
                } else {
                    alert("Minimal pengisian top up adalah Rp 10.000!");
                }
                return;
            }

            if (amount > 100000000) {
                e.preventDefault();
                if (typeof window.showToast === "function") {
                    window.showToast("Maksimal pengisian top up adalah Rp 100.000.000!", "warning");
                } else {
                    alert("Maksimal pengisian top up adalah Rp 100.000.000!");
                }
                return;
            }
        });
    }
});
// 
