<?php 
    include 'koneksi.php'; 
    date_default_timezone_set('Asia/Jakarta');
    // Mengambil data tujuan dari parameter URL jika ada
    $tujuan_pilihan = isset($_GET['tujuan']) ? $_GET['tujuan'] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PESANAN BARU</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Montserrat:wght@300;400;700&family=Playfair+Display:ital,wght@0,700;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <style>
    :root { 
        --emas-premium: linear-gradient(135deg, #bf953f 0%, #fcf6ba 45%, #b38728 70%, #fbf5b7 100%);
        --emas-solid: #d4af37;
        --gelap-deep: #050505;
        --overlay-glass: rgba(10, 10, 10, 0.95);
    }

    body { 
        font-family: 'Montserrat', sans-serif; 
        background-color: var(--gelap-deep);
        color: #f0f0f0;
        min-height: 100vh;
        overflow-x: hidden;
    }

    /* Latar Belakang Animasi */
    .bg-animation {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #050505 100%);
        z-index: -2;
    }

    /* Tombol Kembali */
    .btn-kembali {
        position: absolute;
        top: 30px;
        left: 40px;
        color: var(--emas-solid);
        text-decoration: none;
        font-size: 0.75rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        font-weight: 700;
        transition: 0.4s;
        z-index: 10;
        border: 1px solid rgba(212, 175, 55, 0.3);
        padding: 12px 24px;
        background: rgba(0,0,0,0.7);
        backdrop-filter: blur(10px);
    }

    .btn-kembali:hover {
        background: var(--emas-premium);
        color: #000;
        box-shadow: 0 0 30px rgba(212, 175, 55, 0.5);
    }

    /* Kartu Utama */
    .luxury-card { 
        background: var(--overlay-glass); 
        backdrop-filter: blur(40px);
        border: 1px solid rgba(212, 175, 55, 0.2);
        padding: 70px 60px;
        box-shadow: 0 50px 120px rgba(0,0,0,0.9);
        position: relative;
        margin-top: 40px;
    }

    .shimmer-text {
        font-family: 'Cinzel Decorative', serif;
        background: var(--emas-premium);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: 15px;
        font-weight: 900;
        animation: shimmer 6s infinite linear;
        background-size: 200% auto;
    }

    @keyframes shimmer { to { background-position: 200% center; } }

    /* Gaya Form & Dropdown Gelap */
    .form-label { 
        font-size: 0.7rem; 
        color: var(--emas-solid); 
        letter-spacing: 5px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 15px;
        display: block;
    }

    .form-control {
        background: rgba(255,255,255,0.03) !important;
        border: 1px solid rgba(255,255,255,0.1);
        color: #fff !important;
        padding: 18px;
        border-radius: 2px;
    }

    .form-select {
        background-color: #0d0d0d !important;
        border: 1px solid rgba(212, 175, 55, 0.35) !important;
        color: #f1e5c2 !important;
        padding: 18px;
        border-radius: 2px;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23d4af37' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
    }

    .form-select optgroup {
        background: #000 !important;
        color: #d4af37 !important;
        font-weight: 900;
        letter-spacing: 3px;
    }

    .form-select option {
        background: #0a0a0a !important;
        color: #fff !important;
    }

    /* Ikon Layanan */
    .service-box { 
        border: 1px solid rgba(212, 175, 55, 0.1); 
        background: rgba(255,255,255,0.01); 
        padding: 45px 20px; 
        cursor: pointer;
        transition: 0.5s ease;
        text-align: center;
    }

    .service-box i {
        font-size: 2.5rem;
        background: var(--emas-premium);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 25px;
        transition: 0.5s;
    }

    .btn-check:checked + .service-box { 
        border-color: var(--emas-solid);
        background: rgba(212, 175, 55, 0.05);
    }

    .btn-check:checked + .service-box i {
        filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.6));
    }

    /* Panel Harga */
    .price-summary { 
        background: #000;
        border: 1px solid rgba(212, 175, 55, 0.2);
        padding: 50px;
        margin-top: 60px;
    }

    .price-tag {
        font-family: 'Playfair Display', serif;
        font-size: 4rem;
        font-weight: 900;
        color: #fff;
    }

    .btn-submit-luxury { 
        background: var(--emas-premium);
        color: #000 !important;
        border: none;
        padding: 24px 50px;
        font-weight: 900;
        letter-spacing: 6px;
        text-transform: uppercase;
        width: 100%;
        transition: 0.5s;
    }

    .btn-submit-luxury:hover {
        box-shadow: 0 0 60px rgba(212, 175, 55, 0.5);
        letter-spacing: 10px;
    }
    </style>
</head>
<body>

    <div class="bg-animation"></div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-11" data-aos="fade-up">
                
                <div class="luxury-card">
                    <a href="index.php" class="btn-kembali">
                        <i class="fas fa-arrow-left-long me-2"></i> KEMBALI
                    </a>

                    <div class="text-center mb-5 pb-4">
                        <h1 class="shimmer-text mt-3 display-4">RESERVASI PESANAN BARU</h1>
                        <div class="mx-auto mt-4" style="width: 120px; height: 1px; background: var(--emas-solid); opacity: 0.5;"></div>
                    </div>

                    <form action="proses_simpan.php" method="POST">
                        <div class="row g-5">
                            <div class="col-md-4">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" name="nama_pemesan" placeholder="IDENTITAS LENGKAP" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">NO.TELP</label>
                                <input type="text" class="form-control" name="nomor_hp" placeholder="AKSES KOMUNIKASI" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Keberangkatan</label>
                                <input type="datetime-local" class="form-control" name="tanggal_mulai_wisata" value="<?= date('Y-m-d\TH:i') ?>" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Destinasi</label>
                                <select class="form-select form-select-lg" name="tujuan_wisata" id="tujuan_wisata" onchange="hitungTotal()" required>
                                    <option value="" disabled <?= ($tujuan_pilihan == "") ? "selected" : ""; ?>>EKSPLORASI TUJUAN...</option>
                                    
                                    <optgroup label="WARISAN SEJARAH & BUDAYA">
                                        <option value="Candi Borobudur" data-harga="3500000" <?= ($tujuan_pilihan == "Candi Borobudur") ? "selected" : ""; ?>>CANDI BOROBUDUR, YOGYAKARTA</option>
                                        <option value="Bali" data-harga="4500000" <?= ($tujuan_pilihan == "Bali") ? "selected" : ""; ?>>BALI - PULAU DEWATA</option>
                                    </optgroup>

                                    <optgroup label="KEAJAIBAN ALAM NUSANTARA">
                                        <option value="Tahura Kalimantan" data-harga="1500000" <?= ($tujuan_pilihan == "Tahura") ? "selected" : ""; ?>>TAHURA, KALIMANTAN</option>
                                        <option value="Green Canyon" data-harga="2000000" <?= ($tujuan_pilihan == "Green Canyon") ? "selected" : ""; ?>>GREEN CANYON, PANGANDARAN</option>
                                        <option value="Ciwidey Bandung" data-harga="2500000" <?= ($tujuan_pilihan == "Ciwidey") ? "selected" : ""; ?>>CIWIDEY, BANDUNG</option>
                                        <option value="Raja Ampat" data-harga="5000000" <?= ($tujuan_pilihan == "Raja Ampat") ? "selected" : ""; ?>>RAJA AMPAT, PAPUA</option>
                                        <option value="Gunung Bromo" data-harga="3000000" <?= ($tujuan_pilihan == "Gunung Bromo") ? "selected" : ""; ?>>GUNUNG BROMO</option>
                                    </optgroup>

                                    <optgroup label="HIBURAN PREMIUM">
                                        <option value="Dufan Jakarta" data-harga="2800000" <?= ($tujuan_pilihan == "Dufan") ? "selected" : ""; ?>>DUFAN, JAKARTA</option>
                                        <option value="Pulau Komodo" data-harga="4000000" <?= ($tujuan_pilihan == "Pulau Komodo") ? "selected" : ""; ?>>PULAU KOMODO</option>
                                    </optgroup>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-center d-block mb-4">LAYANAN EKSKLUSIF</label>
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <input type="checkbox" class="btn-check" name="layanan_penginapan" id="hotel" value="1" onclick="hitungTotal()">
                                        <label class="service-box w-100" for="hotel">
                                            <i class="fas fa-gem"></i><br>
                                            <span class="fw-bold small" style="letter-spacing:2px">PENGINAPAN</span>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="checkbox" class="btn-check" name="layanan_transportasi" id="trans" value="1" onclick="hitungTotal()">
                                        <label class="service-box w-100" for="trans">
                                            <i class="fas fa-car-side"></i><br>
                                            <span class="fw-bold small" style="letter-spacing:2px">TRANSPORTASI</span>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="checkbox" class="btn-check" name="layanan_makanan" id="food" value="1" onclick="hitungTotal()">
                                        <label class="service-box w-100" for="food">
                                            <i class="fas fa-utensils"></i><br>
                                            <span class="fw-bold small" style="letter-spacing:2px">MAKANAN</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Durasi (HARI)</label>
                                <input type="number" class="form-control text-center" id="durasi" name="durasi_wisata" value="1" min="1" oninput="hitungTotal()">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Tamu</label>
                                <input type="number" class="form-control text-center" id="peserta" name="jumlah_peserta" value="1" min="1" oninput="hitungTotal()">
                            </div>

                            <div class="col-12">
                                <div class="price-summary row align-items-center">
                                    <div class="col-lg-7 text-center text-lg-start mb-4 mb-lg-0">
                                        <span class="small text-white-50" style="letter-spacing: 5px;">ESTIMASI INVESTASI PERJALANAN</span>
                                        <div class="price-tag mt-2" id="display_harga">Rp0</div>
                                    </div>
                                    <div class="col-lg-5">
                                        <button type="submit" class="btn btn-submit-luxury">
                                            PESAN 
                                        </button>
                                    </div>
                                </div>
                                <input type="hidden" name="jumlah_tagihan" id="jumlah_tagihan">
                                <input type="hidden" name="harga_paket" id="harga_paket">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
    AOS.init({ duration: 1200, once: true });

    function hitungTotal() {
        const select = document.getElementById('tujuan_wisata');
        const terpilih = select.options[select.selectedIndex];
        const hargaDasar = parseInt(terpilih.getAttribute('data-harga')) || 0;
        
        const d = parseInt(document.getElementById('durasi').value) || 1;
        const p = parseInt(document.getElementById('peserta').value) || 1;
        
        const h = document.getElementById('hotel').checked ? 1500000 : 0;
        const t = document.getElementById('trans').checked ? 2000000 : 0;
        const m = document.getElementById('food').checked ? 1000000 : 0;
        
        const total = (hargaDasar + h + t + m) * d * p;
        
        document.getElementById('harga_paket').value = hargaDasar;
        document.getElementById('jumlah_tagihan').value = total;

        animateValue("display_harga", total);
    }

    function animateValue(id, target) {
        const obj = document.getElementById(id);
        const start = parseInt(obj.innerText.replace(/\D/g,'')) || 0;
        const duration = 1000;
        let startTimestamp = null;

        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const current = Math.floor(progress * (target - start) + start);
            obj.innerText = 'Rp ' + current.toLocaleString('id-ID');
            if (progress < 1) window.requestAnimationFrame(step);
        };
        window.requestAnimationFrame(step);
    }

    window.onload = hitungTotal;
    </script>
</body>
</html>