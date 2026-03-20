-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2026 at 03:33 PM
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
-- Database: `ccs_sit_monitoring`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `admin_id`, `username`, `password`) VALUES
(1, '9617289561', 'Administrator', 'noe123!');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_by` varchar(50) DEFAULT 'CCS Admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `content`, `created_by`, `created_at`) VALUES
(1, 'We are excited to announce the launch of our new website! Explore our latest products and services now.', 'CCS Admin', '2026-03-20 08:56:51'),
(2, 'Midterm examinations will start next week. Please check your schedules.', 'CCS Admin', '2026-03-20 08:56:51'),
(3, 'New computer laboratory equipment has been installed in Lab 524.', 'CCS Admin', '2026-03-20 08:56:51');

-- --------------------------------------------------------

--
-- Table structure for table `sit_in_records`
--

CREATE TABLE `sit_in_records` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `purpose` varchar(100) DEFAULT NULL,
  `laboratory` varchar(50) DEFAULT NULL,
  `time_in` datetime DEFAULT NULL,
  `time_out` datetime DEFAULT NULL,
  `status` enum('active','completed') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sit_in_records`
--

INSERT INTO `sit_in_records` (`id`, `student_id`, `purpose`, `laboratory`, `time_in`, `time_out`, `status`) VALUES
(1, 1, 'C Programming', '524', '2026-03-20 14:57:41', '2026-03-20 20:53:37', 'completed'),
(2, 2, 'Java Programming', '525', '2026-03-20 15:57:41', NULL, 'active'),
(3, 3, 'ASP.Net', '524', '2026-03-20 16:27:41', '2026-03-20 20:53:47', 'completed'),
(4, 1, 'Web Development', '525', '2026-03-15 16:57:41', NULL, 'completed'),
(5, 2, 'PHP Programming', '526', '2026-03-17 16:57:41', NULL, 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `id_number` varchar(20) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `middlename` varchar(50) DEFAULT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `course` varchar(20) NOT NULL,
  `year_level` int(11) NOT NULL,
  `section` varchar(10) DEFAULT NULL,
  `address` text NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('approved') DEFAULT 'approved',
  `total_sessions` int(11) DEFAULT 30,
  `used_sessions` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `id_number`, `lastname`, `firstname`, `middlename`, `mobile`, `email`, `course`, `year_level`, `section`, `address`, `profile_picture`, `password`, `status`, `total_sessions`, `used_sessions`, `created_at`) VALUES
(1, '2024-0001', 'Tobes', 'Noe G.', '', '09123456789', 'noetobes12@gmail.com', 'BSIT', 3, 'C', 'Pardo Cebu City', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'approved', 30, 3, '2026-03-20 08:57:08'),
(2, '2024-0002', 'Cebe', 'Marinelle G.', '', '09123456788', 'manicebe@gmail.com', 'BSIT', 3, 'B', 'Pahina Central Cebu City', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'approved', 30, 3, '2026-03-20 08:57:08'),
(3, '2024-0003', 'Aballe', 'Joan S.', '', '09123456787', 'aballejoan7@gmail.com', 'BSIT', 3, 'A', 'Inayawan Cebu City', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'approved', 30, 2, '2026-03-20 08:57:08'),
(4, '123456789', 'Cebe', 'Mike', 'G.', '09876543211', 'mikecebe02@gmail.com', 'BSIS', 1, 'D', 'Amonsao Cebu', NULL, '$2y$10$Ffm/LJUaH8oIsYsIzOekp.j26nO5yZjlA7HhcE/ZJ0F4RUAjeLYui', 'approved', 30, 0, '2026-03-20 09:07:15'),
(5, '09617289561', 'Tobes', 'Aladin', 'Ganolon', '09738784789', 'aladintobes@gmail.com', 'BSCS', 2, 'A', 'Argao Cebu City', NULL, '$2y$10$lFuI.X0qlNfoqgqUN.F8QekKYtqbDlVktQgjXDgjomavHMhxH9GF.', 'approved', 30, 0, '2026-03-20 09:19:31'),
(6, '24940645', 'Cebe', 'William', 'Ganolon', '09317026455', 'liamcebe@gmail.com', 'BSCS-Cyber', 2, 'C', 'Dalaguete Cebu Philippines', NULL, '$2y$10$IesiOu4gCF/UiARofsHxlOKvzJX8XxR28QcaORenfsDY1nbNvMuJm', 'approved', 30, 0, '2026-03-20 12:31:22'),
(7, '23790298', 'Tobes', 'Noel', 'Ganolonn', '09617289561', 'tobes12@gmail.com', 'BSIT', 3, 'C', 'Amonsao Catolohan Dalaguete Cebu ,Philippines', 'profile_7_1774016067.jpg', '$2y$10$zCnsZJE7QZBuR6pmmtX5p.AuLBcUGtNVTDm3gr7..DXlar/5acGMK', 'approved', 30, 0, '2026-03-20 12:50:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_id` (`admin_id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sit_in_records`
--
ALTER TABLE `sit_in_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sit_in_student` (`student_id`),
  ADD KEY `idx_sit_in_status` (`status`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_number` (`id_number`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_student_id` (`id_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sit_in_records`
--
ALTER TABLE `sit_in_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sit_in_records`
--
ALTER TABLE `sit_in_records`
  ADD CONSTRAINT `sit_in_records_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
