<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - TravelEase</title>
    <meta name="description" content="Buat akun TravelEase gratis dan mulai rencanakan perjalanan impian Anda.">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Font Awesome Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Register Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>

    {{-- Background Orbs --}}
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    {{-- Register Card --}}
    <div class="card">

        {{-- Brand / Logo --}}
        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-paper-plane"></i>
            </div>
            <h1>Travel<span>Ease</span></h1>
            <p>Buat akun baru dan mulai petualangan Anda</p>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success" id="alertSuccess">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-error" id="alertError">
                <i class="fas fa-exclamation-circle"></i>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Social Register --}}
        <div class="social-row">
            <a href="#" class="btn-social">
                <i class="fab fa-google"></i> Google
            </a>
            <a href="#" class="btn-social">
                <i class="fab fa-facebook-f"></i> Facebook
            </a>
        </div>

        <div class="divider">atau daftar dengan email</div>

        {{-- Register Form --}}
        <form id="registerForm" action="{{ route('register') }}" method="POST" novalidate>
            @csrf

            {{-- Full Name --}}
            <div class="input-group {{ $errors->has('name') ? 'has-error' : '' }}">
                <label class="field-label" for="name">Nama Lengkap</label>
                <div class="input-wrap">
                    <i class="fas fa-user icon"></i>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        required
                        placeholder="Nama lengkap Anda"
                        autocomplete="name"
                        value="{{ old('name') }}">
                </div>
                @error('name')
                    <span class="error-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Email --}}
            <div class="input-group {{ $errors->has('email') ? 'has-error' : '' }}">
                <label class="field-label" for="email">Email</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope icon"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="email@contoh.com"
                        autocomplete="email"
                        value="{{ old('email') }}">
                </div>
                @error('email')
                    <span class="error-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Password --}}
            <div class="input-group {{ $errors->has('password') ? 'has-error' : '' }}">
                <label class="field-label" for="password">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock icon"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Min. 8 karakter"
                        autocomplete="new-password">
                    <button type="button" id="togglePassword" class="toggle-pwd" aria-label="Tampilkan password">
                        <i id="eyeIcon" class="fas fa-eye"></i>
                    </button>
                </div>
                {{-- Password strength bar --}}
                <div class="strength-bar" id="strengthBar">
                    <div class="strength-fill" id="strengthFill"></div>
                </div>
                <span class="strength-label" id="strengthLabel"></span>
                @error('password')
                    <span class="error-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="input-group {{ $errors->has('password_confirmation') ? 'has-error' : '' }}">
                <label class="field-label" for="password_confirmation">Konfirmasi Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock-open icon"></i>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        placeholder="Ulangi password Anda"
                        autocomplete="new-password">
                    <button type="button" id="togglePasswordConfirm" class="toggle-pwd" aria-label="Tampilkan konfirmasi password">
                        <i id="eyeIconConfirm" class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <span class="error-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Terms & Conditions --}}
            <div class="terms-row">
                <label class="terms-label">
                    <input type="checkbox" id="agreeTerms" name="agree_terms">
                    <span>Saya setuju dengan <a href="#" class="terms-link">Syarat & Ketentuan</a> serta <a href="#" class="terms-link">Kebijakan Privasi</a></span>
                </label>
            </div>

            {{-- Submit Button --}}
            <button type="submit" id="submitBtn" class="btn-register" disabled>
                <i class="fas fa-user-plus" style="margin-right:8px;"></i> DAFTAR SEKARANG
            </button>
        </form>

        {{-- Footer --}}
        <div class="card-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk Sekarang</a>
        </div>

    </div>{{-- end .card --}}

    {{-- Register Script --}}
    <script src="{{ asset('js/register.js') }}"></script>
</body>
</html>
