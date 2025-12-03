-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 06:03 PM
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
-- Database: `florado_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 6, '2025-11-23 10:44:04', '2025-11-23 10:44:04'),
(2, 2, '2025-11-23 14:25:24', '2025-11-23 14:25:24');

-- --------------------------------------------------------

--
-- Table structure for table `cart_item`
--

CREATE TABLE `cart_item` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `city_name` varchar(512) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `city_name`) VALUES
(12, 'Ha Noi'),
(15, 'Ho Chi Minh');

-- --------------------------------------------------------

--
-- Table structure for table `collections`
--

CREATE TABLE `collections` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `collection_items`
--

CREATE TABLE `collection_items` (
  `coll_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_orders`
--

CREATE TABLE `customer_orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `receiver_fullname` varchar(255) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `order_datetime` datetime NOT NULL DEFAULT current_timestamp(),
  `estimated_arrival_datetime` datetime NOT NULL DEFAULT current_timestamp(),
  `order_destination` varchar(255) NOT NULL,
  `payment` enum('cod','internet-banking','credit-card') NOT NULL,
  `status` enum('order received','out for delivery','delivery arrived','delivery received','order cancelled') NOT NULL,
  `total_amount` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_orders`
--

INSERT INTO `customer_orders` (`order_id`, `user_id`, `receiver_fullname`, `phone`, `order_datetime`, `estimated_arrival_datetime`, `order_destination`, `payment`, `status`, `total_amount`) VALUES
(12, 2, 'Pham Van Cuong', '0123456789', '2025-11-25 23:16:20', '2025-11-26 04:16:20', 'ABCD, Tu Liem, Ha Noi', 'cod', 'order received', 228);

-- --------------------------------------------------------

--
-- Table structure for table `includes`
--

CREATE TABLE `includes` (
  `order_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `includes`
--

INSERT INTO `includes` (`order_id`, `item_id`, `quantity`) VALUES
(12, 7, 3),
(12, 16, 3),
(12, 17, 3);

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `season_category` enum('spring','summer','fall','winter') NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `in_stock` int(11) NOT NULL,
  `image_url` varchar(512) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `season_category`, `price`, `in_stock`, `image_url`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Rose (Red)', 'spring', 25, 150, '/image/rose_red.jpg', 'A classic symbol of love and beauty, highly fragrant.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(2, 'Sunflower', 'summer', 18, 90, '/image/sunflower.jpg', 'Large, bright yellow flower heads that follow the sun.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(3, 'Chrysanthemum', 'fall', 15, 210, '/image/chrysanthemum.jpg', 'Hardy, long-lasting flowers, essential for fall bouquets.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(4, 'Snowdrop', 'winter', 30, 60, '/image/snowdrop.jpg', 'A small, white, bell-shaped flower, one of the first to bloom in winter.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(5, 'Tulip (Yellow)', 'spring', 22, 180, '/image/tulip_y.jpg', 'Elegant, cup-shaped blooms in a variety of vibrant colors.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(6, 'Lavender', 'summer', 19, 110, '/image/lavender.jpg', 'Known for its calming scent and beautiful purple spikes.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(7, 'Dahlia', 'fall', 28, 75, '/image/dahlia.jpg', 'Large, showy flowers with layers of petals, popular for late summer displays.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(8, 'Camellia', 'winter', 35, 45, '/image/camellia.jpg', 'A lush, evergreen shrub with beautiful waxy winter blossoms.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(9, 'Peony', 'spring', 40, 130, '/image/peony.jpg', 'Large, rounded flowers with a strong, sweet fragrance, available in various colors.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(10, 'Marigold', 'summer', 12, 250, '/image/marigold.jpg', 'Bright, colorful flowers with velvety petals, often used in Mexican celebrations.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(11, 'Aster', 'fall', 17, 190, '/image/aster.jpg', 'Star-shaped flowers that add delicate texture to fall arrangements.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(12, 'Holly', 'winter', 20, 80, '/image/holly.jpg', 'Winter-blooming plant known for its bright red berries and spiky green leaves.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(13, 'Hyacinth', 'spring', 23, 160, '/image/hyacinth.jpg', 'Dense clusters of highly fragrant, bell-shaped flowers.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(14, 'Zinnia', 'summer', 14, 220, '/image/zinnia.jpg', 'Daisy-like flower with fine foliage, excellent for cutting gardens.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(15, 'Witch Hazel', 'fall', 32, 55, '/image/witch_hazel.jpg', 'A shrub with unique, spider-like yellow flowers that bloom late fall/winter.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(16, 'Cyclamen', 'winter', 27, 100, '/image/cyclamen.jpg', 'Tuberous plant with downward-facing petals, perfect for winter color indoors.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(17, 'Daffodil', 'spring', 21, 175, '/image/daffodil.jpg', 'Famous for its trumpet-shaped crown, often signifying new beginnings.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(18, 'Petunia', 'summer', 16, 205, '/image/petunia.jpg', 'Popular annual with brightly colored, trumpet-shaped flowers.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(19, 'Pansy', 'fall', 13, 230, '/image/pansy.jpg', 'Charming annual with \"face-like\" markings, tolerates cool weather.', '2025-11-21 15:51:58', '2025-11-22 16:26:51'),
(20, 'Hellebore', 'winter', 29, 70, '/image/hellebore.jpg', 'A cold-hardy plant with nodding, cup-shaped flowers, blooming in late winter.', '2025-11-21 15:51:58', '2025-11-22 16:26:51');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(10) UNSIGNED NOT NULL,
  `loc_name` varchar(255) NOT NULL,
  `loc_src` varchar(512) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `loc_name`, `loc_src`) VALUES
(1, 'Co Nhue St., Dong Ngac Ward, Ha Noi', 'https://www.google.com/maps/embed?pb=!1m13!1m8!1m3!1d3723.275249712965!2d105.779004!3d21.061666!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjHCsDAzJzQ0LjQiTiAxMDXCsDQ2JzQ5LjUiRQ!5e0!3m2!1sen!2sus!4v1764668605764!5m2!1sen!2sus\" width=\"400\" height=\"300\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"'),
(2, 'Nguyen Duc Canh St., Tuong Mai Ward, Ha Noi', 'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3725.1332112682385!2d105.8493499823091!3d20.987296647755123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjDCsDU5JzE0LjMiTiAxMDXCsDUxJzAyLjYiRQ!5e0!3m2!1sen!2s!4v1763648293237!5m2!1sen!2s'),
(3, 'Ly Thuong Kiet St., Tan Son Nhat Ward, Ho Chi Minh City', 'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3919.30357355224!2d106.65066507586879!3d10.788045258977613!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTDCsDQ3JzE2LjkiTiAxMDbCsDM5JzExLjciRQ!5e0!3m2!1sen!2s!4v1763638065381!5m2!1sen!2s'),
(4, 'No Trang Long St., Binh Loi Trung Ward, Ho Chi Minh City', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d979.7575788384427!2d106.6942968696192!3d10.808990016644735!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317528c19a17ec6b%3A0x22868059bfa9b15f!2zNjlBIE7GoSBUcmFuZyBMb25nLCBLaHUgcGjhu5EgMSwgQsOsbmggVGjhuqFuaCwgVGjDoG5oIHBo4buRIEjhu5MgQ2jDrSBNaW5oLCBWaWV0bmFt!5e0!3m2!1sen!2s!4v1763647849047!5m2!1sen!2s');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'user'),
(2, 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `city_id` int(11) NOT NULL,
  `ward_id` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `remember_token` varchar(255) DEFAULT NULL,
  `expiry_date` datetime DEFAULT NULL,
  `id` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`fname`, `lname`, `email`, `city_id`, `ward_id`, `address`, `password_hash`, `created_at`, `remember_token`, `expiry_date`, `id`) VALUES
('Dang', 'Bui', 'dang.bui@gmail.com', 15, 2598, '12 DQH', '$2y$10$lcTdgtjrhF6t7EhkpqgMSeWZ98HUNBW.wHu.srdw/CEjTmyO09lKC', '2025-11-18 12:06:21', NULL, NULL, 1),
('Cuong', 'Pham Van', 'phamvancuong.riley@gmail.com', 12, 55, 'ABCDE', '$2y$10$YTLYnXXuw/sDDhf6JoHtGenrtQ9/sL619FdKEudO/GNxCHYFr335C', '2025-11-20 16:56:01', NULL, NULL, 2),
('Riley', 'da Villa', 'rileydavilla@gmail.com', 15, 2580, 'Miko', '$2y$10$ZNK6MlT3b.h6VyxycG0FAeX2qgyY.AXPsUwBhF.RJP61mx2z0Pzce', '2025-11-23 17:44:04', NULL, NULL, 6),
('Minh', 'Tran Bao', 'tranbaominh@florado.com', 15, 2662, '225 Truong Chinh', '$2y$10$q7pV6.3xZzwZySjsusxHQemmksqlB7f7JBS.TTBpBfG9RXjP.8tRq', '2025-11-27 15:30:22', NULL, NULL, 9);

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `user_id` int(11) UNSIGNED NOT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(6, 1),
(9, 2);

-- --------------------------------------------------------

--
-- Table structure for table `wards`
--

CREATE TABLE `wards` (
  `id` int(11) NOT NULL,
  `ward_name` varchar(512) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wards`
--

INSERT INTO `wards` (`id`, `ward_name`, `city_id`) VALUES
(1, 'Ba Dinh', 12),
(2, 'Ngoc Ha', 12),
(3, 'Giang Vo', 12),
(4, 'Hoan Kiem', 12),
(5, 'Cua Nam', 12),
(6, 'Phu Thuong', 12),
(7, 'Hong Ha', 12),
(8, 'Tay Ho', 12),
(9, 'Bo De', 12),
(10, 'Viet Hung', 12),
(11, 'Phuc Loi', 12),
(12, 'Long Bien', 12),
(13, 'Nghia Do', 12),
(14, 'Cau Giay', 12),
(15, 'Yen Hoa', 12),
(16, 'O Cho Dua', 12),
(17, 'Lang', 12),
(18, 'Van Mieu - Quoc Tu Giam', 12),
(19, 'Kim Lien', 12),
(20, 'Dong Da', 12),
(21, 'Hai Ba Trung', 12),
(22, 'Vinh Tuy', 12),
(23, 'Bach Mai', 12),
(24, 'Vinh Hung', 12),
(25, 'Dinh Cong', 12),
(26, 'Tuong Mai', 12),
(27, 'Linh Nam', 12),
(28, 'Hoang Mai', 12),
(29, 'Hoang Liet', 12),
(30, 'Yen So', 12),
(31, 'Phuong Liet', 12),
(32, 'Khuong Dinh', 12),
(33, 'Thanh Xuan', 12),
(34, 'Soc Son', 12),
(35, 'Kim Anh', 12),
(36, 'Xa Trung Gia', 12),
(37, 'Da Phuc', 12),
(38, 'Noi Bai', 12),
(39, 'Dong Anh', 12),
(40, 'Phuc Thinh', 12),
(41, 'Thu Lam', 12),
(42, 'Thien Loc', 12),
(43, 'Vinh Thanh', 12),
(44, 'Phu Dong', 12),
(45, 'Thuan An', 12),
(46, 'Gia Lam', 12),
(47, 'Bat Trang', 12),
(48, 'Tu Liem', 12),
(49, 'Thuong Cat', 12),
(50, 'Dong Ngac', 12),
(51, 'Xuan Dinh', 12),
(52, 'Tay Tuu', 12),
(53, 'Phu Dien', 12),
(54, 'Xuan Phuong', 12),
(55, 'Tay Mo', 12),
(56, 'Dai Mo', 12),
(57, 'Thanh Tri', 12),
(58, 'Thanh Liet', 12),
(59, 'Dai Thanh', 12),
(60, 'Ngoc Hoi', 12),
(61, 'Nam Phu', 12),
(62, 'Yen Xuan', 12),
(63, 'Quang Minh', 12),
(64, 'Yen Lang', 12),
(65, 'Tien Thang', 12),
(66, 'Me Linh', 12),
(67, 'Kien Hung', 12),
(68, 'Ha Dong', 12),
(69, 'Yen Nghia', 12),
(70, 'Phu Luong', 12),
(71, 'Son Tay', 12),
(72, 'Tung Thien', 12),
(73, 'Doai Phuong', 12),
(74, 'Quang Oai', 12),
(75, 'Co Do', 12),
(76, 'Minh Chau', 12),
(77, 'Vat Lai', 12),
(78, 'Bat Bat', 12),
(79, 'Suoi Hai', 12),
(80, 'Ba Vi', 12),
(81, 'Yen Bai', 12),
(82, 'Phuc Tho', 12),
(83, 'Phuc Loc', 12),
(84, 'Hat Mon', 12),
(85, 'Xa Dan Phuong', 12),
(86, 'Lien Minh', 12),
(87, 'O Dien', 12),
(88, 'Hoai Duc', 12),
(89, 'Duong Hoa', 12),
(90, 'Son Dong', 12),
(91, 'An Khanh', 12),
(92, 'Duong Noi', 12),
(93, 'Quoc Oai', 12),
(94, 'Kieu Phu', 12),
(95, 'Xa Hung Dao', 12),
(96, 'Phu Cat', 12),
(97, 'Thach That', 12),
(98, 'Ha Bang', 12),
(99, 'Hoa Lac', 12),
(100, 'Tay Phuong', 12),
(101, 'Chuong My', 12),
(102, 'Phu Nghia', 12),
(103, 'Xuan Mai', 12),
(104, 'Quang Bi', 12),
(105, 'Tran Phu', 12),
(106, 'Hoa Phu', 12),
(107, 'Thanh Oai', 12),
(108, 'Binh Minh', 12),
(109, 'Tam Hung', 12),
(110, 'Dan Hoa', 12),
(111, 'Thuong Tin', 12),
(112, 'Hong Van', 12),
(113, 'Thuong Phuc', 12),
(114, 'Chuong Duong', 12),
(115, 'Phu Xuyen', 12),
(116, 'Phuong Duc', 12),
(117, 'Chuyen My', 12),
(118, 'Dai Xuyen', 12),
(119, 'Van Dinh', 12),
(120, 'Ung Thien', 12),
(121, 'Ung Hoa', 12),
(122, 'Hoa Xa', 12),
(123, 'My Duc', 12),
(124, 'Phuc Son', 12),
(125, 'Hong Son', 12),
(126, 'Huong Son', 12),
(2563, 'Thu Dau Mot', 15),
(2564, 'Phu Loi', 15),
(2565, 'Binh Duong', 15),
(2566, 'Phu An', 15),
(2567, 'Chanh Hiep', 15),
(2568, 'Dau Tieng', 15),
(2569, 'Minh Thanh', 15),
(2570, 'Long Hoa', 15),
(2571, 'Thanh An', 15),
(2572, 'Ben Cat', 15),
(2573, 'Tru Van Tho', 15),
(2574, 'Bau Bang', 15),
(2575, 'Chanh Phu Hoa', 15),
(2576, 'Long Nguyen', 15),
(2577, 'Tay Nam', 15),
(2578, 'Thoi Hoa', 15),
(2579, 'Hoa Loi', 15),
(2580, 'Phu Giao', 15),
(2581, 'Phuoc Thanh', 15),
(2582, 'An Long', 15),
(2583, 'Phuoc Hoa', 15),
(2584, 'Tan Uyen', 15),
(2585, 'Tan Khanh', 15),
(2586, 'Bac Tan Uyen', 15),
(2587, 'Thuong Tan', 15),
(2588, 'Vinh Tan', 15),
(2589, 'Binh Co', 15),
(2590, 'Tan Hiep', 15),
(2591, 'Di An', 15),
(2592, 'Tan Dong Hiep', 15),
(2593, 'Dong Hoa', 15),
(2594, 'Lai Thieu', 15),
(2595, 'Thuan Giao', 15),
(2596, 'An Phu', 15),
(2597, 'Thuan An', 15),
(2598, 'Binh Hoa', 15),
(2599, 'Vung Tau', 15),
(2600, 'Tam Thang', 15),
(2601, 'Rach Dua', 15),
(2602, 'Phuoc Thang', 15),
(2603, 'Long Son', 15),
(2604, 'Ba Ria', 15),
(2605, 'Long Huong', 15),
(2606, 'Tam Long', 15),
(2607, 'Ngai Giao', 15),
(2608, 'Xuan Son', 15),
(2609, 'Binh Gia', 15),
(2610, 'Chau Duc', 15),
(2611, 'Kim Long', 15),
(2612, 'Nghia Thanh', 15),
(2613, 'Ho Tram', 15),
(2614, 'Xuyen Moc', 15),
(2615, 'Bau Lam', 15),
(2616, 'Hoa Hoi', 15),
(2617, 'Hoa Hiep', 15),
(2618, 'Binh Chau', 15),
(2619, 'Long Dien', 15),
(2620, 'Long Hai', 15),
(2621, 'Dat Do', 15),
(2622, 'Phuoc Hai', 15),
(2623, 'Phu My', 15),
(2624, 'Tan Hai', 15),
(2625, 'Tan Phuoc', 15),
(2626, 'Tan Thanh', 15),
(2627, 'Chau Pha', 15),
(2628, 'Dac khu Con Dao', 15),
(2629, 'Tan Dinh', 15),
(2630, 'Sai Gon', 15),
(2631, 'Ben Thanh', 15),
(2632, 'Cau Ong Lanh', 15),
(2633, 'An Phu Dong', 15),
(2634, 'Thoi An', 15),
(2635, 'Tan Thoi Hiep', 15),
(2636, 'Trung My Tay', 15),
(2637, 'Dong Hung Thuan', 15),
(2638, 'Linh Xuan', 15),
(2639, 'Tam Binh', 15),
(2640, 'Hiep Binh', 15),
(2641, 'Thu Duc', 15),
(2642, 'Long Binh', 15),
(2643, 'Tang Nhon Phu', 15),
(2644, 'Phuoc Long', 15),
(2645, 'Long Phuoc', 15),
(2646, 'Long Truong', 15),
(2647, 'An Nhon', 15),
(2648, 'An Hoi Dong', 15),
(2649, 'An Hoi Tay', 15),
(2650, 'Go Vap', 15),
(2651, 'Hanh Thong', 15),
(2652, 'Thong Tay Hoi', 15),
(2653, 'Binh Loi Trung', 15),
(2654, 'Binh Quoi', 15),
(2655, 'Binh Thanh', 15),
(2656, 'Gia Dinh', 15),
(2657, 'Thanh My Tay', 15),
(2658, 'Tan Son Nhat', 15),
(2659, 'Tan Son Hoa', 15),
(2660, 'Bay Hien', 15),
(2661, 'Tan Hoa', 15),
(2662, 'Tan Binh', 15),
(2663, 'Tan Son', 15),
(2664, 'Tay Thanh', 15),
(2665, 'Tan Son Nhi', 15),
(2666, 'Phu Tho Hoa', 15),
(2667, 'Phu Thanh', 15),
(2668, 'Tan Phu', 15),
(2669, 'Duc Nhuan', 15),
(2670, 'Cau Kieu', 15),
(2671, 'Phu Nhuan', 15),
(2672, 'An Khanh', 15),
(2673, 'Binh Trung', 15),
(2674, 'Cat Lai', 15),
(2675, 'Xuan Hoa', 15),
(2676, 'Nhieu Loc', 15),
(2677, 'Ban Co', 15),
(2678, 'Hoa Hung', 15),
(2679, 'Dien Hong', 15),
(2680, 'Vuon Lai', 15),
(2681, 'Hoa Binh', 15),
(2682, 'Phu Tho', 15),
(2683, 'Binh Thoi', 15),
(2684, 'Minh Phung', 15),
(2685, 'Xom Chieu', 15),
(2686, 'Khanh Hoi', 15),
(2687, 'Vinh Hoi', 15),
(2688, 'Cho Quan', 15),
(2689, 'An Dong', 15),
(2690, 'Cho Lon', 15),
(2691, 'Phu Lam', 15),
(2692, 'Binh Phu', 15),
(2693, 'Binh Tay', 15),
(2694, 'Binh Tien', 15),
(2695, 'Chanh Hung', 15),
(2696, 'Binh Dong', 15),
(2697, 'Phu Dinh', 15),
(2698, 'Binh Hung Hoa', 15),
(2699, 'Binh Tan', 15),
(2700, 'Binh Tri Dong', 15),
(2701, 'Tan Tao', 15),
(2702, 'An Lac', 15),
(2703, 'Tan Hung', 15),
(2704, 'Tan Thuan', 15),
(2705, 'Phu Thuan', 15),
(2706, 'Tan My', 15),
(2707, 'Tan An Hoi', 15),
(2708, 'An Nhon Tay', 15),
(2709, 'Nhuan Duc', 15),
(2710, 'Thai My', 15),
(2711, 'Phu Hoa Dong', 15),
(2712, 'Binh My', 15),
(2713, 'Cu Chi', 15),
(2714, 'Hoc Mon', 15),
(2715, 'Dong Thanh', 15),
(2716, 'Xuan Thoi Son', 15),
(2717, 'Ba Diem', 15),
(2718, 'Tan Nhut', 15),
(2719, 'Vinh Loc', 15),
(2720, 'Tan Vinh Loc', 15),
(2721, 'Binh Loi', 15),
(2722, 'Binh Hung', 15),
(2723, 'Hung Long', 15),
(2724, 'Binh Chanh', 15),
(2725, 'Nha Be', 15),
(2726, 'Hiep Phuoc', 15),
(2727, 'Can Gio', 15),
(2728, 'Binh Khanh', 15),
(2729, 'An Thoi Dong', 15),
(2730, 'Thanh An', 15);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_item`
--
ALTER TABLE `cart_item`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `collections`
--
ALTER TABLE `collections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `collection_items`
--
ALTER TABLE `collection_items`
  ADD PRIMARY KEY (`coll_id`,`item_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `customer_orders`
--
ALTER TABLE `customer_orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `includes`
--
ALTER TABLE `includes`
  ADD PRIMARY KEY (`order_id`,`item_id`),
  ADD KEY `includes_ibfk_1` (`item_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loc_name` (`loc_name`),
  ADD UNIQUE KEY `loc_src` (`loc_src`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `wards`
--
ALTER TABLE `wards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `city_id` (`city_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart_item`
--
ALTER TABLE `cart_item`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `collections`
--
ALTER TABLE `collections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_orders`
--
ALTER TABLE `customer_orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `cart_item`
--
ALTER TABLE `cart_item`
  ADD CONSTRAINT `cart_item_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`id`),
  ADD CONSTRAINT `cart_item_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `collection_items`
--
ALTER TABLE `collection_items`
  ADD CONSTRAINT `collection_items_ibfk_1` FOREIGN KEY (`coll_id`) REFERENCES `collections` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `collection_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `includes`
--
ALTER TABLE `includes`
  ADD CONSTRAINT `includes_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `includes_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `customer_orders` (`order_id`);

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`),
  ADD CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `wards`
--
ALTER TABLE `wards`
  ADD CONSTRAINT `wards_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
