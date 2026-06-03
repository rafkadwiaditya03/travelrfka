// ============================================================
//  register.js — TravelEase Register Page Scripts
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // --- Toggle Password Visibility (Password) ---
    const toggleBtn = document.getElementById('togglePassword');
    const pwdInput  = document.getElementById('password');
    const eyeIcon   = document.getElementById('eyeIcon');

    if (toggleBtn && pwdInput && eyeIcon) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = pwdInput.type === 'password';
            pwdInput.type     = isHidden ? 'text' : 'password';
            eyeIcon.className = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    }

    // --- Toggle Password Visibility (Confirm) ---
    const toggleBtnConfirm = document.getElementById('togglePasswordConfirm');
    const pwdConfirmInput  = document.getElementById('password_confirmation');
    const eyeIconConfirm   = document.getElementById('eyeIconConfirm');

    if (toggleBtnConfirm && pwdConfirmInput && eyeIconConfirm) {
        toggleBtnConfirm.addEventListener('click', function () {
            const isHidden = pwdConfirmInput.type === 'password';
            pwdConfirmInput.type     = isHidden ? 'text' : 'password';
            eyeIconConfirm.className = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    }

    // --- Password Strength Meter ---
    const strengthFill  = document.getElementById('strengthFill');
    const strengthLabel = document.getElementById('strengthLabel');

    function calcStrength(password) {
        let score = 0;
        if (!password) return { score: 0, label: '', color: '' };
        if (password.length >= 8)  score++;
        if (password.length >= 12) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;

        if (score <= 1) return { score: 20,  label: 'Sangat Lemah', color: '#ef4444' };
        if (score === 2) return { score: 40,  label: 'Lemah',        color: '#f97316' };
        if (score === 3) return { score: 60,  label: 'Cukup',        color: '#eab308' };
        if (score === 4) return { score: 80,  label: 'Kuat',         color: '#22c55e' };
        return                  { score: 100, label: 'Sangat Kuat',  color: '#10b981' };
    }

    if (pwdInput && strengthFill && strengthLabel) {
        pwdInput.addEventListener('input', function () {
            const val = pwdInput.value;
            if (!val) {
                strengthFill.style.width      = '0%';
                strengthFill.style.background = '';
                strengthLabel.textContent     = '';
                strengthLabel.style.color     = '';
                return;
            }
            const result = calcStrength(val);
            strengthFill.style.width      = result.score + '%';
            strengthFill.style.background = result.color;
            strengthLabel.textContent     = result.label;
            strengthLabel.style.color     = result.color;
        });
    }

    // --- Enable Submit only when Terms are accepted ---
    const agreeTerms = document.getElementById('agreeTerms');
    const submitBtn  = document.getElementById('submitBtn');

    function updateSubmitState() {
        if (submitBtn && agreeTerms) {
            submitBtn.disabled = !agreeTerms.checked;
        }
    }

    if (agreeTerms) {
        agreeTerms.addEventListener('change', updateSubmitState);
        updateSubmitState();
    }

    // --- Button Loading State on Submit ---
    const registerForm = document.getElementById('registerForm');

    if (registerForm && submitBtn) {
        registerForm.addEventListener('submit', function () {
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

});
