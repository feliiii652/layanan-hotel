-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 06, 2026 at 06:36 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id_kamar` int NOT NULL,
  `nomor_kamar` varchar(10) NOT NULL,
  `id_tipe` int DEFAULT NULL,
  `status` enum('Tersedia','Terisi','Kotor') DEFAULT 'Tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id_kamar`, `nomor_kamar`, `id_tipe`, `status`) VALUES
(8, '101', 1, 'Terisi'),
(9, '102', 1, 'Terisi'),
(10, '103', 1, 'Kotor'),
(11, '104', 1, 'Kotor'),
(12, '105', 1, 'Terisi'),
(17, '201', 2, 'Terisi'),
(18, '202', 2, 'Terisi'),
(19, '203', 2, 'Terisi'),
(20, '204', 2, 'Terisi'),
(21, '205', 2, 'Terisi'),
(26, '301', 3, 'Terisi'),
(27, '302', 3, 'Terisi'),
(28, '303', 3, 'Tersedia'),
(29, '304', 3, 'Tersedia'),
(30, '305', 3, 'Tersedia'),
(35, '401', 4, 'Tersedia'),
(36, '402', 4, 'Tersedia'),
(37, '403', 4, 'Tersedia'),
(38, '404', 4, 'Tersedia'),
(39, '405', 4, 'Tersedia'),
(44, '501', 5, 'Tersedia'),
(45, '502', 5, 'Tersedia'),
(46, '503', 5, 'Tersedia'),
(47, '504', 5, 'Tersedia'),
(48, '505', 5, 'Tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int NOT NULL,
  `kode_booking` varchar(20) DEFAULT NULL,
  `id_tamu` int DEFAULT NULL,
  `id_kamar` int DEFAULT NULL,
  `tgl_checkin` date NOT NULL,
  `tgl_checkout` date NOT NULL,
  `total_bayar` decimal(12,2) DEFAULT NULL,
  `status_bayar` enum('Pending','Lunas') DEFAULT 'Pending',
  `pesan_penolakan` text,
  `metode_bayar` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status_reservasi` enum('Booking','Check-In','Check-Out') NOT NULL DEFAULT 'Booking'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `kode_booking`, `id_tamu`, `id_kamar`, `tgl_checkin`, `tgl_checkout`, `total_bayar`, `status_bayar`, `pesan_penolakan`, `metode_bayar`, `created_at`, `bukti_bayar`, `status_reservasi`) VALUES
(59, NULL, 5, 35, '2026-02-04', '2026-02-06', '2500000.00', 'Pending', NULL, 'Bayar di Tempat', '2026-02-02 23:38:24', NULL, 'Booking'),
(60, NULL, 5, 46, '2026-02-04', '2026-02-12', '16000000.00', 'Lunas', NULL, 'QRIS Digital', '2026-02-02 23:38:55', NULL, 'Booking'),
(61, NULL, 5, 47, '2026-02-03', '2026-02-11', '16000000.00', 'Lunas', NULL, 'QRIS Digital', '2026-02-02 23:42:36', NULL, 'Booking'),
(62, NULL, 5, 48, '2026-02-05', '2026-02-19', '28000000.00', 'Lunas', NULL, 'Transfer Bank Mandiri', '2026-02-02 23:43:07', NULL, 'Booking'),
(63, NULL, 5, 36, '2026-02-03', '2026-02-05', '2500000.00', 'Lunas', NULL, 'QRIS Digital', '2026-02-02 23:46:19', NULL, 'Booking'),
(64, NULL, 5, 8, '2026-02-03', '2026-02-11', '4000000.00', 'Pending', NULL, 'Bayar di Tempat', '2026-02-03 02:05:20', NULL, 'Booking'),
(65, NULL, 5, 17, '2026-02-04', '2026-02-25', '18900000.00', 'Lunas', NULL, 'QRIS Digital', '2026-02-03 02:06:25', NULL, 'Booking'),
(66, NULL, 5, 9, '2026-02-03', '2026-02-25', '11000000.00', 'Lunas', NULL, 'Transfer Bank Mandiri', '2026-02-03 02:13:27', NULL, 'Booking'),
(67, NULL, 5, 12, '2026-02-03', '2026-02-06', '1500000.00', 'Lunas', NULL, 'QRIS Digital', '2026-02-03 02:31:53', NULL, 'Booking'),
(68, NULL, 5, 18, '2026-02-03', '2026-02-05', '1800000.00', 'Lunas', NULL, 'Transfer Bank Mandiri', '2026-02-03 02:49:14', 'STRUK_68_1770087070.png', 'Booking'),
(69, NULL, 5, 19, '2026-02-03', '2026-02-19', '14400000.00', 'Lunas', NULL, 'QRIS Digital', '2026-02-03 03:28:25', 'STRUK_69_1770089318.png', 'Check-In'),
(70, NULL, 5, 20, '2026-02-04', '2026-02-26', '19800000.00', 'Lunas', NULL, 'Transfer Bank Mandiri', '2026-02-03 03:32:56', 'STRUK_70_1770089585.png', 'Check-In'),
(71, NULL, 5, 21, '2026-02-11', '2026-02-28', '15300000.00', 'Pending', NULL, 'Bayar di Tempat', '2026-02-03 03:33:26', NULL, 'Booking'),
(74, NULL, 5, 26, '2026-02-03', '2026-02-05', '2300000.00', 'Pending', NULL, 'QRIS Digital', '2026-02-03 06:34:33', NULL, 'Booking'),
(75, NULL, 5, 27, '2026-02-03', '2026-02-05', '2300000.00', 'Lunas', NULL, 'QRIS Digital', '2026-02-03 06:34:42', 'STRUK_75_1770100494.png', 'Booking'),
(76, NULL, 28, 28, '2026-02-03', '2026-02-04', '1150000.00', 'Lunas', NULL, 'QRIS Digital', '2026-02-03 06:47:57', 'STRUK_76_1770101335.png', 'Check-Out');

-- --------------------------------------------------------

--
-- Table structure for table `tamu`
--

CREATE TABLE `tamu` (
  `id_tamu` int NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama_tamu` varchar(100) NOT NULL,
  `alamat` text,
  `no_telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tamu`
--

INSERT INTO `tamu` (`id_tamu`, `nik`, `nama_tamu`, `alamat`, `no_telp`, `email`) VALUES
(1, '1234567890123456', 'Felisya Nurul Amalia', NULL, '08123456789', 'feli@gmail.com'),
(5, '2345678901234567', 'Mufida Rahma', NULL, '081398765432', 'mufi@email.com'),
(7, '4567890123456789', 'felicia', NULL, '081234567890', 'felicia@gmail.com'),
(9, '1234567890234568', 'felii', NULL, '0987654321234', 'fanesya@gmail.com'),
(14, '7685987654325467', 'fane', NULL, '0865432456', 'fane@gmail.com'),
(24, '3246789435678434', 'mufida rahma', 'watubelah', '0765426789876', NULL),
(28, '7865534678900876', 'via amalia', 'cirebon', '0987654345757', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tipe_kamar`
--

CREATE TABLE `tipe_kamar` (
  `id_tipe` int NOT NULL,
  `nama_tipe` varchar(50) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `fasilitas` text,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tipe_kamar`
--

INSERT INTO `tipe_kamar` (`id_tipe`, `nama_tipe`, `harga`, `fasilitas`, `foto`) VALUES
(1, 'Deluxe King Suite', '500000.00', 'WIFI, AC, SMART TV, MINI BAR\r\n', NULL),
(2, 'Premium', '900000.00', 'Wifi, AC, LENGKAP', NULL),
(3, 'Superior Room', '1150000.00', 'AC, TV, WiFi, Shower, Twin Bed', NULL),
(4, 'Executive Suite', '1250000.00', 'Living Room, Bathtub, Kitchenette, Breakfast Inc.', NULL),
(5, 'Presidential Suite', '2000000.00', 'Private Pool, Butler Service, Luxury Living', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','resepsionis','tamu') NOT NULL DEFAULT 'tamu',
  `is_active` enum('0','1') NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama_lengkap`, `username`, `password`, `role`, `is_active`) VALUES
(1, 'Admin', 'admin', '$2a$12$jn7ANh1dnoK7GqEdE.cCYONlseONqhg.nB4Vag1XRpBDRgETYERHe', 'admin', '1'),
(2, 'Fanesya Zahrothussyita', 'fane', '$2y$10$30eRHnabyNZxYbMozu6Cye2aXjImP7sGyDxjxxa9RrUgSwE/CBZ3a', 'tamu', '1'),
(3, 'Nurul Amalia', 'nurul', '$2y$10$SozSoHGq9F3OCjXryknCXeRvX/xHhH/sgTriuohZkdctvZlCBg5oi', 'resepsionis', '1'),
(9, 'alima aprillia', 'april', '$2y$10$44ufbsj1rFd.23h0lCswFumOVJwN8goWSf0xD06Wg/ATi0hiAqHui', 'resepsionis', '1'),
(20, 'mufida rahma', 'mufi', '$2y$10$bwhq9dr9RMY8hsQsvMR7CeGXnGMJG.c2zO/ZsZmeLwYHNg34ABp1C', 'tamu', '1'),
(26, 'via amalia', 'via', '$2y$10$QgLAYkpB0EN/oOtx9xJHOuaBG/Rug6lqqup8LDjQeQ9XM/wlqPt3a', 'tamu', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id_kamar`),
  ADD UNIQUE KEY `nomor_kamar` (`nomor_kamar`),
  ADD KEY `id_tipe` (`id_tipe`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `id_tamu` (`id_tamu`),
  ADD KEY `id_kamar` (`id_kamar`);

--
-- Indexes for table `tamu`
--
ALTER TABLE `tamu`
  ADD PRIMARY KEY (`id_tamu`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- Indexes for table `tipe_kamar`
--
ALTER TABLE `tipe_kamar`
  ADD PRIMARY KEY (`id_tipe`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id_kamar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `tamu`
--
ALTER TABLE `tamu`
  MODIFY `id_tamu` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `tipe_kamar`
--
ALTER TABLE `tipe_kamar`
  MODIFY `id_tipe` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kamar`
--
ALTER TABLE `kamar`
  ADD CONSTRAINT `kamar_ibfk_1` FOREIGN KEY (`id_tipe`) REFERENCES `tipe_kamar` (`id_tipe`) ON DELETE SET NULL;

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `reservasi_ibfk_1` FOREIGN KEY (`id_tamu`) REFERENCES `tamu` (`id_tamu`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservasi_ibfk_2` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
