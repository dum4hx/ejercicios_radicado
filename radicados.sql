-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2025 at 08:27 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `radicados`
--

-- --------------------------------------------------------

--
-- Table structure for table `estado`
--

CREATE TABLE `estado` (
  `id_estad` int(11) NOT NULL,
  `estado` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `estado`
--

INSERT INTO `estado` (`id_estad`, `estado`) VALUES
(1, 'Disponible'),
(2, 'Usado');

-- --------------------------------------------------------

--
-- Table structure for table `radicado`
--

CREATE TABLE `radicado` (
  `id_rad` int(11) NOT NULL,
  `num_rad` int(11) NOT NULL,
  `id_estad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `radicado`
--

INSERT INTO `radicado` (`id_rad`, `num_rad`, `id_estad`) VALUES
(1, 1001, 1),
(2, 1002, 1),
(3, 1003, 2),
(4, 1004, 1),
(5, 1005, 2),
(6, 1006, 1),
(7, 1007, 1),
(8, 1008, 1),
(9, 1009, 1),
(10, 1010, 1);

-- --------------------------------------------------------

--
-- Table structure for table `radicado_externo`
--

CREATE TABLE `radicado_externo` (
  `id_radicado_ex` int(11) NOT NULL,
  `id_rad` int(11) NOT NULL,
  `cedula_remit` varchar(50) NOT NULL,
  `id_ciudad` int(11) NOT NULL,
  `fecha` datetime NOT NULL,
  `cedula_dest` varchar(50) NOT NULL,
  `nombre_remit` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `radicado_externo`
--

INSERT INTO `radicado_externo` (`id_radicado_ex`, `id_rad`, `cedula_remit`, `id_ciudad`, `fecha`, `cedula_dest`, `nombre_remit`) VALUES
(1, 3, '800112233', 11, '2025-10-27 13:57:04', '900998877', 'Juan P?rez'),
(2, 5, '750334455', 12, '2025-10-28 13:57:04', '1010101010', 'Mar?a Rodr?guez'),
(3, 8, '12345', 1, '2025-10-29 19:18:00', '123456', 'Santiago');

-- --------------------------------------------------------

--
-- Table structure for table `radicado_reserva`
--

CREATE TABLE `radicado_reserva` (
  `id_res` int(11) NOT NULL,
  `id_rad` int(11) NOT NULL,
  `cedula_usu` varchar(128) NOT NULL,
  `reserved_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `radicado_reserva`
--

INSERT INTO `radicado_reserva` (`id_res`, `id_rad`, `cedula_usu`, `reserved_at`, `expires_at`) VALUES
(2, 4, 'user_xyz_987', '2025-10-29 11:57:04', '2025-10-29 12:57:04'),
(9, 1, '12345', '2025-10-29 17:26:01', '2025-10-29 17:31:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`id_estad`);

--
-- Indexes for table `radicado`
--
ALTER TABLE `radicado`
  ADD PRIMARY KEY (`id_rad`),
  ADD KEY `id_estad` (`id_estad`);

--
-- Indexes for table `radicado_externo`
--
ALTER TABLE `radicado_externo`
  ADD PRIMARY KEY (`id_radicado_ex`),
  ADD KEY `id_rad` (`id_rad`);

--
-- Indexes for table `radicado_reserva`
--
ALTER TABLE `radicado_reserva`
  ADD PRIMARY KEY (`id_res`),
  ADD UNIQUE KEY `unique_rad` (`id_rad`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `estado`
--
ALTER TABLE `estado`
  MODIFY `id_estad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `radicado`
--
ALTER TABLE `radicado`
  MODIFY `id_rad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `radicado_externo`
--
ALTER TABLE `radicado_externo`
  MODIFY `id_radicado_ex` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `radicado_reserva`
--
ALTER TABLE `radicado_reserva`
  MODIFY `id_res` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `radicado`
--
ALTER TABLE `radicado`
  ADD CONSTRAINT `radicado_ibfk_1` FOREIGN KEY (`id_estad`) REFERENCES `estado` (`id_estad`);

--
-- Constraints for table `radicado_externo`
--
ALTER TABLE `radicado_externo`
  ADD CONSTRAINT `radicado_externo_ibfk_1` FOREIGN KEY (`id_rad`) REFERENCES `radicado` (`id_rad`);

--
-- Constraints for table `radicado_reserva`
--
ALTER TABLE `radicado_reserva`
  ADD CONSTRAINT `radicado_reserva_ibfk_1` FOREIGN KEY (`id_rad`) REFERENCES `radicado` (`id_rad`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
