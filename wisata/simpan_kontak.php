<?php
include 'koneksi.php'; // Mengambil koneksi database[cite: 19]

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap data dari form[cite: 22]
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    // Query simpan ke tabel kontak sesuai struktur .sql Anda[cite: 26]
    $query = "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";

    if ($conn->query($query)) {
        // Jika berhasil, munculkan pesan dan kembali ke halaman kontak[cite: 22]
        echo "<script>
                alert('Pesan berhasil terkirim ke admin!');
                window.location.href='kontak.php';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>