-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 19, 2026 at 05:35 AM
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
-- Database: `new_dawn_springs`
--

-- --------------------------------------------------------

--
-- Table structure for table `impact_records`
--

CREATE TABLE `impact_records` (
  `impact_id` int(11) NOT NULL,
  `purchase_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL CHECK (`amount` >= 0),
  `fund_type` enum('Education','Medical') NOT NULL,
  `recorded_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `impact_records`
--

INSERT INTO `impact_records` (`impact_id`, `purchase_id`, `user_id`, `amount`, `fund_type`, `recorded_date`) VALUES
(1, 1, 1, 1.00, 'Education', '2026-03-23 21:28:55'),
(2, 1, 1, 0.38, 'Education', '2026-03-23 21:28:55'),
(3, 1, 1, 0.37, 'Medical', '2026-03-23 21:28:55'),
(4, 2, 2, 1.25, 'Medical', '2026-03-23 21:28:55'),
(5, 2, 2, 1.50, 'Education', '2026-03-23 21:28:55'),
(6, 2, 2, 1.50, 'Medical', '2026-03-23 21:28:55'),
(7, 3, 7, 0.38, 'Education', '2026-04-13 20:01:03'),
(8, 3, 7, 0.38, 'Medical', '2026-04-13 20:01:03'),
(9, 4, 7, 0.88, 'Education', '2026-04-13 20:32:58'),
(10, 4, 7, 1.63, 'Medical', '2026-04-13 20:32:58'),
(11, 5, 8, 125.00, 'Medical', '2026-04-13 21:04:46'),
(12, 6, 8, 0.38, 'Education', '2026-04-14 15:25:32'),
(13, 6, 8, 0.38, 'Medical', '2026-04-14 15:25:32'),
(14, 7, 9, 13.75, 'Medical', '2026-04-14 22:49:46'),
(15, 8, 4, 2.50, 'Education', '2026-04-15 20:01:12'),
(16, 9, 10, 2.50, 'Education', '2026-04-23 21:18:47'),
(17, 10, 10, 0.75, 'Education', '2026-05-16 22:43:24'),
(18, 10, 10, 8.25, 'Medical', '2026-05-16 22:43:24');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `capacity` varchar(20) NOT NULL,
  `price` decimal(10,2) NOT NULL CHECK (`price` > 0),
  `impact_category` enum('Education','Medical','Both') NOT NULL,
  `impact_amount` decimal(10,2) NOT NULL CHECK (`impact_amount` >= 0),
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `capacity`, `price`, `impact_category`, `impact_amount`, `stock_quantity`, `description`, `image_path`, `created_at`) VALUES
(1, 'New Dawn Sip', '250ml', 2.00, 'Education', 0.50, 489, 'Perfect for school lunches and on-the-go hydration. Every sip supports education in Aratiufa.', NULL, '2026-03-23 21:28:54'),
(2, 'New Dawn Daily', '500ml', 3.00, 'Both', 0.75, 445, 'Your daily hydration companion. Supports both Education and Medical funds with every bottle.', NULL, '2026-03-23 21:28:54'),
(3, 'New Dawn Family', '1L', 5.00, 'Medical', 1.25, 182, 'Family size bottle perfect for sharing. Supports mothers\' health and medical emergencies.', NULL, '2026-03-23 21:28:54'),
(4, 'New Dawn Home', '5L', 12.00, 'Both', 3.00, 200, 'Bulk size for home and cooking. Maximum impact for your community.', NULL, '2026-03-23 21:28:54');

-- --------------------------------------------------------

--
-- Stand-in structure for view `product_rating_summary`
-- (See below for the actual view)
--
CREATE TABLE `product_rating_summary` (
`product_id` int(11)
,`product_name` varchar(100)
,`capacity` varchar(20)
,`price` decimal(10,2)
,`avg_rating` decimal(14,4)
,`review_count` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `purchase_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `purchase_date` datetime DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('Pending','Completed','Failed','Simulated') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`purchase_id`, `user_id`, `purchase_date`, `total_amount`, `payment_status`) VALUES
(1, 1, '2026-03-23 21:28:54', 7.00, 'Completed'),
(2, 2, '2026-03-23 21:28:54', 17.00, 'Completed'),
(3, 7, '2026-04-13 20:01:03', 3.00, 'Completed'),
(4, 7, '2026-04-13 20:32:58', 10.00, 'Completed'),
(5, 8, '2026-04-13 21:04:46', 500.00, 'Completed'),
(6, 8, '2026-04-14 15:25:32', 3.00, 'Completed'),
(7, 9, '2026-04-14 22:49:46', 55.00, 'Completed'),
(8, 4, '2026-04-15 20:01:12', 10.00, 'Completed'),
(9, 10, '2026-04-23 21:18:47', 10.00, 'Completed'),
(10, 10, '2026-05-16 22:43:24', 36.00, 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_items`
--

CREATE TABLE `purchase_items` (
  `item_id` int(11) NOT NULL,
  `purchase_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL CHECK (`quantity` > 0),
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_items`
--

INSERT INTO `purchase_items` (`item_id`, `purchase_id`, `product_id`, `quantity`, `subtotal`) VALUES
(1, 1, 1, 2, 4.00),
(2, 1, 2, 1, 3.00),
(3, 2, 3, 1, 5.00),
(4, 2, 4, 1, 12.00),
(5, 3, 2, 1, 3.00),
(6, 4, 3, 1, 5.00),
(7, 4, 2, 1, 3.00),
(8, 4, 1, 1, 2.00),
(9, 5, 3, 100, 500.00),
(10, 6, 2, 1, 3.00),
(11, 7, 3, 11, 55.00),
(12, 8, 1, 5, 10.00),
(13, 9, 1, 5, 10.00),
(14, 10, 3, 6, 30.00),
(15, 10, 2, 2, 6.00);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text NOT NULL,
  `date_posted` datetime DEFAULT current_timestamp(),
  `last_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `product_id`, `rating`, `comment`, `date_posted`, `last_updated`) VALUES
(1, 1, 1, 5, 'Perfect size for my kids\' lunchboxes. Love that it helps education!', '2026-03-23 21:28:54', NULL),
(2, 1, 2, 4, 'Great water, refreshing taste. Will buy again.', '2026-03-23 21:28:54', NULL),
(3, 2, 3, 5, 'Supporting mothers while getting clean water? This is what we need in PNG!', '2026-03-23 21:28:54', NULL),
(4, 2, 4, 5, 'The 5L bottle lasts our family a week. Highly recommend.', '2026-03-23 21:28:54', NULL),
(5, 3, 1, 4, 'Good product, fast delivery. The impact tracking is transparent.', '2026-03-23 21:28:54', NULL),
(6, 10, 1, 4, 'Wow! New Dawn Spring is more than just a Business, it is a beacon of hope to struggling people in Goroka. But i will give it a 4 star in terms of delivery time.', '2026-04-29 10:59:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `address` text NOT NULL,
  `contact` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `reg_date` datetime DEFAULT current_timestamp(),
  `avatar` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `phone`, `location`, `gender`, `address`, `contact`, `email`, `password`, `reg_date`, `avatar`, `bio`, `profile_photo`, `role`) VALUES
(1, 'John Doe', NULL, NULL, 'Male', 'Goroka Town, EHP', '71234567', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-03-23 21:28:54', NULL, NULL, NULL, 'user'),
(2, 'Jane Smith', NULL, NULL, 'Female', 'Aratiufa Village, EHP', '72345678', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-03-23 21:28:54', NULL, NULL, NULL, 'user'),
(3, 'Peter Kila', NULL, NULL, 'Male', 'Goroka Heights, EHP', '73456789', 'peter@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-03-23 21:28:54', NULL, NULL, NULL, 'user'),
(4, 'Robert Namane', '72295995', 'Aratiufa Village, Goroka, Eastern Highlands Province', 'Male', 'Goroka, Garden street', '72295995', 'robertnamane7@gmail.com', '$2y$10$7pUwwD3MI1Yeu2ZzVUL7xuOCo/HrOnaoxgSBE0Q9.Iy6cIZsb.hd.', '2026-03-23 22:23:50', NULL, 'I am the willing to rise against corruption, poverty and crime. To what i can for my country, rather than expecting what the government can do for me. Let the Dawn Begin.', 'assets/uploads/profiles/user_4_1776224713.gif', 'user'),
(5, 'Wesley KIL', NULL, NULL, 'Male', 'Mt Hagen, Kagamuka', '78893982', 'kilwesley0@gmail.com', '$2y$10$P1GIhbT5Onx7jA38a2BGZuNVRTuIU.VP484KSM.BcRJ3PRhv00n.e', '2026-03-24 14:30:47', NULL, NULL, NULL, 'user'),
(6, 'Lockyer Bagi', '-??J', 'Asaro, Eastern Highlands Province', 'Male', 'Kenemba International', '81554510', 'bagilockyer@gmail.com', '$2y$10$O/0KxVtmh74Jo88H8TSjX.6Jqv2gamYI/BgAAR4FLGc6doW8ET4ZO', '2026-03-25 20:39:36', NULL, 'Kindness to others is the rent you pay here on earth.', NULL, 'user'),
(7, 'Nicholas Tesla', NULL, NULL, 'Male', 'Kavieng, New Ireland Province.', '72394934', 'nicholastesla100@gmail.com', '$2y$10$FqbSu2/8oe27hRx0CUEyDePsU49eI3zEYhqKfqa5pRIeUP1lCcwbm', '2026-04-13 19:41:45', NULL, NULL, 'assets/uploads/profiles/user_7_1776073406.jpg', 'user'),
(8, 'Peter Parker', NULL, NULL, 'Male', 'New York, USA', '86353534', 'muhamadali@gmail.com', '$2y$10$3Hs1rhtKq9xMmAbiOsnZVu6dK6VqAxwD5pwovdMtIWgIukBhOrftm', '2026-04-13 20:59:17', NULL, NULL, 'assets/uploads/profiles/user_8_1776078049.jpg', 'user'),
(9, 'Ruma Bero', NULL, NULL, 'Male', 'Kagua Erave, Southern Highlands Province, PNG', '70129250', 'rumajohnbero@gmail.com', '$2y$10$XetsBNxkl5UUx5Vv/klFzOKmChPeK6LFljooty9dmV8NmqxUg7N4W', '2026-04-14 22:45:27', NULL, NULL, '', 'user'),
(10, 'Emmanuel Hitson', NULL, NULL, 'Male', 'Kotiufa, Goroka EHP', '74472764', 'emmanuel123@gmail.com', '$2y$10$.1YlELKig170/JtYDDYxN.oMwDJO01K54vQUKZUNnGV4a/AUrTHfe', '2026-04-23 21:14:55', NULL, NULL, 'assets/uploads/profiles/user_10_1779149337.png', 'user'),
(12, 'System Administrator', NULL, NULL, 'Male', 'Goroka', '70000000', 'admin@newdawnsprings.com', 'password123', '2026-05-19 00:16:11', NULL, NULL, NULL, 'admin');

-- --------------------------------------------------------

--
-- Stand-in structure for view `user_impact_summary`
-- (See below for the actual view)
--
CREATE TABLE `user_impact_summary` (
`user_id` int(11)
,`full_name` varchar(100)
,`email` varchar(100)
,`total_education` decimal(32,2)
,`total_medical` decimal(32,2)
,`total_impact` decimal(32,2)
,`total_orders` bigint(21)
);

-- --------------------------------------------------------

--
-- Structure for view `product_rating_summary`
--
DROP TABLE IF EXISTS `product_rating_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `product_rating_summary`  AS SELECT `p`.`product_id` AS `product_id`, `p`.`product_name` AS `product_name`, `p`.`capacity` AS `capacity`, `p`.`price` AS `price`, coalesce(avg(`r`.`rating`),0) AS `avg_rating`, count(`r`.`review_id`) AS `review_count` FROM (`products` `p` left join `reviews` `r` on(`p`.`product_id` = `r`.`product_id`)) GROUP BY `p`.`product_id` ;

-- --------------------------------------------------------

--
-- Structure for view `user_impact_summary`
--
DROP TABLE IF EXISTS `user_impact_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `user_impact_summary`  AS SELECT `u`.`user_id` AS `user_id`, `u`.`full_name` AS `full_name`, `u`.`email` AS `email`, coalesce(sum(case when `ir`.`fund_type` = 'Education' then `ir`.`amount` else 0 end),0) AS `total_education`, coalesce(sum(case when `ir`.`fund_type` = 'Medical' then `ir`.`amount` else 0 end),0) AS `total_medical`, coalesce(sum(`ir`.`amount`),0) AS `total_impact`, count(distinct `p`.`purchase_id`) AS `total_orders` FROM ((`users` `u` left join `impact_records` `ir` on(`u`.`user_id` = `ir`.`user_id`)) left join `purchases` `p` on(`u`.`user_id` = `p`.`user_id`)) GROUP BY `u`.`user_id` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `impact_records`
--
ALTER TABLE `impact_records`
  ADD PRIMARY KEY (`impact_id`),
  ADD KEY `purchase_id` (`purchase_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_fund` (`fund_type`),
  ADD KEY `idx_date` (`recorded_date`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `idx_category` (`impact_category`),
  ADD KEY `idx_price` (`price`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`purchase_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_date` (`purchase_date`),
  ADD KEY `idx_status` (`payment_status`);

--
-- Indexes for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `idx_purchase` (`purchase_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `idx_product` (`product_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_rating` (`rating`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_reg_date` (`reg_date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `impact_records`
--
ALTER TABLE `impact_records`
  MODIFY `impact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `purchase_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `purchase_items`
--
ALTER TABLE `purchase_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `impact_records`
--
ALTER TABLE `impact_records`
  ADD CONSTRAINT `impact_records_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`purchase_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `impact_records_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD CONSTRAINT `purchase_items_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`purchase_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
