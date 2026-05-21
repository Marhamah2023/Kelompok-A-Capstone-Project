<?php 
    include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/jpeg" href="asset/CP.jpeg">
    <title>WISATA DESTINASI</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* --- LUXURY 3D DESIGN SYSTEM --- */
        :root {
            --gold-lux: conic-gradient(from 180deg at 50% 50%, #b38728 0deg, #fcf6ba 60deg, #bf953f 120deg, #fbf5b7 180deg, #aa771c 240deg, #fcf6ba 300deg, #b38728 360deg);
            --gold-solid: #d4af37;
            --gold-light: #fbe69c;
            --dark-deep: #050505;
            --dark-accent: #0f0f0f;
            --glass: rgba(10, 10, 10, 0.8);
            --glass-border: rgba(212, 175, 55, 0.2);
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--dark-deep);
            background-image: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #050505 100%);
            color: #e0e0e0;
            overflow-x: hidden;
            perspective: 1200px;
        }

        /* --- NEW: ANIMATED TEXT SHINE --- */
        .card-title, h2 {
            background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% auto;
            animation: shine 3s linear infinite;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }

        /* --- PAGE TRANSITION --- */
        .page-transition-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gold-lux);
            z-index: 10001;
            transform: translateY(100%);
            transition: transform 0.8s cubic-bezier(0.77, 0, 0.175, 1);
        }

        .page-transition-overlay.active {
            transform: translateY(0);
        }

        .page-transition-overlay.on-load {
            transform: translateY(-100%);
            transition: transform 1s cubic-bezier(0.77, 0, 0.175, 1);
        }

        body.loading-active {
            overflow: hidden !important;
        }

        #loader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000;
            background-image: radial-gradient(circle at center, #1a1a1a 0%, #000 100%);
            display: flex;
            flex-direction: column;
            
            /* GANTI DUA BARIS DI BAWAH INI */
            justify-content: flex-start; /* Mengubah dari center ke flex-start */
            padding-top: 15vh;           /* Memberikan jarak 15% dari atas layar */
            
            align-items: center;
            z-index: 999999;
            transition: transform 1.2s cubic-bezier(0.77, 0, 0.175, 1);
        }


        /* Animasi Cincin Emas */
        .loader-ring {
            position: relative;
            width: 200px;
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .loader-ring span {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
        }

        .loader-ring span:nth-child(1) {
            border: 3px solid transparent;
            border-top: 3px solid #d4af37;
            animation: rotateRing 3s linear infinite;
        }

        .loader-ring span:nth-child(2) {
            border: 2px solid transparent;
            border-left: 2px solid #fbe69c;
            width: 85%;
            height: 85%;
            animation: rotateRing 2.5s linear infinite reverse;
        }

        .loader-logo-inner {
            width: 100px;
            border-radius: 50%;
            border: 2px solid #d4af37;
            animation: pulseLogo 3s infinite ease-in-out;
        }

        /* Kelas untuk menghilangkan loader ke atas */
        .loader-finish {
            transform: translateY(-100%) !important;
            visibility: hidden;
        }

        @keyframes rotateRing { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        @keyframes pulseLogo { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }
        
    
        .loader-finish {
            transform: translateY(-100%) !important;
            visibility: hidden;
        }

        /* --- CUSTOM CURSOR --- */
        #custom-cursor {
            width: 25px;
            height: 25px;
            border: 1px solid var(--gold-solid);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 10000;
            transition: transform 0.1s ease-out;
            mix-blend-mode: difference;
            display: none;
        }
        @media (min-width: 992px) { #custom-cursor { display: block; } }

        /* --- REVEAL ANIMATION --- */
        .reveal {
            opacity: 0;
            transform: translateY(50px);
            transition: all 1s cubic-bezier(0.2, 1, 0.3, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Scrollbar Mewah */
        ::-webkit-scrollbar { width: 8px; background: #000; }
        ::-webkit-scrollbar-thumb { background: var(--gold-lux); border-radius: 10px; }

        h1, h2, h3, h5, .navbar-brand {
            font-family: 'Cinzel', serif;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* --- NAVBAR GLASSMORPHISM --- */
        .navbar {
            background: var(--glass) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
            padding: 0.8rem 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
            transition: transform 0.3s ease;
        }

        .navbar-brand {
            color: var(--gold-solid) !important;
            font-weight: 700;
            text-shadow: 0 0 15px rgba(212, 175, 55, 0.4);
            display: inline-block;
        }

        .navbar-brand img {
            border: 2px solid var(--gold-solid);
            border-radius: 50%;
            padding: 2px;
            background: #000;
            filter: sepia(1) brightness(1.2);
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.4s;
            position: relative;
        }

        .nav-link:hover {
            color: var(--gold-light) !important;
            transform: translateY(-2px);
        }

        /* --- HERO & CAROUSEL --- */
        .carousel-item img {
            height: 100vh;
            object-fit: cover;
            filter: brightness(35%) contrast(110%);
            transition: transform 10s linear;
        }
        .carousel-item.active img { transform: scale(1.1); }
        .carousel-caption { bottom: 40%; z-index: 10; }
        .carousel-caption h5 {
            font-size: 5rem;
            background: var(--gold-lux);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
            filter: drop-shadow(0 0 20px rgba(212, 175, 55, 0.5));
            animation: pulseGlow 3s infinite alternate;
        }

        @keyframes pulseGlow {
            from { filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.3)); }
            to { filter: drop-shadow(0 0 30px rgba(212, 175, 55, 0.7)); }
        }

        /* --- SEARCH BOX 3D --- */
        .search-wrapper {
            max-width: 900px;
            margin: -80px auto 100px;
            position: relative;
            z-index: 100;
        }

        .search-container {
            display: flex;
            background: var(--dark-accent);
            padding: 12px;
            clip-path: polygon(20px 0%, 100% 0%, calc(100% - 20px) 100%, 0% 100%);
            border: 1px solid var(--glass-border);
            box-shadow: 0 25px 50px rgba(0,0,0,0.9);
        }

        .search-container input {
            background: rgba(255,255,255,0.05);
            border: none;
            color: white;
            height: 60px;
            padding-left: 30px;
            border-radius: 0;
        }

        .search-container button {
            background: var(--gold-lux);
            color: #000;
            border: none;
            padding: 0 50px;
            font-weight: 800;
            letter-spacing: 2px;
            transition: 0.4s;
        }

        /* --- DESTINATION CARDS 3D & FLOAT --- */
        .card {
            background: #111;
            border: 1px solid rgba(212, 175, 55, 0.1);
            border-radius: 0;
            overflow: hidden;
            transform-style: preserve-3d;
            transition: all 0.6s cubic-bezier(0.2, 1, 0.3, 1);
            clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);
        }

        .destinasi-card:hover .card {
            transform: translateY(-20px) rotateY(-5deg) rotateX(5deg);
            border-color: var(--gold-solid);
            box-shadow: 20px 20px 40px rgba(0,0,0,0.8);
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(-20px) rotateY(-5deg) rotateX(5deg); }
            50% { transform: translateY(-30px) rotateY(-5deg) rotateX(7deg); }
            100% { transform: translateY(-20px) rotateY(-5deg) rotateX(5deg); }
        }

        .card-img-top {
            height: 280px;
            filter: grayscale(100%) brightness(70%);
            transition: 1.5s cubic-bezier(0.2, 1, 0.3, 1);
            object-fit: cover;
        }

        .card:hover .card-img-top {
            filter: grayscale(0%) brightness(100%);
            transform: scale(1.15) translateZ(20px);
        }

        .btn-primary {
            background: transparent;
            border: 1px solid var(--gold-solid);
            color: var(--gold-solid);
            border-radius: 0;
            font-weight: 700;
            padding: 12px 25px;
            position: relative;
            overflow: hidden;
            z-index: 1;
            transition: 0.5s;
            display: inline-block;
        }

        .btn-primary::before {
            content: ''; position: absolute; top: 100%; left: 0; width: 100%; height: 100%;
            background: var(--gold-lux); z-index: -1; transition: 0.5s;
        }

        .btn-primary:hover::before { top: 0; }
        .btn-primary:hover { color: #000 !important; border-color: transparent; }

        /* --- WHY CHOOSE US PARALLAX --- */
        .why-choose-us {
            background: linear-gradient(rgba(0,0,0,0.92), rgba(0,0,0,0.92)), url('asset/ampat.jpg');
            background-attachment: fixed;
            background-size: cover;
            border-top: 1px solid var(--gold-solid);
            border-bottom: 1px solid var(--gold-solid);
        }

        .icon-box {
            background: var(--dark-accent) !important;
            color: var(--gold-solid) !important;
            border: 1px solid var(--gold-solid);
            font-size: 1.8rem;
            width: 70px; height: 70px;
            display: flex; align-items: center; justify-content: center;
            transform: rotate(45deg);
            box-shadow: 0 0 20px rgba(197, 160, 89, 0.2);
            margin-right: 30px !important;
        }
        .icon-box i { transform: rotate(-45deg); }

        /* --- REVIEW CARDS HEXAGON --- */
        .review-card {
            background: rgba(20, 20, 20, 0.8);
            border: 1px solid var(--glass-border);
            padding: 40px;
            clip-path: polygon(5% 0%, 95% 0%, 100% 50%, 95% 100%, 5% 100%, 0% 50%);
            transition: 0.5s;
        }

        /* --- FOOTER & BUTTON --- */
        footer {
            background: #000;
            border-top: 2px solid var(--gold-solid);
            padding: 80px 0 40px;
        }

        #btnKeAtas {
            background: var(--gold-lux);
            border-radius: 50%;
            width: 55px; height: 55px;
            color: #000;
            box-shadow: 0 0 20px rgba(212,175,55,0.5);
            z-index: 1000;
        }

        #liveClock {
            color: var(--gold-light) !important;
            font-family: 'Courier New', monospace;
            font-weight: 700;
            letter-spacing: 2px;
            background: rgba(212,175,55,0.1);
            padding: 5px 15px !important;
            border-radius: 20px;
        }

        .social-icons {
            display: flex;
            gap: 20px; 
            align-items: center;
        }

        .social-icons a {
            color: #ffffff;         
            font-size: 24px;         
            text-decoration: none;   
            transition: opacity 0.3s ease; 
        }

        .social-icons a:hover {
            color: #d4af37;
        }

        
    </style>
</head>

<body>
    <div class="page-transition-overlay"></div>

    <div id="loader-wrapper">
        <div class="loader-ring">
            <span></span>
            <span></span>
            <img src="asset/CP.jpeg" class="loader-logo-inner" alt="Logo">
        </div>
        <div class="loading-text">Eksplorasi Tanpa Batas</div>
        <div class="loader-bar-container">
            <div class="loader-bar-fill"></div>
        </div>
    </div>
    <div id="custom-cursor"></div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="asset/CP.jpeg" alt="Logo" width="45" class="mr-2">
                WISATA DESTINASI 
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="destinasi.php">Destinasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="faq.php">Pertanyaan</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="hasil_pesan.php">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li> 
                    <li class="nav-item ml-lg-3">
                        <a class="btn btn-primary btn-sm" href="login.php">Admin</a>
                    </li>
                    <li class="nav-item d-flex align-items-center live-clock-wrapper ml-lg-3">
                        <span id="liveClock" class="nav-link">00:00:00</span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="heroCarousel" class="carousel slide carousel-fade" data-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="asset/ampat.jpg" class="d-block w-100" alt="Raja Ampat">
                <div class="carousel-caption d-none d-md-block">
                    <h5>RAJA AMPAT</h5>
                    <p class="lead">Mahakarya Alam yang Tersembunyi di Ujung Timur Nusantara.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="asset/bromo2.jpg" class="d-block w-100" alt="Bromo">
                <div class="carousel-caption d-none d-md-block">
                    <h5>GUNUNG BROMO</h5>
                    <p class="lead">Menikmati Kemegahan Cakrawala Vulkanik dari Titik Tertinggi yang Eksklusif.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="asset/tahura.jpg" class="d-block w-100" alt="Pangandaran">
                <div class="carousel-caption d-none d-md-block">
                    <h5>TAHURA SULTAN ADAM</h5>
                    <p class="lead">Puncak perbukitan dengan pemandangan awan menawarkan ketenangan eksklusif.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container" id="destinasi">
        <div class="search-wrapper">
            <div class="search-container">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari Destinasi Impian Anda..." onkeyup="filterDestinations()">
                <button class="btn" onclick="filterDestinations()">Cari</button>
            </div>
        </div>

        <div class="text-center mb-5 reveal">
            <h2 class="text-white">DESTINASI EKSKLUSIF</h2>
            <div style="width: 100px; height: 3px; background: var(--gold-lux); margin: 20px auto;"></div>
        </div>

        <div class="row" id="destinationList">
            <div class="col-md-4 mb-5 destinasi-card reveal">
                <div class="card">
                    <img src="asset/raja.jpg" class="card-img-top" alt="Raja Ampat">
                    <div class="card-body">
                        <h5 class="card-title">Raja Ampat</h5>
                        <p class="small text-muted">Surga terakhir di bumi. Rasakan mahakarya alam.</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span style="color:var(--gold-solid); font-weight:700">Rp 5.000.000</span>
                            <a href="form_pesan.php?tujuan=Raja Ampat" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-5 destinasi-card reveal">
                <div class="card">
                    <img src="asset/bromo.jpg" class="card-img-top" alt="Bromo">
                    <div class="card-body">
                        <h5 class="card-title">Gunung Bromo</h5>
                        <p class="small text-muted">Sebuah perjalanan mistis ke jantung vulkanik Jawa.</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span style="color:var(--gold-solid); font-weight:700">Rp 3.000.000</span>
                            <a href="form_pesan.php?tujuan=Gunung Bromo" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-5 destinasi-card reveal">
                <div class="card">
                    <img src="asset/komodo.jpg" class="card-img-top" alt="Komodo">
                    <div class="card-body">
                        <h5 class="card-title">Pulau Komodo</h5>
                        <p class="small text-muted">Keajaiban Dunia yang Menyimpan Pesona Alam dan Satwa Langka</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span style="color:var(--gold-solid); font-weight:700">Rp 4.000.000</span>
                            <a href="form_pesan.php?tujuan=Pulau Komodo" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-5 destinasi-card reveal">
                <div class="card">
                    <img src="asset/ciwidey.jpg" class="card-img-top" alt="Bandung">
                    <div class="card-body">
                        <h5 class="card-title">Ciwidey Bandung</h5>
                        <p class="small text-muted">Menikmati Kesejukan Alam dan Pesona Kawah Putih yang Ikonik</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span style="color:var(--gold-solid); font-weight:700">Rp 2.500.000</span>
                            <a href="form_pesan.php?tujuan=Bandung" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-5 destinasi-card reveal">
                <div class="card">
                    <img src="asset/tahura.jpg" class="card-img-top" alt="Tahura">
                    <div class="card-body">
                        <h5 class="card-title">Tahura Sultan Adam</h5>
                        <p class="small text-muted">Puncak perbukitan dengan pemandangan awan menawarkan ketenangan</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span style="color:var(--gold-solid); font-weight:700">Rp 1.500.000</span>
                            <a href="form_pesan.php?tujuan=Tahura" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-5 destinasi-card reveal">
                <div class="card">
                    <img src="asset/dufgaler.jpeg" class="card-img-top" alt="Dufan">
                    <div class="card-body">
                        <h5 class="card-title">Dufan Jakarta</h5>
                        <p class="small text-muted">Dunia keajaiban dan kegembiraan. Nikmati pengalaman rekreasi kelas dunia.</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span style="color:var(--gold-solid); font-weight:700">Rp 2.800.000</span>
                            <a href="form_pesan.php?tujuan=Dufan" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-5 destinasi-card reveal">
                <div class="card">
                    <img src="asset/borob.jpg" class="card-img-top" alt="Borobudur">
                    <div class="card-body">
                        <h5 class="card-title">Candi Borobudur</h5>
                        <p class="small text-muted">Warisan agung dunia. Menelusuri jejak spiritualitas di tanah Yogyakarta.</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span style="color:var(--gold-solid); font-weight:700">Rp 3.500.000</span>
                            <a href="form_pesan.php?tujuan=Borobudur" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-5 destinasi-card reveal">
                <div class="card">
                    <img src="asset/bali.jpg" class="card-img-top" alt="Bali">
                    <div class="card-body">
                        <h5 class="card-title">Bali</h5>
                        <p class="small text-muted">Pulau para dewa. Tempat budaya bertemu dengan pantai-pantai mewah.</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span style="color:var(--gold-solid); font-weight:700">Rp 4.500.000</span>
                            <a href="form_pesan.php?tujuan=Bali" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-5 destinasi-card reveal">
                <div class="card">
                    <img src="asset/green.jpg" class="card-img-top" alt="Pangandaran">
                    <div class="card-body">
                        <h5 class="card-title">Cukang Taneuh</h5>
                        <p class="small text-muted">Deburan ombak yang tenang dan pemandangan matahari terbenam yang menakjubkan.</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span style="color:var(--gold-solid); font-weight:700">Rp 2.000.000</span>
                            <a href="form_pesan.php?tujuan=Pangandaran" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div id="noResults" style="display: none; width: 100%; min-height: 200px; flex-direction: column; align-items: center; justify-content: center; margin-top: 10px;">
                <i class="fas fa-search-minus" style="font-size: 3rem; color: #d4af37; opacity: 0.5;"></i>
                <p style="color: #d4af37; font-family: 'Cinzel', serif; letter-spacing: 2px; text-transform: uppercase; font-weight: 700; margin-top: 10px; margin-bottom: 5px;">
                    Destinasi tidak ditemukan
                </p>
                <small class="text-muted" style="letter-spacing: 1px;">Coba gunakan kata kunci lain</small>
            </div>
            
        </div>
    </div>

    <div class="container-fluid why-choose-us py-5 mt-5 reveal">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="mb-5" style="color: var(--gold-solid);">LAYANAN ISTIMEWA</h2>

                    <div class="d-flex mb-4 align-items-center">
                        <div class="icon-box"><i class="fas fa-map-marked-alt"></i></div>
                        <div>
                            <h5 class="text-white mb-1">Destinasi Terkurasi</h5>
                            <p class="small text-muted mb-0">Kami hanya menyediakan paket wisata pilihan yang telah terverifikasi keamanan dan kenyamanannya.</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4 align-items-center">
                        <div class="icon-box"><i class="fas fa-headset"></i></div>
                        <div>
                            <h5 class="text-white mb-1">Layanan 24/7 Support</h5>
                            <p class="small text-muted mb-0">Tim kami siap membantu kebutuhan perjalanan Anda kapan saja, mulai dari proses pemesanan hingga pendampingan.</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4 align-items-center">
                        <div class="icon-box"><i class="fas fa-hand-holding-usd"></i></div>
                        <div>
                            <h5 class="text-white mb-1">Harga Transparan & Kompetitif</h5>
                            <p class="small text-muted mb-0">Tidak ada biaya tersembunyi. Semua rincian biaya paket wisata Anda dijelaskan secara transparan.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 text-center">
                     <img src="asset/CP.jpeg" class="img-fluid rounded-circle" style="border: 3px solid var(--gold-solid); max-width: 350px; box-shadow: 0 0 50px rgba(212,175,55,0.3);" alt="Luxury">
                </div>
            </div>
        </div>
    </div>

   <div class="container py-5" id="ulasan">
    <div class="text-center mb-5 reveal">
        <h2 class="text-white">PENGALAMAN PELANGGAN</h2>
        <div style="width: 100px; height: 3px; background: var(--gold-lux); margin: 20px auto;"></div>
    </div>

    <div id="reviewCarousel" class="carousel slide reveal" data-ride="carousel" data-interval="5000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="review-card">
                            <div class="mb-3 text-warning"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="small text-muted">"Layanan luar biasa. Raja Ampat menjadi momen terbaik hidup saya bersama Travel-Gold."</p>
                            <hr style="border-top: 1px solid rgba(212,175,55,0.1);">
                            <h6 class="text-white mb-0">Aditya Pratama</h6>
                            <span class="small" style="color: var(--gold-solid);">Elite Member</span>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="review-card">
                            <div class="mb-3 text-warning"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="small text-muted">"Kemewahan sejati. Sangat puas dengan pilihan hotel dan pemandu wisatanya yang profesional."</p>
                            <hr style="border-top: 1px solid rgba(212,175,55,0.1);">
                            <h6 class="text-white mb-0">Santi Wijaya</h6>
                            <span class="small" style="color: var(--gold-solid);">Luxury Traveler</span>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="review-card">
                            <div class="mb-3 text-warning"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="small text-muted">"Pulau Komodo dengan kapal phinisi pribadi adalah pengalaman yang tak tertandingi."</p>
                            <hr style="border-top: 1px solid rgba(212,175,55,0.1);">
                            <h6 class="text-white mb-0">Budi Santoso</h6>
                            <span class="small" style="color: var(--gold-solid);">Platinum Client</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="carousel-item">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="review-card">
                            <div class="mb-3 text-warning"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="small text-muted">"Eksplorasi Bromo yang sangat privat. Tidak perlu beratur dan fasiliti jeep sangat premium."</p>
                            <hr style="border-top: 1px solid rgba(212,175,55,0.1);">
                            <h6 class="text-white mb-0">Rendra Kusuma</h6>
                            <span class="small" style="color: var(--gold-solid);">Business Traveler</span>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="review-card">
                            <div class="mb-3 text-warning"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="small text-muted">"Bali senantiasa indah, tetapi dengan pasukan ini, saya menemui sisi tersembunyi yang tenang."</p>
                            <hr style="border-top: 1px solid rgba(212,175,55,0.1);">
                            <h6 class="text-white mb-0">Maya Indah</h6>
                            <span class="small" style="color: var(--gold-solid);">Gold Member</span>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="review-card">
                            <div class="mb-3 text-warning"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="small text-muted">"Green Canyon benar-benar estetik. Pengambilan tepat pada masanya dan makanannya juara!"</p>
                            <hr style="border-top: 1px solid rgba(212,175,55,0.1);">
                            <h6 class="text-white mb-0">Farhan Alatas</h6>
                            <span class="small" style="color: var(--gold-solid);">Adventure Seeker</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <a class="carousel-control-prev" href="#reviewCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </a>
        <a class="carousel-control-next" href="#reviewCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon"></span>
        </a>
    </div>
</div>

    <footer>
        <div class="container" id="kontak">
            <div class="row mb-5">
                <div class="col-md-6 mb-3">
                    <h5 style="color: #d4af37;">Tentang Kami</h5>
                    <p>Kami adalah mitra perjalanan terpercaya yang siap membawa Anda menjelajahi setiap sudut eksotis nusantara dengan kenyamanan terbaik.</p>
                </div>

                <div class="col-md-6 mb-3">
                    <h5 style="color: #d4af37;">Ikuti Kami</h5>
                    <p>Temukan inspirasi liburan lainnya di media sosial kami:</p>
                    <div class="d-flex justify-content-start">
                        <div class="footer-section">
                            <div class="social-icons">
                                <a href="#" class="btn-instagram"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="btn-tiktok"><i class="fab fa-tiktok"></i></a>
                                <a href="#" class="btn-facebook"><i class="fab fa-facebook"></i></a>
                                <a href="mailto:email@anda.com" class="btn-email"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="mt-3 mb-2" style="border: 0; border-top: 1px solid #d4af37; opacity: 1;">

            <div class="row mt-5">
                <div class="col-12 text-center">
                    <p>&copy; 2026 CP KELOMPOK A. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    

    <button onclick="topFunction()" id="btnKeAtas" class="btn fixed-bottom mb-4 mr-4 ml-auto" style="display:none;"><i class="fas fa-arrow-up"></i></button>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <script>
        // 1. Enhanced Page Transition & Loading Handler
        window.addEventListener('DOMContentLoaded', () => {
            const overlay = document.querySelector('.page-transition-overlay');
            overlay.classList.add('on-load');
        });

        window.addEventListener('load', function() {
            const loader = document.getElementById('loader-wrapper');
            const loadingText = document.querySelector('.loading-text');
            const originalText = loadingText.textContent;
            loadingText.textContent = '';
            let i = 0;

            // Typewriter Effect for Loader
            function typeWriter() {
                if (i < originalText.length) {
                    loadingText.textContent += originalText.charAt(i);
                    i++;
                    setTimeout(typeWriter, 80);
                }
            }
            typeWriter();

            setTimeout(() => {
                loader.classList.add('loader-finish');
                document.body.style.overflowY = 'auto';
            }, 2500); 
        });

        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', e => {
                const href = link.getAttribute('href');
                if (href && !href.startsWith('#') && !href.startsWith('javascript') && link.target !== '_blank') {
                    e.preventDefault();
                    const overlay = document.querySelector('.page-transition-overlay');
                    overlay.classList.remove('on-load');
                    overlay.classList.add('active');
                    setTimeout(() => {
                        window.location.href = href;
                    }, 800);
                }
            });
        });

        // 2. Custom Cursor Handler with Trail
        const cursor = document.getElementById('custom-cursor');
        document.addEventListener('mousemove', e => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';

            // Create Trail
            const trail = document.createElement('div');
            Object.assign(trail.style, {
                position: 'fixed',
                top: e.clientY + 'px',
                left: e.clientX + 'px',
                width: '6px',
                height: '6px',
                background: 'var(--gold-light)',
                borderRadius: '50%',
                pointerEvents: 'none',
                zIndex: '10001',
                opacity: '0.5',
                transition: 'all 0.5s ease-out'
            });
            document.body.appendChild(trail);
            setTimeout(() => {
                trail.style.transform = 'scale(0) translateY(15px)';
                trail.style.opacity = '0';
                setTimeout(() => trail.remove(), 500);
            }, 50);
        });

        document.querySelectorAll('a, button, .card').forEach(el => {
            el.addEventListener('mouseenter', () => {
                cursor.style.transform = 'scale(2.5)';
                cursor.style.borderColor = 'white';
            });
            el.addEventListener('mouseleave', () => {
                cursor.style.transform = 'scale(1)';
                cursor.style.borderColor = 'var(--gold-solid)';
            });
        });

        // 3. Magnetic Button Effect
        const magneticElements = document.querySelectorAll('.btn-primary, .navbar-brand, .search-container button');
        magneticElements.forEach(el => {
            el.addEventListener('mousemove', e => {
                const pos = el.getBoundingClientRect();
                const x = e.clientX - pos.left - pos.width / 2;
                const y = e.clientY - pos.top - pos.height / 2;
                el.style.transform = `translate(${x * 0.3}px, ${y * 0.3}px)`;
            });
            el.addEventListener('mouseleave', () => {
                el.style.transform = 'translate(0, 0)';
            });
        });

        // 4. Scroll Reveal Handler
        function reveal() {
            var reveals = document.querySelectorAll(".reveal");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                var elementVisible = 100;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                }
            }
        }
        window.addEventListener("scroll", reveal);

        // 5. Live Clock
        function updateClock() {
            const now = new Date();
            const timeString = now.getHours().toString().padStart(2, '0') + ":" + 
                               now.getMinutes().toString().padStart(2, '0') + ":" + 
                               now.getSeconds().toString().padStart(2, '0');
            const clockEl = document.getElementById('liveClock');
            if(clockEl) clockEl.textContent = timeString;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // 6. Search Filter
        function filterDestinations() {
            let input = document.getElementById('searchInput').value.toLowerCase();
            let cards = document.getElementsByClassName('destinasi-card');
            let noResultsElement = document.getElementById('noResults');
            let found = false;

            if (input === "") {
            noResultsElement.style.setProperty('display', 'none', 'important'); 
        } else {
            noResultsElement.style.display = found ? "none" : "flex"; 
        }

        for (let i = 0; i < cards.length; i++) {
            let title = cards[i].querySelector('.card-title').innerText.toLowerCase();
            if (title.includes(input)) {
                cards[i].style.display = "";
                found = true;
            } else {
                cards[i].style.display = "none";
            }
        }

        if (noResultsElement) {
            noResultsElement.style.display = found ? "none" : "flex";
        }
}

        // 7. Back to Top
        window.onscroll = function() {
            let btn = document.getElementById("btnKeAtas");
            if (document.body.scrollTop > 500 || document.documentElement.scrollTop > 500) {
                btn.style.display = "block";
            } else {
                btn.style.display = "none";
            }
            reveal();
        };
        function topFunction() { window.scrollTo({top: 0, behavior: 'smooth'}); }
    </script>
</body>
</html>