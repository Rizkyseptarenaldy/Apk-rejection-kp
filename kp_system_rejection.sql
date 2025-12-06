-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 30, 2025 at 05:01 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kp_system_rejection`
--

-- --------------------------------------------------------

--
-- Table structure for table `batches`
--

CREATE TABLE `batches` (
  `id` int(11) NOT NULL,
  `kode_batch` varchar(50) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `mesin_id` int(11) NOT NULL,
  `target_produksi` int(11) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('planning','running','completed','cancelled') DEFAULT 'planning',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `batches`
--

INSERT INTO `batches` (`id`, `kode_batch`, `nama_produk`, `mesin_id`, `target_produksi`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(7, 'BT004', 'Cap Kaki 5', 3, 3900, '2025-11-30', '2025-12-03', 'running', 22, '2025-11-30 03:09:27', '2025-11-30 03:09:27'),
(8, 'BT001', 'Adem Sari', 4, 3000, '2025-12-01', '2025-12-02', 'planning', 22, '2025-11-30 03:12:19', '2025-11-30 03:12:19');

-- --------------------------------------------------------

--
-- Table structure for table `batch_mesin`
--

CREATE TABLE `batch_mesin` (
  `id` int(10) UNSIGNED NOT NULL,
  `batch_id` int(11) NOT NULL,
  `mesin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `batch_mesin`
--

INSERT INTO `batch_mesin` (`id`, `batch_id`, `mesin_id`) VALUES
(1, 7, 3),
(2, 7, 4),
(3, 7, 5),
(4, 8, 4),
(5, 8, 5);

-- --------------------------------------------------------

--
-- Table structure for table `mesin`
--

CREATE TABLE `mesin` (
  `id` int(11) NOT NULL,
  `kode_mesin` varchar(20) NOT NULL,
  `nama_mesin` varchar(100) NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `status` enum('active','maintenance','inactive') DEFAULT 'active',
  `kapasitas_produksi` decimal(10,2) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mesin`
--

INSERT INTO `mesin` (`id`, `kode_mesin`, `nama_mesin`, `lokasi`, `status`, `kapasitas_produksi`, `created_by`, `created_at`, `updated_at`) VALUES
(3, 'MS-234', 'Mesin Casher 01', 'Packing', 'active', 10000.00, 22, '2025-11-30 01:54:15', '2025-11-30 01:54:15'),
(4, 'MS-456', 'Mesin Casher 02', 'Feeling', 'active', 15000.00, 22, '2025-11-30 01:55:02', '2025-11-30 01:55:02'),
(5, 'MS-6789', 'Mesin Casher 03', 'Preparasi', 'active', 20000.00, 22, '2025-11-30 01:55:32', '2025-11-30 01:55:43');

-- --------------------------------------------------------

--
-- Table structure for table `rejection`
--

CREATE TABLE `rejection` (
  `id` int(11) NOT NULL,
  `batch_id` int(11) NOT NULL,
  `mesin_id` int(11) NOT NULL,
  `shift` enum('shift_1','shift_2','shift_3') NOT NULL,
  `tanggal_rejection` date NOT NULL,
  `jam_rejection` time NOT NULL,
  `jenis_rejection` enum('cacat_produksi','material_defect','operator_error','mesin_trouble','lainnya') NOT NULL,
  `quantity` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('open','in_progress','resolved','closed') DEFAULT 'open',
  `reported_by` int(11) NOT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rejection`
--

INSERT INTO `rejection` (`id`, `batch_id`, `mesin_id`, `shift`, `tanggal_rejection`, `jam_rejection`, `jenis_rejection`, `quantity`, `deskripsi`, `status`, `reported_by`, `approved_by`, `created_at`, `updated_at`) VALUES
(5, 7, 3, 'shift_1', '2025-11-30', '12:24:00', 'cacat_produksi', 1234, 'Mohon Approval nya', 'resolved', 25, 24, '2025-11-30 10:24:33', '2025-11-30 10:25:05'),
(6, 8, 5, 'shift_3', '2025-11-30', '10:26:00', 'material_defect', 221, 'Mohon Approvallnya', 'resolved', 24, 24, '2025-11-30 10:26:34', '2025-11-30 10:26:44');

-- --------------------------------------------------------

--
-- Table structure for table `rejection_approval_log`
--

CREATE TABLE `rejection_approval_log` (
  `id` int(11) NOT NULL,
  `rejection_id` int(11) NOT NULL,
  `action` enum('approve','reject','review') NOT NULL,
  `notes` text DEFAULT NULL,
  `action_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff_produksi','manager_produksi','qa') NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `nama_lengkap`, `email`, `is_active`, `created_at`, `updated_at`) VALUES
(22, 'rikisetiyopambudi', '$2y$10$cCsFbzS14W6wIr72nH1pz.B80aqEGIEPGwStXv3CB2pMu7IeumXvy', 'admin', 'rikisetiyopambudi', 'rikisetiyopambudi@gmail.com', 1, '2025-11-29 12:02:29', '2025-11-29 12:02:29'),
(23, 'rikiproduksi', '$2y$10$ikVbCNB.K8c2Xu6aSiUBPeP0r.Ly/DeAE3mJyvm3PcgHm2mq2vch2', 'staff_produksi', 'rikiproduksi', 'rikiproduksi@gmail.com', 1, '2025-11-29 12:06:10', '2025-11-29 12:06:10'),
(24, 'rikimanager', '$2y$10$Ok5umVw48e.udcE7RxRyguqnV/g8uLlOC2NLw9rSjAls2sCkBi/1e', 'manager_produksi', 'rikimanager', 'rikimanager@gmail.com', 1, '2025-11-29 12:06:32', '2025-11-29 12:06:32'),
(25, 'rikiqa', '$2y$10$o3mykfGetOmADVM/LOGG1.TQTwu1wD240/ZC53QfjS2pIuFl4/mPG', 'qa', 'rikiqa', 'rikiqa@gmail.com', 1, '2025-11-29 12:06:48', '2025-11-29 12:06:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `batches`
--
ALTER TABLE `batches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_batch` (`kode_batch`),
  ADD KEY `mesin_id` (`mesin_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `batch_mesin`
--
ALTER TABLE `batch_mesin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `batch_id` (`batch_id`),
  ADD KEY `mesin_id` (`mesin_id`);

--
-- Indexes for table `mesin`
--
ALTER TABLE `mesin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_mesin` (`kode_mesin`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `rejection`
--
ALTER TABLE `rejection`
  ADD PRIMARY KEY (`id`),
  ADD KEY `batch_id` (`batch_id`),
  ADD KEY `mesin_id` (`mesin_id`),
  ADD KEY `reported_by` (`reported_by`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `rejection_approval_log`
--
ALTER TABLE `rejection_approval_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rejection_id` (`rejection_id`),
  ADD KEY `action_by` (`action_by`);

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
-- AUTO_INCREMENT for table `batches`
--
ALTER TABLE `batches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `batch_mesin`
--
ALTER TABLE `batch_mesin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mesin`
--
ALTER TABLE `mesin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `rejection`
--
ALTER TABLE `rejection`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rejection_approval_log`
--
ALTER TABLE `rejection_approval_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `batches`
--
ALTER TABLE `batches`
  ADD CONSTRAINT `batches_ibfk_1` FOREIGN KEY (`mesin_id`) REFERENCES `mesin` (`id`),
  ADD CONSTRAINT `batches_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `batch_mesin`
--
ALTER TABLE `batch_mesin`
  ADD CONSTRAINT `batch_mesin_ibfk_1` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `batch_mesin_ibfk_2` FOREIGN KEY (`mesin_id`) REFERENCES `mesin` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `mesin`
--
ALTER TABLE `mesin`
  ADD CONSTRAINT `mesin_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `rejection`
--
ALTER TABLE `rejection`
  ADD CONSTRAINT `rejection_ibfk_1` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`),
  ADD CONSTRAINT `rejection_ibfk_2` FOREIGN KEY (`mesin_id`) REFERENCES `mesin` (`id`),
  ADD CONSTRAINT `rejection_ibfk_3` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `rejection_ibfk_4` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `rejection_approval_log`
--
ALTER TABLE `rejection_approval_log`
  ADD CONSTRAINT `rejection_approval_log_ibfk_1` FOREIGN KEY (`rejection_id`) REFERENCES `rejection` (`id`),
  ADD CONSTRAINT `rejection_approval_log_ibfk_2` FOREIGN KEY (`action_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
