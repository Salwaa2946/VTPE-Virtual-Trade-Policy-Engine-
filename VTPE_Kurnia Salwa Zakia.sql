-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 23, 2026 at 07:58 AM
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
-- Database: `vtpe2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level_akses` enum('Super Admin','Admin') DEFAULT 'Admin',
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `nama_admin`, `username`, `email`, `password`, `level_akses`, `last_login`) VALUES
(1, 'Administrator', 'admin', 'admin@vtpe.com', '0192023a7bbd73250516f069df18b500', 'Super Admin', '2026-06-17 11:37:19');

-- --------------------------------------------------------

--
-- Table structure for table `komoditas`
--

CREATE TABLE `komoditas` (
  `komoditas_id` int NOT NULL,
  `nama_komoditas` varchar(100) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `komoditas`
--

INSERT INTO `komoditas` (`komoditas_id`, `nama_komoditas`, `kategori`, `deskripsi`) VALUES
(2, 'SAPU', 'PERABOTAN', 'yang ada dirumah'),
(3, 'PERTANIAN', 'ADA LAH', 'IYA ITU POKOK');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `laporan_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `admin_id` int DEFAULT NULL,
  `judul_laporan` varchar(255) DEFAULT NULL,
  `tanggal_laporan` datetime DEFAULT CURRENT_TIMESTAMP,
  `isi_laporan` longtext,
  `jenis_laporan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `negara`
--

CREATE TABLE `negara` (
  `negara_id` int NOT NULL,
  `nama_negara` varchar(100) NOT NULL,
  `kode_negara` varchar(10) NOT NULL,
  `kawasan` varchar(100) DEFAULT NULL,
  `mata_uang` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `negara`
--

INSERT INTO `negara` (`negara_id`, `nama_negara`, `kode_negara`, `kawasan`, `mata_uang`) VALUES
(2, 'Indonesia', '17', 'Asia ', 'RUPIAH'),
(3, 'China', '12', 'Asia ', 'DOLLAR');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `user_id` int NOT NULL,
  `nama_pengguna` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Analis','Pemerintah','Investor','Perusahaan') DEFAULT 'Analis',
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `tanggal_daftar` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`user_id`, `nama_pengguna`, `email`, `password`, `role`, `status`, `tanggal_daftar`) VALUES
(2, 'kurnia', 'zakiyawawa6@gmail.com', '9f679704b056740f0bc3951e0662c005', 'Analis', 'Aktif', '2026-06-17 00:58:20'),
(4, 'salwa', 'zakiyawawa509@gmail.com', '873cbb0f0e38d5a6e0a6fd02bef2b8cf', 'Investor', 'Aktif', '2026-06-17 14:54:40');

-- --------------------------------------------------------

--
-- Table structure for table `perdagangan`
--

CREATE TABLE `perdagangan` (
  `perdagangan_id` int NOT NULL,
  `negara_id` int NOT NULL,
  `komoditas_id` int NOT NULL,
  `total_ekspor` decimal(15,2) DEFAULT '0.00',
  `total_impor` decimal(15,2) DEFAULT '0.00',
  `pertumbuhan` decimal(10,2) DEFAULT '0.00',
  `tahun` year NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `perdagangan`
--

INSERT INTO `perdagangan` (`perdagangan_id`, `negara_id`, `komoditas_id`, `total_ekspor`, `total_impor`, `pertumbuhan`, `tahun`) VALUES
(2, 2, 2, 50.00, 60.00, 200.00, '2026'),
(3, 3, 3, 23.00, 50.00, 20.00, '2025');

-- --------------------------------------------------------

--
-- Table structure for table `simulasi_kebijakan`
--

CREATE TABLE `simulasi_kebijakan` (
  `simulasi_id` int NOT NULL,
  `negara_id` int NOT NULL,
  `komoditas_id` int NOT NULL,
  `user_id` int NOT NULL,
  `tarif` decimal(5,2) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `hasil_ekspor` decimal(15,2) DEFAULT NULL,
  `hasil_impor` decimal(15,2) DEFAULT NULL,
  `dampak_ekonomi` varchar(100) DEFAULT NULL,
  `kesimpulan` text,
  `tanggal_simulasi` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `statistik`
--

CREATE TABLE `statistik` (
  `statistik_id` int NOT NULL,
  `perdagangan_id` int NOT NULL,
  `jenis_statistik` varchar(100) DEFAULT NULL,
  `nilai_statistik` decimal(15,2) DEFAULT NULL,
  `periode` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tren_global`
--

CREATE TABLE `tren_global` (
  `tren_id` int NOT NULL,
  `negara_id` int NOT NULL,
  `tahun` year DEFAULT NULL,
  `nilai_ekspor` decimal(15,2) DEFAULT NULL,
  `nilai_impor` decimal(15,2) DEFAULT NULL,
  `pertumbuhan_global` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `komoditas`
--
ALTER TABLE `komoditas`
  ADD PRIMARY KEY (`komoditas_id`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`laporan_id`),
  ADD KEY `fk_laporan_user` (`user_id`),
  ADD KEY `fk_laporan_admin` (`admin_id`);

--
-- Indexes for table `negara`
--
ALTER TABLE `negara`
  ADD PRIMARY KEY (`negara_id`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `perdagangan`
--
ALTER TABLE `perdagangan`
  ADD PRIMARY KEY (`perdagangan_id`),
  ADD KEY `fk_perdagangan_negara` (`negara_id`),
  ADD KEY `fk_perdagangan_komoditas` (`komoditas_id`);

--
-- Indexes for table `simulasi_kebijakan`
--
ALTER TABLE `simulasi_kebijakan`
  ADD PRIMARY KEY (`simulasi_id`),
  ADD KEY `fk_simulasi_negara` (`negara_id`),
  ADD KEY `fk_simulasi_komoditas` (`komoditas_id`),
  ADD KEY `fk_simulasi_user` (`user_id`);

--
-- Indexes for table `statistik`
--
ALTER TABLE `statistik`
  ADD PRIMARY KEY (`statistik_id`),
  ADD KEY `fk_statistik_perdagangan` (`perdagangan_id`);

--
-- Indexes for table `tren_global`
--
ALTER TABLE `tren_global`
  ADD PRIMARY KEY (`tren_id`),
  ADD KEY `fk_tren_negara` (`negara_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `komoditas`
--
ALTER TABLE `komoditas`
  MODIFY `komoditas_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `laporan_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `negara`
--
ALTER TABLE `negara`
  MODIFY `negara_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `perdagangan`
--
ALTER TABLE `perdagangan`
  MODIFY `perdagangan_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `simulasi_kebijakan`
--
ALTER TABLE `simulasi_kebijakan`
  MODIFY `simulasi_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `statistik`
--
ALTER TABLE `statistik`
  MODIFY `statistik_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tren_global`
--
ALTER TABLE `tren_global`
  MODIFY `tren_id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `fk_laporan_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_laporan_user` FOREIGN KEY (`user_id`) REFERENCES `pengguna` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `perdagangan`
--
ALTER TABLE `perdagangan`
  ADD CONSTRAINT `fk_perdagangan_komoditas` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`komoditas_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_perdagangan_negara` FOREIGN KEY (`negara_id`) REFERENCES `negara` (`negara_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `simulasi_kebijakan`
--
ALTER TABLE `simulasi_kebijakan`
  ADD CONSTRAINT `fk_simulasi_komoditas` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`komoditas_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_simulasi_negara` FOREIGN KEY (`negara_id`) REFERENCES `negara` (`negara_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_simulasi_user` FOREIGN KEY (`user_id`) REFERENCES `pengguna` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `statistik`
--
ALTER TABLE `statistik`
  ADD CONSTRAINT `fk_statistik_perdagangan` FOREIGN KEY (`perdagangan_id`) REFERENCES `perdagangan` (`perdagangan_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tren_global`
--
ALTER TABLE `tren_global`
  ADD CONSTRAINT `fk_tren_negara` FOREIGN KEY (`negara_id`) REFERENCES `negara` (`negara_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
