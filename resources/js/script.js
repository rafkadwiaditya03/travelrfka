document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const passwordInput = document.getElementById('password');
    const togglePasswordBtn = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    const submitBtn = document.getElementById('submitBtn');

    // 1. Fungsi Toggle Password (Lihat/Sembunyi)
    togglePasswordBtn.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        // Ganti Icon
        eyeIcon.classList.toggle('fa-eye');
        eyeIcon.classList.toggle('fa-eye-slash');
    });

    // 2. Simulasi Submit Form
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();

        const email = document.getElementById('email').value;

        // Efek loading pada tombol
        const originalText = submitBtn.innerText;
        submitBtn.innerText = "Mengecek Akun...";
        submitBtn.disabled = true;
        submitBtn.style.opacity = "0.7";

        console.log("Mengirim data untuk:", email);

        // Simulasi delay jaringan (misal ke API Laravel)
        setTimeout(() => {
            alert("Berhasil masuk! Mengarahkan ke dashboard...");

            // Kembalikan tombol
            submitBtn.innerText = originalText;
            submitBtn.disabled = false;
            submitBtn.style.opacity = "1";
        }, 2000);
    });
});
