-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 09, 2025 at 06:18 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dantenicolaus`
--

-- --------------------------------------------------------

--
-- Table structure for table `grafik`
--

CREATE TABLE `grafik` (
  `id` int(11) NOT NULL,
  `jumlah` int(100) NOT NULL,
  `bulan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `grafik`
--

INSERT INTO `grafik` (`id`, `jumlah`, `bulan`) VALUES
(1, 5, 'Februari '),
(2, 10, 'Maret');

-- --------------------------------------------------------

--
-- Table structure for table `grafik1`
--

CREATE TABLE `grafik1` (
  `id` int(11) NOT NULL,
  `produk` varchar(100) NOT NULL,
  `jumlah` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `grafik1`
--

INSERT INTO `grafik1` (`id`, `produk`, `jumlah`) VALUES
(1, 'Baliho', 10),
(2, 'Spanduk', 100),
(3, 'Roll Banner', 30),
(4, 'X-Banner', 25),
(5, 'Digital Printing', 75),
(6, 'Vertical Banner', 40);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `gambar`, `judul`, `keterangan`) VALUES
(1, 'baliho1.jpeg', 'Baliho', 'Tersedia di beberapa titik Jawa Tengah, Jawa Timur, dan DI Yogyakarta'),
(2, 'foto2.jpeg', 'Roll Banner', 'Tersedia bentuk horizontal dan vertikal'),
(3, 'foto3.jpeg', 'X-Banner', 'Tersedia bentuk horizontal dan vertikal'),
(4, 'vertical banner.jpeg', 'Verticak Banner', 'Dapat dipasang berbagai titik strategis di kota besar'),
(5, 'cetak mmt.png', 'Digital Printing', 'Kualitas tinggi untuk kebutuhan promosi indoor maupun outdoor'),
(6, 'spanduk.jpeg', 'Spanduk', 'Bahan kuat dan tahan cuaca, cocok untuk berbagai acara / event');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `grafik`
--
ALTER TABLE `grafik`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `grafik1`
--
ALTER TABLE `grafik1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `grafik`
--
ALTER TABLE `grafik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `grafik1`
--
ALTER TABLE `grafik1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
