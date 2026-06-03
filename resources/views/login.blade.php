<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TravelEase</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Font Awesome Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Login Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    {{-- Background Orbs --}}
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    {{-- Login Card --}}
    <div class="card">

        {{-- Brand / Logo --}}
        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-paper-plane"></i>
            </div>
            <h1>Travel<span>Ease</span></h1>
            <p>Masuk ke akun travel Anda</p>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success" id="alertSuccess">
                <i class="fas fa-check-circle"></i>
                <div>{{ session('success') }}</div>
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

        {{-- Social Login --}}
        <div class="social-row">
            <a href="#" class="btn-social">
                <i class="fab fa-google"></i> Google
            </a>
            <a href="#" class="btn-social">
                <i class="fab fa-facebook-f"></i> Facebook
            </a>
        </div>

        <div class="divider">atau masuk dengan email</div>

        {{-- Login Form --}}
        <form id="loginForm" action="{{ route('login.post') }}" method="POST">
            @csrf

            {{-- Email --}}
            <div class="input-group">
                <label class="field-label" for="email">Email</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope icon"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="email@contoh.com"
                        autocomplete="email">
                </div>
            </div>

            {{-- Password --}}
            <div class="input-group">
                <label class="field-label" for="password">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock icon"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        autocomplete="current-password">
                    <button type="button" id="togglePassword" class="toggle-pwd" aria-label="Tampilkan password">
                        <i id="eyeIcon" class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            {{-- Remember Me / Forgot Password --}}
            <div class="meta-row">
                <label class="remember">
                    <input type="checkbox" name="remember"> Ingat Saya
                </label>
                <a href="#" class="forgot-link">Lupa Password?</a>
            </div>

            {{-- Submit Button --}}
            <button type="submit" id="submitBtn" class="btn-login">
                <i class="fas fa-arrow-right-to-bracket" style="margin-right:8px;"></i> MASUK
            </button>
        </form>

        {{-- Footer --}}
        <div class="card-footer">
            Belum punya akun? <a href="{{ route('register.form') }}">Daftar Sekarang</a>
        </div>

    </div>{{-- end .card --}}

    {{-- Login Script --}}
    <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>
