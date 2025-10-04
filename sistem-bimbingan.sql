-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 04, 2025 at 01:59 PM
-- Server version: 8.0.30
-- PHP Version: 8.4.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistem-bimbingan`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_angkatan`
--

CREATE TABLE `tb_angkatan` (
  `id_angkatan` int NOT NULL,
  `angkatan` varchar(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_angkatan`
--

INSERT INTO `tb_angkatan` (`id_angkatan`, `angkatan`) VALUES
(1, '2021'),
(2, '2022'),
(3, '2023'),
(4, '2024');

-- --------------------------------------------------------

--
-- Table structure for table `tb_detail_bimbingan`
--

CREATE TABLE `tb_detail_bimbingan` (
  `id` int NOT NULL,
  `id_kelas_bimbingan` int NOT NULL,
  `id_dospem` int NOT NULL,
  `nidn` varchar(10) DEFAULT NULL,
  `nim` varchar(10) DEFAULT NULL,
  `pesan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `file` text,
  `waktu` datetime NOT NULL,
  `status` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_detail_bimbingan`
--

INSERT INTO `tb_detail_bimbingan` (`id`, `id_kelas_bimbingan`, `id_dospem`, `nidn`, `nim`, `pesan`, `file`, `waktu`, `status`) VALUES
(26, 9, 9, '2223456', NULL, 'tes', NULL, '2025-10-01 16:22:14', '0'),
(27, 9, 10, '111123', NULL, 'halo', NULL, '2025-10-01 16:25:58', '0'),
(28, 7, 5, NULL, '23029286', 'tes', NULL, '2025-10-01 17:05:10', '0'),
(30, 7, 6, NULL, '23029286', 'halo', NULL, '2025-10-01 17:05:54', '0'),
(31, 7, 5, NULL, '23029286', NULL, '../template/file/20251001171704-230202016-Muhammad Rifai-DHCP.docx', '2025-10-01 17:17:04', '0'),
(32, 7, 5, NULL, '23029286', 'tes 1', NULL, '2025-10-01 21:00:12', '0'),
(33, 7, 6, '111198', NULL, 'iya', NULL, '2025-10-02 00:04:37', '0'),
(34, 7, 6, '111198', NULL, 'apa kabar', NULL, '2025-10-02 00:09:03', '0'),
(35, 7, 6, NULL, '23029286', 'sudah sampai mna', NULL, '2025-10-02 00:20:01', '0'),
(36, 7, 6, NULL, '23029286', 'iya', NULL, '2025-10-02 00:20:10', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_dosen`
--

CREATE TABLE `tb_dosen` (
  `nidn` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `gelar` varchar(50) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `foto` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_dosen`
--

INSERT INTO `tb_dosen` (`nidn`, `nama`, `gelar`, `no_hp`, `email`, `foto`) VALUES
('111123', 'Sahroni', 'S.kom,M.kom', '0876532312345', 'Sahroni@gmail.com', NULL),
('111198', 'Muh.Soleh', 'S.Kom', '087654389064', 'soleh@gmail.com', NULL),
('2223456', 'agus', 'S.kom', '0876543246780', 'agus@gmail.com', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_dosen_pembimbing`
--

CREATE TABLE `tb_dosen_pembimbing` (
  `id` int NOT NULL,
  `id_kelas_bimbingan` int NOT NULL,
  `nidn` varchar(10) NOT NULL,
  `nim` varchar(10) NOT NULL,
  `level` enum('1','2') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_dosen_pembimbing`
--

INSERT INTO `tb_dosen_pembimbing` (`id`, `id_kelas_bimbingan`, `nidn`, `nim`, `level`) VALUES
(5, 7, '111123', '23029286', '1'),
(6, 7, '111198', '23029286', '2'),
(7, 8, '111123', '230202016', '1'),
(8, 8, '111198', '230202016', '2'),
(9, 9, '2223456', '230202009', '1'),
(10, 9, '111123', '230202009', '2'),
(11, 10, '2223456', '23029286', '1'),
(12, 10, '111198', '23029286', '2');

-- --------------------------------------------------------

--
-- Table structure for table `tb_jurusan`
--

CREATE TABLE `tb_jurusan` (
  `kode_jurusan` varchar(10) NOT NULL,
  `jurusan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_jurusan`
--

INSERT INTO `tb_jurusan` (`kode_jurusan`, `jurusan`) VALUES
('TI18', 'Teknik Informatika'),
('TRM20', 'Teknik Rekayasa Multimedia');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kelas_bimbingan`
--

CREATE TABLE `tb_kelas_bimbingan` (
  `id` int NOT NULL,
  `judul` varchar(200) NOT NULL,
  `status` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_kelas_bimbingan`
--

INSERT INTO `tb_kelas_bimbingan` (`id`, `judul`, `status`) VALUES
(7, 'jfddvv', '1'),
(8, 'apa aja', '1'),
(9, 'aaaaaa', '1'),
(10, 'BBBBB', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tb_mahasiswa`
--

CREATE TABLE `tb_mahasiswa` (
  `nim` varchar(10) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `angkatan` int NOT NULL,
  `kode_jurusan` varchar(10) NOT NULL,
  `foto` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_mahasiswa`
--

INSERT INTO `tb_mahasiswa` (`nim`, `nama_mahasiswa`, `no_hp`, `email`, `angkatan`, `kode_jurusan`, `foto`) VALUES
('230202009', 'eval', '087542146890', 'eval@gmail.com', 4, 'TRM20', NULL),
('230202016', 'Muhammad Rifai', '081316088497', 'muhammadrifai3776@gmail.com', 3, 'TI18', NULL),
('23029286', 'dendi ardiansyah', '09876543322', 'dendi@gmail.com', 3, 'TI18', '../template/img/foto-23029286png');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pengguna`
--

CREATE TABLE `tb_pengguna` (
  `id_pengguna` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `peran` int NOT NULL,
  `nama` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_pengguna`
--

INSERT INTO `tb_pengguna` (`id_pengguna`, `username`, `password`, `peran`, `nama`) VALUES
(1, 'admin', 'f865b53623b121fd34ee5426c792e5c33af8c227', 0, 'admin'),
(2, 'dosen', 'feebb5e02e2a758742d60013483a182f389243bf', 1, 'dosen'),
(3, '111123\r\n', '7c222fb2927d828af22f592134e8932480637c0d', 1, 'sahroni'),
(4, '111198', '025c625a3cde65e3367736fb9309261d24055414', 1, 'Muh.Soleh'),
(5, '23029286', 'd4d194fd2f8a2f3d61d0e1cd6498229a4450df45', 2, 'dendi ardiansyah'),
(6, '2223456', 'b6d300021f7126a37272cd09725d2039c98603ff', 1, 'agus');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_angkatan`
--
ALTER TABLE `tb_angkatan`
  ADD PRIMARY KEY (`id_angkatan`);

--
-- Indexes for table `tb_detail_bimbingan`
--
ALTER TABLE `tb_detail_bimbingan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nidn` (`nidn`),
  ADD KEY `nim` (`nim`),
  ADD KEY `id_kelas_bimbingan` (`id_kelas_bimbingan`),
  ADD KEY `id_dospem` (`id_dospem`);

--
-- Indexes for table `tb_dosen`
--
ALTER TABLE `tb_dosen`
  ADD PRIMARY KEY (`nidn`);

--
-- Indexes for table `tb_dosen_pembimbing`
--
ALTER TABLE `tb_dosen_pembimbing`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kelas_bimbingan` (`id_kelas_bimbingan`),
  ADD KEY `nidn` (`nidn`),
  ADD KEY `nim` (`nim`);

--
-- Indexes for table `tb_jurusan`
--
ALTER TABLE `tb_jurusan`
  ADD PRIMARY KEY (`kode_jurusan`);

--
-- Indexes for table `tb_kelas_bimbingan`
--
ALTER TABLE `tb_kelas_bimbingan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_mahasiswa`
--
ALTER TABLE `tb_mahasiswa`
  ADD PRIMARY KEY (`nim`),
  ADD KEY `kode_jurusan` (`kode_jurusan`),
  ADD KEY `angkatan` (`angkatan`);

--
-- Indexes for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_angkatan`
--
ALTER TABLE `tb_angkatan`
  MODIFY `id_angkatan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_detail_bimbingan`
--
ALTER TABLE `tb_detail_bimbingan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `tb_dosen_pembimbing`
--
ALTER TABLE `tb_dosen_pembimbing`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_kelas_bimbingan`
--
ALTER TABLE `tb_kelas_bimbingan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_detail_bimbingan`
--
ALTER TABLE `tb_detail_bimbingan`
  ADD CONSTRAINT `tb_detail_bimbingan_ibfk_1` FOREIGN KEY (`nidn`) REFERENCES `tb_dosen` (`nidn`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_detail_bimbingan_ibfk_2` FOREIGN KEY (`nim`) REFERENCES `tb_mahasiswa` (`nim`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_detail_bimbingan_ibfk_3` FOREIGN KEY (`id_kelas_bimbingan`) REFERENCES `tb_kelas_bimbingan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_detail_bimbingan_ibfk_4` FOREIGN KEY (`id_dospem`) REFERENCES `tb_dosen_pembimbing` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_dosen_pembimbing`
--
ALTER TABLE `tb_dosen_pembimbing`
  ADD CONSTRAINT `tb_dosen_pembimbing_ibfk_1` FOREIGN KEY (`id_kelas_bimbingan`) REFERENCES `tb_kelas_bimbingan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_dosen_pembimbing_ibfk_2` FOREIGN KEY (`nidn`) REFERENCES `tb_dosen` (`nidn`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_dosen_pembimbing_ibfk_3` FOREIGN KEY (`nim`) REFERENCES `tb_mahasiswa` (`nim`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_mahasiswa`
--
ALTER TABLE `tb_mahasiswa`
  ADD CONSTRAINT `tb_mahasiswa_ibfk_1` FOREIGN KEY (`kode_jurusan`) REFERENCES `tb_jurusan` (`kode_jurusan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_mahasiswa_ibfk_2` FOREIGN KEY (`angkatan`) REFERENCES `tb_angkatan` (`id_angkatan`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
