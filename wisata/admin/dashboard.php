<?php
// Pastikan koneksi tersedia jika diperlukan untuk mengambil data dinamis
// include 'koneksi.php'; 
?>

<style>
    /* 1. Definisi Warna Luxury */
    :root {
        --gold-lux: linear-gradient(135deg, #d4af37 0%, #f1e5c2 50%, #b8860b 100%);
        --gold-solid: #d4af37;
        --obsidian: #0a0a0a;
        --dark-card: #161616;
        --border-gold: rgba(212, 175, 55, 0.3);
    }

    /* 2. Banner Utama (Dahulu Ungu) */
    .welcome-banner {
        background: var(--gold-lux);
        border-radius: 0; /* Sudut tajam memberikan kesan kokoh & mewah */
        padding: 50px 40px;
        border-left: 10px solid #8b6d11;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.6);
        margin-bottom: 40px;
    }

    .welcome-banner h2 {
        color: var(--obsidian);
        font-family: 'Cinzel', serif;
        font-weight: 900;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .welcome-banner p {
        color: #222;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        letter-spacing: 1px;
        opacity: 0.9;
    }

    /* Dekorasi Mahkota Transparan pada Banner */
    .banner-icon-bg {
        position: absolute;
        right: -20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 180px;
        color: rgba(0, 0, 0, 0.07);
        pointer-events: none;
    }

    /* 3. Kartu Statistik (Dahulu Putih) */
    .stat-card-luxury {
        background: var(--dark-card);
        border: 1px solid var(--border-gold);
        border-radius: 0; /* Tampilan tajam */
        padding: 30px;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        height: 100%;
    }

    .stat-card-luxury:hover {
        border-color: var(--gold-solid);
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(212, 175, 55, 0.15);
        background: #1c1c1c;
    }

    .stat-icon-wrapper {
        background: var(--gold-lux);
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .stat-icon-wrapper i {
        color: var(--obsidian);
        font-size: 1.6rem;
    }

    .stat-label-lux {
        font-family: 'Poppins', sans-serif;
        color: #888;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 3px;
        margin-bottom: 8px;
    }

    .stat-number-lux {
        font-family: 'Playfair Display', serif;
        color: var(--gold-solid);
        font-weight: 700;
        font-size: 1.8rem;
        margin: 0;
    }

    .stat-link {
        position: absolute;
        bottom: 20px;
        right: 20px;
        color: var(--gold-solid);
        opacity: 0.5;
        transition: 0.3s;
    }

    .stat-card-luxury:hover .stat-link {
        opacity: 1;
        right: 25px;
    }

    /* Garis Ornamen Emas Bawah */
    .accent-line {
        height: 2px;
        width: 40px;
        background: var(--gold-solid);
        margin-top: 15px;
    }
</style>

<!-- Komponen Banner -->
<div class="welcome-banner">
    <i class="fas fa-crown banner-icon-bg"></i>
    <div class="row">
        <div class="col-md-9">
            <h2>Selamat Datang, Admin Utama ✨</h2>
            <p>Kelola destinasi premium dan pantau performa bisnis Anda dalam standar kemewahan tertinggi.</p>
        </div>
    </div>
</div>

<!-- Row Statistik -->
<div class="row">
    <!-- Card 1: Daftar Pesanan -->
    <div class="col-md-4 mb-4">
        <div class="stat-card-luxury">
            <div class="stat-icon-wrapper">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="stat-label-lux">PESANAN SAAT INI</div>
            <h3 class="stat-number-lux">LIHAT DATA</h3>
            <div class="accent-line"></div>
            <a href="index.php?page=daftar_pesan" class="stat-link">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    <!-- Card 2: pending konfirm -->
    <div class="col-md-4 mb-4">
        <div class="stat-card-luxury">
            <div class="stat-icon-wrapper">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="stat-label-lux">KONFIRMASI TERTUNDA</div>
            <h3 class="stat-number-lux">5 PELANGGAN</h3>
            <div class="accent-line"></div>
            <a href="index.php?page=pending_konfirm" class="stat-link">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    <!-- Card 3: Penghasilan -->
    <div class="col-md-4 mb-4">
        <div class="stat-card-luxury">
            <div class="stat-icon-wrapper">
                <i class="fas fa-gem"></i>
            </div>
            <div class="stat-label-lux">TOTAL PENDAPATAN</div>
            <h3 class="stat-number-lux">Rp 243.850.000</h3>
            <div class="accent-line"></div>
            <a href="#" class="stat-link">
                <i class="fas fa-chart-line"></i>
            </a>
        </div>
    </div>
</div>