-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 11, 2026 at 07:09 AM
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
-- Database: `db_lataihan_pbo_ti_1d_dzakwan_rafi_prayoga_pratama`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_tiket`
--

CREATE TABLE `tabel_tiket` (
  `id_tiket` int NOT NULL,
  `nama_film` varchar(150) NOT NULL,
  `jadwal_tayang` date NOT NULL,
  `jumlah_kursi` int NOT NULL,
  `harga_dasar_tiket` decimal(10,2) NOT NULL,
  `jenis_studio` enum('regular','IMAX','Velvet') NOT NULL,
  `tipe_audio` varchar(50) DEFAULT NULL,
  `lokasi_baris` varchar(5) DEFAULT NULL,
  `kacamata_3d_id` varchar(20) DEFAULT NULL,
  `efek_gerak_fitur` varchar(100) DEFAULT NULL,
  `bantal_selimut_pack` varchar(50) DEFAULT NULL,
  `layanan_butler` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_tiket`
--

INSERT INTO `tabel_tiket` (`id_tiket`, `nama_film`, `jadwal_tayang`, `jumlah_kursi`, `harga_dasar_tiket`, `jenis_studio`, `tipe_audio`, `lokasi_baris`, `kacamata_3d_id`, `efek_gerak_fitur`, `bantal_selimut_pack`, `layanan_butler`) VALUES
(41, 'Avengers: Doomsday', '2026-05-01', 120, '45000.00', 'regular', 'Dolby 5.1', 'E1', NULL, NULL, NULL, NULL),
(42, 'Spider-Man', '2026-05-01', 120, '45000.00', 'regular', 'Dolby 5.1', 'F2', NULL, NULL, NULL, NULL),
(43, 'The Batman II', '2026-05-02', 100, '40000.00', 'regular', 'Stereo', 'G3', NULL, NULL, NULL, NULL),
(44, 'Siksa Kubur 2', '2026-05-02', 150, '35000.00', 'regular', 'Stereo', 'C4', NULL, NULL, NULL, NULL),
(45, 'KKN di Desa 3', '2026-05-03', 150, '35000.00', 'regular', 'Stereo', 'D5', NULL, NULL, NULL, NULL),
(46, 'Avatar 4', '2026-05-04', 120, '45000.00', 'regular', 'Dolby 5.1', 'A6', NULL, NULL, NULL, NULL),
(47, 'Sherlock 3', '2026-05-04', 100, '40000.00', 'regular', 'Stereo', 'B7', NULL, NULL, NULL, NULL),
(48, 'Avengers: Doomsday', '2026-05-01', 250, '75000.00', 'IMAX', 'IMAX 12Ch', 'J1', '3D-01', 'Laser', NULL, NULL),
(49, 'Avatar 4', '2026-05-01', 250, '75000.00', 'IMAX', 'IMAX 12Ch', 'K2', '3D-02', '4DX', NULL, NULL),
(50, 'Star Wars', '2026-05-05', 200, '70000.00', 'IMAX', 'Atmos', 'L3', '3D-03', 'Laser 3D', NULL, NULL),
(51, 'Interstellar', '2026-05-05', 200, '70000.00', 'IMAX', 'IMAX 12Ch', 'M4', NULL, '70mm', NULL, NULL),
(52, 'Dune: Part 3', '2026-05-06', 250, '75000.00', 'IMAX', 'Atmos', 'H5', NULL, 'Laser', NULL, NULL),
(53, 'Blade Runner', '2026-05-06', 200, '70000.00', 'IMAX', 'IMAX 12Ch', 'I6', '3D-04', 'Laser 3D', NULL, NULL),
(54, 'The Matrix II', '2026-05-07', 200, '70000.00', 'IMAX', 'Atmos', 'N7', '3D-05', '4DX', NULL, NULL),
(55, 'The Batman II', '2026-05-02', 40, '150000.00', 'Velvet', 'Atmos', 'V1', NULL, NULL, 'Pack A', 'Dinner'),
(56, 'Avengers: Doomsday', '2026-05-02', 40, '150000.00', 'Velvet', 'Atmos', 'V2', NULL, NULL, 'Pack A', 'Dinner'),
(57, 'Dune: Part 3', '2026-05-08', 30, '130000.00', 'Velvet', 'Dolby 5.1', 'V3', NULL, NULL, 'Pack B', 'Snacks'),
(58, 'Gladiator III', '2026-05-08', 30, '130000.00', 'Velvet', 'Dolby 5.1', 'V4', NULL, NULL, 'Pack B', 'Snacks'),
(59, 'Inception 2', '2026-05-09', 40, '150000.00', 'Velvet', 'Atmos', 'V5', NULL, NULL, 'Pack A', 'Full Course'),
(60, 'James Bond 26', '2026-05-10', 30, '130000.00', 'Velvet', 'Dolby 5.1', 'V6', NULL, NULL, 'Pack B', 'Snacks');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_tiket`
--
ALTER TABLE `tabel_tiket`
  ADD PRIMARY KEY (`id_tiket`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_tiket`
--
ALTER TABLE `tabel_tiket`
  MODIFY `id_tiket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
