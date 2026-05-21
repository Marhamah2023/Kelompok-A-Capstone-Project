<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pesanan    = $_POST['id_pesanan'];
    $pesan         = $_POST['pesan'];
    $nama_pemesan  = $_POST['nama_pemesan'];
    $tujuan_wisata = $_POST['tujuan_wisata'];

    if (!isset($_SESSION['pesan'])) {
        $_SESSION['pesan'] = array();
    }

    // Masukkan data ke session
    array_unshift($_SESSION['pesan'], array(
        'id_pesanan'    => $id_pesanan,
        'pesan'         => $pesan,
        'nama_pemesan'  => $nama_pemesan,
        'tujuan_wisata' => $tujuan_wisata
    ));

    // PERBAIKAN DI SINI: Nama file harus hasil_pesan.php (tanpa 'an')
    echo "<script>alert('Pesan berhasil dikirim!'); window.location.href='hasil_pesan.php';</script>";
}
?>