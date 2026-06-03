<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - TravelEase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/wallet.css') }}">
    <link rel="stylesheet" href="{{ asset('css/history.css') }}">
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
                <a href="{{ route('history') }}" class="menu-item active"><i class="fa-solid fa-history"></i> <span>Riwayat</span></a>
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
                <div class="history-header">
                    <h1>Riwayat Transaksi 📊</h1>
                    <p>Catatan lengkap seluruh transaksi keuangan masuk dan keluar pada akun Anda.</p>
                </div>

                <!-- Transaction History Card -->
                <div class="history-card">
                    <div class="history-table-header">
                        <h3>Semua Transaksi</h3>
                        <div class="filter-controls">
                            <!-- JS filter functionality if needed, or simple dynamic rows -->
                            <span>Tabel diurutkan berdasarkan tanggal terbaru</span>
                        </div>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Keterangan Transaksi</th>
                                    <th>Tanggal & Waktu</th>
                                    <th>Tipe Transaksi</th>
                                    <th>Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $tx)
                                    <tr class="tx-row" data-type="{{ $tx->type }}">
                                        <td>
                                            <div class="tx-info-col">
                                                <div class="tx-circle {{ $tx->type }}">
                                                    @if ($tx->type === 'topup')
                                                        <i class="fa-solid fa-circle-arrow-up"></i>
                                                    @elseif ($tx->type === 'refund')
                                                        <i class="fa-solid fa-circle-arrow-down"></i>
                                                    @else
                                                        <i class="fa-solid fa-cart-shopping"></i>
                                                    @endif
                                                </div>
                                                <span class="tx-desc-text">{{ $tx->description }}</span>
                                            </div>
                                        </td>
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
                                        <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 50px;">Belum ada riwayat transaksi dompet.</td>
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
</body>
</html>
