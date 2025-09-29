-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 03, 2025 at 08:53 AM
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
-- Database: `skillbee`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`) VALUES
(1, 'Daniyal Moosa', 'daniyalmoosa41@gmail.com', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `name`, `message`, `created_at`) VALUES
(2, 'Welcome', 'Welcome To Skillbee', '2025-07-11 10:06:57');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `user_phone` varchar(20) DEFAULT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `user_address` text DEFAULT NULL,
  `user_city` varchar(100) DEFAULT NULL,
  `user_nearby` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `payment_method` varchar(50) NOT NULL DEFAULT 'CAS',
  `payment_status` varchar(50) NOT NULL DEFAULT 'Not Paid',
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `worker_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_phone` varchar(20) NOT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `user_address` text DEFAULT NULL,
  `user_city` varchar(50) DEFAULT NULL,
  `user_nearby` varchar(100) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `order_status` varchar(20) NOT NULL DEFAULT 'In Progress',
  `worker_name` varchar(255) DEFAULT NULL,
  `worker_email` varchar(255) DEFAULT NULL,
  `worker_phone` varchar(50) DEFAULT NULL,
  `worker_charges` varchar(50) DEFAULT NULL,
  `worker_service` varchar(100) DEFAULT NULL,
  `worker_city` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `worker_id`, `user_name`, `user_phone`, `user_email`, `user_address`, `user_city`, `user_nearby`, `payment_status`, `payment_method`, `created_at`, `order_status`, `worker_name`, `worker_email`, `worker_phone`, `worker_charges`, `worker_service`, `worker_city`) VALUES
(5, 3, 275, 'Daniyal Moosa', '03256064099', 'daniyalmoosa41@gmail.com', 'karachi highway', 'Karachi', 'highway', 'Paid', 'CAS', '2025-07-11 13:55:19', 'Delivered', 'Over Fitz', 'info.overfitz@gmail.com', '03283376551', '5000', 'Plumber', 'Karachi'),
(6, 3, 275, 'Daniyal Moosa', '03256064099', 'daniyalmoosa41@gmail.com', 'karachi highway', 'Karachi', 'highway', 'Paid', 'CAS', '2025-07-12 05:02:35', 'Delivered', 'Over Fitz', 'info.overfitz@gmail.com', '03283376551', '5000', 'Plumber', 'Karachi'),
(7, 3, 276, 'Daniyal Moosa', '03256064099', 'daniyalmoosa41@gmail.com', 'karachi highway', 'Karachi', 'highway', 'Paid', 'CAS', '2025-07-14 16:16:11', 'Delivered', 'Areeba Imran', 'areebakhandaniofficial@gmail.com', '03123456789', '2000', 'Home Tutor', 'Karachi');

-- --------------------------------------------------------

--
-- Table structure for table `pending_workers`
--

CREATE TABLE `pending_workers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `service` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `cnic` varchar(30) DEFAULT NULL,
  `home_address` text DEFAULT NULL,
  `shop_address` text DEFAULT NULL,
  `house_phone` varchar(20) DEFAULT NULL,
  `charges` int(11) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `cnic_front` varchar(255) DEFAULT NULL,
  `cnic_back` varchar(255) DEFAULT NULL,
  `submitted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `review_text` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `worker_id`, `order_id`, `review_text`, `created_at`) VALUES
(1, 3, 275, 5, 'nice', '2025-07-11 22:35:21'),
(2, 3, 275, 6, 'nice service', '2025-07-11 22:37:24'),
(3, 3, 275, 6, 'nice', '2025-07-11 22:38:36'),
(4, 3, 276, 7, 'nice', '2025-07-14 09:16:29');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `image`, `created_at`) VALUES
(1, 'Plumber', 'plumber.png', '2025-07-10 14:31:48'),
(2, 'Electrician', 'electrician.png', '2025-07-10 14:31:48'),
(3, 'Carpenter', 'carpenter.png', '2025-07-10 14:31:48'),
(4, 'Mobile Repair', 'mobile.png', '2025-07-10 14:31:48'),
(5, 'Cleaning', 'cleaning.png', '2025-07-10 14:31:48'),
(6, 'PC Repair', 'pc.png', '2025-07-10 14:31:48'),
(7, 'AC Technician', 'ac.png', '2025-07-10 14:31:48'),
(8, 'Painter', 'painter.png', '2025-07-10 14:31:48'),
(9, 'Generator Mechanic', 'generator.png', '2025-07-10 14:31:48'),
(10, 'Water Motor Mechanic', 'electric-motor.png', '2025-07-10 14:31:48'),
(11, 'Security Guard', 'guard.png', '2025-07-10 14:31:48'),
(12, 'Home Tutor', 'tutoring.png', '2025-07-10 14:31:48');

-- --------------------------------------------------------

--
-- Table structure for table `support_messages`
--

CREATE TABLE `support_messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `support_messages`
--

INSERT INTO `support_messages` (`id`, `user_id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 3, 'Daniyal here', 'daniyalmoosa@gmail.com', 'hello i have no issues', '2025-07-12 04:43:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `created_at`) VALUES
(1, 'Daniyal Moosa', 'daniyalmoosa42@gmail.com', '03256064099', '$2y$10$SdpS.Cck7B/o1wOwIdVLOurNQhdSXJ7koGI4nguIQIu5O71KwwdFG', '2025-07-09 11:22:14'),
(2, 'Areeba Imran', 'areebaimran@gmail.com', '03256819726', '$2y$10$cjZFCzlK.C7KB757bvd6UOGnBNqIrZ.0J/zG57jIrputTi7Bft0Hq', '2025-07-09 11:26:58'),
(3, 'Daniyal here', 'daniyalmoosa@gmail.com', '03256064099', '$2y$10$631jx1R3W162Yl/O52JSXO/9UmuX5WLN6bZnL3iNSYQeNLsi4aCym', '2025-07-10 13:26:49');

-- --------------------------------------------------------

--
-- Table structure for table `workers`
--

CREATE TABLE `workers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(13) NOT NULL,
  `whatsapp` varchar(13) NOT NULL,
  `service` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `cnic` varchar(20) NOT NULL,
  `home_address` text NOT NULL,
  `shop_address` text DEFAULT NULL,
  `house_phone` varchar(13) DEFAULT NULL,
  `charges` int(11) NOT NULL,
  `profile_picture` varchar(255) NOT NULL,
  `cnic_front` varchar(255) NOT NULL,
  `cnic_back` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `submitted_at` datetime DEFAULT current_timestamp(),
  `approved_at` datetime DEFAULT current_timestamp(),
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workers`
--

INSERT INTO `workers` (`id`, `name`, `email`, `phone`, `whatsapp`, `service`, `city`, `cnic`, `home_address`, `shop_address`, `house_phone`, `charges`, `profile_picture`, `cnic_front`, `cnic_back`, `status`, `created_at`, `submitted_at`, `approved_at`, `password`) VALUES
(3, 'Usman Raza ', 'usman.raza78@example.com', '03081237654', '03081237654', 'Electrician', 'Multan', '3630209876543', 'House 45, Gulgasht Colony, Multan', 'Electric Market, Bosan Road, Multan', '03081237654', 1500, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 14:27:35', '2025-07-10 07:27:10', '2025-07-10 07:27:35', ''),
(4, 'Imran Bashir', 'imranb92@example.com', '03361239874', '03361239874', 'Electrician', 'Karachi', '3740523456789', 'Gulshan e Iqbal', 'N/A', '03361239874', 2000, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 14:27:42', '2025-07-10 07:25:13', '2025-07-10 07:27:42', ''),
(5, 'Saeed Mughal', 'saeedsmughal12@example.com', '03441238765', '03441238765', 'Plumber', 'Faisalabad', '3310198823456', 'Near Clock Tower, Faisalabad', 'N/A', '03441238765', 800, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 14:27:47', '2025-07-10 07:24:03', '2025-07-10 07:27:47', ''),
(6, 'Farhan Ali', 'farhanali90@example.com', '03031239876', '03031239876', 'Plumber', 'Islamabad', '6110198347529', 'Street 12, G-10/3, Islamabad', 'Shop 7, Mobile Market, Blue Area', '03031239876', 1200, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 14:27:51', '2025-07-10 07:22:40', '2025-07-10 07:27:51', ''),
(7, 'Bilal Ahmed', 'bilalahmed55@example.com', '03121234567', '03121234567', 'Plumber', 'Lahore', '3520223344556', 'Street 10, Model Town, Lahore', 'Shop 3, Electric Plaza, Lahore', '03121234567', 1000, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 14:27:56', '2025-07-10 07:21:24', '2025-07-10 07:27:56', ''),
(8, 'Ahmed Khan ', 'ahmedkhan23@example.com', '03011234567', '03011234567', 'Plumber', 'Karachi', '4210198765432', 'House 23, Block D, North Nazimabad, Karachi', 'Shop Address: Shop 5, Water Pipe Market, Karachi', '02134567890', 1500, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 14:28:00', '2025-07-10 07:19:24', '2025-07-10 07:28:00', ''),
(10, 'Adnan Qureshi', 'adnanq123@example.com', '03011230001', '03011230001', 'Plumber', 'Lahore', '3520111222333', 'Street 5, Johar Town, Lahore', 'Shop 12, Pipe Market, Lahore', '0421112233', 1000, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(11, 'Zeeshan Ali', 'zeeshan.ali@example.com', '03123450002', '03123450002', 'Plumber', 'Karachi', '4210111122223', 'House 10, Gulistan-e-Johar, Karachi', 'Shop 4, Pipe Zone, Karachi', '02132221123', 1300, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(12, 'Noman Shah', 'noman.shah@example.com', '03214560003', '03214560003', 'Plumber', 'Rawalpindi', '3740611123456', 'House 25, Satellite Town, Rawalpindi', 'Shop 8, Pipe World, Rawalpindi', '05133445566', 1100, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(13, 'Asad Khan', 'asad.khan@example.com', '03004560004', '03004560004', 'Plumber', 'Faisalabad', '3310156743890', 'Street 3, Millat Town, Faisalabad', 'Shop 11, Water Pipe Hub', '0417890123', 1200, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(14, 'Junaid Iqbal', 'junaid.iqbal@example.com', '03441110005', '03441110005', 'Plumber', 'Multan', '3630211223344', 'Street 7, Gulgasht Colony, Multan', 'Shop 5, Pipe Center, Bosan Rd', '06122334455', 900, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(15, 'Irfan Lodhi', 'irfan.lodhi@example.com', '03121100006', '03121100006', 'Plumber', 'Lahore', '3520112299887', 'House 12, DHA Phase 5, Lahore', 'Shop 6, Water Works, Lahore', '0423211122', 1400, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(16, 'Ali Raza', 'aliraza@example.com', '03002223337', '03002223337', 'Plumber', 'Karachi', '4210191234567', 'House 32, PECHS, Karachi', 'Shop 17, Line Market', '02133445522', 1600, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(17, 'Kamran Tariq', 'kamran.tariq@example.com', '03334445566', '03334445566', 'Plumber', 'Islamabad', '6110123456789', 'House 45, G-9/4, Islamabad', 'Shop 13, Pipe Plaza', '05111223344', 1250, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(18, 'Tahir Mehmood', 'tahir.mehmood@example.com', '03441122334', '03441122334', 'Plumber', 'Faisalabad', '3310123456789', 'House 6, Peoples Colony, Faisalabad', 'Shop 18, Pipe Street', '04199887766', 1000, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(19, 'Wasim Akram', 'wasim.akram@example.com', '03132224455', '03132224455', 'Plumber', 'Multan', '3630212345678', 'Street 9, Model Town, Multan', 'Shop 9, Pipe Stop', '06123456789', 950, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(20, 'Faizan Haider', 'faizan.haider@example.com', '03012223330', '03012223330', 'Plumber', 'Karachi', '4210188888888', 'Block A, Nazimabad', 'Shop 2, Pipe Market', '02188992233', 1100, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(21, 'Ahsan Javed', 'ahsan.javed@example.com', '03219998877', '03219998877', 'Plumber', 'Rawalpindi', '3740534567891', 'Street 20, Saddar', 'Shop 15, Pipe Fix Center', '05133221144', 1050, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(22, 'Owais Khan', 'owais.khan@example.com', '03034445511', '03034445511', 'Plumber', 'Islamabad', '6110156789123', 'Street 16, F-10', 'Shop 6, Fix Point', '05199988877', 1350, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(23, 'Sameer Malik', 'sameer.malik@example.com', '03008887766', '03008887766', 'Plumber', 'Lahore', '3520212345678', 'Street 3, Ichra', 'Shop 10, Water World', '0429997766', 1250, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(24, 'Hassan Rafiq', 'hassan.rafiq@example.com', '03335556677', '03335556677', 'Plumber', 'Karachi', '4210123459999', 'Block 6, FB Area', 'Shop 1, Pipe Works', '0219992211', 1450, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:44:17', '2025-07-10 10:44:17', '2025-07-10 10:44:17', ''),
(65, 'Ali Raza', 'ali.raza.elec1@example.com', '03110010001', '03110010001', 'Electrician', 'Lahore', '3520111234567', 'Street 21, Johar Town, Lahore', 'Shop 1, Electric Market, Johar Town', '04212345678', 1800, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:47:52', '2025-07-10 10:47:52', '2025-07-10 10:47:52', ''),
(66, 'Shoaib Ahmed', 'shoaib.elec2@example.com', '03110010002', '03110010002', 'Electrician', 'Karachi', '4210112345678', 'House 12, FB Area, Karachi', 'Shop 2, Light Market, Saddar', '02133445566', 2000, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:47:52', '2025-07-10 10:47:52', '2025-07-10 10:47:52', ''),
(67, 'Kamran Ali', 'kamran.elec3@example.com', '03110010003', '03110010003', 'Electrician', 'Rawalpindi', '3740512345671', 'Street 10, Satellite Town', 'Shop 3, Power Plaza', '05144556677', 1500, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:47:52', '2025-07-10 10:47:52', '2025-07-10 10:47:52', ''),
(68, 'Zeeshan Rafiq', 'zeeshan.elec4@example.com', '03110010004', '03110010004', 'Electrician', 'Faisalabad', '3310112345672', 'House 8, Jinnah Colony', 'Shop 4, Electric Market', '04155667788', 1600, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:47:52', '2025-07-10 10:47:52', '2025-07-10 10:47:52', ''),
(69, 'Javed Malik', 'javed.elec5@example.com', '03110010005', '03110010005', 'Electrician', 'Multan', '3630212345673', 'House 78, New Multan', 'Shop 5, Circuit Market', '06144553322', 1700, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:47:52', '2025-07-10 10:47:52', '2025-07-10 10:47:52', ''),
(70, 'Tariq Shah', 'tariq.elec6@example.com', '03110010006', '03110010006', 'Electrician', 'Islamabad', '6110112345674', 'Street 3, G-9/2', 'Shop 6, Tech Plaza', '05177889900', 2200, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:47:52', '2025-07-10 10:47:52', '2025-07-10 10:47:52', ''),
(71, 'Fahad Noor', 'fahad.elec7@example.com', '03110010007', '03110010007', 'Electrician', 'Quetta', '5440112345675', 'Sariab Road, Quetta', 'Shop 7, Electric Plaza', '0811234567', 1900, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:47:52', '2025-07-10 10:47:52', '2025-07-10 10:47:52', ''),
(72, 'Noman Aslam', 'noman.elec8@example.com', '03110010008', '03110010008', 'Electrician', 'Peshawar', '1730112345676', 'House 14, Hayatabad', 'Shop 8, Electric Hub', '0913344552', 1850, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:47:52', '2025-07-10 10:47:52', '2025-07-10 10:47:52', ''),
(73, 'Waqar Hussain', 'waqar.elec9@example.com', '03110010009', '03110010009', 'Electrician', 'Sialkot', '3410112345677', 'Street 9, Model Town', 'Shop 9, Power Supply Center', '05233445566', 1400, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:47:52', '2025-07-10 10:47:52', '2025-07-10 10:47:52', ''),
(74, 'Asif Mehmood', 'asif.elec10@example.com', '03110010010', '03110010010', 'Electrician', 'Bahawalpur', '3120112345678', 'House 5, Model City', 'Shop 10, Electric World', '06233445677', 1750, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:47:52', '2025-07-10 10:47:52', '2025-07-10 10:47:52', ''),
(75, 'Ahsan Qureshi', 'ahsanq@example.com', '03011231001', '03011231001', 'Carpenter', 'Lahore', '3520123411111', 'Street 1, Lahore', 'Workshop 1, Lahore', '04234567891', 1800, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(76, 'Hassan Tariq', 'hassan.t@example.com', '03011231002', '03011231002', 'Carpenter', 'Karachi', '4210111111222', 'Block A, North Nazimabad', 'Shop 2, Furniture Market', '02134567891', 2000, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(77, 'Kamran Mehmood', 'kamranm@example.com', '03011231003', '03011231003', 'Carpenter', 'Faisalabad', '3310123456789', 'Clock Tower Road', 'Shop 3, Wood Market', '04134567891', 1700, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(78, 'Rizwan Butt', 'rizwanb@example.com', '03011231004', '03011231004', 'Carpenter', 'Multan', '3630123456789', 'Gulgasht Colony', 'Workshop 4, Timber Yard', '06134567891', 1600, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(79, 'Junaid Khan', 'junaidk@example.com', '03011231005', '03011231005', 'Carpenter', 'Islamabad', '6110123456789', 'G-9/2, Islamabad', 'Shop 5, I-9 Market', '05134567891', 1900, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(80, 'Asif Raza', 'asifr@example.com', '03011231006', '03011231006', 'Carpenter', 'Rawalpindi', '3740123456789', 'Saddar, Rawalpindi', 'Workshop 6, Raja Bazaar', '05134567892', 1850, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(81, 'Yasir Nadeem', 'yasirn@example.com', '03011231007', '03011231007', 'Carpenter', 'Peshawar', '1730123456789', 'University Road', 'Shop 7, Timber Market', '09134567891', 1500, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(82, 'Sajjad Hussain', 'sajjadh@example.com', '03011231008', '03011231008', 'Carpenter', 'Quetta', '5440123456789', 'Jinnah Road, Quetta', 'Workshop 8, Furniture Lane', '08134567891', 1400, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(83, 'Fahad Ahmed', 'fahada@example.com', '03011231009', '03011231009', 'Carpenter', 'Sialkot', '3450123456789', 'Cantt Area, Sialkot', 'Workshop 9, Wood Plaza', '05234567891', 1700, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(84, 'Ali Nawaz', 'alinawaz@example.com', '03011231010', '03011231010', 'Carpenter', 'Hyderabad', '4120123456789', 'Qasimabad', 'Shop 10, Timber Market', '02234567891', 1600, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(85, 'Adeel Javed', 'adeelj@example.com', '03011231011', '03011231011', 'Carpenter', 'Larkana', '5140123456789', 'Station Road', 'Workshop 11, Timber Depot', '07434567891', 1550, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(86, 'Salman Haider', 'salmanha@example.com', '03011231012', '03011231012', 'Carpenter', 'Gujranwala', '4310123456789', 'Model Town', 'Workshop 12, Market Area', '05534567891', 1700, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(87, 'Umar Farooq', 'umarf@example.com', '03011231013', '03011231013', 'Carpenter', 'Bahawalpur', '3110123456789', 'Circular Road', 'Shop 13, Timber Point', '06234567891', 1450, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(88, 'Tariq Mehmood', 'tariqm@example.com', '03011231014', '03011231014', 'Carpenter', 'Sargodha', '3210123456789', 'Block C, Sargodha', 'Workshop 14, Market Center', '04834567891', 1600, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(89, 'Faisal Khan', 'faisalk@example.com', '03011231015', '03011231015', 'Carpenter', 'Abbottabad', '1320123456789', 'Main Bazaar', 'Workshop 15, Wood Street', '09923456789', 1500, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(90, 'Muneeb Shah', 'muneebs@example.com', '03011231016', '03011231016', 'Carpenter', 'Mirpur', '6530123456789', 'Sector D-3', 'Workshop 16, Furniture Zone', '05827456789', 1750, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(91, 'Zain ul Abideen', 'zainab@example.com', '03011231017', '03011231017', 'Carpenter', 'Muzaffarabad', '6440123456789', 'Upper Plate', 'Workshop 17, City Market', '05822456789', 1600, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(92, 'Rehan Ali', 'rehanali@example.com', '03011231018', '03011231018', 'Carpenter', 'Dera Ghazi Khan', '3820123456789', 'Chowk Qureshi', 'Workshop 18, Market Road', '06434567891', 1400, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(93, 'Kashif Mirza', 'kashifm@example.com', '03011231019', '03011231019', 'Carpenter', 'Okara', '3710123456789', 'Main Street, Okara', 'Workshop 19, Timber House', '04434567891', 1500, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(94, 'Basit Rehman', 'basitr@example.com', '03011231020', '03011231020', 'Carpenter', 'Rahim Yar Khan', '3230123456789', 'Khanpur Road', 'Workshop 20, Wood Market', '06834567891', 1650, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:49:41', '2025-07-10 10:49:41', '2025-07-10 10:49:41', ''),
(95, 'Bilal Sheikh', 'bilals@example.com', '03011232001', '03011232001', 'Mobile Repair', 'Karachi', '4210111122223', 'Gulshan-e-Iqbal', 'Shop 101, Mobile Market', '02134567101', 700, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(96, 'Danish Raza', 'danishr@example.com', '03011232002', '03011232002', 'Mobile Repair', 'Lahore', '3520123456711', 'Model Town', 'Shop 102, Hafeez Center', '04234567102', 800, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(97, 'Ubaid Ali', 'ubaida@example.com', '03011232003', '03011232003', 'Mobile Repair', 'Faisalabad', '3310111222334', 'D Ground', 'Shop 103, Mobile Hub', '04134567103', 750, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(98, 'Talha Ahmed', 'talhaa@example.com', '03011232004', '03011232004', 'Mobile Repair', 'Islamabad', '6110111122224', 'F-10', 'Shop 104, Centaurus Mall', '05134567104', 900, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(99, 'Sameer Qureshi', 'sameerq@example.com', '03011232005', '03011232005', 'Mobile Repair', 'Multan', '3630123444455', 'Nishtar Road', 'Shop 105, Mobile Plaza', '06134567105', 650, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(100, 'Noman Iqbal', 'nomani@example.com', '03011232006', '03011232006', 'Mobile Repair', 'Peshawar', '1730111133336', 'Saddar Bazar', 'Shop 106, Tech Town', '09134567106', 780, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(101, 'Zeeshan Farid', 'zeeshanf@example.com', '03011232007', '03011232007', 'Mobile Repair', 'Rawalpindi', '3740111122227', 'Commercial Market', 'Shop 107, Repair Zone', '05134567107', 850, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(102, 'Adil Malik', 'adilm@example.com', '03011232008', '03011232008', 'Mobile Repair', 'Quetta', '5440111122228', 'Liaquat Bazaar', 'Shop 108, Fix Center', '08134567108', 700, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(103, 'Awais Rehman', 'awaisr@example.com', '03011232009', '03011232009', 'Mobile Repair', 'Sialkot', '3450111122229', 'Cantt Area', 'Shop 109, Repair Bazar', '05234567109', 740, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(104, 'Hamza Yousuf', 'hamzay@example.com', '03011232010', '03011232010', 'Mobile Repair', 'Hyderabad', '4120111122230', 'Qasimabad', 'Shop 110, Mobile Tech', '02234567110', 790, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(105, 'Yasir Shah', 'yasirs@example.com', '03011232011', '03011232011', 'Mobile Repair', 'Bahawalpur', '3110111122231', 'Circular Road', 'Shop 111, Repair Tech', '06234567111', 800, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(106, 'Shahzaib Ali', 'shahzaiba@example.com', '03011232012', '03011232012', 'Mobile Repair', 'Gujranwala', '4310111122232', 'Satellite Town', 'Shop 112, FixMobile', '05534567112', 780, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(107, 'Usama Khan', 'usamak@example.com', '03011232013', '03011232013', 'Mobile Repair', 'Abbottabad', '1320111122233', 'Main Road', 'Shop 113, Mobile Max', '09923456711', 720, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(108, 'Rehan Iqbal', 'rehan@example.com', '03011232014', '03011232014', 'Mobile Repair', 'Sargodha', '3210111122234', 'Block B', 'Shop 114, QuickFix', '04834567114', 690, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(109, 'Moiz Abbasi', 'moiza@example.com', '03011232015', '03011232015', 'Mobile Repair', 'Mirpur', '6530111122235', 'Sector F', 'Shop 115, SmartFix', '05827456789', 880, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(110, 'Waleed Khan', 'waleedk@example.com', '03011232016', '03011232016', 'Mobile Repair', 'Kohat', '1420111122236', 'Main Chowk', 'Shop 116, Mobile Mate', '09223456716', 800, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(111, 'Faraz Mir', 'farazm@example.com', '03011232017', '03011232017', 'Mobile Repair', 'DG Khan', '2230111122237', 'City Center', 'Shop 117, CellTech', '06423456717', 670, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(112, 'Taha Siddiqui', 'tahas@example.com', '03011232018', '03011232018', 'Mobile Repair', 'Okara', '3520911122238', 'College Road', 'Shop 118, iFix Hub', '04423456718', 710, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(113, 'Sarmad Jamil', 'sarmadj@example.com', '03011232019', '03011232019', 'Mobile Repair', 'Sheikhupura', '3450911122239', 'Railway Road', 'Shop 119, Tech Spot', '05623456719', 690, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(114, 'Murtaza Shah', 'murtazas@example.com', '03011232020', '03011232020', 'Mobile Repair', 'Jhelum', '3720111122240', 'GT Road', 'Shop 120, RepairX', '05443456720', 830, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:51:20', '2025-07-10 10:51:20', '2025-07-10 10:51:20', ''),
(115, 'Faizan Ali', 'faizan.clean@example.com', '03011233001', '03011233001', 'Cleaning', 'Karachi', '4210111133445', 'Nazimabad', 'House #1, Street 5', '02134667101', 500, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(116, 'Waqas Jamil', 'waqas.clean@example.com', '03011233002', '03011233002', 'Cleaning', 'Lahore', '3520112233446', 'Township', 'House #10, Block B', '04234667102', 600, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(117, 'Imran Tariq', 'imran.clean@example.com', '03011233003', '03011233003', 'Cleaning', 'Faisalabad', '3310122233447', 'Peoples Colony', 'Street 2, House 12', '04134667103', 550, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(118, 'Asad Mehmood', 'asad.clean@example.com', '03011233004', '03011233004', 'Cleaning', 'Islamabad', '6110133344558', 'G-10', 'House 34', '05134667104', 700, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(119, 'Yasir Nadeem', 'yasir.clean@example.com', '03011233005', '03011233005', 'Cleaning', 'Multan', '3630144455669', 'Boson Road', 'Street 8, House 9', '06134667105', 580, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(120, 'Rizwan Khan', 'rizwan.clean@example.com', '03011233006', '03011233006', 'Cleaning', 'Peshawar', '1730155566770', 'University Town', 'House 76, Lane 4', '09134667106', 620, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(121, 'Adeel Qureshi', 'adeel.clean@example.com', '03011233007', '03011233007', 'Cleaning', 'Rawalpindi', '3740166677881', 'Committee Chowk', 'Flat #4', '05134667107', 590, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(122, 'Tariq Saeed', 'tariq.clean@example.com', '03011233008', '03011233008', 'Cleaning', 'Quetta', '5440177788992', 'Jinnah Town', 'House 22', '08134667108', 530, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(123, 'Umer Farooq', 'umer.clean@example.com', '03011233009', '03011233009', 'Cleaning', 'Sialkot', '3450188899003', 'Cantt', 'House 31', '05234667109', 610, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(124, 'Fahad Rauf', 'fahad.clean@example.com', '03011233010', '03011233010', 'Cleaning', 'Hyderabad', '4120199900114', 'Qasimabad', 'Street 9', '02234667110', 560, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(125, 'Hassan Malik', 'hassan.clean@example.com', '03011233011', '03011233011', 'Cleaning', 'Bahawalpur', '3110211222335', 'Model Town A', 'House 66', '06234667111', 580, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(126, 'Kashif Anwar', 'kashif.clean@example.com', '03011233012', '03011233012', 'Cleaning', 'Gujranwala', '4310222333446', 'Satellite Town', 'Flat 8B', '05534667112', 630, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(127, 'Kamran Azam', 'kamran.clean@example.com', '03011233013', '03011233013', 'Cleaning', 'Abbottabad', '1320233444557', 'Main Bazar', 'House 45', '09923466713', 570, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(128, 'Zubair Ahmed', 'zubair.clean@example.com', '03011233014', '03011233014', 'Cleaning', 'Sargodha', '3210244555668', 'Block D', 'House 78', '04834667114', 540, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(129, 'Shayan Iqbal', 'shayan.clean@example.com', '03011233015', '03011233015', 'Cleaning', 'Mirpur', '6530255666779', 'Sector D', 'House 22', '05827456715', 520, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(130, 'Waseem Shah', 'waseem.clean@example.com', '03011233016', '03011233016', 'Cleaning', 'Kohat', '1420266777880', 'Bara Gate', 'House 11', '09223466716', 640, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(131, 'Nasir Mahmood', 'nasir.clean@example.com', '03011233017', '03011233017', 'Cleaning', 'DG Khan', '2230277888991', 'Near Ghanta Ghar', 'House 9', '06423466717', 590, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(132, 'Shaheer Ali', 'shaheer.clean@example.com', '03011233018', '03011233018', 'Cleaning', 'Sukkur', '5120288999002', 'New City', 'House 4', '07123466718', 550, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(133, 'Umair Bashir', 'umair.clean@example.com', '03011233019', '03011233019', 'Cleaning', 'Mardan', '1540299000113', 'Bank Road', 'House 15', '09323466719', 600, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(134, 'Junaid Rafiq', 'junaid.clean@example.com', '03011233020', '03011233020', 'Cleaning', 'Okara', '3120311222334', 'Civil Lines', 'House 67', '04423466720', 580, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:52:45', '2025-07-10 10:52:45', '2025-07-10 10:52:45', ''),
(135, 'Zain Siddiqui', 'zain.pcrepair@example.com', '03011234001', '03011234001', 'PC Repair', 'Karachi', '4210311133445', 'Gulshan-e-Iqbal', 'Shop #12, Block 7', '02134667121', 800, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(136, 'Faisal Bhatti', 'faisal.pcrepair@example.com', '03011234002', '03011234002', 'PC Repair', 'Lahore', '3520312233446', 'Model Town', 'Computer Market, Shop #8', '04234667122', 750, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(137, 'Talha Rafique', 'talha.pcrepair@example.com', '03011234003', '03011234003', 'PC Repair', 'Faisalabad', '3310322233447', 'Jinnah Colony', 'Shop 17', '04134667123', 700, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(138, 'Noman Arshad', 'noman.pcrepair@example.com', '03011234004', '03011234004', 'PC Repair', 'Rawalpindi', '3740366677881', 'Commercial Market', 'Office 22', '05134667124', 850, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(139, 'Hamza Malik', 'hamza.pcrepair@example.com', '03011234005', '03011234005', 'PC Repair', 'Multan', '3630374455669', 'Cantt', 'Shop #3', '06134667125', 770, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(140, 'Usama Khan', 'usama.pcrepair@example.com', '03011234006', '03011234006', 'PC Repair', 'Peshawar', '1730385566770', 'Hayatabad', 'Computer Plaza', '09134667126', 900, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(141, 'Owais Ahmed', 'owais.pcrepair@example.com', '03011234007', '03011234007', 'PC Repair', 'Islamabad', '6110393344558', 'G-11 Markaz', 'Shop 19', '05134667127', 950, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(142, 'Amir Qazi', 'amir.pcrepair@example.com', '03011234008', '03011234008', 'PC Repair', 'Hyderabad', '4120419900114', 'Saddar', 'Shop #15', '02234667128', 690, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(143, 'Shahbaz Aslam', 'shahbaz.pcrepair@example.com', '03011234009', '03011234009', 'PC Repair', 'Gujranwala', '4310422333446', 'Satellite Town', 'Shop #5', '05534667129', 820, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(144, 'Zeeshan Rauf', 'zeeshan.pcrepair@example.com', '03011234010', '03011234010', 'PC Repair', 'Sialkot', '3450438899003', 'Iqbal Town', 'Computer Street', '05234667130', 740, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(145, 'Naveed Iqbal', 'naveed.pcrepair@example.com', '03011234011', '03011234011', 'PC Repair', 'Bahawalpur', '3110441222335', 'Computer Bazar', 'Shop 2A', '06234667131', 760, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(146, 'Imtiaz Ali', 'imtiaz.pcrepair@example.com', '03011234012', '03011234012', 'PC Repair', 'Abbottabad', '1320453444557', 'Main Bazar', 'Shop 33', '09923466732', 880, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(147, 'Abdullah Riaz', 'abdullah.pcrepair@example.com', '03011234013', '03011234013', 'PC Repair', 'Quetta', '5440467788992', 'Jinnah Road', 'PC Center', '08134667133', 710, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(148, 'Junaid Haroon', 'junaid.pcrepair@example.com', '03011234014', '03011234014', 'PC Repair', 'DG Khan', '2230477888991', 'Main Market', 'Tech Zone', '06423466734', 830, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(149, 'Taha Azeem', 'taha.pcrepair@example.com', '03011234015', '03011234015', 'PC Repair', 'Mirpur', '6530485666779', 'Tech Colony', 'IT Plaza', '05827456735', 680, '1752157443_8b167af653c2399dd93b952a48740620.jpg', '1752157443_pak-cniccard_4312345678912_front_6206.jpg', '1752157443_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(150, 'Rameez Shahid', 'rameez.pcrepair@example.com', '03011234016', '03011234016', 'PC Repair', 'Kohat', '1420496777880', 'Tech Center', 'Basement 1', '09223466736', 850, '1752157360_8b167af653c2399dd93b952a48740620.jpg', '1752157360_pak-cniccard_4312345678912_front_6206.jpg', '1752157360_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(151, 'Shafiq Ahmed', 'shafiq.pcrepair@example.com', '03011234017', '03011234017', 'PC Repair', 'Sargodha', '3210504555668', 'Old Bazar', 'Computer Mall', '04834667137', 780, '1752157284_8b167af653c2399dd93b952a48740620.jpg', '1752157284_pak-cniccard_4312345678912_front_6206.jpg', '1752157284_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(152, 'Aziz Ullah', 'aziz.pcrepair@example.com', '03011234018', '03011234018', 'PC Repair', 'Okara', '4320517888992', 'Mall Road', 'NetCom Shop', '04434667138', 720, '1752157164_8b167af653c2399dd93b952a48740620.jpg', '1752157164_pak-cniccard_4312345678912_front_6206.jpg', '1752157164_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(153, 'Adil Bashir', 'adil.pcrepair@example.com', '03011234019', '03011234019', 'PC Repair', 'Mardan', '2140527788993', 'Shamsi Road', 'Shop 1', '09323466739', 810, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(154, 'Haroon Yousaf', 'haroon.pcrepair@example.com', '03011234020', '03011234020', 'PC Repair', 'Sahiwal', '3120538899004', 'Center Point', 'Floor #2', '04034667140', 870, '1752157513_8b167af653c2399dd93b952a48740620.jpg', '1752157513_pak-cniccard_4312345678912_front_6206.jpg', '1752157513_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:54:12', '2025-07-10 10:54:12', '2025-07-10 10:54:12', ''),
(155, 'Asad Rehman', 'asad.ac@example.com', '03011334001', '03011334001', 'AC Technician', 'Karachi', '4210511133445', 'Nazimabad', 'Shop 2, Block A', '02134567101', 1200, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(156, 'Babar Qureshi', 'babar.ac@example.com', '03011334002', '03011334002', 'AC Technician', 'Lahore', '3520512233446', 'Shalimar Town', 'Shop 9, Cooling Market', '04234567102', 1000, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(157, 'Sajid Mehmood', 'sajid.ac@example.com', '03011334003', '03011334003', 'AC Technician', 'Islamabad', '6110533344558', 'G-9/4', 'Cooling Experts Shop', '05134567103', 1100, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(158, 'Arif Khan', 'arif.ac@example.com', '03011334004', '03011334004', 'AC Technician', 'Peshawar', '1730585566770', 'University Town', 'Tech Plaza Room 3', '09134567104', 1300, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(159, 'Faraz Malik', 'faraz.ac@example.com', '03011334005', '03011334005', 'AC Technician', 'Faisalabad', '3310542233447', 'Peoples Colony', 'Chiller Shop #8', '04134567105', 950, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', '');
INSERT INTO `workers` (`id`, `name`, `email`, `phone`, `whatsapp`, `service`, `city`, `cnic`, `home_address`, `shop_address`, `house_phone`, `charges`, `profile_picture`, `cnic_front`, `cnic_back`, `status`, `created_at`, `submitted_at`, `approved_at`, `password`) VALUES
(160, 'Imran Akhtar', 'imran.ac@example.com', '03011334006', '03011334006', 'AC Technician', 'Rawalpindi', '3740566677881', 'Saddar', 'Room #12, Cooling Center', '05134567106', 1150, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(161, 'Umair Iqbal', 'umair.ac@example.com', '03011334007', '03011334007', 'AC Technician', 'Hyderabad', '4120619900114', 'Latifabad', 'AC Market, Block C', '02234567107', 980, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(162, 'Kamran Javed', 'kamran.ac@example.com', '03011334008', '03011334008', 'AC Technician', 'Multan', '3630674455669', 'Nawan Shehr', 'Cooling House Shop 1', '06134567108', 1020, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(163, 'Salman Tariq', 'salman.ac@example.com', '03011334009', '03011334009', 'AC Technician', 'Gujranwala', '4310622333446', 'City Center', 'AC Cooling Mall', '05534567109', 990, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(164, 'Ali Shafqat', 'ali.ac@example.com', '03011334010', '03011334010', 'AC Technician', 'Sialkot', '3450638899003', 'Cantt Area', 'Cool Services Shop', '05234567110', 1050, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(165, 'Rehan Abbas', 'rehan.ac@example.com', '03011334011', '03011334011', 'AC Technician', 'Bahawalpur', '3110641222335', 'Chowk Fawara', 'Cold Air Shop', '06234567111', 970, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(166, 'Faizan Rafiq', 'faizan.ac@example.com', '03011334012', '03011334012', 'AC Technician', 'Abbottabad', '1320653444557', 'Main Bazar', 'Freeze Cooling', '09923456712', 1080, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(167, 'Zeeshan Gul', 'zeeshan.ac@example.com', '03011334013', '03011334013', 'AC Technician', 'Quetta', '5440667788992', 'Jinnah Road', 'AC Fix Center', '08134567113', 1000, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(168, 'Kashif Nadeem', 'kashif.ac@example.com', '03011334014', '03011334014', 'AC Technician', 'DG Khan', '2230677888991', 'Main Market', 'Cool Comfort', '06434567114', 990, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(169, 'Rashid Iqbal', 'rashid.ac@example.com', '03011334015', '03011334015', 'AC Technician', 'Mirpur', '6530685666779', 'City Plaza', 'AC Care Shop', '05827456715', 930, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(170, 'Haroon Asif', 'haroon.ac@example.com', '03011334016', '03011334016', 'AC Technician', 'Kohat', '1420696777880', 'Cooling Town', 'Chiller Fixers', '09223456716', 1040, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(171, 'Jibran Shah', 'jibran.ac@example.com', '03011334017', '03011334017', 'AC Technician', 'Sargodha', '3210704555668', 'Tech Lane', 'Freezer Lab', '04834567117', 1150, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(172, 'Nadeem Haider', 'nadeem.ac@example.com', '03011334018', '03011334018', 'AC Technician', 'Okara', '3820712333441', 'AC Street', 'CoolFix Zone', '04434567118', 890, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(173, 'Rizwan Arif', 'rizwan.ac@example.com', '03011334019', '03011334019', 'AC Technician', 'Rahim Yar Khan', '3120723445568', 'Model Town B', 'Cooling Experts', '06834567119', 950, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(174, 'Adeel Mansoor', 'adeel.ac@example.com', '03011334020', '03011334020', 'AC Technician', 'Mardan', '1610734556677', 'Main City', 'Tech Cooling Shop', '09323456720', 990, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:55:20', '2025-07-10 10:55:20', '2025-07-10 10:55:20', ''),
(175, 'Arsalan Malik', 'arsalan.painter@example.com', '03011444001', '03011444001', 'Painter', 'Karachi', '4210611122334', 'Gulshan-e-Iqbal', 'Shop 1, Paint Gali', '02134667101', 800, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(176, 'Bilal Ansari', 'bilal.painter@example.com', '03011444002', '03011444002', 'Painter', 'Lahore', '3520612233445', 'Township', 'Paint Hub Plaza', '04234667102', 850, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(177, 'Usman Iqbal', 'usman.painter@example.com', '03011444004', '03011444004', 'Painter', 'Multan', '3630634455667', 'Shah Rukn-e-Alam', 'Paint Services Center', '06134667104', 750, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(178, 'Rizwan Jameel', 'rizwan.painter@example.com', '03011444005', '03011444005', 'Painter', 'Islamabad', '6110645566778', 'G-10 Markaz', 'Wall Finish Experts', '05134667105', 880, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(179, 'Nabeel Qureshi', 'nabeel.painter@example.com', '03011444006', '03011444006', 'Painter', 'Peshawar', '1730656677889', 'Hayatabad', 'Modern Paint House', '09134667106', 920, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(180, 'Faisal Mehmood', 'faisal.painter@example.com', '03011444007', '03011444007', 'Painter', 'Hyderabad', '4120667788990', 'Qasimabad', 'Color World Shop', '02234667107', 780, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(181, 'Imran Nawaz', 'imran.painter@example.com', '03011444008', '03011444008', 'Painter', 'Rawalpindi', '3740678899001', 'Saddar', 'Paint Fixers', '05134667108', 830, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(182, 'Azeem Shah', 'azeem.painter@example.com', '03011444009', '03011444009', 'Painter', 'Sialkot', '3450689900112', 'Cantt', 'Royal Paints', '05234667109', 870, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(183, 'Waseem Ilyas', 'waseem.painter@example.com', '03011444010', '03011444010', 'Painter', 'Gujranwala', '4310691011223', 'Satellite Town', 'Painter Zone', '05534667110', 760, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(184, 'Adnan Farooq', 'adnan.painter@example.com', '03011444011', '03011444011', 'Painter', 'Quetta', '5440702122334', 'Jinnah Town', 'Wall Designers', '08134667111', 890, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(185, 'Hassan Tariq', 'hassan.painter@example.com', '03011444012', '03011444012', 'Painter', 'Bahawalpur', '3110713233445', 'Model Town A', 'Paint Master Shop', '06234667112', 800, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(186, 'Tariq Javed', 'tariq.painter@example.com', '03011444013', '03011444013', 'Painter', 'Sargodha', '3210724344556', 'Satellite Town', 'Classic Colors', '04834667113', 910, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(187, 'Zubair Haider', 'zubair.painter@example.com', '03011444014', '03011444014', 'Painter', 'Abbottabad', '1320735455667', 'Main Bazar', 'Wall Fixers', '09923456714', 860, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(188, 'Irfan Raza', 'irfan.painter@example.com', '03011444015', '03011444015', 'Painter', 'Okara', '3820746566778', 'AC Market', 'Paint Care Shop', '04434667115', 780, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(189, 'Sohail Mirza', 'sohail.painter@example.com', '03011444016', '03011444016', 'Painter', 'Mardan', '1610757677889', 'City Plaza', 'PaintPro Services', '09323456716', 820, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(190, 'Waqar Zaman', 'waqar.painter@example.com', '03011444017', '03011444017', 'Painter', 'Rahim Yar Khan', '3120768788990', 'Town B', 'Perfect Painters', '06834667117', 770, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(191, 'Shahbaz Khan', 'shahbaz.painter@example.com', '03011444018', '03011444018', 'Painter', 'Kohat', '1420779899001', 'Main Market', 'Home Paints', '09223456718', 860, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(192, 'Ahsan Ali', 'ahsan.painter@example.com', '03011444019', '03011444019', 'Painter', 'Mirpur', '6530789900112', 'New City', 'Creative Coats', '05827456719', 850, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(193, 'Tanveer Hussain', 'tanveer.painter@example.com', '03011444020', '03011444020', 'Painter', 'Sahiwal', '3410791011223', 'High Street', 'Luxury Paint Hub', '04034667120', 900, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:57:04', '2025-07-10 10:57:04', '2025-07-10 10:57:04', ''),
(194, 'Amjad Khan', 'amjad.generator@example.com', '03011445001', '03011445001', 'Generator Mechanic', 'Karachi', '4210611100111', 'Nazimabad', 'Generator Fix Center 1', '02134000101', 1000, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(195, 'Shahzaib Raza', 'shahzaib.generator@example.com', '03011445002', '03011445002', 'Generator Mechanic', 'Lahore', '3520612200222', 'Model Town', 'Power Gen Repair', '04234000102', 950, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(196, 'Rafay Sultan', 'rafay.generator@example.com', '03011445003', '03011445003', 'Generator Mechanic', 'Islamabad', '6110633300333', 'G-9/3', 'Generator Clinic', '05134000103', 1100, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(197, 'Usama Naveed', 'usama.generator@example.com', '03011445004', '03011445004', 'Generator Mechanic', 'Multan', '3630644400444', 'Shah Rukn-e-Alam', 'PowerTech Mechanics', '06134000104', 980, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(198, 'Zohaib Tariq', 'zohaib.generator@example.com', '03011445005', '03011445005', 'Generator Mechanic', 'Peshawar', '1730655500555', 'University Road', 'GenFix Workshop', '09134000105', 1050, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(199, 'Adil Mehmood', 'adil.generator@example.com', '03011445006', '03011445006', 'Generator Mechanic', 'Rawalpindi', '3740666600666', 'Commercial Market', 'GenCare Service', '05134000106', 1020, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(200, 'Saifullah Jan', 'saif.generator@example.com', '03011445007', '03011445007', 'Generator Mechanic', 'Hyderabad', '4120677700777', 'Qasimabad', 'PowerWave Solutions', '02234000107', 970, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(201, 'Umair Shehzad', 'umair.generator@example.com', '03011445008', '03011445008', 'Generator Mechanic', 'Faisalabad', '3310688800888', 'Peoples Colony', 'GenPlus Workshop', '04134000108', 990, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(202, 'Faraz Ahmed', 'faraz.generator@example.com', '03011445009', '03011445009', 'Generator Mechanic', 'Sialkot', '3450699900999', 'Cantt Area', 'Reliable Gen Repair', '05234000109', 1000, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(203, 'Yasir Imran', 'yasir.generator@example.com', '03011445010', '03011445010', 'Generator Mechanic', 'Gujranwala', '4310611010101', 'Satellite Town', 'Voltage Zone', '05534000110', 1010, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(204, 'Noman Aslam', 'noman.generator@example.com', '03011445011', '03011445011', 'Generator Mechanic', 'Bahawalpur', '3110711111111', 'Model Town A', 'Max Gen Solutions', '06234000111', 960, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(205, 'Tariq Hussain', 'tariq.generator@example.com', '03011445012', '03011445012', 'Generator Mechanic', 'Okara', '3820722222222', 'AC Market', 'GenFix Experts', '04434000112', 1040, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(206, 'Waleed Riaz', 'waleed.generator@example.com', '03011445013', '03011445013', 'Generator Mechanic', 'Mardan', '1610733333333', 'Main Bazar', 'Spark Power Services', '09323400013', 990, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(207, 'Adeel Haider', 'adeel.generator@example.com', '03011445014', '03011445014', 'Generator Mechanic', 'Sargodha', '3210744444444', 'Satellite Town', 'TurboFix', '04834000114', 950, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(208, 'Hammad Jamil', 'hammad.generator@example.com', '03011445015', '03011445015', 'Generator Mechanic', 'Quetta', '5440755555555', 'Jinnah Town', 'Generator World', '08134000115', 1080, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(209, 'Zeeshan Khan', 'zeeshan.generator@example.com', '03011445016', '03011445016', 'Generator Mechanic', 'Sahiwal', '3410766666666', 'High Street', 'GenTech Hub', '04034000116', 980, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(210, 'Faizan Noor', 'faizan.generator@example.com', '03011445017', '03011445017', 'Generator Mechanic', 'Kohat', '1420777777777', 'Main Market', 'FuelGen Services', '09223400017', 940, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(211, 'Asim Rauf', 'asim.generator@example.com', '03011445018', '03011445018', 'Generator Mechanic', 'Mirpur', '6530788888888', 'New City', 'Quick Power Works', '05827400018', 1010, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(212, 'Owais Ali', 'owais.generator@example.com', '03011445019', '03011445019', 'Generator Mechanic', 'Rahim Yar Khan', '3120799999999', 'Town B', 'ElectroGen Shop', '06834000119', 970, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(213, 'Zahid Bashir', 'zahid.generator@example.com', '03011445020', '03011445020', 'Generator Mechanic', 'Abbottabad', '1320810101010', 'Fawara Chowk', 'Gen Power House', '09923400020', 1060, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 17:58:14', '2025-07-10 10:58:14', '2025-07-10 10:58:14', ''),
(214, 'Bilal Qureshi', 'bilal.motor@example.com', '03011446001', '03011446001', 'Water Motor Mechanic', 'Karachi', '4210811100111', 'Gulshan-e-Iqbal', 'AquaFix Center', '02134000201', 850, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(215, 'Rehan Ali', 'rehan.motor@example.com', '03011446002', '03011446002', 'Water Motor Mechanic', 'Lahore', '3520822200222', 'Iqbal Town', 'Water Motor Works', '04234000202', 900, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(216, 'Kamran Sheikh', 'kamran.motor@example.com', '03011446003', '03011446003', 'Water Motor Mechanic', 'Islamabad', '6110833300333', 'F-10', 'PumpFix Mechanics', '05134000203', 880, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(217, 'Irfan Mehmood', 'irfan.motor@example.com', '03011446004', '03011446004', 'Water Motor Mechanic', 'Multan', '3630844400444', 'New Multan', 'FixWater Hub', '06134000204', 870, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(218, 'Ali Haider', 'alihaider.motor@example.com', '03011446005', '03011446005', 'Water Motor Mechanic', 'Peshawar', '1730855500555', 'Ring Road', 'Water Mechanics Pro', '09134000205', 890, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(219, 'Nadeem Raza', 'nadeem.motor@example.com', '03011446006', '03011446006', 'Water Motor Mechanic', 'Rawalpindi', '3740866600666', 'Committee Chowk', 'MotorFix Express', '05134000206', 920, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(220, 'Javed Iqbal', 'javed.motor@example.com', '03011446007', '03011446007', 'Water Motor Mechanic', 'Hyderabad', '4120877700777', 'Latifabad', 'HydroFix Solutions', '02234000207', 860, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(221, 'Waseem Tariq', 'waseem.motor@example.com', '03011446008', '03011446008', 'Water Motor Mechanic', 'Faisalabad', '3310888800888', 'Jinnah Colony', 'Pump Service Experts', '04134000208', 910, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(222, 'Salman Rafiq', 'salman.motor@example.com', '03011446009', '03011446009', 'Water Motor Mechanic', 'Sialkot', '3450899900999', 'Kashmir Road', 'Motor Repair House', '05234000209', 880, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(223, 'Haroon Aslam', 'haroon.motor@example.com', '03011446010', '03011446010', 'Water Motor Mechanic', 'Gujranwala', '4310811010101', 'Civil Lines', 'Aqua Pro Workshop', '05534000210', 870, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(224, 'Umar Farooq', 'umar.motor@example.com', '03011446011', '03011446011', 'Water Motor Mechanic', 'Bahawalpur', '3110911111111', 'Cantt', 'Pump Masters', '06234000211', 850, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(225, 'Shakeel Anwar', 'shakeel.motor@example.com', '03011446012', '03011446012', 'Water Motor Mechanic', 'Okara', '3820922222222', 'Shams Colony', 'AquaFix Pro', '04434000212', 930, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(226, 'Zubair Khan', 'zubair.motor@example.com', '03011446013', '03011446013', 'Water Motor Mechanic', 'Mardan', '1610933333333', 'Charsadda Road', 'Hydro Motor Fixers', '09323400013', 910, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(227, 'Junaid Bashir', 'junaid.motor@example.com', '03011446014', '03011446014', 'Water Motor Mechanic', 'Sargodha', '3210944444444', 'Satellite Town', 'CleanFlow Repair', '04834000214', 940, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(228, 'Fahad Nadeem', 'fahad.motor@example.com', '03011446015', '03011446015', 'Water Motor Mechanic', 'Quetta', '5440955555555', 'Liaqat Bazaar', 'FlowMechanics', '08134000215', 895, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(229, 'Tanveer Iqbal', 'tanveer.motor@example.com', '03011446016', '03011446016', 'Water Motor Mechanic', 'Sahiwal', '3410966666666', 'High Street', 'MotorFix Hub', '04034000216', 900, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(230, 'Zain Rauf', 'zain.motor@example.com', '03011446017', '03011446017', 'Water Motor Mechanic', 'Kohat', '1420977777777', 'Railway Road', 'PumpPlus Service', '09223400017', 860, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(231, 'Rashid Mehmood', 'rashid.motor@example.com', '03011446018', '03011446018', 'Water Motor Mechanic', 'Mirpur', '6530988888888', 'Sector D/2', 'GenFlow Fixers', '05827400018', 880, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(232, 'Imran Yousaf', 'imran.motor@example.com', '03011446019', '03011446019', 'Water Motor Mechanic', 'Rahim Yar Khan', '3120999999999', 'Main Road', 'WaterJet Mechanics', '06834000219', 890, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(233, 'Waqas Saeed', 'waqas.motor@example.com', '03011446020', '03011446020', 'Water Motor Mechanic', 'Abbottabad', '1321010101010', 'Main Chowk', 'Pump Doctor', '09923400020', 920, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:00:01', '2025-07-10 11:00:01', '2025-07-10 11:00:01', ''),
(234, 'Rizwan Aslam', 'rizwan.guard@example.com', '03011555001', '03011555001', 'Security Guard', 'Karachi', '4210211100111', 'Nazimabad', 'GuardPost Services', '02139000201', 1200, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(235, 'Noman Iqbal', 'noman.guard@example.com', '03011555002', '03011555002', 'Security Guard', 'Lahore', '3520222200222', 'Model Town', 'Secure Line Guards', '04239000202', 1150, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(236, 'Rashid Minhas', 'rashid.guard@example.com', '03011555003', '03011555003', 'Security Guard', 'Islamabad', '6110233300333', 'G-9', 'Capital Guards', '05139000203', 1250, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(237, 'Faisal Nawaz', 'faisal.guard@example.com', '03011555004', '03011555004', 'Security Guard', 'Rawalpindi', '3740244400444', 'Satellite Town', 'SecureNow Pvt Ltd', '05139000204', 1100, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(238, 'Arif Shah', 'arif.guard@example.com', '03011555005', '03011555005', 'Security Guard', 'Peshawar', '1730255500555', 'University Road', 'Frontline Guards', '09139000205', 1180, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(239, 'Zeeshan Malik', 'zeeshan.guard@example.com', '03011555006', '03011555006', 'Security Guard', 'Multan', '3630266600666', 'Shah Rukn Alam', 'SecureZone', '06139000206', 1190, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(240, 'Imtiaz Ahmed', 'imtiaz.guard@example.com', '03011555007', '03011555007', 'Security Guard', 'Faisalabad', '3310277700777', 'D Ground', 'FSD Security', '04139000207', 1170, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(241, 'Usman Tariq', 'usman.guard@example.com', '03011555008', '03011555008', 'Security Guard', 'Hyderabad', '4120288800888', 'Qasimabad', 'SafeGuard Hyd', '02239000208', 1120, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(242, 'Farhan Rafiq', 'farhan.guard@example.com', '03011555009', '03011555009', 'Security Guard', 'Sialkot', '3450299900999', 'Cantt', 'Rapid Guard Service', '05239000209', 1130, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(243, 'Kashif Mehmood', 'kashif.guard@example.com', '03011555010', '03011555010', 'Security Guard', 'Gujranwala', '4310211010101', 'Peoples Colony', 'SafeSecure Guards', '05539000210', 1210, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(244, 'Hamid Latif', 'hamid.guard@example.com', '03011555011', '03011555011', 'Security Guard', 'Bahawalpur', '3110311111111', 'Satellite Town', 'Defence Guarding', '06239000211', 1100, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(245, 'Muneer Khan', 'muneer.guard@example.com', '03011555012', '03011555012', 'Security Guard', 'Okara', '3820322222222', 'Faisal Colony', 'Alpha Guards', '04439000212', 1090, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(246, 'Wajid Hussain', 'wajid.guard@example.com', '03011555013', '03011555013', 'Security Guard', 'Sargodha', '3210333333333', 'New Satellite', 'Quick Protectors', '04839000213', 1220, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(247, 'Nauman Raza', 'nauman.guard@example.com', '03011555014', '03011555014', 'Security Guard', 'Sahiwal', '3410344444444', 'Jinnah Abad', 'PakSafe Pvt Ltd', '04039000214', 1160, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(248, 'Asif Javed', 'asif.guard@example.com', '03011555015', '03011555015', 'Security Guard', 'Mardan', '1610355555555', 'Hoti', 'Trust Guard Services', '09323900015', 1240, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(249, 'Sarfaraz Khan', 'sarfaraz.guard@example.com', '03011555016', '03011555016', 'Security Guard', 'Quetta', '5440366666666', 'Jinnah Road', 'Balochistan Guarding', '08139000216', 1140, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(250, 'Naveed Anwar', 'naveed.guard@example.com', '03011555017', '03011555017', 'Security Guard', 'Abbottabad', '1320377777777', 'Jinnah Colony', 'NorthSecure Guards', '09923900017', 1110, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(251, 'Zahid Farooq', 'zahid.guard@example.com', '03011555018', '03011555018', 'Security Guard', 'Rahim Yar Khan', '3120388888888', 'Shahi Road', 'GuardPoint', '06839000218', 1230, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(252, 'Yasir Baloch', 'yasir.guard@example.com', '03011555019', '03011555019', 'Security Guard', 'Mirpur', '6530399999999', 'Sector F', 'Kashmir Guards', '05827900019', 1180, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(253, 'Waqar Nazeer', 'waqar.guard@example.com', '03011555020', '03011555020', 'Security Guard', 'Jhelum', '3710410101010', 'Civil Line', 'Delta Force Pvt Ltd', '05449000220', 1120, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:01:06', '2025-07-10 11:01:06', '2025-07-10 11:01:06', ''),
(254, 'Ayesha Rehman', 'ayesha.tutor@example.com', '03011666001', '03011666001', 'Home Tutor', 'Karachi', '4210411100111', 'Gulshan-e-Iqbal', 'N/A', '02139000301', 1500, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(255, 'Hassan Qureshi', 'hassan.tutor@example.com', '03011666002', '03011666002', 'Home Tutor', 'Lahore', '3520422200222', 'Johar Town', 'N/A', '04239000302', 1600, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(256, 'Fatima Tariq', 'fatima.tutor@example.com', '03011666003', '03011666003', 'Home Tutor', 'Islamabad', '6110433300333', 'F-10', 'N/A', '05139000303', 1700, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(257, 'Bilal Shah', 'bilal.tutor@example.com', '03011666004', '03011666004', 'Home Tutor', 'Rawalpindi', '3740444400444', 'Satellite Town', 'N/A', '05139000304', 1450, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(258, 'Sana Khalid', 'sana.tutor@example.com', '03011666005', '03011666005', 'Home Tutor', 'Peshawar', '1730455500555', 'Hayatabad', 'N/A', '09139000305', 1550, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(259, 'Umer Zubair', 'umer.tutor@example.com', '03011666006', '03011666006', 'Home Tutor', 'Multan', '3630466600666', 'Gulgasht', 'N/A', '06139000306', 1650, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(260, 'Maha Aslam', 'maha.tutor@example.com', '03011666007', '03011666007', 'Home Tutor', 'Faisalabad', '3310477700777', 'D Ground', 'N/A', '04139000307', 1400, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(261, 'Zara Nadeem', 'zara.tutor@example.com', '03011666008', '03011666008', 'Home Tutor', 'Hyderabad', '4120488800888', 'Latifabad', 'N/A', '02239000308', 1500, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(262, 'Rizwan Haider', 'rizwan.tutor@example.com', '03011666009', '03011666009', 'Home Tutor', 'Sialkot', '3450499900999', 'Cantt', 'N/A', '05239000309', 1600, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(263, 'Amna Javed', 'amna.tutor@example.com', '03011666010', '03011666010', 'Home Tutor', 'Gujranwala', '4310411010101', 'Peoples Colony', 'N/A', '05539000310', 1350, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(264, 'Sameer Khan', 'sameer.tutor@example.com', '03011666011', '03011666011', 'Home Tutor', 'Bahawalpur', '3110511111111', 'Model Town A', 'N/A', '06239000311', 1500, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(265, 'Nimra Ali', 'nimra.tutor@example.com', '03011666012', '03011666012', 'Home Tutor', 'Okara', '3820522222222', 'Rehmat Town', 'N/A', '04439000312', 1450, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(266, 'Talha Bashir', 'talha.tutor@example.com', '03011666013', '03011666013', 'Home Tutor', 'Sargodha', '3210533333333', 'University Road', 'N/A', '04839000313', 1700, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(267, 'Rabia Noor', 'rabia.tutor@example.com', '03011666014', '03011666014', 'Home Tutor', 'Sahiwal', '3410544444444', 'Farid Town', 'N/A', '04039000314', 1350, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(268, 'Fahad Iqbal', 'fahad.tutor@example.com', '03011666015', '03011666015', 'Home Tutor', 'Mardan', '1610555555555', 'Main Bazaar', 'N/A', '09323900015', 1550, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(269, 'Saba Ansari', 'saba.tutor@example.com', '03011666016', '03011666016', 'Home Tutor', 'Quetta', '5440566666666', 'Jinnah Road', 'N/A', '08139000316', 1600, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(270, 'Ali Abbas', 'aliabbas.tutor@example.com', '03011666017', '03011666017', 'Home Tutor', 'Abbottabad', '1320577777777', 'Cantt Area', 'N/A', '09923900017', 1650, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(271, 'Mehwish Raza', 'mehwish.tutor@example.com', '03011666018', '03011666018', 'Home Tutor', 'Rahim Yar Khan', '3120588888888', 'Ittehad Colony', 'N/A', '06839000318', 1450, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(272, 'Nouman Haqqani', 'nouman.tutor@example.com', '03011666019', '03011666019', 'Home Tutor', 'Mirpur', '6530599999999', 'Sector B', 'N/A', '05827900019', 1600, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(273, 'Irfan Jameel', 'irfan.tutor@example.com', '03011666020', '03011666020', 'Home Tutor', 'Jhelum', '3710610101010', 'Cantt Area', 'N/A', '05449000320', 1500, '1752157630_8b167af653c2399dd93b952a48740620.jpg', '1752157630_pak-cniccard_4312345678912_front_6206.jpg', '1752157630_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 18:02:12', '2025-07-10 11:02:12', '2025-07-10 11:02:12', ''),
(275, 'Over Fitz', 'info.overfitz@gmail.com', '03283376551', '03283376551', 'Plumber', 'Karachi', '4210137630823', 'karachi highway', 'gwalior society', '03283376551', 5000, '1752176633_360_F_243123463_zTooub557xEWABDLk0jJklDyLSGl2jrr.jpg', '1752174281_pak-cniccard_4312345678912_front_6206.jpg', '1752174281_pak-cniccard_4312345678912_back_5052.jpg', 'pending', '2025-07-10 19:04:58', '2025-07-10 12:04:41', '2025-07-10 12:04:58', '$2y$10$l4.1vrO7s.wmuC0ft7gvL.c.YEhiS3vidZZFhvsZiNJVU2MeExMqu'),
(276, 'Areeba Imran', 'areebakhandaniofficial@gmail.com', '03123456789', '03123456789', 'Home Tutor', 'Karachi', '4210137630523', 'Scheme 33 Karachi Pakistan', 'gwalior society', '03123456789', 2000, '1752509332_39.jfif', '1752509332_39.jfif', '1752509332_40.jfif', 'pending', '2025-07-14 16:09:31', '2025-07-14 09:08:52', '2025-07-14 09:09:31', '$2y$10$rUnUuWYpmL6YA6jImdkdo.Oej2k6V9wC1dzn.IvLxeUnkH5vf3FTy');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pending_workers`
--
ALTER TABLE `pending_workers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `support_messages`
--
ALTER TABLE `support_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `workers`
--
ALTER TABLE `workers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pending_workers`
--
ALTER TABLE `pending_workers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `support_messages`
--
ALTER TABLE `support_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `workers`
--
ALTER TABLE `workers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=277;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
