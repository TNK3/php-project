-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2025 at 12:07 PM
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
-- Database: `ground`
--

-- --------------------------------------------------------

--
-- Table structure for table `daily_work`
--

CREATE TABLE `daily_work` (
  `id` int(11) NOT NULL,
  `work_date` date DEFAULT NULL,
  `network_ring` varchar(50) DEFAULT NULL,
  `tsd` float DEFAULT NULL,
  `tar` float DEFAULT NULL,
  `cc` float DEFAULT NULL,
  `chambers` int(11) DEFAULT NULL,
  `overlap` float DEFAULT NULL,
  `non_overlap` float DEFAULT NULL,
  `hdd` float DEFAULT NULL,
  `ot` float DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daily_work`
--

INSERT INTO `daily_work` (`id`, `work_date`, `network_ring`, `tsd`, `tar`, `cc`, `chambers`, `overlap`, `non_overlap`, `hdd`, `ot`, `created_at`) VALUES
(1, '2025-12-22', 'Core', 11, 11, 11, 11, 11, 11, 11, 11, '2025-12-24 05:15:58'),
(2, '2025-12-23', 'Core', 11, 11, 22, 11, 22, 11, 22, 33, '2025-12-24 05:22:56'),
(3, '2025-12-22', 'Core', 11, 33, 211, 22, 11, 55, 11, 55, '2025-12-24 05:39:01'),
(4, '2025-12-15', 'Aggregate', 22, 33, 66, 44, 55, 88, 77, 99, '2025-12-24 06:20:54'),
(5, '2025-12-24', 'Access', 44, 44, 55, 22, 411, 33, 11, 11, '2025-12-24 06:37:08'),
(6, '2025-12-24', 'Access', 11, 55, 63, 22, 54, 51, 11, 25, '2025-12-24 06:39:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `username`, `password`, `role`) VALUES
(1, NULL, 'admin', 'admin123', 'admin'),
(2, NULL, 'user1', 'user123', 'user'),
(3, 'user@test.com', 'user123', 'user123', 'user'),
(4, 'tk@gmail.com', 'tk', 'tk123', 'user'),
(5, 'sk@gmail.com', 'sk', 'sk123', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `daily_work`
--
ALTER TABLE `daily_work`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `daily_work`
--
ALTER TABLE `daily_work`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
