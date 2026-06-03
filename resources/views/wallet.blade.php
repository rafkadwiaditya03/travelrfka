<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dompet Saya - TravelEase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/wallet.css') }}">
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
                <a href="{{ route('wallet') }}" class="menu-item active"><i class="fa-solid fa-wallet"></i> <span>Dompet</span></a>
                <a href="{{ route('history') }}" class="menu-item"><i class="fa-solid fa-history"></i> <span>Riwayat</span></a>
                <a href="{{ route('settings') }}" class="menu-item"><i class="fa-solid fa-gear"></i> <span>Pengaturan</span></a>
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
                        <img src="{{ auth()->user()->avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}" alt="User Avatar">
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

                <div class="wallet-header">
                    <h1>Dompet Digital 💳</h1>
                    <p>Periksa saldo Anda, lakukan pengisian saldo (Top Up), dan kelola transaksi keuangan perjalanan Anda.</p>
                </div>

                <!-- Wallet Main Grid -->
                <div class="wallet-main-grid">
                    <!-- Glassmorphism Card Info -->
                    <div class="card-visual-section">
                        <div class="atm-card">
                            <div class="atm-card-bg-glow"></div>
                            <div class="atm-header">
                                <span class="card-brand"><i class="fa-solid fa-paper-plane"></i> TravelEase</span>
                                <span class="chip-icon"><i class="fa-solid fa-microchip"></i></span>
                            </div>
                            <div class="atm-balance">
                                <p>SALDO AKTIF</p>
                                <h2>Rp {{ number_format($walletBalance, 0, ',', '.') }}</h2>
                            </div>
                            <div class="atm-footer">
                                <div class="card-holder">
                                    <p>PEMILIK KARTU</p>
                                    <h4>{{ auth()->user()->name }}</h4>
                                </div>
                                <div class="card-tier">
                                    <p>TINGKATAN TRAVELER</p>
                                    <h4>{{ auth()->user()->traveler_level }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Top Up Form Panel -->
                    <div class="topup-form-panel">
                        <h3>Isi Ulang Saldo (Top Up)</h3>
                        <p class="panel-desc">Pilih jumlah cepat atau masukkan nominal khusus untuk melakukan top up saldo dompet.</p>

                        <form action="{{ route('wallet.topup') }}" method="POST" id="topupForm">
                            @csrf

                            <div class="quick-amounts-grid">
                                <button type="button" class="quick-btn" data-value="50000">Rp 50K</button>
                                <button type="button" class="quick-btn" data-value="100000">Rp 100K</button>
                                <button type="button" class="quick-btn" data-value="500000">Rp 500K</button>
                                <button type="button" class="quick-btn" data-value="1000000">Rp 1M</button>
                            </div>

                            <div class="form-group">
                                <label for="amountInput">Nominal Pengisian (Rupiah)</label>
                                <div class="input-prefix-wrap">
                                    <span class="prefix">Rp</span>
                                    <input type="number" id="amountInput" name="amount" required min="10000" max="100000000" placeholder="Min. Rp 10.000">
                                </div>
                            </div>

                            <button type="submit" class="btn-topup-submit">
                                <i class="fa-solid fa-circle-arrow-up"></i> LAKUKAN TOP UP SEKARANG
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Recent Transactions Table -->
                <div class="transactions-section">
                    <div class="section-header">
                        <h3>Transaksi Dompet Terakhir</h3>
                        <a href="{{ route('history') }}" class="view-all">Lihat Riwayat Lengkap</a>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Deskripsi Transaksi</th>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $tx)
                                    <tr>
                                        <td>{{ $tx->description }}</td>
                                        <td>{{ date('d M Y, H:i', strtotime($tx->created_at)) }} WIB</td>
                                        <td>
                                            @if ($tx->type === 'topup')
                                                <span class="tx-badge topup">Top Up</span>
                                            @elseif ($tx->type === 'refund')
                                                <span class="tx-badge refund">Refund</span>
                                            @else
                                                <span class="tx-badge payment">Pembayaran</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($tx->type === 'topup' || $tx->type === 'refund')
                                                <strong class="amount-in">+ Rp {{ number_format($tx->amount, 0, ',', '.') }}</strong>
                                            @else
                                                <strong class="amount-out">- Rp {{ number_format(abs($tx->amount), 0, ',', '.') }}</strong>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                       <tr>
                                            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 30px;">
                                               Belum ada riwayat transaksi dompet.
                                            </td>
                                      </tr>
                               @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>

    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/wallet.js') }}"></script>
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
