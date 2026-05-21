<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_with_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_with_string($conn, $_POST['email']);
    $pesan = mysqli_real_escape_with_string($conn, $_POST['pesan']);

    $query = "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";

    if ($conn->query($query)) {
        echo "<script>alert('Pesan berhasil dikirim! Tim kami akan menghubungi Anda.'); window.location='kontak.php';</script>";
    } else {
        echo "Error: " . $query . "<br>" . $conn->error;
    }
}
?>