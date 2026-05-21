<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pesanan = $_POST['id_pesanan'];
    $metode = $_POST['metode'];

    // Update status dan metode bayar
    $update = mysqli_query($conn, "UPDATE pesanan SET status_bayar = 'Menunggu Verifikasi', metode_bayar = '$metode' WHERE id_pesanan = '$id_pesanan'");

    if ($update) {
        // PERBAIKAN: Pastikan ada underscore (_) sesuai nama file fisik Anda
        header("Location: hasil_pesan.php?id=$id_pesanan");
        exit();
    }
}
?>