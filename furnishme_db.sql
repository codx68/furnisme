-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 04:58 AM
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
-- Database: `furnishme_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(120) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `phone`, `email`, `message`, `created_at`) VALUES
(1, 'Korbin Ryo', '1231321321321fgdhjkjhhgf', 'korbinryo@gmail.com', 'saadfgghgdsffm,jhgfgfghgjk,jmh', '2026-12-09 12:18:22'),
(2, 'Korbin Ryo', '2332432', 'korbinryo@gmail.com', 'dfsvdvxcv', '2026-12-09 12:21:52');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(120) NOT NULL,
  `customer_email` varchar(120) NOT NULL,
  `shipping_address` text NOT NULL,
  `promo_code` varchar(40) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `customer_email`, `shipping_address`, `promo_code`, `subtotal`, `discount_amount`, `total_amount`, `created_at`) VALUES
(3, NULL, 'Korbin Ryo', 'korbinryo@gmail.com', 'dsfgdhjkk', NULL, 225.00, 0.00, 225.00, '2026-12-09 12:17:48');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(120) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `unit_price`, `quantity`) VALUES
(4, 3, 1, 'Flexible Lounge Chair', 140.00, 1),
(5, 3, 7, 'Compact Side Table', 85.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `excerpt` text NOT NULL,
  `image` varchar(255) NOT NULL DEFAULT 'image/blog-1.jpg',
  `author` varchar(100) NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `excerpt`, `image`, `author`, `created_at`) VALUES
(1, 'interior styling tips #1', 'Discover how warm neutral tones, natural wood textures, and balanced lighting transform small spaces.', 'image/blog-1.jpg', 'admin', '2026-12-09 12:14:02'),
(2, 'interior styling tips #2', 'Pair a compact sofa with a corner table and warm lamp to keep your living room open and cozy.', 'image/blog-2.jpg', 'admin', '2026-12-09 12:14:02'),
(3, 'interior styling tips #3', 'Set up an ergonomic desk and supportive chair to boost focus in any home workspace.', 'image/blog/blog_1796819064_f110cb04.jpg', 'admin', '2026-12-09 12:14:02');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `category` varchar(80) NOT NULL,
  `room_type` varchar(60) NOT NULL DEFAULT 'living room',
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `rating` int(11) DEFAULT 5,
  `reviews_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `room_type`, `price`, `image`, `rating`, `reviews_count`, `created_at`, `description`) VALUES
(1, 'Flexible Lounge Chair', 'office chair', 'living room', 140.00, 'image/product-1.png', 5, 50, '2026-12-08 14:42:47', NULL),
(2, 'Modern Velvet Sofa', 'house sofa', 'living room', 290.00, 'image/product-2.png', 5, 34, '2026-12-08 14:42:47', NULL),
(3, 'Nordic Working Desk', 'house sofa', 'office', 185.00, 'image/product-3.png', 4, 28, '2026-12-08 14:42:47', NULL),
(4, 'Minimalist Corner Table', 'corner table', 'living room', 95.00, 'image/product-4.png', 5, 19, '2026-12-08 14:42:47', NULL),
(5, 'Ergonomic Studio Chair', 'office chair', 'office', 160.00, 'image/product-5.png', 5, 41, '2026-12-08 14:42:47', NULL),
(6, 'Oak Dining & Work Table', 'working table', 'dining', 220.00, 'image/product-6.png', 4, 16, '2026-12-08 14:42:47', NULL),
(7, 'Compact Side Table', 'corner table', 'bedroom', 85.00, 'image/product-7.png', 5, 23, '2026-12-08 14:42:47', NULL),
(8, 'Modern Tall Wardrobe', 'house sofa', 'bedroom', 340.00, 'image/product-8.png', 5, 12, '2026-12-08 14:42:47', NULL),
(10, 'Light Luxury Wardrobe', 'new wardrobe', 'living room', 350.00, 'image/products/products_1796820187_4e156ee0.png', 5, 0, '2026-12-09 12:43:07', 'Full Customization Service: Supports full customization from samples, designs, and minor adjustments to meet specific needs.'),
(11, 'Door Wardrobe', 'new wardrobe', 'living room', 300.00, 'image/products/products_1796820270_22cf3c40.png', 5, 0, '2026-12-09 12:44:30', 'Eco-Friendly Materials: Uses E0/Enf/F4 Star certified materials ensuring high environmental protection standards.'),
(12, 'Executive Office Desk', 'working table', 'living room', 250.00, 'image/products/products_1796820505_022da53e.png', 5, 0, '2026-12-09 12:48:25', NULL),
(13, 'Luxury Office Table', 'working table', 'living room', 400.00, 'image/products/products_1796820592_63510211.png', 5, 0, '2026-12-09 12:49:52', NULL),
(14, 'Littus Lazy Susan', 'corner table', 'living room', 150.00, 'image/products/products_1796820729_fc3ed401.png', 5, 0, '2026-12-09 12:52:09', NULL),
(15, 'Luxury Leather Recliner', 'office chair', 'living room', 245.00, 'image/products/products_1796820892_a970bb0f.png', 5, 0, '2026-12-09 12:54:52', NULL),
(16, 'Versatile Luxury Wardrobe', 'new wardrobe', 'living room', 450.00, 'image/products/products_1796821049_4311ba64.png', 5, 0, '2026-12-09 12:57:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(120) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `subscribed_at`) VALUES
(2, 'korbinryo@gmail.com', '2026-12-09 12:17:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `created_at`) VALUES
(2, 'Korbin Ryo', 'korbinryo@gmail.com', '$2y$10$dWQEUbxGL8EyPW7Jqc6Oh.GYhzXyYD86visx/m6JP7zSPnrUKkC72', '2026-12-09 12:18:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_items_order` (`order_id`),
  ADD KEY `fk_items_product` (`product_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
