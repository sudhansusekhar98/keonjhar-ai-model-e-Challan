-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2025 at 02:38 PM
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
-- Database: `echallan-system`
--

-- --------------------------------------------------------

--
-- Table structure for table `challan_list`
--

CREATE TABLE `challan_list` (
  `slno` int(255) NOT NULL,
  `transaction_no` text DEFAULT NULL,
  `vehicle_no` varchar(255) DEFAULT NULL,
  `violation_type` text DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `image_capture` varchar(255) DEFAULT NULL,
  `vehicle_no_image` varchar(255) DEFAULT NULL,
  `snapshot1` varchar(255) DEFAULT NULL,
  `snapshot2` varchar(255) DEFAULT NULL,
  `snapshot3` varchar(255) DEFAULT NULL,
  `snapshot4` varchar(200) DEFAULT NULL,
  `snapshot5` varchar(200) DEFAULT NULL,
  `snapshot6` varchar(200) DEFAULT NULL,
  `snapshot7` varchar(200) DEFAULT NULL,
  `snapshot8` varchar(200) DEFAULT NULL,
  `is_contextimage_checked` varchar(50) DEFAULT NULL,
  `is_snapshot1_checked` varchar(100) DEFAULT NULL,
  `is_snapshot2_checked` varchar(100) DEFAULT NULL,
  `is_snapshot3_checked` varchar(100) DEFAULT NULL,
  `is_snapshot4_checked` varchar(100) DEFAULT NULL,
  `is_snapshot5_checked` varchar(100) DEFAULT NULL,
  `is_snapshot6_checked` varchar(100) DEFAULT NULL,
  `is_snapshot7_checked` varchar(100) DEFAULT NULL,
  `is_snapshot8_checked` varchar(100) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `price` text DEFAULT NULL,
  `status` int(5) NOT NULL DEFAULT 0,
  `challan_no` varchar(256) DEFAULT NULL,
  `payment_status` int(2) NOT NULL DEFAULT 0,
  `challan_verified_status` text NOT NULL,
  `check_for_other_offence` int(20) DEFAULT 0,
  `reason` text DEFAULT NULL,
  `Xml_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `challan_list`
--
ALTER TABLE `challan_list`
  ADD PRIMARY KEY (`slno`),
  ADD UNIQUE KEY `vehicle_no` (`vehicle_no`,`date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `challan_list`
--
ALTER TABLE `challan_list`
  MODIFY `slno` int(255) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
