<?php 
include 'koneksi.php'; // Memastikan koneksi ke database[cite: 4]
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PERTANYAAN</title>
    
    <!-- Resources -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;900&family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
    :root {
        --gold-lux: linear-gradient(135deg, #d4af37 0%, #f1e5c2 50%, #b8860b 100%);
        --gold-solid: #e5c05b; 
        --obsidian: #050505;
        --dark-card: #111111;
        --border-gold: rgba(229, 192, 91, 0.4);
        --text-bright: #ffffff;
        --text-muted: #bcbcbc;
    }

    body { 
        background-color: var(--obsidian);
        font-family: 'Poppins', sans-serif; 
        min-height: 100vh;
        color: var(--text-bright);
    }

    .navbar {
        background: rgba(0, 0, 0, 0.9) !important;
        backdrop-filter: blur(15px);
        border-bottom: 2px solid var(--gold-solid);
        padding: 1.5rem 0;
    }

    .navbar-brand {
        font-family: 'Cinzel', serif;
        color: var(--gold-solid) !important;
        letter-spacing: 3px;
        font-weight: 900;
    }

    .nav-link {
        color: var(--text-bright) !important;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 2px;
        font-weight: 600;
        margin-left: 20px;
        transition: 0.3s;
    }

    .nav-link:hover, .nav-link.active {
        color: var(--gold-solid) !important;
    }

    .hero-faq {
        background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('asset/bromo.jpg');
        background-size: cover;
        background-position: center;
        padding: 120px 0 80px 0;
        text-align: center;
        border-bottom: 1px solid var(--border-gold);
    }

    .page-title-lux {
        font-family: 'Cinzel', serif;
        color: var(--gold-solid);
        letter-spacing: 8px;
        text-transform: uppercase;
        font-weight: 900;
        font-size: 3rem;
        text-shadow: 0 4px 15px rgba(229, 192, 91, 0.3);
    }

    .faq-container {
        margin-top: -40px;
        margin-bottom: 100px;
    }

    .accordion-item {
        background: var(--dark-card) !important;
        border: 1px solid var(--border-gold) !important;
        margin-bottom: 20px;
        border-radius: 0 !important;
    }

    .accordion-button {
        background: var(--dark-card) !important;
        color: var(--gold-solid) !important;
        font-family: 'Playfair Display', serif;
        font-size: 1.25rem;
        font-weight: 700;
        padding: 25px;
        box-shadow: none !important;
        border-radius: 0 !important;
    }

    .accordion-button:not(.collapsed) {
        border-bottom: 1px solid var(--border-gold);
        background: rgba(229, 192, 91, 0.05) !important;
    }

    .accordion-button::after {
        filter: brightness(0) saturate(100%) invert(84%) sepia(29%) saturate(836%) hue-rotate(352deg) brightness(96%) contrast(89%);
    }

    .accordion-body {
        color: var(--text-muted);
        line-height: 1.8;
        font-size: 1rem;
        padding: 30px;
        background: rgba(255, 255, 255, 0.02);
    }

    .highlight-gold {
        color: var(--gold-solid);
        font-weight: 700;
    }

    .form-title {
        font-family: 'Cinzel', serif;
        color: #d4af37;
        font-weight: 700;
        letter-spacing: 3px;
    }

    .form-subtitle {
        font-family: 'Montserrat', sans-serif;
        color: #ffffff;
        opacity: 0.7;
        font-size: 0.95rem;
    }

    /* Styling Label dan Input */
    .custom-label {
        font-family: 'Montserrat', sans-serif;
        color: #d4af37;
        font-weight: 600;
        font-size: 0.75rem;
        text-uppercase;
        letter-spacing: 1px;
        display: block;
        margin-bottom: 5px;
    }

    .custom-input {
        background-color: transparent !important;
        border: none !important;
        border-bottom: 1px solid #333333 !important; /* Border tipis gelap */
        border-radius: 0 !important;
        color: #ffffff !important;
        padding: 10px 0 !important;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.9rem;
    }

    .custom-input:focus {
        box-shadow: none !important;
        border-bottom: 1px solid #d4af37 !important; /* Berubah emas saat aktif */
    }

    .custom-input::placeholder {
        color: #444444;
    }

    /* Styling Button */
    .btn-send-question {
        background-color: transparent;
        border: 1px solid #d4af37;
        color: #d4af37;
        padding: 12px 40px;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.8rem;
        letter-spacing: 2px;
        transition: all 0.3s ease;
        border-radius: 0; /* Kotak tegas agar senada dengan box FAQ */
    }

    .btn-send-question:hover {
        background-color: #d4af37;
        color: #000000;
        box-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
    }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">PERTANYAAN UMUM</a>
            <button class="navbar-toggler btn-outline-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="destinasi.php">Destinasi</a></li>
                    <li class="nav-item"><a class="nav-link active" href="faq.php">Pertanyaan</a></li>
                    <li class="nav-item"><a class="nav-link" href="hasil_pesan.php">Pesanan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-faq">
        <div class="container">
            <h1 class="page-title-lux">Pusat Informasi</h1>
            <p class="m-0 mt-3 fw-bold text-uppercase" style="letter-spacing: 4px; color: var(--text-muted);">Layanan Pramutamu & Pertanyaan Umum</p>
        </div>
    </header>

    <div class="container faq-container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion" id="accordionLuxury">
                    
                    <!-- Pertanyaan 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                                Bagaimana prosedur reservasi paket perjalanan eksklusif?
                            </button>
                        </h2>
                        <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#accordionLuxury">
                            <div class="accordion-body">
                                Anda dapat meninjau destinasi pilihan pada beranda, lalu pilih <span class="highlight-gold">"Pesan"</span>. Lengkapi formulir dengan detail pribadi serta pilih layanan tambahan seperti penginapan bintang lima, transportasi privat, atau layanan kuliner sesuai preferensi Anda.
                            </div>
                        </div>
                    </div>

                    <!-- Pertanyaan 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                                Apakah tersedia kebijakan pembatalan atau perubahan jadwal?
                            </button>
                        </h2>
                        <div id="q2" class="accordion-collapse collapse" data-bs-parent="#accordionLuxury">
                            <div class="accordion-body">
                                Segala bentuk perubahan atau pembatalan wajib dikoordinasikan melalui tim administrasi kami. Anda dapat menghubungi tim kami melalui menu <span class="highlight-gold">"Kontak"</span> pada halaman beranda.
                            </div>
                        </div>
                    </div>

                    <!-- Pertanyaan 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3">
                                Apa saja metode transaksi yang didukung oleh sistem?
                            </button>
                        </h2>
                        <div id="q3" class="accordion-collapse collapse" data-bs-parent="#accordionLuxury">
                            <div class="accordion-body">
                                Kami menerima pembayaran melalui transfer bank (Mandiri, BCA, BNI), dompet digital (OVO, Dana, GoPay), serta pembayaran kartu kredit melalui gerbang pembayaran aman kami.
                            </div>
                        </div>
                    </div>

                    <!-- Pertanyaan 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q4">
                                Apa yang membedakan layanan Wisata Destinasi ?
                            </button>
                        </h2>
                        <div id="q4" class="accordion-collapse collapse" data-bs-parent="#accordionLuxury">
                            <div class="accordion-body">
                                Kami berfokus pada <span class="highlight-gold">Pengalaman Perjalanan Terkurasi</span>, di mana setiap detail mulai dari transportasi hingga konsumsi dirancang untuk memberikan kenyamanan maksimal dan privasi tingkat tinggi bagi setiap tamu.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q5">
                                Apakah saya bisa melakukan kustomisasi rute perjalanan?
                            </button>
                        </h2>
                        <div id="q5" class="accordion-collapse collapse" data-bs-parent="#accordionLuxury">
                            <div class="accordion-body">
                                Tentu saja! Kami sangat fleksibel dalam mengatur rute perjalanan sesuai keinginan Anda. Silakan hubungi admin kami melalui WhatsApp untuk mendiskusikan destinasi impian Anda.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q6">
                                Dokumen apa saja yang perlu saya siapkan untuk perjalanan?
                            </button>
                        </h2>
                        <div id="q6" class="accordion-collapse collapse" data-bs-parent="#accordionLuxury">
                            <div class="accordion-body">
                                Untuk wisatawan domestik, cukup siapkan KTP asli yang masih berlaku. Untuk beberapa destinasi tertentu, kami akan menginformasikan jika diperlukan dokumen tambahan seperti bukti vaksinasi atau surat izin masuk kawasan konservasi.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q7">
                                Apakah ada batasan jumlah tamu untuk satu paket wisata
                            </button>
                        </h2>
                        <div id="q7" class="accordion-collapse collapse" data-bs-parent="#accordionLuxury">
                            <div class="accordion-body">
                                Kami melayani paket open trip maupun private trip. Untuk private trip, minimal keberangkatan biasanya adalah 2 orang, namun bisa disesuaikan dengan kebutuhan Anda.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <hr style="border: 0; border-top: 1px solid #d4af37; opacity: 1;">

    <section class="question-form-section py-5" style="background-color: #000000;">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-md-10">
                    <h2 class="form-title text-uppercase mb-3">Punya Pertanyaan Lain?</h2>
                    <p class="form-subtitle">Silakan isi form di bawah untuk bantuan lebih lanjut.</p>
                </div>
            </div>

            <form action="simpan_kontak.php" method="POST">
                <div class="row g-4 justify-content-center">
                    <div class="col-md-3">
                        <label class="custom-label">Nama</label>
                        <input type="text" class="form-control custom-input" placeholder="Masukkan nama">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="custom-label">Email</label>
                        <input type="email" class="form-control custom-input" placeholder="email@contoh.com">
                    </div>

                    <div class="col-md-4">
                        <label class="custom-label">Pertanyaan</label>
                        <input type="text" class="form-control custom-input" placeholder="Apa yang ingin ditanyakan?">
                    </div>
                </div>

                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-send-question text-uppercase fw-bold">
                        Kirim Pertanyaan
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>