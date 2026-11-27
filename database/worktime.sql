-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2023 at 12:28 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `worktime`
--

-- --------------------------------------------------------

--
-- Table structure for table `temp`
--

CREATE TABLE `temp` (
  `id` int(11) NOT NULL,
  `temp` varchar(100) NOT NULL,
  `humi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `temp`
--

INSERT INTO `temp` (`id`, `temp`, `humi`) VALUES
(1, '35.20', '76.00');

-- --------------------------------------------------------

--
-- Table structure for table `testtable`
--

CREATE TABLE `testtable` (
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `typex` varchar(5) NOT NULL,
  `unitid` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testtable`
--

INSERT INTO `testtable` (`date`, `typex`, `unitid`) VALUES
('2023-04-18 13:52:33', 'ON', 'UNIT1'),
('2023-04-18 13:52:35', 'OFF', 'UNIT1'),
('2023-04-18 13:52:36', 'ON', 'UNIT1'),
('2023-04-18 13:52:37', 'OFF', 'UNIT1'),
('2023-04-18 13:53:03', 'ON', 'UNIT1'),
('2023-04-18 13:53:06', 'OFF', 'UNIT1'),
('2023-04-20 12:16:39', 'OFF', 'UNIT1'),
('2023-04-20 12:16:57', 'ON', 'UNIT1'),
('2023-04-20 12:17:04', 'OFF', 'UNIT1'),
('2023-04-20 12:17:31', 'ON', 'UNIT1'),
('2023-04-20 12:17:33', 'OFF', 'UNIT1'),
('2023-04-20 12:17:34', 'ON', 'UNIT1'),
('2023-04-20 12:17:39', 'OFF', 'UNIT1'),
('2023-04-24 08:42:01', 'ON', 'UNIT1'),
('2023-04-24 08:42:02', 'OFF', 'UNIT1'),
('2023-04-24 08:44:56', 'ON', 'UNIT1'),
('2023-04-24 08:44:56', 'OFF', 'UNIT1'),
('2023-04-24 08:44:58', 'ON', 'UNIT1'),
('2023-04-24 08:44:58', 'OFF', 'UNIT1'),
('2023-04-24 08:44:58', 'ON', 'UNIT1'),
('2023-04-24 08:45:05', 'OFF', 'UNIT1'),
('2023-04-24 09:40:22', 'ON', 'UNIT1'),
('2023-04-24 09:40:24', 'OFF', 'UNIT1'),
('2023-04-24 10:00:23', 'ON', 'UNIT1'),
('2023-04-24 10:00:26', 'OFF', 'UNIT1'),
('2023-04-24 10:08:34', 'ON', 'UNIT1'),
('2023-04-24 10:08:37', 'OFF', 'UNIT1'),
('2023-04-24 10:08:47', 'ON', 'UNIT1'),
('2023-04-24 10:08:49', 'OFF', 'UNIT1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `temp`
--
ALTER TABLE `temp`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `temp`
--
ALTER TABLE `temp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
