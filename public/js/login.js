// ============================================================
//  login.js — TravelEase Login Page Scripts
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // --- Toggle Password Visibility ---
    const toggleBtn = document.getElementById('togglePassword');
    const pwdInput  = document.getElementById('password');
    const eyeIcon   = document.getElementById('eyeIcon');

    if (toggleBtn && pwdInput && eyeIcon) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = pwdInput.type === 'password';
            pwdInput.type      = isHidden ? 'text' : 'password';
            eyeIcon.className  = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    }

    // --- Button Loading State on Submit ---
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');

    if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', function () {
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:8px;"></i> Memproses...';
        });
    }

    // --- Auto-dismiss alerts after 5 seconds ---
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s, transform 0.5s';
            alert.style.opacity    = '0';
            alert.style.transform  = 'translateY(-8px)';
            setTimeout(function () { alert.remove(); }, 500);
        }, 5000);
    });

    // --- Social Login Buttons (Coming Soon) ---
    const socialBtns = document.querySelectorAll('.btn-social');
    socialBtns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Fitur login sosial sedang dalam pengembangan. Gunakan email dan password untuk masuk.');
        });
    });

    // --- Forgot Password ---
    const forgotLink = document.querySelector('.forgot-link');
    if (forgotLink) {
        forgotLink.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Fitur lupa password sedang dalam pengembangan. Hubungi administrator untuk mereset password Anda.');
        });
    }

});

