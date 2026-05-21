<?php 
include '../koneksi.php'; 

// Mengambil data laporan dari tabel kontak[cite: 19, 20]
$query = "SELECT * FROM kontak ORDER BY id DESC";
$result = $conn->query($query);

$limit = 7;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $limit) - $limit : 0;

// Query untuk menghitung total data
$query_total = $conn->query("SELECT * FROM kontak");
$jumlah_data = $query_total->num_rows;
$total_halaman = ceil($jumlah_data / $limit);

// Query utama dengan LIMIT dan urutan terbaru (ORDER BY id DESC)
$data_kontak = $conn->query("SELECT * FROM kontak ORDER BY id DESC LIMIT $halaman_awal, $limit");
?>

<style>
    .report-container {
        background: #1a1a1a;
        border-radius: 20px;
        padding: 30px;
        border-left: 6px solid #d4af37;
        box-shadow: 0 15px 35px rgba(0,0,0,0.5);
    }

    .table-luxury {
        width: 100%;
        color: #fff;
        border-collapse: separate;
        border-spacing: 0 12px;
    }

    .table-luxury thead th {
        color: #d4af37;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 2px;
        padding: 15px;
        border-bottom: 1px solid rgba(212, 175, 55, 0.2);
    }

    .table-luxury tbody tr {
        background: rgba(255, 255, 255, 0.05);
        transition: transform 0.3s ease;
    }

    .table-luxury tbody tr:hover {
        transform: scale(1.01);
        background: rgba(212, 175, 55, 0.1);
    }

    .table-luxury td {
        padding: 20px;
        border: none;
        vertical-align: middle;
    }

    .info-label {
        color: #d4af37;
        font-size: 0.65rem;
        font-weight: 800;
        display: block;
        margin-bottom: 4px;
    }

    .message-text {
        background: rgba(0,0,0,0.3);
        padding: 15px;
        border-radius: 10px;
        font-style: italic;
        color: #ccc;
        border: 1px solid rgba(212, 175, 55, 0.1);
    }

    .btn-reply {
        border: 1px solid #d4af37;
        color: #d4af37;
        padding: 10px 20px;
        text-transform: uppercase;
        font-weight: 700;
        font-size: 0.7rem;
        transition: 0.4s;
        text-decoration: none;
    }

    .btn-reply:hover {
        background: #d4af37;
        color: #000;
        text-decoration: none;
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

<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 style="font-family: 'Playfair Display', serif; font-weight: 700;">Manajemen Pesan</h2>
        <p class="text-muted small" style="letter-spacing: 2px;">DAFTAR KONSULTASI PELANGGAN</p>
    </div>

    <div class="report-container">
        <div class="table-responsive">
            <table class="table-luxury">
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th>Isi Pesan Spesial</th>
                        <th class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($data_kontak->num_rows > 0): ?>
                        <?php while($row = $data_kontak->fetch_assoc()): ?>
                            <tr>
                                <td style="width: 30%;">
                                    <span class="info-label">NAMA</span>
                                    <div class="mb-2 font-weight-bold"><?= htmlspecialchars($row['nama']) ?></div>
                                    <span class="info-label">EMAIL</span>
                                    <div class="small text-muted"><?= htmlspecialchars($row['email']) ?></div>
                                </td>
                                <td style="width: 50%;">
                                    <span class="info-label">PESAN SPESIAL</span>
                                    <div class="message-text">
                                        "<?= htmlspecialchars($row['pesan']) ?>"
                                    </div>
                                </td>
                                <td class="text-center" style="width: 20%;">
                                    <a href="mailto:<?= $row['email'] ?>?subject=Balasan WisataID&body=Halo <?= htmlspecialchars($row['nama']) ?>," class="btn-reply">
                                        <i class="fas fa-reply mr-2"></i> Balas Email
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada pesan masuk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=laporankontak&halaman=<?= $halaman - 1; ?>">Previous</a>
        </li>

        <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
            <li class="page-item <?= ($halaman == $i) ? 'active' : ''; ?>">
                <a class="page-link" href="?page=laporankontak&halaman=<?= $i; ?>"><?= $i; ?></a>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=laporankontak&halaman=<?= $halaman + 1; ?>">Next</a>
        </li>
    </ul>
</nav>