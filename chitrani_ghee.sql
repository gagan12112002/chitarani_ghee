-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 12, 2026 at 07:09 AM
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
-- Database: `chitrani_ghee`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(2, 'Super Admin', 'admin@chitrani.com', '$2y$10$YYUZXFDLBzJ3Yl4QgITofOlB.WXV3i2x1STOXcNyqjLK97wG44V.u', '2026-02-07 11:47:15'),
(3, 'Admin', 'admin@chitranighee.com', '$2y$10$fID5vU.4jtFl9wJC6fWgXuaTsRpPHFrJdqERSLEankgJ/hqey/1jS', '2026-02-11 06:59:03');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `attempt_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_code` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `order_status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(30) DEFAULT 'Pending',
  `razorpay_payment_id` varchar(100) DEFAULT NULL,
  `razorpay_order_id` varchar(100) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `address`, `phone`, `total_amount`, `payment_method`, `order_status`, `created_at`, `status`, `razorpay_payment_id`, `razorpay_order_id`, `razorpay_signature`, `payment_status`) VALUES
(1, 'CHT-2026-0002', 3, 'Gagan', '9972253403', 999.00, 'razorpay', 'Shipped', '2026-03-09 08:18:55', 'Pending', 'pay_SP3hEOnpmbVkzE', 'order_SP3h36ChStSDy7', NULL, 'Paid'),
(2, 'CHT-2026-0003', 3, 'gagannnn', '9972253403', 999.00, 'cod', 'Pending', '2026-03-09 08:23:01', 'Pending', NULL, NULL, NULL, 'Pending'),
(3, 'CHT-2026-0004', 3, 'fghj', '09972253403', 499.00, 'razorpay', 'Processing', '2026-03-09 08:28:02', 'Pending', 'pay_SP3qqdaItVbWO1', 'order_SP3qgBaPRQlQR9', NULL, 'Paid'),
(4, 'CHT-2026-0005', 4, 'abcd', '8888888888', 499.00, 'cod', 'Pending', '2026-03-09 08:53:58', 'Pending', NULL, NULL, NULL, 'Pending'),
(5, 'CHT-2026-0006', 4, 'cf', '6666666666', 499.00, 'cod', 'Pending', '2026-03-09 11:44:30', 'Pending', NULL, NULL, NULL, 'Pending'),
(6, 'CHT-2026-0007', 4, 'z', '09972253403', 7999.00, 'cod', 'Pending', '2026-03-09 11:45:51', 'Pending', NULL, NULL, NULL, 'Pending'),
(7, 'CHT-2026-0008', 4, 'x', '09972253403', 499.00, 'razorpay', 'Processing', '2026-03-09 12:33:10', 'Pending', 'pay_SP81tk9MeVYh9U', 'order_SP81dOiaq7MMFE', NULL, 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `order_addresses`
--

CREATE TABLE `order_addresses` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `name` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_addresses`
--

INSERT INTO `order_addresses` (`id`, `order_id`, `name`, `phone`, `address`) VALUES
(1, 1, 'gagan', '9972253403', 'saghvdhgasv'),
(2, 2, 'gagan', '9972253403', 'saghvdhgasv'),
(3, 3, 'gagan', '9999999999', 'whbbdh'),
(4, 4, 'gagan', '8888888888', 'asdasd');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 10, 1, 999.00),
(2, 2, 10, 1, 999.00),
(3, 3, 9, 1, 499.00),
(4, 4, 9, 1, 499.00),
(5, 5, 9, 1, 499.00),
(6, 6, 16, 1, 7999.00),
(7, 7, 9, 1, 499.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `variant` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 50,
  `original_price` decimal(10,2) DEFAULT NULL,
  `discount_percent` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rating` decimal(2,1) DEFAULT 4.7,
  `rating_count` int(11) DEFAULT 100
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `variant`, `description`, `price`, `stock`, `original_price`, `discount_percent`, `image`, `status`, `created_at`, `rating`, `rating_count`) VALUES
(9, 'A2 Desi Cow Ghee', 'Cow Ghee', '250 g', 'Perfect for daily cooking, dal tadkas & festive sweets.', 499.00, 98, 599.00, 17, 'assets/images/products/ghee.png', 1, '2026-02-05 08:40:56', 4.7, 128),
(10, 'A2 Desi Cow Ghee', 'Cow Ghee', '500 g', 'Family size with rich aroma and grainy texture.', 999.00, 99, 1099.00, 9, 'assets/images/products/ghee.png', 1, '2026-02-05 08:41:21', 4.8, 212),
(11, 'A2 Desi Cow Ghee', 'Cow Ghee', '1 kg', 'Best value for homes — pure, small-batch goodness.', 1999.00, 100, 2200.00, 9, 'assets/images/products/ghee.png', 1, '2026-02-05 08:48:06', 4.8, 305),
(12, 'A2 Desi Cow Ghee', 'Cow Ghee', '5 kg', 'Bulk for festivities and food businesses.', 9999.00, 100, 11999.00, 17, 'assets/images/products/ghee.png', 1, '2026-02-05 08:48:23', 4.6, 61),
(13, 'Buffalo Bilona Ghee', 'Buffalo Ghee', '250 g', 'Creamier, robust flavor — great for parathas.', 399.00, 100, 499.00, 20, 'assets/images/products/ghee.png', 1, '2026-02-05 08:48:42', 4.6, 98),
(14, 'Buffalo Bilona Ghee', 'Buffalo Ghee', '500 g', 'Everyday cooking with a rich taste profile.', 799.00, 100, 899.00, 11, 'assets/images/products/ghee.png', 1, '2026-02-05 08:48:56', 4.7, 175),
(15, 'Buffalo Bilona Ghee', 'Buffalo Ghee', '1 kg', 'For larger families and celebrations.', 1599.00, 100, 1699.00, 6, 'assets/images/products/ghee.png', 1, '2026-02-05 08:49:11', 4.7, 220),
(16, 'Buffalo Bilona Ghee', 'Buffalo Ghee', '5 kg', 'Ideal for events, restaurants, and bulk use.', 7999.00, 99, 8999.00, 11, 'assets/images/products/ghee.png', 1, '2026-02-05 08:49:25', 4.5, 40);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `otp` varchar(6) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL,
  `reset_otp` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `otp`, `otp_expiry`, `remember_token`, `reset_token`, `reset_expiry`, `reset_otp`) VALUES
(1, 'Gagan', 'GAGANDINAKARGOWDAHD@GMAIL.COM', '$2y$10$GCIBp9/BhQTX4EEu.LaDe.gjX7LblmQ1ozvmf96Iy5JCI6jS60pkq', '2026-02-06 16:05:13', NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'GAGAN KUMAR H D', 'info.chitarani@gmail.com', '$2y$10$Py5dMwoMzdH0uEjYSJUfS.4TgqOGo0YX58Xo9AyrKGDfgu0qeM/aa', '2026-02-11 17:29:28', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'Gagan', 'GAGANDINAKAR@GMAIL.COM', '$2y$10$nexeI3VqtnQ3yFPpLNeNo.49w9Nlog.VmEqnVboQ5i9SMWlFBytPe', '2026-03-09 08:35:40', '778048', '2026-03-09 09:40:40', NULL, NULL, NULL, NULL),
(5, 'gk', 'gagangowdadinakar@gmail.com', '$2y$10$HS/gM3TX25mmrwm/hVcLAezqY/MwEP8Ud1N6gVmtWWYTz.iiSl/ha', '2026-03-09 08:38:22', '599089', '2026-03-09 09:43:22', NULL, NULL, NULL, NULL),
(6, 'GAGAN KUMAR H D', 'gaganhd2002@gmail.com', '$2y$10$8hmLpq1V4gNav1XyqSeXUO1IGhzWwhw5YM/rmiOpyHz6Xx6tR5mdu', '2026-03-09 09:17:20', NULL, NULL, NULL, NULL, NULL, NULL),
(7, 'gagan', 'gagangagan@gmail.com', '$2y$10$9TP72djCcJqVN3/tI09RTOKVYYBOI/2/TG81ipf5MhocfuXQMHsW.', '2026-03-09 11:19:00', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_cart`
--

CREATE TABLE `user_cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_addresses`
--
ALTER TABLE `order_addresses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_cart`
--
ALTER TABLE `user_cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart` (`user_id`,`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_addresses`
--
ALTER TABLE `order_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_cart`
--
ALTER TABLE `user_cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
