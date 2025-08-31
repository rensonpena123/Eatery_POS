-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2025 at 05:37 PM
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
-- Database: `tina_eatery`
--

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `food_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`food_id`, `name`, `price`) VALUES
(1, 'Chicken Tonkatsu', 330.00),
(2, 'Tempura Moriawase', 360.00),
(3, 'Sushi & Sashimi Platter', 450.00),
(4, 'Gyoza', 170.00),
(5, 'Ramen', 350.00),
(6, 'Okonomiyaki', 300.00),
(7, 'Takoyaki', 120.00),
(8, 'Karaage', 250.00),
(9, 'Ebi Tempura', 400.00),
(10, 'California Roll', 200.00),
(11, 'Tori Teriyaki', 280.00),
(12, 'Spicy Tuna Roll', 250.00),
(13, 'Edamame', 120.00),
(14, 'Miso Soup', 120.00),
(15, 'Agedashi Tofu', 150.00),
(16, 'Tamagoyaki', 180.00),
(17, 'Yakitori Skewers', 120.00),
(18, 'Chawanmushi', 130.00),
(19, 'Sunomono', 220.00),
(20, 'Tsukemono', 100.00),
(21, 'Ikayaki', 350.00),
(22, 'Goma-ae', 130.00),
(23, 'Hiyayakko', 110.00),
(24, 'Korokke', 150.00),
(25, 'Tamago Kake Gohan', 150.00),
(26, 'Natto with Rice', 160.00),
(27, 'Shioyaki', 350.00),
(28, 'Okayu', 120.00),
(29, 'Japanese Pancakes', 180.00),
(30, 'Onigiri', 50.00),
(31, 'Miso Soup & Rice Set', 120.00),
(32, 'Yaki Onigiri', 80.00),
(33, 'Ochazuke', 180.00),
(34, 'Soboro Don', 250.00),
(35, 'Kinpira Gobo', 120.00),
(36, 'Hiyayakko', 100.00),
(37, 'Katsu Curry', 350.00),
(38, 'Chirashi Don', 450.00),
(39, 'Beef Gyudon', 280.00),
(40, 'Udon Noodles', 250.00),
(41, 'Bento Box', 400.00),
(42, 'Soba Noodles', 200.00),
(43, 'Oyakodon', 280.00),
(44, 'Yakisoba', 250.00),
(45, 'Unagi', 500.00),
(46, 'Teriyaki Chicken Don', 280.00),
(47, 'Tori Katsu Bento', 350.00),
(48, 'Sake Don', 450.00),
(49, 'Shabu-Shabu', 1100.00),
(50, 'Sukiyaki', 700.00),
(51, 'Unagi', 600.00),
(52, 'Yakiniku', 600.00),
(53, 'Kaiseki', 1500.00),
(54, 'Nabe', 700.00),
(55, 'Tori Karaage', 250.00),
(56, 'Hamachi Kama', 500.00),
(57, 'Gindara Saikyo Yaki', 600.00),
(58, 'Saba Shioyaki', 350.00),
(59, 'Teppanyaki', 600.00),
(60, 'Donburi', 300.00),
(61, 'Mochi Ice Cream', 120.00),
(62, 'Dorayaki', 100.00),
(63, 'Matcha Cheesecake', 180.00),
(64, 'Taiyaki', 120.00),
(65, 'Yuzu Sorbet', 150.00),
(66, 'Anmitsu', 180.00),
(67, 'Hojicha Ice Cream', 120.00),
(68, 'Kakigori', 150.00),
(69, 'Warabi Mochi', 120.00),
(70, 'Castella Cake', 100.00),
(71, 'Melon Pan', 80.00),
(72, 'Sweet Potato Yokan', 120.00),
(73, 'Matcha Green Tea', 100.00),
(74, 'Sake', 300.00),
(75, 'Ramune', 80.00),
(76, 'Calpis', 80.00),
(77, 'Asahi/Kirin Beer', 150.00),
(78, 'Umeshu', 150.00),
(79, 'Hojicha Tea', 100.00),
(80, 'Amazake', 120.00),
(81, 'Genmaicha', 80.00),
(82, 'Shiso Juice', 80.00),
(83, 'Oolong Tea', 80.00),
(84, 'Yakult Soju Mix', 150.00);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `status` enum('Pending','Completed','Canceled') DEFAULT 'Pending',
  `subtotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_name`, `status`, `subtotal`, `tax`, `total`, `created_at`) VALUES
(1, 'Walk-in', 'Completed', 690.00, 82.80, 772.80, '2025-03-27 15:29:03'),
(2, 'bea', 'Completed', 620.00, 74.40, 694.40, '2025-03-27 15:43:37'),
(3, 'renson', 'Completed', 330.00, 39.60, 369.60, '2025-03-29 12:14:23'),
(4, 'riza', 'Completed', 300.00, 36.00, 336.00, '2025-03-29 12:30:07'),
(5, 'Walk-in', 'Completed', 510.00, 61.20, 571.20, '2025-03-29 12:42:29'),
(6, 'ayan', 'Pending', 350.00, 42.00, 392.00, '2025-03-29 14:41:22'),
(7, 'anthony', 'Pending', 1200.00, 144.00, 1344.00, '2025-03-29 14:55:49'),
(8, 'adrian', 'Pending', 300.00, 36.00, 336.00, '2025-03-29 15:04:35'),
(9, 'dave', 'Pending', 230.00, 27.60, 257.60, '2025-03-29 15:14:28'),
(10, 'lucky', 'Completed', 510.00, 61.20, 571.20, '2025-03-29 15:14:51'),
(11, 'Walk-in', 'Pending', 270.00, 32.40, 302.40, '2025-03-30 14:33:07');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `product_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `quantity`, `price`, `product_name`) VALUES
(1, 1, 1, 330.00, 'Chicken Tonkatsu'),
(2, 1, 1, 360.00, 'Tempura Moriawase'),
(3, 2, 1, 450.00, 'Sushi & Sashimi Platter'),
(4, 2, 1, 170.00, 'Gyoza'),
(5, 3, 1, 330.00, 'Chicken Tonkatsu'),
(6, 4, 1, 180.00, 'Tamagoyaki'),
(7, 4, 1, 120.00, 'Yakitori Skewers'),
(8, 5, 1, 160.00, 'Natto with Rice'),
(9, 5, 1, 350.00, 'Shioyaki'),
(10, 6, 1, 350.00, 'Katsu Curry'),
(11, 7, 1, 600.00, 'Yakiniku'),
(12, 7, 1, 600.00, 'Unagi'),
(13, 8, 1, 180.00, 'Matcha Cheesecake'),
(14, 8, 1, 120.00, 'Taiyaki'),
(15, 9, 1, 150.00, 'Asahi/Kirin Beer'),
(16, 9, 1, 80.00, 'Calpis'),
(17, 10, 1, 160.00, 'Natto with Rice'),
(18, 10, 1, 350.00, 'Shioyaki'),
(19, 11, 1, 120.00, 'Yakitori Skewers'),
(20, 11, 1, 150.00, 'Korokke');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `phone`, `location`, `bio`, `created_at`) VALUES
(1, 'renson', 'rensonpena@gmail.com', '0091212', 'lodlod', 'asdasdas', '2025-03-30 15:09:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`food_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `food_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
