<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TravelEase</title>
    <meta name="description" content="Dashboard TravelEase - Kelola pemesanan, tiket, saldo dompet, dan riwayat perjalanan Anda.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <!-- Data Containers for Chart.js (Strict separation of JS & HTML) -->
    <div id="expenseChartData" data-labels="{{ json_encode($chartData['labels']) }}" data-values="{{ json_encode($chartData['values']) }}" style="display: none;"></div>
    <div id="ratioChartData" data-flights="{{ $ratioData['flights'] }}" data-hotels="{{ $ratioData['hotels'] }}" data-tours="{{ $ratioData['tours'] }}" style="display: none;"></div>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="fa-solid fa-paper-plane animate-icon"></i>
                <h2>Travel<span>Ease</span></h2>
            </div>
            
            <nav class="sidebar-menu">
                <a href="{{ route('dashboard') }}" class="menu-item active"><i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span></a>
                <a href="{{ route('explore') }}" class="menu-item"><i class="fa-solid fa-compass"></i> <span>Eksplorasi</span></a>
                <a href="{{ route('tickets') }}" class="menu-item"><i class="fa-solid fa-ticket"></i> <span>Tiket Saya</span></a>
                <a href="{{ route('wallet') }}" class="menu-item"><i class="fa-solid fa-wallet"></i> <span>Dompet</span></a>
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
                <!-- Session Alert -->
                @if (session('success'))
                    <div class="alert-success-banner" id="successBanner" style="background: rgba(16, 185, 129, 0.1); color: var(--accent-emerald); padding: 16px 24px; border-radius: var(--radius-md); margin-bottom: 24px; font-weight: 500; display: flex; align-items: center; gap: 10px; border-left: 4px solid var(--accent-emerald);">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <script>
                        setTimeout(() => {
                            const banner = document.getElementById('successBanner');
                            if (banner) banner.style.display = 'none';
                        }, 4000);
                    </script>
                @endif

                <div class="welcome-banner">
                    <h1>Jajaki Destinasi Impianmu Bersama Kami! ✨</h1>
                    <p>Temukan promo penerbangan, hotel, dan tur wisata terbaik khusus untuk liburanmu berikutnya.</p>
                </div>

                <!-- Stats Grid -->
                <section class="stats-grid">
                    <div class="stat-card">
                        <div class="card-icon blue"><i class="fa-solid fa-plane-departure"></i></div>
                        <div class="card-data">
                            <h3>{{ $completedFlights }}</h3>
                            <p>Penerbangan Selesai</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="card-icon purple"><i class="fa-solid fa-hotel"></i></div>
                        <div class="card-data">
                            <h3>{{ $hotelBookings }}</h3>
                            <p>Hotel Dipesan</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="card-icon green"><i class="fa-solid fa-coins"></i></div>
                        <div class="card-data">
                            <h3>{{ $formattedSpent }}</h3>
                            <p>Total Pengeluaran</p>
                        </div>
                    </div>
                    <a href="{{ route('wallet') }}" class="stat-card" style="text-decoration: none; cursor: pointer;">
                        <div class="card-icon blue" style="background: rgba(59, 130, 246, 0.08); color: var(--accent-blue);"><i class="fa-solid fa-wallet"></i></div>
                        <div class="card-data">
                            <h3>Rp {{ number_format($walletBalance, 0, ',', '.') }}</h3>
                            <p>Saldo Dompet</p>
                        </div>
                    </a>
                </section>

                <!-- Charts Visualization -->
                <section class="dashboard-grid" style="margin-bottom: 40px;">
                    <div class="grid-card">
                        <div class="card-header">
                            <h3>Tren Pengeluaran Bulanan</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="expenseChart"></canvas>
                        </div>
                    </div>
                    <div class="grid-card">
                        <div class="card-header">
                            <h3>Rasio Pemesanan</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="ratioChart"></canvas>
                        </div>
                    </div>
                </section>

                <!-- Tables and Recommendations -->
                <div class="dashboard-grid">
                    <div class="grid-card data-table-card">
                        <div class="card-header">
                            <h3>Pesanan Terbaru</h3>
                            <a href="{{ route('tickets') }}" class="view-all">Lihat Semua</a>
                        </div>
                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Destinasi</th>
                                        <th>Tanggal Perjalanan</th>
                                        <th>Tipe</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentBookings as $booking)
                                        <tr>
                                            <td><strong>{{ $booking->destination }}</strong></td>
                                            <td>{{ date('d M Y', strtotime($booking->date)) }}</td>
                                            <td>
                                                @if ($booking->type === 'Flight')
                                                    <span class="badge-type flight"><i class="fa-solid fa-plane"></i> Pesawat</span>
                                                @elseif ($booking->type === 'Hotel')
                                                    <span class="badge-type hotel"><i class="fa-solid fa-hotel"></i> Hotel</span>
                                                @else
                                                    <span class="badge-type" style="background: rgba(16, 185, 129, 0.08); color: var(--accent-emerald);"><i class="fa-solid fa-compass"></i> Wisata</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($booking->status === 'success')
                                                    <span class="status success">Sukses</span>
                                                @else
                                                    <span class="status cancelled">Batal</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 30px;">Belum ada riwayat pesanan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="grid-card recommendation-card">
                        <div class="card-header">
                            <h3>Rekomendasi Populer</h3>
                        </div>
                        <div class="recommendation-list">
                            <div class="rec-item">
                                <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80" alt="Raja Ampat">
                                <div class="rec-details">
                                    <h4>Raja Ampat, Papua</h4>
                                    <p><i class="fa-solid fa-star text-amber"></i> 4.9 (1.2k ulasan)</p>
                                </div>
                            </div>
                            <div class="rec-item">
                                <img src="https://images.unsplash.com/photo-1588668214407-6ea9a6d8c26e?auto=format&fit=crop&w=150&q=80" alt="Bromo">
                                <div class="rec-details">
                                    <h4>Gunung Bromo, Jatim</h4>
                                    <p><i class="fa-solid fa-star text-amber"></i> 4.8 (850 ulasan)</p>
                                </div>
                            </div>
                        </div>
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