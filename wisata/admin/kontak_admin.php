<?php 
include 'koneksi.php'; // Memastikan koneksi ke database

// Mengambil data laporan dari tabel kontak (sesuaikan nama tabel Anda)
$query = "SELECT * FROM kontak ORDER BY id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Report - Kelompok A Destinasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --gold: #d4af37;
            --dark-luxury: #1a1a1a;
            --soft-gold: #f1d592;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: var(--dark-luxury);
        }

        /* Hero Section sesuai desain kontak.php */
        .admin-hero {
            background: linear-gradient(rgba(26, 26, 26, 0.8), rgba(26, 26, 26, 0.8)), 
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80');
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            border-bottom: 5px solid var(--gold);
        }

        /* Container Laporan dengan gaya Luxury */
        .report-container {
            background: var(--dark-luxury);
            border-radius: 40px;
            padding: 40px;
            color: white;
            margin-top: -50px;
            position: relative;
            z-index: 10;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
        }

        .table-luxury {
            color: white;
            border-color: rgba(212, 175, 55, 0.3);
        }

        .table-luxury th {
            color: var(--gold);
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            border-bottom: 2px solid var(--gold);
        }

        .btn-gold-sm {
            background: linear-gradient(135deg, #d4af37 0%, #f1d592 100%);
            color: #1a1a1a;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 5px 15px;
            text-decoration: none;
        }

        .badge-luxury {
            border: 1px solid var(--gold);
            color: var(--gold);
            padding: 5px 12px;
            border-radius: 50px;
        }
    </style>
</head>
<body>

    <section class="admin-hero">
        <div class="container">
            <span class="badge badge-luxury mb-3">ADMINISTRATOR</span>
            <h1>Laporan Pesan Masuk</h1>
            <p class="lead opacity-75">Daftar pesan dan konsultasi dari pelanggan (kontak.php).</p>
        </div>
    </section>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="report-container">
                    <div class="table-responsive">
                        <table class="table table-luxury align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>Pesan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?= $row['id'] ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td class="small opacity-75"><?= htmlspecialchars($row['pesan']) ?></td>
                                    <td>
                                        <a href="mailto:<?= $row['email'] ?>" class="btn-gold-sm">Balas Email</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>