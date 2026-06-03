<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya - TravelEase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tickets.css') }}">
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
                <a href="{{ route('tickets') }}" class="menu-item active"><i class="fa-solid fa-ticket"></i> <span>Tiket Saya</span></a>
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
                <!-- Status Alerts -->
                @if (session('success'))
                    <div class="alert-banner success-banner" id="alertSuccess">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert-banner error-banner" id="alertError">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <div class="tickets-header">
                    <h1>Tiket Saya 🎫</h1>
                    <p>Kelola tiket perjalanan aktif Anda atau batalkan pesanan untuk pengembalian dana penuh.</p>
                </div>

                <!-- Tickets Grid -->
                <div class="tickets-grid">
                    @forelse ($bookings as $booking)
                        <div class="ticket-card {{ $booking->status === 'cancelled' ? 'cancelled' : '' }}">
                            <div class="ticket-img-wrap">
                                <img src="{{ $booking->image_url }}" alt="{{ $booking->destination }}">
                                <span class="ticket-badge {{ strtolower($booking->type) }}">
                                    {{ $booking->type === 'Flight' ? 'Pesawat' : ($booking->type === 'Hotel' ? 'Hotel' : 'Wisata') }}
                                </span>
                            </div>
                            <div class="ticket-card-body">
                                <div class="ticket-meta">
                                    <span class="date"><i class="fa-regular fa-calendar"></i> {{ date('d M Y', strtotime($booking->date)) }}</span>
                                    <span class="status-indicator {{ $booking->status }}">{{ $booking->status === 'success' ? 'Aktif' : 'Dibatalkan' }}</span>
                                </div>
                                <h2>{{ $booking->destination }}</h2>
                                <p class="details">
                                    <span><i class="fa-solid fa-users"></i> {{ $booking->travelers }} Orang</span>
                                    <span class="divider">•</span>
                                    <span>Total: <strong>Rp {{ number_format($booking->total, 0, ',', '.') }}</strong></span>
                                </p>
                                
                                <div class="ticket-actions">
                                    <button class="btn-ticket-detail" 
                                        data-id="{{ $booking->id }}"
                                        data-destination="{{ $booking->destination }}"
                                        data-date="{{ date('d M Y', strtotime($booking->date)) }}"
                                        data-travelers="{{ $booking->travelers }}"
                                        data-total="Rp {{ number_format($booking->total, 0, ',', '.') }}"
                                        data-name="{{ auth()->user()->name }}"
                                        data-type="{{ $booking->type }}"
                                        data-status="{{ $booking->status }}">
                                        <i class="fa-solid fa-expand"></i> Detail Tiket
                                    </button>

                                    @if ($booking->status === 'success')
                                        <form action="{{ route('tickets.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan tiket ini? Dana akan dikembalikan penuh ke Dompet Anda.');">
                                            @csrf
                                            <button type="submit" class="btn-ticket-cancel">
                                                <i class="fa-solid fa-ban"></i> Batalkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state-card">
                            <i class="fa-solid fa-ticket-simple"></i>
                            <h3>Belum Ada Tiket</h3>
                            <p>Anda belum memesan tiket apa pun. Mulai jelajahi destinasi impian Anda sekarang!</p>
                            <a href="{{ route('explore') }}" class="btn-browse-dest">Jelajahi Destinasi</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>

    <!-- Boarding Pass Modal -->
    <div class="modal-overlay" id="ticketDetailModal">
        <div class="boarding-pass">
            <button class="boarding-close" id="boardingClose"><i class="fa-solid fa-xmark"></i></button>
            
            <div class="boarding-header">
                <div class="branding">
                    <i class="fa-solid fa-paper-plane"></i>
                    <h3>Travel<span>Ease</span></h3>
                </div>
                <div class="boarding-title">
                    <h4 id="boardingType">BOARDING PASS</h4>
                    <span class="class-label">PREMIUM CLASS</span>
                </div>
            </div>
            
            <div class="boarding-dest-row">
                <div class="airport-code">
                    <h1 id="airportSrc">CGK</h1>
                    <p>Jakarta</p>
                </div>
                <div class="flight-path">
                    <i class="fa-solid fa-plane"></i>
                    <div class="line"></div>
                </div>
                <div class="airport-code dest">
                    <h1 id="airportDest">DPS</h1>
                    <p id="airportDestCity">Bali</p>
                </div>
            </div>
            
            <div class="boarding-details-grid">
                <div class="detail-block">
                    <span>NAMA PENUMPANG</span>
                    <h4 id="boardingPassengerName">Nama User</h4>
                </div>
                <div class="detail-block">
                    <span>TANGGAL PERJALANAN</span>
                    <h4 id="boardingTravelDate">25 Jun 2026</h4>
                </div>
                <div class="detail-block">
                    <span>JUMLAH traveler</span>
                    <h4 id="boardingTravelersCount">1 Orang</h4>
                </div>
                <div class="detail-block">
                    <span>STATUS</span>
                    <h4 id="boardingStatus">ACTIVE</h4>
                </div>
                <div class="detail-block">
                    <span>KODE BOOKING</span>
                    <h4 id="boardingCode">TE-8509012</h4>
                </div>
                <div class="detail-block">
                    <span>NOMOR KURSI / KAMAR</span>
                    <h4 id="boardingSeat">ZONE-A / A12</h4>
                </div>
            </div>
            
            <div class="boarding-divider">
                <div class="left-notch"></div>
                <div class="right-notch"></div>
            </div>
            
            <div class="boarding-footer">
                <div class="payment-info">
                    <span>TOTAL PEMBAYARAN</span>
                    <h3 id="boardingTotalPaid">Rp 0</h3>
                </div>
                <div class="barcode-wrap">
                    <i class="fa-solid fa-barcode"></i>
                    <p id="boardingBarcodeText">TE8509012A9</p>
                </div>
                <div class="qrcode-wrap">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>

    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/tickets.js') }}"></script>
    <script>
        // Auto-dismiss alert banners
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
