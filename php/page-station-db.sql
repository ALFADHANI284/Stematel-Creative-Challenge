-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 03, 2025 at 08:55 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `page-station-db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `stock` int DEFAULT '0',
  `category` varchar(100) NOT NULL,
  `sub_category` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `description` text,
  `pdf_path` varchar(255) DEFAULT NULL,
  `jenjang` varchar(255) DEFAULT NULL,
  `kelas` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rak_pinjam`
--

CREATE TABLE `rak_pinjam` (
  `book_id` int NOT NULL,
  `buku_id` int NOT NULL,
  `user_id` int NOT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_blocked` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `email`, `password`, `is_blocked`) VALUES
('amirul', '123@gmail.com', '$2y$10$lXBOHoM.eumiJGZ./m8hLOlyGscKjVgivvr5zcE2Oa.oGC0bqpWDK', 0),
('Dido', 'Dido@gmail.com', '$2y$10$kPTPvl61iWiDTESt3uQhJeBRkuooDG5/9W3W.hs6ehYBxLKcSVm/2', 0),
('fatkhur', 'fatkhur@gmail.com', '$2y$10$FNLF9fOI2PpdFvAIp.WKY.KzVk5mX5Q3hz7miCJnpOtrdxrbpXmvC', 0),
('gusagus', 'gusagus@gmail.com', '$2y$10$1RHWgNToNdVuwrZe.wuxRevrbM/fhw/ZyvbKOSHMXYVzJFARbWfve', 0),
('surya', 'suryadi@gmail.com', '$2y$10$vfzTbhXciFFvl37GRX7un.kSFNNXwnB0wqglPsmrFKXj0DfN4m8He', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rak_pinjam`
--
ALTER TABLE `rak_pinjam`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `buku_id` (`buku_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rak_pinjam`
--
ALTER TABLE `rak_pinjam`
  ADD CONSTRAINT `rak_pinjam_ibfk_1` FOREIGN KEY (`buku_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
