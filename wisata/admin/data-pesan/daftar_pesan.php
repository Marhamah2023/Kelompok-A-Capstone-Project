<?php
include '../koneksi.php'; // Memastikan koneksi database terhubung[cite: 3]

$limit = 7;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $limit) - $limit : 0;

// Ambil total data untuk menghitung halaman
$query_hitung = $conn->query("SELECT * FROM pesanan");
$jumlah_data = $query_hitung->num_rows;
$total_halaman = ceil($jumlah_data / $limit);

// Query utama dengan LIMIT
$data_pesanan = $conn->query("SELECT * FROM pesanan ORDER BY id_pesanan DESC LIMIT $halaman_awal, $limit");

?>

<style>
    /* Reset & Background Sync */
    :root {
        --gold-lux: linear-gradient(135deg, #d4af37 0%, #f1e5c2 50%, #b8860b 100%);
        --gold-solid: #d4af37;
        --obsidian: #0a0a0a;
        --dark-card: #161616;
        --border-gold: rgba(212, 175, 55, 0.2);
    }

    /* Styling Tabel Luxury Gold Tajam */
    .luxury-card-table {
        background: var(--dark-card); /* Ubah dari putih ke Obsidian */
        border-radius: 0;
        border: 1px solid var(--border-gold);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        overflow: hidden;
        position: relative;
    }

    /* Header Tabel */
    .table thead th {
        background-color: var(--obsidian);
        text-transform: uppercase;
        font-family: 'Cinzel', serif;
        font-size: 0.75rem;
        letter-spacing: 3px;
        font-weight: 700;
        color: var(--gold-solid); 
        padding: 1.5rem 1rem;
        border-bottom: 2px solid var(--gold-solid);
    }
    
    /* Body Tabel */
    .table tbody td {
        padding: 1.5rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(212, 175, 55, 0.05);
        color: #e0e0e0; /* Warna teks terang di atas background gelap */
    }

    .table-hover tbody tr:hover {
        background-color: rgba(212, 175, 55, 0.03);
    }

    .tgl-main { 
        font-family: 'Playfair Display', serif; 
        font-weight: 700; 
        color: #ffffff; 
        display: block; 
        font-size: 1rem; 
    }
    
    .jam-sub { font-size: 0.75rem; color: var(--gold-solid); font-weight: 600; letter-spacing: 1px; }

    /* Tombol Aksi Luxury */
    .btn-action-luxury {
        width: 35px;
        height: 35px;
        border-radius: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.4s;
        border: 1px solid rgba(212, 175, 55, 0.2);
        background: transparent;
        margin: 0 2px;
    }

    .btn-edit-lux { color: var(--gold-solid); }
    .btn-edit-lux:hover { background: var(--gold-lux); color: var(--obsidian); border-color: var(--gold-solid); }
    
    .btn-delete-lux { color: #ff4d4d; }
    .btn-delete-lux:hover { background: #ff4d4d; color: #fff; border-color: #ff4d4d; }

    .price-text-lux { 
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem; 
        font-weight: 700; 
        color: var(--gold-solid); 
    }
    
    /* Badge Destinasi Selaras */
    .badge-destinasi-lux { 
        background: rgba(212, 175, 55, 0.1); 
        color: var(--gold-solid); 
        padding: 6px 15px; 
        border-radius: 0; 
        border-left: 3px solid var(--gold-solid);
        font-weight: 600; 
        font-size: 0.7rem; 
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    /* Badge Layanan */
    .badge-service-lux {
        background: rgba(255, 255, 255, 0.05);
        color: #ccc;
        border: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.65rem;
        padding: 4px 8px;
        margin-right: 4px;
        text-transform: uppercase;
    }
    .badge-service-lux i { color: var(--gold-solid); margin-right: 3px; }

    /* Tombol Export */
    .btn-export-lux {
        background: var(--gold-lux);
        color: var(--obsidian);
        border: none;
        border-radius: 0;
        letter-spacing: 2px;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 0.7rem;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.2);
    }
    .btn-export-lux:hover { transform: scale(1.05); color: #000; }

    /* Judul Halaman */
    .page-title-lux {
        font-family: 'Cinzel', serif;
        color: var(--gold-solid);
        letter-spacing: 4px;
        text-transform: uppercase;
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

<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="font-weight-bold mb-1 page-title-lux">daftar pesanan</h2>
            <div style="height: 2px; width: 60px; background: var(--gold-lux); margin-bottom: 10px;"></div>
            <p class="text-muted small mb-0" style="letter-spacing: 2px;">SISTEM MANAJEMEN PEMESANAN</p>
        </div>
        <button class="btn btn-export-lux px-4 py-2" onclick="window.print()">
            <i class="fas fa-file-pdf mr-2"></i> Download Laporan
        </button>
    </div>

    <div class="luxury-card-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-4">ID MANIFEST</th>
                        <th>DETAIL PELANGGAN</th>
                        <th>TUR & LAYANAN</th>
                        <th>Total pembayaran</th>
                        <th class="text-center px-4">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($data_pesanan->num_rows > 0) {
                        while ($row = $data_pesanan->fetch_assoc()): 
                    ?>
                    <tr>
                        <td class="px-4">
                            <small class="text-muted font-weight-bold" style="letter-spacing: 1px;">#<?= $row['id_pesanan'] ?></small>
                            <?php if (!empty($row['tanggal_pesanan'])): ?>
                                <span class="tgl-main"><?= date('d M Y', strtotime($row['tanggal_pesanan'])) ?></span>
                                <span class="jam-sub"><i class="far fa-clock mr-1"></i><?= date('H:i', strtotime($row['tanggal_pesanan'])) ?> GMT+7</span>
                            <?php else: ?>
                                <span class="tgl-main text-danger small">NO DATA</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="font-weight-bold text-white" style="font-size: 1rem; letter-spacing: 1px;"><?= htmlspecialchars($row['nama_pemesan']) ?></div>
                            <small style="color: var(--gold-solid);"><i class="fab fa-whatsapp mr-1"></i> <?= $row['nomor_hp'] ?></small>
                        </td>
                        <td>
                            <span class="badge-destinasi-lux mb-2 d-inline-block"><?= htmlspecialchars($row['tujuan_wisata']) ?></span>
                            
                            <div class="d-flex flex-wrap mb-2">
                                <?php 
                                if($row['layanan_penginapan'] == 1) 
                                    echo '<span class="badge badge-service-lux"><i class="fas fa-hotel"></i> Hotel</span>';
                                if($row['layanan_transportasi'] == 1) 
                                    echo '<span class="badge badge-service-lux"><i class="fas fa-car"></i> Travel</span>';
                                if($row['layanan_makanan'] == 1) 
                                    echo '<span class="badge badge-service-lux"><i class="fas fa-utensils"></i> Makan</span>';
                                
                                if($row['layanan_penginapan'] == 0 && $row['layanan_transportasi'] == 0 && $row['layanan_makanan'] == 0) {
                                    echo '<small class="text-muted italic">-</small>';
                                }
                                ?>
                            </div>

                            <div class="small text-muted" style="letter-spacing: 1px; font-size: 0.65rem;">
                                <?= $row['durasi_wisata'] ?> DAYS • <?= $row['jumlah_peserta'] ?> GUESTS
                            </div>
                        </td>
                        <td>
                            <div class="price-text-lux">IDR <?= number_format($row['jumlah_tagihan'], 0, ',', '.') ?></div>
                        </td>
                        <td class="text-center px-4">
                            <div class="d-flex justify-content-center">
                                <a href="index.php?page=editpesan&id=<?= $row['id_pesanan'] ?>" class="btn-action-luxury btn-edit-lux" title="Edit Session">
                                    <i class="fas fa-pen-nib"></i>
                                </a>
                                <button onclick="confirmDelete(<?= $row['id_pesanan'] ?>)" class="btn-action-luxury btn-delete-lux" title="Purge Record">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; } else {
                        echo "<tr><td colspan='5' class='text-center py-5 text-muted'>No luxury records found.</td></tr>";
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="container mt-4 mb-5">
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                
                <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=daftar_pesan&halaman=<?= $halaman - 1; ?>" tabindex="-1">Previous</a>
                </li>

                <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                    <li class="page-item <?= ($halaman == $i) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=daftar_pesan&halaman=<?= $i; ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=daftar_pesan&halaman=<?= $halaman + 1; ?>">Next</a>
                </li>

            </ul>
        </nav>

        <div class="text-center text-muted mt-2">
            Halaman <?= $halaman; ?> dari <?= $total_halaman; ?>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'PURGE RECORD?',
            text: "This action will permanently erase the reservation from the elite database[cite: 3].",
            icon: 'warning',
            background: '#161616',
            color: '#ffffff',
            showCancelButton: true,
            confirmButtonColor: '#d4af37',
            cancelButtonColor: '#333',
            confirmButtonText: 'CONFIRM DELETE',
            cancelButtonText: 'CANCEL',
            borderRadius: '0'
        }).then((result) => {
            if (result.isConfirmed) { window.location.href = 'hapus.php?id=' + id; }
        })
    }
</script>