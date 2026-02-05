-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 05, 2026 at 05:34 PM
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
-- Database: `shop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `email` varchar(100) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_packages` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` varchar(50) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending',
  `journey_date` date NOT NULL DEFAULT '2024-01-01'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `name`, `number`, `email`, `method`, `address`, `total_packages`, `total_price`, `placed_on`, `payment_status`, `journey_date`) VALUES
(43, 16, 'shruti', '34567890', 'shrutijpatil007@gmail.com', 'PhonePe', 'Flat No. 13, 23wert lane, nashik, maharashtra, india - 12345', 'Konkan (1) ', 12000, '2025-04-02', 'pending', '2025-04-19'),
(44, 16, 'SAKSHI', '8180864733', 'sjp@gmail.com', 'PhonePe', 'Flat No. B-2, 23wert lane, nashik, maharashtra, india - 12123', 'Nashik (1) ', 8000, '2025-04-03', 'completed', '2025-04-05'),
(45, 16, 'SAKSHI', '1236547893', 'sjp@gmail.com', 'PhonePe', 'Flat No. xyz, 23wert lane, nashik, Maharashtra, india - 123654', 'Nashik (1) ', 8000, '2025-04-03', '', '2025-04-03'),
(46, 16, 'SAKSHI', '123456677', 'sjp@gmail.com', 'PhonePe', 'Flat No. B-2, 23wert lane, nashik, Maharashtra, india - 1234', 'Mumbai (1) ', 15000, '2025-04-03', 'pending', '2025-04-04'),
(47, 16, 'tdrt', '25565555555', 'sjp@gmail.com', 'PhonePe', 'Flat No. yiyiybby97y, 23wert lane, NASHIK, MAHARASHTRA, India - 422401', 'Konkan (1) ', 12000, '2025-04-21', 'completed', '2025-05-02'),
(48, 16, 'patil sakshi jaywant', '08180974044', 'sakshijpatil04@gmail.com', 'Paytm', 'Flat No. Venkatesh row-house B2, donwade road, vijaynagar, devlali camp, Nashik-422401, Maharashtra., Vijay Nagar, NASHIK, Maharashtra, India - 422401', 'Nashik (1) ', 8000, '2026-02-05', 'pending', '2026-02-06');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `quantity` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `pid`, `name`, `price`, `quantity`, `image`) VALUES
(129, 14, 16, 'lavendor rose', 13, 1, 'lavendor rose.jpg'),
(130, 14, 18, 'red tulipa', 11, 1, 'red tulipa.jpg'),
(131, 14, 15, 'cottage rose', 15, 1, 'cottage rose.jpg'),
(132, 15, 13, 'pink rose', 10, 1, 'pink roses.jpg'),
(133, 15, 15, 'cottage rose', 15, 1, 'cottage rose.jpg'),
(134, 15, 16, 'lavendor rose', 13, 3, 'lavendor rose.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `user_id`, `name`, `email`, `number`, `message`) VALUES
(14, 16, 'sakshi', 'sjp@gmail.com', '23457652356', 'hiii.! I had great experience being your customer.\r\nthank you.!'),
(15, 16, 'shruti', 'shrutijpatil007@gmail.com', '263215657', 'Had a wonderful experience throughout the journey. Loved the services.');

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `details` varchar(500) NOT NULL,
  `price` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `name`, `details`, `price`, `image`) VALUES
(13, 'Nashik', 'The city of Nashik has various spiritual significance also known as the \"spiritual heart of Maharashtra\", historical sites, forts, etc.\r\nIt is known as the \"Wine capital\".\r\n\r\n* Tourist travellers have to be present at Nashik road\r\n   railway station at 10:00 am on the of beginning of \r\n   journey.\r\n* Tour will be for 2 days and 1 night.\r\n* This package includes accomodation (hotel) facility, \r\n   transport mode as bus.(Can customize services as well).', 8000, 'nashik1.jpg'),
(15, 'Mumbai', 'Mumbai is the capital of Maharashtra. Mumbai is know as the \"city of dreams\" and is home BOLLYWOOD, the Indian film industry. Famous attractions are:\r\n1.Bandra Worli Sea Link\r\n2.Chhatrapati Shivaji Terminus\r\n3.Marine Drive\r\n\r\n* Tourist travellers have to be present at CST\r\n   railway station at 10:00 am on the of beginning of \r\n   journey.\r\n* Tour will be for 2 days and 1 night.\r\n* This package includes accomodation (hotel) facility, \r\n   transport mode as bus.(Can customize services as well).', 15000, 'mumbai.jpg'),
(16, 'Nagpur', 'Nagpur is called as the Nagpur capital of Maharashtra. Commonly associated with the delectable juicy varieties of oranges. There are various attractions in the city like:\r\n1. Deekshabhoomi stupa      2. Sitabuldi fort\r\n3. Tadoba-Andhari tiger reserves\r\n4. Japanese rose garden\r\n* Tourist travellers have to be present at nagpur\r\n   railway station at 10:00 am on the of beginning of \r\n   journey.\r\n* Tour will be for 2 days and 1 night.\r\n* This package includes hotel,  \r\n  transport facilities.', 14000, 'nagpur.jpg'),
(17, 'Pune', 'Pune is known as the educational center , vibrant cultural festivals and thriving IT sector of Maharashtra. Various famous places here are:\r\n1. Aga khan place\r\n2. Shaniwar wada\r\n3. Sinhagad fort\r\n4. Dagdusheth halwai ganpati temple\r\n5. Phoenix market city\r\n* Tourist travellers have to be present at pune central\r\n   railway station at 10:00 am on the of beginning of \r\n   journey.\r\n* Tour will be for 2 days and 1 night.\r\n* This package includes hotel, transport mode as bus.', 18000, 'pune.jpg'),
(18, 'Konkan', 'The Konkan region has always been a matter of low profile mostly because of its regional isolation. Trade in the Konkan remained confined only to the west coast.\r\nKonkan is a region in Maharashtra that is known for its beaches, lush greenery, and prominent forts. This article will help you plan your trip to Konkan.\r\n\r\n* Tourist travellers have to be present at konkan main\r\n   railway station at 10:00 am on the of beginning of \r\n   journey. \r\n* Tour will be for 3 days and 2 night.\r\n', 12000, 'konkan.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `selected_services` text NOT NULL,
  `journey_date` date NOT NULL,
  `total_bill` int(11) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `user_id`, `destination`, `selected_services`, `journey_date`, `total_bill`, `status`) VALUES
(41, 16, 'Nashik', 'Hotel: Nashik Vineyard Lodge, Transport: Car', '2025-04-03', 1850, 'completed'),
(51, 16, 'Nashik', 'Hotel: Nashik Vineyard Lodge, Transport: Car', '2025-04-05', 1950, 'pending'),
(54, 16, 'Nashik', 'Hotel: Holy City Inn, Transport: Car', '2025-04-03', 3700, 'pending'),
(55, 16, 'Mumbai', 'Hotel: Mumbai Metro Inn, Transport: Car', '2025-04-04', 1900, 'pending'),
(56, 16, 'Mumbai', 'Hotel: Mumbai Metro Inn, Transport: Car', '2025-04-04', 1900, 'pending'),
(57, 16, 'Mumbai', 'Hotel: Mumbai Metro Inn, Transport: Car', '2025-04-04', 1900, 'pending'),
(58, 16, 'Konkan', 'Hotel: Konkan Beach Resort, Transport: Car', '2025-04-22', 14400, 'pending'),
(59, 16, 'Pune', 'Hotel: Deccan Comfort Stay, Transport: Car', '2026-02-06', 3800, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`) VALUES
(10, 'admin A', 'admin01@gmail.com', '698d51a19d8a121ce581499d7b701668', 'admin'),
(14, 'user A', 'user01@gmail.com', '698d51a19d8a121ce581499d7b701668', 'user'),
(15, 'user B', 'user02@gmail.com', '698d51a19d8a121ce581499d7b701668', 'user'),
(16, 'sakshi', 'sjp@gmail.com', '202cb962ac59075b964b07152d234b70', 'user'),
(17, 'prachi dipak dashpute', 'prachidash@gmail.com', '3cf1a06eb6b51092c22920ae550088e7', 'user'),
(18, 'renuka ', 'rk@gmail.com', '432f45b44c432414d2f97df0e5743818', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=182;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
