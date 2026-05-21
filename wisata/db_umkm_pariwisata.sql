-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 10, 2026 at 04:34 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_umkm_pariwisata`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama`, `username`, `password`) VALUES
(1, 'Administrator', 'admin', 'admin'),
(2, 'ajo jj', 'ajo', 'ajo'),
(3, 'hanira prapo', 'hanira', 'hanira');

-- --------------------------------------------------------

--
-- Table structure for table `destinasi`
--

CREATE TABLE `destinasi` (
  `id_destinasi` int(11) NOT NULL,
  `nama_destinasi` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `video_id` varchar(50) DEFAULT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destinasi`
--

INSERT INTO `destinasi` (`id_destinasi`, `nama_destinasi`, `lokasi`, `deskripsi`, `gambar`, `video_id`, `harga`) VALUES
(4, 'kawah bromo', 'Jawa Timur, Indonesia', 'Anda bisa melihat asap belerang yang keluar dari kawah dan mencium bau khasnya. Untuk mencapai kawah, Anda harus menuruni bukit dan menyeberangi lautan pasir, kemudian menaiki tangga sebanyak 250 anak tangga.', 'kawah.jpg', NULL, 250000),
(5, 'The Royal Bali', 'Bali, Indonesia', 'Nikmati kemewahan pulau dewata dengan layanan kelas dunia dan pemandangan pantai eksklusif.', 'bali.jpg', 'bNmU90_N9f8', 4500000),
(6, 'Paradise Raja Ampat', 'Papua Barat, Indonesia', 'Surga bawah laut terakhir di dunia dengan keanekaragaman hayati yang tak tertandingi.', 'raja2.jpg', '88mE6v_A0zk', 8500000),
(7, 'Lakeside Glamping', 'Ciwidey, Bandung', 'Pengalaman menginap mewah di pinggir danau Situ Patenggang dengan udara pegunungan yang asri.', 'ciwidey.jpg', 'https://youtu.be/f3jqNpdxpB0?si=LtLBGuhC8sqMbT2S', 2500000),
(8, 'Green Canyon Elite', 'Pangandaran, Jawa Barat', 'Menyusuri sungai hijau toska yang diapit tebing tinggi dan stalaktit yang memesona.', 'canyon.jpg', 'GZ6-v_Z7nSg', 1200000),
(9, 'Tahura Sultan Adam', 'Kab. Banjar, Kalimantan Selatan', 'Puncak perbukitan dengan pemandangan awan dan situs bersejarah pesanggrahan Belanda.', 'tahura.jpg', 'P_VfP8Y_fLg', 750000);

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

CREATE TABLE `kontak` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `waktu_kirim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kontak`
--

INSERT INTO `kontak` (`id`, `nama`, `email`, `pesan`, `waktu_kirim`) VALUES
(1, '', '', '', '2026-05-06 03:29:14'),
(2, '', '', '', '2026-05-06 03:56:25'),
(3, '', '', '', '2026-05-06 03:58:23'),
(4, '', '', '', '2026-05-06 03:58:44'),
(5, '', '', '', '2026-05-06 03:59:16'),
(6, 'fahri', 'fahri@gmail.com', 'ghasdvbkhDBKHbd', '2026-05-06 04:08:26'),
(7, 'fahsksd', 'fahjsri@gmail.com', 'ghasdvbkhDBKHbdsl', '2026-05-06 04:09:21'),
(8, 'fahsksd', 'fahjsri@gmail.com', 'ghasdvbkhDBKHbdsl', '2026-05-06 04:09:58'),
(9, 'ajo', 'ajo@gmail.com', 'bang saya sudah pesan tapi blumm bayar', '2026-05-08 11:20:15'),
(10, 'hasan', 'hbhasbkjsk@gmail.com', 'mantap bang ', '2026-05-09 06:16:52');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` bigint(20) NOT NULL,
  `nama_pemesan` varchar(125) NOT NULL,
  `tujuan_wisata` varchar(150) NOT NULL,
  `nomor_hp` varchar(12) NOT NULL,
  `tanggal_mulai_wisata` date NOT NULL,
  `tanggal_pesanan` datetime NOT NULL DEFAULT current_timestamp(),
  `durasi_wisata` int(11) NOT NULL,
  `id_paket_wisata` int(11) NOT NULL,
  `layanan_penginapan` tinyint(1) DEFAULT NULL,
  `layanan_transportasi` tinyint(1) DEFAULT NULL,
  `layanan_makanan` tinyint(1) DEFAULT NULL,
  `jumlah_peserta` int(11) NOT NULL,
  `harga_paket` decimal(10,2) DEFAULT NULL,
  `jumlah_tagihan` decimal(10,2) DEFAULT NULL,
  `waktu_pemesanan` datetime DEFAULT current_timestamp(),
  `status_bayar` varchar(50) DEFAULT 'Belum Bayar',
  `metode_bayar` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `nama_pemesan`, `tujuan_wisata`, `nomor_hp`, `tanggal_mulai_wisata`, `tanggal_pesanan`, `durasi_wisata`, `id_paket_wisata`, `layanan_penginapan`, `layanan_transportasi`, `layanan_makanan`, `jumlah_peserta`, `harga_paket`, `jumlah_tagihan`, `waktu_pemesanan`, `status_bayar`, `metode_bayar`, `bukti_pembayaran`, `catatan`) VALUES
(1, 'John Doe', '', '081234567890', '2024-08-15', '2024-08-08 12:00:00', 2, 1, 1, 1, 1, 2, 4400000.00, 8800000.00, '2026-05-04 22:26:28', 'Belum Bayar', NULL, NULL, NULL),
(5, 'Pak Wendi', '', '087216267361', '2002-02-02', '2024-08-08 00:00:00', 1, 0, 0, 1, 0, 2, 1200000.00, 2400000.00, '2026-05-04 22:26:28', 'Belum Bayar', NULL, NULL, NULL),
(11, 'GOJO', 'Green Canyon', '09283717772', '2024-08-08', '2024-08-08 00:00:00', 1, 0, 1, 1, 0, 1, 2200000.00, 2200000.00, '2026-05-04 22:26:28', 'Belum Bayar', NULL, NULL, NULL),
(21, 'thorik', 'Candi Borobudur', '0813299439', '0000-00-00', '0000-00-00 00:00:00', 1, 0, 1, 1, 1, 1, 2700000.00, 2700000.00, '2026-05-04 22:26:28', 'Belum Bayar', NULL, NULL, NULL),
(22, 'Anggi ', 'Pulau Komodo', '082939212002', '0000-00-00', '0000-00-00 00:00:00', 8, 0, 1, 1, 1, 12, 2700000.00, 99999999.99, '2026-05-04 22:26:28', 'Belum Bayar', NULL, NULL, NULL),
(23, 'Marhamah', 'Raja Ampat', '0288222932', '0000-00-00', '0000-00-00 00:00:00', 5, 0, 1, 1, 0, 3, 2200000.00, 33000000.00, '2026-05-04 22:26:28', 'Belum Bayar', NULL, NULL, NULL),
(24, 'yessy', 'Candi Borobudur', '0273832292', '0000-00-00', '0000-00-00 00:00:00', 7, 0, 1, 0, 1, 5, 1500000.00, 52500000.00, '2026-05-04 22:26:28', 'Belum Bayar', NULL, NULL, NULL),
(25, 'Stefanus', 'Gunung Bromo', '082172118228', '0000-00-00', '0000-00-00 00:00:00', 3, 0, 1, 1, 0, 1, 2200000.00, 6600000.00, '2026-05-04 22:26:28', 'Belum Bayar', NULL, NULL, NULL),
(26, 'septian', 'Batu Karas', '0980090', '0000-00-00', '2026-05-06 12:59:00', 1, 0, 1, 1, 1, 1, 500000.00, 1150000.00, '2026-05-04 22:26:28', 'Belum Bayar', NULL, NULL, NULL),
(27, 'asgar', 'Raja Ampat', '90802', '0322-03-30', '0000-00-00 00:00:00', 2, 0, 1, 0, 1, 1, 3200000.00, 3200000.00, '2026-05-04 22:45:39', 'Belum Bayar', NULL, NULL, NULL),
(28, 'ma ari', 'Pulau Komodo', '93903000292', '0000-00-00', '0000-00-00 00:00:00', 1, 0, 1, 1, 1, 1, 0.00, 2700000.00, '2026-05-04 23:02:58', 'Belum Bayar', NULL, NULL, NULL),
(29, 'ljlkn', 'Gunung Bromo', '900000000', '0000-00-00', '0000-00-00 00:00:00', 1, 0, 0, 1, 0, 1, 0.00, 1200000.00, '2026-05-04 23:07:13', 'Belum Bayar', NULL, NULL, NULL),
(30, 'jhajnaj', 'Raja Ampat', '0099900', '0000-00-00', '0000-00-00 00:00:00', 1, 0, 1, 1, 1, 1, 0.00, 2700000.00, '2026-05-04 23:11:58', 'Belum Bayar', NULL, NULL, NULL),
(31, 'jhajnaj', 'Raja Ampat', '0099900', '0000-00-00', '0000-00-00 00:00:00', 1, 0, 1, 0, 1, 1, 0.00, 1500000.00, '2026-05-04 23:13:03', 'Belum Bayar', NULL, NULL, NULL),
(32, 'jhbionlknlk', 'Raja Ampat', '98987897', '0000-00-00', '0000-00-00 00:00:00', 1, 0, 0, 1, 0, 1, 0.00, 1200000.00, '2026-05-04 23:22:36', 'Belum Bayar', NULL, NULL, NULL),
(34, 'anggi rizki fddd', 'Raja Ampat', '081318550329', '2026-02-07', '2026-05-04 00:00:00', 7, 0, 1, 0, 1, 1, 3200000.00, 45500000.00, '2026-05-08 10:04:12', 'Belum Bayar', NULL, NULL, NULL),
(35, 'ipang', 'Raja Ampat', '0812738882', '2026-07-02', '2026-05-08 00:00:00', 1, 0, 1, 1, 1, 2, NULL, 15400000.00, '2026-05-08 22:56:16', 'Belum Bayar', NULL, NULL, NULL),
(36, 'dito', 'Raja Ampat', '0974839329', '2026-10-09', '2026-05-08 00:00:00', 2, 0, 1, 1, 1, 1, NULL, 15400000.00, '2026-05-08 23:01:47', 'Belum Bayar', NULL, NULL, NULL),
(37, 'skkk', 'Raja Ampat', '4893', '2026-02-04', '2026-05-08 00:00:00', 1, 0, 0, 1, 0, 1, NULL, 6200000.00, '2026-05-08 23:12:26', 'Belum Bayar', NULL, NULL, NULL),
(38, 'maman', 'Bali', '0383020', '2026-06-01', '2026-05-08 00:00:00', 1, 0, 1, 1, 1, 1, NULL, 5700000.00, '2026-05-08 23:57:47', 'Belum Bayar', NULL, NULL, NULL),
(39, 'teguh', 'Raja Ampat', '430303', '2026-07-09', '2026-05-08 00:00:00', 1, 0, 1, 0, 0, 3, 1000000.00, 3000000.00, '2026-05-08 23:59:34', 'Belum Bayar', NULL, NULL, NULL),
(40, 'axxzx', 'Candi Borobudur', '34', '1970-01-01', '2026-10-10 19:26:00', 2, 0, 1, 1, 1, 5, 4400000.00, 22000000.00, '2026-05-09 00:26:41', 'Belum Bayar', NULL, NULL, NULL),
(41, 'assss', 'Raja Ampat', '09910', '1970-01-01', '2026-05-08 19:44:40', 2, 0, 1, 1, 1, 2, NULL, 30800000.00, '2026-05-09 00:44:40', 'Belum Bayar', NULL, NULL, NULL),
(42, 'susan', 'Tahura', '2090922', '1970-01-01', '2026-05-09 08:37:56', 1, 0, 0, 1, 1, 1, NULL, 2500000.00, '2026-05-09 13:37:56', 'Belum Bayar', NULL, NULL, NULL),
(43, 'konate', 'Raja Ampat', '09808088', '2026-01-01', '2026-05-09 09:40:17', 2, 0, 0, 0, 1, 2, NULL, 22000000.00, '2026-05-09 14:40:17', 'Belum Bayar', NULL, NULL, NULL),
(44, 'adi', 'Candi Borobudur', '98808', '1970-01-01', '2026-05-09 09:48:42', 1, 0, 1, 0, 0, 1, NULL, 3000000.00, '2026-05-09 14:48:42', 'Belum Bayar', NULL, NULL, NULL),
(45, 'klnlknl', 'Dufan Jakarta', '00990', '1970-01-01', '2026-05-09 09:58:55', 1, 0, 0, 1, 1, 1, NULL, 2700000.00, '2026-05-09 14:58:55', 'Belum Bayar', NULL, NULL, NULL),
(46, 'zbjk js', 'Candi Borobudur', '090908', '1970-01-01', '2026-05-09 10:01:56', 1, 0, 0, 0, 1, 1, NULL, 2500000.00, '2026-05-09 15:01:56', 'Belum Bayar', NULL, NULL, NULL),
(47, 'zbjk jsua', 'Candi Borobudur', '090908', '1970-01-01', '2026-05-09 10:02:51', 1, 0, 0, 1, 1, 1, NULL, 3700000.00, '2026-05-09 15:02:51', 'Belum Bayar', NULL, NULL, NULL),
(48, 'hbjzjhbzj', 'Gunung Bromo', '093839', '1970-01-01', '2026-05-09 10:05:32', 1, 0, 1, 1, 1, 1, NULL, 5700000.00, '2026-05-09 15:05:32', 'Belum Bayar', NULL, NULL, NULL),
(49, 'anggiati', 'Gunung Bromo', '97098', '2026-05-05', '2026-05-09 10:14:24', 1, 0, 1, 1, 1, 2, 3000000.00, 11400000.00, '2026-05-09 15:14:24', 'Belum Bayar', NULL, NULL, NULL),
(50, '', '', '', '1970-01-01', '2026-05-09 15:19:35', 0, 0, 0, 0, 0, 0, 0.00, 0.00, '2026-05-09 15:19:35', 'Belum Bayar', NULL, NULL, NULL),
(51, '', '', '', '1970-01-01', '2026-05-09 15:19:39', 0, 0, 0, 0, 0, 0, 0.00, 0.00, '2026-05-09 15:19:39', 'Belum Bayar', NULL, NULL, NULL),
(52, '', '', '', '1970-01-01', '2026-05-09 15:19:42', 0, 0, 0, 0, 0, 0, 0.00, 0.00, '2026-05-09 15:19:42', 'Belum Bayar', NULL, NULL, NULL),
(53, '', '', '', '1970-01-01', '2026-05-09 15:20:54', 0, 0, 0, 0, 0, 0, 0.00, 0.00, '2026-05-09 15:20:54', 'Belum Bayar', NULL, NULL, NULL),
(54, '', '', '', '1970-01-01', '2026-05-09 15:21:01', 0, 0, 0, 0, 0, 0, 0.00, 0.00, '2026-05-09 15:21:01', 'Belum Bayar', NULL, NULL, NULL),
(55, '', '', '', '1970-01-01', '2026-05-09 15:26:41', 0, 0, 0, 0, 0, 0, 0.00, 0.00, '2026-05-09 15:26:41', 'Belum Bayar', NULL, NULL, NULL),
(56, 'maman', 'Raja Ampat', '92983232', '2026-01-01', '2026-05-09 15:26:45', 2, 0, 1, 1, 1, 1, 0.00, 15400000.00, '2026-05-09 15:26:45', 'Belum Bayar', NULL, NULL, NULL),
(57, 'shbsbs', 'Gunung Bromo', '293902', '2026-05-01', '2026-01-01 10:32:00', 2, 0, 1, 1, 1, 3, 4400000.00, 13200000.00, '2026-05-09 15:32:19', 'Belum Bayar', NULL, NULL, NULL),
(58, 'acong', 'Dufan Jakarta', '09090', '2026-01-01', '2026-05-09 16:13:39', 2, 0, 1, 1, 1, 2, 2200000.00, 22800000.00, '2026-05-09 21:13:39', 'Menunggu Verifikasi', 'Transfer Bank', 'bukti_58_1778345201.jpeg', 'bayar nih bang '),
(59, 'nana', 'Bali', 'o9899', '2026-05-09', '2026-05-09 16:18:01', 1, 0, 0, 1, 1, 2, 3000000.00, 12000000.00, '2026-05-09 21:18:01', 'Menunggu Verifikasi', 'Transfer Bank', 'bukti_59_1778344775.jpeg', 'udah a');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `destinasi`
--
ALTER TABLE `destinasi`
  ADD PRIMARY KEY (`id_destinasi`);

--
-- Indexes for table `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `destinasi`
--
ALTER TABLE `destinasi`
  MODIFY `id_destinasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
