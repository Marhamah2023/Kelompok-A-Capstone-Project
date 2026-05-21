<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form modal di hasil_pesan_5.php
    $laporan_baru = [
        'id_pesanan'    => $_POST['id_pesanan'],
        'nama_pemesan'  => $_POST['nama_pemesan'],
        'nomor_hp'      => $_POST['nomor_hp'],
        'tujuan_wisata' => $_POST['tujuan_wisata'],
        'pesan'         => $_POST['pesan'],
        'waktu_lapor'   => date('H:i')
    ];

    // Masukkan ke dalam array session pesan[cite: 3]
    if (!isset($_SESSION['pesan'])) {
        $_SESSION['pesan'] = [];
    }
    
    $_SESSION['pesan'][] = $laporan_baru;

    // Arahkan kembali ke halaman riwayat
    header("Location: hasil_pesan.php?status=terkirim");
    exit();
}
?>