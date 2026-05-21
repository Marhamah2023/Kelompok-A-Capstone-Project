<?php
session_start();
include 'koneksi.php'; // Ubah dari koneksia.php ke koneksi.php

$username = trim($_POST['username']);
$password = trim($_POST['password']);

// Gunakan variabel $conn agar sesuai dengan koneksi.php
$username = mysqli_real_escape_string($conn, $username);
$password = mysqli_real_escape_string($conn, $password);

$query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($query);

if($cek > 0){
    $data = mysqli_fetch_assoc($query);
    $_SESSION['username'] = $username;
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['status'] = "login";
    
    header("location:admin/index.php");
} else {
    echo "<script>alert('Username atau Password Salah!'); window.location.href='login.php';</script>";
}
?>