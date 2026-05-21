<?php
// Menggunakan ../ karena koneksi.php berada di luar folder admin
include '../koneksi.php'; 

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data yang memiliki bukti pembayaran
$query = mysqli_query($conn, "SELECT * FROM pesanan 
                              WHERE bukti_pembayaran IS NOT NULL 
                              AND bukti_pembayaran != '' 
                              ORDER BY id_pesanan DESC");
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-white">Konfirmasi Pembayaran Masuk</h2>
        <span class="badge bg-primary"><?= mysqli_num_rows($query); ?> Data Baru</span>
    </div>

    <div class="row">
        <?php if (mysqli_num_rows($query) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($query)): ?>
                <div class="col-md-12 mb-4">
                    <div class="card shadow-sm border-0" style="border-left: 5px solid #d4af37 !important;">
                        <div class="card-body text-dark">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 class="fw-bold text-uppercase">
                                        #<?= $row['id_pesanan']; ?> | <?= !empty($row['nama_pemesan']) ? $row['nama_pemesan'] : 'Tanpa Nama'; ?>
                                    </h5>
                                    <hr>
                                    <table class="table table-borderless table-sm small">
                                        <tr><td width="150">Destinasi</td><td>: <?= $row['tujuan_wisata']; ?></td></tr>
                                        <tr><td>Nomor HP</td><td>: <?= $row['nomor_hp']; ?></td></tr>
                                        <tr><td>Total Bayar</td><td>: <strong>Rp <?= number_format($row['jumlah_tagihan'], 0, ',', '.'); ?></strong></td></tr>
                                        <tr><td>Status</td><td>: <span class="badge bg-warning text-dark"><?= $row['status_bayar']; ?></span></td></tr>
                                        <tr><td>Catatan User</td><td>: <em>"<?= $row['catatan']; ?>"</em></td></tr>
                                    </table>
                                    <a href="https://wa.me/<?= $row['nomor_hp']; ?>" target="_blank" class="btn btn-success btn-sm mt-2">
                                        Hubungi Pelanggan
                                    </a>
                                </div>
                                <div class="col-md-4 text-center">
                                    <p class="small fw-bold text-muted">BUKTI TRANSFER</p>
                                    <a href="../uploads/<?= $row['bukti_pembayaran']; ?>" target="_blank">
                                        <img src="../uploads/<?= $row['bukti_pembayaran']; ?>" 
                                             class="img-fluid rounded border" 
                                             style="max-height: 180px; width: 100%; object-fit: contain;" 
                                             alt="Bukti Transfer"
                                             onerror="this.src='https://placehold.co/300x400?text=Gambar+Tidak+Ada';">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 bg-white rounded shadow-sm">
                <p class="text-muted">Belum ada pembayaran yang masuk.</p>
            </div>
        <?php endif; ?>
    </div>
</div>