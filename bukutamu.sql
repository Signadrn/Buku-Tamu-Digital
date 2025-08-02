-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 01, 2025 at 05:54 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bukutamu`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'adminandre', '$2y$10$bf4z5YcZfZJkATX8QLtiaOBeksw4GzZ/gC7PTZsyNWAcQsGIkVKwe');

-- --------------------------------------------------------

--
-- Table structure for table `guestbook`
--

CREATE TABLE `guestbook` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guestbook`
--

INSERT INTO `guestbook` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(6, 'Signarion', 'Siron@gmail.com', 'okkk', '2025-07-04 07:23:32'),
(9, 'rahman', 'nama@email.com', 'asikkkk', '2025-07-04 08:23:55'),
(10, 'wapa', 'wapa@gmail.com', 'keren banget', '2025-07-04 08:25:20'),
(11, 'BUDI', 'PE@gmail.com', 'gass', '2025-07-04 08:37:13'),
(12, 'Budi Santoso', 'nama@email.com', 'okeee', '2025-07-04 08:37:55'),
(13, 'signa', 'signa@gmail.com', 'acaranya keren, asik juga ya!', '2025-07-04 15:47:07'),
(14, 'Signa', 'pe@gmail.com', 'keren poll!', '2025-07-04 15:48:22'),
(16, 'Budi Santoso', 'nama@email.com', 'Tulis pesan disini.....', '2025-07-04 16:04:38'),
(17, 'Signarion', 'SIgnor@gmail.com', 'Pesan komentar tamu abcd', '2025-07-04 16:06:09'),
(18, 'Budi Santoso', 'nama@email.com', 'asikk', '2025-07-04 16:31:10'),
(19, 'Budi Santoso', 'nama@email.com', 'Pesan', '2025-07-04 17:09:34'),
(21, 'Signa', 'PE@gmail.com', 'halo, keren banget', '2025-07-04 17:13:35'),
(23, 'Budi Santoso', 'nama@email.com', 'oke banget cuyyy', '2025-07-06 02:42:53'),
(24, 'Huda', 'Huda@gmail.com', 'Acaranya keren!', '2025-07-06 02:43:38'),
(25, 'Test', 'Test@gmail.com', 'Test Test Test', '2025-07-06 04:50:56'),
(26, 'Andrean Signa', 'Signa@gmail.com', 'Acaranya asikkk', '2025-07-06 05:13:05'),
(28, 'Budi Santoso', 'andrean.andrean20.11@gmail.com', 'jh', '2025-07-08 04:25:05'),
(29, 'Andrean Signa', 'Signa@gmail.com', 'Acaranya keren, banyak kegiatan positif.', '2025-07-17 04:39:04'),
(31, 'Andrean Signa', 'yyyy@hmail.com', 'jhueiohwbke', '2025-07-18 14:19:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `guestbook`
--
ALTER TABLE `guestbook`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `guestbook`
--
ALTER TABLE `guestbook`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
