-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 02, 2026 at 07:06 PM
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
-- Database: `db_lowongan_251011701256`
--

-- --------------------------------------------------------

--
-- Table structure for table `lowongan`
--

CREATE TABLE `lowongan` (
  `id` bigint(20) NOT NULL,
  `nama_perusahaan` varchar(100) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `gaji` int(11) NOT NULL,
  `tipe_kerja` enum('Full-time','Part-time','Remote','Contract') NOT NULL,
  `logo` varchar(255) NOT NULL,
  `tgl_expired` date NOT NULL,
  `status` enum('Aktif','Tidak Aktif') NOT NULL,
  `tgl_daftar` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lowongan`
--

INSERT INTO `lowongan` (`id`, `nama_perusahaan`, `posisi`, `gaji`, `tipe_kerja`, `logo`, `tgl_expired`, `status`, `tgl_daftar`) VALUES
(251011701256, 'PT Sasmita Jaya Global', 'Backend Web Developer', 9500000, 'Full-time', 'default.png', '2026-08-30', 'Aktif', '2026-07-02 15:41:40'),
(251011701257, 'Tech Solution Indonesia', 'Frontend Engineer', 8000000, 'Remote', 'default.png', '2026-07-15', 'Aktif', '2026-07-02 15:41:40'),
(251011701258, 'Solusi Digital Kreatif', 'UI/UX Designer', 7000000, 'Part-time', 'default.png', '2026-05-20', 'Tidak Aktif', '2026-07-02 15:41:40'),
(251011701259, 'Maju Bersama Cargo', 'IT Support Specialist', 6000000, 'Full-time', 'default.png', '2026-09-01', 'Aktif', '2026-07-02 15:41:40'),
(251011701260, 'E-Commerce Nusantara', 'DevOps Engineer', 14000000, 'Remote', 'default.png', '2026-08-10', 'Aktif', '2026-07-02 15:41:40'),
(251011701261, 'PT. DAMITEK', 'Manager', 20000000, 'Full-time', 'default.png', '2026-07-30', 'Aktif', '2026-07-02 15:47:10'),
(251011701262, 'PT. YAOB', 'IT Designer', 18000000, 'Full-time', 'default.png', '2026-07-30', 'Tidak Aktif', '2026-07-02 15:50:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `password`) VALUES
(1, 'Seva Dhyno Fazriansyah', 'Dhyno', '$2y$10$dMEcVpsYaWR17lLtj0Xg..MPt3AaOIlYsi2iIDq6pX5EiWgFTpIta');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lowongan`
--
ALTER TABLE `lowongan`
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
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
