-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 18, 2026 at 05:08 PM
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
-- Database: `clinic_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `doctor_id`, `appointment_date`, `appointment_time`, `reason`, `status`, `created_at`) VALUES
(1, 1, 1, '2026-02-26', '17:10:00', 'HyperTension', 'approved', '2026-02-18 00:04:35'),
(2, 1, 4, '2026-02-25', '15:00:00', 'virus', 'pending', '2026-02-18 14:58:37'),
(3, 1, 9, '2026-03-06', '13:00:00', 'Just a checkup', 'pending', '2026-02-18 14:59:26'),
(4, 1, 2, '2026-03-02', '16:00:00', 'about face acnes', 'pending', '2026-02-18 15:00:26');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `doctor_name` varchar(150) NOT NULL,
  `specialization` varchar(120) NOT NULL,
  `bio` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `available_days` varchar(50) DEFAULT NULL,
  `available_from` varchar(10) DEFAULT NULL,
  `available_to` varchar(10) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `doctor_name`, `specialization`, `bio`, `phone`, `email`, `available_days`, `available_from`, `available_to`, `photo`) VALUES
(1, 'Dr. Arben Krasniqi', 'Cardiologist', 'Heart specialist with 10+ years experience.', '044123456', 'arben@clinic.com', 'Mon,Tue,Thu', '09:00', '16:00', 'doctors/doctor_1771423191_5664.png'),
(2, 'Dr. Elira Berisha', 'Dermatologist', 'Skin care and treatments.', '045222333', 'elira@clinic.com', 'Mon,Wed,Fri', '10:00', '17:00', 'doctors/doctor_1771425381_4884.png'),
(3, 'Dr. Fatmir Hoxha', 'Neurologist', 'Expert in brain and nervous system disorders.', '044987654', 'fatmir@clinic.com', 'Tue,Thu', '08:30', '15:30', 'doctors/doctor_1771425964_5161.png'),
(4, 'Dr. Arlinda Gashi', 'Pediatrician', 'Child health and wellness specialist.', '045445566', 'arlinda@clinic.com', 'Mon,Wed,Fri', '09:00', '16:00', 'doctors/doctor_1771426033_1346.png'),
(5, 'Dr. Blerim Krasniqi', 'Orthopedic', 'Bone, joint and musculoskeletal treatments.', '044556677', 'blerim@clinic.com', 'Tue,Thu', '10:00', '17:00', 'doctors/doctor_1771426081_5347.png'),
(6, 'Dr. Drita Selmani', 'Gynecologist', 'Women’s health and pregnancy care.', '045667788', 'drita@clinic.com', 'Mon,Wed', '08:00', '14:00', 'doctors/doctor_1771426284_7614.png'),
(7, 'Dr. Ilir Hoxhaj', 'ENT Specialist', 'Ear, nose and throat treatments.', '044778899', 'ilir@clinic.com', 'Tue,Fri', '09:30', '16:30', 'doctors/doctor_1771426442_5947.png'),
(8, 'Dr. Valbona Kastrati', 'Psychiatrist', 'Mental health and counseling.', '045889900', 'valbona@clinic.com', 'Mon,Thu', '10:00', '17:00', 'doctors/doctor_1771426513_8742.png'),
(9, 'Dr. Erion Berisha', 'General Surgeon', 'Surgical procedures and post-op care.', '044990011', 'erion@clinic.com', 'Wed,Fri', '08:00', '15:00', 'doctors/doctor_1771426562_2703.png'),
(10, 'Dr. Luljeta Shala', 'Endocrinologist', 'Hormonal disorders and diabetes management.', '045112233', 'luljeta@clinic.com', 'Mon,Wed,Thu', '09:00', '16:00', 'doctors/doctor_1771426618_1949.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `emri` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` varchar(10) NOT NULL DEFAULT 'false'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `emri`, `username`, `email`, `password`, `is_admin`) VALUES
(1, 'Elmedina Menxhiqi', 'elmedina', 'elmedina.menxhiqi@digitalschool.tech', '$2y$10$4AdnYRAq0iWsHewbCkNyoufVVGAHjj9HvilsE7ZYMcTHpGUwIrS/S', 'false'),
(2, 'admin', 'admin', 'admin@gmail.com', '$2y$10$avwpB2BSsrGR1WasU3qUF.tiH/Vk2G4yaaLv72EhQ97Z9RFZbvY0q', 'true');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
