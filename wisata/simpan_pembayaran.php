<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form modal
    $id_pesanan = mysqli_real_escape_string($conn, $_POST['id_pesanan']);
    $pesan      = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    // Tentukan folder
    $target_dir  = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    // Olah file
    $file_extension = strtolower(pathinfo($_FILES["bukti_tf"]["name"], PATHINFO_EXTENSION));
    $new_file_name  = "bukti_" . $id_pesanan . "_" . time() . "." . $file_extension;
    $target_file    = $target_dir . $new_file_name;

    if (move_uploaded_file($_FILES["bukti_tf"]["tmp_name"], $target_file)) {
        // UPDATE: Pastikan status_bayar dan metode_bayar terisi
        $sql = "UPDATE pesanan SET 
                status_bayar = 'Menunggu Verifikasi', 
                bukti_pembayaran = '$new_file_name',
                catatan = '$pesan',
                metode_bayar = 'Transfer Bank' 
                WHERE id_pesanan = '$id_pesanan'";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Bukti berhasil dikirim! Silakan tunggu verifikasi.'); window.location.href='hasil_pesan.php';</script>";
        } else {
            echo "Error Database: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Gagal mengunggah file. Pastikan folder uploads ada.'); window.history.back();</script>";
    }
}
?>