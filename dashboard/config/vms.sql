-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 05:40 AM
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
-- Database: `vms`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminlogin`
--

CREATE TABLE `adminlogin` (
  `id` int(11) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `PASSWORD` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adminlogin`
--

INSERT INTO `adminlogin` (`id`, `email`, `PASSWORD`) VALUES
(1, 'admin@gmail.com', 'f865b53623b121fd34ee5426c792e5c33af8c227');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `parent_name` varchar(100) NOT NULL,
  `child_name` varchar(100) NOT NULL,
  `vaccine_name` varchar(120) NOT NULL,
  `hospital_name` varchar(150) NOT NULL,
  `date` date NOT NULL,
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `parent_name`, `child_name`, `vaccine_name`, `hospital_name`, `date`, `status`) VALUES
(1, 'Moiz Hussain', 'ali raza', 'Polio', 'agah khan', '2026-12-01', 'Pending'),
(2, 'abc', 'ali raza', 'Polio (OPV)', 'agah khan', '2026-12-09', 'Pending'),
(3, 'Moiz Hussain', 'shahaza', 'Polio (OPV)', 'agah khan', '2026-12-23', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `children`
--

CREATE TABLE `children` (
  `id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `child_name` varchar(100) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` varchar(20) NOT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `weight_kg` decimal(5,2) DEFAULT NULL,
  `notes_allergies` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `children`
--

INSERT INTO `children` (`id`, `parent_id`, `child_name`, `date_of_birth`, `gender`, `blood_group`, `weight_kg`, `notes_allergies`, `created_at`) VALUES
(2, 1, 'Moiz Hussain', '2016-01-23', 'Male', 'b positive', 40.00, 'ovnnviojpqjflnwvlwe', '2026-12-11 18:37:49'),
(3, 1, 'shahaza', '2006-05-24', 'Male', 'a positive', 50.00, 'headache', '2026-12-11 18:37:49'),
(4, 1, 'ali raza', '2013-02-24', 'Male', 'o positive', 80.00, 'alkjvwjfhiweaigu', '2026-12-11 18:37:49'),
(5, 5, 'ali raza', '2017-06-01', 'Male', 'b positive', 40.00, 'fyryiiyti', '2026-12-11 18:37:49');

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` int(11) NOT NULL,
  `hospital_name` varchar(150) NOT NULL,
  `address` varchar(255) NOT NULL,
  `location_link` text DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `hospital_name`, `address`, `location_link`, `email`, `password`, `created_at`) VALUES
(1, 'agah khan', 'National Stadium Rd, Dawood Society Dawood CHS, Karachi, 74800', 'https://maps.app.goo.gl/GqnfRz6TqEysT9hG9', 'aghakhan@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', '2026-12-11 18:37:49'),
(7, 'jinnah', 'Rafiqui, Sarwar Shaheed Rd, Karachi Cantonment, Karachi, 75510', 'https://maps.app.goo.gl/S87jM3nmhr6V4dW96', 'jinnah@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', '2026-12-11 18:37:49'),
(8, 'liaquat national', 'National Stadium Rd, Liaquat National Hospital, Karachi, 74800', 'https://maps.app.goo.gl/mg1qpNrZc6UXQpZeA', 'liaquat@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', '2026-12-11 18:37:49'),
(9, 'siut', 'Chand Bibi Rd, Ranchore Lane, Karachi, 74200, Pakistan', 'https://maps.app.goo.gl/RZUFFvahYypYF9N59', 'siut@gmai.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', '2026-12-11 19:14:17');

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

CREATE TABLE `parents` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parents`
--

INSERT INTO `parents` (`id`, `full_name`, `email`, `phone`, `address`, `password`, `created_at`) VALUES
(1, 'Moiz Hussain', 'moizh6000@gmail.com', '03142971773', 'tauheed comercial', '7c4a8d09ca3762af61e59520943dc26494f8941b', '2026-12-11 18:37:49'),
(3, 'ammar hussain', 'ammarhussain@gmail.com', '0354654164', 'ndiorehfowjepjwe', '7c4a8d09ca3762af61e59520943dc26494f8941b', '2026-12-11 18:37:49'),
(5, 'abc', 'abc@gmail.com', '03142971773', 'tauheed comercial', '7c4a8d09ca3762af61e59520943dc26494f8941b', '2026-12-11 18:37:49');

-- --------------------------------------------------------

--
-- Table structure for table `vaccines`
--

CREATE TABLE `vaccines` (
  `id` int(11) NOT NULL,
  `vaccine_name` varchar(120) NOT NULL,
  `quantity_doses` int(11) NOT NULL DEFAULT 0,
  `vaccine_status` varchar(50) NOT NULL DEFAULT 'available',
  `hospital_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccines`
--

INSERT INTO `vaccines` (`id`, `vaccine_name`, `quantity_doses`, `vaccine_status`, `hospital_id`) VALUES
(1, 'Polio (OPV)', 120, 'available', 1),
(2, 'Hepatitis B', 8, 'low stock', 1),
(3, 'Measles', 0, 'unavailable', 1),
(4, 'BCG', 50, 'available', 1),
(5, 'Polio (OPV)', 85, 'available', 7),
(6, 'Hepatitis B', 6, 'low stock', 7),
(7, 'Typhoid', 30, 'available', 7),
(8, 'Polio (OPV)', 95, 'available', 8),
(9, 'Measles', 5, 'low stock', 8),
(10, 'BCG', 0, 'unavailable', 8);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminlogin`
--
ALTER TABLE `adminlogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `children`
--
ALTER TABLE `children`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vaccines`
--
ALTER TABLE `vaccines`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminlogin`
--
ALTER TABLE `adminlogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `children`
--
ALTER TABLE `children`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `parents`
--
ALTER TABLE `parents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vaccines`
--
ALTER TABLE `vaccines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
