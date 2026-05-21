<?php
include 'koneksi.php'; 

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM pesanan WHERE id_pesanan = $id";
    $result = $conn->query($sql);
    $data = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama_pemesan = $conn->real_escape_string($_POST['nama_pemesan']);
        $nomor_hp = $conn->real_escape_string($_POST['nomor_hp']);
        $tujuan_wisata = $conn->real_escape_string($_POST['tujuan_wisata']);
        $tanggal_mulai_wisata = $conn->real_escape_string($_POST['tanggal_keberangkatan']);
        $durasi_wisata = intval($_POST['durasi_wisata']);
        $jumlah_peserta = intval($_POST['jumlah_peserta']);
        $layanan_penginapan = isset($_POST['layanan_penginapan']) ? 1 : 0;
        $layanan_transportasi = isset($_POST['layanan_transportasi']) ? 1 : 0;
        $layanan_makanan = isset($_POST['layanan_makanan']) ? 1 : 0;
        $jumlah_tagihan = floatval($_POST['jumlah_tagihan']);

        $sql = "UPDATE pesanan SET 
                    nama_pemesan='$nama_pemesan', 
                    nomor_hp='$nomor_hp', 
                    tujuan_wisata='$tujuan_wisata',
                    tanggal_mulai_wisata='$tanggal_mulai_wisata', 
                    durasi_wisata=$durasi_wisata, 
                    layanan_penginapan=$layanan_penginapan, 
                    layanan_transportasi=$layanan_transportasi, 
                    layanan_makanan=$layanan_makanan, 
                    jumlah_peserta=$jumlah_peserta, 
                    jumlah_tagihan=$jumlah_tagihan 
                WHERE id_pesanan=$id";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Manifest Berhasil Diperbarui'); window.location.href='hasil_pesan.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT PESANAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Montserrat:wght@300;400;700&family=Playfair+Display:wght@900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --emas-gradasi: linear-gradient(135deg, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            --emas-solid: #d4af37;
            --hitam-dalam: #080808;
            --glass-bg: rgba(15, 15, 15, 0.95);
        }

        body { 
            background-color: var(--hitam-dalam);
            color: #fff;
            font-family: 'Montserrat', sans-serif;
            background-image: radial-gradient(circle at center, #1a1a1a 0%, #050505 100%);
            min-height: 100vh;
        }

        .booking-card { 
            background: var(--glass-bg); 
            border: 1px solid rgba(212, 175, 55, 0.2);
            padding: 50px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.8);
            margin-top: 50px;
        }

        .judul-halaman {
            font-family: 'Cinzel Decorative', serif;
            background: var(--emas-gradasi);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .form-label { 
            color: var(--emas-solid); 
            font-weight: 700; 
            text-transform: uppercase; 
            font-size: 0.7rem; 
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .form-control, .form-select { 
            background: rgba(255,255,255,0.03) !important; 
            border: 1px solid rgba(255,255,255,0.1); 
            color: #fff !important; 
            padding: 15px;
            border-radius: 0;
        }

        /* Opsi Layanan Style */
        .opsi-layanan { 
            border: 1px solid rgba(255,255,255,0.05); 
            background: rgba(255,255,255,0.01); 
            padding: 25px 10px; 
            cursor: pointer;
            transition: 0.4s;
        }

        .opsi-layanan i { font-size: 1.8rem; color: #444; margin-bottom: 10px; }

        .btn-check:checked + .opsi-layanan { 
            background: rgba(212, 175, 55, 0.08);
            border-color: var(--emas-solid);
        }

        .btn-check:checked + .opsi-layanan i { color: var(--emas-solid); }

        .btn-gold { 
            background: var(--emas-gradasi); 
            color: #000; 
            font-weight: 900; 
            border: none;
            letter-spacing: 3px;
            padding: 20px;
            border-radius: 0;
        }
    </style>

    <script>
        function calculateTotal() {
            const selectDestinasi = document.getElementById('tujuan_wisata');
            const selectedOption = selectDestinasi.options[selectDestinasi.selectedIndex];
            const hargaDasar = parseInt(selectedOption.getAttribute('data-harga')) || 0;
            
            const d = parseInt(document.getElementById('durasi_wisata').value) || 1;
            const p = parseInt(document.getElementById('jumlah_peserta').value) || 1;
            
            const h = document.getElementById('hotel').checked ? 1000000 : 0;
            const t = document.getElementById('trans').checked ? 1200000 : 0;
            const m = document.getElementById('food').checked ? 500000 : 0;
            
            const total = (hargaDasar + h + t + m) * d * p;
            document.getElementById('jumlah_tagihan_val').value = total;
            document.getElementById('display_harga').innerText = 'IDR ' + total.toLocaleString('id-ID');
        }
        window.onload = calculateTotal;
    </script>
</head>
<body>
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="booking-card">
                    <div class="text-center mb-5">
                        <h2 class="judul-halaman">Edit Manifest #<?= $id ?></h2>
                        <div class="mx-auto mt-2" style="width: 60px; height: 1px; background: var(--emas-solid);"></div>
                    </div>

                    <form method="post" oninput="calculateTotal()">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">NAMA</label>
                                <input type="text" class="form-control" name="nama_pemesan" value="<?= htmlspecialchars($data['nama_pemesan']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NO.TELP</label>
                                <input type="text" class="form-control" name="nomor_hp" value="<?= htmlspecialchars($data['nomor_hp']) ?>" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">DESTINASI</label>
                                <select class="form-select" name="tujuan_wisata" id="tujuan_wisata" required>
                                    <option value="Raja Ampat" data-harga="5000000" <?= $data['tujuan_wisata'] == 'Raja Ampat' ? 'selected' : '' ?>>Raja Ampat - Surga Terakhir</option>
                                    <option value="Bali" data-harga="3000000" <?= $data['tujuan_wisata'] == 'Bali' ? 'selected' : '' ?>>Bali - Pulau Dewata</option>
                                    <option value="Gunung Bromo" data-harga="3000000" <?= $data['tujuan_wisata'] == 'Gunung Bromo' ? 'selected' : '' ?>>Gunung Bromo - Keajaiban Surgawi</option>
                                    <option value="Pulau Komodo" data-harga="4000000" <?= $data['tujuan_wisata'] == 'Pulau Komodo' ? 'selected' : '' ?>>Pulau Komodo - Warisan Purba</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Tanggal Keberangkatan</label>
                                <input type="date" class="form-control" name="tanggal_keberangkatan" value="<?= $data['tanggal_mulai_wisata'] ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Durasi (Hari)</label>
                                <input type="number" class="form-control" id="durasi_wisata" name="durasi_wisata" value="<?= $data['durasi_wisata'] ?>" min="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Tamu</label>
                                <input type="number" class="form-control" id="jumlah_peserta" name="jumlah_peserta" value="<?= $data['jumlah_peserta'] ?>" min="1">
                            </div>

                            <div class="col-12">
                                <label class="form-label text-center d-block mb-3">Layanan Eksklusif</label>
                                <div class="row g-3">
                                    <div class="col-4">
                                        <input type="checkbox" class="btn-check" name="layanan_penginapan" id="hotel" value="1" <?= $data['layanan_penginapan'] ? 'checked' : '' ?>>
                                        <label class="opsi-layanan w-100 text-center" for="hotel">
                                            <i class="fas fa-gem"></i><br><span class="small fw-bold">PENGINAPAN</span>
                                        </label>
                                    </div>
                                    <div class="col-4">
                                        <input type="checkbox" class="btn-check" name="layanan_transportasi" id="trans" value="1" <?= $data['layanan_transportasi'] ? 'checked' : '' ?>>
                                        <label class="opsi-layanan w-100 text-center" for="trans">
                                            <i class="fas fa-plane-up"></i><br><span class="small fw-bold">TRANSPORTASI</span>
                                        </label>
                                    </div>
                                    <div class="col-4">
                                        <input type="checkbox" class="btn-check" name="layanan_makanan" id="food" value="1" <?= $data['layanan_makanan'] ? 'checked' : '' ?>>
                                        <label class="opsi-layanan w-100 text-center" for="food">
                                            <i class="fas fa-champagne-glasses"></i><br><span class="small fw-bold">MAKANAN</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-5">
                                <div class="p-4 bg-black border-start border-4 border-warning d-flex justify-content-between align-items-center">
                                    <div class="nilai-harga fs-1 fw-bold text-white" id="display_harga">Rp 0</div>
                                    <input type="hidden" id="jumlah_tagihan_val" name="jumlah_tagihan" value="<?= $data['jumlah_tagihan'] ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-gold flex-grow-1">EDIT PESANAN</button>
                            <a href="hasil_pesan.php" class="btn btn-outline-secondary px-5 py-3 rounded-0 fw-bold">BATAL</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>