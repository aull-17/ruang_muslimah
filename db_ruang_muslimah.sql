-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 10:15 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_ruang_muslimah`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'ruangmuslimah', '$2y$10$1/CY7E4ucPIAoaSRPNwo0.fVToOzQufoikhVjFEM5ulAM76uRjdfa');

-- --------------------------------------------------------

--
-- Table structure for table `kajian`
--

CREATE TABLE `kajian` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `pemateri` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` varchar(50) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(100) DEFAULT 'foto1.jpg',
  `jenis` varchar(20) NOT NULL DEFAULT 'jadwal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kajian`
--

INSERT INTO `kajian` (`id`, `judul`, `pemateri`, `tanggal`, `waktu`, `lokasi`, `deskripsi`, `gambar`, `jenis`) VALUES
(1, 'Menjadi Wanita Yang Dirindu Surga', 'Ustadzah Halimah Alaydrus', '2026-12-29', '09:00 - 11:30 WITA', 'Islamic Center', 'Membahas akhlak, keimanan, dan keteladanan muslimah dalam meraih ridha Allah SWT.', '1797308213_unduhan.jpg', 'jadwal'),
(2, 'Perempuan Dalam Cahaya Keteladanan Rasulullah SAW', 'Ustadzah Syarifah Afnan Al Hamid', '2026-12-26', '13:00 - 16:00 WITA', 'Masjid Nurul Inayaat', 'Meneladani perjuangan dan kemuliaan para sahabiyah di masa Rasulullah SAW.', '1797308223_MAMA.jpg', 'jadwal'),
(3, 'Muslimah Cahaya Keluarga', 'Ustadzah Syarifah Ummu Husain Al Attas', '2026-12-25', '13:00 - 15:30 WITA', 'Masjid Jami\' Al-Ma\'ruf', 'Peran muslimah sebagai madrasah pertama dan penebar keberkahan dalam rumah tangga.', '1797308236_unduhan1.jpg', 'jadwal'),
(4, 'Kajian Akbar Akhir Tahun', 'Tim Pengajar Ruang Muslimah', '2026-12-10', '08:30 - 11:30 WITA', 'Aula Utama', 'Antusiasme para jamaah dalam mengikuti kajian fiqih wanita.', 'foto1.jpg.jpeg', 'galeri'),
(5, 'Bakti Sosial & Sharing Session', 'Divisi Sosial Ruang Muslimah', '2026-12-12', '13:00 - 16:00 WITA', 'Sekretariat Ruang Muslimah', 'Kegiatan Penyaluran Infaq dan Silahturahmi antar Jamaah.', 'foto2.jpg.jpeg', 'galeri'),
(6, 'Halaqah Tahsin & Tajwid', 'Ustadzah Pembimbing Tahsin', '2026-12-14', '16:00 - 17:30 WITA', 'Ruang Belajar', 'Bimbingan membaca Al-Qur\'an secara intensif setiap pekan.', 'foto3.jpg.jpeg', 'galeri');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `kajian`
--
ALTER TABLE `kajian`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kajian`
--
ALTER TABLE `kajian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
