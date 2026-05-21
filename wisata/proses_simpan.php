<?php
include 'koneksi.php';

// 1. Tangkap data dari POST
$nama_pemesan   = mysqli_real_escape_string($conn, $_POST['nama_pemesan']);
$nomor_hp       = $_POST['nomor_hp'];
$tujuan_wisata  = $_POST['tujuan_wisata'];
$durasi_wisata  = $_POST['durasi_wisata'];
$jumlah_peserta = $_POST['jumlah_peserta'];
$jumlah_tagihan = $_POST['jumlah_tagihan'];
$harga_paket    = isset($_POST['harga_paket']) ? $_POST['harga_paket'] : 0;

// 2. Format Tanggal
$tgl_input      = $_POST['tanggal_mulai_wisata']; 
$tgl_wisata     = date('Y-m-d', strtotime($tgl_input));
$tgl_sekarang   = date('Y-m-d H:i:s'); 

// 3. Layanan Tambahan
$hotel = isset($_POST['layanan_penginapan']) ? 1 : 0;
$trans = isset($_POST['layanan_transportasi']) ? 1 : 0;
$makan = isset($_POST['layanan_makanan']) ? 1 : 0;

// 4. Query SQL (Ditambah id_paket_wisata dan harga_paket agar tidak error)
$sql = "INSERT INTO pesanan (
            nama_pemesan, 
            tujuan_wisata, 
            nomor_hp, 
            tanggal_mulai_wisata, 
            tanggal_pesanan, 
            durasi_wisata, 
            id_paket_wisata,
            jumlah_peserta, 
            layanan_penginapan, 
            layanan_transportasi, 
            layanan_makanan, 
            harga_paket,
            jumlah_tagihan
        ) VALUES (
            '$nama_pemesan', 
            '$tujuan_wisata', 
            '$nomor_hp', 
            '$tgl_wisata', 
            '$tgl_sekarang', 
            '$durasi_wisata', 
            '0', 
            '$jumlah_peserta', 
            '$hotel', 
            '$trans', 
            '$makan', 
            '$harga_paket',
            '$jumlah_tagihan'
        )";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Reservasi Berhasil Diterima!'); window.location='hasil_pesan.php';</script>";
} else {
    echo "Error Detail: " . mysqli_error($conn);
}

mysqli_close($conn);
?>