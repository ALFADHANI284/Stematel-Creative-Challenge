-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 09, 2025 at 09:48 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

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
  `author` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `pdf_path` varchar(255) DEFAULT NULL,
  `jenjang` varchar(255) DEFAULT NULL,
  `kelas` varchar(255) DEFAULT NULL,
  `sub_category` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `cover_image`, `stock`, `category`, `author`, `description`, `pdf_path`, `jenjang`, `kelas`, `sub_category`) VALUES
(13, 'Sultan Agung ', '1749276790-Cover amirul.jpg', 8, 'Pelajaran', 'Amirul Panji Mulyo Sembodo', 'Komik berisi kisah Sultan Agung, gambar di generate oleh Chat GPT\r\n', '1749276790-3_Amirul Panji Mulyo S.pdf', 'SMA/SMK', '10', ''),
(14, 'Kerajaan Sriwijaya Pusaka Laut Nusantara', '1749357537-Cover (4).png', 2, 'Pelajaran', 'Alfa Dhani Fahrezan', 'Komik kerajaan sriwijaya, Di Generate Oleh Chat GPT ', '1749357537-Comic Sejarah.pdf', 'SMA/SMK', '10', '');

-- --------------------------------------------------------

--
-- Table structure for table `borrowings`
--

CREATE TABLE `borrowings` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `book_id` int NOT NULL,
  `progress` int DEFAULT '0',
  `borrow_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `return_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rak_pinjam`
--

CREATE TABLE `rak_pinjam` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `book_id` int NOT NULL,
  `tanggal_pinjam` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `pinjam_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `kembali_at` datetime DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam',
  `progress` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rak_pinjam`
--

INSERT INTO `rak_pinjam` (`id`, `user_id`, `book_id`, `tanggal_pinjam`, `pinjam_at`, `kembali_at`, `status`, `progress`) VALUES
(1, 9, 13, '2025-06-07 14:24:21', '2025-06-07 07:24:21', '2025-06-07 14:42:39', 'dipinjam', 0),
(2, 9, 13, '2025-06-07 14:29:30', '2025-06-07 07:29:30', '2025-06-07 14:42:38', 'dipinjam', 0),
(3, 9, 13, '2025-06-07 14:33:34', '2025-06-07 07:33:34', '2025-06-07 14:42:36', 'dipinjam', 0),
(4, 9, 13, '2025-06-07 14:34:52', '2025-06-07 07:34:52', '2025-06-07 14:42:23', 'dipinjam', 0),
(5, 9, 13, '2025-06-07 14:43:24', '2025-06-07 07:43:24', '2025-06-08 11:07:01', 'dipinjam', 0),
(6, 9, 14, '2025-06-08 11:39:04', '2025-06-08 04:39:04', '2025-06-08 11:45:23', 'dipinjam', 0),
(7, 9, 14, '2025-06-08 13:26:01', '2025-06-08 06:26:01', '2025-06-08 13:28:29', 'dipinjam', 0),
(8, 9, 14, '2025-06-08 13:35:59', '2025-06-08 06:35:59', '2025-06-08 13:37:26', 'dipinjam', 0),
(9, 9, 13, '2025-06-08 14:07:36', '2025-06-08 07:07:36', '2025-06-08 14:32:18', 'dipinjam', 0),
(10, 9, 13, '2025-06-08 14:15:39', '2025-06-08 07:15:39', '2025-06-08 14:23:58', 'dipinjam', 0),
(11, 9, 13, '2025-06-08 14:23:56', '2025-06-08 07:23:56', '2025-06-08 14:24:01', 'dipinjam', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `is_blocked` tinyint(1) DEFAULT '0',
  `ip_address` varchar(45) DEFAULT NULL,
  `book_id` int DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `fullname`, `gender`, `birthdate`, `phone`, `profile_photo`, `is_blocked`, `ip_address`, `book_id`, `remember_token`, `last_login`) VALUES
(1, 'amirul', '123@gmail.com', '$2y$10$lXBOHoM.eumiJGZ./m8hLOlyGscKjVgivvr5zcE2Oa.oGC0bqpWDK', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(2, 'Alfaa284', 'alfadhanifahrezan@gmail.com', '$2y$10$htjGAH9l7koMpTP7kOnLIeYxHae0EpXJdxkplQzLTksZTQBpQ1BBO', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(3, 'Aufa', 'Aufarahka@gmail.com', '$2y$10$8TVJvJcs3759NYU.mdRru.QDzFWb4oA6zCtrP7Qjg4zfkYNlgHub6', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(4, 'Dido', 'Dido@gmail.com', '$2y$10$kPTPvl61iWiDTESt3uQhJeBRkuooDG5/9W3W.hs6ehYBxLKcSVm/2', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(5, 'fatkhur', 'fatkhur@gmail.com', '$2y$10$FNLF9fOI2PpdFvAIp.WKY.KzVk5mX5Q3hz7miCJnpOtrdxrbpXmvC', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(6, 'gusagus', 'gusagus@gmail.com', '$2y$10$1RHWgNToNdVuwrZe.wuxRevrbM/fhw/ZyvbKOSHMXYVzJFARbWfve', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(7, 'surya', 'suryadi@gmail.com', '$2y$10$vfzTbhXciFFvl37GRX7un.kSFNNXwnB0wqglPsmrFKXj0DfN4m8He', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(8, 'panji', 'panji@gmail.com', '$2y$10$Gl4RAfxUHVZY0aQpPkFpKOCcLKVZsHlTXyZGlPCSz2vF7.C1zIFlW', 'Amirul Panji Mulyo Sembodo ganteng', 'Laki-laki', '2009-04-19', '', 'uploads/profile/1749192051_Final revisi.png', 0, NULL, NULL, NULL, NULL),
(9, 'Fahrezan', 'fahrezan@gmail.com', '$2y$10$8W9AzsJswa9gZEyZ9FKS9eQqqNBwLMhrzeYIGlORVKBYjlNTw/gau', 'Fahrezan Ganteng', NULL, NULL, '085161228041', 'uploads/profile/1749435116_Lagu.png', 0, '::1', NULL, NULL, NULL),
(10, 'Augusta', 'Augusta@gmail.com', '$2y$10$.5QaaZeqe2FZnHsDP7qcIuGFCryI0bt9asfYyvdQhoXdnz9lrtc8a', NULL, NULL, NULL, NULL, NULL, 0, '::1', NULL, '5ddb5b75cb8c42719052846128bb9148c6f8d0c358ad3bf8804d8dac1edaba09', '2025-06-09 10:14:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `borrowings`
--
ALTER TABLE `borrowings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `rak_pinjam`
--
ALTER TABLE `rak_pinjam`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `borrowings`
--
ALTER TABLE `borrowings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rak_pinjam`
--
ALTER TABLE `rak_pinjam`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrowings`
--
ALTER TABLE `borrowings`
  ADD CONSTRAINT `borrowings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `borrowings_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);

--
-- Constraints for table `rak_pinjam`
--
ALTER TABLE `rak_pinjam`
  ADD CONSTRAINT `rak_pinjam_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `rak_pinjam_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
