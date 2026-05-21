<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KONTAK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --gold: #d4af37;
            --dark-luxury: #1a1a1a;
            --soft-gold: #f1d592;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: var(--dark-luxury);
            overflow-x: hidden;
        }

        /* --- Hero Section --- */
        .contact-hero {
            background: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), 
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80');
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            border-bottom: 5px solid var(--gold);[cite: 12]
        }

        .contact-hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            letter-spacing: -1px;
            text-transform: uppercase;
        }

        /* --- Info Cards --- */
        .info-card {
            border: none;
            border-radius: 25px;
            padding: 40px;
            transition: all 0.4s ease;
            background: #fdfdfd;
            border: 1px solid #eee;
            height: 100%;
        }

        .info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(212, 175, 55, 0.1);
            border-color: var(--gold);
        }

        .icon-box {
            width: 70px;
            height: 70px;
            background: var(--dark-luxury);
            color: var(--gold);[cite: 12]
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            font-size: 1.8rem;
            margin-bottom: 25px;
        }

        /* --- Form Style --- */
        .contact-form-container {
            background: var(--dark-luxury);[cite: 12]
            border-radius: 40px;
            padding: 60px;
            color: white;
            margin-top: -100px;
            position: relative;
            z-index: 10;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
        }

        .form-control {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(212, 175, 55, 0.3);[cite: 12]
            border-radius: 15px;
            padding: 15px 20px;
            color: white;
            font-weight: 600;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.1);
            border-color: var(--gold);
            color: white;
            box-shadow: none;
        }

        .btn-gold {
            background: linear-gradient(135deg, #d4af37 0%, #f1d592 100%);
            color: #1a1a1a;
            border: none;
            border-radius: 15px;
            padding: 18px 40px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        .btn-gold:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.4);
        }

        /* --- Floating Back Button --- */
        .btn-back {
            position: fixed;
            top: 30px;
            left: 30px;
            z-index: 100;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 175, 55, 0.5);
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: var(--gold);
            color: #1a1a1a;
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

    <a href="index.php" class="btn-back"><i class="fas fa-arrow-left me-2"></i> KEMBALI</a>

    <section class="contact-hero">
        <div class="container">
            <h1>Hubungi Tim Ahli Kami</h1>
            <p class="lead opacity-75">Wujudkan perjalanan impian Anda dengan layanan konsultasi personal kami.</p>
        </div>
    </section>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="contact-form-container">
                    <div class="row g-5">
                        <div class="col-md-6">
                            <h2 class="fw-800 mb-4">Mulai Perjalanan Anda</h2>
                            <p class="text-white-50 mb-5">Silakan lengkapi formulir di bawah ini. Concierge kami akan menghubungi Anda dalam waktu kurang dari 24 jam.</p>
                            
                            <!-- Bagian Form di kontak_5.php -->
<form action="simpan_kontak.php" method="POST">
    <div class="mb-4">
        <label class="form-label small fw-bold text-uppercase opacity-75">Nama</label>
        <!-- Tambahkan name="nama" -->
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
    </div>
    <div class="mb-4">
        <label class="form-label small fw-bold text-uppercase opacity-75">Email</label>
        <!-- Tambahkan name="email" -->
        <input type="email" name="email" class="form-control" placeholder="email@domain.com" required>
    </div>
    <div class="mb-5">
        <label class="form-label small fw-bold text-uppercase opacity-75">Pesan</label>
        <!-- Tambahkan name="pesan" -->
        <textarea name="pesan" class="form-control" rows="4" placeholder="Apa yang bisa kami bantu?" required></textarea>
    </div>
    <button type="submit" class="btn btn-gold w-100">Kirim</button>
</form>
                        </div>

                        <div class="col-md-6 border-start border-secondary border-opacity-25 ps-md-5">
                            <h4 class="fw-700 mb-5 text-gold" style="color: var(--gold);">Kantor Pusat</h4>
                            
                            <div class="d-flex mb-4">
                                <div class="icon-box me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Alamat</h6>
                                    <p class="small text-white-50">Sudirman Central Business District (SCBD), Lantai 45, Jakarta Selatan.</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="icon-box me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Layanan 24/7</h6>
                                    <p class="small text-white-50">+62 813 1855 0329 (Anggi)</p>
                                </div>
                            </div>

                            <div class="mt-5 pt-5 border-top border-secondary border-opacity-25">
                                <h6 class="fw-bold mb-3">Ikuti Perjalanan Kami</h6>
                                <div class="d-flex gap-3">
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
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card text-center">
                    <div class="icon-box mx-auto"><i class="fas fa-shield-alt"></i></div>
                    <h5 class="fw-bold">Keamanan Terjamin</h5>
                    <p class="small text-muted">Setiap transaksi dan data pribadi Anda dilindungi dengan enkripsi tingkat tinggi.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card text-center">
                    <div class="icon-box mx-auto"><i class="fas fa-gem"></i></div>
                    <h5 class="fw-bold">Layanan Eksklusif</h5>
                    <p class="small text-muted">Akses ke destinasi tersembunyi yang tidak tersedia untuk publik umum.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card text-center">
                    <div class="icon-box mx-auto"><i class="fas fa-headset"></i></div>
                    <h5 class="fw-bold">Dukungan Personal</h5>
                    <p class="small text-muted">Satu manajer perjalanan khusus untuk setiap reservasi premium Anda.</p>
                </div>
            </div>
        </div>
    </div> -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>