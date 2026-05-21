<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/jpeg" href="asset/CP.jpeg">
    <title>Galeri Destinasi | Destinasi Dokumentasi</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* --- DESIGN SYSTEM (Sama dengan index) --- */
        :root {
            --gold-lux: conic-gradient(from 180deg at 50% 50%, #b38728 0deg, #fcf6ba 60deg, #bf953f 120deg, #fbf5b7 180deg, #aa771c 240deg, #fcf6ba 300deg, #b38728 360deg);
            --gold-solid: #d4af37;
            --dark-deep: #050505;
            --glass: rgba(10, 10, 10, 0.8);
            --glass-border: rgba(212, 175, 55, 0.2);
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--dark-deep);
            background-image: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #050505 100%);
            color: #e0e0e0;
            overflow-x: hidden;
        }

        /* --- PAGE TRANSITION --- */
        .page-transition-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: var(--gold-lux);
            z-index: 10001;
            transform: translateY(100%);
            transition: transform 0.8s cubic-bezier(0.77, 0, 0.175, 1);
        }
        .page-transition-overlay.on-load { transform: translateY(-100%); transition: transform 1s cubic-bezier(0.77, 0, 0.175, 1); }
        .page-transition-overlay.active { transform: translateY(0); }

        h1, h2, .navbar-brand { font-family: 'Cinzel', serif; letter-spacing: 3px; text-transform: uppercase; }

        .navbar {
            background: var(--glass) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
        }

        /* --- GALLERY GRID STYLE --- */
        .gallery-container { padding: 100px 0; }
        
        .gallery-item {
            position: relative;
            overflow: hidden;
            margin-bottom: 30px;
            border: 1px solid var(--glass-border);
            aspect-ratio: 1 / 1;
            cursor: pointer;
            transition: 0.5s;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(100%) brightness(60%);
            transition: 0.8s cubic-bezier(0.2, 1, 0.3, 1);
        }

        .gallery-item:hover img {
            filter: grayscale(0%) brightness(100%);
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            bottom: -100%;
            left: 0;
            width: 100%;
            padding: 20px;
            background: linear-gradient(transparent, rgba(0,0,0,0.9));
            transition: 0.5s;
            text-align: center;
        }

        .gallery-item:hover .gallery-overlay { bottom: 0; }
        
        .gallery-overlay span {
            color: var(--gold-solid);
            font-weight: 700;
            letter-spacing: 2px;
            font-size: 0.8rem;
        }

        .reveal { opacity: 0; transform: translateY(30px); transition: 1s; }
        .reveal.active { opacity: 1; transform: translateY(0); }

        footer { border-top: 2px solid var(--gold-solid); padding: 60px 0; background: #000; }
    </style>
</head>

<body>
    <div class="page-transition-overlay"></div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="asset/CP.jpeg" alt="Logo" width="45" class="mr-2" style="border-radius:50%">
                WISATA DESTINASI
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="destinasi.php">Destinasi</a></li>
                    <li class="nav-item active"><a class="nav-link" href="galeri.php" style="color: var(--gold-solid) !important;">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container gallery-container">
        <div class="text-center mb-5 reveal">
            <h2 class="text-white">KOLEKSI GALERI TERBAIK</h2>
            <div style="width: 80px; height: 2px; background: var(--gold-lux); margin: 20px auto;"></div>
            <p class="text-muted">Keindahan yang tertangkap kamera dari sudut-sudut terbaik nusantara.</p>
        </div>

        <div class="row">
            <div class="col-md-4 col-6 reveal">
                <div class="gallery-item">
                    <img src="asset/raj.jpg" alt="Raja Ampat">
                    <div class="gallery-overlay"><span>RAJA AMPAT</span></div>
                </div>
            </div>
            <div class="col-md-4 col-6 reveal">
                <div class="gallery-item">
                    <img src="asset/bro.jpeg" alt="Bromo">
                    <div class="gallery-overlay"><span>BROMO SUNRISE</span></div>
                </div>
            </div>
            <div class="col-md-4 col-6 reveal">
                <div class="gallery-item">
                    <img src="asset/ball.jpg" alt="Bali">
                    <div class="gallery-overlay"><span>BALI VIBES</span></div>
                </div>
            </div>
            <div class="col-md-4 col-6 reveal">
                <div class="gallery-item">
                    <img src="asset/komodo1.png" alt="Komodo">
                    <div class="gallery-overlay"><span>KOMODO ISLAND</span></div>
                </div>
            </div>
            <div class="col-md-4 col-6 reveal">
                <div class="gallery-item">
                    <img src="asset/canyon1.jpg" alt="Pangandaran">
                    <div class="gallery-overlay"><span>GREEN CANYON</span></div>
                </div>
            </div>
            <div class="col-md-4 col-6 reveal">
                <div class="gallery-item">
                    <img src="asset/ciwidey1.jpg" alt="Ciwidey">
                    <div class="gallery-overlay"><span>CIWIDEY MIST</span></div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container text-center">
            <p>&copy; 2026 CP KELOMPOK A. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script>
        // Transisi Halaman
        window.addEventListener('DOMContentLoaded', () => {
            document.querySelector('.page-transition-overlay').classList.add('on-load');
        });

        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', e => {
                const href = link.getAttribute('href');
                if (href && !href.startsWith('#')) {
                    e.preventDefault();
                    const overlay = document.querySelector('.page-transition-overlay');
                    overlay.classList.remove('on-load');
                    overlay.classList.add('active');
                    setTimeout(() => { window.location.href = href; }, 800);
                }
            });
        });

        // Scroll Reveal
        function reveal() {
            var reveals = document.querySelectorAll(".reveal");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                if (elementTop < windowHeight - 50) {
                    reveals[i].classList.add("active");
                }
            }
        }
        window.addEventListener("scroll", reveal);
        window.onload = reveal;
    </script>
</body>
</html>