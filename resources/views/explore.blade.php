<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eksplorasi Destinasi - TravelEase</title>
    <meta name="description" content="Temukan dan pesan destinasi wisata terbaik Indonesia di TravelEase. Pantai, Gunung, Budaya, dan Petualangan menanti Anda.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/explore.css') }}">
</head>
<body>

    <div class="dashboard-container">

        {{-- ============================================================ --}}
        {{-- SIDEBAR                                                       --}}
        {{-- ============================================================ --}}
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="fa-solid fa-paper-plane animate-icon"></i>
                <h2>Travel<span>Ease</span></h2>
            </div>

            <nav class="sidebar-menu" role="navigation" aria-label="Menu utama">
                <a href="{{ route('dashboard') }}" id="nav-dashboard"
                   class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   title="Dashboard">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('explore') }}" id="nav-explore"
                   class="menu-item {{ request()->routeIs('explore') ? 'active' : '' }}"
                   title="Eksplorasi">
                    <i class="fa-solid fa-compass"></i>
                    <span>Eksplorasi</span>
                </a>

                <a href="{{ route('tickets') }}" id="nav-tickets"
                   class="menu-item {{ request()->routeIs('tickets') ? 'active' : '' }}"
                   title="Tiket Saya">
                    <i class="fa-solid fa-ticket"></i>
                    <span>Tiket Saya</span>
                </a>

                <a href="{{ route('wallet') }}" id="nav-wallet"
                   class="menu-item {{ request()->routeIs('wallet') ? 'active' : '' }}"
                   title="Dompet">
                    <i class="fa-solid fa-wallet"></i>
                    <span>Dompet</span>
                </a>

                <a href="{{ route('history') }}" id="nav-history"
                   class="menu-item {{ request()->routeIs('history') ? 'active' : '' }}"
                   title="Riwayat">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Riwayat</span>
                </a>

                <a href="{{ route('settings') }}" id="nav-settings"
                   class="menu-item {{ request()->routeIs('settings') ? 'active' : '' }}"
                   title="Pengaturan">
                    <i class="fa-solid fa-gear"></i>
                    <span>Pengaturan</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
                <a href="#" id="logoutBtn" class="logout-btn"
                   onclick="event.preventDefault(); if(confirm('Yakin ingin keluar dari TravelEase?')) { document.getElementById('logout-form').submit(); }"
                   title="Keluar">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>

        {{-- Sidebar Overlay (mobile) --}}
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        {{-- ============================================================ --}}
        {{-- MAIN CONTENT                                                  --}}
        {{-- ============================================================ --}}
        <main class="main-content" id="mainContent">

            {{-- TOP NAVBAR --}}
            <header class="top-navbar">
                {{-- Burger Menu --}}
                <button class="toggle-btn" id="toggle-sidebar" aria-label="Toggle Sidebar" title="Toggle Sidebar">
                    <i class="fa-solid fa-bars" id="burgerIcon"></i>
                </button>

                {{-- Page Title (mobile) --}}
                <div class="navbar-page-title">
                    <span>Eksplorasi</span>
                </div>

                {{-- Right Side --}}
                <div class="user-profile">

                    {{-- Notification Bell --}}
                    <div class="notifications" id="notifBell" role="button" aria-label="Notifikasi" tabindex="0">
                        <i class="fa-regular fa-bell"></i>
                        <span class="badge"></span>

                        {{-- Notification Dropdown --}}
                        <div class="notif-dropdown" id="notifDropdown" role="menu" aria-label="Daftar notifikasi">
                            <div class="notif-header">
                                <span>Notifikasi</span>
                                <button class="mark-all-read" id="markAllRead">Tandai Semua Dibaca</button>
                            </div>
                            <div class="notif-list">
                                <div class="notif-item unread">
                                    <div class="notif-icon blue"><i class="fa-solid fa-ticket"></i></div>
                                    <div class="notif-text">
                                        <p>Tiket perjalanan ke <strong>Tokyo, Jepang</strong> Anda aktif!</p>
                                        <span>2 hari yang lalu</span>
                                    </div>
                                </div>
                                <div class="notif-item unread">
                                    <div class="notif-icon green"><i class="fa-solid fa-circle-arrow-up"></i></div>
                                    <div class="notif-text">
                                        <p>Top Up saldo <strong>Rp 12.600.000</strong> berhasil diproses.</p>
                                        <span>40 hari yang lalu</span>
                                    </div>
                                </div>
                                <div class="notif-item">
                                    <div class="notif-icon purple"><i class="fa-solid fa-star"></i></div>
                                    <div class="notif-text">
                                        <p>Promo spesial <strong>Bali Summer Festival</strong> tersedia!</p>
                                        <span>5 hari yang lalu</span>
                                    </div>
                                </div>
                            </div>
                            <div class="notif-footer">
                                <a href="{{ route('history') }}">Lihat Semua Aktivitas</a>
                            </div>
                        </div>
                    </div>

                    {{-- Profile Dropdown --}}
                    <div class="profile-info" id="profileTrigger" role="button" aria-label="Menu profil" tabindex="0">
                        <img src="{{ auth()->user()->avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}"
                             alt="Avatar {{ auth()->user()->name }}"
                             id="navbarAvatarImg">
                        <div class="profile-text">
                            <h4>{{ auth()->user()->name }}</h4>
                            <p>{{ auth()->user()->traveler_level }}</p>
                        </div>
                        <i class="fa-solid fa-chevron-down profile-chevron" id="profileChevron"></i>

                        {{-- Profile Dropdown Menu --}}
                        <div class="profile-dropdown" id="profileDropdown" role="menu">
                            <div class="profile-dropdown-header">
                                <img src="{{ auth()->user()->avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}"
                                     alt="Avatar">
                                <div>
                                    <strong>{{ auth()->user()->name }}</strong>
                                    <span>{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                            <hr class="dropdown-divider">
                            <a href="{{ route('settings') }}" class="dropdown-item" role="menuitem">
                                <i class="fa-solid fa-user-pen"></i> Edit Profil
                            </a>
                            <a href="{{ route('wallet') }}" class="dropdown-item" role="menuitem">
                                <i class="fa-solid fa-wallet"></i> Dompet Saya
                                <span class="wallet-badge-inline">Rp {{ number_format(auth()->user()->wallet_balance, 0, ',', '.') }}</span>
                            </a>
                            <a href="{{ route('tickets') }}" class="dropdown-item" role="menuitem">
                                <i class="fa-solid fa-ticket"></i> Tiket Saya
                            </a>
                            <a href="{{ route('history') }}" class="dropdown-item" role="menuitem">
                                <i class="fa-solid fa-clock-rotate-left"></i> Riwayat
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item danger" role="menuitem"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa-solid fa-right-from-bracket"></i> Keluar
                            </a>
                        </div>
                    </div>

                </div>
            </header>

            {{-- ============================================================ --}}
            {{-- CONTENT AREA                                                  --}}
            {{-- ============================================================ --}}
            <div class="content-body">

                {{-- Session Toast --}}
                @if (session('success'))
                    <div class="alert-success-banner" id="sessionBanner">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                        <button class="banner-close" onclick="document.getElementById('sessionBanner').remove()">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                {{-- ---- PAGE HEADER ---- --}}
                <div class="explore-header-wrap">
                    <div class="explore-header">
                        <h1>Temukan Petualangan Baru Anda 🌏</h1>
                        <p>Cari dan pesan tempat terbaik untuk liburan seru Anda di seluruh penjuru Indonesia.</p>
                    </div>
                    <a href="{{ route('wallet') }}" class="explore-wallet-card" id="exploreWalletCard"
                       data-balance="{{ auth()->user()->wallet_balance }}" title="Klik untuk top up saldo">
                        <div class="card-icon"><i class="fa-solid fa-wallet"></i></div>
                        <div class="wallet-info-text">
                            <p>Saldo Dompet</p>
                            <h4 id="userWalletBalanceText">Rp {{ number_format(auth()->user()->wallet_balance, 0, ',', '.') }}</h4>
                        </div>
                        <i class="fa-solid fa-arrow-up-right-from-square wallet-link-icon"></i>
                    </a>
                </div>

                {{-- ---- SEARCH & FILTERS ---- --}}
                <div class="search-filter-container">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass" id="searchIcon"></i>
                        <input type="text" id="searchInput"
                               placeholder="Cari destinasi wisata impian Anda..."
                               autocomplete="off"
                               aria-label="Cari destinasi">
                        <button class="search-clear-btn" id="searchClear" aria-label="Hapus pencarian" style="display:none;">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <div class="filter-tags" role="group" aria-label="Filter kategori">
                        <button class="tag-btn active" data-category="all" id="filter-all">
                            <i class="fa-solid fa-border-all"></i> Semua
                            <span class="tag-count" id="count-all">6</span>
                        </button>
                        <button class="tag-btn" data-category="pantai" id="filter-pantai">
                            <i class="fa-solid fa-umbrella-beach"></i> Pantai
                            <span class="tag-count" id="count-pantai">2</span>
                        </button>
                        <button class="tag-btn" data-category="gunung" id="filter-gunung">
                            <i class="fa-solid fa-mountain"></i> Gunung
                            <span class="tag-count" id="count-gunung">2</span>
                        </button>
                        <button class="tag-btn" data-category="budaya" id="filter-budaya">
                            <i class="fa-solid fa-landmark"></i> Budaya
                            <span class="tag-count" id="count-budaya">1</span>
                        </button>
                        <button class="tag-btn" data-category="petualangan" id="filter-petualangan">
                            <i class="fa-solid fa-person-hiking"></i> Petualangan
                            <span class="tag-count" id="count-petualangan">1</span>
                        </button>
                    </div>
                </div>

                {{-- ---- SORT BAR ---- --}}
                <div class="sort-bar">
                    <span class="results-count" id="resultsCount">Menampilkan <strong>6</strong> destinasi</span>
                    <div class="sort-controls">
                        <label for="sortSelect">Urutkan:</label>
                        <select id="sortSelect" aria-label="Urutkan destinasi">
                            <option value="default">Populer</option>
                            <option value="price-asc">Harga Terendah</option>
                            <option value="price-desc">Harga Tertinggi</option>
                            <option value="rating-desc">Rating Terbaik</option>
                            <option value="name-asc">Nama A-Z</option>
                        </select>
                    </div>
                </div>

                {{-- ---- DESTINATION GRID ---- --}}
                <div class="explore-grid" id="exploreGrid">

                    {{-- Card 1: Raja Ampat --}}
                    <article class="dest-card" data-category="pantai" data-id="1"
                             data-title="Raja Ampat"
                             data-location="Papua Barat, Indonesia"
                             data-price="3500000"
                             data-rating="4.9"
                             data-reviews="1200"
                             data-image="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80"
                             data-desc="Raja Ampat adalah surga dunia yang terletak di bagian timur Indonesia. Terkenal dengan keindahan terumbu karang bawah lautnya yang menakjubkan, pulau-pulau karang yang ikonik, dan keanekaragaman hayati laut terkaya di dunia. Sangat cocok bagi pecinta diving dan snorkeling."
                             data-highlights="Diving & Snorkeling|Pulau Karang|Sunset Spektakuler|Ikan Hiu Paus"
                             data-duration="3-7 hari"
                             data-type="Tour">
                        <div class="card-img-wrap">
                            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80"
                                 alt="Raja Ampat, Papua Barat" loading="lazy">
                            <span class="card-badge pantai">
                                <i class="fa-solid fa-umbrella-beach"></i> Pantai
                            </span>
                            <div class="card-overlay">
                                <button class="btn-quick-view" data-id="1" aria-label="Lihat detail Raja Ampat">
                                    <i class="fa-solid fa-eye"></i> Lihat Detail
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3>Raja Ampat</h3>
                            <p class="location"><i class="fa-solid fa-location-dot"></i> Papua Barat</p>
                            <p class="rating">
                                <i class="fa-solid fa-star text-amber"></i>
                                <strong>4.9</strong>
                                <span>(1.2k ulasan)</span>
                            </p>
                            <div class="card-highlights">
                                <span class="highlight-tag"><i class="fa-solid fa-water"></i> Diving</span>
                                <span class="highlight-tag"><i class="fa-solid fa-fish"></i> Snorkeling</span>
                            </div>
                            <div class="card-footer-info">
                                <div class="price">
                                    <span class="label">Mulai dari</span>
                                    <strong>Rp 3.500.000</strong><span class="per">/org</span>
                                </div>
                                <button class="btn-detail" data-id="1" aria-label="Pesan Raja Ampat">
                                    <i class="fa-solid fa-paper-plane"></i> Pesan
                                </button>
                            </div>
                        </div>
                    </article>

                    {{-- Card 2: Gunung Bromo --}}
                    <article class="dest-card" data-category="gunung" data-id="2"
                             data-title="Gunung Bromo"
                             data-location="Jawa Timur, Indonesia"
                             data-price="1200000"
                             data-rating="4.8"
                             data-reviews="850"
                             data-image="https://images.unsplash.com/photo-1588668214407-6ea9a6d8c26e?auto=format&fit=crop&w=600&q=80"
                             data-desc="Gunung Bromo menyuguhkan pemandangan matahari terbit yang magis di atas lautan pasir yang luas. Pengunjung dapat menunggangi kuda di padang pasir Bromo, menaiki tangga menuju kawah aktif Bromo, dan berfoto dengan latar pemandangan Gunung Batok yang indah."
                             data-highlights="Sunrise Spektakuler|Lautan Pasir|Kawah Aktif|Naik Kuda"
                             data-duration="2-4 hari"
                             data-type="Tour">
                        <div class="card-img-wrap">
                            <img src="https://images.unsplash.com/photo-1588668214407-6ea9a6d8c26e?auto=format&fit=crop&w=600&q=80"
                                 alt="Gunung Bromo, Jawa Timur" loading="lazy">
                            <span class="card-badge gunung">
                                <i class="fa-solid fa-mountain"></i> Gunung
                            </span>
                            <div class="card-overlay">
                                <button class="btn-quick-view" data-id="2" aria-label="Lihat detail Gunung Bromo">
                                    <i class="fa-solid fa-eye"></i> Lihat Detail
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3>Gunung Bromo</h3>
                            <p class="location"><i class="fa-solid fa-location-dot"></i> Jawa Timur</p>
                            <p class="rating">
                                <i class="fa-solid fa-star text-amber"></i>
                                <strong>4.8</strong>
                                <span>(850 ulasan)</span>
                            </p>
                            <div class="card-highlights">
                                <span class="highlight-tag"><i class="fa-solid fa-sun"></i> Sunrise</span>
                                <span class="highlight-tag"><i class="fa-solid fa-horse"></i> Naik Kuda</span>
                            </div>
                            <div class="card-footer-info">
                                <div class="price">
                                    <span class="label">Mulai dari</span>
                                    <strong>Rp 1.200.000</strong><span class="per">/org</span>
                                </div>
                                <button class="btn-detail" data-id="2" aria-label="Pesan Gunung Bromo">
                                    <i class="fa-solid fa-paper-plane"></i> Pesan
                                </button>
                            </div>
                        </div>
                    </article>

                    {{-- Card 3: Candi Borobudur --}}
                    <article class="dest-card" data-category="budaya" data-id="3"
                             data-title="Candi Borobudur"
                             data-location="Magelang, Jawa Tengah, Indonesia"
                             data-price="750000"
                             data-rating="4.7"
                             data-reviews="920"
                             data-image="https://images.unsplash.com/photo-1584810359583-96fc3448beaa?auto=format&fit=crop&w=600&q=80"
                             data-desc="Candi Borobudur merupakan candi Buddha terbesar di dunia dan salah satu warisan budaya UNESCO. Candi ini dihiasi dengan ribuan panel relief yang menceritakan berbagai ajaran filosofis serta stupa-stupa indah yang menyimpan patung Buddha yang megah."
                             data-highlights="Warisan UNESCO|Relief Budha|Sunrise Wisata|Tur Budaya"
                             data-duration="1-2 hari"
                             data-type="Tour">
                        <div class="card-img-wrap">
                            <img src="https://images.unsplash.com/photo-1584810359583-96fc3448beaa?auto=format&fit=crop&w=600&q=80"
                                 alt="Candi Borobudur, Magelang" loading="lazy">
                            <span class="card-badge budaya">
                                <i class="fa-solid fa-landmark"></i> Budaya
                            </span>
                            <div class="card-overlay">
                                <button class="btn-quick-view" data-id="3" aria-label="Lihat detail Candi Borobudur">
                                    <i class="fa-solid fa-eye"></i> Lihat Detail
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3>Candi Borobudur</h3>
                            <p class="location"><i class="fa-solid fa-location-dot"></i> Magelang, Jawa Tengah</p>
                            <p class="rating">
                                <i class="fa-solid fa-star text-amber"></i>
                                <strong>4.7</strong>
                                <span>(920 ulasan)</span>
                            </p>
                            <div class="card-highlights">
                                <span class="highlight-tag"><i class="fa-solid fa-om"></i> UNESCO</span>
                                <span class="highlight-tag"><i class="fa-solid fa-camera"></i> Fotografi</span>
                            </div>
                            <div class="card-footer-info">
                                <div class="price">
                                    <span class="label">Mulai dari</span>
                                    <strong>Rp 750.000</strong><span class="per">/org</span>
                                </div>
                                <button class="btn-detail" data-id="3" aria-label="Pesan Candi Borobudur">
                                    <i class="fa-solid fa-paper-plane"></i> Pesan
                                </button>
                            </div>
                        </div>
                    </article>

                    {{-- Card 4: Pulau Komodo --}}
                    <article class="dest-card" data-category="petualangan" data-id="4"
                             data-title="Pulau Komodo"
                             data-location="Nusa Tenggara Timur, Indonesia"
                             data-price="2900000"
                             data-rating="4.9"
                             data-reviews="640"
                             data-image="https://images.unsplash.com/photo-1624388402484-884ecb03734a?auto=format&fit=crop&w=600&q=80"
                             data-desc="Temukan naga purba Komodo yang mendiami habitat aslinya di kepulauan ini. Selain itu, Anda juga dapat mengunjungi Pantai Merah Muda (Pink Beach) yang eksotis, mendaki Pulau Padar untuk menyaksikan teluk ikonik tiga warna, serta diving bersama pari Manta."
                             data-highlights="Komodo Dragon|Pink Beach|Manta Diving|Pulau Padar"
                             data-duration="3-5 hari"
                             data-type="Tour">
                        <div class="card-img-wrap">
                            <img src="https://images.unsplash.com/photo-1624388402484-884ecb03734a?auto=format&fit=crop&w=600&q=80"
                                 alt="Pulau Komodo, NTT" loading="lazy">
                            <span class="card-badge petualangan">
                                <i class="fa-solid fa-person-hiking"></i> Petualangan
                            </span>
                            <div class="card-overlay">
                                <button class="btn-quick-view" data-id="4" aria-label="Lihat detail Pulau Komodo">
                                    <i class="fa-solid fa-eye"></i> Lihat Detail
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3>Pulau Komodo</h3>
                            <p class="location"><i class="fa-solid fa-location-dot"></i> Nusa Tenggara Timur</p>
                            <p class="rating">
                                <i class="fa-solid fa-star text-amber"></i>
                                <strong>4.9</strong>
                                <span>(640 ulasan)</span>
                            </p>
                            <div class="card-highlights">
                                <span class="highlight-tag"><i class="fa-solid fa-dragon"></i> Komodo</span>
                                <span class="highlight-tag"><i class="fa-solid fa-water"></i> Diving</span>
                            </div>
                            <div class="card-footer-info">
                                <div class="price">
                                    <span class="label">Mulai dari</span>
                                    <strong>Rp 2.900.000</strong><span class="per">/org</span>
                                </div>
                                <button class="btn-detail" data-id="4" aria-label="Pesan Pulau Komodo">
                                    <i class="fa-solid fa-paper-plane"></i> Pesan
                                </button>
                            </div>
                        </div>
                    </article>

                    {{-- Card 5: Nusa Penida --}}
                    <article class="dest-card" data-category="pantai" data-id="5"
                             data-title="Nusa Penida"
                             data-location="Klungkung, Bali, Indonesia"
                             data-price="950000"
                             data-rating="4.8"
                             data-reviews="1500"
                             data-image="https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?auto=format&fit=crop&w=600&q=80"
                             data-desc="Nusa Penida menawarkan pemandangan tebing-tebing spektakuler yang menjorok ke laut biru jernih, seperti Pantai Kelingking (T-Rex Cliff), Broken Beach, dan kolam alami Angel's Billabong. Tempat ideal bagi petualang fotogenik."
                             data-highlights="Kelingking Beach|Broken Beach|Angel's Billabong|Manta Point"
                             data-duration="2-3 hari"
                             data-type="Tour">
                        <div class="card-img-wrap">
                            <img src="https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?auto=format&fit=crop&w=600&q=80"
                                 alt="Nusa Penida, Bali" loading="lazy">
                            <span class="card-badge pantai">
                                <i class="fa-solid fa-umbrella-beach"></i> Pantai
                            </span>
                            <div class="card-overlay">
                                <button class="btn-quick-view" data-id="5" aria-label="Lihat detail Nusa Penida">
                                    <i class="fa-solid fa-eye"></i> Lihat Detail
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3>Nusa Penida</h3>
                            <p class="location"><i class="fa-solid fa-location-dot"></i> Klungkung, Bali</p>
                            <p class="rating">
                                <i class="fa-solid fa-star text-amber"></i>
                                <strong>4.8</strong>
                                <span>(1.5k ulasan)</span>
                            </p>
                            <div class="card-highlights">
                                <span class="highlight-tag"><i class="fa-solid fa-camera"></i> Foto Spot</span>
                                <span class="highlight-tag"><i class="fa-solid fa-fish"></i> Snorkeling</span>
                            </div>
                            <div class="card-footer-info">
                                <div class="price">
                                    <span class="label">Mulai dari</span>
                                    <strong>Rp 950.000</strong><span class="per">/org</span>
                                </div>
                                <button class="btn-detail" data-id="5" aria-label="Pesan Nusa Penida">
                                    <i class="fa-solid fa-paper-plane"></i> Pesan
                                </button>
                            </div>
                        </div>
                    </article>

                    {{-- Card 6: Kawah Ijen --}}
                    <article class="dest-card" data-category="gunung" data-id="6"
                             data-title="Kawah Ijen"
                             data-location="Banyuwangi, Jawa Timur, Indonesia"
                             data-price="800000"
                             data-rating="4.6"
                             data-reviews="480"
                             data-image="https://images.unsplash.com/photo-1522083165195-342750297f4e?auto=format&fit=crop&w=600&q=80"
                             data-desc="Kawah Ijen terkenal dengan fenomena 'Api Biru' (Blue Fire) yang sangat langka di dunia, serta danau kawah asam berwarna toska yang memukau. Nikmati pendakian malam yang menantang dan saksikan matahari terbit yang luar biasa di puncak."
                             data-highlights="Blue Fire|Danau Kawah Toska|Sunrise Puncak|Penambang Belerang"
                             data-duration="1-2 hari"
                             data-type="Tour">
                        <div class="card-img-wrap">
                            <img src="https://images.unsplash.com/photo-1522083165195-342750297f4e?auto=format&fit=crop&w=600&q=80"
                                 alt="Kawah Ijen, Banyuwangi" loading="lazy">
                            <span class="card-badge gunung">
                                <i class="fa-solid fa-mountain"></i> Gunung
                            </span>
                            <div class="card-overlay">
                                <button class="btn-quick-view" data-id="6" aria-label="Lihat detail Kawah Ijen">
                                    <i class="fa-solid fa-eye"></i> Lihat Detail
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3>Kawah Ijen</h3>
                            <p class="location"><i class="fa-solid fa-location-dot"></i> Banyuwangi, Jawa Timur</p>
                            <p class="rating">
                                <i class="fa-solid fa-star text-amber"></i>
                                <strong>4.6</strong>
                                <span>(480 ulasan)</span>
                            </p>
                            <div class="card-highlights">
                                <span class="highlight-tag"><i class="fa-solid fa-fire"></i> Blue Fire</span>
                                <span class="highlight-tag"><i class="fa-solid fa-hiking"></i> Trekking</span>
                            </div>
                            <div class="card-footer-info">
                                <div class="price">
                                    <span class="label">Mulai dari</span>
                                    <strong>Rp 800.000</strong><span class="per">/org</span>
                                </div>
                                <button class="btn-detail" data-id="6" aria-label="Pesan Kawah Ijen">
                                    <i class="fa-solid fa-paper-plane"></i> Pesan
                                </button>
                            </div>
                        </div>
                    </article>

                </div>{{-- /.explore-grid --}}

                {{-- Empty State --}}
                <div class="empty-state" id="emptyState" style="display:none;" aria-live="polite">
                    <i class="fa-regular fa-face-frown"></i>
                    <h3>Destinasi Tidak Ditemukan</h3>
                    <p id="emptyStateMsg">Coba gunakan kata kunci lain atau pilih kategori berbeda.</p>
                    <button class="btn-reset-filter" id="btnResetFilter">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filter
                    </button>
                </div>

            </div>{{-- /.content-body --}}
        </main>
    </div>{{-- /.dashboard-container --}}

    {{-- ================================================================ --}}
    {{-- BOOKING MODAL                                                      --}}
    {{-- ================================================================ --}}
    <div class="modal-overlay" id="bookingModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-card">
            <button class="modal-close" id="modalClose" aria-label="Tutup modal">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="modal-img-wrap">
                <img id="modalImage" src="" alt="Gambar Destinasi">
                <div class="modal-img-overlay">
                    <span class="modal-badge" id="modalBadge"></span>
                </div>
            </div>

            <div class="modal-body">
                <div class="modal-title-row">
                    <h2 id="modalTitle">Nama Destinasi</h2>
                    <div class="modal-rating-pill" id="modalRatingPill">
                        <i class="fa-solid fa-star text-amber"></i>
                        <span id="modalRating">4.9</span>
                    </div>
                </div>

                <p class="modal-location" id="modalLocation">
                    <i class="fa-solid fa-location-dot"></i> Lokasi
                </p>

                <div class="modal-info-chips" id="modalInfoChips">
                    <span class="info-chip"><i class="fa-solid fa-clock"></i> <span id="modalDuration">3-7 hari</span></span>
                    <span class="info-chip"><i class="fa-solid fa-users"></i> <span id="modalReviews">1.2k ulasan</span></span>
                </div>

                <p class="modal-desc" id="modalDesc">Deskripsi destinasi.</p>

                <div class="modal-highlights" id="modalHighlights">
                    <h4><i class="fa-solid fa-list-check"></i> Yang Bisa Anda Nikmati</h4>
                    <div class="highlights-chips" id="highlightsContainer"></div>
                </div>

                <hr class="modal-divider">

                {{-- Booking Form --}}
                <form id="bookingForm" onsubmit="event.preventDefault(); window.ExploreApp.submitBooking();">
                    <h3 class="form-section-title"><i class="fa-solid fa-calendar-check"></i> Buat Pemesanan</h3>

                    <div class="booking-form-grid">
                        <div class="form-group">
                            <label for="bookingDate">Tanggal Perjalanan</label>
                            <input type="date" id="bookingDate" required min="{{ date('Y-m-d') }}"
                                   aria-label="Pilih tanggal perjalanan">
                        </div>
                        <div class="form-group">
                            <label for="travelersCount">Jumlah Orang</label>
                            <div class="counter-input">
                                <button type="button" id="btnMinus" aria-label="Kurangi jumlah orang">
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                                <input type="number" id="travelersCount" value="1" min="1" max="10"
                                       readonly aria-label="Jumlah orang">
                                <button type="button" id="btnPlus" aria-label="Tambah jumlah orang">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="price-summary">
                        <div class="price-row">
                            <span>Harga per Orang:</span>
                            <span id="pricePerPerson">Rp 0</span>
                        </div>
                        <div class="price-row">
                            <span>Jumlah Orang:</span>
                            <span id="travelersDisplay">1 orang</span>
                        </div>
                        <div class="price-row total">
                            <span>Total Pembayaran:</span>
                            <span id="totalPrice" class="total-amount">Rp 0</span>
                        </div>
                        <div class="wallet-check-row" id="walletCheckRow">
                            <i class="fa-solid fa-wallet"></i>
                            <span>Saldo Dompet: </span>
                            <span id="walletBalanceDisplay">Rp 0</span>
                            <span class="balance-status" id="balanceStatus"></span>
                        </div>
                    </div>

                    <button type="submit" class="btn-book" id="btnSubmitBook">
                        <i class="fa-solid fa-check-circle"></i>
                        <span id="btnBookText">KONFIRMASI PEMESANAN</span>
                    </button>
                </form>

            </div>{{-- /.modal-body --}}
        </div>{{-- /.modal-card --}}
    </div>{{-- /#bookingModal --}}

    {{-- Toast Container --}}
    <div id="toast-container" class="toast-container" aria-live="polite"></div>

    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/explore.js') }}"></script>
</body>
</html>
