<?php 
include 'koneksi.php'; 

function get_youtube_embed($url) {
    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
        return "https://www.youtube.com/embed/" . $match[1] . "?rel=0&modestbranding=1&autohide=1&showinfo=0&controls=1";
    }
    return "";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/jpeg" href="asset/CP.jpeg">
    <title>DESTINASI</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Playfair+Display:ital,wght@0,700;1,900&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette Emas Mewah */
            --gold-gradient: linear-gradient(135deg, #a67c00 0%, #bf9b30 25%, #ffbf00 50%, #bf9b30 75%, #a67c00 100%);
            --gold-soft: #c5a059;
            --obsidian-black: #080808;
            --glass-bg: rgba(20, 20, 20, 0.7);
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--obsidian-black);
            color: #f1f1f1;
            letter-spacing: 0.5px;
        }

        /* Navbar Transparan & Mahal */
        .navbar {
            background: rgba(8, 8, 8, 0.9) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.3);
            padding: 1.2rem 0;
        }

        .navbar-brand {
            font-family: 'Cinzel Decorative', cursive;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
            font-size: 1.8rem;
            text-shadow: 0px 5px 10px rgba(0,0,0,0.2);
        }

        /* Hero Header */
        .hero-luxury {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.9)), url('asset/raja.jpg');
            background-size: cover;
            background-attachment: fixed;
            height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 2px solid var(--gold-soft);
        }

        .hero-luxury h1 {
            font-family: 'Cinzel Decorative', cursive;
            font-size: 4rem;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 10px;
            text-transform: uppercase;
        }

        /* Desain Card Modern Luxury */
        .luxury-card {
            background: var(--glass-bg);
            border: 1px solid rgba(197, 160, 89, 0.2);
            margin-bottom: 100px;
            box-shadow: 0 40px 100px rgba(0,0,0,0.8);
            transition: all 0.5s cubic-bezier(0.25, 1, 0.5, 1);
            position: relative;
        }

        .luxury-card:hover {
            transform: translateY(-15px);
            border: 1px solid var(--gold-soft);
            box-shadow: 0 50px 120px rgba(166, 124, 0, 0.15);
        }

        .img-container {
            height: 600px;
            overflow: hidden;
            position: relative;
        }

        .luxury-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7) contrast(1.1);
            transition: 1.5s ease;
        }

        .luxury-card:hover img {
            transform: scale(1.08);
            filter: brightness(0.9);
        }

        /* Badge Harga Melayang */
        .price-tag {
            position: absolute;
            top: 40px;
            right: -10px;
            background: var(--gold-gradient);
            color: #000;
            padding: 12px 40px;
            font-weight: 900;
            z-index: 10;
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            box-shadow: -10px 10px 30px rgba(0,0,0,0.5);
            clip-path: polygon(0 0, 100% 0, 100% 100%, 15% 100%);
        }

        /* Informasi Destinasi */
        .info-content { padding: 60px; }

        .dest-title {
            color: var(--gold-soft);
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 900;
            font-style: italic;
            margin-bottom: 25px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }

        .location-badge {
            color: var(--gold-soft);
            letter-spacing: 5px;
            text-transform: uppercase;
            font-size: 0.75rem;
            margin-bottom: 15px;
            display: block;
            border-left: 2px solid var(--gold-soft);
            padding-left: 15px;
        }

        /* Maps Modern Dark */
        .map-wrapper {
            height: 250px;
            border-top: 1px solid rgba(197, 160, 89, 0.3);
            /* Efek Modern pada Map */
            filter: invert(90%) hue-rotate(180deg) brightness(0.6) contrast(1.5);
            transition: 0.5s;
        }

        .map-wrapper:hover { filter: invert(0) brightness(1); }

        /* Video Frame */
        .video-wrapper {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            background: #000;
            border: 5px solid #1a1a1a;
            box-shadow: 0 15px 40px rgba(0,0,0,0.7);
            margin-top: 40px;
        }

        .video-wrapper iframe {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
        }

        footer {
            background: #000;
            border-top: 1px solid var(--gold-soft);
            padding: 80px 0;
            text-align: center;
        }

        .footer-logo {
            font-family: 'Cinzel Decorative', cursive;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">Koleksi Eksklusif</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link text-white small px-3" href="index.php">Beranda</a></li>
                    <li class="nav-item active"><a class="nav-link px-3" href="destinasi.php" style="color: var(--gold-soft) !important; font-weight:bold;">Destinasi</a></li>
                    <li class="nav-item"><a class="nav-link text-white small px-3" href="hasil_pesan.php">Pesanan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-luxury text-center">
        <div class="container">
            <h1 class="m-0">MAHAKARYA WISATA</h1>
            <p style="color: var(--gold-soft); letter-spacing: 8px;" class="small mt-3">Kurasi Perjalanan Mewah Nusantara</p>
        </div>
    </div>

    <div class="container" style="margin-top: -100px; position: relative; z-index: 10;">
        <div class="row">
            <?php
            $query = "SELECT * FROM destinasi ORDER BY id_destinasi DESC";
            $result = mysqli_query($conn, $query);

            while($d = mysqli_fetch_array($result)) {
                $link_yt = ""; 
                $nama_low = strtolower($d['nama_destinasi']);
                
                // Logika Video (Tetap seperti struktur Anda)
                if(strpos($nama_low, 'bali') !== false) $link_yt = "https://youtu.be/BFS9n4B_2xA?si=-nYSSLHDMskDcQzi";
                elseif(strpos($nama_low, 'raja ampat') !== false) $link_yt = "https://youtu.be/5neokWSYYzw?si=4lss2Fg7hRWRE9o_";
                elseif(strpos($nama_low, 'lakeside') !== false) $link_yt = "https://youtu.be/AiIwoYz1kd0?si=h4K8zb61UHseVx4T";
                elseif(strpos($nama_low, 'sultan adam') !== false) $link_yt = "https://youtu.be/gyyy9lC91wY?si=f2ql8YnLWRKmJumc";
                elseif(strpos($nama_low, 'green canyon') !== false) $link_yt = "https://youtu.be/v3IuPvshbLY?si=dlYsJgtP_VnBUKqx";
                elseif(strpos($nama_low, 'bromo') !== false) $link_yt = "https://youtu.be/YKK5pxxExOs?si=JNI5FNXSekoQ-icV";
                
                $embed_final = get_youtube_embed($link_yt);
            ?>
            <div class="col-lg-12">
                <div class="luxury-card">
                    <div class="row no-gutters">
                        <div class="col-md-7">
                            <div class="img-container">
                                <div class="price-tag">Rp <?php echo number_format($d['harga'], 0, ',', '.'); ?></div>
                                <img src="asset/<?php echo $d['gambar']; ?>" alt="<?php echo $d['nama_destinasi']; ?>">
                            </div>
                            <div class="map-wrapper">
                                <iframe width="100%" height="100%" frameborder="0" src="https://maps.google.com/maps?q=<?php echo urlencode($d['nama_destinasi']); ?>&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
                            </div>
                        </div>
                        
                        <div class="col-md-5 d-flex flex-column justify-content-center">
                            <div class="info-content">
                                <span class="location-badge"><?php echo $d['lokasi']; ?></span>
                                <h2 class="dest-title"><?php echo $d['nama_destinasi']; ?></h2>
                                <p style="color: #999; line-height: 2; font-size: 0.95rem; text-align: justify;">
                                    <?php echo $d['deskripsi']; ?>
                                </p>
                                
                                <div style="border-top: 1px solid rgba(197, 160, 89, 0.2); margin-top: 40px; padding-top: 30px;">
                                    <h6 style="color: var(--gold-soft); font-family: 'Cinzel Decorative'; font-size: 0.75rem; letter-spacing: 5px;">CINEMATIC PREVIEW</h6>
                                    
                                    <?php if(!empty($embed_final)): ?>
                                    <div class="video-wrapper">
                                        <iframe src="<?php echo $embed_final; ?>" frameborder="0" allowfullscreen></iframe>
                                    </div>
                                    <?php else: ?>
                                        <p class="small italic text-muted mt-3">Preview unavailable for this destination.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <!-- <footer>
        <div class="container">
            <div class="footer-logo mb-3">CP KELOMPOK A DESTINASI</div>
            <p style="letter-spacing: 5px; color: #555;" class="small">KETEPATAN · KEMEWAHAN · WARISAN</p>
            <div style="height: 1px; width: 100px; background: var(--gold-soft); margin: 30px auto;"></div>
            <small style="color: #333;">© 2026 Kelompok A. ALL RIGHTS RESERVED.</small>
        </div>
    </footer> -->

</body>
</html>