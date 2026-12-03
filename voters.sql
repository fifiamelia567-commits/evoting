-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 07:17 AM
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
-- Database: `evoting_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `voters`
--

CREATE TABLE `voters` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `token` varchar(50) NOT NULL,
  `rfid_uid` varchar(100) DEFAULT NULL,
  `status_memilih` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `voters`
--

INSERT INTO `voters` (`id`, `nama`, `kelas`, `token`, `rfid_uid`, `status_memilih`) VALUES
(1, 'Ahmad', 'XII RPL 1', 'EV0A62F37331', NULL, 0),
(2, 'Budi', 'XII RPL 1', 'EV002B', NULL, 1),
(3, 'Citra', 'XII RPL 1', 'EVE461DA5208', NULL, 0),
(4, 'FIFI AMELIA', 'XII RPL 1', 'EV0A05DBC7B1', '0009443915', 1),
(5, 'EKA SETYA PURNAMA PUTRA', 'XII RPL 1', 'EV1448A6C861', '0009365992', 0),
(6, 'GITA OCTAVIA DWI RAHMAWATI', 'XII RPL 1', '0009375479', '0009375479', 0),
(7, 'HAYULITA ADRY YURIMA', 'XII RPL 1', 'EVABE011F53B', '0009322258', 1),
(8, 'DEWI LATIFATUL ADKHA', 'XII RPL 1', 'EVD33B3700DB', '0008997596', 0),
(9, 'M. RANGGA DWI', 'XII RPL 1', 'EV685EE37325', '0009280864', 0),
(10, 'AGUS PUTRA MAHARDIKA', 'XII RPL 1', 'EVC6B1299DE8', '0009331464', 1),
(11, 'AURORA DITRIA AYU ZAHRA', 'XII RPL 1', 'EVE57980CBEA', '0009280651', 1),
(12, 'REYVAN JANUAR PRATAMA', 'XII RPL 1', 'EV6B0310DC94', '0009411569', 0),
(13, 'PUTRI PURWANTARI', 'XII RPL 1', 'EV2BA01AD80E', '0009399044', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `voters`
--
ALTER TABLE `voters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD UNIQUE KEY `rfid_uid` (`rfid_uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `voters`
--
ALTER TABLE `voters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
