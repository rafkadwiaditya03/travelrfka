<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil - TravelEase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/settings.css') }}">
</head>
<body>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="fa-solid fa-paper-plane animate-icon"></i>
                <h2>Travel<span>Ease</span></h2>
            </div>
            
            <nav class="sidebar-menu">
                <a href="{{ route('dashboard') }}" class="menu-item"><i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span></a>
                <a href="{{ route('explore') }}" class="menu-item"><i class="fa-solid fa-compass"></i> <span>Eksplorasi</span></a>
                <a href="{{ route('tickets') }}" class="menu-item"><i class="fa-solid fa-ticket"></i> <span>Tiket Saya</span></a>
                <a href="{{ route('wallet') }}" class="menu-item"><i class="fa-solid fa-wallet"></i> <span>Dompet</span></a>
                <a href="{{ route('history') }}" class="menu-item"><i class="fa-solid fa-history"></i> <span>Riwayat</span></a>
                <a href="{{ route('settings') }}" class="menu-item active"><i class="fa-solid fa-gear"></i> <span>Pengaturan</span></a>
            </nav>

            <div class="sidebar-footer">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a href="#" class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa-solid fa-right-from-bracket"></i> <span>Keluar</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Navbar -->
            <header class="top-navbar">
                <div class="toggle-btn" id="toggle-sidebar">
                    <i class="fa-solid fa-bars"></i>
                </div>
                
                <div class="user-profile">
                    <div class="notifications">
                        <i class="fa-regular fa-bell"></i>
                        <span class="badge"></span>
                    </div>
                    <div class="profile-info">
                        <img src="{{ auth()->user()->avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}" alt="User Avatar" id="navbarAvatar">
                        <div class="profile-text">
                            <h4>Halo, {{ auth()->user()->name }}!</h4>
                            <p>{{ auth()->user()->traveler_level }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="content-body">
                <!-- Status Alerts -->
                @if (session('success'))
                    <div class="alert-banner success-banner" id="alertSuccess">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert-banner error-banner" id="alertError">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="settings-header">
                    <h1>Pengaturan Akun ⚙️</h1>
                    <p>Perbarui profil pengguna Anda, ubah avatar petualang Anda, atau ubah kata sandi keamanan Anda.</p>
                </div>

                <!-- Settings Card Forms -->
                <div class="settings-grid">
                    <form action="{{ route('settings.update') }}" method="POST" id="settingsForm">
                        @csrf
                        
                        <!-- Profile Card -->
                        <div class="settings-card">
                            <h3>Detail Profil</h3>
                            <p class="card-desc">Informasi dasar akun yang ditampilkan di seluruh website.</p>
                            
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="name">Nama Lengkap</label>
                                    <div class="input-wrap">
                                        <i class="fa-solid fa-user icon"></i>
                                        <input type="text" id="name" name="name" required value="{{ old('name', $user->name) }}" placeholder="Nama lengkap Anda">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="traveler_level">Tingkatan Traveler</label>
                                    <div class="select-wrap">
                                        <i class="fa-solid fa-ranking-star icon"></i>
                                        <select id="traveler_level" name="traveler_level">
                                            <option value="Traveler Amatir" {{ old('traveler_level', $user->traveler_level) === 'Traveler Amatir' ? 'selected' : '' }}>Traveler Amatir (Pemula)</option>
                                            <option value="Backpacker Sejati" {{ old('traveler_level', $user->traveler_level) === 'Backpacker Sejati' ? 'selected' : '' }}>Backpacker Sejati (Petualang Mandiri)</option>
                                            <option value="Petualang Kelas Kakap" {{ old('traveler_level', $user->traveler_level) === 'Petualang Kelas Kakap' ? 'selected' : '' }}>Petualang Kelas Kakap (Penjelajah Ekstrem)</option>
                                            <option value="Sultan Liburan" {{ old('traveler_level', $user->traveler_level) === 'Sultan Liburan' ? 'selected' : '' }}>Sultan Liburan (Kenyamanan Maksimal)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Predefined Avatar Selection -->
                            <div class="form-group avatar-selection-group">
                                <label>Pilih Avatar Petualang Anda</label>
                                <input type="hidden" name="avatar" id="avatarInput" value="{{ old('avatar', $user->avatar) }}">
                                
                                <div class="avatars-gallery">
                                    <!-- Avatar Option 1 -->
                                    <div class="avatar-option {{ $user->avatar === 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80' || !$user->avatar ? 'active' : '' }}" 
                                         data-url="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80">
                                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80" alt="Avatar Explorer 1">
                                        <div class="avatar-check"><i class="fa-solid fa-circle-check"></i></div>
                                    </div>
                                    <!-- Avatar Option 2 -->
                                    <div class="avatar-option {{ $user->avatar === 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80' ? 'active' : '' }}" 
                                         data-url="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80">
                                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80" alt="Avatar Explorer 2">
                                        <div class="avatar-check"><i class="fa-solid fa-circle-check"></i></div>
                                    </div>
                                    <!-- Avatar Option 3 -->
                                    <div class="avatar-option {{ $user->avatar === 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=150&q=80' ? 'active' : '' }}" 
                                         data-url="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=150&q=80">
                                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=150&q=80" alt="Avatar Explorer 3">
                                        <div class="avatar-check"><i class="fa-solid fa-circle-check"></i></div>
                                    </div>
                                    <!-- Avatar Option 4 -->
                                    <div class="avatar-option {{ $user->avatar === 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&q=80' ? 'active' : '' }}" 
                                         data-url="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&q=80">
                                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&q=80" alt="Avatar Explorer 4">
                                        <div class="avatar-check"><i class="fa-solid fa-circle-check"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Security Card -->
                        <div class="settings-card security-card">
                            <h3>Ubah Kata Sandi</h3>
                            <p class="card-desc">Kosongkan jika Anda tidak ingin memperbarui kata sandi akun Anda.</p>
                            
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="password">Kata Sandi Baru</label>
                                    <div class="input-wrap">
                                        <i class="fa-solid fa-lock icon"></i>
                                        <input type="password" id="password" name="password" placeholder="Min. 8 karakter">
                                        <button type="button" id="togglePassword" class="toggle-pwd-btn"><i class="fa-solid fa-eye" id="eyeIcon"></i></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                                    <div class="input-wrap">
                                        <i class="fa-solid fa-lock icon"></i>
                                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru">
                                        <button type="button" id="togglePasswordConfirm" class="toggle-pwd-btn"><i class="fa-solid fa-eye" id="eyeIconConfirm"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-settings-submit">
                            <i class="fa-solid fa-floppy-disk"></i> SIMPAN PERUBAHAN PROFIL
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>

    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/settings.js') }}"></script>
    <script>
        // Auto-dismiss alerts
        setTimeout(() => {
            const success = document.getElementById('alertSuccess');
            const error = document.getElementById('alertError');
            if (success) success.style.opacity = '0';
            if (error) error.style.opacity = '0';
            setTimeout(() => {
                if (success) success.style.display = 'none';
                if (error) error.style.display = 'none';
            }, 500);
        }, 3500);
    </script>
</body>
</html>
