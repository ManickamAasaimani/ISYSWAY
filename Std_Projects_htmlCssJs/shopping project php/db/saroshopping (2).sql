-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 11, 2025 at 07:17 AM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 7.4.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `saroshopping`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(20) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `quantity` int(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(2, 'John Doe', 'johndoe@example.com', 'Product Inquiry', 'I would like to know more about your latest products.', '2025-03-11 06:17:02'),
(3, 'Sarah Lee', 'sarah@example.com', 'Order Issue', 'My recent order was delayed. Can you provide an update?', '2025-03-11 06:17:02'),
(4, 'Michael Smith', 'michael@example.com', 'Payment Concern', 'I was charged twice for my last purchase. Please assist.', '2025-03-11 06:17:02'),
(5, 'Emma Brown', 'emma@example.com', 'Collaboration Request', 'I am interested in partnering with your company for a business venture.', '2025-03-11 06:17:02'),
(6, 'David Johnson', 'david@example.com', 'Technical Support', 'I am facing issues logging into my account. Can you help?', '2025-03-11 06:17:02');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int(5) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(20) DEFAULT NULL,
  `pwd` varchar(20) DEFAULT NULL,
  `repwd` varchar(20) DEFAULT NULL,
  `number` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `name`, `email`, `pwd`, `repwd`, `number`) VALUES
(1, 'Praveen', 'praveen@example.com', 'pass123', 'pass123', '9876543210'),
(2, 'John', 'john@example.com', 'john123', 'john123', '8765432109'),
(3, 'Alice', 'alice@example.com', 'alice123', 'alice123', '7654321098'),
(4, 'Bob', 'bob@example.com', 'bob123', 'bob123', '6543210987'),
(5, 'Charlie', 'charlie@example.com', 'charlie123', 'charlie123', '5432109876'),
(43, ' nivetha', ' nivetha@gmail.com', ' 12345', ' 12345', '1234567898');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `phone`, `address`, `payment_method`, `total_price`, `order_date`) VALUES
(1, 'kadal', 'kadal@gmail.com', '6380190949', 'thanjavur', 'Cash on Delivery', '0.00', '2025-03-11 05:56:36'),
(2, 'kadal', 'kadal@gmail.com', '6380190949', 'thanjavur', 'Cash on Delivery', '0.00', '2025-03-11 05:58:01'),
(3, 'rose', 'rose@gmail.com', '6380190949', 'kovai', 'PayPal', '0.00', '2025-03-11 05:58:50'),
(4, 'rose', 'rose@gmail.com', '6380190949', 'kovai', 'PayPal', '0.00', '2025-03-11 05:58:56');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(5) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`) VALUES
(43, 'boAt Bassheads', '199', 'ele-2.webp'),
(44, 'boAt Airdopes ', '499', 'ele-4.jpg'),
(45, 'JBL Flip 5 Wireless', '699', 'ele-6.webp'),
(46, 'Astigo Remote', '299', 'ele-7.webp'),
(47, 'HP Laptop 15s', '19999', 'lap-2.jpg'),
(48, 'ASUS VivoBook 15', '29999', 'lap-3.webp'),
(49, 'Lenovo IdeaPad', '28888', 'lap-1.jpg'),
(50, 'Oppo F25 1Pro 5G', '22999', 'ph-4.webp'),
(51, 'Glaxy A35 5G', '15999', 'ph-2.webp'),
(52, 'Galaxy', '55', 'ph-6.webp'),
(55, 'laptop', '20', 'lap-3.webp'),
(56, 'laptop redme', '55', 'ele-6.webp'),
(57, 'asus-laptop', '55', 'lap-3.webp');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=163;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
