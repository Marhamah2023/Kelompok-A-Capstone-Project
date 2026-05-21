<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Ambil Data dari Form
    $nama    = mysqli_real_escape_string($conn, $_POST['nama_pemesan']);
    $nomor   = mysqli_real_escape_string($conn, $_POST['nomor_hp']);
    $tujuan  = mysqli_real_escape_string($conn, $_POST['tujuan_wisata']);
    $durasi  = (int)$_POST['durasi_wisata'];
    $peserta = (int)$_POST['jumlah_peserta'];
    $tagihan = (float)$_POST['jumlah_tagihan'];

    // 2. Olah Tanggal (Input dari form: waktu_pemesanan)
    $tgl_input = $_POST['waktu_pemesanan']; 
    // Untuk kolom tanggal_mulai_wisata (Format DATE: YYYY-MM-DD)
    $tgl_mulai = date('Y-m-d', strtotime($tgl_input));
    // Untuk kolom tanggal_pesanan (Format DATETIME: YYYY-MM-DD HH:MM:SS)
    $tgl_sekarang = date('Y-m-d H:i:s');

    // 3. Olah Layanan (Checkbox)
    $hotel = isset($_POST['layanan_penginapan']) ? 1 : 0;
    $trans = isset($_POST['layanan_transportasi']) ? 1 : 0;
    $makan = isset($_POST['layanan_makanan']) ? 1 : 0;

    // 4. Query Insert (Pastikan nama kolom sesuai db_umkm_pariwisata.sql)
    $sql = "INSERT INTO pesanan (
                nama_pemesan, 
                tujuan_wisata, 
                nomor_hp, 
                tanggal_mulai_wisata, 
                tanggal_pesanan, 
                durasi_wisata, 
                jumlah_peserta, 
                layanan_penginapan, 
                layanan_transportasi, 
                layanan_makanan, 
                jumlah_tagihan
            ) VALUES (
                '$nama', 
                '$tujuan', 
                '$nomor', 
                '$tgl_mulai', 
                '$tgl_sekarang', 
                $durasi, 
                $peserta, 
                $hotel, 
                $trans, 
                $makan, 
                $tagihan
            )";

    // 5. Eksekusi
    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Pesanan Berhasil Disimpan!');
                window.location.href = 'hasil_pesan.php';
              </script>";
    } else {
        echo "Error Database: " . mysqli_error($conn);
    }
} else {
    header("Location: form_pesan.php");
}

mysqli_close($conn);
?>