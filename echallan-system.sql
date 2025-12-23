-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2025 at 02:34 PM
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
-- Table structure for table `auth_assignment`
--

CREATE TABLE `auth_assignment` (
  `item_name` varchar(64) NOT NULL,
  `user_id` varchar(64) NOT NULL,
  `created_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `auth_assignment`
--

INSERT INTO `auth_assignment` (`item_name`, `user_id`, `created_at`) VALUES
('Admin', '33', NULL),
('Admin', '34', NULL),
('User', '39', NULL),
('User', '40', NULL),
('User', '45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `auth_item`
--

CREATE TABLE `auth_item` (
  `name` varchar(64) NOT NULL,
  `type` smallint(6) NOT NULL,
  `description` text DEFAULT NULL,
  `rule_name` varchar(64) DEFAULT NULL,
  `data` blob DEFAULT NULL,
  `client_specific` int(1) DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `auth_item`
--

INSERT INTO `auth_item` (`name`, `type`, `description`, `rule_name`, `data`, `client_specific`, `created_at`, `updated_at`) VALUES
('/admin/*', 2, NULL, NULL, NULL, NULL, 1638930252, 1638930252),
('/admin/assignment/*', 2, NULL, NULL, NULL, NULL, 1638930246, 1638930246),
('/admin/assignment/assign', 2, NULL, NULL, NULL, NULL, 1638930246, 1638930246),
('/admin/assignment/index', 2, NULL, NULL, NULL, NULL, 1638930264, 1638930264),
('/admin/assignment/revoke', 2, NULL, NULL, NULL, NULL, 1638930246, 1638930246),
('/admin/assignment/view', 2, NULL, NULL, NULL, NULL, 1638930246, 1638930246),
('/admin/default/*', 2, NULL, NULL, NULL, NULL, 1638930247, 1638930247),
('/admin/default/index', 2, NULL, NULL, NULL, NULL, 1638930247, 1638930247),
('/admin/menu/*', 2, NULL, NULL, NULL, NULL, 1638930247, 1638930247),
('/admin/menu/create', 2, NULL, NULL, NULL, NULL, 1638930247, 1638930247),
('/admin/menu/delete', 2, NULL, NULL, NULL, NULL, 1638930247, 1638930247),
('/admin/menu/index', 2, NULL, NULL, NULL, NULL, 1638930247, 1638930247),
('/admin/menu/update', 2, NULL, NULL, NULL, NULL, 1638930247, 1638930247),
('/admin/menu/view', 2, NULL, NULL, NULL, NULL, 1638930247, 1638930247),
('/admin/permission/*', 2, NULL, NULL, NULL, NULL, 1638930248, 1638930248),
('/admin/permission/assign', 2, NULL, NULL, NULL, NULL, 1638930248, 1638930248),
('/admin/permission/create', 2, NULL, NULL, NULL, NULL, 1638930248, 1638930248),
('/admin/permission/delete', 2, NULL, NULL, NULL, NULL, 1638930248, 1638930248),
('/admin/permission/get-users', 2, NULL, NULL, NULL, NULL, 1638930248, 1638930248),
('/admin/permission/index', 2, NULL, NULL, NULL, NULL, 1638930247, 1638930247),
('/admin/permission/remove', 2, NULL, NULL, NULL, NULL, 1638930248, 1638930248),
('/admin/permission/update', 2, NULL, NULL, NULL, NULL, 1638930248, 1638930248),
('/admin/permission/view', 2, NULL, NULL, NULL, NULL, 1638930248, 1638930248),
('/admin/role/*', 2, NULL, NULL, NULL, NULL, 1638930249, 1638930249),
('/admin/role/assign', 2, NULL, NULL, NULL, NULL, 1638930249, 1638930249),
('/admin/role/create', 2, NULL, NULL, NULL, NULL, 1638930249, 1638930249),
('/admin/role/delete', 2, NULL, NULL, NULL, NULL, 1638930249, 1638930249),
('/admin/role/get-users', 2, NULL, NULL, NULL, NULL, 1638930249, 1638930249),
('/admin/role/index', 2, NULL, NULL, NULL, NULL, 1638930248, 1638930248),
('/admin/role/remove', 2, NULL, NULL, NULL, NULL, 1638930249, 1638930249),
('/admin/role/update', 2, NULL, NULL, NULL, NULL, 1638930249, 1638930249),
('/admin/role/view', 2, NULL, NULL, NULL, NULL, 1638930249, 1638930249),
('/admin/route/*', 2, NULL, NULL, NULL, NULL, 1638930250, 1638930250),
('/admin/route/assign', 2, NULL, NULL, NULL, NULL, 1638930250, 1638930250),
('/admin/route/create', 2, NULL, NULL, NULL, NULL, 1638930250, 1638930250),
('/admin/route/index', 2, NULL, NULL, NULL, NULL, 1638930250, 1638930250),
('/admin/route/refresh', 2, NULL, NULL, NULL, NULL, 1638930250, 1638930250),
('/admin/route/remove', 2, NULL, NULL, NULL, NULL, 1638930250, 1638930250),
('/admin/rule/*', 2, NULL, NULL, NULL, NULL, 1638930251, 1638930251),
('/admin/rule/create', 2, NULL, NULL, NULL, NULL, 1638930250, 1638930250),
('/admin/rule/delete', 2, NULL, NULL, NULL, NULL, 1638930251, 1638930251),
('/admin/rule/index', 2, NULL, NULL, NULL, NULL, 1638930250, 1638930250),
('/admin/rule/update', 2, NULL, NULL, NULL, NULL, 1638930251, 1638930251),
('/admin/rule/view', 2, NULL, NULL, NULL, NULL, 1638930250, 1638930250),
('/admin/user/*', 2, NULL, NULL, NULL, NULL, 1638930252, 1638930252),
('/admin/user/activate', 2, NULL, NULL, NULL, NULL, 1638930252, 1638930252),
('/admin/user/change-password', 2, NULL, NULL, NULL, NULL, 1638930252, 1638930252),
('/admin/user/delete', 2, NULL, NULL, NULL, NULL, 1638930251, 1638930251),
('/admin/user/index', 2, NULL, NULL, NULL, NULL, 1638930251, 1638930251),
('/admin/user/login', 2, NULL, NULL, NULL, NULL, 1638930251, 1638930251),
('/admin/user/logout', 2, NULL, NULL, NULL, NULL, 1638930251, 1638930251),
('/admin/user/request-password-reset', 2, NULL, NULL, NULL, NULL, 1638930252, 1638930252),
('/admin/user/reset-password', 2, NULL, NULL, NULL, NULL, 1638930252, 1638930252),
('/admin/user/signup', 2, NULL, NULL, NULL, NULL, 1638930252, 1638930252),
('/admin/user/view', 2, NULL, NULL, NULL, NULL, 1638930251, 1638930251),
('/debug/*', 2, NULL, NULL, NULL, NULL, 1638930281, 1638930281),
('/debug/default/*', 2, NULL, NULL, NULL, NULL, 1638930280, 1638930280),
('/debug/default/db-explain', 2, NULL, NULL, NULL, NULL, 1638930279, 1638930279),
('/debug/default/download-mail', 2, NULL, NULL, NULL, NULL, 1638930280, 1638930280),
('/debug/default/index', 2, NULL, NULL, NULL, NULL, 1638930280, 1638930280),
('/debug/default/toolbar', 2, NULL, NULL, NULL, NULL, 1638930280, 1638930280),
('/debug/default/view', 2, NULL, NULL, NULL, NULL, 1638930280, 1638930280),
('/debug/user/*', 2, NULL, NULL, NULL, NULL, 1638930280, 1638930280),
('/debug/user/reset-identity', 2, NULL, NULL, NULL, NULL, 1638930280, 1638930280),
('/debug/user/set-identity', 2, NULL, NULL, NULL, NULL, 1638930280, 1638930280),
('/gii/*', 2, NULL, NULL, NULL, NULL, 1638930281, 1638930281),
('/gii/default/*', 2, NULL, NULL, NULL, NULL, 1638930281, 1638930281),
('/gii/default/action', 2, NULL, NULL, NULL, NULL, 1638930281, 1638930281),
('/gii/default/diff', 2, NULL, NULL, NULL, NULL, 1638930281, 1638930281),
('/gii/default/index', 2, NULL, NULL, NULL, NULL, 1638930281, 1638930281),
('/gii/default/preview', 2, NULL, NULL, NULL, NULL, 1638930281, 1638930281),
('/gii/default/view', 2, NULL, NULL, NULL, NULL, 1638930281, 1638930281),
('/master/*', 2, NULL, NULL, NULL, NULL, 1638930253, 1638930253),
('/master/challanlist/*', 2, NULL, NULL, NULL, NULL, 1640837580, 1640837580),
('/master/challanlist/create', 2, NULL, NULL, NULL, NULL, 1640837579, 1640837579),
('/master/challanlist/delete', 2, NULL, NULL, NULL, NULL, 1640837579, 1640837579),
('/master/challanlist/index', 2, NULL, NULL, NULL, NULL, 1640837579, 1640837579),
('/master/challanlist/update', 2, NULL, NULL, NULL, NULL, 1640837579, 1640837579),
('/master/challanlist/verify', 2, NULL, NULL, NULL, NULL, 1640837579, 1640837579),
('/master/challanlist/view', 2, NULL, NULL, NULL, NULL, 1640837579, 1640837579),
('/master/default/*', 2, NULL, NULL, NULL, NULL, 1638930252, 1638930252),
('/master/default/index', 2, NULL, NULL, NULL, NULL, 1638930252, 1638930252),
('/master/head-offices/*', 2, NULL, NULL, NULL, NULL, 1639985066, 1639985066),
('/master/head-offices/create', 2, NULL, NULL, NULL, NULL, 1639985065, 1639985065),
('/master/head-offices/delete', 2, NULL, NULL, NULL, NULL, 1639985066, 1639985066),
('/master/head-offices/index', 2, NULL, NULL, NULL, NULL, 1639985065, 1639985065),
('/master/head-offices/lists', 2, NULL, NULL, NULL, NULL, 1639985065, 1639985065),
('/master/head-offices/update', 2, NULL, NULL, NULL, NULL, 1639985065, 1639985065),
('/master/head-offices/view', 2, NULL, NULL, NULL, NULL, 1639985065, 1639985065),
('/master/offence-type/*', 2, NULL, NULL, NULL, NULL, 1640667495, 1640667495),
('/master/offence-type/create', 2, NULL, NULL, NULL, NULL, 1639544706, 1639544706),
('/master/offence-type/delete', 2, NULL, NULL, NULL, NULL, 1640667495, 1640667495),
('/master/offence-type/index', 2, NULL, NULL, NULL, NULL, 1639544570, 1639544570),
('/master/offence-type/update', 2, NULL, NULL, NULL, NULL, 1639544748, 1639544748),
('/master/offence-type/view', 2, NULL, NULL, NULL, NULL, 1640667495, 1640667495),
('/master/settings/*', 2, NULL, NULL, NULL, NULL, 1648183912, 1648183912),
('/master/settings/create', 2, NULL, NULL, NULL, NULL, 1648183911, 1648183911),
('/master/settings/delete', 2, NULL, NULL, NULL, NULL, 1648183912, 1648183912),
('/master/settings/index', 2, NULL, NULL, NULL, NULL, 1648183911, 1648183911),
('/master/settings/update', 2, NULL, NULL, NULL, NULL, 1648183912, 1648183912),
('/master/settings/view', 2, NULL, NULL, NULL, NULL, 1648183911, 1648183911),
('/master/user-details/*', 2, NULL, NULL, NULL, NULL, 1638930253, 1638930253),
('/master/user-details/create', 2, NULL, NULL, NULL, NULL, 1638930253, 1638930253),
('/master/user-details/delete', 2, NULL, NULL, NULL, NULL, 1638930253, 1638930253),
('/master/user-details/index', 2, NULL, NULL, NULL, NULL, 1638930253, 1638930253),
('/master/user-details/update', 2, NULL, NULL, NULL, NULL, 1638930253, 1638930253),
('/master/user-details/view', 2, NULL, NULL, NULL, NULL, 1638930253, 1638930253),
('/master/violation-type/*', 2, NULL, NULL, NULL, NULL, 1648197156, 1648197156),
('/master/violation-type/create', 2, NULL, NULL, NULL, NULL, 1648197156, 1648197156),
('/master/violation-type/delete', 2, NULL, NULL, NULL, NULL, 1648197156, 1648197156),
('/master/violation-type/index', 2, NULL, NULL, NULL, NULL, 1648197155, 1648197155),
('/master/violation-type/update', 2, NULL, NULL, NULL, NULL, 1648197156, 1648197156),
('/master/violation-type/view', 2, NULL, NULL, NULL, NULL, 1648197156, 1648197156),
('/site/*', 2, NULL, NULL, NULL, NULL, 1638930282, 1638930282),
('/site/error', 2, NULL, NULL, NULL, NULL, 1638930282, 1638930282),
('/site/index', 2, NULL, NULL, NULL, NULL, 1638930282, 1638930282),
('/site/login', 2, NULL, NULL, NULL, NULL, 1638930282, 1638930282),
('/site/logout', 2, NULL, NULL, NULL, NULL, 1638930282, 1638930282),
('/site/request-password-reset', 2, NULL, NULL, NULL, NULL, 1638930282, 1638930282),
('/site/reset-password', 2, NULL, NULL, NULL, NULL, 1638930282, 1638930282),
('Admin', 1, 'Keonjhar police', NULL, NULL, NULL, 1638928897, 1657175120),
('RTO', 1, 'RTO', NULL, NULL, NULL, 1638950133, 1657175157),
('User', 1, 'Verification', NULL, NULL, NULL, 1668771528, 1668771528);

-- --------------------------------------------------------

--
-- Table structure for table `auth_item_child`
--

CREATE TABLE `auth_item_child` (
  `parent` varchar(64) NOT NULL,
  `child` varchar(64) NOT NULL,
  `managed` int(2) NOT NULL DEFAULT 0,
  `user_fixed` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `auth_item_child`
--

INSERT INTO `auth_item_child` (`parent`, `child`, `managed`, `user_fixed`) VALUES
('Admin', '/admin/role/assign', 1, 1),
('Admin', '/admin/role/create', 1, 1),
('Admin', '/admin/role/delete', 1, 1),
('Admin', '/admin/role/index', 1, 1),
('Admin', '/admin/role/update', 1, 1),
('Admin', '/admin/role/view', 1, 1),
('Admin', '/admin/route/assign', 1, 1),
('Admin', '/admin/route/create', 1, 1),
('Admin', '/admin/route/index', 1, 1),
('Admin', '/admin/route/refresh', 1, 1),
('Admin', '/master/challanlist/index', 1, 0),
('Admin', '/master/challanlist/verify', 1, 0),
('Admin', '/master/challanlist/view', 1, 0),
('Admin', '/master/head-offices/create', 1, 0),
('Admin', '/master/head-offices/delete', 1, 0),
('Admin', '/master/head-offices/index', 1, 0),
('Admin', '/master/head-offices/update', 1, 0),
('Admin', '/master/head-offices/view', 1, 0),
('Admin', '/master/settings/update', 1, 0),
('Admin', '/master/user-details/create', 1, 0),
('Admin', '/master/user-details/delete', 1, 0),
('Admin', '/master/user-details/index', 1, 0),
('Admin', '/master/user-details/update', 1, 0),
('Admin', '/master/user-details/view', 1, 0),
('Admin', '/master/violation-type/create', 1, 0),
('Admin', '/master/violation-type/index', 1, 0),
('Admin', '/master/violation-type/update', 1, 0),
('Admin', '/master/violation-type/view', 1, 0),
('ffff', '/master/challanlist/index', 1, 0),
('ffff', '/master/challanlist/view', 1, 0),
('ffff', '/master/head-offices/index', 1, 0),
('ffff', '/master/head-offices/view', 1, 0),
('ffff', '/master/offence-type/index', 1, 0),
('ffff', '/master/offence-type/view', 1, 0),
('ffff', '/master/user-details/index', 1, 0),
('ffff', '/master/user-details/view', 1, 0),
('Other', '/master/challanlist/index', 1, 0),
('Other', '/master/challanlist/verify', 1, 0),
('Other', '/master/challanlist/view', 1, 0),
('Other', '/master/head-offices/create', 1, 0),
('Other', '/master/head-offices/index', 1, 0),
('Other', '/master/head-offices/update', 1, 0),
('Other', '/master/offence-type/create', 1, 0),
('Other', '/master/offence-type/index', 1, 0),
('Other', '/master/offence-type/update', 1, 0),
('Other', '/master/user-details/create', 1, 0),
('Other', '/master/user-details/index', 1, 0),
('Other', '/master/user-details/update', 1, 0),
('RTO', '/master/challanlist/index', 1, 0),
('RTO', '/master/challanlist/view', 1, 0),
('RTO', '/master/head-offices/create', 1, 0),
('RTO', '/master/head-offices/index', 1, 0),
('RTO', '/master/head-offices/update', 1, 0),
('RTO', '/master/head-offices/view', 1, 0),
('RTO', '/master/settings/update', 1, 0),
('RTO', '/master/user-details/create', 1, 0),
('RTO', '/master/user-details/index', 1, 0),
('RTO', '/master/user-details/update', 1, 0),
('RTO', '/master/user-details/view', 1, 0),
('RTO', '/master/violation-type/create', 1, 0),
('RTO', '/master/violation-type/index', 1, 0),
('RTO', '/master/violation-type/update', 1, 0),
('RTO', '/master/violation-type/view', 1, 0),
('User', '/master/challanlist/index', 1, 0),
('User', '/master/challanlist/verify', 1, 0),
('User', '/master/challanlist/view', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `challan_verification`
--

CREATE TABLE `challan_verification` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone_no` varchar(12) NOT NULL,
  `email` varchar(200) NOT NULL,
  `pincode` varchar(20) NOT NULL,
  `address` varchar(200) NOT NULL,
  `vehicle_no` varchar(255) NOT NULL,
  `vehicle_colour` varchar(255) NOT NULL,
  `vehicle_type` varchar(255) NOT NULL,
  `vehicle_buy_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `challan_verification`
--

INSERT INTO `challan_verification` (`id`, `name`, `phone_no`, `email`, `pincode`, `address`, `vehicle_no`, `vehicle_colour`, `vehicle_type`, `vehicle_buy_date`) VALUES
(1, 'Soumya Prakash Sahu', '9938546325', 'alexa@gmail.com', '789654', 'bbsr', 'OD02AR4495', ' red', 'motorcycle ', '2000-11-02'),
(2, 'Harihar Sahoo', '8745963258', 'hari@gmail.com', '751027', 'ctc', 'OD33L5053', 'black', 'car', '2010-05-11'),
(3, 'Arena Priyadarshini', '9976453210', 'arena@gmail.com', '789677', 'bbsr', 'OR02BE3621', 'yellow', 'scooty', '2012-12-12'),
(4, 'Divya Prakash Nath', '8745963299', 'hari@gmail.com', '751027', 'ctc', 'OR02BE3622', 'red', 'motorcycle ', '2019-09-19'),
(5, 'Rameh Kumar Jena', '4810354035', 'eee@gmail.com', '204302', 'bhubaneswar', 'OD02AR4495', 'black', 'car', '2022-01-14'),
(6, 'Gayatri Mohanty', '8182509766', 'eee@gmail.com', '226871', 'gfds', 'OD33L5053', 'yellow', 'scooty', '2021-02-01');

-- --------------------------------------------------------

--
-- Table structure for table `head_offices`
--

CREATE TABLE `head_offices` (
  `id` int(11) NOT NULL,
  `office_name` varchar(256) DEFAULT NULL,
  `contact_no` bigint(15) DEFAULT NULL,
  `office_email` varchar(256) DEFAULT NULL,
  `office_fax` varchar(20) DEFAULT NULL,
  `office_city` varchar(256) DEFAULT NULL,
  `office_state` varchar(256) DEFAULT NULL,
  `office_logo` text DEFAULT NULL,
  `office_address` text DEFAULT NULL,
  `due_days` int(11) DEFAULT NULL,
  `office_abbreviation` varchar(256) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `head_offices`
--

INSERT INTO `head_offices` (`id`, `office_name`, `contact_no`, `office_email`, `office_fax`, `office_city`, `office_state`, `office_logo`, `office_address`, `due_days`, `office_abbreviation`, `created_at`, `updated_at`) VALUES
(29, 'Keonjhar Police', 9938156812, 'ksahoo@vlaccess.com', '5345678900', 'Keonjhar', '29', 'tfrfgvbhn.png', 'Keonjhar,Odisha,India', 12, 'KJR Police', '2021-12-19 05:24:45', '2022-07-07 06:28:11');

-- --------------------------------------------------------

--
-- Table structure for table `migration`
--

CREATE TABLE `migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `migration`
--

INSERT INTO `migration` (`version`, `apply_time`) VALUES
('m000000_000000_base', 1637384498),
('m130524_201442_init', 1637384502),
('m190124_110200_add_verification_token_column_to_user_table', 1637384503);

-- --------------------------------------------------------

--
-- Table structure for table `offence_type`
--

CREATE TABLE `offence_type` (
  `id` int(11) NOT NULL,
  `name` varchar(256) DEFAULT NULL,
  `application_section` varchar(256) DEFAULT NULL,
  `offence_type` varchar(256) DEFAULT NULL,
  `offence_price` decimal(16,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `offence_type`
--

INSERT INTO `offence_type` (`id`, `name`, `application_section`, `offence_type`, `offence_price`, `created_at`, `updated_at`) VALUES
(1, 'Leaving vehicle in a dangerous position', '122 177 Motor Vehicle Act', 'Leaving vehicle in a dangerous position', 100.00, '2022-01-05 10:24:32', '2022-01-05 10:24:32'),
(2, 'Allowing another person to drive your vehicle who does not hold a license', '5 r/w 180 Motor Vehicle Act', 'TRAFFIC OFFENCES RELATED TO DOCUMENTS', 5000.00, '2022-01-05 10:27:39', '2022-01-05 10:28:03'),
(3, 'Driving by a minor (aged below 18)', '4 r/w 181 Motor Vehicle Act', 'TRAFFIC OFFENCES RELATED TO DRIVING', 500.00, '2022-01-05 10:34:00', '2022-01-05 10:34:00'),
(4, 'Driving without a car/bike insurance', '130 r/w 177 Motor Vehicle Act', 'TRAFFIC OFFENCES RELATED TO DOCUMENTS', 2000.00, '2022-01-05 10:35:53', '2022-01-05 10:35:53'),
(5, 'Disobeying a traffic police officer in uniform', '119 Motor Vehicle Act', 'TRAFFIC OFFENCES RELATED TO TRAFFIC POLICE', 100.00, '2022-01-05 10:38:01', '2022-01-05 10:38:01'),
(7, 'Overloading two-wheelers', 'test', 'other', 300.00, '2022-01-30 07:46:08', '2022-01-31 11:52:30'),
(16, 'Overloading Four-wheeler', 'Test', 'other', 100.00, '2022-02-02 09:48:46', '2022-02-03 08:20:51'),
(17, 'Overloading four wheeler', 'Test', 'other', 100.00, '2022-02-07 04:51:38', '2022-02-07 04:51:38'),
(18, 'Overloading two wheeler', '12$56', '12$#@&*', 100.00, '2022-02-07 05:05:13', '2022-02-07 05:07:45');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `url`) VALUES
(1, 'http://192.168.2.204:8080/e-challan-system/backend/web/RLVD%20Data%20file/');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `auth_key` varchar(32) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 10,
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  `verification_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `auth_key`, `password_hash`, `password_reset_token`, `email`, `status`, `created_at`, `updated_at`, `verification_token`) VALUES
(33, 'Police Control Room', 'TpzofkjP9rA1lzoZUQEfiTWJNypkIdfR', '$2y$13$nAohGGrDKz8tWTyck/cxQ.wgmfDTxWlz7zk.Ev8GvxRQa8mnffcqm', NULL, 'admin@vlaccess.com', 10, 1643362023, 1653650250, 'WuujPIuDqZeMe5gTKYYr0MVbuvIdO7tQ_1653650250'),
(34, 'Girish Sahu', 'Akc8tXbZhpvC8dW0BQ45ozCfp-aozdUe', '$2y$13$nAohGGrDKz8tWTyck/cxQ.wgmfDTxWlz7zk.Ev8GvxRQa8mnffcqm', NULL, 'girish.sahu@ajatus.co.in', 10, 1643362144, 1648296675, '7WT_WTGzBwh3bbx5StstKamu9BzVCYLJ_1648296675'),
(39, 'Ashirbad Mishra', '08bQ7xBZXEa_vyEAqiciA4owI0pJFjLm', '$2y$13$j6KuZc7Gv9SMbhpaqQUZRuXpemrIuWjrJ/OcBjs7pAxoNk4J2ty3G', NULL, 'a.mishra@vlaccess.com', 10, 1668772998, 1668772998, '93Ow7HRh3RNVUlxmn-iSrilGrq5vtgrm_1668772998'),
(40, 'Santosh Mohanty', 'eamDbzYgP0G33gOkTvKFRlb9_9PwgDvg', '$2y$13$qEb2BASV77sitbQIuf32feuHiAy2.6OVZ1Uq7bL7BG97rA0KpOovO', NULL, 'santoshmohanty428@gmail.com', 10, 1670918992, 1670918992, 'jCu19ltlZtOBDnikaQ2oyiBL-4MPpvFQ_1670918992'),
(45, 'RTO Keonjhar', 'A7SMr4EK9qvU8aXi5BILAdDLc0rAcaJv', '$2y$13$Pj.FXqvSEfNhxvze3IF8KOD5lanU44XiizMbqniJs6cn8UZ9dNYre', NULL, 'rto_keonjhar@yahoo.co.in', 10, 1701781161, 1701781161, '09ZvnD76wUUmDm0-PjoQeukNqPSUFa0M_1701781161');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(256) DEFAULT NULL,
  `middle_name` varchar(256) DEFAULT NULL,
  `last_name` varchar(256) DEFAULT NULL,
  `email` varchar(256) DEFAULT NULL,
  `contact_no` bigint(15) DEFAULT NULL,
  `designation` varchar(256) DEFAULT NULL,
  `photo` text DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `head_office` text DEFAULT NULL,
  `unique_id` varchar(256) DEFAULT NULL,
  `status` int(2) NOT NULL DEFAULT 0,
  `address` text DEFAULT NULL,
  `assigned_role` varchar(265) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`id`, `user_id`, `first_name`, `middle_name`, `last_name`, `email`, `contact_no`, `designation`, `photo`, `dob`, `head_office`, `unique_id`, `status`, `address`, `assigned_role`, `created_at`, `updated_at`) VALUES
(42, 33, 'Police Control', '', 'Room', 'admin@vlaccess.com', 9938156812, 'Administrator', NULL, '1990-06-27', 'Keonjhar Police', '89862', 1, NULL, 'Admin', '2022-01-28 09:27:03', '2022-05-27 11:17:30'),
(43, 34, 'Girish', '', 'Sahu', 'girish.sahu@ajatus.co.in', 9090156252, 'Administrator', NULL, '1989-02-22', 'Keonjhar Police', '6788', 1, NULL, 'Admin', '2022-01-28 09:29:03', '2022-03-26 12:11:15'),
(48, 39, 'Ashirbad', '', 'Mishra', 'a.mishra@vlaccess.com', 9040087552, 'VL Staff', NULL, '1990-07-18', 'Keonjhar Police', '142', 1, NULL, 'User', '2022-11-18 12:03:17', '2022-11-18 12:03:18'),
(49, 40, 'Santosh', '', 'Mohanty', 'santoshmohanty428@gmail.com', 9937384311, 'Electrician', NULL, '1999-01-02', 'Keonjhar Police', '190', 1, NULL, 'User', '2022-12-13 08:09:52', '2022-12-13 08:09:52'),
(54, 45, 'RTO', '', 'Keonjhar', 'rto_keonjhar@yahoo.co.in', 9040657121, 'User_RTO', NULL, '2023-12-05', 'Keonjhar Police', '12', 1, NULL, 'User', '2023-12-05 12:59:21', '2023-12-05 12:59:21');

-- --------------------------------------------------------

--
-- Table structure for table `violation_type`
--

CREATE TABLE `violation_type` (
  `vid` int(50) NOT NULL,
  `offence` varchar(255) NOT NULL,
  `offence_id` int(100) NOT NULL,
  `offence_price` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `violation_type`
--

INSERT INTO `violation_type` (`vid`, `offence`, `offence_id`, `offence_price`) VALUES
(1, '184(e) Driving against flow of traffic (Non Compoundable)', 6443, '1000'),
(2, '184(b) Violating Stop Sign (Non Compoundable)', 6440, '2000'),
(3, '183(1) Driving LMV with excess speed', 6436, '500'),
(4, '184(a) Jumping Red Light (Non Compoundable)', 6439, '5000'),
(5, 'No Helmet Detection', 6448, '1000'),
(6, 'Triple Riding', 6447, '1000'),
(7, '184(c)Using Mobile Phone While Driving', 6441, '5000'),
(8, 'With Helmet', 0, '1000'),
(9, 'pavilion rider without helmet', 1, '5000'),
(10, 'No Offence', 2, '5000');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auth_assignment`
--
ALTER TABLE `auth_assignment`
  ADD PRIMARY KEY (`item_name`,`user_id`),
  ADD KEY `idx-auth_assignment-user_id` (`user_id`);

--
-- Indexes for table `auth_item`
--
ALTER TABLE `auth_item`
  ADD PRIMARY KEY (`name`),
  ADD KEY `rule_name` (`rule_name`),
  ADD KEY `idx-auth_item-type` (`type`);

--
-- Indexes for table `auth_item_child`
--
ALTER TABLE `auth_item_child`
  ADD PRIMARY KEY (`parent`,`child`),
  ADD KEY `child` (`child`);

--
-- Indexes for table `challan_verification`
--
ALTER TABLE `challan_verification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `head_offices`
--
ALTER TABLE `head_offices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migration`
--
ALTER TABLE `migration`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `offence_type`
--
ALTER TABLE `offence_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `password_reset_token` (`password_reset_token`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `violation_type`
--
ALTER TABLE `violation_type`
  ADD PRIMARY KEY (`vid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `challan_verification`
--
ALTER TABLE `challan_verification`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `head_offices`
--
ALTER TABLE `head_offices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `offence_type`
--
ALTER TABLE `offence_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `violation_type`
--
ALTER TABLE `violation_type`
  MODIFY `vid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
