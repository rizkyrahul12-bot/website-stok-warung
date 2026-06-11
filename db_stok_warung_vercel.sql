-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2026 at 06:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_stok_warung`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE IF NOT EXISTS `barang` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_warung` varchar(100) NOT NULL,
  `alamat` varchar(200) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL DEFAULT 'Lainnya',
  `stok` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `user_id`, `nama_warung`, `alamat`, `nama_barang`, `kategori`, `stok`, `created_at`) VALUES
(1, 1, 'Warung Bu Siti', 'Jl. Melati No. 12', 'Sabun', 'Lainnya', 12, '2026-06-10 14:35:10'),
(2, 1, 'Warung Pak Budi', 'Jl. Mawar No. 5', 'Sabun', 'Lainnya', 5, '2026-06-10 14:35:10'),
(3, 1, 'Warung Barokah', 'Jl. Kenanga No. 8', 'Minyak Goreng', 'Lainnya', 10, '2026-06-10 14:35:10'),
(4, 1, 'Warung Amanah', 'Jl. Dahlia No. 7', 'Beras', 'Lainnya', 20, '2026-06-10 14:35:10'),
(5, 1, 'warung rahul', 'batam center', 'hd mild', 'Lainnya', 50, '2026-06-10 15:11:19'),
(6, 3, 'warung hamidah', 'pelita', 'surya besar', 'Lainnya', 30, '2026-06-10 15:18:11'),
(7, 3, 'warung kalapa', 'batu aji', 'kopi', 'Minuman', 30, '2026-06-10 15:57:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL,
  `nama_warung` varchar(100) DEFAULT NULL,
  `alamat_warung` varchar(200) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('penjual','pembeli') NOT NULL DEFAULT 'penjual',
  `nama_lengkap` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_warung`, `alamat_warung`, `username`, `password`, `created_at`, `role`, `nama_lengkap`) VALUES
(1, 'Warung Bu Siti', 'Jl. Melati No. 12', 'admin', '$2y$12$AHRSFtGo/hfYBxC6Hzn1a.lQ6BwyPKWUt8t8CjG6cwMyX9.azKEV2', '2026-06-10 14:57:57', 'penjual', NULL),
(3, 'warung hamidah', 'pelita', 'kalapa', '$2y$12$mmTL3E/6ETbmk/BElyRtY.TG.blaUHe68Lc06mLlgv5tnrzPbjPXu', '2026-06-10 15:17:00', 'penjual', NULL),
(4, NULL, 'Alamat warung belum diisi', 'gading', '$2y$12$Wa/CRH4d/17S4.Hfk.k/w.F/zQhzYStNF200wvCMdkIQUwjcGU3Oy', '2026-06-10 16:08:37', 'pembeli', 'gading');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
