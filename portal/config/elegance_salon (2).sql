-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 01:49 PM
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
-- Database: `elegance_salon`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` int(11) NOT NULL,
  `about_image` varchar(255) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `consultation_text` varchar(255) DEFAULT NULL,
  `heading` varchar(150) DEFAULT NULL,
  `subheading` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `years_experience` int(11) DEFAULT NULL,
  `happy_customers` int(11) DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `about_image`, `phone_number`, `consultation_text`, `heading`, `subheading`, `description`, `years_experience`, `happy_customers`, `button_text`, `button_link`) VALUES
(1, 'img/about.jpg', '033378954', 'Call us direct 24/7 for a free consultation', 'ABOUT US', 'WHY PEOPLE CHOOSE US!', 'Clients choose our salon for personalized care, skilled professionals, and a relaxing experience tailored to their individual hair and skin needs. We combine trained expertise, hygienic practices, and high-quality products to deliver consistent, long-lasting results.', 2, 100, 'READ MORE', 'services.php');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `stylist_id` int(11) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Booked',
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `client_id`, `service_id`, `stylist_id`, `appointment_date`, `appointment_time`, `status`, `completed_at`, `created_at`) VALUES
(1, 2, 3, NULL, '2026-11-26', '14:30:00', 'Confirmed', NULL, '2026-11-26 12:31:38'),
(2, 3, 11, NULL, '2026-11-30', '16:30:00', 'Confirmed', NULL, '2026-11-26 12:32:32'),
(3, 3, 11, NULL, '2026-11-30', '16:30:00', 'Cancelled', NULL, '2026-11-26 12:33:23'),
(4, 4, 8, NULL, '2026-11-28', '13:30:00', 'Confirmed', NULL, '2026-11-27 07:24:18'),
(5, 5, 15, NULL, '2026-12-06', '15:00:00', 'Confirmed', NULL, '2026-11-27 13:53:19'),
(6, 7, 1, NULL, '2026-12-01', '15:30:00', 'Confirmed', NULL, '2026-12-01 04:58:48'),
(7, 8, 3, NULL, '2027-07-19', '15:00:00', 'Confirmed', NULL, '2026-12-01 05:01:16'),
(8, 9, 8, 1, '2026-12-20', '16:00:00', 'Confirmed', NULL, '2026-12-01 15:06:49');

-- --------------------------------------------------------

--
-- Table structure for table `billings`
--

CREATE TABLE `billings` (
  `bill_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `service_amount` int(11) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `billings`
--

INSERT INTO `billings` (`bill_id`, `client_id`, `client_name`, `service_name`, `service_amount`, `status`, `created_at`) VALUES
(1, 1, 'Nimra Khan', 'Haircut', 4000, 'Pending', '2026-11-23 09:51:32');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_phone` varchar(40) NOT NULL,
  `client_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `client_name`, `client_phone`, `client_email`, `created_at`) VALUES
(1, 'Nimra Khan', '0123456789', 'Nimra@gmail.com', '2026-11-23 09:36:34'),
(2, 'Rabia Farooq', '', '', '2026-11-26 12:31:38'),
(3, 'Warda khan', '', '', '2026-11-26 12:32:32'),
(4, 'Aiman Saleem', '', '', '2026-11-27 07:24:18'),
(5, 'Zara Shah', '', '', '2026-11-27 13:53:19'),
(6, 'Rabia Farooq', '3332226555', 'rabiafarooq@gmail.com', '2026-11-27 13:56:40'),
(7, 'Maryam', '', '', '2026-12-01 04:58:48'),
(8, 'hadia', '', '', '2026-12-01 05:01:16'),
(9, 'Saba Atiq', '', '', '2026-12-01 15:06:49'),
(10, 'Warda khan', '34567890', 'warda@gmail.com', '2026-12-10 16:17:14'),
(11, 'Warda khan', '34567890', 'warda@gmail.com', '2026-12-10 16:24:04'),
(12, 'Warda khan', '34567890', 'warda@gmail.com', '2026-12-10 17:02:45');

-- --------------------------------------------------------

--
-- Table structure for table `commissions`
--

CREATE TABLE `commissions` (
  `commission_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `stylist_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `commissions`
--

INSERT INTO `commissions` (`commission_id`, `invoice_id`, `stylist_id`, `amount`, `created_at`) VALUES
(1, 4, 3, 600.00, '2026-12-09 11:31:31');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_email` varchar(120) NOT NULL,
  `message` text NOT NULL,
  `rating` tinyint(1) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `status` enum('visible','hidden') NOT NULL DEFAULT 'hidden'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `client_name`, `client_email`, `message`, `rating`, `status`) VALUES
(1, 'MARYAM ZUBAIR', 'maryamzubair170@gmail.com', 'ksks', 4, 'hidden');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `item` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `item`, `quantity`, `price`) VALUES
(1, 'Hair Shampoo', 20, 1200),
(2, 'Hair Conditioner', 15, 950),
(3, 'Hair Color', 10, 800),
(4, 'Face Cream', 12, 1500),
(5, 'Hair Serum', 8, 1100),
(6, 'Shampoo', 25, 1200),
(7, 'Hair Conditioner', 20, 1500),
(8, 'Hair Color', 15, 2500),
(9, 'Hair Serum', 18, 2000),
(10, 'Hair Spray', 15, 1300),
(11, 'Hair Mask', 12, 2200),
(12, 'Face Cleanser', 20, 1100),
(13, 'Facial Scrub', 15, 1000),
(14, 'Facial Cream', 108, 1800),
(15, 'Wax Beans', 20, 1500),
(16, 'Nail Polish', 35, 500),
(17, 'Nail Polish Remover', 15, 400),
(18, 'Cuticle Oil', 12, 800),
(19, 'Cuticle Remover', 10, 700),
(20, 'Nail Buffer', 20, 300),
(21, 'Manicure Cream', 15, 900),
(22, 'Foot Scrub', 15, 1000),
(23, 'Foot Cream', 18, 1200),
(24, 'Pedicure Salt', 12, 850),
(25, 'Heel Repair Cream', 10, 1100);

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `invoice_id` int(11) NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `payment_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `service_name` varchar(150) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `stylist_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`invoice_id`, `invoice_no`, `payment_id`, `client_id`, `service_name`, `subtotal`, `discount`, `total_amount`, `payment_method`, `created_at`, `status`, `stylist_id`) VALUES
(1, 'INV-101', 1, 1, 'Hair Styling', 5000.00, 0.00, 5000.00, 'Cash', '2026-12-09 11:00:18', 'Pending', NULL),
(2, 'INV-102', 1, 1, 'Facial Treatment', 3500.00, 500.00, 3000.00, 'Card', '2026-12-09 11:00:18', 'Pending', NULL),
(3, 'INV-103', 1, 1, 'Manicure & Pedicure', 4000.00, 0.00, 4000.00, 'Cash', '2026-12-09 11:00:18', 'Pending', NULL),
(4, 'INV-104', 4, 4, 'Pedicure', 3000.00, 0.00, 3000.00, 'Cash', '2026-12-09 11:24:11', 'Paid', 3);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `client_id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `service_name` varchar(150) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` varchar(30) NOT NULL DEFAULT 'Paid',
  `payment_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `invoice_no`, `client_id`, `appointment_id`, `service_name`, `amount`, `payment_method`, `payment_status`, `payment_date`) VALUES
(1, NULL, 7, 1, 'Hair Blow Dry', 1200.00, 'Cash', 'Paid', '2026-12-04 20:19:16');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_title` varchar(100) NOT NULL,
  `service_detail` text NOT NULL,
  `service_price` decimal(10,2) NOT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_title`, `service_detail`, `service_price`, `status`) VALUES
(1, 'Haircut', 'Professional haircut and styling', 1500.00, 'Active'),
(2, 'Hair Wash', 'Hair washing with shampoo and conditioner', 800.00, 'Active'),
(3, 'Hair Blow Dry', 'Professional hair blow drying', 1200.00, 'Active'),
(4, 'Hair Styling', 'Professional hairstyle for special occasions', 2500.00, 'Active'),
(5, 'Hair Coloring', 'Full hair coloring service', 5000.00, 'Active'),
(6, 'Hair Highlights', 'Hair highlighting and coloring', 6000.00, 'Active'),
(7, 'Hair Spa', 'Deep conditioning and hair nourishment', 3000.00, 'Active'),
(8, 'Keratin Treatment', 'Hair smoothing and keratin treatment', 8000.00, 'Active'),
(9, 'Hair Rebonding', 'Permanent hair straightening treatment', 10000.00, 'Active'),
(10, 'Hair Treatment', 'Hair repair and nourishment treatment', 3500.00, 'Active'),
(11, 'Basic Facial', 'Basic cleansing, scrubbing and moisturizing', 2000.00, 'Active'),
(12, 'Gold Facial', 'Gold facial for skin cleansing and glow', 3500.00, 'Active'),
(13, 'Hydra Facial', 'Deep cleansing and hydration treatment', 5000.00, 'Active'),
(14, 'Face Cleanup', 'Basic face cleansing and exfoliation', 1500.00, 'Active'),
(15, 'Full Body Wax', 'Hair removal service for the entire body', 4500.00, 'Active'),
(16, 'Half Arms Wax', 'Hair removal from both half arms', 600.00, 'Active'),
(17, 'Full Legs Wax', 'Hair removal from both full legs', 1500.00, 'Active'),
(18, 'Eyebrow Threading', 'Eyebrow shaping through threading', 300.00, 'Active'),
(19, 'Upper Lip Threading', 'Upper lip hair removal service', 200.00, 'Active'),
(20, 'Party Makeup', 'Professional makeup for parties and events', 5000.00, 'Active'),
(21, 'Engagement Makeup', 'Professional makeup for engagement events', 12000.00, 'Active'),
(22, 'Bridal Makeup', 'Complete professional bridal makeup', 25000.00, 'Active'),
(23, 'Manicure', 'Hand cleaning, nail shaping and cuticle care', 1200.00, 'Active'),
(24, 'Pedicure', 'Foot soaking, exfoliation and nail care', 1500.00, 'Active'),
(25, 'Manicure and Pedicure', 'Complete hand and foot care treatment', 2500.00, 'Active'),
(26, 'Nail Art', 'Creative nail designs and decoration', 1000.00, 'Active'),
(27, 'Gel Nail Polish', 'Gel nail polish application', 1800.00, 'Active'),
(28, 'Nail Extensions', 'Professional artificial nail extensions', 3500.00, 'Active'),
(29, 'Eyelash Extensions', 'Professional eyelash extension application', 4000.00, 'Active'),
(30, 'Mehndi Application', 'Traditional mehndi design application', 1500.00, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `staff_name` varchar(150) NOT NULL,
  `staff_role` varchar(100) NOT NULL,
  `staff_phone` varchar(30) DEFAULT NULL,
  `staff_email` varchar(150) DEFAULT NULL,
  `staff_status` varchar(50) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `staff_name`, `staff_role`, `staff_phone`, `staff_email`, `staff_status`) VALUES
(1, 'Ayesha Khan', 'Manicure Specialist', '03001112233', 'ayesha.manicure@elegancesalon.com', 'Active'),
(2, 'Sana Ali', 'Pedicure Specialist', '03012223344', 'sana.pedicure@elegancesalon.com', 'Active'),
(3, 'Hina Tariq', 'Makeup Specialist', '03023334455', 'hina.makeup@elegancesalon.com', 'Active'),
(4, 'Zoya Raza', 'Facial Specialist', '03034445566', 'zoya.facial@elegancesalon.com', 'Active'),
(5, 'Mehwish Noor', 'Haircut Specialist', '03045556677', 'mehwish.haircut@elegancesalon.com', 'Active'),
(6, 'Fatima Sheikh', 'Hair Color Specialist', '03056667788', 'fatima.color@elegancesalon.com', 'Active'),
(7, 'Mahnoor Siddiqui', 'Bridal Makeup Artist', '03067778899', 'mahnoor.bridal@elegancesalon.com', 'Active'),
(8, 'Rabia Ahmed', 'Skin Care Specialist', '03078889900', 'rabia.skin@elegancesalon.com', 'Active'),
(9, 'Nadia Farooq', 'Nail Art Specialist', '03089990011', 'nadia.nails@elegancesalon.com', 'Inactive'),
(10, 'Amna Khalid', 'Waxing Specialist', '03091011121', 'amna.waxing@elegancesalon.com', 'Active'),
(11, 'Kiran Malik', 'Keratin & Smoothening Specialist', '03102022232', 'kiran.hair@elegancesalon.com', 'Active'),
(12, 'Sidra Javed', 'Eyebrow & Threading Specialist', '03113033343', 'sidra.brows@elegancesalon.com', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `stylists`
--

CREATE TABLE `stylists` (
  `stylist_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `stylist_name` varchar(50) NOT NULL,
  `stylist_speciality` varchar(50) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `commission_percent` int(11) NOT NULL DEFAULT 20,
  `status` varchar(20) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stylists`
--

INSERT INTO `stylists` (`stylist_id`, `user_id`, `stylist_name`, `stylist_speciality`, `phone`, `commission_percent`, `status`) VALUES
(1, 10, 'Ayesha Khan', 'Hair Styling', NULL, 20, 'Active'),
(2, 11, 'Sana Ali', 'Bridal Makeup', NULL, 20, 'Active'),
(3, 12, 'Hira Ahmed', 'Hair Coloring', NULL, 20, 'Active'),
(4, 13, 'Maham Sheikh', 'Nail Art', NULL, 20, 'Active'),
(5, 14, 'Zoya Malik', 'Facial Treatments', NULL, 20, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(150) NOT NULL,
  `supplier_number` varchar(20) NOT NULL,
  `supplier_address` text DEFAULT NULL,
  `supplier_city` varchar(100) DEFAULT NULL,
  `supplier_status` varchar(50) DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `supplier_name`, `supplier_number`, `supplier_address`, `supplier_city`, `supplier_status`) VALUES
(1, 'Beauty World Traders', '03001234567', 'Shop 12, Tariq Road', 'Karachi', '1'),
(2, 'Glamour Cosmetics', '03111234567', 'Main Boulevard, Gulberg', 'Lahore', '1'),
(3, 'Professional Salon Supplies', '03211234567', 'Saddar Market', 'Karachi', '1'),
(4, 'Hair Care Distributors', '03331234567', 'Mall Road', 'Rawalpindi', '1'),
(5, 'Elegant Beauty Products', '03451234567', 'University Road', 'Peshawar', '1'),
(6, 'Royal Cosmetics Suppliers', '03009876543', 'F-10 Markaz', 'Islamabad', '1'),
(7, 'Style Pro Traders', '03129876543', 'Liberty Market', 'Lahore', '1'),
(8, 'Perfect Look Supplies', '03219876543', 'Clifton Block 5', 'Karachi', '1'),
(9, 'Luxury Salon Essentials', '03339876543', 'Satellite Town', 'Gujranwala', '1'),
(10, 'Fashion Beauty Traders', '03459876543', 'Jinnah Road', 'Quetta', '0');

-- --------------------------------------------------------

--
-- Table structure for table `team_members`
--

CREATE TABLE `team_members` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `team_members`
--

INSERT INTO `team_members` (`id`, `name`, `role`, `image`, `facebook_url`, `instagram_url`, `linkedin_url`) VALUES
(1, 'Lily Taylor', 'Hair Specialist', 'img/team-1.jpg', '#', '#', '#'),
(2, 'Olivia Smith', 'Nail Designer', 'img/team-2.jpg', '#', '#', '#'),
(3, 'Ava Brown', 'Beauty Specialist', 'img/team-3.jpg', '#', '#', '#'),
(4, 'Amelia Jones', 'Spa Specialist', 'img/team-4.jpg', '#', '#', '#');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_firstname` varchar(60) NOT NULL,
  `user_lastname` varchar(60) NOT NULL,
  `user_email` varchar(120) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_role` varchar(30) NOT NULL DEFAULT 'customers'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_firstname`, `user_lastname`, `user_email`, `user_password`, `user_role`) VALUES
(1, 'Maryam', 'Admin', 'admin@elegance.com', '8cb2237d0679ca88db6464eac60da96345513964', 'admin'),
(2, 'Ayesha', 'Reception', 'reception@elegance.com', '8cb2237d0679ca88db6464eac60da96345513964', 'receptionist'),
(3, 'Zoya', 'Stylist', 'stylish@elegance.com', '8cb2237d0679ca88db6464eac60da96345513964', 'stylist'),
(5, 'Maham ', 'Tariq', 'mahamtariq222@gmail.com', '1a9b9508b6003b68ddfe03a9c8cbc4bd4388339b', 'customers'),
(6, 'Fatima', 'Abbas', 'fatimaabbas777@gmail.com', 'd559965849921585c1849af03b7a51638700d979', 'customers'),
(7, 'Zara', 'Shah', 'zarashah888@gmail.com', '9eab102e8f9431bb23016851d11e658e0b20b730', 'customers'),
(8, 'MARYAM', 'ZUBAIR', 'maryamzubair170@gmail.com', '8cb2237d0679ca88db6464eac60da96345513964', 'customers'),
(9, 'Maryam', 'Moosa', 'maryam000@gmail.com', '6934105ad50010b814c933314b1da6841431bc8b', 'customer'),
(10, 'Ayesha', 'Khan', 'ayesha@elegance.com', '8cb2237d0679ca88db6464eac60da96345513964', 'stylist'),
(11, 'Sana', 'Ali', 'sana@elegance.com', '8cb2237d0679ca88db6464eac60da96345513964', 'stylist'),
(12, 'Hira', 'Ahmed', 'hira@elegance.com', '8cb2237d0679ca88db6464eac60da96345513964', 'stylist'),
(13, 'Maham', 'Sheikh', 'maham@elegance.com', '8cb2237d0679ca88db6464eac60da96345513964', 'stylist'),
(14, 'Zoya', 'Malik', 'zoya@elegance.com', '8cb2237d0679ca88db6464eac60da96345513964', 'stylist'),
(15, 'saba', 'saleem', 'saba@gmail.com', '69df79bef9287d3bcb8f104a408b06de6a108fd8', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`);

--
-- Indexes for table `billings`
--
ALTER TABLE `billings`
  ADD PRIMARY KEY (`bill_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`);

--
-- Indexes for table `commissions`
--
ALTER TABLE `commissions`
  ADD PRIMARY KEY (`commission_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`invoice_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `stylists`
--
ALTER TABLE `stylists`
  ADD PRIMARY KEY (`stylist_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `billings`
--
ALTER TABLE `billings`
  MODIFY `bill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `commissions`
--
ALTER TABLE `commissions`
  MODIFY `commission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `stylists`
--
ALTER TABLE `stylists`
  MODIFY `stylist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
