-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2024 at 02:25 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `foto` varchar(1000) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `berita` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `foto`, `judul`, `berita`) VALUES
(1, 'mondo.jpg', 'foto', 'pada tanggal 20 10 10 terjadi kejadian yang menimpa teyvat academy');

-- --------------------------------------------------------

--
-- Table structure for table `bu_yeni`
--

CREATE TABLE `bu_yeni` (
  `id` int(11) NOT NULL,
  `tugas` varchar(1000) DEFAULT NULL,
  `deadline` varchar(100) DEFAULT NULL,
  `kelas` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bu_yeni`
--

INSERT INTO `bu_yeni` (`id`, `tugas`, `deadline`, `kelas`) VALUES
(1, 'TUGAS - bindo.docx', '2024-11-27', '11'),
(2, 'TUGAS - bindo.docx', '2024-11-27', '11'),
(3, 'inazuma.jpg', '2024-11-27', '12');

-- --------------------------------------------------------

--
-- Table structure for table `daftar`
--

CREATE TABLE `daftar` (
  `id` int(11) NOT NULL,
  `no` varchar(25) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `ttl` varchar(100) NOT NULL,
  `jurusan` varchar(200) NOT NULL,
  `alamat` varchar(1000) NOT NULL,
  `foto` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daftar`
--

INSERT INTO `daftar` (`id`, `no`, `nama`, `ttl`, `jurusan`, `alamat`, `foto`) VALUES
(3, '11', 'awsedrf', '0011-11-11', 'TKJ', 'mayang', 'Zkmv-1.jpg'),
(6, '6', 'hafid', '0011-11-04', 'TKJ', 'simpang rimbo', 'Screenshot (17).png'),
(9, '90', 'hafid', '2008-04-01', 'TKJ', 'simpang rimbo', 'images-icon.png'),
(10, '456', 'hafid', '2008-04-01', 'TKJ', 'simpang rimbo', 'zhongli.jpg'),
(11, '7', 'hafid', '2000-03-01', 'BDP', 'simpang rimbo', 'mondo.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `foto` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `foto`) VALUES
(1, 'inazuma.jpg'),
(5, 'images-icon.png'),
(9, 'mondo.jpg'),
(13, 'images-icon.png'),
(14, 'Zkmv-1.jpg'),
(15, 'mondo.jpg'),
(16, 'mondo.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id` int(11) NOT NULL,
  `tugas` varchar(1000) DEFAULT NULL,
  `deadline` varchar(100) DEFAULT NULL,
  `kelas` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guru_learning`
--

CREATE TABLE `guru_learning` (
  `id` int(11) NOT NULL,
  `akun` varchar(100) NOT NULL,
  `sandi` varchar(100) NOT NULL,
  `mapel` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru_learning`
--

INSERT INTO `guru_learning` (`id`, `akun`, `sandi`, `mapel`) VALUES
(33, 'bu_yeni', '12345', 'ipas'),
(34, 'guru', '12345', 'B.Indo');

-- --------------------------------------------------------

--
-- Table structure for table `guru_learning_veryfi`
--

CREATE TABLE `guru_learning_veryfi` (
  `id` int(11) NOT NULL,
  `akun` varchar(100) NOT NULL,
  `sandi` varchar(100) NOT NULL,
  `mapel` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru_learning_veryfi`
--

INSERT INTO `guru_learning_veryfi` (`id`, `akun`, `sandi`, `mapel`) VALUES
(8, 'teacher', '12345', 'Matematika'),
(9, 'bu_yeni', '12345', 'B.Indo');

-- --------------------------------------------------------

--
-- Table structure for table `komentar`
--

CREATE TABLE `komentar` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `komentar` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `komentar`
--

INSERT INTO `komentar` (`id`, `email`, `komentar`) VALUES
(14, 'hafidzkv@gmail.com', 'hello world');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `akun` varchar(100) NOT NULL,
  `sandi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`akun`, `sandi`) VALUES
('admin', '12345'),
('admin', '12345'),
('guru', '12345'),
('guru', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `murid_learning`
--

CREATE TABLE `murid_learning` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(100) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `nis` int(11) DEFAULT NULL,
  `sandi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `murid_learning_verify`
--

CREATE TABLE `murid_learning_verify` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `Kelas` varchar(100) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `nis` int(11) NOT NULL,
  `sandi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `murid_learning_verify`
--

INSERT INTO `murid_learning_verify` (`id`, `nama`, `Kelas`, `jurusan`, `nis`, `sandi`) VALUES
(7, 'danial', '12', 'bdp', 1234, '12345'),
(10, 'yusuf', '11', 'tkj', 1234567, '123'),
(11, 'hafid', '10', 'tkj', 123, '12345');

-- --------------------------------------------------------

--
-- Table structure for table `teacher`
--

CREATE TABLE `teacher` (
  `id` int(11) NOT NULL,
  `tugas` varchar(1000) DEFAULT NULL,
  `deadline` varchar(100) NOT NULL,
  `kelas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher`
--

INSERT INTO `teacher` (`id`, `tugas`, `deadline`, `kelas`) VALUES
(5, 'TUGAS.docx', '2024-11-27', 10),
(6, 'TUGAS.docx', '', 10),
(7, 'TUGAS.docx', '2024-11-27', 12);

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id` int(11) NOT NULL,
  `file` varchar(1000) NOT NULL,
  `desk` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id`, `file`, `desk`) VALUES
(1, 'Array', 'lorem ipsum dolor sit amet'),
(2, '', 'lorem ipsum dolor sit amet'),
(3, '', 'lorem ipsum dolor sit amet'),
(4, '', 'lorem ipsum dolor sit amet'),
(5, 'TUGAS.docx', 'lorem ipsum dolor sit amet'),
(6, 'TUGAS.docx', 'lorem ipsum dolor sit amet');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bu_yeni`
--
ALTER TABLE `bu_yeni`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daftar`
--
ALTER TABLE `daftar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guru_learning`
--
ALTER TABLE `guru_learning`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guru_learning_veryfi`
--
ALTER TABLE `guru_learning_veryfi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `murid_learning`
--
ALTER TABLE `murid_learning`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`);

--
-- Indexes for table `murid_learning_verify`
--
ALTER TABLE `murid_learning_verify`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq` (`nis`);

--
-- Indexes for table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bu_yeni`
--
ALTER TABLE `bu_yeni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `daftar`
--
ALTER TABLE `daftar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guru_learning`
--
ALTER TABLE `guru_learning`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `guru_learning_veryfi`
--
ALTER TABLE `guru_learning_veryfi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `murid_learning`
--
ALTER TABLE `murid_learning`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `murid_learning_verify`
--
ALTER TABLE `murid_learning_verify`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `teacher`
--
ALTER TABLE `teacher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
