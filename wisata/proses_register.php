<?php
// Samakan dengan nama file koneksi yang kamu punya
include 'koneksi.php'; 

// Gunakan variabel $conn sesuai isi file koneksi.php
$nama     = mysqli_real_escape_string($conn, $_POST['nama']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Pastikan tabel 'admin' sudah ada di database db_umkm_pariwisata
$sql = "INSERT INTO admin (nama, username, password) VALUES ('$nama', '$username', '$password')";

if(mysqli_query($conn, $sql)){
    echo "<script>alert('Registrasi Berhasil! Silahkan Login.'); window.location.href='login.php';</script>";
} else {
    // Jika error, cek apakah tabel 'admin' sudah dibuat
    echo "Error: " . mysqli_error($conn);
}
?>