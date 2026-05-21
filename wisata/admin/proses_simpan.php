<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_pemesan'];
    $hp = $_POST['nomor_hp'];
    $tujuan = $_POST['tujuan_wisata'];
    $durasi = $_POST['durasi_wisata'];
    $peserta = $_POST['jumlah_peserta'];
    $harga_paket = $_POST['harga_paket'];
    $tagihan = $_POST['jumlah_tagihan'];

    $layanan_penginapan = isset($_POST['layanan_penginapan']) ? 1 : 0;
    $layanan_transportasi = isset($_POST['layanan_transportasi']) ? 1 : 0;
    $layanan_makanan = isset($_POST['layanan_makanan']) ? 1 : 0;

    // Menambahkan NOW() untuk mengisi kolom tanggal_pesanan secara otomatis
    $sql = "INSERT INTO pesanan (nama_pemesan, nomor_hp, tujuan_wisata, durasi_wisata, jumlah_peserta, layanan_penginapan, layanan_transportasi, layanan_makanan, harga_paket, jumlah_tagihan, tanggal_pesanan) 
            VALUES ('$nama', '$hp', '$tujuan', '$durasi', '$peserta', '$layanan_penginapan', '$layanan_transportasi', '$layanan_makanan', '$harga_paket', '$tagihan', NOW())";

    if ($conn->query($sql) === TRUE) {
        header("Location: hasil_pesan.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>