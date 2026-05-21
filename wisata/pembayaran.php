<?php 
include 'koneksi.php'; 

// Mengambil data pesanan TERBARU yang baru saja masuk
$query = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id_pesanan DESC LIMIT 1");
$data = mysqli_fetch_array($query);

// Jika tidak ada data, kembalikan ke form pesan
if (!$data) {
    header("Location: form_pesan.php");
    exit();
}
?>
<!-- ... (Gunakan kode tampilan pembayaran.php yang sebelumnya sudah diberikan) ... -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout - WisataID Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --gold: #d4af37;
            --dark-luxury: #1a1a1a;
            --soft-gold: #f1d592;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fdfdfd;
            color: var(--dark-luxury);
        }

        .checkout-container {
            max-width: 1000px;
            margin: 60px auto;
        }

        /* --- Payment Stepper --- */
        .stepper {
            display: flex;
            justify-content: center;
            margin-bottom: 50px;
        }
        .step {
            text-align: center;
            padding: 0 20px;
            position: relative;
        }
        .step-circle {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: 800;
            border: 2px solid transparent;
        }
        .step.active .step-circle {
            background: var(--gold);
            color: var(--dark-luxury);
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.4);
        }
        .step.completed .step-circle {
            background: var(--dark-luxury);
            color: var(--gold);
        }

        /* --- Payment Card --- */
        .payment-card {
            background: white;
            border-radius: 30px;
            border: 1px solid #eee;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .summary-side {
            background: var(--dark-luxury);
            color: white;
            padding: 50px;
        }

        .method-side {
            padding: 50px;
        }

        .payment-method-item {
            cursor: pointer;
            border: 2px solid #f0f0f0;
            border-radius: 20px;
            padding: 20px;
            transition: 0.3s;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .payment-method-item:hover {
            border-color: var(--gold);
            background: #fffdf5;
        }

        .payment-method-item input:checked + label {
            width: 100%;
        }

        .form-check-input:checked {
            background-color: var(--gold);
            border-color: var(--gold);
        }

        .btn-pay {
            background: linear-gradient(135deg, #d4af37 0%, #f1d592 100%);
            color: var(--dark-luxury);
            border: none;
            border-radius: 15px;
            padding: 20px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            width: 100%;
            margin-top: 30px;
        }

        .price-tag {
            color: var(--gold);
            font-size: 2.5rem;
            font-weight: 800;
        }

        .bank-logo {
            max-height: 25px;
            filter: grayscale(100%);
            opacity: 0.7;
        }

        .payment-method-item:hover .bank-logo {
            filter: grayscale(0%);
            opacity: 1;
        }
    </style>
</head>
<body>

<div class="container checkout-container">
    <!-- Stepper[cite: 10] -->
    <div class="stepper">
        <div class="step completed">
            <div class="step-circle"><i class="fas fa-check"></i></div>
            <small class="fw-bold">Reservasi</small>
        </div>
        <div class="step active">
            <div class="step-circle">2</div>
            <small class="fw-bold">Pembayaran</small>
        </div>
        <div class="step">
            <div class="step-circle">3</div>
            <small class="fw-bold">Konfirmasi</small>
        </div>
    </div>

    <div class="payment-card">
        <div class="row g-0">
            <!-- Ringkasan Pesanan[cite: 11] -->
            <div class="col-lg-5 summary-side">
                <h4 class="fw-800 mb-4 text-gold" style="color: var(--gold);">Ringkasan Pesanan</h4>
                <div class="mb-4">
                    <small class="text-white-50 d-block text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">ID Reservasi</small>
                    <span class="fs-5 fw-bold">#<?= $data['id_pesanan'] ?></span>
                </div>
                <div class="mb-4">
                    <small class="text-white-50 d-block text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Destinasi</small>
                    <span class="fs-5 fw-bold"><?= $data['tujuan_wisata'] ?></span>
                </div>
                <hr class="border-secondary opacity-25 my-4">
                <div class="mb-5">
                    <small class="text-white-50 d-block mb-2">Total Investasi Perjalanan</small>
                    <div class="price-tag">Rp <?= number_format($data['jumlah_tagihan'], 0, ',', '.') ?></div>
                </div>
                <div class="p-3 rounded-4" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(212,175,55,0.2);">
                    <small class="small"><i class="fas fa-shield-alt me-2 text-gold" style="color: var(--gold);"></i> Pembayaran aman & terenkripsi oleh sistem perbankan prioritas.</small>
                </div>
            </div>

            <!-- Metode Pembayaran[cite: 10] -->
            <div class="col-lg-7 method-side">
                <h4 class="fw-800 mb-4">Metode Pembayaran</h4>
                <p class="text-muted small mb-4">Silakan pilih metode pembayaran prioritas Anda:</p>

                <form action="proses_bayar.php" method="POST">
                    <input type="hidden" name="id_pesanan" value="<?= $data['id_pesanan'] ?>">
                    
                    <div class="payment-method-item">
                        <input class="form-check-input" type="radio" name="metode" id="m1" value="VA_BCA" checked>
                        <label class="d-flex justify-content-between align-items-center w-100" for="m1">
                            <div>
                                <span class="d-block fw-bold">BCA Virtual Account</span>
                                <small class="text-muted">Verifikasi Instan 24/7</small>
                            </div>
                            <i class="fas fa-university text-muted"></i>
                        </label>
                    </div>

                    <div class="payment-method-item">
                        <input class="form-check-input" type="radio" name="metode" id="m2" value="VA_MANDIRI">
                        <label class="d-flex justify-content-between align-items-center w-100" for="m2">
                            <div>
                                <span class="d-block fw-bold">Mandiri Priority</span>
                                <small class="text-muted">Transfer Otomatis</small>
                            </div>
                            <i class="fas fa-credit-card text-muted"></i>
                        </label>
                    </div>

                    <div class="payment-method-item">
                        <input class="form-check-input" type="radio" name="metode" id="m3" value="CC">
                        <label class="d-flex justify-content-between align-items-center w-100" for="m3">
                            <div>
                                <span class="d-block fw-bold">Kartu Kredit (Visa/Mastercard)</span>
                                <small class="text-muted">Mendukung Cicilan 0%</small>
                            </div>
                            <div class="d-flex gap-2">
                                <i class="fab fa-cc-visa"></i>
                                <i class="fab fa-cc-mastercard"></i>
                            </div>
                        </label>
                    </div>

                    <div class="payment-method-item">
                        <input class="form-check-input" type="radio" name="metode" id="m4" value="QRIS">
                        <label class="d-flex justify-content-between align-items-center w-100" for="m4">
                            <div>
                                <span class="d-block fw-bold">QRIS Premium (E-Wallet)</span>
                                <small class="text-muted">GoPay, OVO, Dana, ShopeePay</small>
                            </div>
                            <i class="fas fa-qrcode text-muted"></i>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-pay shadow">Selesaikan Pembayaran <i class="fas fa-lock ms-2"></i></button>
                </form>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <p class="text-muted small">Butuh bantuan? Hubungi <a href="kontak.php" class="text-gold text-decoration-none fw-bold" style="color: var(--gold);">Concierge Service</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>