<?php
include '../koneksi.php';
session_start(); // Wajib di baris paling atas[cite: 10]
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/jpeg" href="../asset/CP.jpeg">
    <title>Halaman admin</title>
    
    <!-- Import Google Fonts Luxury[cite: 11] -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --gold-gradient: linear-gradient(135deg, #d4af37 0%, #f1e5c2 50%, #b8860b 100%);
            --gold-solid: #d4af37; 
            --dark-deep: #0a0a0a; 
            --dark-accent: #161616;
            --text-gray: #a0a0a0;
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--dark-deep); 
            color: #ffffff; 
            overflow-x: hidden;
        }

        h1, h2, h3, .brand-text, .nav-link {
            font-family: 'Cinzel', serif; /* Font klasik mewah */
        }

        /* Sidebar Styling - Sharp & High Contrast */
        .sidebar { 
            background-color: var(--dark-accent); 
            border-right: 1px solid rgba(212, 175, 55, 0.3); 
            height: 100vh; 
            position: fixed; 
            width: 280px; 
            z-index: 1000;
            box-shadow: 10px 0 30px rgba(0,0,0,0.5);
        }

        .sidebar .brand-wrapper {
            padding: 3rem 1.5rem;
            text-align: center;
            background: rgba(212, 175, 55, 0.03);
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        }

        .brand-text {
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
            letter-spacing: 5px;
            font-size: 1.8rem;
            margin: 0;
        }

        .nav-link { 
            color: var(--text-gray); 
            padding: 1.2rem 2rem; 
            margin: 0;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 400;
            letter-spacing: 2px;
            font-size: 0.8rem;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(255,255,255,0.02);
        }

        .nav-link i {
            transition: transform 0.3s;
            color: var(--gold-solid);
        }

        .nav-link:hover { 
            color: #ffffff; 
            background: rgba(212, 175, 55, 0.08);
            padding-left: 2.5rem;
        }

        .nav-link:hover i {
            transform: scale(1.2);
        }

        .nav-link.active { 
            background: rgba(212, 175, 55, 0.1) !important;
            color: var(--gold-solid) !important;
            border-right: 4px solid var(--gold-solid);
        }

        /* Main Content Styling */
        .main-content { 
            margin-left: 280px; 
            background: var(--dark-deep);
            min-height: 100vh;
        }

        /* Top Header Luxury */
        .top-header {
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            padding: 1.5rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Content Wrapper Tajam */
        .content-body {
            padding: 3rem;
        }

        .content-wrapper { 
            background: var(--dark-accent); 
            padding: 3rem; 
            border: 1px solid rgba(212, 175, 55, 0.15);
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.6);
        }

        /* Ornamen Emas di Sudut (Aksen Tajam) */
        .content-wrapper::before {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 50px; height: 50px;
            border-top: 3px solid var(--gold-solid);
            border-left: 3px solid var(--gold-solid);
        }

        .btn-logout {
            background: transparent;
            border: 1px solid var(--gold-solid);
            color: var(--gold-solid);
            padding: 12px;
            text-transform: uppercase;
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: 0.7rem;
            letter-spacing: 3px;
            transition: 0.5s;
            margin-top: 2rem;
        }

        .btn-logout:hover {
            background: var(--gold-gradient);
            color: var(--dark-deep);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--dark-deep); }
        ::-webkit-scrollbar-thumb { background: var(--gold-solid); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand-wrapper">
            <h4 class="brand-text">HALAMAN ADMIN</h4>
            <div style="height: 1px; width: 50px; background: var(--gold-solid); margin: 10px auto;"></div>
        </div>
        <nav class="mt-2">
            <a href="index.php?page=beranda" class="nav-link <?= (!isset($_GET['page']) || $_GET['page']=='beranda')?'active':'' ?>">
                <i class="fas fa-layer-group mr-3"></i> HALAMAN UTAMA
            </a>
            <a href="index.php?page=daftar_pesan" class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='daftar_pesan')?'active':'' ?>">
                <i class="fas fa-gold mr-3"></i> DAFTAR PESANAN
            </a>

            <a href="index.php?page=pending_konfirm" class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='pending_konfirm')?'active':'' ?>">
                <i class="fas fa-gold mr-3"></i> MENUNGGU KONFIRMASI
            </a>

            <a href="index.php?page=chatcs" class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='chatcs')?'active':'' ?>">
                <i class="fas fa-crown mr-3"></i> Konfirmasi Laporan Bukti Transfer
            </a>
            <a href="index.php?page=laporankontak" class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='laporankontak')?'active':'' ?>">
                <i class="fas fa-gem mr-3"></i> PESAN PELANGGAN
            </a>
            
            <div class="px-4">
                <a href="logout.php" class="btn btn-block btn-logout">
                    <i class="fas fa-power-off mr-2"></i> Keluar
                </a>
            </div>
        </nav>
    </div>

    <div class="main-content">
        <!-- <header class="top-header">
            <div class="d-flex align-items-center">
                <div style="width: 3px; height: 20px; background: var(--gold-solid); margin-right: 15px;"></div>
                <span class="text-uppercase small font-weight-bold" style="letter-spacing: 4px; color: var(--gold-solid);">
                    PUSAT KENDALI CP KELOMPOK A
                </span>
            </div>
            <div class="user-profile small" style="letter-spacing: 2px;">
                <i class="fas fa-shield-halved text-warning mr-2"></i> SECURE ACCESS: <span class="text-white">Kelompok A ADMIN</span>
            </div>
        </header> -->

        <div class="content-body">
            <div class="content-wrapper">
                <?php
                $page = $_GET['page'] ?? 'beranda';
                switch ($page) {
                    case 'beranda': include 'dashboard.php'; break;
                    case 'daftar_pesan': include 'data-pesan/daftar_pesan.php'; break;
                    case 'pending_konfirm': include 'data-pesan/pending_konfirm.php'; break;
                    case 'chatcs': include 'chatcs.php'; break;
                    case 'editpesan': include 'edit.php'; break;
                    case 'laporankontak': include 'laporan_kontak.php'; break; 
                    default: include 'dashboard.php';
                }
                ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>