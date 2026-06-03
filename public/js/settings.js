// ============================================================
//  settings.js — TravelEase Settings Page Scripts
//  Handles Avatar Gallery Toggles, Passwords Visibility & Matching
// ============================================================

document.addEventListener("DOMContentLoaded", () => {
    const avatarOptions = document.querySelectorAll(".avatar-option");
    const avatarInput = document.getElementById("avatarInput");
    const settingsForm = document.getElementById("settingsForm");

    const passwordInput = document.getElementById("password");
    const confirmInput = document.getElementById("password_confirmation");

    const togglePasswordBtn = document.getElementById("togglePassword");
    const togglePasswordConfirmBtn = document.getElementById("togglePasswordConfirm");

    const eyeIcon = document.getElementById("eyeIcon");
    const eyeIconConfirm = document.getElementById("eyeIconConfirm");

    // 1. Avatar Selection Gallery
    avatarOptions.forEach(opt => {
        opt.addEventListener("click", function() {
            // Remove active from all avatars
            avatarOptions.forEach(a => a.classList.remove("active"));

            // Add active to selected
            this.classList.add("active");

            // Set hidden input value
            const url = this.getAttribute("data-url");
            avatarInput.value = url;
        });
    });

    // 2. Toggle Password Visibilities
    if (togglePasswordBtn && passwordInput && eyeIcon) {
        togglePasswordBtn.addEventListener("click", () => {
            const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
            passwordInput.setAttribute("type", type);
            
            // Toggle eye icon
            eyeIcon.classList.toggle("fa-eye");
            eyeIcon.classList.toggle("fa-eye-slash");
        });
    }

    if (togglePasswordConfirmBtn && confirmInput && eyeIconConfirm) {
        togglePasswordConfirmBtn.addEventListener("click", () => {
            const type = confirmInput.getAttribute("type") === "password" ? "text" : "password";
            confirmInput.setAttribute("type", type);
            
            // Toggle eye icon
            eyeIconConfirm.classList.toggle("fa-eye");
            eyeIconConfirm.classList.toggle("fa-eye-slash");
        });
    }

    // 3. Form Validation (Client-Side)
    if (settingsForm) {
        settingsForm.addEventListener("submit", function(e) {
            const newPwd = passwordInput.value;
            const confirmPwd = confirmInput.value;

            // Password matching check
            if (newPwd !== "" || confirmPwd !== "") {
                if (newPwd.length < 8) {
                    e.preventDefault();
                    if (typeof window.showToast === "function") {
                        window.showToast("Kata sandi baru minimal harus 8 karakter!", "warning");
                    } else {
                        alert("Kata sandi baru minimal harus 8 karakter!");
                    }
                    return;
                }

                if (newPwd !== confirmPwd) {
                    e.preventDefault();
                    if (typeof window.showToast === "function") {
                        window.showToast("Konfirmasi kata sandi baru tidak cocok!", "warning");
                    } else {
                        alert("Konfirmasi kata sandi baru tidak cocok!");
                    }
                    return;
                }
            }
        });
    }
});
