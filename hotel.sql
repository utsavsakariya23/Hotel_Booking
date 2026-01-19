-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 24, 2025 at 08:17 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `amenities`
--

CREATE TABLE `amenities` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `display_order` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `amenities`
--

INSERT INTO `amenities` (`id`, `name`, `description`, `image_path`, `display_order`) VALUES
(1, 'river', 'Relax in our elegant pool area, surrounded by lush greenery and comfortable loungers. Enjoy refreshing dips and attentive poolside service for a truly serene escape.', 'index/pool3.webp', 1),
(2, 'Outdoor Area', 'Unwind in our relaxing outdoor area, featuring comfortable seating and scenic views for a peaceful escape.', 'index/hotel-7885138_1280.webp', 2),
(3, 'Gym', 'Stay active in our state-of-the-art gym, equipped with modern fitness equipment and designed for all levels of workout.', 'index/Amenities-Gym.webp', 3),
(4, 'Garden', 'Stroll through our beautifully landscaped garden, a peaceful oasis filled with lush greenery and vibrant flowers, perfect for relaxation and reflection.', 'index/garden.jpg', 4),
(5, 'Children\'s Area', 'Our children\'s area offers a safe and fun environment with engaging activities and play zones, perfect for young guests to explore and enjoy.', 'index/children-area.avif', 5);

-- --------------------------------------------------------

--
-- Table structure for table `booking_reviews`
--

CREATE TABLE `booking_reviews` (
  `id` int NOT NULL,
  `booking_id` int NOT NULL,
  `room_id` int DEFAULT NULL,
  `user_id` int NOT NULL,
  `rating` tinyint NOT NULL,
  `review` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `booking_reviews`
--

INSERT INTO `booking_reviews` (`id`, `booking_id`, `room_id`, `user_id`, `rating`, `review`, `created_at`) VALUES
(2, 10, 9, 18, 5, 'good services', '2025-04-18 13:53:47');

-- --------------------------------------------------------

--
-- Table structure for table `booking_rooms`
--

CREATE TABLE `booking_rooms` (
  `id` int NOT NULL,
  `booking_id` int NOT NULL,
  `room_id` int NOT NULL,
  `status` enum('booked','checked_in','checked_out','cancelled') NOT NULL DEFAULT 'booked'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int NOT NULL,
  `code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `discount_type` enum('percentage','fixed_amount') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `min_subtotal` decimal(10,2) DEFAULT NULL COMMENT 'Minimum booking amount required',
  `max_discount` decimal(10,2) DEFAULT NULL COMMENT 'Maximum discount amount (for percentage discounts)',
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `usage_limit` int DEFAULT NULL COMMENT 'Total number of times coupon can be used',
  `user_usage_limit` int DEFAULT '1' COMMENT 'How many times a single user can use this',
  `room_type_restriction` json DEFAULT NULL COMMENT 'JSON array of room type IDs this applies to',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL COMMENT 'Admin user who created this',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `description`, `discount_type`, `discount_value`, `min_subtotal`, `max_discount`, `start_date`, `end_date`, `usage_limit`, `user_usage_limit`, `room_type_restriction`, `is_active`, `created_at`, `created_by`, `updated_at`) VALUES
(2, 'WELCOME50', 'New customer discount - $50 off', 'percentage', 50.00, NULL, NULL, '2025-04-01 00:00:00', '2025-12-31 23:59:00', NULL, 1, '[1, 7]', 1, '2025-04-18 17:10:35', NULL, '2025-04-18 18:12:02');

-- --------------------------------------------------------

--
-- Table structure for table `coupon_usage`
--

CREATE TABLE `coupon_usage` (
  `id` int NOT NULL,
  `coupon_id` int NOT NULL,
  `booking_id` int DEFAULT NULL COMMENT 'Links to room_bookings or event_bookings',
  `event_booking_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `discount_amount` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL COMMENT 'Amount before discount',
  `used_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cuisine_section`
--

CREATE TABLE `cuisine_section` (
  `id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `bullet_points` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cuisine_section`
--

INSERT INTO `cuisine_section` (`id`, `title`, `description`, `image_path`, `bullet_points`) VALUES
(1, 'Explore Our Finest Cuisines', 'Discover a world of exquisite tastes and elegant presentation. From dining experiences to intricate designs, our spaces provide the perfect setting for a memorable meal. Our range of cuisines offers something for everyone, blending traditional flavors with modern techniques.', 'index/design-and-detailing.png', '[{\"title\": \"Authentic International Cuisine\", \"description\": \"A blend of global flavors to excite your palate\"}, {\"title\": \"Locally Sourced Ingredients\", \"description\": \"Fresh and sustainable, supporting local farmers\"}, {\"title\": \"Exquisite Dining Spaces\", \"description\": \"Perfect for intimate dinners or grand celebrations\"}, {\"title\": \"Dedicated Culinary Team\", \"description\": \"Bringing passion and expertise to every dish\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `event_bookings`
--

CREATE TABLE `event_bookings` (
  `id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `purpose` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `guests` int NOT NULL,
  `event_date` date NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `venue_id` int DEFAULT NULL,
  `additional_info` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_bookings`
--

INSERT INTO `event_bookings` (`id`, `name`, `phone`, `email`, `purpose`, `guests`, `event_date`, `check_in_date`, `check_out_date`, `venue_id`, `additional_info`, `subtotal`, `discount`, `total`, `payment_method`, `created_at`, `user_id`) VALUES
(6, 'utsav', '7474747474', 'utsavsakariya05@gmail.com', 'Wedding', 100, '2025-04-24', '2025-04-25', '2025-04-26', 9, 'No', 1000000.00, 0.00, 1000000.00, '0', '2025-04-24 14:40:32', 32),
(7, 'utsav', '7474747474', 'utsavsakariya05@gmail.com', 'Wedding', 100, '2025-04-26', '2025-04-26', '2025-04-27', 9, '', 1000000.00, 0.00, 1000000.00, '0', '2025-04-24 16:09:06', 32),
(8, 'utsav', '7474747474', 'utsavsakariya23@gmail.com', 'Wedding', 100, '2025-04-24', '2025-04-25', '2025-04-26', 9, '', 1000000.00, 0.00, 1000000.00, '0', '2025-04-24 16:09:44', 32),
(11, 'utsav', '7474747474', 'rutvik@gmail.com', 'Corporate Event', 1, '2025-04-25', '2025-04-27', '2025-04-28', 9, '', 10000.00, 0.00, 10000.00, 'razorpay', '2025-04-24 18:46:34', 32),
(12, 'bhavesh', '7474747474', 'utsavsakariya05@gmail.com', 'Birthday', 100, '2025-04-24', '2025-04-25', '2025-04-26', 7, '', 0.00, 0.00, 0.00, 'razorpay', '2025-04-24 18:47:13', 32),
(13, 'utsav', '7474747474', 'rutvik@gmail.com', 'Birthday', 100, '2025-04-24', '2025-04-25', '2025-04-26', 7, '', 6000.00, 0.00, 6000.00, 'razorpay', '2025-04-24 18:47:48', 32),
(14, 'utsav', '7474747474', 'utsavsakariya05@gmail.com', 'Birthday', 100, '2025-04-25', '2025-04-26', '2025-04-27', 9, '', 10000.00, 0.00, 10000.00, 'razorpay', '2025-04-24 18:49:44', 32),
(15, 'bhavesh', '7474747474', 'rutvik@gmail.com', 'Birthday', 1, '2025-04-24', '2025-04-25', '2025-04-26', 9, '', 10000.00, 0.00, 10000.00, 'razorpay', '2025-04-24 18:52:16', 32),
(24, 'harsh', '7474747474', 'utsavsakariya05@gmail.com', 'Corporate Event', 1, '2025-04-24', '2025-04-25', '2025-04-26', 9, '', 10000.00, 0.00, 10000.00, 'razorpay', '2025-04-24 19:39:06', 32),
(27, 'utsav', '7474747474', 'rutvik@gmail.com', 'Corporate Event', 100, '2025-04-24', '2025-04-26', '2025-04-27', 9, '', 10000.00, 5000.00, 5000.00, 'razorpay', '2025-04-24 19:57:45', 32),
(28, 'bhavesh', '7474747474', 'utsavsakariya23@gmail.com', 'Birthday', 1, '2025-04-25', '2025-04-26', '2025-04-27', 9, '', 10000.00, 5000.00, 5000.00, 'razorpay', '2025-04-24 20:05:03', 32),
(29, 'rutvik', '7474747474', 'utsavsakariya23@gmail.com', 'Birthday', 1, '2025-04-24', '2025-04-25', '2025-04-26', 8, '', 20000.00, 10000.00, 10000.00, 'razorpay', '2025-04-24 20:07:17', 32),
(30, 'sakariya utsav', '7474747474', 'utsavsakariya23@gmail.com', 'Birthday', 500, '2025-04-24', '2025-04-24', '2025-04-25', 8, '', 20000.00, 10000.00, 10000.00, 'razorpay', '2025-04-24 20:08:28', 32);

-- --------------------------------------------------------

--
-- Table structure for table `footer_content`
--

CREATE TABLE `footer_content` (
  `id` int NOT NULL,
  `about_section` text COLLATE utf8mb4_general_ci NOT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `contact_phone` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `contact_location` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `facebook_link` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `instagram_link` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `twitter_link` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `newsletter_text` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `footer_bottom_text` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_content`
--

INSERT INTO `footer_content` (`id`, `about_section`, `contact_email`, `contact_phone`, `contact_location`, `facebook_link`, `instagram_link`, `twitter_link`, `newsletter_text`, `footer_bottom_text`, `created_at`, `updated_at`) VALUES
(1, 'Our company is dedicated to providing high-quality products and excellent customer service. We believe in sustainability and innovation in everything we do.', 'contact@example.com', '+1 (555) 123-4567', '123 Main Street, City, Country', 'https://facebook.com/yourpage', 'https://instagram.com/yourpage', 'https://twitter.com/yourpage', 'Subscribe to our newsletter for updates and offers', '© 2023 Mariote Hotels. All Rights Reserved.', '2025-04-17 11:14:31', '2025-04-24 18:17:20');

-- --------------------------------------------------------

--
-- Table structure for table `homepage_slides`
--

CREATE TABLE `homepage_slides` (
  `id` int NOT NULL,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alt_text` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `display_order` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homepage_slides`
--

INSERT INTO `homepage_slides` (`id`, `image_path`, `alt_text`, `display_order`, `is_active`) VALUES
(1, 'images/MAIN.jpg', 'Hotel Main Entrance', 1, 1),
(2, 'images/front.png', 'Hotel Front View', 2, 1),
(3, 'images/loby.webp', 'Hotel Lobby', 3, 1),
(4, 'images/poolside-1.png', 'Pool Area', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `hotel_sections`
--

CREATE TABLE `hotel_sections` (
  `id` int NOT NULL,
  `section_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `display_order` int DEFAULT '0',
  `additional_fields` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel_sections`
--

INSERT INTO `hotel_sections` (`id`, `section_name`, `title`, `description`, `image_path`, `display_order`, `additional_fields`) VALUES
(1, 'lobby', 'The Grand hall', 'Welcome to The Marriott Hotel, where elegance meets comfort. Our grand lobby, with its high ceilings, large windows, and plush seating, creates an inviting atmosphere bathed in natural light. A magnificent chandelier adds sophistication, while our attentive concierge team is ready to assist with any needs.', 'index/lobby.png', 1, NULL),
(2, 'banquet', 'Luxury Banquet', 'The Marriott Hotel embodies luxury with its grand columns, gilded details, and sparkling chandeliers, creating a regal ambiance. Its interiors showcase exquisite craftsmanship, from hand-carved moldings to lavish marble flooring.', 'index/leela-palace-kempinski-bangalore-bangalore-india-108556-2.webp', 2, NULL),
(3, 'bar', 'Luxury Bar', 'Step into the regal splendor of The Marriott Lounge, where grandeur meets indulgence in a setting adorned with gilded chandeliers, hand-carved mahogany, and plush velvet seating.', 'index/bar.jpg', 3, NULL),
(4, 'dining', 'Elegant Dinner', 'Step into a world of culinary sophistication, Experience culinary sophistication with expertly crafted dishes made from the finest ingredients. Indulge in luxury, exquisite flavors, and impeccable presentation with every course.', 'index/Culinary.jpg.webp', 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_token`
--

CREATE TABLE `password_token` (
  `id` int NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `otp` int NOT NULL,
  `created_at` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  `otp_attempts` int NOT NULL DEFAULT '0',
  `last_resend` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_token`
--

INSERT INTO `password_token` (`id`, `email`, `otp`, `created_at`, `expires_at`, `otp_attempts`, `last_resend`) VALUES
(1, 'virat@gmail.com', 427868, '2025-04-06 09:37:27', '2025-04-06 09:52:27', 0, '2025-04-06 04:07:27'),
(5, 'rutvikshira111@gmail.com', 289538, '2025-04-06 12:00:00', '2025-04-06 12:15:00', 0, '2025-04-06 10:00:00'),
(21, 'rutvikzapadiya111@gmail.com', 980980, '2025-04-06 15:31:09', '2025-04-06 15:46:09', 0, '2025-04-06 13:31:09'),
(22, 'rutvikzapadiya111@gmail.com', 316504, '2025-04-06 15:31:59', '2025-04-06 15:46:59', 0, '2025-04-06 13:31:59');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int NOT NULL,
  `booking_id` int DEFAULT NULL,
  `guest_name` varchar(100) NOT NULL,
  `room_type` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_mode` enum('Cash','Credit Card','Debit Card','Bank Transfer','Online Payment','Other') NOT NULL,
  `discount` decimal(10,2) DEFAULT '0.00',
  `invoice_no` varchar(50) NOT NULL,
  `payment_date` datetime NOT NULL,
  `status` enum('Paid','Pending','Cancelled','Refunded') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `event_booking_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `features` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `total_quantity` int NOT NULL DEFAULT '100',
  `available_quantity` int NOT NULL DEFAULT '100'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `title`, `description`, `price`, `image`, `features`, `created_at`, `total_quantity`, `available_quantity`) VALUES
(1, 'maharaja suit', 'King Bed\r\nInternet\r\nSofa Bed\r\nBathtub\r\nRain Shower', 1000.00, 'Card Deluxe-Room.jpg', 'WIFI,TV,AC,BALCONY', '2025-04-05 17:17:27', 100, 100),
(7, 'luxury suite', 'King Bed\r\nInternet\r\nSofa Bed\r\nBathtub\r\nRain Shower', 600.00, 'Card Luxury Suite.jpg', 'WIFI,TV,AC,BALCONY', '2025-04-07 12:20:59', 100, 100),
(8, 'single room', 'King Bed\r\nBathtub\r\nRain Shower', 200.00, 'Card Maharaja-Suite .jpg', 'WIFI,TV,AC,BALCONY', '2025-04-07 19:21:14', 100, 100),
(9, 'double bed room', 'Dounle Bed\r\nInternet\r\nSofa Bed\r\nBathtub\r\nRain Shower', 500.00, 'Card Royal-Suite.jpg', 'WIFI,TV,AC,BALCONY', '2025-04-07 19:22:21', 100, 100);

-- --------------------------------------------------------

--
-- Table structure for table `room_bookings`
--

CREATE TABLE `room_bookings` (
  `id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `num_persons` int NOT NULL,
  `num_rooms` int NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `room_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `payment_method` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `subtotal` int NOT NULL,
  `discount` int NOT NULL,
  `total` int NOT NULL,
  `created_at` datetime NOT NULL,
  `user_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_bookings`
--

INSERT INTO `room_bookings` (`id`, `name`, `phone`, `email`, `num_persons`, `num_rooms`, `check_in_date`, `check_out_date`, `room_type`, `payment_method`, `status`, `subtotal`, `discount`, `total`, `created_at`, `user_id`) VALUES
(57, 'sakariya utsav', '8989566556', 'utsavsakariya05@gmail.com', 1, 1, '2025-04-24', '2025-04-25', 'maharaja suit', 'Razorpay', 'Confirmed', 1000, 0, 1000, '2025-04-24 23:42:58', 32),
(58, 'utsav', '8989566556', 'rutvik@gmail.com', 1, 1, '2025-04-24', '2025-04-26', 'luxury suite', 'Razorpay', 'Confirmed', 1200, 0, 1200, '2025-04-24 23:45:52', 32),
(59, 'utsav', '8989566556', 'utsavsakariya05@gmail.com', 1, 1, '2025-04-25', '2025-04-28', 'double bed room', 'Razorpay', 'Confirmed', 1500, 0, 1500, '2025-04-24 23:50:24', 32),
(60, 'bhavesh', '7878787878', 'hsolanki344@rku.ac.in', 1, 1, '2025-04-24', '2025-04-25', 'maharaja suit', 'Razorpay', 'Confirmed', 1000, 0, 1000, '2025-04-24 23:53:57', 32),
(61, 'harsh', '7878787878', 'rutvik@gmail.com', 1, 1, '2025-04-24', '2025-04-26', 'luxury suite', 'Razorpay', 'Confirmed', 1200, 600, 600, '2025-04-25 01:06:37', 32),
(62, 'harsh', '7878787878', 'rutvik@gmail.com', 1, 1, '2025-04-24', '2025-04-26', 'luxury suite', 'Razorpay', 'Confirmed', 1200, 600, 600, '2025-04-25 01:07:38', 32),
(63, 'harsh', '7878787878', 'rutvik@gmail.com', 1, 1, '2025-04-24', '2025-04-26', 'luxury suite', 'Razorpay', 'Confirmed', 1200, 600, 600, '2025-04-25 01:07:42', 32),
(64, 'harsh', '7878787878', 'rutvik@gmail.com', 1, 1, '2025-04-24', '2025-04-26', 'luxury suite', 'Razorpay', 'Confirmed', 1200, 600, 600, '2025-04-25 01:07:45', 32),
(65, 'bhavesh', '7878787878', 'hsolanki344@rku.ac.in', 1, 1, '2025-04-24', '2025-04-25', 'double bed room', 'Razorpay', 'Confirmed', 500, 250, 250, '2025-04-25 01:08:19', 32),
(66, 'sakariya utsav', '8989566556', 'utsavsakariya05@gmail.com', 1, 1, '2025-04-25', '2025-04-26', 'single room', 'Razorpay', 'Confirmed', 200, 100, 100, '2025-04-25 01:29:42', 32);

-- --------------------------------------------------------

--
-- Table structure for table `room_types`
--

CREATE TABLE `room_types` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `display_order` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_types`
--

INSERT INTO `room_types` (`id`, `name`, `description`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Single Room', NULL, 1, 1, '2025-04-07 16:59:21', '2025-04-07 16:59:21'),
(2, 'Double Room', NULL, 2, 1, '2025-04-07 17:36:48', '2025-04-07 17:36:48'),
(3, 'Standard Room', NULL, 3, 1, '2025-04-07 17:37:37', '2025-04-07 17:37:37'),
(4, 'Luxury Room', NULL, 4, 1, '2025-04-07 17:38:03', '2025-04-07 17:38:03'),
(5, 'Maharaja Suite', NULL, 5, 1, '2025-04-07 17:38:54', '2025-04-07 17:38:54');

-- --------------------------------------------------------

--
-- Table structure for table `tblusers`
--

CREATE TABLE `tblusers` (
  `id` int NOT NULL,
  `FullName` varchar(100) DEFAULT NULL,
  `MobileNumber` char(10) DEFAULT NULL,
  `EmailId` varchar(255) NOT NULL,
  `Password` varchar(100) DEFAULT NULL,
  `RegDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `is_verified` tinyint(1) DEFAULT '0',
  `role` varchar(10) NOT NULL DEFAULT 'user',
  `profile_image` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblusers`
--

INSERT INTO `tblusers` (`id`, `FullName`, `MobileNumber`, `EmailId`, `Password`, `RegDate`, `UpdationDate`, `is_verified`, `role`, `profile_image`) VALUES
(18, 'bhavesh', '9898989898', 'utsavsakariya05@gmail.com', '8c52e07735b7babf3dad3c2b35fac711', '2025-04-07 00:08:50', '2025-04-17 13:56:53', 1, 'admin', '680108a5e7acf.jpg'),
(29, 'bhavesh', '9313321048', 'rutvikshira26@gmail.com', '4f2128596cdf410b4ebde135a40e330e', '2025-04-07 06:40:54', '2025-04-07 08:38:46', 1, 'user', NULL),
(30, 'Rutvik Shira', '9313321047', 'rutvikshira86@gmail.com', '$2y$10$xrHwxELpUaGJF05cspHON.JgprVcT/byp1YsHwFJEtpo0o1KwrZ/C', '2025-04-07 07:24:26', NULL, 1, 'user', NULL),
(31, 'Rutvik Shira', '9313321047', 'rutvikshira66@gmail.com', '$2y$10$yZQ3c5XuhaVc4DzSZORHNemzWgByR9Z6DgkrCyOF5ZHuHafaWqqVm', '2025-04-07 08:41:32', NULL, 1, 'user', NULL),
(32, 'SHIRA VIRAT RAJESHBHAI', '9313321047', 'utsavsakariya23@gmail.com', '8c52e07735b7babf3dad3c2b35fac711', '2025-04-23 04:29:49', '2025-04-24 13:55:27', 1, 'user', '680a42cf2f027.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser_verification`
--

CREATE TABLE `tbluser_verification` (
  `id` int NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbluser_verification`
--

INSERT INTO `tbluser_verification` (`id`, `email`, `token`, `created_at`, `expires_at`) VALUES
(1, 'rutvikzapadiya@gmail.com', '8d59326dd7cf0f65ab0f77eac87297b409a01792784dcc1a53dab220bdc3dd1f3cad2f2eb8796f8192642d3c3b45113cc3ff', '2025-04-06 21:54:21', '2025-04-07 18:24:21'),
(2, 'rudanisoham@gmail.com', '34c1a6d63cb0b7ad3ff5ff44ed2c4d67cd155bd077a4486167e3fd0426d35c8d16a7780bf74cf54dfe864f53fe94e6c77591', '2025-04-06 23:44:43', '2025-04-07 20:14:43'),
(3, 'ybvyas786@gmail.com', '3924f7e13a758559fc5ccc36dc4e143fd1598b7eeccf341bcffc97c2f9be7fdc9bae5028ddf91de27c6d2a0b4951083726ba', '2025-04-06 23:46:51', '2025-04-07 20:16:51'),
(5, 'ybvyas786@gmail.com', 'c73eed81d687d6cf7bb84e584e5468c6764b81f93154bee0a2fc9b41876f0e042c7863239110b035a2a4864e8d28d559ee00', '2025-04-07 02:01:15', '2025-04-07 22:31:15'),
(12, 'rutvikshira86@gmail.com', 'df438f318d4c3e8ae754da1a946e42dd93802d804d3029077159585b0a8d340394e184510840cb929836d92ef8c72dcd592f', '2025-04-07 09:51:45', '2025-04-08 06:21:45');

-- --------------------------------------------------------

--
-- Table structure for table `user_enquiries`
--

CREATE TABLE `user_enquiries` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('pending','replied') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `reply_message` varchar(2000) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `replied_by` int DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_enquiries`
--

INSERT INTO `user_enquiries` (`id`, `name`, `email`, `subject`, `message`, `status`, `reply_message`, `replied_by`, `replied_at`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'John Doe', 'john@example.com', 'Product Inquiry', 'I would like to know more about your premium water bottles.', 'pending', NULL, NULL, NULL, '2025-04-17 11:16:49', '2025-04-17 11:16:49', NULL),
(2, 'Jane Smith', 'jane@example.com', 'Order Issue', 'My order #12345 hasn\'t arrived yet.', 'replied', 'htyhthyhhhhhjt', NULL, '2025-04-17 11:23:50', '2025-04-17 11:16:49', '2025-04-17 11:23:50', NULL),
(3, 'Mike Johnson', 'mike@example.com', 'Return Request', 'I need to return a defective product.', 'replied', 'rhethhdffbxfg', NULL, '2025-04-17 11:23:58', '2025-04-17 11:16:49', '2025-04-17 11:23:58', NULL),
(4, 'Sarah Williams', 'sarah@example.com', 'Wholesale Inquiry', 'Do you offer discounts for bulk orders?', 'pending', NULL, NULL, NULL, '2025-04-17 11:16:49', '2025-04-17 11:16:49', NULL),
(5, 'utsav', 'utsavsakariya05@gmail.com', 'Support', 'sdssdffgdgdfgdfgd', 'replied', 'fbfhfhgjhggn', NULL, '2025-04-17 11:53:53', '2025-04-17 11:52:05', '2025-04-17 11:53:53', NULL),
(6, 'utsav', 'utsavsakariya05@gmail.com', 'Feedback', 'fghghghgchgjgjgjcgjcghjcghj', 'replied', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', NULL, '2025-04-17 12:22:41', '2025-04-17 12:17:26', '2025-04-17 12:22:41', NULL),
(7, 'harsh', 'hsolanki344@rku.ac.in', 'Support', 'hii i done payment but not conform my booking', 'replied', 'we will see that', NULL, '2025-04-24 09:33:47', '2025-04-24 09:33:25', '2025-04-24 09:33:47', NULL),
(8, 'utsav', 'utsavsakariya05@gmail.com', 'Booking Question', 'can i get early check', 'replied', 'yes of cource you get early check', NULL, '2025-04-24 09:36:01', '2025-04-24 09:35:30', '2025-04-24 09:36:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `venue_amenities_mapping`
--

CREATE TABLE `venue_amenities_mapping` (
  `id` int NOT NULL,
  `venue_id` int NOT NULL,
  `amenity_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venue_amenities_mapping`
--

INSERT INTO `venue_amenities_mapping` (`id`, `venue_id`, `amenity_id`) VALUES
(10, 7, 3),
(11, 7, 4),
(12, 7, 1),
(13, 7, 2),
(14, 8, 1),
(15, 8, 2),
(16, 8, 3),
(17, 8, 4);

-- --------------------------------------------------------

--
-- Table structure for table `wedding_amenities`
--

CREATE TABLE `wedding_amenities` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `icon_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wedding_amenities`
--

INSERT INTO `wedding_amenities` (`id`, `name`, `icon_path`) VALUES
(1, 'On-site AV Services', 'wedding/On-site-Av services.png'),
(2, 'Custom Personalized Touches', 'wedding/Custom.png'),
(3, 'Catering', 'wedding/Catering.png'),
(4, 'Internet', 'wedding/internet.webp');

-- --------------------------------------------------------

--
-- Table structure for table `wedding_cta`
--

CREATE TABLE `wedding_cta` (
  `id` int NOT NULL,
  `small_title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `main_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `button_text` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Contact us',
  `button_link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'contact_us.php'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wedding_cta`
--

INSERT INTO `wedding_cta` (`id`, `small_title`, `main_title`, `description`, `image_path`, `button_text`, `button_link`) VALUES
(1, 'Capture the Memories', 'Start Planning bhavesh Wedding Here', 'Finalize your wedding details while our expert planners handle everything else. Share your vision with us, and we\'ll be in touch to bring your dream day to life.', 'wedding/dedicated-team.jpg', 'Contact us', 'contact_us.php');

-- --------------------------------------------------------

--
-- Table structure for table `wedding_hero`
--

CREATE TABLE `wedding_hero` (
  `id` int NOT NULL,
  `video_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subtitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `button_text` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Explore More',
  `is_active` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wedding_hero`
--

INSERT INTO `wedding_hero` (`id`, `video_path`, `title`, `subtitle`, `button_text`, `is_active`) VALUES
(1, 'about_us/weddings.mp4', 'Celebrate Your Special Day', 'Experience unparalleled elegance and breathtaking venues for weddings and occasions.', 'Explore More', 1),
(2, 'about_us/weddings.mp4', 'Celebrate Your Special Day', 'Experience unparalleled elegance and breathtaking venues for weddings and occasions.', 'Explore More', 1);

-- --------------------------------------------------------

--
-- Table structure for table `wedding_intro`
--

CREATE TABLE `wedding_intro` (
  `id` int NOT NULL,
  `small_title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `main_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stats` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wedding_intro`
--

INSERT INTO `wedding_intro` (`id`, `small_title`, `main_title`, `description`, `image_path`, `stats`) VALUES
(1, 'Luxury & Elegance', 'Host Your Dream Wedding', 'Experience timeless beauty with our grand ballrooms, scenic outdoor spaces, and personalized services to make your special day truly unforgettable.', 'wedding/cermany.webp', '[{\"label\": \"Exclusive Venues\", \"number\": \"15+\"}, {\"label\": \"sqft Banquet Space\", \"number\": \"50k\"}, {\"label\": \"Guest Capacity\", \"number\": \"2k+\"}, {\"label\": \"Catering & Service\", \"number\": \"5-Star\"}]'),
(2, 'Luxury & Elegance', 'Host Your Dream Wedding', 'Experience timeless beauty with our grand ballrooms, scenic outdoor spaces, and personalized services to make your special day truly unforgettable.', 'wedding/cermany.webp', '[{\"label\": \"Exclusive Venues\", \"number\": \"15+\"}, {\"label\": \"sqft Banquet Space\", \"number\": \"50k\"}, {\"label\": \"Guest Capacity\", \"number\": \"2k+\"}, {\"label\": \"Catering & Service\", \"number\": \"5-Star\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `wedding_venues`
--

CREATE TABLE `wedding_venues` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wedding_venues`
--

INSERT INTO `wedding_venues` (`id`, `name`, `image`, `description`, `price`, `created_at`) VALUES
(7, 'The Grand Ballroom', 'wedding/card_1 The Grand Ballroom.jpg', 'A luxurious venue ideal for grand wedding celebrations.', 6000.00, '2025-04-08 06:05:07'),
(8, 'The Ralston Ballroom', 'wedding/card_2 The Ralston Ballroom.jpg', 'Perfect for elegant gatherings with a historic charm.', 20000.00, '2025-04-08 06:05:07'),
(9, 'Sunset Court', 'wedding/card_3 The Sunset Court.jpg', 'An open-air venue offering a romantic sunset view.', 10000.00, '2025-04-08 06:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `welcome_content`
--

CREATE TABLE `welcome_content` (
  `id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `video_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `welcome_content`
--

INSERT INTO `welcome_content` (`id`, `title`, `description`, `video_path`, `updated_at`) VALUES
(1, 'Welcome ', 'Dynasty Hotels, a hallmark of elegance and refinement since 1992. From its beginnings as a boutique establishment, Dynasty Hotels has flourished into a distinguished collection of properties, each embodying a unique blend of timeless luxury and contemporary sophistication.', 'images/index1.mp4', '2025-04-08 06:46:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `amenities`
--
ALTER TABLE `amenities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking_reviews`
--
ALTER TABLE `booking_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `fk_booking_reviews_rooms` (`room_id`);

--
-- Indexes for table `booking_rooms`
--
ALTER TABLE `booking_rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `is_active` (`is_active`,`start_date`,`end_date`);

--
-- Indexes for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `coupon_id` (`coupon_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `coupon_usage_ibfk_4` (`event_booking_id`);

--
-- Indexes for table `cuisine_section`
--
ALTER TABLE `cuisine_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_bookings`
--
ALTER TABLE `event_bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_content`
--
ALTER TABLE `footer_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_slides`
--
ALTER TABLE `homepage_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotel_sections`
--
ALTER TABLE `hotel_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_token`
--
ALTER TABLE `password_token`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_no` (`invoice_no`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `event_booking_id` (`event_booking_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_bookings`
--
ALTER TABLE `room_bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_types`
--
ALTER TABLE `room_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblusers`
--
ALTER TABLE `tblusers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbluser_verification`
--
ALTER TABLE `tbluser_verification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_enquiries`
--
ALTER TABLE `user_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `venue_amenities_mapping`
--
ALTER TABLE `venue_amenities_mapping`
  ADD PRIMARY KEY (`id`),
  ADD KEY `venue_id` (`venue_id`),
  ADD KEY `amenity_id` (`amenity_id`);

--
-- Indexes for table `wedding_amenities`
--
ALTER TABLE `wedding_amenities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wedding_cta`
--
ALTER TABLE `wedding_cta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wedding_hero`
--
ALTER TABLE `wedding_hero`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wedding_intro`
--
ALTER TABLE `wedding_intro`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wedding_venues`
--
ALTER TABLE `wedding_venues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `welcome_content`
--
ALTER TABLE `welcome_content`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `amenities`
--
ALTER TABLE `amenities`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `booking_reviews`
--
ALTER TABLE `booking_reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_rooms`
--
ALTER TABLE `booking_rooms`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cuisine_section`
--
ALTER TABLE `cuisine_section`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `event_bookings`
--
ALTER TABLE `event_bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `footer_content`
--
ALTER TABLE `footer_content`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `homepage_slides`
--
ALTER TABLE `homepage_slides`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hotel_sections`
--
ALTER TABLE `hotel_sections`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `password_token`
--
ALTER TABLE `password_token`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `room_bookings`
--
ALTER TABLE `room_bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `room_types`
--
ALTER TABLE `room_types`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblusers`
--
ALTER TABLE `tblusers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbluser_verification`
--
ALTER TABLE `tbluser_verification`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user_enquiries`
--
ALTER TABLE `user_enquiries`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `venue_amenities_mapping`
--
ALTER TABLE `venue_amenities_mapping`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `wedding_amenities`
--
ALTER TABLE `wedding_amenities`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wedding_cta`
--
ALTER TABLE `wedding_cta`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wedding_hero`
--
ALTER TABLE `wedding_hero`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wedding_intro`
--
ALTER TABLE `wedding_intro`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wedding_venues`
--
ALTER TABLE `wedding_venues`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `welcome_content`
--
ALTER TABLE `welcome_content`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_reviews`
--
ALTER TABLE `booking_reviews`
  ADD CONSTRAINT `booking_reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tblusers` (`id`),
  ADD CONSTRAINT `booking_reviews_ibfk_2` FOREIGN KEY (`booking_id`) REFERENCES `room_bookings` (`id`),
  ADD CONSTRAINT `fk_booking_reviews_rooms` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);

--
-- Constraints for table `booking_rooms`
--
ALTER TABLE `booking_rooms`
  ADD CONSTRAINT `booking_rooms_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `room_bookings` (`id`),
  ADD CONSTRAINT `booking_rooms_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);

--
-- Constraints for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  ADD CONSTRAINT `coupon_usage_ibfk_1` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`),
  ADD CONSTRAINT `coupon_usage_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `tblusers` (`id`),
  ADD CONSTRAINT `coupon_usage_ibfk_3` FOREIGN KEY (`booking_id`) REFERENCES `room_bookings` (`id`),
  ADD CONSTRAINT `coupon_usage_ibfk_4` FOREIGN KEY (`event_booking_id`) REFERENCES `event_bookings` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `room_bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`event_booking_id`) REFERENCES `event_bookings` (`id`);

--
-- Constraints for table `user_enquiries`
--
ALTER TABLE `user_enquiries`
  ADD CONSTRAINT `user_enquiries_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tblusers` (`id`),
  ADD CONSTRAINT `user_enquiries_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `tblusers` (`id`);

--
-- Constraints for table `venue_amenities_mapping`
--
ALTER TABLE `venue_amenities_mapping`
  ADD CONSTRAINT `venue_amenities_mapping_ibfk_1` FOREIGN KEY (`venue_id`) REFERENCES `wedding_venues` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `venue_amenities_mapping_ibfk_2` FOREIGN KEY (`amenity_id`) REFERENCES `wedding_amenities` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
