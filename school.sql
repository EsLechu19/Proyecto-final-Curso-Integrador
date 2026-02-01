-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2023 at 05:26 PM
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
-- Database: `school`
--

-- --------------------------------------------------------

--
-- Table structure for table `data`
--

CREATE TABLE `data` (
  `idAgent` int(11) NOT NULL,
  `fullnameAgent` varchar(50) NOT NULL,
  `phoneAgent` varchar(9) NOT NULL,
  `emailAgent` varchar(50) NOT NULL,
  `messageAgent` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data`
--

INSERT INTO `data` (`idAgent`, `fullnameAgent`, `phoneAgent`, `emailAgent`, `messageAgent`) VALUES
(20, 'Patrik Enrique Mena Justo', '907483123', 'patrik@gmail.com', 'Sobre las actividades por el día de la madre'),
(21, 'Test', '908757463', 'test@gmail.com', 'asdasd'),
(22, 'Test', '908757463', 'test@gmail.com', 'asdasd');

-- --------------------------------------------------------

--
-- Table structure for table `quote`
--

CREATE TABLE `quote` (
  `idquote` int(11) NOT NULL,
  `paname` varchar(100) NOT NULL,
  `padni` int(8) NOT NULL,
  `paphone` int(9) NOT NULL,
  `paemail` varchar(50) NOT NULL,
  `childgrade` varchar(15) NOT NULL,
  `childname` varchar(100) NOT NULL,
  `childdni` int(8) NOT NULL,
  `childbirthday` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quote`
--

INSERT INTO `quote` (`idquote`, `paname`, `padni`, `paphone`, `paemail`, `childgrade`, `childname`, `childdni`, `childbirthday`) VALUES
(21, 'TESTTTTT', 86957412, 987654321, 'u22210518@utp.edu.pe', 'on', 'TETTTR', 12345678, '2008-01-06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data`
--
ALTER TABLE `data`
  ADD PRIMARY KEY (`idAgent`);

--
-- Indexes for table `quote`
--
ALTER TABLE `quote`
  ADD PRIMARY KEY (`idquote`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data`
--
ALTER TABLE `data`
  MODIFY `idAgent` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `quote`
--
ALTER TABLE `quote`
  MODIFY `idquote` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
