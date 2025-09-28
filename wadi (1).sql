-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 12, 2025 at 10:11 AM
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
-- Database: `wadi`
--

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `namee` varchar(100) NOT NULL,
  `emaill` varchar(100) NOT NULL,
  `messagee` text NOT NULL,
  `timetamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `namee`, `emaill`, `messagee`, `timetamp`) VALUES
(14, 'omar', 'omar@gmail.com', 'ikujyudthgrsefds', '2025-05-16 20:16:38'),
(15, 'hussam', 'omar@gmail.com', 'sedretgdf', '2025-05-16 20:17:12'),
(16, 'omar', 'omar@gmail.com', 'fsdxz', '2025-05-16 20:17:38'),
(17, '', '', '', '2025-05-27 21:34:21');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `src` varchar(100) NOT NULL,
  `page` varchar(100) NOT NULL,
  `timetamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `link` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `name`, `src`, `page`, `timetamp`, `link`) VALUES
(1, 'pic1', 'Image/pic12.jpg', 'index', '2025-05-13 18:29:58', NULL),
(2, 'pic2', 'Image/pic22.jpg', 'index', '2025-05-13 18:45:14', 'null'),
(3, 'pic3', 'Image/pic32.jpg', 'index', '2025-05-13 18:45:14', 'null'),
(4, 'pic4', 'Image/pic42.jpg', 'index', '2025-05-13 18:45:14', 'null'),
(5, 'pic5', 'Image/pic52.jpg', 'index', '2025-05-13 18:45:14', 'null'),
(6, 'pic6', 'Image/corrugate.jpg', 'indexHeader', '2025-05-13 18:45:14', 'product.php#Corrugated Carton'),
(7, 'pic7', 'Image/delox1.jpg', 'indexHeader', '2025-05-13 18:45:14', 'product.php#Duplex Carton'),
(8, 'logo', 'Image/Design-removebg-preview.png', 'navBar', '2025-05-20 21:36:15', 'null'),
(12, 'CartImage', 'Image/CartImage.jpg', 'cart', '2025-05-21 13:42:19', 'null'),
(13, 'pic11', 'Image/Corgate12.jpg', 'prouductCorr1', '2025-05-29 18:10:49', NULL),
(14, 'pic12', 'Image/corg125.jpg', 'prouductCorr1', '2025-05-29 18:12:48', NULL),
(15, 'pic13', 'Image/pic236.jpg', 'prouductCorr1', '2025-05-29 18:13:42', NULL),
(16, 'pic14', 'Image/corg123.jpg', 'prouductCorr1', '2025-05-29 18:14:10', NULL),
(17, 'pic15', 'Image/pic235.jpg', 'productCorr2', '2025-05-29 18:15:59', NULL),
(18, 'pic16', 'Image/pic2222.jpg', 'productCorr2', '2025-05-29 18:15:59', NULL),
(19, 'pic17', 'Image/pic237.jpg', 'productCorr2', '2025-05-29 18:17:02', NULL),
(20, 'pic18', 'Image/pic879.jpg', 'productCorr3', '2025-05-29 18:17:02', NULL),
(21, 'pic19', 'Image/corg124.jpg', 'productCorr3', '2025-05-29 18:17:52', NULL),
(22, 'pic20', 'Image/pic234.jpg', 'productCorr3', '2025-05-29 18:17:52', NULL),
(23, 'pic21', 'Image/pic123.jpg', 'productDup1', '2025-05-29 18:18:48', NULL),
(24, 'pic22', 'Image/pic124.jpg', 'productDup1', '2025-05-29 18:18:48', NULL),
(25, 'pic23', 'Image/pic125.jpg', 'productDup1', '2025-05-29 18:25:16', NULL),
(26, 'pic24', 'Image/pic4652.jpg', 'productDup1', '2025-05-29 18:25:16', NULL),
(27, 'pic25', 'Image/pic7777.jpg', 'productDup1', '2025-05-29 18:25:16', NULL),
(28, 'pic26', 'Image/du123.jpg', 'productDup2', '2025-05-29 18:25:16', NULL),
(29, 'pic27', 'Image/pic128.jpg', 'productDup2', '2025-05-29 18:25:16', NULL),
(30, 'pic28', 'Image/pic127.jpg', 'productDup2', '2025-05-29 18:25:16', NULL),
(31, 'pic29', 'Image/pic8888.jpg', 'productDup2', '2025-05-29 18:25:16', NULL),
(32, 'pic30', 'Image/34.jpg', 'productDup2', '2025-05-29 18:25:16', NULL),
(33, 'pic31', 'Image/pic4455.jpg', 'productDup3', '2025-05-29 18:25:16', NULL),
(34, 'pic32', 'Image/37.jpg', 'productDup3', '2025-05-29 18:25:16', NULL),
(35, 'pic33', 'Image/pic5656.jpg', 'productDup3', '2025-05-29 18:25:16', NULL),
(36, 'pic34', 'Image/pic999.jpg', 'productDup3', '2025-05-29 18:25:16', NULL),
(37, 'pic35', 'Image/pic42.jpg', 'productDup3', '2025-05-29 18:25:16', NULL),
(39, 'renwable', 'Image/_92157567_pmgraphic_creditericasimekslonikertnc.jpg', 'index', '2025-06-11 22:12:34', 'null'),
(40, 'renwable', 'Image/_92157567_pmgraphic_creditericasimekslonikertnc.jpg', 'index', '2025-06-11 22:13:22', 'null');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `additional_details` text DEFAULT NULL,
  `corrugated_layer` varchar(20) DEFAULT NULL,
  `corr_quantity` int(11) DEFAULT NULL,
  `corr_length` float DEFAULT NULL,
  `corr_width` float DEFAULT NULL,
  `corr_height` float DEFAULT NULL,
  `corr_printing_style` varchar(50) DEFAULT NULL,
  `corr_color` varchar(50) DEFAULT NULL,
  `corr_file` varchar(255) DEFAULT NULL,
  `corr_additional_design` text DEFAULT NULL,
  `duplex_size` int(11) DEFAULT NULL,
  `duplex_quantity` int(11) DEFAULT NULL,
  `duplex_printing_style` varchar(50) DEFAULT NULL,
  `duplex_color` varchar(50) DEFAULT NULL,
  `duplex_file` varchar(255) DEFAULT NULL,
  `duplex_additional_design` text DEFAULT NULL,
  `timetamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `price` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `timetamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `timetamp`, `role`) VALUES
(10, 'Hussam_Atharbeh', 'hussamatharbeh@gmail.com', '169cbb74ecefedd79e071408cc07b7b5', '2025-05-13 14:50:06', ''),
(11, 'adnan ath', 'adnan@gmail.com', '2f72f7b355fb86944fc0855e540603d2', '2025-05-16 20:49:41', ''),
(13, 'Admin', 'admin@gmail.com', 'a77c281efef36c5b8e7dbd6df6ca827f', '2025-06-11 18:13:39', 'admin'),
(23, 'Hussam', 'hussa@gmail.com', '5e4db795c8aaee7b910ebc8ce7214f8b', '2025-06-11 19:17:27', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
