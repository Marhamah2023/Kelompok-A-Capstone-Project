<?php
// Database connection
include '../koneksi.php'; // Memastikan koneksi database terhubung

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get ID from query string
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch existing data
    $sql = "SELECT * FROM pesanan WHERE id_pesanan = $id";
    $result = $conn->query($sql);
    $data = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve updated data from form
        $nama_pemesan = $conn->real_escape_string($_POST['nama_pemesan']);
        $nomor_hp = $conn->real_escape_string($_POST['nomor_hp']);
        $tanggal_mulai_wisata = $conn->real_escape_string($_POST['tanggal_mulai_wisata']);
        $tanggal_pesanan = $conn->real_escape_string($_POST['tanggal_pesanan']);
        $durasi_wisata = intval($_POST['durasi_wisata']);
        $jumlah_peserta = intval($_POST['jumlah_peserta']);
        $layanan_penginapan = isset($_POST['layanan_penginapan']) ? 1 : 0;
        $layanan_transportasi = isset($_POST['layanan_transportasi']) ? 1 : 0;
        $layanan_makanan = isset($_POST['layanan_makanan']) ? 1 : 0;
        $harga_paket = intval($_POST['total_harga_paket']);
        $jumlah_tagihan = intval($_POST['jumlah_tagihan']);

        // Prepare and execute update query
        $sql = "UPDATE pesanan SET 
                    nama_pemesan='$nama_pemesan', 
                    nomor_hp='$nomor_hp', 
                    tanggal_mulai_wisata='$tanggal_mulai_wisata', 
                    tanggal_pesanan='$tanggal_pesanan', 
                    durasi_wisata=$durasi_wisata, 
                    layanan_penginapan=$layanan_penginapan, 
                    layanan_transportasi=$layanan_transportasi, 
                    layanan_makanan=$layanan_makanan, 
                    jumlah_peserta=$jumlah_peserta, 
                    harga_paket=$harga_paket, 
                    jumlah_tagihan=$jumlah_tagihan 
                WHERE id_pesanan=$id";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Pesanan berhasil diperbarui'); window.location.href='index.php?page=daftar_pesan';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "'); window.location.href='index.php?page=daftar_pesan';</script>";
        }
    }
} else {
    echo "<script>alert('ID pesanan tidak ditemukan'); window.location.href='index.php?page=daftar_pesan';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reservation - Elite</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --gold-lux: linear-gradient(135deg, #d4af37 0%, #f1e5c2 50%, #b8860b 100%);
            --gold-solid: #d4af37;
            --obsidian: #0a0a0a;
            --dark-card: #161616;
            --border-gold: rgba(212, 175, 55, 0.2);
        }

        body { 
            background: var(--obsidian); 
            color: #fff; 
            font-family: 'Segoe UI', sans-serif;
        }

        .edit-card {
            background: var(--dark-card);
            border: 1px solid var(--border-gold);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            padding: 40px;
            border-radius: 0;
        }

        h2.page-title-lux {
            font-family: 'Cinzel', serif;
            color: var(--gold-solid);
            letter-spacing: 4px;
            text-transform: uppercase;
            border-bottom: none;
        }

        label {
            color: var(--gold-solid);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        .form-control {
            background-color: #000;
            border: 1px solid #333;
            color: #fff;
            border-radius: 0;
        }

        .form-control:focus {
            background-color: #050505;
            border-color: var(--gold-solid);
            color: #fff;
            box-shadow: none;
        }

        input[readonly] {
            background-color: rgba(212, 175, 55, 0.05) !important;
            color: var(--gold-solid) !important;
            border-color: var(--border-gold);
            font-family: 'Playfair Display', serif;
        }

        .btn-save-lux {
            background: var(--gold-lux);
            color: var(--obsidian);
            border: none;
            border-radius: 0;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.4s;
        }

        .btn-save-lux:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2);
            color: #000;
        }

        .btn-cancel-lux {
            background: transparent;
            color: #666;
            border: 1px solid #333;
            border-radius: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .btn-cancel-lux:hover {
            color: #fff;
            border-color: #fff;
        }
    </style>

    <script>
        function calculateTotal() {
            const durasiWisata = parseInt(document.getElementById('durasi_wisata').value) || 0;
            const jumlahPeserta = parseInt(document.getElementById('jumlah_peserta').value) || 0;

            const layananPenginapan = document.getElementById('layanan_penginapan').checked ? 1000000 : 0;
            const layananTransportasi = document.getElementById('layanan_transportasi').checked ? 1200000 : 0;
            const layananMakanan = document.getElementById('layanan_makanan').checked ? 2200000 : 0;

            const hargaPaket = layananPenginapan + layananTransportasi + layananMakanan;
            const jumlahTagihan = hargaPaket * jumlahPeserta;

            document.getElementById('total_harga_paket').value = hargaPaket;
            document.getElementById('jumlah_tagihan').value = jumlahTagihan;
        }
    </script>
</head>

<body>
    <div class="container mt-5 mb-5 col-lg-7">
        <div class="edit-card">
            <div class="text-center mb-5">
                <h2 class="page-title-lux">Edit Reservation</h2>
                <div style="height: 2px; width: 60px; background: var(--gold-lux); margin: 10px auto;"></div>
                <p class="text-muted small" style="letter-spacing: 2px;">MODIFY MANIFEST #<?php echo $id; ?></p>
            </div>

            <form action="edit.php?id=<?php echo $id; ?>" method="post" oninput="calculateTotal()">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Client Name</label>
                        <input type="text" class="form-control" name="nama_pemesan" value="<?php echo htmlspecialchars($data['nama_pemesan']); ?>" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Contact Number</label>
                        <input type="text" class="form-control" name="nomor_hp" value="<?php echo htmlspecialchars($data['nomor_hp']); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Tour Start Date</label>
                        <input type="date" class="form-control" name="tanggal_mulai_wisata" value="<?php echo htmlspecialchars($data['tanggal_mulai_wisata']); ?>" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Booking Timestamp</label>
                        <input type="datetime-local" class="form-control" name="tanggal_pesanan" value="<?php echo date('Y-m-d\TH:i', strtotime($data['tanggal_pesanan'])); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Duration (Days)</label>
                        <input type="number" class="form-control" id="durasi_wisata" name="durasi_wisata" value="<?php echo $data['durasi_wisata']; ?>" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Guest Count</label>
                        <input type="number" class="form-control" id="jumlah_peserta" name="jumlah_peserta" value="<?php echo $data['jumlah_peserta']; ?>" required>
                    </div>
                </div>
                
                <div class="form-group mt-3">
                    <label class="d-block mb-3">Premium Services</label>
                    <div class="custom-control custom-checkbox custom-control-inline">
                        <input type="checkbox" class="custom-control-input" id="layanan_penginapan" name="layanan_penginapan" <?php echo $data['layanan_penginapan'] ? 'checked' : ''; ?>>
                        <label class="custom-control-label text-white" for="layanan_penginapan">Hotel</label>
                    </div>
                    <div class="custom-control custom-checkbox custom-control-inline">
                        <input type="checkbox" class="custom-control-input" id="layanan_transportasi" name="layanan_transportasi" <?php echo $data['layanan_transportasi'] ? 'checked' : ''; ?>>
                        <label class="custom-control-label text-white" for="layanan_transportasi">Travel</label>
                    </div>
                    <div class="custom-control custom-checkbox custom-control-inline">
                        <input type="checkbox" class="custom-control-input" id="layanan_makanan" name="layanan_makanan" <?php echo $data['layanan_makanan'] ? 'checked' : ''; ?>>
                        <label class="custom-control-label text-white" for="layanan_makanan">Makan</label>
                    </div>
                </div>

                <hr style="border-color: #333;" class="my-4">

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Package Price (IDR)</label>
                        <input type="text" class="form-control" id="total_harga_paket" name="total_harga_paket" value="<?php echo $data['harga_paket']; ?>" readonly>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Total Bill (IDR)</label>
                        <input type="text" class="form-control" id="jumlah_tagihan" name="jumlah_tagihan" value="<?php echo $data['jumlah_tagihan']; ?>" readonly>
                    </div>
                </div>
                
                <div class="mt-5 text-center">
                    <button type="submit" class="btn btn-save-lux px-5 py-3 mr-3">Update Archive</button>
                    <a href="index.php?page=daftar_pesan" class="btn btn-cancel-lux px-5 py-3">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>