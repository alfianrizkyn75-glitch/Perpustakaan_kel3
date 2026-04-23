-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 22, 2026 at 10:03 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nis` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `kelas` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_general_ci,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `username`, `nis`, `kelas`, `alamat`, `email`, `telepon`, `password`, `role`) VALUES
(1, 'Alfian Rizky Nugraha', '12345678', 'XII RPL 1', 'Jl. Soekarno No.10, Cicendo, Bandung', '', '081234567890', '123', 'admin'),
(2, 'Budi Santoso', '12345679', 'XII RPL 1', 'Jl. Ahmad Yani No.25, Ujung Berung', '', '085712345678', '', 'admin'),
(3, 'Citra Dewi', '12345680', 'XII RPL 1', 'Jl. Gatot Subroto No.88, Buahbatu', '', '081223344556', '321', 'user'),
(4, 'Dedi Firmansyah', '12345681', 'XII RPL 2', 'Kp. Cijambe, Cileunyi', '', '087654321098', '', 'user'),
(5, 'Eka Putri Lestari', '12345682', 'XII RPL 2', 'Jl. PHH. Mustafa No.12, Astanaanyar', '', '089876543210', '', 'user'),
(6, 'Fajar Nugroho', '12345683', 'XII RPL 1', 'Jl. Jakarta No.45, Andir', '', '081112233445', '', 'user'),
(7, 'Gina Maharani', '12345684', 'XII RPL 2', 'Komplek Dayeuh Kolot', '', '082334455667', '', 'user'),
(8, 'Hendra Kurniawan', '12345685', 'XII RPL 1', 'Jl. Merdeka No.77, Regol', '', '083445566778', '', 'user'),
(9, 'Indah Permata', '12345686', 'XII RPL 2', 'Kp. Cisaruk, Padalarang', '', '084556677889', '', 'user'),
(10, 'Joko Widodo', '12345687', 'XII RPL 1', 'Jl. Asia Afrika No.99, Braga', '', '085667788990', '', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `penulis` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `penerbit` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun_terbit` year DEFAULT NULL,
  `nomor_buku` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stok` int DEFAULT '0',
  `real_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `nomor_buku`, `stok`, `real_time`) VALUES
(3, 'Pemrograman Web', 'Luke Welling, Laura Thomson', 'Elex Media', '2021', '9789792987656', 13, '2026-03-17 13:04:49'),
(4, 'Algoritma & Pemrograman', 'Basuki Yusuf Ismail', 'Andi', '2018', '9789792978905', 7, '2026-03-17 13:04:49'),
(5, 'Matematika Diskrit', 'Richard Johnsonbaugh', 'Penerbit Informatika', '2022', '9786230801238', 6, '2026-03-17 13:04:49'),
(6, 'Bahasa Indonesia Kelas XII', 'Kemdikbud', 'Kemendikbud', '2023', '9786020507891', 15, '2026-03-17 13:04:49'),
(7, 'Fisika SMA Kelas XII', 'Eli Khumaedi', 'Yrama Widya', '2022', '9786020789456', 11, '2026-03-17 13:04:49'),
(8, 'Sistem Operasi', 'Abraham Silberschatz', 'Salemba', '2021', '9786028456785', 3, '2026-03-17 13:04:49'),
(9, 'Jaringan Komputer', 'Behrouz A. Forouzan', 'Elex Media', '2020', '9789792984564', 9, '2026-03-17 13:04:49'),
(10, 'Struktur Data', 'Ir. Dwi Lestari, MT', 'Informatika', '2019', '9786230800453', 12, '2026-03-17 13:04:49'),
(11, 'Etika Profesi', 'Yulianto Hadiwijaya', 'Pustaka Pelajar', '2023', '9786234567890', 3, '2026-03-17 13:04:49'),
(12, 'Manajemen Proyek RPL', 'Bambang Eka Purnama', 'Andi', '2022', '9789792976543', 5, '2026-03-17 13:04:49'),
(13, 'Kearifan Lokal Jawa Barat', 'Dr. H. Asep Warlan Yusuf', 'Pustaka Jaya', '2021', '9786021234567', 8, '2026-03-17 13:04:49'),
(14, 'Novel Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', '2005', '9789799794514', 20, '2026-03-17 13:04:49'),
(15, 'Komik Si Bolang', 'Gola Gong', 'Gramedia', '2018', '9786020323456', 25, '2026-03-17 13:04:49');

-- --------------------------------------------------------

--
-- Table structure for table `denda`
--

CREATE TABLE `denda` (
  `id_denda` int NOT NULL,
  `id_pengembalian` int DEFAULT NULL,
  `id_anggota` int DEFAULT NULL,
  `jumlah_hari_terlambat` int DEFAULT '10',
  `denda_per_hari` int DEFAULT '2000',
  `total_denda` int DEFAULT '0',
  `status_pembayaran` enum('belum_bayar','lunas') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `bukti_pembayaran` text COLLATE utf8mb4_general_ci,
  `real_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `denda`
--

INSERT INTO `denda` (`id_denda`, `id_pengembalian`, `id_anggota`, `jumlah_hari_terlambat`, `denda_per_hari`, `total_denda`, `status_pembayaran`, `tanggal_bayar`, `bukti_pembayaran`, `real_time`) VALUES
(1, 3, 7, 5, 2000, 10000, 'lunas', '2026-04-21', NULL, '2026-03-17 13:22:10'),
(2, 5, 5, 29, 2000, 58000, 'lunas', '2026-04-21', NULL, '2026-04-21 16:01:21'),
(3, 6, 3, 30, 2000, 60000, 'lunas', '2026-04-21', NULL, '2026-04-21 16:05:56'),
(4, 8, 4, 32, 2000, 64000, 'lunas', '2026-04-22', NULL, '2026-04-22 04:58:35');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int NOT NULL,
  `id_anggota` int DEFAULT NULL,
  `id_buku` int DEFAULT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `status` enum('dipinjam','dikembalikan') COLLATE utf8mb4_general_ci DEFAULT 'dipinjam',
  `denda` int DEFAULT '0',
  `real_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_anggota`, `id_buku`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`, `denda`, `real_time`) VALUES
(3, 3, 3, '2026-03-15', '2026-03-22', 'dikembalikan', 0, '2026-03-17 13:20:34'),
(4, 1, 5, '2026-03-01', '2026-03-08', 'dikembalikan', 0, '2026-03-17 13:20:34'),
(5, 4, 7, '2026-03-14', '2026-03-21', 'dikembalikan', 0, '2026-03-17 13:20:34'),
(6, 5, 10, '2026-03-16', '2026-03-23', 'dikembalikan', 0, '2026-03-17 13:20:34'),
(7, 6, 6, '2026-03-11', '2026-03-18', '', 0, '2026-03-17 13:20:34'),
(8, 7, 14, '2026-03-13', '2026-03-20', 'dikembalikan', 0, '2026-03-17 13:20:34'),
(9, 10, 10, '2026-04-21', '2026-04-28', 'dikembalikan', 0, '2026-04-21 14:53:09'),
(10, 6, 8, '2026-04-21', '2026-04-28', 'dipinjam', 0, '2026-04-21 15:10:32'),
(11, 8, 12, '2026-04-20', '2026-04-27', 'dipinjam', 0, '2026-04-21 15:57:08'),
(12, 2, 7, '2026-04-21', '2026-04-28', 'dikembalikan', 0, '2026-04-21 23:26:33');

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id_pengembalian` int NOT NULL,
  `id_transaksi` int DEFAULT NULL,
  `tanggal_kembali` date NOT NULL,
  `keterlambatan` int DEFAULT '0',
  `denda_total` int DEFAULT '0',
  `catatan` text COLLATE utf8mb4_general_ci,
  `real_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengembalian`
--

INSERT INTO `pengembalian` (`id_pengembalian`, `id_transaksi`, `tanggal_kembali`, `keterlambatan`, `denda_total`, `catatan`, `real_time`) VALUES
(2, 4, '2026-03-07', 0, 0, 'Dikembalikan tepat waktu', '2026-03-17 13:21:31'),
(3, 8, '2026-03-25', 0, 0, 'Terlambat 5 hari, ada denda', '2026-03-17 13:21:31'),
(4, 9, '2026-04-21', 0, 0, '', '2026-04-21 15:16:04'),
(5, 6, '2026-04-21', 29, 58000, '', '2026-04-21 16:01:21'),
(6, 3, '2026-04-21', 30, 60000, '', '2026-04-21 16:05:56'),
(7, 12, '2026-04-22', 0, 0, '', '2026-04-22 04:57:28'),
(8, 5, '2026-04-22', 32, 64000, '', '2026-04-22 04:58:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`),
  ADD UNIQUE KEY `nis` (`nis`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD UNIQUE KEY `isbn` (`nomor_buku`);

--
-- Indexes for table `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`id_denda`),
  ADD UNIQUE KEY `id_pengembalian` (`id_pengembalian`),
  ADD KEY `id_anggota` (`id_anggota`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_anggota` (`id_anggota`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id_pengembalian`),
  ADD UNIQUE KEY `id_transaksi` (`id_transaksi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `denda`
--
ALTER TABLE `denda`
  MODIFY `id_denda` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id_pengembalian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `denda`
--
ALTER TABLE `denda`
  ADD CONSTRAINT `denda_ibfk_1` FOREIGN KEY (`id_pengembalian`) REFERENCES `pengembalian` (`id_pengembalian`) ON DELETE CASCADE,
  ADD CONSTRAINT `denda_ibfk_2` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE;

--
-- Constraints for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
