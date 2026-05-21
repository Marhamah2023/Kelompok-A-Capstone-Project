<?php 
include 'koneksi.php'; // Memastikan koneksi ke database
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$limit = 7;

$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $limit) - $limit : 0;

$query_total = mysqli_query($conn, "SELECT * FROM pesanan");
$jumlah_data = mysqli_num_rows($query_total);
$total_halaman = ceil($jumlah_data / $limit);

$data_pesanan = mysqli_query($conn, "SELECT * FROM pesanan LIMIT $halaman_awal, $limit");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PESANAN</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;900&family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
    :root {
        --gold-lux: linear-gradient(135deg, #d4af37 0%, #f1e5c2 50%, #b8860b 100%);
        --gold-solid: #d4af37;
        --obsidian: #050505; 
        --dark-card: #111111; 
        --border-gold: rgba(212, 175, 55, 0.2);
    }

    body { 
        background-color: var(--obsidian);
        font-family: 'Poppins', sans-serif; 
        min-height: 100vh;
        padding: 60px 0;
        color: #e0e0e0;
    }

    /* Container Utama */
    .luxury-card-table {
        background: var(--dark-card); 
        border-radius: 0;
        border: 1px solid var(--border-gold);
        box-shadow: 0 40px 80px rgba(0, 0, 0, 0.9);
        overflow: hidden;
    }

    .header-section { 
        background: #000000; 
        padding: 40px 30px; 
        border-bottom: 2px solid var(--gold-solid);
    }

    .page-title-lux {
        font-family: 'Cinzel', serif;
        color: var(--gold-solid);
        letter-spacing: 4px;
        text-transform: uppercase;
        font-weight: 700;
    }

    /* Tabel Styling - No White Background */
    .table-responsive { background: var(--dark-card); }
    .table { 
        color: #e0e0e0; 
        margin-bottom: 0;
        background: transparent !important; 
    }

    .table thead th {
        background-color: #080808;
        font-family: 'Cinzel', serif;
        color: var(--gold-solid); 
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 3px;
        padding: 20px;
        border-bottom: 1px solid var(--gold-solid);
        border-top: none;
    }

    .table tbody tr {
        background-color: transparent !important;
        border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        transition: 0.3s;
    }

    .table tbody tr:hover {
        background-color: rgba(212, 175, 55, 0.03) !important;
    }

    .table tbody td {
        padding: 25px 20px;
        border: none;
        vertical-align: middle;
        background: transparent !important;
    }

    /* Detail Typography */
    .id-tag {
        font-family: 'Playfair Display', serif;
        color: #ffffff;
        font-weight: 700;
        font-size: 1rem;
        display: block;
    }

    .jam-sub { 
        font-size: 0.75rem; 
        color: var(--gold-solid); 
        font-weight: 600; 
        letter-spacing: 1px; 
    }

    .price-text-lux { 
        font-family: 'Playfair Display', serif;
        font-size: 1.15rem; 
        font-weight: 700; 
        color: var(--gold-solid); 
    }

    .badge-destinasi-lux { 
        background: rgba(212, 175, 55, 0.1); 
        color: var(--gold-solid); 
        padding: 6px 15px; 
        border-left: 3px solid var(--gold-solid);
        font-weight: 600; 
        font-size: 0.7rem; 
        text-transform: uppercase;
        letter-spacing: 2px;
        display: inline-block;
    }

    /* Warna Font Days & Guests - Gold */
    .meta-info-lux { 
        font-size: 0.7rem; 
        color: var(--gold-solid); 
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 600;
    }

    .badge-service-lux {
        background: rgba(255, 255, 255, 0.03);
        color: #aaa;
        border: 1px solid rgba(212, 175, 55, 0.1);
        font-size: 0.65rem;
        padding: 4px 8px;
        margin-right: 5px;
        text-transform: uppercase;
    }
    .badge-service-lux i { color: var(--gold-solid); margin-right: 4px; }

    /* Tombol */
    .btn-lux-sm {
        background: var(--gold-lux);
        color: #000;
        border: none;
        border-radius: 0;
        font-weight: 800;
        letter-spacing: 1px;
        font-size: 0.7rem;
        padding: 10px 20px;
        text-transform: uppercase;
    }

    .btn-lux-sm:hover {
        background: #ffffff;
        color: #000;
    }

    .btn-action-luxury {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(212, 175, 55, 0.2);
        background: transparent;
        color: var(--gold-solid);
        text-decoration: none;
        transition: 0.4s;
    }

    .btn-action-luxury:hover {
        background: var(--gold-solid);
        color: #000;
    }

    /* Modal Styling - Dark */
    .modal-content {
        background: #0a0a0a !important;
        border: 1px solid var(--gold-solid) !important;
        border-radius: 0 !important;
    }
    .form-control {
        background-color: #1a1a1a !important;
        border: 1px solid #333 !important;
        color: #fff !important;
        border-radius: 0 !important;
    }

    /* Gaya Pagination Custom */
    .pagination .page-link {
        background-color: #1a1a1a; 
        color: #d4af37;          
        border: 1px solid #333;
    }

    .pagination .page-item.active .page-link {
        background-color: #d4af37; 
        border-color: #d4af37;
        color: #000;               
    }

    .pagination .page-item.disabled .page-link {
        background-color: #111;
        color: #555;
        border-color: #222;
    }

    .pagination .page-link:hover {
        background-color: #d4af37;
        color: black;
    }
    </style>
</head>
<body>
    <div class="container">
        <?php if(isset($_GET['status']) && $_GET['status'] == 'terkirim'): ?>
            <div class="alert alert-dark border-0 py-3 mb-5" role="alert" style="border-left: 5px solid var(--gold-solid); background: #111; color: var(--gold-solid); border-radius: 0;">
                <i class="fas fa-crown me-2"></i> <strong>SISTEM:</strong> Pembayaran Anda sedang dalam verifikasi.
            </div>
        <?php endif; ?>

        <div class="luxury-card-table">
            <div class="header-section d-flex justify-content-between align-items-end">
                <div>
                    <h2 class="page-title-lux m-0">DAFTAR PESANAN</h2>
                    <div style="height: 2px; width: 60px; background: var(--gold-lux); margin: 10px 0;"></div>
                    <p class="text-white small mb-0" style="letter-spacing: 2px;">Sistem Manajemen Pemesanan</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-outline-secondary rounded-0 px-4 fw-bold small" style="font-size: 0.7rem; border-color: #333; color: #888;">BERANDA</a>
                    <a href="form_pesan.php" class="btn btn-lux-sm">PESANAN BARU</a>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="text-center px-4">NO.PESANAN</th>
                            <th>DETAIL PELANGGAN</th>
                            <th>LAYANAN</th>
                            <th class="text-end">TOTAL PEMBAYARAN</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id_pesanan DESC");
                        if (mysqli_num_rows($data_pesanan) > 0) {
                            while($row = mysqli_fetch_array($data_pesanan)) { ?>
                                <tr>
                                    <td class="text-center px-4">
                                        <span class="id-tag">#<?= $row['id_pesanan'] ?></span>
                                        <span class="jam-sub">
                                            <i class="far fa-calendar-check me-1"></i> <?= ($row['tanggal_mulai_wisata'] != '0000-00-00') ? date('d M Y', strtotime($row['tanggal_mulai_wisata'])) : 'Belum Diatur' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-white text-uppercase small mb-1" style="letter-spacing: 1px;">
                                            <?= htmlspecialchars($row['nama_pemesan']) ?>
                                        </div>
                                        <small style="color: var(--gold-solid); font-weight: 600;">
                                            <i class="fab fa-whatsapp me-1"></i> <?= $row['nomor_hp'] ?>
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge-destinasi-lux mb-2"><?= htmlspecialchars($row['tujuan_wisata']) ?></span>
                                        <div class="d-flex flex-wrap gap-1 mb-1">
                                            <?php 
                                            if($row['layanan_penginapan'] == 1) echo '<span class="badge-service-lux"><i class="fas fa-hotel"></i> Hotel</span>';
                                            if($row['layanan_transportasi'] == 1) echo '<span class="badge-service-lux"><i class="fas fa-car"></i> Travel</span>';
                                            if($row['layanan_makanan'] == 1) echo '<span class="badge-service-lux"><i class="fas fa-utensils"></i> Makan</span>';
                                            ?>
                                        </div>
                                        <div class="meta-info-lux">
                                            <?= $row['durasi_wisata'] ?> DAYS • <?= $row['jumlah_peserta'] ?> GUESTS
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="price-text-lux">Rp <?= number_format($row['jumlah_tagihan'], 0, ',', '.') ?></div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <button class="btn btn-lux-sm" 
                                                    data-bs-toggle="modal" data-bs-target="#modalUnggah"
                                                    data-id="<?= $row['id_pesanan'] ?>"
                                                    data-nama="<?= htmlspecialchars($row['nama_pemesan']) ?>">
                                                BAYAR
                                            </button>
                                            <a href="edit_pesan.php?id=<?= $row['id_pesanan'] ?>" class="btn-action-luxury">
                                                <i class="fas fa-pen-nib"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php } 
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUnggah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4">
                    <h5 class="modal-title page-title-lux" style="font-size: 1rem;">Konfirmasi Pembayaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="simpan_pembayaran.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body p-4 pt-0">
                        <input type="hidden" name="id_pesanan" id="modal_id">
                        <div class="p-3 mb-4 text-center" style="background: rgba(212, 175, 55, 0.05); border: 1px dashed var(--gold-solid);">
                            <span id="view_info" class="fw-bold text-uppercase small" style="color: var(--gold-solid);"></span>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-white small fw-bold">Catatan Tambahan</label>
                            <textarea name="pesan" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label text-white small fw-bold">Bukti Pembayaran</label>
                            <input type="file" name="bukti_tf" class="form-control" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4">
                        <button type="submit" class="btn btn-lux-sm w-100 py-3">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="container mt-4 mb-5">
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                
                <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?halaman=<?= $halaman - 1; ?>" tabindex="-1">Previous</a>
                </li>

                <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                    <li class="page-item <?= ($halaman == $i) ? 'active' : ''; ?>">
                        <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?halaman=<?= $halaman + 1; ?>">Next</a>
                </li>

            </ul>
        </nav>

        <div class="text-center text-muted mt-2">
            Halaman <?= $halaman; ?> dari <?= $total_halaman; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalUnggah = document.getElementById('modalUnggah');
        modalUnggah.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            const id = btn.getAttribute('data-id');
            const nama = btn.getAttribute('data-nama');
            document.getElementById('modal_id').value = id;
            document.getElementById('view_info').innerText = 'MANIFEST #' + id + ' | ' + nama;
        });
    </script>
</body>
</html>