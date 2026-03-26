-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 26, 2026 at 04:34 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tools_website`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `details` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(1, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-03 02:51:53'),
(2, 3, 'page_saved', 'Page: hridoy', '127.0.0.1', '2026-03-03 02:57:25'),
(3, 3, 'user_created', 'Created user: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-03 02:59:56'),
(4, 4, 'login', 'User logged in', '127.0.0.1', '2026-03-03 03:00:41'),
(5, 3, 'user_status_changed', 'Toggled status for user ID: 4', '127.0.0.1', '2026-03-03 03:09:57'),
(6, 3, 'user_status_changed', 'Toggled status for user ID: 4', '127.0.0.1', '2026-03-03 03:10:22'),
(7, 4, 'login', 'User logged in', '127.0.0.1', '2026-03-03 03:10:32'),
(8, 3, 'page_saved', 'Page: akash', '127.0.0.1', '2026-03-03 03:40:05'),
(9, 3, 'page_deleted', 'Page ID: 2', '127.0.0.1', '2026-03-03 03:40:31'),
(10, 3, 'page_saved', 'Page: hridoy', '127.0.0.1', '2026-03-03 03:49:01'),
(11, 3, 'logo_added', 'Added logo: MD Hridoy', '127.0.0.1', '2026-03-03 03:55:41'),
(12, 3, 'menu_saved', 'Menu: All Tools', '127.0.0.1', '2026-03-03 05:25:51'),
(13, 3, 'menu_saved', 'Menu: All Tools', '127.0.0.1', '2026-03-03 05:26:05'),
(14, 3, 'menu_saved', 'Menu: All Tools', '127.0.0.1', '2026-03-03 05:26:55'),
(15, 3, 'menu_saved', 'Menu: All Tools', '127.0.0.1', '2026-03-03 05:26:58'),
(16, 3, 'profile_updated', 'Profile updated', '127.0.0.1', '2026-03-03 05:30:52'),
(23, 3, 'menu_saved', 'Menu: asdasd', '127.0.0.1', '2026-03-03 05:48:22'),
(24, 3, 'menu_saved', 'Menu: All Tools', '127.0.0.1', '2026-03-03 05:50:22'),
(25, 3, 'menu_saved', 'Menu: asdasd', '127.0.0.1', '2026-03-03 05:50:54'),
(26, 3, 'menu_saved', 'Menu: All Tools', '127.0.0.1', '2026-03-03 05:51:14'),
(27, 3, 'menu_saved', 'Menu: Image', '127.0.0.1', '2026-03-03 05:54:49'),
(28, 3, 'menu_saved', 'Menu: fsdfsdf', '127.0.0.1', '2026-03-03 06:41:56'),
(29, 3, 'menu_saved', 'Menu: Image', '127.0.0.1', '2026-03-03 07:22:10'),
(30, 3, 'menu_saved', 'Menu: Image', '127.0.0.1', '2026-03-03 07:36:06'),
(31, 3, 'menu_saved', 'Menu: Image', '127.0.0.1', '2026-03-03 07:36:10'),
(32, 3, 'menu_saved', 'Menu: Image', '127.0.0.1', '2026-03-03 07:36:12'),
(33, 3, 'menu_saved', 'Menu: Image', '127.0.0.1', '2026-03-03 07:36:16'),
(34, 3, 'menu_saved', 'Menu: Image', '127.0.0.1', '2026-03-03 07:36:18'),
(35, 3, 'page_saved', 'Page: zdvzv', '127.0.0.1', '2026-03-03 07:36:40'),
(36, 3, 'menu_saved', 'Menu: fsdfsdf', '127.0.0.1', '2026-03-03 07:38:14'),
(37, 3, 'menu_saved', 'Menu: Akash', '127.0.0.1', '2026-03-03 07:38:54'),
(38, 3, 'page_deleted', 'Page ID: 3', '127.0.0.1', '2026-03-03 07:39:41'),
(39, 3, 'page_saved', 'Page: mmmmmm', '127.0.0.1', '2026-03-03 07:40:18'),
(40, 3, 'menu_saved', 'Menu: Akash', '127.0.0.1', '2026-03-03 07:40:43'),
(41, 3, 'menu_saved', 'Menu: Akash', '127.0.0.1', '2026-03-03 07:40:47'),
(42, 3, 'menu_saved', 'Menu: Akash', '127.0.0.1', '2026-03-03 07:40:50'),
(43, 3, 'menu_saved', 'Menu: Akash', '127.0.0.1', '2026-03-03 07:40:53'),
(44, 3, 'menu_saved', 'Menu: Akash', '127.0.0.1', '2026-03-03 07:40:58'),
(45, 3, 'menu_saved', 'Menu: Akash', '127.0.0.1', '2026-03-03 07:41:00'),
(46, 3, 'menu_saved', 'Menu: Akash', '127.0.0.1', '2026-03-03 07:41:04'),
(47, 3, 'page_saved', 'Page: mmmmmm', '127.0.0.1', '2026-03-03 07:41:50'),
(48, 3, 'page_saved', 'Page: mmmmmm', '127.0.0.1', '2026-03-03 07:43:16'),
(49, 3, 'page_saved', 'Page: mmmmmm', '127.0.0.1', '2026-03-03 07:43:52'),
(50, 3, 'page_saved', 'Page: mmmmmm', '127.0.0.1', '2026-03-03 07:47:59'),
(51, 3, 'page_saved', 'Page: mmmmmm', '127.0.0.1', '2026-03-03 07:53:31'),
(52, 3, 'page_saved', 'Page: mmmmmm', '127.0.0.1', '2026-03-03 07:56:31'),
(53, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 07:56:47'),
(54, 3, 'menu_saved', 'Menu: Home', '127.0.0.1', '2026-03-03 07:59:12'),
(55, 3, 'menu_saved', 'Menu: Home', '127.0.0.1', '2026-03-03 07:59:54'),
(56, 3, 'menu_saved', 'Menu: All Tools', '127.0.0.1', '2026-03-03 08:00:20'),
(57, 3, 'menu_saved', 'Menu: All Tools', '127.0.0.1', '2026-03-03 08:02:14'),
(58, 3, 'menu_saved', 'Menu: Image Converter', '127.0.0.1', '2026-03-03 08:02:49'),
(59, 3, 'menu_saved', 'Menu: Image Converter', '127.0.0.1', '2026-03-03 08:03:19'),
(60, 3, 'menu_saved', 'Menu: Image Converter', '127.0.0.1', '2026-03-03 08:03:22'),
(61, 3, 'menu_saved', 'Menu: Image Converter', '127.0.0.1', '2026-03-03 08:03:26'),
(62, 3, 'menu_saved', 'Menu: trrt', '127.0.0.1', '2026-03-03 08:23:10'),
(63, 3, 'menu_saved', 'Menu: dfgdg', '127.0.0.1', '2026-03-03 08:23:39'),
(64, 3, 'menu_saved', 'Menu: wetr', '127.0.0.1', '2026-03-03 08:24:20'),
(65, 3, 'page_deleted', 'Page ID: 1', '127.0.0.1', '2026-03-03 08:25:34'),
(66, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 08:26:24'),
(67, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 08:27:31'),
(68, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 08:28:35'),
(69, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 08:29:06'),
(70, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 08:30:18'),
(71, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 08:30:53'),
(72, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 08:32:34'),
(73, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 08:44:06'),
(74, 3, 'menu_saved', 'Menu: sdfsdf', '127.0.0.1', '2026-03-03 08:47:28'),
(75, 3, 'page_saved', 'Page: sdfsdf', '127.0.0.1', '2026-03-03 08:49:08'),
(76, 3, 'page_deleted', 'Page ID: 5', '127.0.0.1', '2026-03-03 08:49:22'),
(77, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-03 09:29:07'),
(78, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-03 09:42:45'),
(79, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 09:48:58'),
(80, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-03 09:50:08'),
(81, 3, 'menu_saved', 'Menu: QWEQWW', '127.0.0.1', '2026-03-03 09:53:40'),
(82, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-03 13:14:42'),
(83, 3, 'ip_blocked', 'Blocked IP: 127.0.0.1', '127.0.0.1', '2026-03-03 13:21:42'),
(84, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-03 13:21:50'),
(85, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-03 23:34:54'),
(86, 3, 'logo_deleted', 'Logo ID: 1', '127.0.0.1', '2026-03-03 23:35:18'),
(87, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-04 00:01:12'),
(88, 3, 'page_saved', 'Page: dfds', '127.0.0.1', '2026-03-04 00:02:25'),
(89, 3, 'page_saved', 'Page: dfds', '127.0.0.1', '2026-03-04 00:03:31'),
(90, 3, 'page_saved', 'Page: dfds', '127.0.0.1', '2026-03-04 00:03:54'),
(91, 3, 'page_saved', 'Page: vxcvxv', '127.0.0.1', '2026-03-04 00:04:33'),
(92, 3, 'page_saved', 'Page: vxcvxv', '127.0.0.1', '2026-03-04 00:06:10'),
(93, 3, 'page_saved', 'Page: vxcvxv', '127.0.0.1', '2026-03-04 00:06:32'),
(94, 3, 'page_saved', 'Page: vxcvxv', '127.0.0.1', '2026-03-04 00:08:34'),
(95, 3, 'menu_saved', 'Menu: dsfdsf', '127.0.0.1', '2026-03-04 00:19:14'),
(96, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-04 03:14:03'),
(97, 3, 'menu_deleted', 'Menu ID: 35', '127.0.0.1', '2026-03-04 03:17:16'),
(98, 3, 'menu_deleted', 'Menu ID: 33', '127.0.0.1', '2026-03-04 03:17:23'),
(99, 3, 'menu_deleted', 'Menu ID: 34', '127.0.0.1', '2026-03-04 03:17:25'),
(100, 3, 'page_saved', 'Page: dfds', '127.0.0.1', '2026-03-04 03:18:02'),
(101, 3, 'menu_saved', 'Menu: asdasd', '127.0.0.1', '2026-03-04 03:19:38'),
(102, 3, 'menu_deleted', 'Menu ID: 36', '127.0.0.1', '2026-03-04 03:19:59'),
(103, 3, 'menu_deleted', 'Menu ID: 37', '127.0.0.1', '2026-03-04 03:20:01'),
(104, 3, 'menu_deleted', 'Menu ID: 32', '127.0.0.1', '2026-03-04 03:20:05'),
(105, 3, 'page_deleted', 'Page ID: 7', '127.0.0.1', '2026-03-04 03:20:14'),
(106, 3, 'page_saved', 'Page: asdasd', '127.0.0.1', '2026-03-04 03:28:31'),
(107, 3, 'page_deleted', 'Page ID: 8', '127.0.0.1', '2026-03-04 03:28:37'),
(108, 3, 'page_saved', 'Page: asdfdsfdf', '127.0.0.1', '2026-03-04 04:27:28'),
(109, 3, 'page_deleted', 'Page ID: 9', '127.0.0.1', '2026-03-04 04:27:40'),
(110, 3, 'page_deleted', 'Page ID: 6', '127.0.0.1', '2026-03-04 04:27:43'),
(111, 3, 'page_saved', 'Page: akash', '127.0.0.1', '2026-03-04 04:27:59'),
(112, 3, 'page_deleted', 'Page ID: 4', '127.0.0.1', '2026-03-04 05:00:05'),
(113, 3, 'menu_deleted', 'Menu ID: 38', '127.0.0.1', '2026-03-04 05:00:41'),
(114, 3, 'menu_saved', 'Menu: ak', '127.0.0.1', '2026-03-04 05:01:06'),
(115, 3, 'menu_saved', 'Menu: hk', '127.0.0.1', '2026-03-04 05:02:28'),
(116, 3, 'menu_deleted', 'Menu ID: 39', '127.0.0.1', '2026-03-04 05:02:48'),
(117, 3, 'menu_deleted', 'Menu ID: 40', '127.0.0.1', '2026-03-04 05:02:51'),
(118, 3, 'page_saved', 'Page: akash', '127.0.0.1', '2026-03-04 05:03:10'),
(119, 3, 'page_saved', 'Page: akash', '127.0.0.1', '2026-03-04 05:03:39'),
(120, 3, 'page_deleted', 'Page ID: 10', '127.0.0.1', '2026-03-04 05:04:03'),
(121, 3, 'page_saved', 'Page: sojib', '127.0.0.1', '2026-03-04 05:32:43'),
(122, 3, 'menu_deleted', 'Menu ID: 42', '127.0.0.1', '2026-03-04 05:33:10'),
(123, 3, 'menu_saved', 'Menu: Sojib', '127.0.0.1', '2026-03-04 05:33:38'),
(124, 3, 'menu_saved', 'Menu: akash', '127.0.0.1', '2026-03-04 05:34:19'),
(125, 3, 'page_saved', 'Page: sojib', '127.0.0.1', '2026-03-04 05:36:59'),
(126, 3, 'page_deleted', 'Page ID: 11', '127.0.0.1', '2026-03-04 05:38:50'),
(127, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-04 05:43:37'),
(128, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-04 05:44:28'),
(129, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-04 05:44:49'),
(130, 3, 'menu_saved', 'Menu: Image Converter', '127.0.0.1', '2026-03-04 05:45:35'),
(131, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-04 05:46:26'),
(132, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-04 05:47:17'),
(133, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-04 05:48:49'),
(134, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-04 05:49:39'),
(135, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-04 06:05:35'),
(136, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-04 06:06:24'),
(137, 3, 'menu_saved', 'Menu: Image Converter', '127.0.0.1', '2026-03-04 06:07:31'),
(138, 3, 'menu_deleted', 'Menu ID: 44', '127.0.0.1', '2026-03-04 06:07:36'),
(139, 3, 'menu_saved', 'Menu: efdasf', '127.0.0.1', '2026-03-04 06:07:45'),
(140, 3, 'menu_saved', 'Menu: About', '127.0.0.1', '2026-03-04 06:12:11'),
(141, 3, 'menu_deleted', 'Menu ID: 11', '127.0.0.1', '2026-03-04 06:13:03'),
(142, 3, 'menu_saved', 'Menu: Abouts', '127.0.0.1', '2026-03-04 06:13:08'),
(143, 3, 'menu_saved', 'Menu: About', '127.0.0.1', '2026-03-04 06:13:24'),
(144, 3, 'builtin_seo_updated', 'SEO updated for: home', '127.0.0.1', '2026-03-04 06:55:46'),
(145, 3, 'page_saved', 'Page: dgdgdg', '127.0.0.1', '2026-03-04 06:58:57'),
(146, 3, 'page_saved', 'Page: dgdgdg', '127.0.0.1', '2026-03-04 06:59:18'),
(147, 3, 'menu_deleted', 'Menu ID: 48', '127.0.0.1', '2026-03-04 07:01:05'),
(148, 3, 'hero_updated', 'Hero section updated', '127.0.0.1', '2026-03-04 07:38:42'),
(149, 3, 'hero_updated', 'Hero section updated', '127.0.0.1', '2026-03-04 07:39:59'),
(150, 3, 'hero_updated', 'Hero section updated', '127.0.0.1', '2026-03-04 07:40:19'),
(151, 3, 'hero_updated', 'Hero section updated', '127.0.0.1', '2026-03-04 07:40:41'),
(152, 3, 'logo_added', 'Added logo: adsfdasf', '127.0.0.1', '2026-03-04 08:34:20'),
(153, 3, 'hero_updated', 'Hero section updated', '127.0.0.1', '2026-03-04 08:58:49'),
(154, 3, 'hero_updated', 'Hero section updated', '127.0.0.1', '2026-03-04 08:59:17'),
(155, 3, 'hero_updated', 'Hero section updated', '127.0.0.1', '2026-03-04 09:34:48'),
(156, 3, 'hero_updated', 'Hero section updated', '127.0.0.1', '2026-03-04 12:27:44'),
(157, 3, 'hero_updated', 'Hero section updated', '127.0.0.1', '2026-03-04 12:27:55'),
(158, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-04 12:30:03'),
(159, 3, 'logo_deleted', 'Logo ID: 2', '127.0.0.1', '2026-03-04 12:30:15'),
(160, 3, 'faq_saved', 'FAQ: Akash', '127.0.0.1', '2026-03-04 12:31:42'),
(161, 3, 'page_saved', 'Page: dgdgdg', '127.0.0.1', '2026-03-04 12:32:51'),
(162, 3, 'page_saved', 'Page: dgdgdg', '127.0.0.1', '2026-03-04 12:33:16'),
(163, 3, 'page_deleted', 'Page ID: 13', '127.0.0.1', '2026-03-04 12:39:02'),
(164, 3, 'menu_saved', 'Menu: sssd', '127.0.0.1', '2026-03-04 12:39:28'),
(165, 3, 'menu_deleted', 'Menu ID: 50', '127.0.0.1', '2026-03-04 12:39:36'),
(166, 3, 'menu_deleted', 'Menu ID: 46', '127.0.0.1', '2026-03-04 12:40:51'),
(167, 3, 'settings_updated', 'General settings saved', '127.0.0.1', '2026-03-04 18:06:24'),
(168, 3, 'settings_updated', 'General settings saved', '127.0.0.1', '2026-03-04 18:06:31'),
(169, 3, 'settings_updated', 'General settings saved', '127.0.0.1', '2026-03-04 18:06:34'),
(170, 3, 'settings_updated', 'General settings saved', '127.0.0.1', '2026-03-04 18:06:37'),
(171, 3, 'settings_updated', 'General settings saved', '127.0.0.1', '2026-03-04 18:07:03'),
(172, 3, 'settings_updated', 'General settings saved', '127.0.0.1', '2026-03-04 18:07:07'),
(173, 3, 'tools_section_saved', 'Tool Cards section settings saved', '127.0.0.1', '2026-03-04 19:15:51'),
(174, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-04 19:16:30'),
(175, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-04 19:18:56'),
(176, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-04 19:19:01'),
(177, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-04 19:20:08'),
(178, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-05 01:48:30'),
(179, 3, 'cm_about_stats_saved', 'About stats saved', '127.0.0.1', '2026-03-05 01:58:30'),
(180, 3, 'cm_mission_saved', 'About Mission saved', '127.0.0.1', '2026-03-05 01:58:34'),
(181, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-05 02:11:22'),
(182, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-05 02:27:21'),
(183, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-05 02:33:32'),
(184, 3, 'settings_navbar', 'Navbar settings saved', '127.0.0.1', '2026-03-05 02:34:08'),
(185, 3, 'settings_navbar', 'Navbar settings saved', '127.0.0.1', '2026-03-05 02:34:59'),
(186, 3, 'settings_navbar', 'Navbar settings saved', '127.0.0.1', '2026-03-05 02:35:10'),
(187, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-05 02:35:20'),
(188, 3, 'page_saved', 'Page: sdfgfdsgsdfg', '127.0.0.1', '2026-03-05 02:38:46'),
(189, 3, 'page_saved', 'Page: sdfgfdsgsdfg', '127.0.0.1', '2026-03-05 02:42:49'),
(190, 3, 'page_deleted', 'Page ID: 14', '127.0.0.1', '2026-03-05 02:44:53'),
(191, 3, 'tools_section_saved', 'Tool Cards section settings saved', '127.0.0.1', '2026-03-05 02:46:51'),
(192, 3, 'faq_deleted', 'ID: 6', '127.0.0.1', '2026-03-05 02:47:07'),
(193, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-05 03:14:40'),
(194, 3, 'faq_saved', 'ghgghgghghgghhhhh', '127.0.0.1', '2026-03-05 03:15:25'),
(195, 3, 'cm_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 03:20:14'),
(196, 3, 'cm_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 03:20:16'),
(197, 3, 'cm_overview_saved', 'Tools Overview saved', '127.0.0.1', '2026-03-05 03:20:35'),
(198, 3, 'cm_overview_saved', 'Tools Overview saved', '127.0.0.1', '2026-03-05 03:23:55'),
(199, 3, 'cm_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 03:24:58'),
(200, 3, 'cm_about_stats_saved', 'About hero & stats saved', '127.0.0.1', '2026-03-05 03:28:47'),
(201, 3, 'cm_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 03:32:33'),
(202, 3, 'cm_about_stats_saved', 'About hero & stats saved', '127.0.0.1', '2026-03-05 03:32:43'),
(203, 3, 'cm_about_stats_saved', 'About hero & stats saved', '127.0.0.1', '2026-03-05 03:33:33'),
(204, 3, 'cm_mission_saved', 'About Mission saved', '127.0.0.1', '2026-03-05 03:34:17'),
(205, 3, 'cm_mission_saved', 'About Mission saved', '127.0.0.1', '2026-03-05 03:34:30'),
(206, 3, 'cm_mission_saved', 'About Mission saved', '127.0.0.1', '2026-03-05 03:34:58'),
(207, 3, 'cm_mission_saved', 'About Mission saved', '127.0.0.1', '2026-03-05 03:35:47'),
(208, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-05 03:40:00'),
(209, 3, 'faq_deleted', 'ID: 7', '127.0.0.1', '2026-03-05 04:11:31'),
(210, 4, 'login', 'User logged in', '127.0.0.1', '2026-03-05 04:42:06'),
(211, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-05 05:27:38'),
(212, 3, 'tools_section_saved', 'Tool Cards section settings saved', '127.0.0.1', '2026-03-05 05:39:44'),
(213, 3, 'tools_section_saved', 'Tool Cards section settings saved', '127.0.0.1', '2026-03-05 05:39:59'),
(214, 3, 'tools_section_saved', 'Tool Cards section settings saved', '127.0.0.1', '2026-03-05 05:40:04'),
(215, 3, 'tools_section_saved', 'Tool Cards section settings saved', '127.0.0.1', '2026-03-05 05:40:13'),
(216, 3, 'tool_card_saved', 'Image Converter', '127.0.0.1', '2026-03-05 05:40:43'),
(217, 3, 'tool_card_saved', 'Tool card saved: RRRRRRRRRRR', '127.0.0.1', '2026-03-05 06:03:56'),
(218, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 06:05:51'),
(219, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 06:08:31'),
(220, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 06:10:11'),
(221, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 06:10:45'),
(222, 3, 'cm_about_hero_saved', 'About page hero & stats saved', '127.0.0.1', '2026-03-05 06:11:21'),
(223, 3, 'cm_about_mission_saved', 'About Mission section saved', '127.0.0.1', '2026-03-05 06:11:58'),
(224, 3, 'cm_about_overview_saved', 'About Tools Overview saved', '127.0.0.1', '2026-03-05 06:12:22'),
(225, 3, 'cm_about_overview_saved', 'About Tools Overview saved', '127.0.0.1', '2026-03-05 06:13:07'),
(226, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-05 06:13:54'),
(227, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-05 06:14:15'),
(228, 3, 'page_saved', 'Page: akash', '127.0.0.1', '2026-03-05 06:15:18'),
(229, 3, 'page_deleted', 'Page ID: 15', '127.0.0.1', '2026-03-05 06:16:04'),
(230, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 06:26:45'),
(231, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 06:27:00'),
(232, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 06:27:14'),
(233, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 06:27:30'),
(234, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 06:27:41'),
(235, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-05 06:43:53'),
(236, 4, 'profile_updated', 'Profile updated', '127.0.0.1', '2026-03-05 06:45:41'),
(237, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-05 07:22:54'),
(238, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 08:42:33'),
(239, 3, 'cm_about_hero_saved', 'About page hero & stats saved', '127.0.0.1', '2026-03-05 08:44:24'),
(240, 3, 'cm_about_mission_saved', 'About Mission section saved', '127.0.0.1', '2026-03-05 08:45:01'),
(241, 3, 'cm_about_overview_saved', 'About Tools Overview saved', '127.0.0.1', '2026-03-05 08:45:55'),
(242, 3, 'cm_about_overview_saved', 'About Tools Overview saved', '127.0.0.1', '2026-03-05 08:46:35'),
(243, 3, 'cm_about_mission_saved', 'About Mission section saved', '127.0.0.1', '2026-03-05 08:48:03'),
(244, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 08:50:26'),
(245, 3, 'tool_card_saved', 'Tool card saved: sadasdasdasd', '127.0.0.1', '2026-03-05 08:53:04'),
(246, 3, 'tool_card_deleted', 'Tool card deleted ID: 14', '127.0.0.1', '2026-03-05 08:54:20'),
(247, 3, 'tool_card_deleted', 'Tool card deleted ID: 15', '127.0.0.1', '2026-03-05 08:54:23'),
(248, 3, 'cm_about_hero_saved', 'About page hero & stats saved', '127.0.0.1', '2026-03-05 09:10:27'),
(249, 3, 'cm_about_hero_saved', 'About page hero & stats saved', '127.0.0.1', '2026-03-05 09:10:44'),
(250, 3, 'cm_about_hero_saved', 'About page hero & stats saved', '127.0.0.1', '2026-03-05 09:10:56'),
(251, 3, 'cm_about_hero_saved', 'About page hero & stats saved', '127.0.0.1', '2026-03-05 09:11:18'),
(252, 3, 'cm_about_mission_saved', 'About Mission section saved', '127.0.0.1', '2026-03-05 11:26:01'),
(253, 3, 'cm_about_mission_saved', 'About Mission section saved', '127.0.0.1', '2026-03-05 11:26:40'),
(254, 3, 'cm_about_mission_saved', 'About Mission section saved', '127.0.0.1', '2026-03-05 11:27:01'),
(255, 3, 'tool_card_saved', 'Tool card saved: aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', '127.0.0.1', '2026-03-05 11:28:15'),
(256, 3, 'tool_card_deleted', 'Tool card deleted ID: 16', '127.0.0.1', '2026-03-05 11:28:50'),
(257, 3, 'cm_about_mission_saved', 'About Mission section saved', '127.0.0.1', '2026-03-05 11:30:35'),
(258, 3, 'cm_about_mission_saved', 'About Mission section saved', '127.0.0.1', '2026-03-05 11:31:14'),
(259, 3, 'cm_about_overview_saved', 'About Tools Overview saved', '127.0.0.1', '2026-03-05 11:31:49'),
(260, 3, 'cm_about_overview_saved', 'About Tools Overview saved', '127.0.0.1', '2026-03-05 11:32:40'),
(261, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 11:33:38'),
(262, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 11:35:36'),
(263, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-05 11:52:59'),
(264, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 12:09:38'),
(265, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 12:11:03'),
(266, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 12:12:42'),
(267, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 12:13:16'),
(268, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 12:15:05'),
(269, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-05 12:15:30'),
(270, 3, 'cm_about_hero_saved', 'About page hero & stats saved', '127.0.0.1', '2026-03-05 12:16:44'),
(271, 3, 'cm_about_hero_saved', 'About page hero & stats saved', '127.0.0.1', '2026-03-05 12:17:16'),
(272, 3, 'cm_about_mission_saved', 'About Mission section saved', '127.0.0.1', '2026-03-05 12:18:09'),
(273, 3, 'tool_card_saved', 'Tool card saved: akaskakkaskaskak', '127.0.0.1', '2026-03-05 12:18:55'),
(274, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-06 03:48:25'),
(275, 4, 'login', 'User logged in', '127.0.0.1', '2026-03-06 03:50:18'),
(276, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 06:06:10'),
(277, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 06:06:17'),
(278, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 06:09:05'),
(279, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 06:09:12'),
(280, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:02:52'),
(281, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:02:56'),
(282, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:02:59'),
(283, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:03:39'),
(284, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:03:54'),
(285, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:06:01'),
(286, 3, 'settings_navbar', 'Navbar settings saved', '127.0.0.1', '2026-03-06 07:06:23'),
(287, 3, 'settings_navbar', 'Navbar settings saved', '127.0.0.1', '2026-03-06 07:11:14'),
(288, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:12:31'),
(289, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:13:19'),
(290, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:13:21'),
(291, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:13:37'),
(292, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:13:39'),
(293, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:13:42'),
(294, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-06 07:13:47'),
(295, 3, 'ticket_submitted', 'Ticket submitted: TKT-260306-F93B6', '127.0.0.1', '2026-03-06 08:35:26'),
(296, 3, 'ticket_submitted', 'Ticket submitted: TKT-260306-54F32', '127.0.0.1', '2026-03-06 09:01:09'),
(297, 3, 'cm_contact_page_saved', 'Contact page settings saved', '127.0.0.1', '2026-03-06 09:22:00'),
(298, 3, 'cm_contact_page_saved', 'Contact page settings saved', '127.0.0.1', '2026-03-06 09:22:31'),
(299, 3, 'cm_contact_page_saved', 'Contact page settings saved', '127.0.0.1', '2026-03-06 09:32:34'),
(300, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-06 09:33:39'),
(301, 3, 'cm_home_hero_saved', 'Home Hero section saved', '127.0.0.1', '2026-03-06 09:33:56'),
(302, 3, 'cm_about_overview_saved', 'About Tools Overview saved', '127.0.0.1', '2026-03-06 10:00:30'),
(303, 3, 'cm_contact_page_saved', 'Contact page settings saved', '127.0.0.1', '2026-03-06 10:00:42'),
(304, 3, 'cm_contact_page_saved', 'Contact page settings saved', '127.0.0.1', '2026-03-06 10:00:52'),
(305, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-06 12:54:03'),
(306, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-06 13:21:54'),
(307, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-06 13:22:05'),
(308, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-06 13:22:10'),
(309, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-06 13:22:17'),
(310, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-06 13:22:24'),
(311, 3, 'ticket_submitted', 'Ticket submitted: TKT-260306-6B7A9', '127.0.0.1', '2026-03-06 13:25:39'),
(312, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-06 13:26:22'),
(313, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-06 13:26:28'),
(314, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-06 13:26:34'),
(315, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-06 13:26:40'),
(316, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-06 13:26:46'),
(317, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-06 13:28:20'),
(318, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-06 13:30:02'),
(319, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-06 13:31:43'),
(320, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-06 13:34:00'),
(321, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-06 13:35:27'),
(322, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-06 13:38:02'),
(323, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-06 13:38:48'),
(324, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-06 14:09:19'),
(325, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-06 14:22:34'),
(326, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-06 14:22:37'),
(327, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-06 22:20:08'),
(328, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-07 03:21:57'),
(329, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-07 03:29:45'),
(330, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-07 03:49:40'),
(331, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-07 03:51:18'),
(332, 3, 'ticket_submitted', 'Ticket submitted: TKT-260306-E0DD1', '127.0.0.1', '2026-03-07 03:51:46'),
(333, 3, 'ticket_replied', 'Admin replied to ticket #8', '127.0.0.1', '2026-03-07 03:52:29'),
(334, 3, 'builtin_seo_updated', 'SEO updated for: contact', '127.0.0.1', '2026-03-07 03:53:14'),
(335, 3, 'builtin_seo_updated', 'SEO updated for: contact', '127.0.0.1', '2026-03-07 03:53:29'),
(336, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-07 03:56:05'),
(337, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-07 03:56:25'),
(338, 3, 'ticket_submitted', 'Ticket submitted: TKT-260306-ADB2D', '127.0.0.1', '2026-03-07 03:57:34'),
(339, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-07 03:58:38'),
(340, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 03:59:56'),
(341, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:01:01'),
(342, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:02:44'),
(343, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:02:56'),
(344, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:03:43'),
(345, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:04:13'),
(346, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:05:05'),
(347, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:07:08'),
(348, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:08:48'),
(349, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:08:59'),
(350, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:09:57'),
(351, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:38:54'),
(352, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:39:40'),
(353, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:48:24'),
(354, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 04:48:45'),
(355, 3, 'ticket_submitted', 'Ticket submitted: TKT-260306-3A99C', '127.0.0.1', '2026-03-07 05:22:55'),
(356, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-07 05:23:48'),
(357, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-07 05:28:15'),
(358, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-07 05:29:33'),
(359, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-07 05:32:16'),
(360, 3, 'user_saved', 'User: mdrazibkhan105@gmail.com', '127.0.0.1', '2026-03-07 05:47:11'),
(361, 4, 'login', 'User logged in', '127.0.0.1', '2026-03-07 06:15:58'),
(362, 4, 'profile_updated', 'Profile updated', '127.0.0.1', '2026-03-07 06:16:32'),
(363, 4, 'profile_updated', 'Profile updated', '127.0.0.1', '2026-03-07 06:17:00'),
(364, 4, 'ticket_submitted', 'Ticket submitted: TKT-260307-553CC', '127.0.0.1', '2026-03-07 06:20:25'),
(365, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-07 07:44:51'),
(366, 3, 'tool_card_deleted', 'Tool card deleted ID: 17', '127.0.0.1', '2026-03-07 07:46:12'),
(367, 4, 'login', 'User logged in', '127.0.0.1', '2026-03-07 08:40:24'),
(368, 3, 'ticket_user_blocked', 'Blocked user for ticket #11', '127.0.0.1', '2026-03-07 08:41:43'),
(369, 3, 'ticket_user_unblocked', 'Unblocked user for ticket #11', '127.0.0.1', '2026-03-07 08:42:43'),
(370, 4, 'ticket_submitted', 'Ticket submitted: TKT-260307-E5609', '127.0.0.1', '2026-03-07 08:45:58'),
(371, 3, 'faq_saved', 'What is the Tools platform?', '127.0.0.1', '2026-03-07 14:01:50'),
(372, 3, 'faq_saved', 'wsedasdd', '127.0.0.1', '2026-03-07 14:02:00'),
(373, 3, 'faq_deleted', 'ID: 8', '127.0.0.1', '2026-03-07 14:02:26'),
(374, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-07 18:36:13'),
(375, 3, 'faq_saved', 'aaaaa', '127.0.0.1', '2026-03-07 18:38:19'),
(376, 3, 'faq_deleted', 'ID: 9', '127.0.0.1', '2026-03-07 18:40:47'),
(377, 3, 'ip_blocked', 'Blocked IP: 127.0.0.1', '127.0.0.1', '2026-03-07 19:07:08'),
(378, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-07 19:07:15'),
(379, 3, 'ip_blocked', 'Blocked session IP: 127.0.0.1', '127.0.0.1', '2026-03-07 19:16:47'),
(380, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-07 19:17:14'),
(381, 3, 'ip_blocked', 'Blocked session IP: 127.0.0.1', '127.0.0.1', '2026-03-07 19:17:23'),
(382, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-07 19:17:28'),
(383, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-07 19:20:54'),
(384, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-07 19:20:57'),
(385, 3, 'user_toggled', 'Toggled status for user ID: 4', '127.0.0.1', '2026-03-08 05:14:03'),
(386, 3, 'user_toggled', 'Toggled status for user ID: 4', '127.0.0.1', '2026-03-08 05:14:16'),
(387, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 4', '127.0.0.1', '2026-03-08 05:14:28'),
(388, 3, 'user_toggled', 'Toggled status for user ID: 4', '127.0.0.1', '2026-03-08 05:14:46'),
(389, 3, 'user_deleted', 'User ID: 4', '127.0.0.1', '2026-03-08 05:15:56'),
(390, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 05:20:22'),
(391, 8, 'login', 'User logged in', '127.0.0.1', '2026-03-08 05:24:56'),
(392, 8, 'profile_updated', 'Profile updated', '127.0.0.1', '2026-03-08 05:25:36'),
(393, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 05:27:01'),
(394, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 05:27:32'),
(395, 3, 'page_saved', 'Page: aksah', '127.0.0.1', '2026-03-08 05:28:38'),
(396, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 05:29:48'),
(397, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 05:29:56'),
(398, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 8', '127.0.0.1', '2026-03-08 05:35:25'),
(399, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 8', '127.0.0.1', '2026-03-08 06:14:08'),
(400, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-08 06:14:28'),
(401, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 06:15:00'),
(402, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 06:29:04'),
(403, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 06:31:16'),
(404, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-08 07:13:53'),
(405, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-08 07:15:57'),
(406, 8, 'login', 'User logged in', '127.0.0.1', '2026-03-08 07:16:06'),
(407, 8, 'profile_updated', 'Profile updated', '127.0.0.1', '2026-03-08 07:17:22'),
(408, 8, 'profile_updated', 'Profile updated', '127.0.0.1', '2026-03-08 07:19:00'),
(409, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 07:21:07'),
(410, 3, 'page_saved', 'Page: aksah', '127.0.0.1', '2026-03-08 08:25:44'),
(411, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 08:43:19'),
(412, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 08:43:37'),
(413, 3, 'menu_saved', 'Menu: Aksah', '127.0.0.1', '2026-03-08 11:08:11'),
(414, 3, 'menu_deleted', 'Menu ID: 54', '127.0.0.1', '2026-03-08 11:08:31'),
(415, 3, 'menu_deleted', 'Menu ID: 53', '127.0.0.1', '2026-03-08 11:08:52'),
(416, 3, 'page_deleted', 'Page ID: 16', '127.0.0.1', '2026-03-08 11:09:12'),
(417, 3, 'page_saved', 'Page: hridoy', '127.0.0.1', '2026-03-08 11:14:18'),
(418, 3, 'page_toggled', 'Page ID: 17, active: 0', '127.0.0.1', '2026-03-08 11:41:31'),
(419, 3, 'page_toggled', 'Page ID: 17, active: 1', '127.0.0.1', '2026-03-08 11:41:35'),
(420, 3, 'page_toggled', 'Page ID: 17, active: 0', '127.0.0.1', '2026-03-08 11:44:49'),
(421, 3, 'page_toggled', 'Page ID: 17, active: 1', '127.0.0.1', '2026-03-08 11:44:50'),
(422, 3, 'page_toggled', 'Page ID: 17, active: 0', '127.0.0.1', '2026-03-08 11:44:51'),
(423, 3, 'page_toggled', 'Page ID: 17, active: 1', '127.0.0.1', '2026-03-08 11:44:53'),
(424, 3, 'page_toggled', 'Page ID: 17, active: 0', '127.0.0.1', '2026-03-08 11:44:54'),
(425, 3, 'page_toggled', 'Page ID: 17, active: 1', '127.0.0.1', '2026-03-08 11:44:57'),
(426, 3, 'page_toggled', 'Page ID: 17, active: 0', '127.0.0.1', '2026-03-08 11:47:20'),
(427, 3, 'page_toggled', 'Page ID: 17, active: 1', '127.0.0.1', '2026-03-08 11:47:47'),
(428, 3, 'builtin_seo_updated', 'SEO updated for: home', '127.0.0.1', '2026-03-08 11:55:36'),
(429, 3, 'page_toggled', 'Page ID: 17, active: 0', '127.0.0.1', '2026-03-08 12:16:56'),
(430, 3, 'page_toggled', 'Page ID: 17, active: 1', '127.0.0.1', '2026-03-08 12:17:01'),
(431, 3, 'faq_saved', 'drgtrtgt', '127.0.0.1', '2026-03-08 12:21:13'),
(432, 3, 'page_deleted', 'Page ID: 17', '127.0.0.1', '2026-03-08 12:24:58'),
(433, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-08 12:32:32'),
(434, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-08 12:36:11'),
(435, 3, 'page_saved', 'Page: sadasdasd', '127.0.0.1', '2026-03-08 12:36:23'),
(436, 3, 'page_deleted', 'Page ID: 18', '127.0.0.1', '2026-03-08 12:36:33'),
(437, 3, 'page_saved', 'Page: hridoy521', '127.0.0.1', '2026-03-08 12:37:02'),
(438, 3, 'page_saved', 'Page: hridoy521', '127.0.0.1', '2026-03-08 12:37:15'),
(439, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-08 12:38:31'),
(440, 3, 'tool_card_saved', 'Tool card saved: zxcvz', '127.0.0.1', '2026-03-08 12:57:04'),
(441, 3, 'tool_card_deleted', 'Tool card deleted ID: 18', '127.0.0.1', '2026-03-08 13:00:15'),
(442, 3, 'tool_card_saved', 'Tool card saved: dasfsdf', '127.0.0.1', '2026-03-08 13:05:52'),
(443, 3, 'tool_card_deleted', 'Tool card deleted ID: 19', '127.0.0.1', '2026-03-08 13:06:12'),
(444, 3, 'faq_deleted', 'ID: 10', '127.0.0.1', '2026-03-08 13:06:41'),
(445, 3, 'tool_card_saved', 'Tool card saved: Image Converter', '127.0.0.1', '2026-03-08 13:16:55'),
(446, 3, 'tool_card_saved', 'Tool card saved: rfwe', '127.0.0.1', '2026-03-08 13:48:20'),
(447, 3, 'tool_card_saved', 'Tool card saved: asdfasdf', '127.0.0.1', '2026-03-08 13:48:42'),
(448, 3, 'tool_card_saved', 'Tool card saved: asdasdad', '127.0.0.1', '2026-03-08 13:48:49'),
(449, 3, 'tool_card_deleted', 'Tool card deleted ID: 20', '127.0.0.1', '2026-03-08 13:49:43'),
(450, 3, 'tool_card_deleted', 'Tool card deleted ID: 22', '127.0.0.1', '2026-03-08 13:49:48'),
(451, 3, 'tool_card_deleted', 'Tool card deleted ID: 21', '127.0.0.1', '2026-03-08 13:49:51'),
(452, 3, 'faq_saved', 'SDSAD', '127.0.0.1', '2026-03-08 14:08:01'),
(453, 3, 'faq_deleted', 'ID: 11', '127.0.0.1', '2026-03-08 14:08:05'),
(454, 3, 'user_saved', 'User: mdrazibkhang105@gmail.com', '127.0.0.1', '2026-03-08 14:30:53'),
(455, 3, 'user_deleted', 'User ID: 9', '127.0.0.1', '2026-03-08 14:31:09'),
(456, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 8', '127.0.0.1', '2026-03-08 14:40:23'),
(457, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-08 14:40:34'),
(458, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-08 14:40:44'),
(459, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-08 14:40:47'),
(460, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-08 14:40:49'),
(461, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-08 14:40:50'),
(462, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-08 14:40:50'),
(463, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-08 14:40:52'),
(464, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-08 14:42:10'),
(465, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-08 14:42:11'),
(466, 3, 'user_saved', 'User: mdrazibkhadn105@gmail.com', '127.0.0.1', '2026-03-08 14:42:42'),
(467, 3, 'user_deleted', 'User ID: 10', '127.0.0.1', '2026-03-08 14:42:54'),
(468, 3, 'user_saved', 'User: mdrazdibkhan105@gmail.com', '127.0.0.1', '2026-03-08 14:49:02'),
(469, 3, 'user_saved', 'User: mdrazdibkhan105@gmail.com', '127.0.0.1', '2026-03-08 14:49:26'),
(470, 3, 'user_toggled', 'Toggled status for user ID: 11', '127.0.0.1', '2026-03-08 14:49:40'),
(471, 3, 'user_toggled', 'Toggled status for user ID: 11', '127.0.0.1', '2026-03-08 14:49:47'),
(472, 3, 'user_deleted', 'User ID: 11', '127.0.0.1', '2026-03-08 15:02:59'),
(473, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 8', '127.0.0.1', '2026-03-08 15:03:13'),
(474, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-08 15:03:20'),
(475, 3, 'user_saved', 'User: mdrazdibkhan105@gmail.com', '127.0.0.1', '2026-03-08 15:04:10'),
(476, 3, 'user_deleted', 'User ID: 12', '127.0.0.1', '2026-03-08 15:04:20'),
(477, 3, 'ip_blocked', 'Blocked session IP: 127.0.0.1', '127.0.0.1', '2026-03-08 15:12:28'),
(478, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-08 15:12:49'),
(479, 3, 'ip_blocked', 'Blocked session IP: 127.0.0.1', '127.0.0.1', '2026-03-08 15:13:23'),
(480, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-08 15:13:29'),
(481, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-08 15:14:04'),
(482, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 16:30:45'),
(483, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 8', '127.0.0.1', '2026-03-08 16:31:07'),
(484, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-08 16:31:10'),
(485, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 8', '127.0.0.1', '2026-03-08 16:31:18'),
(486, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-08 16:31:39'),
(487, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 8', '127.0.0.1', '2026-03-08 16:36:25'),
(488, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-08 16:36:48'),
(489, 8, 'login', 'User logged in', '127.0.0.1', '2026-03-08 16:54:09'),
(490, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-08 20:00:57'),
(491, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 20:01:47'),
(492, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 20:01:57'),
(493, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 20:02:03'),
(494, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 20:02:11'),
(495, 8, 'login', 'User logged in', '127.0.0.1', '2026-03-08 20:06:45'),
(496, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-08 20:07:06'),
(497, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-08 20:43:10'),
(498, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-08 20:48:07'),
(499, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-08 20:51:12'),
(500, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-08 20:51:48'),
(501, 3, 'menu_saved', 'Menu: gyhghgvhzzzvhb', '127.0.0.1', '2026-03-08 21:14:30'),
(502, 3, 'menu_saved', 'Menu: gyhghgvhzzzvhb', '127.0.0.1', '2026-03-08 21:14:44'),
(503, 3, 'menu_deleted', 'Menu ID: 56', '127.0.0.1', '2026-03-08 21:14:51'),
(504, 3, 'menu_deleted', 'Menu ID: 55', '127.0.0.1', '2026-03-08 21:15:41'),
(505, 3, 'page_deleted', 'Page ID: 19', '127.0.0.1', '2026-03-08 21:15:50'),
(506, 3, 'menu_saved', 'Menu: zfadf', '127.0.0.1', '2026-03-08 21:19:46'),
(507, 3, 'menu_deleted', 'Menu ID: 57', '127.0.0.1', '2026-03-08 21:31:14'),
(508, 3, 'menu_saved', 'Menu: adfasfasf', '127.0.0.1', '2026-03-08 21:32:17'),
(509, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-08 21:49:43'),
(510, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-08 21:59:56'),
(511, 3, 'email_updated', 'Admin email address updated', '127.0.0.1', '2026-03-08 22:39:12'),
(512, 3, 'settings_navbar', 'Navbar settings saved', '127.0.0.1', '2026-03-08 22:40:13'),
(513, 3, 'settings_navbar', 'Navbar settings saved', '127.0.0.1', '2026-03-08 22:40:27'),
(514, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-09 05:30:19'),
(515, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-09 11:50:04'),
(516, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-09 13:29:13'),
(517, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-09 13:30:56'),
(518, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-09 13:31:11'),
(519, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 8', '127.0.0.1', '2026-03-09 13:31:23'),
(520, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-09 13:31:35'),
(521, 3, 'page_saved', 'Page: akash', '127.0.0.1', '2026-03-09 13:33:17'),
(522, 3, 'menu_deleted', 'Menu ID: 58', '127.0.0.1', '2026-03-09 13:33:22'),
(523, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-09 13:33:40'),
(524, 8, 'login', 'User logged in', '127.0.0.1', '2026-03-09 13:34:42'),
(525, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-09 13:36:16'),
(526, 3, 'tool_card_saved', 'Tool card saved: zfzfz', '127.0.0.1', '2026-03-09 13:46:23'),
(527, 3, 'tool_card_deleted', 'Tool card deleted ID: 23', '127.0.0.1', '2026-03-09 13:46:32'),
(528, 3, 'faq_saved', 'zdfdasf', '127.0.0.1', '2026-03-09 13:46:47'),
(529, 3, 'faq_deleted', 'ID: 12', '127.0.0.1', '2026-03-09 13:46:53'),
(530, 3, 'profile_updated', 'Profile name/avatar updated', '127.0.0.1', '2026-03-09 13:47:46'),
(531, 3, 'profile_updated', 'Profile name/avatar updated', '127.0.0.1', '2026-03-09 13:48:14'),
(532, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-09 22:33:43'),
(533, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-09 22:35:55'),
(534, 3, 'faq_saved', 'sdfsd', '127.0.0.1', '2026-03-09 22:41:00'),
(535, 3, 'faq_deleted', 'ID: 13', '127.0.0.1', '2026-03-09 22:41:03'),
(536, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-09 22:41:23'),
(537, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-09 22:56:20'),
(538, 3, '2fa_enabled', '2FA enabled', '127.0.0.1', '2026-03-09 23:16:42'),
(539, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-09 23:17:18'),
(540, 3, '2fa_disabled', '2FA disabled', '127.0.0.1', '2026-03-09 23:17:29'),
(541, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-09 23:23:02'),
(542, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-09 23:25:34'),
(543, 8, 'login', 'User logged in', '127.0.0.1', '2026-03-09 23:26:08'),
(544, 3, 'settings_footer', 'Footer settings saved', '127.0.0.1', '2026-03-09 23:47:05'),
(545, 3, 'settings_footer', 'Footer settings saved', '127.0.0.1', '2026-03-09 23:47:21'),
(546, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-09 23:47:43'),
(547, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-09 23:48:08'),
(548, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-09 23:48:49'),
(549, 3, 'user_saved', 'User: mdrazibkhan10577@gmail.com', '127.0.0.1', '2026-03-09 23:51:55'),
(550, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-09 23:53:20'),
(551, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-09 23:54:00'),
(552, 3, 'settings_footer', 'Footer settings saved', '127.0.0.1', '2026-03-09 23:54:25'),
(553, 3, 'settings_footer', 'Footer settings saved', '127.0.0.1', '2026-03-09 23:54:53'),
(554, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-10 05:36:58'),
(555, 3, 'user_saved', 'User: mdrazibkhan105@gmail.com', '127.0.0.1', '2026-03-10 05:37:09'),
(556, 3, 'settings_footer', 'Footer settings saved', '127.0.0.1', '2026-03-10 05:49:05'),
(557, 3, 'settings_footer', 'Footer settings saved', '127.0.0.1', '2026-03-10 05:49:14'),
(558, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-10 06:30:36'),
(559, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-10 06:47:12'),
(560, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-10 06:47:15'),
(561, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-10 06:47:51'),
(562, 3, 'page_deleted', 'Page ID: 20', '127.0.0.1', '2026-03-10 07:12:58'),
(563, 3, 'login', 'User logged in', '127.0.0.1', '2026-03-10 10:44:18'),
(564, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-10 10:54:19'),
(565, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-10 10:59:51'),
(566, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-10 10:59:54'),
(567, 3, '2fa_enabled', '2FA enabled', '127.0.0.1', '2026-03-10 11:25:37'),
(568, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-10 11:28:08'),
(569, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-10 11:29:21'),
(570, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-10 11:29:56'),
(571, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-10 11:31:36'),
(572, 3, 'settings_footer', 'Footer settings saved', '127.0.0.1', '2026-03-10 11:33:02'),
(573, 3, 'settings_footer', 'Footer settings saved', '127.0.0.1', '2026-03-10 11:33:58'),
(574, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-10 11:36:15'),
(575, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-10 11:38:46'),
(576, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-10 11:38:57'),
(577, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-10 11:39:25'),
(578, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-10 11:40:01'),
(579, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-10 11:40:06'),
(580, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-10 11:40:12'),
(581, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-10 14:35:56'),
(582, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-10 14:37:37'),
(583, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-10 14:55:28'),
(584, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-10 14:56:31'),
(585, 8, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-10 14:56:59'),
(586, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-10 16:14:06'),
(587, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-10 16:14:42'),
(588, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-10 16:15:02'),
(589, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-10 16:16:28'),
(590, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-10 16:17:05'),
(591, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-10 16:17:26'),
(592, 3, '2fa_enabled', 'Global 2FA enabled by: Hridoy Fahad', '127.0.0.1', '2026-03-10 16:40:44'),
(593, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-10 16:41:08');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(594, 8, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-10 16:42:50'),
(595, 8, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-10 17:03:21'),
(596, 3, 'custom_code_saved', 'Custom code saved for footer', '127.0.0.1', '2026-03-10 17:14:34'),
(597, 8, 'custom_code_saved', 'Custom code saved for footer', '127.0.0.1', '2026-03-10 17:15:04'),
(598, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-10 21:21:40'),
(599, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-10 21:22:57'),
(600, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-10 21:34:58'),
(601, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-10 21:35:02'),
(602, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-10 21:35:04'),
(603, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-10 21:38:22'),
(604, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-10 21:39:07'),
(605, 8, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-10 21:42:40'),
(606, 8, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-10 21:42:59'),
(607, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-10 22:10:13'),
(608, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-10 22:14:09'),
(609, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-10 22:14:38'),
(610, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-10 22:14:46'),
(611, 3, 'custom_code_saved', 'Custom code saved for footer', '127.0.0.1', '2026-03-10 22:24:06'),
(612, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-10 22:24:26'),
(613, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-10 22:24:52'),
(614, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-10 22:25:27'),
(615, 3, 'custom_code_saved', 'Custom code saved for footer', '127.0.0.1', '2026-03-10 22:26:16'),
(616, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-10 22:27:14'),
(617, 3, 'custom_code_saved', 'Custom code saved for footer', '127.0.0.1', '2026-03-10 22:27:31'),
(618, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-10 22:28:25'),
(619, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-10 22:28:52'),
(620, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-10 22:42:33'),
(621, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-10 22:50:37'),
(622, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-10 22:50:50'),
(623, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-10 22:51:17'),
(624, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-11 08:39:17'),
(625, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-11 08:40:04'),
(626, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-11 08:42:15'),
(627, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-11 08:42:20'),
(628, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-11 08:42:23'),
(629, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-11 08:42:41'),
(630, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-11 08:42:48'),
(631, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-11 08:42:50'),
(632, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-11 08:42:53'),
(633, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-11 09:00:50'),
(634, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-14 22:37:03'),
(635, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-14 22:40:28'),
(636, 3, 'custom_code_saved', 'Custom code saved for header', '127.0.0.1', '2026-03-14 22:46:46'),
(637, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-14 22:48:05'),
(638, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-15 17:30:28'),
(639, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-15 21:23:07'),
(640, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 21:23:45'),
(641, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 21:24:01'),
(642, 3, 'page_saved', 'Page: sdtgstgsdt', '127.0.0.1', '2026-03-15 21:59:50'),
(643, 3, 'page_deleted', 'Page ID: 21', '127.0.0.1', '2026-03-15 22:00:03'),
(644, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 22:31:06'),
(645, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 22:31:18'),
(646, 3, 'custom_code_saved', 'Custom code saved for admin_header', '127.0.0.1', '2026-03-15 23:04:02'),
(647, 3, 'custom_code_saved', 'Custom code saved for admin_header', '127.0.0.1', '2026-03-15 23:04:23'),
(648, 3, 'custom_code_saved', 'Custom code saved for admin_header', '127.0.0.1', '2026-03-15 23:04:58'),
(649, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 23:05:52'),
(650, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 23:21:31'),
(651, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 23:21:35'),
(652, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-15 23:23:49'),
(653, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-15 23:24:49'),
(654, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-15 23:28:08'),
(655, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-15 23:32:21'),
(656, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-15 23:32:33'),
(657, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 23:34:01'),
(658, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 23:34:29'),
(659, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 23:34:40'),
(660, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 23:56:57'),
(661, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-15 23:57:02'),
(662, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-16 19:52:17'),
(663, 3, 'menu_saved', 'Menu: fvyhgg', '127.0.0.1', '2026-03-16 20:03:34'),
(664, 3, 'menu_deleted', 'Menu ID: 60', '127.0.0.1', '2026-03-16 20:04:54'),
(665, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-16 22:13:37'),
(666, 3, 'menu_saved', 'Menu: sdrfsdfsdf', '127.0.0.1', '2026-03-16 22:16:08'),
(667, 3, 'menu_deleted', 'Menu ID: 61', '127.0.0.1', '2026-03-16 22:16:12'),
(668, 3, 'page_saved', 'Page: adsasdfasdfa', '127.0.0.1', '2026-03-16 22:33:31'),
(669, 3, 'page_saved', 'Page: adsasdfasdfa', '127.0.0.1', '2026-03-16 22:33:38'),
(670, 3, 'page_toggled', 'Page ID: 22, active: 0', '127.0.0.1', '2026-03-16 22:34:02'),
(671, 3, 'page_deleted', 'Page ID: 22', '127.0.0.1', '2026-03-16 22:34:14'),
(672, 3, 'menu_saved', 'Menu: asdasd', '127.0.0.1', '2026-03-16 22:35:35'),
(673, 3, 'menu_deleted', 'Menu ID: 63', '127.0.0.1', '2026-03-16 22:35:41'),
(674, 3, 'page_saved', 'Page: zxcfvsfv', '127.0.0.1', '2026-03-16 22:38:11'),
(675, 3, 'page_deleted', 'Page ID: 23', '127.0.0.1', '2026-03-16 22:38:39'),
(676, 3, 'page_saved', 'Page: fgfffh', '127.0.0.1', '2026-03-16 22:43:47'),
(677, 3, 'page_deleted', 'Page ID: 24', '127.0.0.1', '2026-03-16 22:43:53'),
(678, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-16 22:55:49'),
(679, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-16 22:55:56'),
(680, 3, 'page_saved', 'Page: asdfasdfasfasf', '127.0.0.1', '2026-03-16 22:56:24'),
(681, 3, 'page_deleted', 'Page ID: 25', '127.0.0.1', '2026-03-16 22:56:36'),
(682, 3, 'page_saved', 'Page: sadfasdf', '127.0.0.1', '2026-03-16 22:56:48'),
(683, 3, 'page_deleted', 'Page ID: 26', '127.0.0.1', '2026-03-16 22:57:00'),
(684, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-16 22:57:09'),
(685, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-16 22:57:13'),
(686, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-16 22:57:14'),
(687, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-16 22:57:16'),
(688, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-16 22:57:18'),
(689, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-16 22:57:20'),
(690, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-16 23:10:23'),
(691, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-16 23:10:27'),
(692, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-16 23:11:23'),
(693, 8, 'page_saved', 'Page: asdfasf', '127.0.0.1', '2026-03-16 23:11:54'),
(694, 8, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:12:09'),
(695, 8, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:12:35'),
(696, 8, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:12:41'),
(697, 8, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:12:43'),
(698, 8, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:12:45'),
(699, 8, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:12:46'),
(700, 8, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:12:47'),
(701, 8, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:12:49'),
(702, 8, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:12:51'),
(703, 8, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:12:54'),
(704, 8, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:12:56'),
(705, 8, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:12:59'),
(706, 8, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:13:00'),
(707, 3, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:18:17'),
(708, 3, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:18:19'),
(709, 3, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:18:20'),
(710, 3, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:18:25'),
(711, 3, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:18:30'),
(712, 3, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:18:32'),
(713, 3, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:18:37'),
(714, 3, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:29:10'),
(715, 3, 'page_toggled', 'Page ID: 27, active: 1', '127.0.0.1', '2026-03-16 23:29:12'),
(716, 3, 'page_toggled', 'Page ID: 27, active: 0', '127.0.0.1', '2026-03-16 23:29:13'),
(717, 3, 'page_toggled', 'Page ID: 27', '127.0.0.1', '2026-03-16 23:42:18'),
(718, 3, 'page_toggled', 'Page ID: 27', '127.0.0.1', '2026-03-16 23:42:20'),
(719, 3, 'page_toggled', 'Page ID: 27', '127.0.0.1', '2026-03-16 23:42:22'),
(720, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-16 23:47:09'),
(721, 8, 'page_toggled', 'Page ID: 27', '127.0.0.1', '2026-03-16 23:47:21'),
(722, 8, 'page_toggled', 'Page ID: 27', '127.0.0.1', '2026-03-16 23:47:22'),
(723, 3, 'page_deleted', 'Page ID: 27', '127.0.0.1', '2026-03-17 00:09:06'),
(724, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-17 01:59:24'),
(725, 3, 'page_saved', 'Page: safdasdfasf', '127.0.0.1', '2026-03-17 02:18:11'),
(726, 3, 'page_deleted', 'Page ID: 28', '127.0.0.1', '2026-03-17 02:18:23'),
(727, 3, 'page_saved', 'Page: asdfasdfasd', '127.0.0.1', '2026-03-17 02:28:54'),
(728, 3, 'page_deleted', 'Page ID: 29', '127.0.0.1', '2026-03-17 02:29:02'),
(729, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 02:29:07'),
(730, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 02:29:08'),
(731, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 02:29:10'),
(732, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 02:29:16'),
(733, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 02:29:20'),
(734, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 02:29:25'),
(735, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 02:42:16'),
(736, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 02:42:21'),
(737, 3, 'page_saved', 'Page: sfasdfasdf', '127.0.0.1', '2026-03-17 02:44:32'),
(738, 3, 'page_toggled', 'Page ID: 30', '127.0.0.1', '2026-03-17 03:04:22'),
(739, 3, 'page_toggled', 'Page ID: 30', '127.0.0.1', '2026-03-17 03:04:24'),
(740, 3, 'page_toggled', 'Page ID: 30', '127.0.0.1', '2026-03-17 03:04:26'),
(741, 3, 'page_toggled', 'Page ID: 30', '127.0.0.1', '2026-03-17 03:04:31'),
(742, 3, 'page_toggled', 'Page ID: 30', '127.0.0.1', '2026-03-17 03:04:34'),
(743, 3, 'page_deleted', 'Page ID: 30', '127.0.0.1', '2026-03-17 03:04:41'),
(744, 3, 'page_saved', 'Page: fsdgsdfgsdg', '127.0.0.1', '2026-03-17 03:09:58'),
(745, 3, 'page_deleted', 'Page ID: 31', '127.0.0.1', '2026-03-17 03:10:03'),
(746, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:14'),
(747, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:16'),
(748, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:18'),
(749, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:19'),
(750, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:21'),
(751, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:22'),
(752, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:23'),
(753, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:25'),
(754, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:31'),
(755, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:33'),
(756, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:38'),
(757, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:47'),
(758, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:52'),
(759, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:10:55'),
(760, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:11:00'),
(761, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:11:07'),
(762, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:15:47'),
(763, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:15:49'),
(764, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:15:50'),
(765, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:16:26'),
(766, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:16:29'),
(767, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:16:30'),
(768, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:20:33'),
(769, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:20:38'),
(770, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:20:39'),
(771, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:20:42'),
(772, 3, 'page_saved', 'Page: asdfasdfsdf', '127.0.0.1', '2026-03-17 03:20:53'),
(773, 3, 'page_deleted', 'Page ID: 32', '127.0.0.1', '2026-03-17 03:21:03'),
(774, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:23:05'),
(775, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:23:08'),
(776, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:23:20'),
(777, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:23:22'),
(778, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:23:32'),
(779, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:23:34'),
(780, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:23:38'),
(781, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:23:40'),
(782, 3, 'page_saved', 'Page: asdasdasdasd', '127.0.0.1', '2026-03-17 03:25:06'),
(783, 3, 'page_deleted', 'Page ID: 33', '127.0.0.1', '2026-03-17 03:25:14'),
(784, 3, 'page_saved', 'Page: tryhrtyhrty', '127.0.0.1', '2026-03-17 03:38:36'),
(785, 3, 'page_toggled', 'Page ID: 34', '127.0.0.1', '2026-03-17 03:44:39'),
(786, 3, 'page_toggled', 'Page ID: 34', '127.0.0.1', '2026-03-17 03:44:41'),
(787, 3, 'page_deleted', 'Page ID: 34', '127.0.0.1', '2026-03-17 03:44:48'),
(788, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:47:46'),
(789, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:47:47'),
(790, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 03:47:49'),
(791, 3, 'page_saved', 'Page: xdasdasd', '127.0.0.1', '2026-03-17 03:48:01'),
(792, 3, 'page_toggled', 'Page ID: 35', '127.0.0.1', '2026-03-17 03:48:15'),
(793, 3, 'page_toggled', 'Page ID: 35', '127.0.0.1', '2026-03-17 03:48:16'),
(794, 3, 'page_toggled', 'Page ID: 35', '127.0.0.1', '2026-03-17 03:48:17'),
(795, 3, 'page_toggled', 'Page ID: 35', '127.0.0.1', '2026-03-17 03:48:18'),
(796, 3, 'page_deleted', 'Page ID: 35', '127.0.0.1', '2026-03-17 03:48:25'),
(797, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 04:01:24'),
(798, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 04:01:26'),
(799, 3, 'page_toggled', 'Page ID: 12', '127.0.0.1', '2026-03-17 04:01:28'),
(800, 3, 'page_saved', 'Page: asdfasfasf', '127.0.0.1', '2026-03-17 04:01:38'),
(801, 3, 'page_deleted', 'Page ID: 36', '127.0.0.1', '2026-03-17 04:01:43'),
(802, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:02:59'),
(803, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:03:00'),
(804, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:03:00'),
(805, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:03:01'),
(806, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:03:02'),
(807, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:03:02'),
(808, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:03:03'),
(809, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:03:03'),
(810, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:03:04'),
(811, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:03:04'),
(812, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:03:05'),
(813, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:03:05'),
(814, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:03:06'),
(815, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:03:06'),
(816, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:03:07'),
(817, 3, 'page_saved', 'Page: aedfasdfasf', '127.0.0.1', '2026-03-17 04:03:54'),
(818, 3, 'page_deleted', 'Page ID: 37', '127.0.0.1', '2026-03-17 04:03:58'),
(819, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:22:06'),
(820, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:22:08'),
(821, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:22:10'),
(822, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:22:11'),
(823, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:22:13'),
(824, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:22:14'),
(825, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:22:17'),
(826, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:22:18'),
(827, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:22:43'),
(828, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:22:44'),
(829, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:22:44'),
(830, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:22:45'),
(831, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:22:45'),
(832, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:22:46'),
(833, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:22:46'),
(834, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:22:46'),
(835, 3, 'page_saved', 'Page: sadasd', '127.0.0.1', '2026-03-17 04:37:48'),
(836, 3, 'page_deleted', 'Page ID: 38', '127.0.0.1', '2026-03-17 04:37:58'),
(837, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:38:07'),
(838, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:38:07'),
(839, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:38:08'),
(840, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:38:13'),
(841, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:38:20'),
(842, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:38:26'),
(843, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:38:30'),
(844, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:38:31'),
(845, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:39:43'),
(846, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:39:44'),
(847, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:53:14'),
(848, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:53:15'),
(849, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:53:18'),
(850, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:53:52'),
(851, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:53:53'),
(852, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 04:54:09'),
(853, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 04:54:09'),
(854, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-17 18:59:08'),
(855, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:00:52'),
(856, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:00:53'),
(857, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:00:54'),
(858, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:00:55'),
(859, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:00:56'),
(860, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:00:56'),
(861, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:00:57'),
(862, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:00:57'),
(863, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:00:58'),
(864, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:00:58'),
(865, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:00:59'),
(866, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:01:00'),
(867, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:04:25'),
(868, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:04:26'),
(869, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:04:26'),
(870, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:04:27'),
(871, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:14:47'),
(872, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:14:47'),
(873, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:14:48'),
(874, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:14:49'),
(875, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:14:50'),
(876, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:14:51'),
(877, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:14:51'),
(878, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:14:52'),
(879, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:14:52'),
(880, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:14:53'),
(881, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:14:53'),
(882, 3, 'page_saved', 'Page: ggggggggg', '127.0.0.1', '2026-03-17 19:14:58'),
(883, 3, 'page_deleted', 'Page ID: 39', '127.0.0.1', '2026-03-17 19:15:02'),
(884, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:27:40'),
(885, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:27:43'),
(886, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:27:49'),
(887, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:27:51'),
(888, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:27:52'),
(889, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:27:52'),
(890, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:27:54'),
(891, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:27:56'),
(892, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:27:57'),
(893, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:28:00'),
(894, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:28:01'),
(895, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:28:02'),
(896, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:28:03'),
(897, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:28:04'),
(898, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:28:04'),
(899, 3, 'page_saved', 'Page: yuuyuyguyu', '127.0.0.1', '2026-03-17 19:28:20'),
(900, 3, 'builtin_seo_updated', 'SEO updated for: about', '127.0.0.1', '2026-03-17 19:28:39'),
(901, 3, 'builtin_seo_updated', 'SEO updated for: about', '127.0.0.1', '2026-03-17 19:28:48'),
(902, 3, 'page_toggled', 'Page ID: 40, active: 0', '127.0.0.1', '2026-03-17 19:28:54'),
(903, 3, 'page_toggled', 'Page ID: 40, active: 1', '127.0.0.1', '2026-03-17 19:28:55'),
(904, 3, 'page_toggled', 'Page ID: 40, active: 0', '127.0.0.1', '2026-03-17 19:28:56'),
(905, 3, 'page_toggled', 'Page ID: 40, active: 1', '127.0.0.1', '2026-03-17 19:28:57'),
(906, 3, 'page_toggled', 'Page ID: 40, active: 0', '127.0.0.1', '2026-03-17 19:28:58'),
(907, 3, 'page_toggled', 'Page ID: 40, active: 1', '127.0.0.1', '2026-03-17 19:28:59'),
(908, 3, 'page_toggled', 'Page ID: 40, active: 0', '127.0.0.1', '2026-03-17 19:29:00'),
(909, 3, 'page_toggled', 'Page ID: 40, active: 1', '127.0.0.1', '2026-03-17 19:29:01'),
(910, 3, 'page_toggled', 'Page ID: 40, active: 0', '127.0.0.1', '2026-03-17 19:29:02'),
(911, 3, 'page_deleted', 'Page ID: 40', '127.0.0.1', '2026-03-17 19:29:14'),
(912, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 19:29:28'),
(913, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 19:30:23'),
(914, 3, 'page_saved', 'Page: fffff', '127.0.0.1', '2026-03-17 19:30:39'),
(915, 3, 'page_deleted', 'Page ID: 41', '127.0.0.1', '2026-03-17 19:30:50'),
(916, 3, 'faq_saved', 'What is the Tools platform?', '127.0.0.1', '2026-03-17 19:32:47'),
(917, 3, 'menu_saved', 'Menu: asdasd', '127.0.0.1', '2026-03-17 19:33:48'),
(918, 3, 'menu_deleted', 'Menu ID: 64', '127.0.0.1', '2026-03-17 19:33:59'),
(919, 3, 'menu_saved', 'Menu: asdasd', '127.0.0.1', '2026-03-17 19:34:09'),
(920, 3, 'menu_deleted', 'Menu ID: 65', '127.0.0.1', '2026-03-17 19:34:17'),
(921, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 19:38:41'),
(922, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 19:38:44'),
(923, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-17 20:24:06'),
(924, 3, 'page_saved', 'Page: sdsxxxxxxxxxxx', '127.0.0.1', '2026-03-17 20:24:19'),
(925, 3, 'page_deleted', 'Page ID: 42', '127.0.0.1', '2026-03-17 20:24:30'),
(926, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 20:24:35'),
(927, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 20:24:36'),
(928, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 20:24:37'),
(929, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 20:24:38'),
(930, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 20:24:39'),
(931, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 20:24:41'),
(932, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 20:24:42'),
(933, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 20:24:43'),
(934, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 20:24:43'),
(935, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 20:24:44'),
(936, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-17 20:37:23'),
(937, 3, 'page_saved', 'Page: sfsdf', '127.0.0.1', '2026-03-17 20:45:58'),
(938, 3, 'page_deleted', 'Page ID: 43', '127.0.0.1', '2026-03-17 20:46:06'),
(939, 3, 'page_saved', 'Page: fgbgbgbgbgbgbgbgbgbgbgbgbgb', '127.0.0.1', '2026-03-17 20:46:23'),
(940, 3, 'page_deleted', 'Page ID: 44', '127.0.0.1', '2026-03-17 20:46:31'),
(941, 3, 'page_saved', 'Page: rfgvbrfgvbrfgvbrfgvbrfgvbrfgvbrfgvbrfgvbrfgvbrfgvbrfgvb', '127.0.0.1', '2026-03-17 20:46:51'),
(942, 3, 'page_deleted', 'Page ID: 45', '127.0.0.1', '2026-03-17 20:46:59'),
(943, 3, 'menu_saved', 'Menu: xvxvxvxvxvxv', '127.0.0.1', '2026-03-17 20:47:08'),
(944, 3, 'menu_deleted', 'Menu ID: 66', '127.0.0.1', '2026-03-17 20:47:16'),
(945, 3, 'page_saved', 'Page: sadfasdasd', '127.0.0.1', '2026-03-17 20:48:36'),
(946, 3, 'page_deleted', 'Page ID: 46', '127.0.0.1', '2026-03-17 20:48:45'),
(947, 3, 'page_saved', 'Page: dzsafasdfazdf', '127.0.0.1', '2026-03-17 21:13:39'),
(948, 3, 'page_deleted', 'Page ID: 47', '127.0.0.1', '2026-03-17 21:13:48'),
(949, 3, 'page_saved', 'Page: wsadasdasd', '127.0.0.1', '2026-03-17 21:14:04'),
(950, 3, 'page_deleted', 'Page ID: 48', '127.0.0.1', '2026-03-17 21:14:13'),
(951, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 21:14:16'),
(952, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 21:14:18'),
(953, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 21:14:19'),
(954, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 21:14:20'),
(955, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 21:14:26'),
(956, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 21:14:28'),
(957, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 21:14:34'),
(958, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 21:14:34'),
(959, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 21:14:41'),
(960, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 21:14:45'),
(961, 3, 'page_saved', 'Page: aksh-1', '127.0.0.1', '2026-03-17 21:15:44'),
(962, 3, 'page_saved', 'Page: aksh-1', '127.0.0.1', '2026-03-17 21:15:57'),
(963, 3, 'page_deleted', 'Page ID: 49', '127.0.0.1', '2026-03-17 21:16:12'),
(964, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 21:16:31'),
(965, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 21:16:37'),
(966, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-17 21:18:02'),
(967, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-17 21:18:10'),
(968, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-17 21:18:16'),
(969, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-17 21:18:21'),
(970, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 21:19:33'),
(971, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 21:19:34'),
(972, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 21:19:35'),
(973, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 21:19:37'),
(974, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 21:19:38'),
(975, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 21:19:40'),
(976, 3, 'page_saved', 'Page: gdfgdfg', '127.0.0.1', '2026-03-17 21:19:54'),
(977, 3, 'page_deleted', 'Page ID: 50', '127.0.0.1', '2026-03-17 21:20:01'),
(978, 3, 'page_saved', 'Page: dfgdfgf', '127.0.0.1', '2026-03-17 21:20:15'),
(979, 3, 'page_toggled', 'Page ID: 51, active: 0', '127.0.0.1', '2026-03-17 21:20:21'),
(980, 3, 'page_toggled', 'Page ID: 51, active: 1', '127.0.0.1', '2026-03-17 21:20:22'),
(981, 3, 'page_deleted', 'Page ID: 51', '127.0.0.1', '2026-03-17 21:20:26'),
(982, 3, 'page_saved', 'Page: dsadasdad', '127.0.0.1', '2026-03-17 21:20:49'),
(983, 3, 'page_toggled', 'Page ID: 52, active: 0', '127.0.0.1', '2026-03-17 21:20:55'),
(984, 3, 'page_toggled', 'Page ID: 52, active: 1', '127.0.0.1', '2026-03-17 21:20:57'),
(985, 3, 'page_deleted', 'Page ID: 52', '127.0.0.1', '2026-03-17 21:21:03'),
(986, 3, 'page_saved', 'Page: sadfasdf', '127.0.0.1', '2026-03-17 21:22:19'),
(987, 3, 'page_deleted', 'Page ID: 53', '127.0.0.1', '2026-03-17 21:22:25'),
(988, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:32:52'),
(989, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:32:54'),
(990, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-17 21:32:58'),
(991, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-17 21:33:01'),
(992, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-17 21:33:04'),
(993, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-17 21:33:08'),
(994, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-17 21:33:14'),
(995, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-17 21:33:16'),
(996, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-17 21:35:40'),
(997, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:35:43'),
(998, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-17 21:35:46'),
(999, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:35:48'),
(1000, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:37:47'),
(1001, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:37:51'),
(1002, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-17 21:37:54'),
(1003, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-17 21:37:57'),
(1004, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-17 21:38:00'),
(1005, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-17 21:41:08'),
(1006, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-17 21:41:19'),
(1007, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-17 21:42:56'),
(1008, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-17 21:43:04'),
(1009, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-17 21:43:12'),
(1010, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-17 21:43:32'),
(1011, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-17 21:43:34'),
(1012, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-17 21:43:37'),
(1013, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-17 21:43:53'),
(1014, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-17 21:43:56'),
(1015, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:44:01'),
(1016, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 21:44:04'),
(1017, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 21:44:09'),
(1018, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:44:13'),
(1019, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:44:17'),
(1020, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:44:34'),
(1021, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-17 21:44:39'),
(1022, 3, 'cm_about_saved', 'About Page content saved', '127.0.0.1', '2026-03-17 21:44:45'),
(1023, 3, 'faq_saved', 'asdasd', '127.0.0.1', '2026-03-17 22:13:17'),
(1024, 3, 'faq_deleted', 'ID: 14', '127.0.0.1', '2026-03-17 22:13:31'),
(1025, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:14:20'),
(1026, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:14:21'),
(1027, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:14:22'),
(1028, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:14:23'),
(1029, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:15:13'),
(1030, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:15:15'),
(1031, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:15:16'),
(1032, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:15:17'),
(1033, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:15:18'),
(1034, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:15:19'),
(1035, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:15:20'),
(1036, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:15:21'),
(1037, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:15:22'),
(1038, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:15:23'),
(1039, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:15:24'),
(1040, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:15:26'),
(1041, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:15:27'),
(1042, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:15:28'),
(1043, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:15:29'),
(1044, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:15:43'),
(1045, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:15:48'),
(1046, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:15:52'),
(1047, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:15:55'),
(1048, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:16:00'),
(1049, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:16:02'),
(1050, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:16:02'),
(1051, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:16:03'),
(1052, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:16:04'),
(1053, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:16:24'),
(1054, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:16:25'),
(1055, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:16:26'),
(1056, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:16:26'),
(1057, 3, 'page_saved', 'Page: asddasd', '127.0.0.1', '2026-03-17 22:16:30'),
(1058, 3, 'page_deleted', 'Page ID: 54', '127.0.0.1', '2026-03-17 22:16:37'),
(1059, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:16:43'),
(1060, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:16:45'),
(1061, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:16:46'),
(1062, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:16:47'),
(1063, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:16:48'),
(1064, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:16:49'),
(1065, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:17:05'),
(1066, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:17:06'),
(1067, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:17:07'),
(1068, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:17:08'),
(1069, 3, 'page_saved', 'Page: dasasdasd', '127.0.0.1', '2026-03-17 22:17:14'),
(1070, 3, 'page_deleted', 'Page ID: 55', '127.0.0.1', '2026-03-17 22:17:21'),
(1071, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:17:46'),
(1072, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:17:47'),
(1073, 3, 'page_saved', 'Page: asdfasdfaf', '127.0.0.1', '2026-03-17 22:17:51'),
(1074, 3, 'page_deleted', 'Page ID: 56', '127.0.0.1', '2026-03-17 22:17:55'),
(1075, 3, 'page_saved', 'Page: asdsadasd', '127.0.0.1', '2026-03-17 22:18:57'),
(1076, 3, 'page_deleted', 'Page ID: 57', '127.0.0.1', '2026-03-17 22:19:01'),
(1077, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-17 22:21:24'),
(1078, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:29:02'),
(1079, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:29:03'),
(1080, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:29:04'),
(1081, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:29:05'),
(1082, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:29:06'),
(1083, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:29:06'),
(1084, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:29:07'),
(1085, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:29:08'),
(1086, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:29:09'),
(1087, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:29:09'),
(1088, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:29:10'),
(1089, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:29:11'),
(1090, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-17 22:29:13'),
(1091, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-17 22:29:14'),
(1092, 3, 'page_saved', 'Page: sdzfazsdfazsf', '127.0.0.1', '2026-03-17 22:29:42'),
(1093, 3, 'page_deleted', 'Page ID: 58', '127.0.0.1', '2026-03-17 22:30:27'),
(1094, 3, 'ip_blocked', 'Blocked session IP: 127.0.0.1', '127.0.0.1', '2026-03-17 22:33:36'),
(1095, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-17 22:33:41'),
(1096, 3, 'menu_saved', 'Menu: qwedf', '127.0.0.1', '2026-03-18 00:21:25'),
(1097, 3, 'menu_deleted', 'Menu ID: 68', '127.0.0.1', '2026-03-18 00:21:31'),
(1098, 3, 'menu_saved', 'Menu: gfhg', '127.0.0.1', '2026-03-18 00:23:35'),
(1099, 3, 'menu_deleted', 'Menu ID: 69', '127.0.0.1', '2026-03-18 00:23:47'),
(1100, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:47:47'),
(1101, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:47:48'),
(1102, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:47:50'),
(1103, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:47:51'),
(1104, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:47:52'),
(1105, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:47:53'),
(1106, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:47:54'),
(1107, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:47:56'),
(1108, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:47:57'),
(1109, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:47:58'),
(1110, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:48:00'),
(1111, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:48:01'),
(1112, 3, 'page_saved', 'Page: sadasdasd', '127.0.0.1', '2026-03-18 00:48:06'),
(1113, 3, 'page_deleted', 'Page ID: 59', '127.0.0.1', '2026-03-18 00:48:11'),
(1114, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:48:41'),
(1115, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:48:42'),
(1116, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:48:43'),
(1117, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:48:47'),
(1118, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:48:48'),
(1119, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:52:56'),
(1120, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:53:04'),
(1121, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:53:11'),
(1122, 3, 'page_saved', 'Page: asdfasdfasdfasdfaf', '127.0.0.1', '2026-03-18 00:53:20'),
(1123, 3, 'page_toggled', 'Page ID: 60, active: 0', '127.0.0.1', '2026-03-18 00:53:44'),
(1124, 3, 'page_toggled', 'Page ID: 60, active: 1', '127.0.0.1', '2026-03-18 00:53:48'),
(1125, 3, 'page_deleted', 'Page ID: 60', '127.0.0.1', '2026-03-18 00:53:53'),
(1126, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:54:08'),
(1127, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:54:10'),
(1128, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:54:13'),
(1129, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:54:15'),
(1130, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:54:26'),
(1131, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:54:29'),
(1132, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:54:33'),
(1133, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:54:36'),
(1134, 3, 'page_saved', 'Page: asdasdasd', '127.0.0.1', '2026-03-18 00:54:43'),
(1135, 3, 'page_deleted', 'Page ID: 61', '127.0.0.1', '2026-03-18 00:54:48'),
(1136, 3, 'page_toggled', 'Page ID: 12, active: 0', '127.0.0.1', '2026-03-18 00:55:12'),
(1137, 3, 'page_toggled', 'Page ID: 12, active: 1', '127.0.0.1', '2026-03-18 00:55:16'),
(1138, 3, 'cm_home_saved', 'Home Page content saved', '127.0.0.1', '2026-03-18 00:55:24'),
(1139, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-18 01:13:19'),
(1140, 3, 'tool_card_saved', 'Tool card saved: aaaaaaaaaaaaaaaa', '127.0.0.1', '2026-03-18 01:44:42'),
(1141, 3, 'tool_card_deleted', 'Tool card deleted ID: 24', '127.0.0.1', '2026-03-18 01:47:41'),
(1142, 3, 'ticket_submitted', 'Ticket submitted: TKT-260317-33D23', '127.0.0.1', '2026-03-18 01:50:54'),
(1143, 3, 'ticket_user_blocked', 'Blocked user for ticket #13', '127.0.0.1', '2026-03-18 01:52:14'),
(1144, 3, 'ticket_user_unblocked', 'Unblocked user for ticket #13', '127.0.0.1', '2026-03-18 01:52:25'),
(1145, 3, 'ticket_submitted', 'Ticket submitted: TKT-260317-B54C9', '127.0.0.1', '2026-03-18 02:57:10'),
(1146, 3, 'ticket_submitted', 'Ticket submitted: TKT-260317-A108C', '127.0.0.1', '2026-03-18 03:14:05'),
(1147, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-18 03:31:20'),
(1148, 8, 'ticket_submitted', 'Ticket submitted: TKT-260317-D5DFA', '127.0.0.1', '2026-03-18 03:32:06'),
(1149, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-18 14:36:34'),
(1150, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-18 16:14:53'),
(1151, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-19 20:44:35'),
(1152, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-20 17:52:32'),
(1153, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-20 17:53:00'),
(1154, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-20 17:53:09'),
(1155, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-20 19:26:39'),
(1156, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-20 22:06:05'),
(1157, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-21 21:57:02'),
(1158, 3, 'ticket_user_blocked', 'Blocked user for ticket #16', '127.0.0.1', '2026-03-21 22:30:13'),
(1159, 3, 'ticket_user_unblocked', 'Unblocked user for ticket #16', '127.0.0.1', '2026-03-21 22:30:25'),
(1160, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-21 22:31:20'),
(1161, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-21 22:31:39'),
(1162, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 22:33:17'),
(1163, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 22:33:19'),
(1164, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 22:33:20'),
(1165, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 22:33:21'),
(1166, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 22:33:35'),
(1167, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 22:33:35'),
(1168, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 22:33:36'),
(1169, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 22:33:37'),
(1170, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 8', '127.0.0.1', '2026-03-21 22:49:52'),
(1171, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-21 22:50:03'),
(1172, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 22:50:14'),
(1173, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 22:50:15'),
(1174, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 23:06:13'),
(1175, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 23:06:15'),
(1176, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 23:06:20'),
(1177, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-21 23:06:21'),
(1178, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-21 23:15:16'),
(1179, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-21 23:15:21'),
(1180, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-21 23:15:24');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(1181, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-21 23:15:39'),
(1182, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-21 23:15:44'),
(1183, 3, 'ip_blocked', 'Blocked IP 127.0.0.1 for user ID 8', '127.0.0.1', '2026-03-22 00:25:07'),
(1184, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-22 00:25:16'),
(1185, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-22 12:50:09'),
(1186, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-22 13:34:32'),
(1187, 3, 'cache_cleared', 'Cache type: page cleared', '127.0.0.1', '2026-03-22 14:04:59'),
(1188, 3, 'cache_cleared', 'Cache type: db cleared', '127.0.0.1', '2026-03-22 14:05:32'),
(1189, 3, 'cache_cleared', 'Cache type: all cleared', '127.0.0.1', '2026-03-22 14:06:20'),
(1190, 3, 'cache_cleared', 'Cache type: db cleared', '127.0.0.1', '2026-03-22 14:06:39'),
(1191, 3, 'cache_cleared', 'Cache type: image cleared', '127.0.0.1', '2026-03-22 14:06:43'),
(1192, 3, 'cache_cleared', 'Cache type: image cleared', '127.0.0.1', '2026-03-22 14:09:10'),
(1193, 3, 'cache_cleared', 'Cache type: page cleared', '127.0.0.1', '2026-03-22 14:09:14'),
(1194, 3, 'cache_cleared', 'Cache type: page cleared', '127.0.0.1', '2026-03-22 14:11:12'),
(1195, 3, 'cache_cleared', 'Cache type: all cleared', '127.0.0.1', '2026-03-22 14:11:31'),
(1196, 3, 'cache_cleared', 'Cache type: page cleared', '127.0.0.1', '2026-03-22 14:11:41'),
(1197, 3, 'cache_cleared', 'Cache type: page cleared', '127.0.0.1', '2026-03-22 14:35:37'),
(1198, 3, 'cache_cleared', 'Cache type: image cleared', '127.0.0.1', '2026-03-22 14:35:43'),
(1199, 3, 'cache_cleared', 'Real Cache type: image cleared completely', '127.0.0.1', '2026-03-22 14:53:39'),
(1200, 3, 'cache_cleared', 'Real Cache type: page cleared completely', '127.0.0.1', '2026-03-22 14:54:18'),
(1201, 3, 'cache_cleared', 'Real Cache type: db cleared completely', '127.0.0.1', '2026-03-22 14:54:46'),
(1202, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-22 14:55:34'),
(1203, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-22 14:55:38'),
(1204, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-22 14:55:46'),
(1205, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-22 14:55:53'),
(1206, 3, 'cache_cleared', 'Real Cache type: all cleared completely', '127.0.0.1', '2026-03-22 15:43:13'),
(1207, 3, 'cache_cleared', 'Real Cache type: page cleared completely', '127.0.0.1', '2026-03-22 16:05:58'),
(1208, 3, 'cache_cleared', 'Real Cache type: all cleared completely', '127.0.0.1', '2026-03-22 16:06:02'),
(1209, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-22 16:08:22'),
(1210, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-22 16:08:30'),
(1211, 3, 'cache_cleared', 'Real Cache type: page cleared completely', '127.0.0.1', '2026-03-22 16:09:19'),
(1212, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-22 16:10:17'),
(1213, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-22 16:10:34'),
(1214, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-22 16:31:29'),
(1215, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-22 16:31:40'),
(1216, 3, 'cache_cleared', 'Real Cache type: page cleared completely', '127.0.0.1', '2026-03-22 16:49:58'),
(1217, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-22 16:59:14'),
(1218, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-22 16:59:25'),
(1219, 3, 'cache_cleared', 'Real Cache type: page cleared completely', '127.0.0.1', '2026-03-22 17:14:06'),
(1220, 3, 'cache_cleared', 'Real Cache type: db cleared completely', '127.0.0.1', '2026-03-22 17:14:09'),
(1221, 3, 'cache_cleared', 'Real Cache type: all cleared completely', '127.0.0.1', '2026-03-22 17:14:13'),
(1222, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-22 17:15:58'),
(1223, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-22 17:20:01'),
(1224, 3, 'ip_blocked', 'Blocked IP: 127.0.0.1 | Reason: Multiple failed login attempts (1x in 24h)', '127.0.0.1', '2026-03-22 18:58:23'),
(1225, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-22 18:58:29'),
(1226, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-22 18:58:40'),
(1227, 3, 'tool_card_saved', 'Tool card saved: Image Converter', '127.0.0.1', '2026-03-22 19:26:09'),
(1228, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-22 22:27:25'),
(1229, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-22 22:27:26'),
(1230, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-22 22:27:27'),
(1231, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-22 22:27:28'),
(1232, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-22 22:33:16'),
(1233, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-22 22:33:17'),
(1234, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-22 22:33:23'),
(1235, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-22 22:33:28'),
(1236, 3, 'user_saved', 'User: mdrazibkhan1057@gmail.com', '127.0.0.1', '2026-03-22 22:36:51'),
(1237, 3, 'user_deleted', 'User ID: 13', '127.0.0.1', '2026-03-22 22:37:18'),
(1238, 3, 'user_saved', 'User: mdrazibkhan16605@gmail.com', '127.0.0.1', '2026-03-22 23:14:56'),
(1239, 3, 'user_deleted', 'User ID: 14', '127.0.0.1', '2026-03-22 23:16:06'),
(1240, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-22 23:48:30'),
(1241, 3, 'user_toggled', 'Toggled status for user ID: 8', '127.0.0.1', '2026-03-22 23:48:34'),
(1242, 3, 'user_saved', 'User: mdrazibkhan155555505@gmail.com', '127.0.0.1', '2026-03-22 23:49:18'),
(1243, 3, 'user_deleted', 'User ID: 15', '127.0.0.1', '2026-03-22 23:49:31'),
(1244, 3, 'user_saved', 'User: mdrazibkhan423542355105@gmail.com', '127.0.0.1', '2026-03-22 23:53:25'),
(1245, 3, 'user_deleted', 'User ID: 16', '127.0.0.1', '2026-03-22 23:53:46'),
(1246, 3, 'profile_updated', 'Profile name/avatar updated', '127.0.0.1', '2026-03-22 23:55:09'),
(1247, 3, 'email_updated', 'Admin email address updated', '127.0.0.1', '2026-03-22 23:55:11'),
(1248, 3, 'profile_updated', 'Profile name/avatar updated', '127.0.0.1', '2026-03-22 23:55:19'),
(1249, 3, 'profile_updated', 'Profile name/avatar updated', '127.0.0.1', '2026-03-22 23:56:08'),
(1250, 3, 'profile_updated', 'Profile updated successfully', '127.0.0.1', '2026-03-23 00:18:31'),
(1251, 3, 'profile_updated', 'Profile updated successfully', '127.0.0.1', '2026-03-23 00:18:37'),
(1252, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-23 00:48:46'),
(1253, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-23 00:49:07'),
(1254, 3, 'profile_updated', 'Profile updated successfully', '127.0.0.1', '2026-03-23 01:08:21'),
(1255, 3, 'cache_cleared', 'Real Cache type: page cleared completely', '127.0.0.1', '2026-03-23 01:30:48'),
(1256, 3, 'cache_cleared', 'Real Cache type: image cleared completely', '127.0.0.1', '2026-03-23 01:30:52'),
(1257, 3, 'cache_cleared', 'Real Cache type: image cleared completely', '127.0.0.1', '2026-03-23 01:30:59'),
(1258, 3, 'settings_footer', 'Footer settings saved', '127.0.0.1', '2026-03-23 01:32:06'),
(1259, 3, 'settings_footer', 'Footer settings saved', '127.0.0.1', '2026-03-23 01:32:18'),
(1260, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-23 01:33:20'),
(1261, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-23 01:33:30'),
(1262, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 03:30:19'),
(1263, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 03:31:45'),
(1264, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-23 03:36:59'),
(1265, 3, 'settings_navbar', 'Header settings saved', '127.0.0.1', '2026-03-23 03:37:47'),
(1266, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 03:53:22'),
(1267, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 03:54:23'),
(1268, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 03:58:05'),
(1269, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-23 03:58:21'),
(1270, 3, 'cm_contact_saved', 'Contact Page content saved', '127.0.0.1', '2026-03-23 03:58:40'),
(1271, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-23 19:17:57'),
(1272, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-23 19:25:14'),
(1273, 3, 'cm_form_saved', 'Contact Form & Popup saved', '127.0.0.1', '2026-03-23 19:25:37'),
(1274, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 19:25:57'),
(1275, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 19:27:33'),
(1276, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 19:54:08'),
(1277, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 19:56:54'),
(1278, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 19:59:02'),
(1279, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 20:34:34'),
(1280, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 20:35:26'),
(1281, 3, 'cm_chat_saved', 'Chat Widget settings saved', '127.0.0.1', '2026-03-23 20:41:36'),
(1282, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-23 21:13:41'),
(1283, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-23 21:16:37'),
(1284, 3, 'settings_security', 'Security settings saved', '127.0.0.1', '2026-03-23 21:18:08'),
(1285, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-23 22:09:50'),
(1286, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-23 22:44:54'),
(1287, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-23 23:09:45'),
(1288, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-23 23:10:41'),
(1289, 3, 'ip_blocked', 'Blocked IP: 127.0.0.1 | Reason: Multiple failed login attempts (2x in 24h)', '127.0.0.1', '2026-03-23 23:11:03'),
(1290, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-23 23:11:30'),
(1291, 3, 'ip_unblocked', 'Unblocked IP: 127.0.0.1', '127.0.0.1', '2026-03-23 23:11:39'),
(1292, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-23 23:12:33'),
(1293, 3, 'ticket_submitted', 'Ticket submitted: TKT-260323-267A7', '127.0.0.1', '2026-03-23 23:16:40'),
(1294, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-23 23:21:41'),
(1295, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-23 23:22:05'),
(1296, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-23 23:30:20'),
(1297, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-23 23:30:53'),
(1298, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-24 00:10:45'),
(1299, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-24 20:50:38'),
(1300, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-24 21:18:23'),
(1301, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-24 23:13:21'),
(1302, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-25 00:42:20'),
(1303, 3, 'page_saved', 'Page: adfasdfasdf', '127.0.0.1', '2026-03-25 00:44:26'),
(1304, 3, 'page_saved', 'Page: adfasdfasdf', '127.0.0.1', '2026-03-25 00:44:36'),
(1305, 3, 'page_deleted', 'Page ID: 62', '127.0.0.1', '2026-03-25 00:46:03'),
(1306, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-25 01:11:34'),
(1307, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-25 02:41:58'),
(1308, 8, 'ticket_submitted', 'Ticket submitted: TKT-260324-6F3FC', '127.0.0.1', '2026-03-25 02:43:19'),
(1309, 3, 'ticket_replied', 'Admin replied to ticket #18', '127.0.0.1', '2026-03-25 02:44:29'),
(1310, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-25 02:48:31'),
(1311, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-25 02:48:52'),
(1312, 3, 'cache_cleared', 'Real Cache type: page cleared completely', '127.0.0.1', '2026-03-25 03:05:20'),
(1313, 3, 'cache_cleared', 'Real Cache type: image cleared completely', '127.0.0.1', '2026-03-25 03:05:23'),
(1314, 3, 'cache_cleared', 'Real Cache type: all cleared completely', '127.0.0.1', '2026-03-25 03:05:25'),
(1315, 8, 'ticket_submitted', 'Ticket submitted: TKT-260324-984DC', '127.0.0.1', '2026-03-25 03:11:01'),
(1316, 8, 'ticket_submitted', 'Ticket submitted: TKT-260324-ECBEF', '127.0.0.1', '2026-03-25 03:53:33'),
(1317, 3, 'ticket_replied', 'Admin replied to ticket #20', '127.0.0.1', '2026-03-25 03:55:08'),
(1318, 8, 'ticket_replied', 'User replied to ticket #20', '127.0.0.1', '2026-03-25 03:55:29'),
(1319, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-25 03:57:23'),
(1320, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-25 04:00:43'),
(1321, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-25 04:06:49'),
(1322, 8, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-25 04:07:50'),
(1323, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-25 04:08:50'),
(1324, 3, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-26 18:55:37'),
(1325, 8, 'login', 'User logged in (no 2FA)', '127.0.0.1', '2026-03-26 18:57:15'),
(1326, 8, 'ticket_submitted', 'Ticket submitted: TKT-260326-B7274', '127.0.0.1', '2026-03-26 19:01:19'),
(1327, 3, 'ticket_replied', 'Admin replied to ticket #21', '127.0.0.1', '2026-03-26 19:01:47'),
(1328, 3, 'tool_card_saved', 'Tool card saved: Image Converter', '127.0.0.1', '2026-03-26 21:00:18'),
(1329, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-26 21:17:08'),
(1330, 3, 'cache_cleared', 'Real Cache type: all cleared completely', '127.0.0.1', '2026-03-26 21:28:52'),
(1331, 3, 'cache_cleared', 'Real Cache type: page cleared completely', '127.0.0.1', '2026-03-26 21:28:56'),
(1332, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-26 21:29:30'),
(1333, 3, 'page_saved', 'Page: image-converter', '127.0.0.1', '2026-03-26 21:33:09'),
(1334, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-26 21:41:55'),
(1335, 3, 'settings_general', 'General settings saved', '127.0.0.1', '2026-03-26 21:42:27'),
(1336, 3, '2fa_disabled', 'Global 2FA disabled by: Hridoy Fahad', '127.0.0.1', '2026-03-26 21:45:39'),
(1337, 3, 'user_saved', 'User: mdhridoysikder329@gmail.com', '127.0.0.1', '2026-03-26 21:50:52'),
(1338, 3, 'profile_updated', 'Profile updated successfully', '127.0.0.1', '2026-03-26 21:52:14'),
(1339, 3, 'user_deleted', 'User ID: 8', '127.0.0.1', '2026-03-26 21:53:30'),
(1340, 3, '2fa_enabled', 'Global 2FA enabled by: MD: Hridoy Sikder', '127.0.0.1', '2026-03-26 22:22:49'),
(1341, 3, '2fa_disabled', 'Global 2FA disabled by: MD: Hridoy Sikder', '127.0.0.1', '2026-03-26 22:23:08'),
(1342, 3, 'attempt_deleted', 'Deleted login attempts for IP: 127.0.0.1', '127.0.0.1', '2026-03-26 22:25:30'),
(1343, 3, '2fa_enabled', 'Global 2FA enabled by: MD: Hridoy Sikder', '127.0.0.1', '2026-03-26 22:29:55'),
(1344, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-26 22:31:42'),
(1345, 17, 'login', 'Admin login with 2FA verified', '127.0.0.1', '2026-03-26 22:32:05'),
(1346, 3, 'user_saved', 'User: mdkhan773355@gmail.com', '127.0.0.1', '2026-03-26 22:32:38'),
(1347, 3, 'user_deleted', 'User ID: 17', '127.0.0.1', '2026-03-26 22:32:40'),
(1348, 3, '2fa_disabled', 'Global 2FA disabled by: MD: Hridoy Sikder', '127.0.0.1', '2026-03-26 22:32:55');

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int NOT NULL,
  `session_id` int NOT NULL,
  `sender` enum('user','admin') NOT NULL DEFAULT 'user',
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `admin_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chat_sessions`
--

CREATE TABLE `chat_sessions` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `session_key` varchar(64) NOT NULL,
  `visitor_name` varchar(100) DEFAULT 'Guest',
  `visitor_email` varchar(150) DEFAULT NULL,
  `visitor_ip` varchar(45) DEFAULT NULL,
  `is_blocked` tinyint(1) DEFAULT '0',
  `is_read` tinyint(1) DEFAULT '0',
  `last_message_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `user_typing_at` datetime DEFAULT NULL,
  `admin_typing_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chat_settings`
--

CREATE TABLE `chat_settings` (
  `id` int NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `chat_settings`
--

INSERT INTO `chat_settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'chat_toggle_bg', '#fa9e00'),
(2, 'chat_toggle_icon', 'bi-chat-dots-fill'),
(3, 'chat_toggle_size', '58'),
(4, 'chat_header_bg', 'linear-gradient(135deg,#25ABE1,#0e4f72)'),
(5, 'chat_header_icon', 'bi-headset'),
(6, 'chat_header_title', 'Support Live Chat'),
(7, 'chat_header_subtitle', 'Online We reply quickly'),
(8, 'chat_header_icon_bg', 'rgba(255,255,255,0.2)'),
(9, 'chat_body_bg', '#f8fafc'),
(10, 'chat_user_bubble_bg', '#25ABE1'),
(11, 'chat_user_bubble_color', '#ffffff'),
(12, 'chat_admin_bubble_bg', '#ffffff'),
(13, 'chat_admin_bubble_color', '#1a1a2e'),
(14, 'chat_input_border', '#e4eaf0'),
(15, 'chat_input_focus', '#25ABE1'),
(16, 'chat_send_btn_bg', 'linear-gradient(135deg,#25ABE1,#0e4f72)'),
(17, 'chat_box_width', '340'),
(18, 'chat_box_border_radius', '20'),
(19, 'chat_placeholder', 'Type your message...'),
(20, 'chat_footer_bg', '#ffffff'),
(21, 'chat_box_shadow', '0 20px 60px rgba(0,0,0,0.18)');

-- --------------------------------------------------------

--
-- Table structure for table `custom_codes`
--

CREATE TABLE `custom_codes` (
  `id` int NOT NULL,
  `location` enum('header','footer','admin_header') NOT NULL DEFAULT 'header',
  `type` enum('html','css_js') NOT NULL DEFAULT 'html',
  `title` varchar(120) NOT NULL DEFAULT 'Untitled',
  `code` mediumtext,
  `name` varchar(255) NOT NULL DEFAULT '',
  `html` mediumtext,
  `css` mediumtext,
  `js` mediumtext,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `custom_codes`
--

INSERT INTO `custom_codes` (`id`, `location`, `type`, `title`, `code`, `name`, `html`, `css`, `js`, `is_active`, `created_at`, `updated_at`) VALUES
(6, 'footer', 'html', 'Right side click off', '<style>\r\n    /* Right Click Of  */\r\n    body {\r\n        -webkit-user-select: none;\r\n        -moz-user-select: none;\r\n        -ms-user-select: none; \r\n        user-select: none;\r\n    }\r\n    \r\n    /* Image icon  (drag) Off */\r\n    img, svg, a, i {\r\n        -webkit-user-drag: none;\r\n        -khtml-user-drag: none;\r\n        -moz-user-drag: none;\r\n        -o-user-drag: none;\r\n        user-drag: none;\r\n    }\r\n</style>\r\n\r\n<script>\r\n    // Right Click\r\n    document.addEventListener(\'contextmenu\', function(e) {\r\n        e.preventDefault();\r\n    });\r\n\r\n    // (F12, Ctrl+U, Ctrl+Shift+I, Ctrl+Shift+J) Click of\r\n    document.addEventListener(\'keydown\', function(e) {\r\n        if (\r\n            e.keyCode === 123 || // F12 (Inspect Element)\r\n            (e.ctrlKey && e.shiftKey && (e.keyCode === 73 || e.keyCode === 74)) || // Ctrl+Shift+I / J\r\n            (e.ctrlKey && e.keyCode === 85) // Ctrl+U (View Source)\r\n        ) {\r\n            e.preventDefault();\r\n        }\r\n    });\r\n\r\n    // Image off\r\n    document.addEventListener(\'dragstart\', function(e) {\r\n        e.preventDefault();\r\n    });\r\n</script>\r\n', '', NULL, NULL, NULL, 1, '2026-03-10 22:26:16', '2026-03-25 04:09:15'),
(17, 'admin_header', 'html', 'Right side click off', '<style>\r\n    /* Right Click Of  */\r\n    body {\r\n        -webkit-user-select: none;\r\n        -moz-user-select: none;\r\n        -ms-user-select: none; \r\n        user-select: none;\r\n    }\r\n    \r\n    /* Image icon  (drag) Off */\r\n    img, svg, a, i {\r\n        -webkit-user-drag: none;\r\n        -khtml-user-drag: none;\r\n        -moz-user-drag: none;\r\n        -o-user-drag: none;\r\n        user-drag: none;\r\n    }\r\n</style>\r\n\r\n<script>\r\n    // Right Click\r\n    document.addEventListener(\'contextmenu\', function(e) {\r\n        e.preventDefault();\r\n    });\r\n\r\n    // (F12, Ctrl+U, Ctrl+Shift+I, Ctrl+Shift+J) Click of\r\n    document.addEventListener(\'keydown\', function(e) {\r\n        if (\r\n            e.keyCode === 123 || // F12 (Inspect Element)\r\n            (e.ctrlKey && e.shiftKey && (e.keyCode === 73 || e.keyCode === 74)) || // Ctrl+Shift+I / J\r\n            (e.ctrlKey && e.keyCode === 85) // Ctrl+U (View Source)\r\n        ) {\r\n            e.preventDefault();\r\n        }\r\n    });\r\n\r\n    // Image off\r\n    document.addEventListener(\'dragstart\', function(e) {\r\n        e.preventDefault();\r\n    });\r\n</script>\r\n', '', NULL, NULL, NULL, 1, '2026-03-15 23:04:58', '2026-03-26 22:22:59');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int NOT NULL,
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `sort_order` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `sort_order`, `is_active`, `created_at`) VALUES
(1, 'What is the Tools platform?', 'Tools is an all-in-one AI-powered platform for freelancers offering image conversion, blog writing, image generation and much more.', 1, 1, '2026-03-03 01:24:39'),
(2, 'Do I need an account to use the tools?', 'Yes, you need to log in to access tools. This ensures security and personalization of your experience.', 2, 1, '2026-03-03 01:24:39'),
(3, 'Is my data secure?', 'Absolutely. We use multiple security layers including IP blocking, brute force protection, and encrypted sessions.', 3, 1, '2026-03-03 01:24:39'),
(4, 'Can I add custom tools?', 'Yes! Each tool page supports custom HTML, CSS, and JavaScript widgets — fully isolated from the main site.', 4, 1, '2026-03-03 01:24:39'),
(5, 'How do I get started?', 'Log in with your credentials and you will have immediate access to all available tools.', 5, 1, '2026-03-03 01:24:39');

-- --------------------------------------------------------

--
-- Table structure for table `footer_quicklinks`
--

CREATE TABLE `footer_quicklinks` (
  `id` int NOT NULL,
  `link_label` varchar(120) NOT NULL,
  `link_url` varchar(500) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `footer_quick_links`
--

CREATE TABLE `footer_quick_links` (
  `id` int NOT NULL,
  `label` varchar(120) NOT NULL,
  `url` varchar(255) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `footer_quick_links`
--

INSERT INTO `footer_quick_links` (`id`, `label`, `url`, `sort_order`) VALUES
(1, 'fdsg', '/fgfgh', 0);

-- --------------------------------------------------------

--
-- Table structure for table `footer_tools`
--

CREATE TABLE `footer_tools` (
  `id` int NOT NULL,
  `tool_name` varchar(120) NOT NULL,
  `tool_url` varchar(500) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hero_section`
--

CREATE TABLE `hero_section` (
  `id` int NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` text,
  `description` text,
  `btn1_text` varchar(100) DEFAULT 'Get Started',
  `btn1_link` varchar(255) DEFAULT '#',
  `btn2_text` varchar(100) DEFAULT 'Learn More',
  `btn2_link` varchar(255) DEFAULT '#',
  `is_active` tinyint(1) DEFAULT '1',
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hero_section`
--

INSERT INTO `hero_section` (`id`, `title`, `subtitle`, `description`, `btn1_text`, `btn1_link`, `btn2_text`, `btn2_link`, `is_active`, `updated_at`) VALUES
(1, 'Supercharge Your Freelance Career with AI Tools.', 'One Platform, Unlimited Possibilities', 'Access 50+ professional AI tools designed for freelancers. Convert images, write blogs, generate art, analyze SEO all in one place.', 'Explore Tools', '#tools', 'Learn More', '#about', 1, '2026-03-07 05:32:16');

-- --------------------------------------------------------

--
-- Table structure for table `ip_blocks`
--

CREATE TABLE `ip_blocks` (
  `id` int NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `blocked_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `attempted_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int NOT NULL,
  `title` varchar(100) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `parent_id` int DEFAULT '0',
  `menu_order` int DEFAULT '0',
  `target` enum('_self','_blank') DEFAULT '_self',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `title`, `slug`, `url`, `parent_id`, `menu_order`, `target`, `is_active`, `created_at`) VALUES
(10, 'Home', NULL, '/', 0, 1, '_self', 1, '2026-03-03 06:40:11'),
(12, 'Contact', NULL, '/contact', 0, 4, '_self', 1, '2026-03-03 06:40:11'),
(24, 'All Tools', NULL, '#', 0, 2, '_self', 1, '2026-03-03 08:02:14'),
(45, 'Image Converter', NULL, '/image-converter', 24, 1, '_self', 1, '2026-03-04 05:43:37'),
(47, 'About', NULL, '/about', 0, 3, '_self', 1, '2026-03-04 06:12:11');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 'ticket', 'New Support Ticket', 'New support ticket from Administrator: asdasd', 1, '2026-03-06 08:35:26'),
(2, 'ticket', 'New Support Ticket', 'New support ticket from Administrator: adfsadsfaf', 1, '2026-03-06 09:01:09'),
(3, 'ticket', 'New Support Ticket', 'New support ticket from Administrator: b bcbb', 1, '2026-03-06 13:25:39'),
(4, 'ticket', 'New Support Ticket', 'New support ticket from Administrator: asdfadf', 1, '2026-03-07 03:51:46'),
(5, 'ticket', 'New Support Ticket', 'New support ticket from Administrator: sdfgsd', 1, '2026-03-07 03:57:34'),
(6, 'ticket', 'New Support Ticket', 'New support ticket from Administrator: sdfsdf', 1, '2026-03-07 05:22:55'),
(7, 'ticket', 'New Support Ticket', 'New support ticket from MD Hridoy Khan: Digital Marketing Tools', 1, '2026-03-07 06:20:25'),
(8, 'ticket', 'New Support Ticket', 'New support ticket from MD Hridoy Khan: nnnnnnnnnnnnnnnnnnnn', 1, '2026-03-07 08:45:58'),
(9, 'ticket', 'New Support Ticket', 'New support ticket from Hridoy Fahad: fasdfasdf', 1, '2026-03-18 01:50:54'),
(10, 'ticket', 'New Support Ticket', 'New support ticket from Hridoy Fahad: asdfasfdasfd', 1, '2026-03-18 02:57:10'),
(11, 'ticket', 'New Support Ticket', 'New support ticket from Hridoy Fahad: sADSD', 1, '2026-03-18 03:14:05'),
(12, 'ticket', 'New Support Ticket', 'New support ticket from Md Akash Khan: sadasdasd', 1, '2026-03-18 03:32:06'),
(13, 'ticket', 'New Support Ticket', 'New support ticket from Hridoy Fahad: dsfsssssssssss', 1, '2026-03-23 23:16:40'),
(14, 'ticket', 'New Support Ticket', 'New support ticket from Md Akash Khan: erqwqwqwqwqwqwqwqwqwqwqwqwqw', 1, '2026-03-25 02:43:19'),
(15, 'ticket', 'New Support Ticket', 'New support ticket from Md Akash Khan: dfsffffffffffffffffdffffffffffffffffffffffffffffffffff', 1, '2026-03-25 03:11:01'),
(16, 'ticket', 'New Support Ticket', 'New support ticket from Md Akash Khan: rftgdsfgsdfg', 1, '2026-03-25 03:53:33'),
(17, 'ticket', 'New Support Ticket', 'New support ticket from Md Akash Khan: hfghgfh', 1, '2026-03-26 19:01:19');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `meta_description` text,
  `content_html` longtext,
  `content_css` text,
  `content_js` text,
  `page_type` enum('static','dynamic','landing','page','tools') DEFAULT 'page',
  `tool_type` varchar(20) DEFAULT 'free',
  `is_in_menu` tinyint(1) DEFAULT '0',
  `menu_order` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `meta_title` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `meta_description`, `content_html`, `content_css`, `content_js`, `page_type`, `tool_type`, `is_in_menu`, `menu_order`, `is_active`, `created_at`, `updated_at`, `meta_title`) VALUES
(12, 'Image Converter', 'image-converter', 'Best Image Converter Solution.', '<!-- Bootstrap Icons (Cloudflare CDN) -->\r\n  <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css\" crossorigin=\"anonymous\">\r\n\r\n  <style>\r\n    :root {\r\n      --primary-color: #25ABE1;\r\n      --sub-color: #0e4f72;\r\n      --btn-color: #FBA504;\r\n      --btn-hover: #e09303;\r\n      --bg-light: #f8f9fa;\r\n      --border-color: #dee2e6;\r\n      --text-muted: #6c757d;\r\n      --success-color: #198754;\r\n      --danger-color: #dc3545;\r\n    }\r\n\r\n    /* CSS Reset & Base */\r\n    * {\r\n      box-sizing: border-box;\r\n      margin: 0;\r\n      padding: 0;\r\n    }\r\n\r\n    body {\r\n      background: linear-gradient(-45deg, #0e4f72, #25ABE1, #0a3650, #1783b0);\r\n      background-size: 400% 400%;\r\n      animation: gradientBG 15s ease infinite;\r\n      font-family: \'Noto Serif Armenian\', system-ui, -apple-system, serif;\r\n      min-height: 100vh;\r\n      display: flex;\r\n      flex-direction: column;\r\n      color: #333;\r\n      line-height: 1.5;\r\n    }\r\n\r\n    @keyframes gradientBG {\r\n      0% { background-position: 0% 50%; }\r\n      50% { background-position: 100% 50%; }\r\n      100% { background-position: 0% 50%; }\r\n    }\r\n\r\n    a { text-decoration: none; }\r\n    \r\n    .app-container {\r\n      width: 100%;\r\n      max-width: 1140px;\r\n      margin: 0 auto;\r\n      padding: 0 15px;\r\n    }\r\n\r\n    .d-none { display: none !important; }\r\n\r\n    /* Buttons */\r\n    .btn {\r\n      display: inline-flex;\r\n      align-items: center;\r\n      justify-content: center;\r\n      gap: 8px;\r\n      padding: 10px 24px;\r\n      border-radius: 8px;\r\n      font-weight: 600;\r\n      font-size: 1rem;\r\n      cursor: pointer;\r\n      border: none;\r\n      outline: none;\r\n      transition: all 0.3s ease;\r\n      font-family: inherit;\r\n    }\r\n\r\n    .btn:disabled {\r\n      opacity: 0.7;\r\n      cursor: not-allowed;\r\n    }\r\n\r\n    .btn-sm {\r\n      padding: 6px 14px;\r\n      font-size: 0.875rem;\r\n      border-radius: 6px;\r\n    }\r\n\r\n    .btn-xs {\r\n      padding: 4px 10px;\r\n      font-size: 0.75rem;\r\n      border-radius: 4px;\r\n    }\r\n\r\n    .action-btn-primary {\r\n      background-color: var(--btn-color);\r\n      color: #fff;\r\n      box-shadow: 0 4px 6px rgba(251, 165, 4, 0.3);\r\n    }\r\n    .action-btn-primary:hover:not(:disabled) {\r\n      background-color: var(--btn-hover);\r\n      transform: translateY(-2px);\r\n      box-shadow: 0 6px 12px rgba(251, 165, 4, 0.4);\r\n    }\r\n\r\n    .action-btn-outline {\r\n      border: 2px solid var(--primary-color);\r\n      color: var(--primary-color);\r\n      background: transparent;\r\n    }\r\n    .action-btn-outline:hover {\r\n      background-color: var(--primary-color);\r\n      color: #fff;\r\n    }\r\n\r\n    .btn-success {\r\n      background-color: var(--success-color);\r\n      color: #fff;\r\n    }\r\n    .btn-success:hover {\r\n      background-color: #157347;\r\n    }\r\n\r\n    .btn-outline-secondary {\r\n      border: 1px solid var(--text-muted);\r\n      color: var(--text-muted);\r\n      background: transparent;\r\n    }\r\n    .btn-outline-secondary:hover {\r\n      background-color: var(--text-muted);\r\n      color: #fff;\r\n    }\r\n\r\n    .btn-icon-danger {\r\n      background: var(--bg-light);\r\n      color: var(--danger-color);\r\n      border: none;\r\n      border-radius: 6px;\r\n      width: 32px;\r\n      height: 32px;\r\n      display: flex;\r\n      align-items: center;\r\n      justify-content: center;\r\n      cursor: pointer;\r\n      transition: all 0.2s;\r\n    }\r\n    .btn-icon-danger:hover {\r\n      background: #fee2e2;\r\n    }\r\n\r\n    /* Badges */\r\n    .hero-badges {\r\n      display: flex;\r\n      justify-content: center;\r\n      flex-wrap: wrap;\r\n      gap: 10px;\r\n      margin-top: 20px;\r\n    }\r\n    .custom-badge {\r\n      background: #fff;\r\n      color: #333;\r\n      padding: 8px 16px;\r\n      border-radius: 50px;\r\n      font-size: 0.9rem;\r\n      font-weight: 600;\r\n      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);\r\n      display: flex;\r\n      align-items: center;\r\n      gap: 6px;\r\n    }\r\n    .custom-badge i.text-success { color: var(--success-color); }\r\n    .custom-badge i.text-warning { color: #ffc107; }\r\n    .custom-badge i.text-primary { color: #0d6efd; }\r\n\r\n    .quality-badge {\r\n      background-color: var(--primary-color);\r\n      color: #fff;\r\n      padding: 4px 12px;\r\n      border-radius: 50px;\r\n      font-size: 0.85rem;\r\n      font-weight: 600;\r\n    }\r\n\r\n    /* Typography & Utilities */\r\n    .color-accent-main { color: var(--primary-color); }\r\n    .color-accent-sub { color: var(--sub-color); }\r\n    .text-center { text-align: center; }\r\n    .text-muted { color: var(--text-muted); }\r\n    .text-success { color: var(--success-color); }\r\n    .text-danger { color: var(--danger-color); }\r\n    .fw-bold { font-weight: 700; }\r\n    .fw-semibold { font-weight: 600; }\r\n    .mt-4 { margin-top: 1.5rem; }\r\n\r\n    /* Spinner */\r\n    .spinner {\r\n      width: 16px;\r\n      height: 16px;\r\n      border: 2px solid var(--primary-color);\r\n      border-top-color: transparent;\r\n      border-radius: 50%;\r\n      display: inline-block;\r\n      animation: spin 0.8s linear infinite;\r\n      vertical-align: middle;\r\n    }\r\n    .spinner.spinner-white {\r\n      border-color: #fff;\r\n      border-top-color: transparent;\r\n    }\r\n    @keyframes spin { 100% { transform: rotate(360deg); } }\r\n\r\n    /* Hero Section */\r\n    .intro-banner {\r\n      padding: 3rem 1rem 1rem 1rem;\r\n      text-align: center;\r\n      color: white;\r\n    }\r\n    .intro-banner h1 {\r\n      font-weight: 700;\r\n      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);\r\n      margin-bottom: 1rem;\r\n      font-size: 2.5rem;\r\n    }\r\n    .intro-banner p {\r\n      font-size: 1.1rem;\r\n      opacity: 0.9;\r\n      max-width: 600px;\r\n      margin: 0 auto;\r\n    }\r\n\r\n    /* Glassmorphism Card */\r\n    .app-main {\r\n      flex-grow: 1;\r\n    }\r\n    .frosted-panel {\r\n      background: rgba(255, 255, 255, 0.95);\r\n      border-radius: 20px;\r\n      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);\r\n      backdrop-filter: blur(10px);\r\n      border: 1px solid rgba(255, 255, 255, 0.3);\r\n      padding: 2.5rem;\r\n      margin-top: 2rem;\r\n      margin-bottom: 2rem;\r\n    }\r\n    .panel-header {\r\n      text-align: center;\r\n      margin-bottom: 2.5rem;\r\n    }\r\n    .panel-header h2 {\r\n      font-size: 2rem;\r\n      margin-bottom: 0.5rem;\r\n    }\r\n\r\n    /* Converter Layout (CSS Grid) */\r\n    .converter-layout {\r\n      display: grid;\r\n      grid-template-columns: 1fr;\r\n      gap: 24px;\r\n      margin-bottom: 24px;\r\n    }\r\n\r\n    /* Settings Panel */\r\n    .settings-box {\r\n      background-color: var(--bg-light);\r\n      border: 1px solid var(--border-color);\r\n      border-radius: 16px;\r\n      padding: 1.5rem;\r\n      height: 100%;\r\n    }\r\n    .settings-box h5 {\r\n      font-size: 1.25rem;\r\n      margin-bottom: 1.5rem;\r\n      display: flex;\r\n      align-items: center;\r\n      gap: 8px;\r\n    }\r\n    .form-group { margin-bottom: 1.5rem; }\r\n    .form-label {\r\n      display: block;\r\n      font-weight: 600;\r\n      margin-bottom: 0.5rem;\r\n      color: #333;\r\n    }\r\n    \r\n    /* Custom Inputs */\r\n    .custom-select {\r\n      width: 100%;\r\n      padding: 10px 12px;\r\n      border: 1px solid #ced4da;\r\n      border-radius: 8px;\r\n      font-size: 15px;\r\n      background-color: #fff;\r\n      outline: none;\r\n      transition: border-color 0.3s, box-shadow 0.3s;\r\n      font-family: inherit;\r\n      cursor: pointer;\r\n    }\r\n    .custom-select:focus {\r\n      border-color: var(--primary-color);\r\n      box-shadow: 0 0 0 3px rgba(37, 171, 225, 0.25);\r\n    }\r\n\r\n    .quality-header {\r\n      display: flex;\r\n      justify-content: space-between;\r\n      align-items: center;\r\n      margin-bottom: 10px;\r\n    }\r\n    .form-info-text {\r\n      font-size: 0.8rem;\r\n      color: var(--text-muted);\r\n      margin-top: 10px;\r\n      display: flex;\r\n      gap: 6px;\r\n      align-items: flex-start;\r\n    }\r\n\r\n    input[type=range] {\r\n      -webkit-appearance: none;\r\n      width: 100%;\r\n      background: transparent;\r\n    }\r\n    input[type=range]::-webkit-slider-thumb {\r\n      -webkit-appearance: none;\r\n      height: 20px;\r\n      width: 20px;\r\n      border-radius: 50%;\r\n      background: var(--btn-color);\r\n      cursor: pointer;\r\n      margin-top: -6px;\r\n      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);\r\n    }\r\n    input[type=range]::-webkit-slider-runnable-track {\r\n      width: 100%;\r\n      height: 8px;\r\n      cursor: pointer;\r\n      background: var(--primary-color);\r\n      border-radius: 4px;\r\n    }\r\n    input[type=range]:focus { outline: none; }\r\n\r\n    /* Estimated Size Box */\r\n    .est-size-box {\r\n      margin-top: 1.5rem;\r\n      padding: 15px;\r\n      background: #fff;\r\n      border: 1px solid var(--border-color);\r\n      border-radius: 12px;\r\n      display: flex;\r\n      justify-content: space-between;\r\n      align-items: center;\r\n      box-shadow: 0 2px 5px rgba(0,0,0,0.02);\r\n      transition: all 0.3s;\r\n    }\r\n    .est-size-info {\r\n      display: flex;\r\n      flex-direction: column;\r\n    }\r\n    .est-size-title {\r\n      font-weight: 600;\r\n      color: var(--sub-color);\r\n      display: flex;\r\n      align-items: center;\r\n      gap: 8px;\r\n    }\r\n    .est-size-sub {\r\n      font-size: 0.75rem;\r\n      color: var(--text-muted);\r\n      margin-top: 4px;\r\n    }\r\n    .est-size-value {\r\n      font-size: 1.25rem;\r\n      font-weight: 700;\r\n      color: var(--primary-color);\r\n    }\r\n\r\n    /* Drop Zone */\r\n    .upload-area {\r\n      border: 2px dashed var(--primary-color);\r\n      border-radius: 16px;\r\n      background: rgba(37, 171, 225, 0.05);\r\n      padding: 3rem 2rem;\r\n      text-align: center;\r\n      cursor: pointer;\r\n      transition: all 0.3s ease;\r\n      position: relative;\r\n      height: 100%;\r\n      display: flex;\r\n      flex-direction: column;\r\n      justify-content: center;\r\n      align-items: center;\r\n      min-height: 250px;\r\n    }\r\n    .upload-area:hover, .upload-area.hover-state {\r\n      background: rgba(37, 171, 225, 0.15);\r\n      border-color: var(--sub-color);\r\n      transform: scale(1.02);\r\n    }\r\n    .upload-area i {\r\n      font-size: 4rem;\r\n      color: var(--primary-color);\r\n      margin-bottom: 1rem;\r\n      transition: transform 0.3s ease;\r\n    }\r\n    .upload-area:hover i { transform: translateY(-10px); }\r\n    .upload-area h4 { font-size: 1.5rem; margin-bottom: 0.5rem; }\r\n\r\n    /* List Header */\r\n    .list-header {\r\n      display: flex;\r\n      justify-content: space-between;\r\n      align-items: center;\r\n      margin-top: 3rem;\r\n      margin-bottom: 1.5rem;\r\n    }\r\n    .list-header h5 {\r\n      font-size: 1.25rem;\r\n      display: flex;\r\n      align-items: center;\r\n      gap: 8px;\r\n    }\r\n    .header-actions {\r\n      display: flex;\r\n      gap: 10px;\r\n      flex-wrap: wrap;\r\n    }\r\n\r\n    /* File List Items */\r\n    .media-row {\r\n      background: #fff;\r\n      border: 1px solid #eaeaea;\r\n      border-radius: 12px;\r\n      padding: 15px;\r\n      margin-bottom: 15px;\r\n      display: flex;\r\n      align-items: center;\r\n      justify-content: space-between;\r\n      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);\r\n      transition: all 0.3s ease;\r\n      gap: 15px;\r\n    }\r\n    .media-row:hover { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); }\r\n    \r\n    .media-left {\r\n      display: flex;\r\n      align-items: center;\r\n      gap: 15px;\r\n      flex-grow: 1;\r\n      overflow: hidden;\r\n    }\r\n    .media-preview-img {\r\n      width: 70px;\r\n      height: 70px;\r\n      object-fit: cover;\r\n      border-radius: 8px;\r\n      border: 1px solid #ddd;\r\n      flex-shrink: 0;\r\n    }\r\n    .media-details {\r\n      flex-grow: 1;\r\n      overflow: hidden;\r\n    }\r\n    .media-title {\r\n      font-weight: 600;\r\n      color: var(--sub-color);\r\n      white-space: nowrap;\r\n      overflow: hidden;\r\n      text-overflow: ellipsis;\r\n      margin-bottom: 4px;\r\n      font-size: 1rem;\r\n    }\r\n    .media-weight {\r\n      font-size: 0.85rem;\r\n      color: var(--text-muted);\r\n      margin-bottom: 8px;\r\n    }\r\n    .view-options {\r\n      display: flex;\r\n      gap: 8px;\r\n      flex-wrap: wrap;\r\n    }\r\n    .view-options .btn {\r\n      background-color: var(--primary-color);\r\n      color: #fff;\r\n      border: none;\r\n    }\r\n    \r\n    .media-controls {\r\n      display: flex;\r\n      align-items: center;\r\n      gap: 15px;\r\n      flex-shrink: 0;\r\n    }\r\n    .action-status-area {\r\n      display: flex;\r\n      align-items: center;\r\n      justify-content: flex-end;\r\n      min-width: 120px;\r\n    }\r\n    .status-converting {\r\n      color: var(--primary-color);\r\n      font-size: 0.9rem;\r\n      font-weight: 600;\r\n      display: flex;\r\n      align-items: center;\r\n      gap: 8px;\r\n    }\r\n    .status-error {\r\n      color: var(--danger-color);\r\n      font-weight: 700;\r\n      display: flex;\r\n      align-items: center;\r\n      gap: 6px;\r\n    }\r\n    .status-done-wrapper {\r\n      display: flex;\r\n      align-items: center;\r\n      gap: 15px;\r\n    }\r\n    .status-done-info {\r\n      text-align: right;\r\n      display: flex;\r\n      flex-direction: column;\r\n    }\r\n    .status-done-info .success-text {\r\n      color: var(--success-color);\r\n      font-weight: 700;\r\n      font-size: 0.85rem;\r\n    }\r\n    .status-done-info .size-text {\r\n      color: var(--text-muted);\r\n      font-size: 0.8rem;\r\n    }\r\n\r\n    /* Custom Modal */\r\n    .custom-modal-overlay {\r\n      position: fixed;\r\n      top: 0; left: 0; right: 0; bottom: 0;\r\n      background: rgba(0, 0, 0, 0.6);\r\n      backdrop-filter: blur(4px);\r\n      display: none;\r\n      align-items: center;\r\n      justify-content: center;\r\n      z-index: 9999;\r\n    }\r\n    .custom-modal {\r\n      background: #fff;\r\n      border-radius: 12px;\r\n      width: 90%;\r\n      max-width: 800px;\r\n      box-shadow: 0 10px 30px rgba(0,0,0,0.2);\r\n      overflow: hidden;\r\n      animation: modalFadeIn 0.3s ease;\r\n    }\r\n    @keyframes modalFadeIn { \r\n      from { opacity: 0; transform: translateY(-20px); } \r\n      to { opacity: 1; transform: translateY(0); } \r\n    }\r\n    .custom-modal-header {\r\n      display: flex;\r\n      justify-content: space-between;\r\n      align-items: center;\r\n      padding: 16px 20px;\r\n      border-bottom: 1px solid #eee;\r\n      background: #fdfdfd;\r\n    }\r\n    .custom-modal-title {\r\n      font-size: 1.25rem;\r\n      font-weight: 700;\r\n      color: var(--sub-color);\r\n    }\r\n    .custom-modal-close {\r\n      background: none;\r\n      border: none;\r\n      font-size: 1.5rem;\r\n      color: #999;\r\n      cursor: pointer;\r\n      transition: color 0.2s;\r\n    }\r\n    .custom-modal-close:hover { color: #333; }\r\n    .custom-modal-body {\r\n      padding: 20px;\r\n      text-align: center;\r\n      background: var(--bg-light);\r\n    }\r\n    .custom-modal-img {\r\n      max-width: 100%;\r\n      max-height: 70vh;\r\n      border-radius: 8px;\r\n      box-shadow: 0 4px 12px rgba(0,0,0,0.1);\r\n    }\r\n\r\n    /* Responsive Design */\r\n    @media (min-width: 992px) {\r\n      .converter-layout {\r\n        grid-template-columns: 5fr 7fr;\r\n      }\r\n    }\r\n    \r\n    @media (max-width: 767.98px) {\r\n      .frosted-panel {\r\n        padding: 1.5rem;\r\n        border-radius: 15px;\r\n        margin-top: 1rem;\r\n      }\r\n      .intro-banner { padding: 2rem 1rem 1rem 1rem; }\r\n      .intro-banner h1 { font-size: 1.75rem; }\r\n      .upload-area { padding: 2rem 1rem; min-height: 200px; }\r\n      .upload-area i { font-size: 3rem; }\r\n      \r\n      .list-header {\r\n        flex-direction: column;\r\n        align-items: stretch;\r\n      }\r\n      .list-header h5 {\r\n        justify-content: center;\r\n        margin-bottom: 15px;\r\n      }\r\n      .header-actions { flex-direction: column; }\r\n      .header-actions .btn { width: 100%; }\r\n\r\n      .media-row {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n      }\r\n      .media-left { width: 100%; }\r\n      .media-controls {\r\n        width: 100%;\r\n        justify-content: space-between;\r\n        background-color: var(--bg-light);\r\n        padding: 12px;\r\n        border-radius: 8px;\r\n        margin-top: 5px;\r\n      }\r\n      .action-status-area {\r\n        flex-grow: 1;\r\n        justify-content: flex-start;\r\n      }\r\n      .status-done-wrapper {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n        gap: 10px;\r\n        width: 100%;\r\n      }\r\n      .status-done-info { text-align: left; }\r\n      .status-done-wrapper .btn { width: 100%; }\r\n    }\r\n  </style>\r\n\r\n\r\n\r\n\r\n  <!-- Hero Section -->\r\n  <div class=\"intro-banner\">\r\n    <div class=\"app-container\">\r\n      <h1>Professional Image Converter</h1>\r\n      <p>Seamlessly convert your images into any format securely and locally. Keep your data private with our unlimited client-side processing tool.</p>\r\n      <div class=\"hero-badges\">\r\n        <span class=\"custom-badge\"><i class=\"bi bi-check-lg text-success\"></i> Best Quality</span>\r\n        <span class=\"custom-badge\"><i class=\"bi bi-lightning-fill text-warning\"></i> Blazing Fast</span>\r\n        <span class=\"custom-badge\"><i class=\"bi bi-shield-fill-check text-primary\"></i> 100% Private</span>\r\n      </div>\r\n    </div>\r\n  </div>\r\n\r\n  <!-- Main Content -->\r\n  <main class=\"app-container app-main\">\r\n    <div class=\"frosted-panel\">\r\n      <div class=\"panel-header\">\r\n        <h2 class=\"fw-bold color-accent-sub\">Ultimate Image Converter</h2>\r\n        <p class=\"text-muted\">Convert your images to any format instantly without losing quality.</p>\r\n      </div>\r\n\r\n      <div class=\"converter-layout\">\r\n        <!-- Settings Panel -->\r\n        <div class=\"settings-column\">\r\n          <div class=\"settings-box\">\r\n            <h5 class=\"fw-bold color-accent-sub\"><i class=\"bi bi-sliders\"></i> Conversion Settings</h5>\r\n\r\n            <div class=\"form-group\">\r\n              <label class=\"form-label\">Target Format</label>\r\n              <select id=\"formatSelect\" class=\"custom-select\">\r\n                <option value=\"jpeg\">JPG / JPEG</option>\r\n                <option value=\"png\">PNG (Transparent background)</option>\r\n                <option value=\"webp\">WEBP (High quality, small size)</option>\r\n                <option value=\"bmp\">BMP (Bitmap)</option>\r\n                <option value=\"gif\">GIF</option>\r\n              </select>\r\n            </div>\r\n\r\n            <div id=\"qualityContainer\" class=\"form-group\">\r\n              <div class=\"quality-header\">\r\n                <label class=\"form-label\" style=\"margin: 0;\">Image Quality</label>\r\n                <span id=\"qualityValue\" class=\"quality-badge\">80%</span>\r\n              </div>\r\n              <input type=\"range\" id=\"qualityRange\" min=\"1\" max=\"100\" value=\"80\">\r\n              <div class=\"form-info-text\">\r\n                <i class=\"bi bi-info-circle-fill color-accent-main mt-1\"></i>\r\n                <span>Quality is compressed for JPG and WEBP. This will scale down the dimensions (resolution) of the image to reduce the file size of PNG/BMP.</span>\r\n              </div>\r\n            </div>\r\n\r\n            <!-- Dynamic Estimated Size Display -->\r\n            <div id=\"estimatedSizeContainer\" class=\"est-size-box d-none\">\r\n              <div class=\"est-size-info\">\r\n                <div class=\"est-size-title\">\r\n                  <i class=\"bi bi-pie-chart-fill color-accent-main\"></i> Image convert size:\r\n                </div>\r\n                <div class=\"est-size-sub\">(Estimated size dynamically calculated)</div>\r\n              </div>\r\n              <div id=\"estimatedSizeValue\" class=\"est-size-value\">--</div>\r\n            </div>\r\n\r\n          </div>\r\n        </div>\r\n\r\n        <!-- Dropzone Panel -->\r\n        <div class=\"dropzone-column\">\r\n          <div id=\"dropZone\" class=\"upload-area\">\r\n            <i class=\"bi bi-cloud-arrow-up-fill\"></i>\r\n            <h4 class=\"fw-bold color-accent-sub\">Drag & Drop Images Here</h4>\r\n            <p class=\"text-muted\">or click anywhere in this box to select files</p>\r\n            <input type=\"file\" id=\"fileInput\" class=\"d-none\" accept=\"image/*\" multiple>\r\n          </div>\r\n        </div>\r\n      </div>\r\n\r\n      <!-- List Header Actions -->\r\n      <div class=\"list-header d-none\" id=\"listActions\">\r\n        <h5 class=\"fw-bold color-accent-sub\"><i class=\"bi bi-list-check\"></i> Uploaded Files</h5>\r\n        <div class=\"header-actions\">\r\n          <button id=\"downloadZipBtn\" class=\"btn btn-success d-none\"><i class=\"bi bi-file-earmark-zip-fill\"></i> Download ZIP</button>\r\n          <button id=\"convertAllBtn\" class=\"btn action-btn-primary\"><i class=\"bi bi-lightning-fill\"></i> Convert All</button>\r\n          <button id=\"clearAllBtn\" class=\"btn action-btn-outline\"><i class=\"bi bi-trash3-fill\"></i> Clear</button>\r\n        </div>\r\n      </div>\r\n\r\n      <!-- File List -->\r\n      <div id=\"imageList\">\r\n        <!-- Dynamic Items will be appended here -->\r\n      </div>\r\n    </div>\r\n  </main>\r\n\r\n  <!-- Custom Image Preview Modal -->\r\n  <div class=\"custom-modal-overlay\" id=\"previewModal\">\r\n    <div class=\"custom-modal\">\r\n      <div class=\"custom-modal-header\">\r\n        <div class=\"custom-modal-title\" id=\"previewModalLabel\">Image Preview</div>\r\n        <button class=\"custom-modal-close\" id=\"closeModalBtn\"><i class=\"bi bi-x-lg\"></i></button>\r\n      </div>\r\n      <div class=\"custom-modal-body\">\r\n        <img id=\"previewImage\" src=\"\" alt=\"Preview\" class=\"custom-modal-img\">\r\n      </div>\r\n    </div>\r\n  </div>\r\n\r\n  <!-- jQuery CDN -->\r\n  <script src=\"https://code.jquery.com/jquery-3.7.1.min.js\" crossorigin=\"anonymous\"></script>\r\n  <!-- JSZip (Cloudflare CDN) -->\r\n  <script src=\"https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js\" crossorigin=\"anonymous\"></script>\r\n\r\n  <script>\r\n    $(document).ready(function () {\r\n      let uploadedFiles = [];\r\n      let estimationTimeout;\r\n\r\n      // UI Elements\r\n      const $dropZone = $(\'#dropZone\');\r\n      const $fileInput = $(\'#fileInput\');\r\n      const $formatSelect = $(\'#formatSelect\');\r\n      const $qualityRange = $(\'#qualityRange\');\r\n      const $qualityValue = $(\'#qualityValue\');\r\n      const $qualityContainer = $(\'#qualityContainer\');\r\n      const $imageList = $(\'#imageList\');\r\n      const $listActions = $(\'#listActions\');\r\n      const $estimatedSizeContainer = $(\'#estimatedSizeContainer\');\r\n      const $estimatedSizeValue = $(\'#estimatedSizeValue\');\r\n      const $downloadZipBtn = $(\'#downloadZipBtn\');\r\n      const $previewModal = $(\'#previewModal\');\r\n\r\n      // Modal Logic\r\n      $(\'#closeModalBtn\').on(\'click\', function() {\r\n        $previewModal.fadeOut(200).css(\'display\', \'\');\r\n      });\r\n      $previewModal.on(\'click\', function(e) {\r\n        if (e.target === this) {\r\n          $(this).fadeOut(200).css(\'display\', \'\');\r\n        }\r\n      });\r\n\r\n      // --- Event Listeners ---\r\n\r\n      // Quality Range\r\n      $qualityRange.on(\'input\', function () {\r\n        $qualityValue.text($(this).val() + \'%\');\r\n      });\r\n\r\n      // Trigger estimation when user finishes dragging slider\r\n      $qualityRange.on(\'change\', function () {\r\n        triggerEstimation();\r\n      });\r\n\r\n      // Format Change\r\n      $formatSelect.on(\'change\', function () {\r\n        $qualityRange.prop(\'disabled\', false);\r\n        $qualityContainer.css(\'opacity\', \'1\');\r\n        $qualityValue.text($qualityRange.val() + \'%\');\r\n        triggerEstimation();\r\n      });\r\n\r\n      // Drag and Drop\r\n      $dropZone.on(\'dragover\', function (e) {\r\n        e.preventDefault();\r\n        $(this).addClass(\'hover-state\');\r\n      });\r\n\r\n      $dropZone.on(\'dragleave drop\', function (e) {\r\n        e.preventDefault();\r\n        $(this).removeClass(\'hover-state\');\r\n      });\r\n\r\n      $dropZone.on(\'drop\', function (e) {\r\n        try {\r\n          const files = e.originalEvent.dataTransfer.files;\r\n          if (files && files.length > 0) {\r\n            handleFiles(files);\r\n          }\r\n        } catch (err) {\r\n          console.error(\"Drop error:\", err);\r\n        }\r\n      });\r\n\r\n      // Prevent infinite loop by stopping input click bubbling up to the dropzone\r\n      $fileInput.on(\'click\', function (e) {\r\n        e.stopPropagation();\r\n      });\r\n\r\n      $dropZone.on(\'click\', function (e) {\r\n        if (e.target.id !== \'fileInput\') {\r\n          $fileInput[0].click();\r\n        }\r\n      });\r\n\r\n      $fileInput.on(\'change\', function (e) {\r\n        handleFiles(e.target.files);\r\n        $(this).val(\'\'); // Reset\r\n      });\r\n\r\n      // Action Buttons\r\n      $(\'#clearAllBtn\').on(\'click\', function () {\r\n        // Free memory for all items before clearing array\r\n        uploadedFiles.forEach(item => {\r\n          if (item.originalUrl) URL.revokeObjectURL(item.originalUrl);\r\n          if (item.convertedUrl) URL.revokeObjectURL(item.convertedUrl);\r\n        });\r\n        uploadedFiles = [];\r\n        renderImageList();\r\n        triggerEstimation();\r\n      });\r\n\r\n      $(\'#convertAllBtn\').on(\'click\', function () {\r\n        $(\'.trigger-convert\').each(function () {\r\n          $(this).click();\r\n        });\r\n      });\r\n\r\n      // Download All as ZIP Button Logic\r\n      $downloadZipBtn.on(\'click\', async function () {\r\n        const doneFiles = uploadedFiles.filter(f => f.status === \'done\');\r\n        if (doneFiles.length === 0) return;\r\n\r\n        const $btn = $(this);\r\n        const originalText = $btn.html();\r\n        $btn.html(\'<span class=\"spinner spinner-white\" style=\"margin-right: 8px;\"></span> Zipping...\');\r\n        $btn.prop(\'disabled\', true);\r\n\r\n        try {\r\n          const zip = new JSZip();\r\n\r\n          for (const item of doneFiles) {\r\n            const response = await fetch(item.convertedUrl);\r\n            const blob = await response.blob();\r\n            zip.file(item.convertedName, blob);\r\n          }\r\n\r\n          const content = await zip.generateAsync({ type: \"blob\" });\r\n\r\n          const zipUrl = URL.createObjectURL(content);\r\n          const a = document.createElement(\"a\");\r\n          a.href = zipUrl;\r\n          a.download = \"Converted_Images.zip\";\r\n          document.body.appendChild(a);\r\n          a.click();\r\n          document.body.removeChild(a);\r\n\r\n          // Delay revoking to ensure download starts in all browsers\r\n          setTimeout(() => URL.revokeObjectURL(zipUrl), 1000);\r\n\r\n        } catch (error) {\r\n          console.error(\"Error creating ZIP:\", error);\r\n          alert(\"Failed to create ZIP file. Please try downloading individually.\");\r\n        } finally {\r\n          $btn.html(originalText);\r\n          $btn.prop(\'disabled\', false);\r\n        }\r\n      });\r\n\r\n      // --- Functions ---\r\n\r\n      function triggerEstimation() {\r\n        clearTimeout(estimationTimeout);\r\n        // Debounce estimation process to prevent UI freezing\r\n        estimationTimeout = setTimeout(calculateEstimatedSize, 400);\r\n      }\r\n\r\n      // Estimate the file size dynamically based on current settings\r\n      async function calculateEstimatedSize() {\r\n        const pendingFiles = uploadedFiles.filter(f => f.status === \'ready\');\r\n\r\n        if (pendingFiles.length === 0) {\r\n          $estimatedSizeContainer.addClass(\'d-none\');\r\n          return;\r\n        }\r\n\r\n        $estimatedSizeContainer.removeClass(\'d-none\');\r\n        $estimatedSizeValue.html(\'<span class=\"spinner\"></span>\');\r\n\r\n        const item = pendingFiles[0];\r\n        const targetFormat = $formatSelect.val();\r\n        const quality = parseInt($qualityRange.val()) / 100;\r\n        const mimeType = `image/${targetFormat}`;\r\n\r\n        try {\r\n          const img = new Image();\r\n          await new Promise((resolve, reject) => {\r\n            img.onload = resolve;\r\n            img.onerror = reject;\r\n            img.src = item.originalUrl;\r\n          });\r\n\r\n          let outputWidth = img.width;\r\n          let outputHeight = img.height;\r\n\r\n          if (targetFormat === \'png\' || targetFormat === \'bmp\' || targetFormat === \'gif\') {\r\n            if (quality < 1) {\r\n              outputWidth = Math.max(1, Math.floor(img.width * quality));\r\n              outputHeight = Math.max(1, Math.floor(img.height * quality));\r\n            }\r\n          }\r\n\r\n          const canvas = document.createElement(\'canvas\');\r\n          canvas.width = outputWidth;\r\n          canvas.height = outputHeight;\r\n          const ctx = canvas.getContext(\'2d\');\r\n\r\n          if (targetFormat === \'jpeg\' || targetFormat === \'bmp\') {\r\n            ctx.fillStyle = \'#FFFFFF\';\r\n            ctx.fillRect(0, 0, canvas.width, canvas.height);\r\n          }\r\n\r\n          ctx.drawImage(img, 0, 0, outputWidth, outputHeight);\r\n\r\n          const blob = await new Promise((resolve) => {\r\n            canvas.toBlob((b) => resolve(b), mimeType, quality);\r\n          });\r\n\r\n          if (blob) {\r\n            $estimatedSizeValue.text(formatBytes(blob.size));\r\n          } else {\r\n            $estimatedSizeValue.text(\'Error\');\r\n          }\r\n        } catch (error) {\r\n          $estimatedSizeValue.text(\'N/A\');\r\n        }\r\n      }\r\n\r\n      function handleFiles(files) {\r\n        if (!files) return;\r\n        let added = false;\r\n        $.each(files, function (i, file) {\r\n          if (file.type.startsWith(\'image/\')) {\r\n            const id = \'img_\' + Math.random().toString(36).substr(2, 9);\r\n            // Create object URL once per file to save memory\r\n            const originalUrl = URL.createObjectURL(file);\r\n            uploadedFiles.push({\r\n              id: id,\r\n              file: file,\r\n              originalUrl: originalUrl,\r\n              status: \'ready\',\r\n              convertedUrl: null,\r\n              convertedName: null,\r\n              convertedSize: null\r\n            });\r\n            added = true;\r\n          }\r\n        });\r\n\r\n        if (added) {\r\n          renderImageList();\r\n          triggerEstimation();\r\n        } else {\r\n          alert(\'Please select valid image files!\');\r\n        }\r\n      }\r\n\r\n      function formatBytes(bytes, decimals = 2) {\r\n        if (bytes === 0) return \'0 Bytes\';\r\n        const k = 1024;\r\n        const dm = decimals < 0 ? 0 : decimals;\r\n        const sizes = [\'Bytes\', \'KB\', \'MB\', \'GB\'];\r\n        const i = Math.floor(Math.log(bytes) / Math.log(k));\r\n        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + \' \' + sizes[i];\r\n      }\r\n\r\n      function renderImageList() {\r\n        $imageList.empty();\r\n\r\n        if (uploadedFiles.length > 0) {\r\n          $listActions.removeClass(\'d-none\');\r\n        } else {\r\n          $listActions.addClass(\'d-none\');\r\n        }\r\n\r\n        const hasDoneFiles = uploadedFiles.some(f => f.status === \'done\');\r\n        if (hasDoneFiles) {\r\n          $downloadZipBtn.removeClass(\'d-none\');\r\n        } else {\r\n          $downloadZipBtn.addClass(\'d-none\');\r\n        }\r\n\r\n        $.each(uploadedFiles, function (i, item) {\r\n          let actionHtml = \'\';\r\n\r\n          if (item.status === \'ready\') {\r\n            actionHtml = `<button class=\"btn action-btn-primary btn-sm trigger-convert\" data-id=\"${item.id}\">\r\n                            <i class=\"bi bi-gear-fill\"></i> Convert\r\n                          </button>`;\r\n          } else if (item.status === \'converting\') {\r\n            actionHtml = `<div class=\"status-converting\">\r\n                            <span class=\"spinner\"></span> Converting...\r\n                          </div>`;\r\n          } else if (item.status === \'done\') {\r\n            actionHtml = `<div class=\"status-done-wrapper\">\r\n                            <div class=\"status-done-info\">\r\n                              <span class=\"success-text\"><i class=\"bi bi-check-circle-fill\"></i> Done</span>\r\n                              <span class=\"size-text\">${formatBytes(item.convertedSize)}</span>\r\n                            </div>\r\n                            <a href=\"${item.convertedUrl}\" download=\"${item.convertedName}\" class=\"btn btn-success btn-sm\">\r\n                              <i class=\"bi bi-download\"></i> Download\r\n                            </a>\r\n                          </div>`;\r\n          } else if (item.status === \'error\') {\r\n            actionHtml = `<div class=\"status-error\"><i class=\"bi bi-exclamation-triangle-fill\"></i> Error</div>`;\r\n          }\r\n\r\n          const html = `\r\n            <div class=\"media-row\">\r\n              <div class=\"media-left\">\r\n                <img src=\"${item.originalUrl}\" class=\"media-preview-img\" alt=\"thumbnail\">\r\n                <div class=\"media-details\">\r\n                  <div class=\"media-title\" title=\"${item.file.name}\">${item.file.name}</div>\r\n                  <div class=\"media-weight\"><i class=\"bi bi-hdd-fill\"></i> Original: ${formatBytes(item.file.size)}</div>\r\n                  <div class=\"view-options\">\r\n                    <button class=\"btn btn-outline-secondary btn-xs trigger-view\" data-type=\"original\" data-id=\"${item.id}\">\r\n                      <i class=\"bi bi-eye-fill\"></i> Original Preview\r\n                    </button>\r\n                    ${item.status === \'done\' ? \r\n                    `<button class=\"btn btn-xs trigger-view\" data-type=\"converted\" data-id=\"${item.id}\">\r\n                      <i class=\"bi bi-eye-fill\"></i> Converted Preview\r\n                    </button>` : \'\'}\r\n                  </div>\r\n                </div>\r\n              </div>\r\n              <div class=\"media-controls\">\r\n                <div class=\"action-status-area\">\r\n                  ${actionHtml}\r\n                </div>\r\n                <button class=\"btn-icon-danger trigger-delete\" data-id=\"${item.id}\">\r\n                  <i class=\"bi bi-x-lg\"></i>\r\n                </button>\r\n              </div>\r\n            </div>\r\n          `;\r\n          $imageList.append(html);\r\n        });\r\n\r\n        // Attach events to dynamic buttons\r\n        $(\'.trigger-convert\').on(\'click\', function () {\r\n          const id = $(this).data(\'id\');\r\n          processConversion(id);\r\n        });\r\n\r\n        $(\'.trigger-delete\').on(\'click\', function () {\r\n          const id = $(this).data(\'id\');\r\n\r\n          // Free memory for removed item\r\n          const itemToRemove = uploadedFiles.find(f => f.id === id);\r\n          if (itemToRemove) {\r\n            if (itemToRemove.originalUrl) URL.revokeObjectURL(itemToRemove.originalUrl);\r\n            if (itemToRemove.convertedUrl) URL.revokeObjectURL(itemToRemove.convertedUrl);\r\n          }\r\n\r\n          uploadedFiles = uploadedFiles.filter(f => f.id !== id);\r\n          renderImageList();\r\n          triggerEstimation();\r\n        });\r\n\r\n        // Preview Button Logic\r\n        $(\'.trigger-view\').on(\'click\', function () {\r\n          const id = $(this).data(\'id\');\r\n          const type = $(this).data(\'type\');\r\n          const item = uploadedFiles.find(f => f.id === id);\r\n\r\n          if (!item) return;\r\n\r\n          let imgSrc = \'\';\r\n          let title = \'\';\r\n\r\n          if (type === \'original\') {\r\n            imgSrc = item.originalUrl;\r\n            title = \'Original: \' + item.file.name;\r\n          } else if (type === \'converted\') {\r\n            imgSrc = item.convertedUrl;\r\n            title = \'Converted: \' + item.convertedName;\r\n          }\r\n\r\n          $(\'#previewImage\').attr(\'src\', imgSrc);\r\n          $(\'#previewModalLabel\').text(title);\r\n\r\n          // Show custom modal\r\n          $previewModal.fadeIn(200).css(\'display\', \'flex\');\r\n        });\r\n      }\r\n\r\n      async function processConversion(itemId) {\r\n        const itemIndex = uploadedFiles.findIndex(f => f.id === itemId);\r\n        if (itemIndex === -1) return;\r\n\r\n        uploadedFiles[itemIndex].status = \'converting\';\r\n        renderImageList();\r\n\r\n        const item = uploadedFiles[itemIndex];\r\n        const targetFormat = $formatSelect.val();\r\n        const quality = parseInt($qualityRange.val()) / 100;\r\n        const mimeType = `image/${targetFormat}`;\r\n\r\n        try {\r\n          const originalName = item.file.name;\r\n          const lastDotIndex = originalName.lastIndexOf(\'.\');\r\n          const nameWithoutExt = lastDotIndex !== -1 ? originalName.substring(0, lastDotIndex) : originalName;\r\n          const newFileName = `${nameWithoutExt}.${targetFormat}`;\r\n\r\n          const img = new Image();\r\n          await new Promise((resolve, reject) => {\r\n            img.onload = resolve;\r\n            img.onerror = () => reject(new Error(\"Failed to load image into canvas.\"));\r\n            img.src = item.originalUrl;\r\n          });\r\n\r\n          let outputWidth = img.width;\r\n          let outputHeight = img.height;\r\n\r\n          if (targetFormat === \'png\' || targetFormat === \'bmp\' || targetFormat === \'gif\') {\r\n            if (quality < 1) {\r\n              outputWidth = Math.max(1, Math.floor(img.width * quality));\r\n              outputHeight = Math.max(1, Math.floor(img.height * quality));\r\n            }\r\n          }\r\n\r\n          const canvas = document.createElement(\'canvas\');\r\n          canvas.width = outputWidth;\r\n          canvas.height = outputHeight;\r\n          const ctx = canvas.getContext(\'2d\');\r\n\r\n          if (targetFormat === \'jpeg\' || targetFormat === \'bmp\') {\r\n            ctx.fillStyle = \'#FFFFFF\';\r\n            ctx.fillRect(0, 0, canvas.width, canvas.height);\r\n          }\r\n\r\n          ctx.drawImage(img, 0, 0, outputWidth, outputHeight);\r\n\r\n          const blob = await new Promise((resolve) => {\r\n            canvas.toBlob((b) => resolve(b), mimeType, quality);\r\n          });\r\n\r\n          if (!blob) throw new Error(\"Canvas blob conversion failed\");\r\n\r\n          const convertedUrl = URL.createObjectURL(blob);\r\n\r\n          uploadedFiles[itemIndex].status = \'done\';\r\n          uploadedFiles[itemIndex].convertedUrl = convertedUrl;\r\n          uploadedFiles[itemIndex].convertedName = newFileName;\r\n          uploadedFiles[itemIndex].convertedSize = blob.size;\r\n\r\n        } catch (error) {\r\n          console.error(\"Error converting image:\", error);\r\n          uploadedFiles[itemIndex].status = \'error\';\r\n        } finally {\r\n          renderImageList();\r\n          triggerEstimation();\r\n        }\r\n      }\r\n    });\r\n  </script>', NULL, NULL, 'tools', 'premium', 1, 1, 1, '2026-03-04 05:43:37', '2026-03-26 21:33:09', 'Best Image Converter Pro');

-- --------------------------------------------------------

--
-- Table structure for table `security_events`
--

CREATE TABLE `security_events` (
  `id` int NOT NULL,
  `user_id` int NOT NULL DEFAULT '0',
  `event_type` varchar(80) NOT NULL,
  `details` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `detail` varchar(255) DEFAULT '',
  `ip` varchar(64) DEFAULT '',
  `status` enum('success','failed','info') NOT NULL DEFAULT 'info',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `security_events`
--

INSERT INTO `security_events` (`id`, `user_id`, `event_type`, `details`, `ip_address`, `detail`, `ip`, `status`, `created_at`) VALUES
(1, 3, '2FA Verify Failed', NULL, NULL, 'Invalid OTP entered', '127.0.0.1', 'failed', '2026-03-10 06:09:53'),
(17, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-10 21:39:07'),
(24, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-15 21:23:07'),
(27, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-16 23:11:23'),
(28, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-16 23:47:09'),
(33, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-17 22:21:24'),
(35, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-18 03:31:20'),
(48, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-23 21:13:41'),
(51, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-23 22:09:50'),
(53, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-23 23:12:33'),
(54, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-23 23:21:41'),
(55, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-23 23:22:05'),
(56, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-23 23:30:20'),
(57, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-24 00:10:45'),
(59, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-24 21:18:23'),
(61, 8, 'admin_login', 'Admin login success: Md Akash Khan', '127.0.0.1', '', '', 'success', '2026-03-26 18:57:15'),
(66, 17, '2fa_login', '2FA OTP approved: Akash', '127.0.0.1', '', '', 'success', '2026-03-26 22:32:05');

-- --------------------------------------------------------

--
-- Table structure for table `site_2fa`
--

CREATE TABLE `site_2fa` (
  `id` int NOT NULL,
  `secret` varchar(64) NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT '0',
  `owner_id` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'site_name', 'Freelancer Tools', '2026-03-21 23:15:44'),
(2, 'site_tagline', 'Your Ultimate AI Tools Platform', '2026-03-03 01:24:39'),
(3, 'site_email', 'mdrazibkhan105@gmail.com', '2026-03-03 01:24:39'),
(4, 'footer_about', 'Tools is your all-in-one AI-powered platform for freelancers and professionals.', '2026-03-03 01:24:39'),
(5, 'footer_copyright', 'All rights reserved.', '2026-03-23 01:32:18'),
(6, 'logo_text', 'Tools', '2026-03-22 16:08:30'),
(7, 'social_facebook', '#', '2026-03-03 01:24:39'),
(8, 'social_twitter', '#', '2026-03-03 01:24:39'),
(9, 'social_linkedin', '#', '2026-03-03 01:24:39'),
(10, 'social_instagram', '#', '2026-03-03 01:24:39'),
(11, 'home_meta_title', 'Best Free AI Tools for Freelancers (Daily Use)', '2026-03-04 06:55:46'),
(12, 'home_meta_description', 'Find the best free AI tools for freelancers to manage daily work, create content, design graphics, and increase productivity without spending money.', '2026-03-04 06:55:46'),
(13, 'about_meta_title', '', '2026-03-17 19:28:48'),
(14, 'about_meta_description', '', '2026-03-04 06:44:20'),
(15, 'contact_meta_title', '', '2026-03-07 03:53:29'),
(16, 'contact_meta_description', '', '2026-03-04 06:44:20'),
(19, 'hero_tools_count', '20+', '2026-03-07 05:29:33'),
(20, 'hero_tools_label', 'AI Tools', '2026-03-07 05:32:16'),
(21, 'hero_users_count', '3.1K+', '2026-03-07 05:29:33'),
(22, 'hero_users_label', 'Users', '2026-03-07 05:32:16'),
(23, 'hero_uptime_count', '99.9%', '2026-03-07 05:29:33'),
(24, 'hero_uptime_label', 'Uptime', '2026-03-07 05:32:16'),
(25, 'hero_btn1_size', 'md', '2026-03-05 12:15:30'),
(26, 'hero_btn1_color', '#FBA504', '2026-03-04 17:34:29'),
(27, 'hero_btn2_size', 'md', '2026-03-05 12:15:30'),
(28, 'hero_btn2_color', 'rgba(255,255,255,0.09)', '2026-03-05 11:33:37'),
(29, 'tools_section_title', 'Powerful AI Tools for Freelancers', '2026-03-07 05:32:16'),
(30, 'tools_section_desc', 'Everything you need to supercharge your freelance workflow,', '2026-03-07 05:32:16'),
(31, 'faq_section_title', 'Frequently Asked Questions', '2026-03-07 05:32:16'),
(32, 'faq_section_desc', 'Find quick answers to the most common questions about our platform', '2026-03-07 05:32:16'),
(33, 'faq_btn_text', 'Still have questions?', '2026-03-07 05:32:16'),
(34, 'faq_btn_color', '#25ABE1', '2026-03-04 17:34:29'),
(35, 'faq_btn_size', 'md', '2026-03-04 17:34:29'),
(36, 'faq_btn_icon', 'bi-chat-dots-fill', '2026-03-04 17:34:29'),
(37, 'about_stat1_num', '20+', '2026-03-07 04:02:44'),
(38, 'about_stat1_label', 'AI Tools', '2026-03-07 04:01:00'),
(39, 'about_stat1_icon', 'bi-grid-3x3-gap-fill', '2026-03-04 17:34:29'),
(40, 'about_stat1_color', '#fba504', '2026-03-05 09:10:44'),
(41, 'about_stat2_num', '3.1K+', '2026-03-07 04:02:44'),
(42, 'about_stat2_label', 'Users', '2026-03-07 04:01:00'),
(43, 'about_stat2_icon', 'bi-people-fill', '2026-03-04 17:34:29'),
(44, 'about_stat2_color', '#7dd8f5', '2026-03-04 17:34:29'),
(45, 'about_stat3_num', '99.9%', '2026-03-07 04:02:44'),
(46, 'about_stat3_label', 'Uptime', '2026-03-07 04:01:01'),
(47, 'about_stat3_icon', 'bi-bar-chart-fill', '2026-03-04 17:34:29'),
(48, 'about_stat3_color', '#9ece6a', '2026-03-04 17:34:29'),
(49, 'about_stat4_num', '24/6', '2026-03-07 05:23:48'),
(50, 'about_stat4_label', 'Support', '2026-03-07 04:08:48'),
(51, 'about_stat4_icon', 'bi-headset', '2026-03-04 17:34:29'),
(52, 'about_stat4_color', '#bb9af7', '2026-03-04 17:34:29'),
(53, 'about_mission_title', 'We Make AI Tools Accessible to Everyone', '2026-03-07 04:02:44'),
(54, 'about_mission_desc', 'Tools Platform was built with a single goal: to put professional-grade AI tools in the hands of every freelancer, creator, and small business owner.', '2026-03-07 04:02:44'),
(55, 'about_mission_image', '/public/images/our-mission.png', '2026-03-07 04:09:57'),
(56, 'about_ov_title', 'Everything We Offer', '2026-03-07 04:02:44'),
(57, 'about_ov_subtitle', 'A complete overview of all AI-powered tools available on our platform.', '2026-03-07 04:02:44'),
(58, 'about_ov_what_title', 'What Is Tools Platform?', '2026-03-07 04:02:44'),
(59, 'about_ov_long_desc', '<p><strong>Tools Platform</strong> is an all-in-one AI tools platform designed to eliminate the need for multiple subscriptions. You get everything under one roof — fast, beautiful, and easy to use.</p><p>Our <strong>Image Tools</strong> let you convert, compress, resize images in seconds. The <strong>AI Writing Tool</strong> generates SEO-optimized content. Our <strong>SEO Optimizer</strong> helps you rank higher on Google. The <strong>Code Assistant</strong> is your AI pair-programmer. <strong>Image Generator</strong> turns prompts into visuals. Our <strong>Calculator Tools</strong> cover everything from basic math to financial formulas.</p>\r\n\r\n\r\n<p><strong>Tools Platform</strong> is an all-in-one AI tools platform designed to eliminate the need for multiple subscriptions. You get everything under one roof — fast, beautiful, and easy to use.</p><p>Our <strong>Image Tools</strong> let you convert, compress, resize images in seconds. The <strong>AI Writing Tool</strong> generates SEO-optimized content. Our <strong>SEO Optimizer</strong> helps you rank higher on Google. The <strong>Code Assistant</strong> is your AI pair-programmer. <strong>Image Generator</strong> turns prompts into visuals. Our <strong>Calculator Tools</strong> cover everything from basic math to financial formulas.</p>\r\n\r\n\r\n<p><strong>Tools Platform</strong> is an all-in-one AI tools platform designed to eliminate the need for multiple subscriptions. You get everything under one roof — fast, beautiful, and easy to use.</p><p>Our <strong>Image Tools</strong> let you convert, compress, resize images in seconds. The <strong>AI Writing Tool</strong> generates SEO-optimized content. Our <strong>SEO Optimizer</strong> helps you rank higher on Google. The <strong>Code Assistant</strong> is your AI pair-programmer. <strong>Image Generator</strong> turns prompts into visuals. Our <strong>Calculator Tools</strong> cover everything from basic math to financial formulas.</p>\r\n\r\n\r\n<p><strong>Tools Platform</strong> is an all-in-one AI tools platform designed to eliminate the need for multiple subscriptions. You get everything under one roof — fast, beautiful, and easy to use.</p><p>Our <strong>Image Tools</strong> let you convert, compress, resize images in seconds. The <strong>AI Writing Tool</strong> generates SEO-optimized content. Our <strong>SEO Optimizer</strong> helps you rank higher on Google. The <strong>Code Assistant</strong> is your AI pair-programmer. <strong>Image Generator</strong> turns prompts into visuals. Our <strong>Calculator Tools</strong> cover everything from basic math to financial formulas.</p>\r\n\r\n\r\n<p><strong>Tools Platform</strong> is an all-in-one AI tools platform designed to eliminate the need for multiple subscriptions. You get everything under one roof — fast, beautiful, and easy to use.</p><p>Our <strong>Image Tools</strong> let you convert, compress, resize images in seconds. The <strong>AI Writing Tool</strong> generates SEO-optimized content. Our <strong>SEO Optimizer</strong> helps you rank higher on Google. The <strong>Code Assistant</strong> is your AI pair-programmer. <strong>Image Generator</strong> turns prompts into visuals. Our <strong>Calculator Tools</strong> cover everything from basic math to financial formulas.</p>\r\n\r\n<p><strong>Tools Platform</strong> is an all-in-one AI tools platform designed to eliminate the need for multiple subscriptions. You get everything under one roof — fast, beautiful, and easy to use.</p><p>Our <strong>Image Tools</strong> let you convert, compress, resize images in seconds. The <strong>AI Writing Tool</strong> generates SEO-optimized content. Our <strong>SEO Optimizer</strong> helps you rank higher on Google. The <strong>Code Assistant</strong> is your AI pair-programmer. <strong>Image Generator</strong> turns prompts into visuals. Our <strong>Calculator Tools</strong> cover everything from basic math to financial formulas.</p>\r\n\r\n<p><strong>Tools Platform</strong> is an all-in-one AI tools platform designed to eliminate the need for multiple subscriptions. You get everything under one roof — fast, beautiful, and easy to use.</p><p>Our <strong>Image Tools</strong> let you convert, compress, resize images in seconds. The <strong>AI Writing Tool</strong> generates SEO-optimized content. Our <strong>SEO Optimizer</strong> helps you rank higher on Google. The <strong>Code Assistant</strong> is your AI pair-programmer. <strong>Image Generator</strong> turns prompts into visuals. Our <strong>Calculator Tools</strong> cover everything from basic math to financial formulas.</p> ', '2026-03-07 04:02:44'),
(60, 'logo_type', 'both', '2026-03-21 23:15:24'),
(61, 'logo_image', '/public/images/logo_1773592278.png', '2026-03-15 22:31:18'),
(62, 'site_font', 'Noto Serif Armenian', '2026-03-26 21:42:27'),
(63, 'nav_bg_color', '#ffffff', '2026-03-05 02:35:10'),
(64, 'nav_text_color', '#000000', '2026-03-05 02:34:59'),
(65, 'nav_hover_color', '#25abe1', '2026-03-23 03:37:47'),
(66, 'nav_font_size', '15', '2026-03-04 17:34:29'),
(67, 'nav_font_weight', '400', '2026-03-05 02:34:08'),
(68, 'nav_dropdown_bg', '#fa0000', '2026-03-22 16:10:34'),
(69, 'nav_dropdown_text', '#1a1a2e', '2026-03-04 17:34:29'),
(70, 'nav_dropdown_hover_bg', '#f0f8ff', '2026-03-04 17:34:29'),
(71, 'nav_arrow_icon', 'bi-caret-down-fill', '2026-03-22 16:31:40'),
(72, 'nav_btn_text', 'Dashboard', '2026-03-04 17:34:29'),
(73, 'nav_btn_color', '#fba504', '2026-03-06 07:11:14'),
(74, 'nav_btn_text_color', '#ffffff', '2026-03-04 17:34:29'),
(75, 'nav_btn_size', 'md', '2026-03-22 16:59:25'),
(76, 'footer_email', '', '2026-03-09 23:47:21'),
(77, 'footer_link1_label', 'Home', '2026-03-04 17:34:29'),
(78, 'footer_link1_url', '/', '2026-03-04 17:34:29'),
(79, 'footer_link2_label', 'About', '2026-03-04 17:34:29'),
(80, 'footer_link2_url', '/about', '2026-03-04 17:34:29'),
(81, 'footer_link3_label', 'Contact', '2026-03-04 17:34:29'),
(82, 'footer_link3_url', '/contact', '2026-03-04 17:34:29'),
(83, 'footer_link4_label', 'arfasff', '2026-03-09 23:54:25'),
(84, 'footer_link4_url', '/', '2026-03-09 23:54:53'),
(85, 'footer_link5_label', 'afafaf', '2026-03-09 23:54:25'),
(86, 'footer_link5_url', '/', '2026-03-09 23:54:53'),
(223, 'hero_title', 'Supercharge Your Freelance Career with AI Tools.', '2026-03-07 05:32:16'),
(224, 'hero_description', 'Access 50+ professional AI tools designed for freelancers. Convert images, write blogs, generate art, analyze SEO all in one place.', '2026-03-07 05:32:16'),
(225, 'hero_btn1_text', 'Explore Tools', '2026-03-07 05:32:16'),
(226, 'hero_btn1_url', '#tools', '2026-03-05 02:23:22'),
(227, 'hero_btn2_text', 'Learn More', '2026-03-07 05:32:16'),
(228, 'hero_btn2_url', '#about', '2026-03-05 02:23:22'),
(229, 'about_hero_title', 'Empowering Freelancers with AI', '2026-03-07 04:02:56'),
(230, 'about_hero_desc', 'Tools is a comprehensive AI-powered platform giving freelancers and professionals access to cutting-edge tools  all in one place.', '2026-03-07 04:02:56'),
(431, 'hero_stat1_num', '50', '2026-03-05 05:26:05'),
(432, 'hero_stat1_suffix', '+', '2026-03-05 05:26:05'),
(433, 'hero_stat1_label', 'AI Tools', '2026-03-05 05:26:05'),
(434, 'hero_stat2_num', '10000', '2026-03-05 05:26:05'),
(435, 'hero_stat2_suffix', '+', '2026-03-05 05:26:05'),
(436, 'hero_stat2_label', 'Users', '2026-03-05 05:26:05'),
(437, 'hero_stat3_num', '99', '2026-03-05 05:26:05'),
(438, 'hero_stat3_suffix', '.9%', '2026-03-05 05:26:05'),
(439, 'hero_stat3_label', 'Uptime', '2026-03-05 05:26:05'),
(440, 'faq_btn_link', '/contact', '2026-03-05 05:26:05'),
(707, 'hero_subtitle_top', 'Powered by Dream BD Agency Ai Tools', '2026-03-07 07:44:51'),
(708, 'hero_subtitle_bottom', 'One Platform, Unlimited Possibilities', '2026-03-07 05:32:16'),
(854, 'about_mission_icons', '[{\"icon\":\"bi-image-alt\",\"bg\":\"#25ABE1\",\"size\":\"14\",\"pos\":\"top-left\",\"label\":\"Image Tools\"},{\"icon\":\"bi-pencil-square\",\"bg\":\"#FBA504\",\"size\":\"20\",\"pos\":\"top-center\",\"label\":\"AI Writing\"},{\"icon\":\"bi-graph-up-arrow\",\"bg\":\"#bb9af7\",\"size\":\"20\",\"pos\":\"top-right\",\"label\":\"SEO\"},{\"icon\":\"bi-calculator-fill\",\"bg\":\"#f7768e\",\"size\":\"20\",\"pos\":\"bottom-left\",\"label\":\"Calculator\"},{\"icon\":\"bi-stars\",\"bg\":\"#9ece6a\",\"size\":\"20\",\"pos\":\"bottom-center\",\"label\":\"AI Generator\"},{\"icon\":\"bi-code-slash\",\"bg\":\"#0e4f72\",\"size\":\"20\",\"pos\":\"bottom-right\",\"label\":\"Code\"}]', '2026-03-05 11:27:01'),
(876, 'about_ov_active_tools_title', 'Active Tools', '2026-03-05 11:32:40'),
(1114, 'chat_card_title', 'Go to Live Chat', '2026-03-06 03:54:16'),
(1115, 'chat_card_desc', 'Connect through our live chat for real-time 24/7 support.', '2026-03-06 03:54:16'),
(1116, 'chat_btn_text', 'Start Live Chat', '2026-03-06 03:54:16'),
(1117, 'chat_btn_color', '#25ABE1', '2026-03-06 03:54:16'),
(1118, 'ticket_card_title', 'Open a Ticket', '2026-03-06 03:54:16'),
(1119, 'ticket_card_desc', 'We\'re ready and waiting 24/7 to answer your questions.', '2026-03-06 03:54:16'),
(1120, 'ticket_btn_text', 'Open Ticket', '2026-03-06 03:54:16'),
(1121, 'ticket_btn_color', '#FBA504', '2026-03-06 03:54:16'),
(1122, 'ticket_popup_title', 'Submit a Support Ticket', '2026-03-06 03:54:16'),
(1123, 'ticket_popup_msg_lbl', 'Describe your issue', '2026-03-06 03:54:16'),
(1124, 'ticket_categories', 'General,Billing,Technical,Bug Report,Feature Request', '2026-03-06 03:54:16'),
(1219, 'ct_hero_title', 'Contact Us', '2026-03-23 03:58:39'),
(1220, 'ct_hero_desc', 'Have a question or need support? Our team is here for you 24/7.', '2026-03-23 03:58:39'),
(1221, 'ct_stat1_num', '24/7', '2026-03-07 03:51:18'),
(1222, 'ct_stat1_label', 'Support Hours', '2026-03-06 13:38:02'),
(1223, 'ct_stat1_icon', 'bi-clock-fill', '2026-03-06 08:06:42'),
(1224, 'ct_stat1_color', '#FBA504', '2026-03-06 08:06:42'),
(1225, 'ct_stat2_num', '2h', '2026-03-07 03:51:18'),
(1226, 'ct_stat2_label', 'Avg Response', '2026-03-06 13:38:02'),
(1227, 'ct_stat2_icon', 'bi-lightning-fill', '2026-03-06 08:06:42'),
(1228, 'ct_stat2_color', '#25ABE1', '2026-03-06 08:06:42'),
(1229, 'ct_stat3_num', '99%', '2026-03-07 03:51:18'),
(1230, 'ct_stat3_label', 'Satisfaction', '2026-03-06 13:38:02'),
(1231, 'ct_stat3_icon', 'bi-emoji-smile-fill', '2026-03-06 08:06:42'),
(1232, 'ct_stat3_color', '#4ade80', '2026-03-06 08:06:42'),
(1233, 'ct_stat4_num', '500+', '2026-03-07 03:51:18'),
(1234, 'ct_stat4_label', 'Issues Solved', '2026-03-06 13:38:02'),
(1235, 'ct_stat4_icon', 'bi-check-circle-fill', '2026-03-06 08:06:42'),
(1236, 'ct_stat4_color', '#bb9af7', '2026-03-06 08:06:42'),
(1237, 'ct_ticket_card_title', 'Open a Ticket', '2026-03-07 03:51:18'),
(1238, 'ct_ticket_card_desc', 'Submit a detailed support request and our team will respond within 2 hours.', '2026-03-07 03:51:18'),
(1239, 'ct_ticket_card_icon', 'bi-ticket-perforated-fill', '2026-03-06 08:06:42'),
(1240, 'ct_ticket_card_icon_bg', '', '2026-03-06 13:21:54'),
(1241, 'ct_ticket_card_icon_clr', '#25ABE1', '2026-03-06 08:06:42'),
(1242, 'ct_ticket_btn_text', 'Open Ticket', '2026-03-07 03:51:18'),
(1243, 'ct_ticket_btn_bg', 'linear-gradient(135deg,#25ABE1,#0e4f72)', '2026-03-06 08:06:42'),
(1244, 'ct_ticket_btn_color', '#ffffff', '2026-03-06 08:06:42'),
(1245, 'ct_chat_card_title', 'Go to Live Chat', '2026-03-07 03:51:18'),
(1246, 'ct_chat_card_desc', 'Chat with our support team in real-time. We are online and ready to help!', '2026-03-07 03:51:18'),
(1247, 'ct_chat_card_icon', 'bi-chat-dots-fill', '2026-03-06 08:06:42'),
(1248, 'ct_chat_card_icon_bg', '', '2026-03-06 13:21:54'),
(1249, 'ct_chat_card_icon_clr', '#FBA504', '2026-03-06 08:06:42'),
(1250, 'ct_chat_btn_text', 'Start Live Chat', '2026-03-07 03:51:18'),
(1251, 'ct_chat_btn_bg', 'linear-gradient(135deg,#FBA504,#e8940a)', '2026-03-06 08:06:42'),
(1252, 'ct_chat_btn_color', '#ffffff', '2026-03-06 08:06:42'),
(1253, 'ct_form_title', 'Submit a Support Ticket', '2026-03-23 19:25:37'),
(1254, 'ct_form_title_icon', 'bi-ticket-perforated-fill', '2026-03-06 08:06:42'),
(1255, 'ct_form_title_color', '', '2026-03-06 13:22:24'),
(1256, 'ct_form_subject_lbl', 'Subject', '2026-03-23 19:25:37'),
(1257, 'ct_form_subject_ph', 'Brief description of your issue', '2026-03-15 23:23:48'),
(1258, 'ct_form_cat_lbl', 'Category', '2026-03-07 03:58:38'),
(1259, 'ct_form_pri_lbl', 'Priority', '2026-03-07 03:58:38'),
(1260, 'ct_form_msg_lbl', 'Describe your issue', '2026-03-07 03:58:38'),
(1261, 'ct_form_msg_ph', 'Please describe your issue in detail...', '2026-03-07 03:58:38'),
(1262, 'ct_form_categories', 'General,Billing,Technical,Account,Other', '2026-03-07 03:58:38'),
(1263, 'ct_form_btn_text', 'Submit Ticket', '2026-03-07 03:58:38'),
(1264, 'ct_form_btn_icon', 'bi-send-fill', '2026-03-06 08:06:42'),
(1265, 'ct_form_btn_bg', 'linear-gradient(135deg,#25ABE1,#0e4f72)', '2026-03-06 08:06:42'),
(1266, 'ct_form_btn_color', '#ffffff', '2026-03-06 08:06:42'),
(1267, 'ct_success_title', 'Congratulations!', '2026-03-07 03:58:38'),
(1268, 'ct_success_subtitle', 'Ticket Submitted Successfully', '2026-03-07 03:58:38'),
(1269, 'ct_success_msg', 'Your ticket has been received. Our support team will respond within 2 hours.', '2026-03-07 03:58:38'),
(1930, 'ct_support_section_title', 'How Can We Help You?', '2026-03-07 03:51:18'),
(1931, 'ct_support_section_desc', 'Choose the support channel that works best for you. We are here 24/7.', '2026-03-07 03:51:18'),
(2826, 'login_attempts_max', '2', '2026-03-10 14:35:56'),
(2827, 'lockout_duration', '60', '2026-03-09 23:48:08'),
(2828, 'session_timeout', '1440', '2026-03-09 23:47:43'),
(2829, 'force_https', '1', '2026-03-23 01:33:20'),
(2830, 'maintenance_mode', '0', '2026-03-23 21:18:08'),
(2901, 'twofa_secret_pending', '6FLGKSNBKOSZMZ7R', '2026-03-10 06:29:11'),
(2925, 'nav_dropdown_hover_text', '#25abe1', '2026-03-10 06:47:51'),
(2930, 'nav_btn_hover_bg', '#0aafe6', '2026-03-10 06:47:51'),
(2931, 'nav_btn_hover_text', '#ffffff', '2026-03-10 06:47:51'),
(2941, 'nav_dropdown_hover_trigger', 'More Options', '2026-03-10 11:03:34'),
(3133, 'favicon_image', '/public/images/favicon_1773594352.png', '2026-03-15 23:05:52');

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` int NOT NULL,
  `ticket_number` varchar(20) NOT NULL,
  `user_id` int DEFAULT NULL,
  `visitor_name` varchar(100) DEFAULT NULL,
  `visitor_email` varchar(150) DEFAULT NULL,
  `visitor_ip` varchar(45) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT 'General',
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `message` text NOT NULL,
  `status` enum('open','in_progress','resolved','closed') DEFAULT 'open',
  `admin_reply` text,
  `replied_by` int DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `is_blocked` tinyint(1) DEFAULT '0',
  `blocked_at` datetime DEFAULT NULL,
  `blocked_by` int DEFAULT NULL,
  `blocked_reason` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `support_tickets`
--

INSERT INTO `support_tickets` (`id`, `ticket_number`, `user_id`, `visitor_name`, `visitor_email`, `visitor_ip`, `subject`, `category`, `priority`, `message`, `status`, `admin_reply`, `replied_by`, `replied_at`, `is_read`, `is_blocked`, `blocked_at`, `blocked_by`, `blocked_reason`, `created_at`, `updated_at`) VALUES
(21, 'TKT-260326-B7274', 8, 'Md Akash Khan', 'mdkhan773355@gmail.com', '127.0.0.1', 'hfghgfh', 'Billing', 'medium', 'fghfghfghfg', 'in_progress', 'ghjhgjghj', NULL, NULL, 1, 0, NULL, NULL, NULL, '2026-03-26 19:01:19', '2026-03-26 19:01:56');

-- --------------------------------------------------------

--
-- Table structure for table `tool_cards`
--

CREATE TABLE `tool_cards` (
  `id` int NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text,
  `icon` varchar(100) DEFAULT 'bi-tools',
  `link` varchar(255) DEFAULT '#',
  `color` varchar(50) DEFAULT '#25ABE1',
  `sort_order` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `tool_type` varchar(20) NOT NULL DEFAULT 'free'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tool_cards`
--

INSERT INTO `tool_cards` (`id`, `title`, `description`, `icon`, `link`, `color`, `sort_order`, `is_active`, `created_at`, `tool_type`) VALUES
(1, 'Image Converter', 'Convert images between formats instantly', 'bi-image-alt', '/image-converter', '#25abe1', 1, 1, '2026-03-03 01:24:39', 'premium'),
(2, 'Blog Writing', 'Generate SEO-optimized blog posts with AI', 'bi-pencil-square', '#', '#0e4f72', 2, 1, '2026-03-03 01:24:39', 'free'),
(3, 'Image Generator', 'Create stunning AI images from text prompts', 'bi-stars', '#', '#FBA504', 3, 1, '2026-03-03 01:24:39', 'free'),
(4, 'Video Generator', 'Transform ideas into videos with AI', 'bi-camera-video', '#', '#25ABE1', 4, 1, '2026-03-03 01:24:39', 'free'),
(5, 'Calculator Tools', 'Advanced calculations for professionals', 'bi-calculator', '#', '#0e4f72', 5, 1, '2026-03-03 01:24:39', 'free'),
(6, 'Text Analyzer', 'Analyze and optimize your content', 'bi-file-text', '#', '#FBA504', 6, 1, '2026-03-03 01:24:39', 'free'),
(7, 'Code Assistant', 'AI-powered coding helper', 'bi-code-slash', '#', '#25ABE1', 7, 1, '2026-03-03 01:24:39', 'free'),
(8, 'SEO Optimizer', 'Boost rankings with AI SEO tools', 'bi-graph-up-arrow', '#', '#0e4f72', 8, 1, '2026-03-03 01:24:39', 'free');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('administrator','user') DEFAULT 'user',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `profile_image` varchar(255) DEFAULT NULL,
  `totp_secret` varchar(64) DEFAULT NULL,
  `totp_enabled` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`, `profile_image`, `totp_secret`, `totp_enabled`) VALUES
(3, 'MD: Hridoy Sikder', 'mdhridoysikder329@gmail.com', '$2y$12$7RffMZLJVh.RPECo30ydDOwXQdqqZ7j3N8/CAXXL7aPIW.uzHW4tK', 'administrator', 1, '2026-03-03 02:49:45', '2026-03-26 21:52:14', '/public/images/avatars/avatar_3_1774206501.png', 'AYRZCC6FHGAEDBTVBF4OCALSREWT3E4U', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_2fa`
--

CREATE TABLE `user_2fa` (
  `user_id` int NOT NULL,
  `secret` varchar(64) NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_ip_alerts`
--

CREATE TABLE `user_ip_alerts` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `old_ip` varchar(45) NOT NULL DEFAULT '',
  `new_ip` varchar(45) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_page_permissions`
--

CREATE TABLE `user_page_permissions` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `page_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_page_permissions`
--

INSERT INTO `user_page_permissions` (`id`, `user_id`, `page_id`) VALUES
(49, 3, 12);

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_sessions`
--

INSERT INTO `user_sessions` (`id`, `user_id`, `session_token`, `ip_address`, `user_agent`, `created_at`, `expires_at`) VALUES
(1, 3, '3e5bb9f1d1bc3821d30694898fc9df83b9f62589f0b522e2332f2b178cbab693', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 02:51:53', '2026-03-03 20:51:53'),
(5, 3, '52fe2c6fc3ed46a4823da88ccdde8d6b7bcea1b2f9083f092af53225f3ce03ed', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 09:42:45', '2026-03-04 03:42:45'),
(6, 3, '5dc4697426c9ff71a8b0623a340340c40a7afe24b81aa9b8e54b0578ccd2ee58', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 13:14:42', '2026-03-04 07:14:42'),
(7, 3, 'df3b89b970ef9ecc96555e3f8897ba74238f515a65f761e254412727726baa0c', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-03 23:34:54', '2026-03-04 17:34:54'),
(8, 3, '3cd386521721192960e8cf1356ce5cd02cd2421cf2acff01000e045e3e722b2b', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 00:01:12', '2026-03-04 18:01:12'),
(9, 3, '173bc1883a0102d393866af5178e51f31e2f1db74c66a4753c2fea66e690c9db', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-04 03:14:03', '2026-03-04 21:14:03'),
(10, 3, '0f7810a7aa44835da98e44414131af118ad1e2476282c0b449c0653de0c714fd', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-05 01:48:30', '2026-03-05 19:48:30'),
(12, 3, '72d95053a90fdbd83932808cd2bfdfd84ffd361dd93f0c94154cd6b04f5a75b0', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-05 05:27:38', '2026-03-05 23:27:38'),
(13, 3, 'ace3e4a4634a22634d912c60cd36a999b2ea69d44b241041a8204b6458f10127', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-05 06:43:53', '2026-03-06 00:43:53'),
(14, 3, '35abc38ae8c7e567a34bf8b1ad49ae68b1685a6f8754f3ee017b5456ba09b39e', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-05 07:22:54', '2026-03-06 01:22:54'),
(15, 3, '3e24fb4e1d9888fd6253aa89f636acb6f5ad25ab95935486582500c67445a379', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-06 03:48:25', '2026-03-06 21:48:25'),
(17, 3, 'bff8cd5a5af956bbc26e0526ba6f6bbb243a1de9ce77c5cd8fa2985c384d0f80', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-06 12:54:03', '2026-03-07 06:54:03'),
(18, 3, '914beec2712b9f2cf2bb6f697fea1524b6e606b9351e1b74883f30985a94fc7a', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-06 22:20:08', '2026-03-07 16:20:08'),
(19, 3, 'd60f8cd24735e799b5b06848290e40ecef28e72aeb122648cb887f1dba26c6d3', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-07 03:21:57', '2026-03-07 21:21:57'),
(22, 3, '64587f0c5c1c167ad71637b50ccc9bd72df34b1251affc8d4a939c12a101d580', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-07 18:36:12', '2026-03-08 12:36:12'),
(26, 3, '869d96c3b96e146aeeb5146d0fe72c5781883e05c58a8f94d22ebce9279d59ba', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-08 20:00:57', '2026-03-09 14:00:57'),
(28, 3, 'c2ee0234740889111d8e3af29e81c4964ac74497d33bbe1d22244d7228ea245d', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 05:30:19', '2026-03-09 23:30:19'),
(29, 3, '7b88ff676ed72025b34910a65e14278db495279c8b3f1dad322b39675f402883', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 11:50:04', '2026-03-10 05:50:04'),
(32, 3, '13dcb90998c83e5173ea3a2700f2789e5844924a0ecef522102c7538c51489a3', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 23:17:18', '2026-03-10 17:17:18'),
(34, 3, '3f311e224c136b9db552a168b97b244f83cb926071aae1d175e4007cf85cecac', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 05:36:58', '2026-03-10 23:36:58'),
(44, 3, 'a3c3d7fc73734bc680aa6b76791880661ff538846273240d7399b206ebed199a', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 16:14:06', '2026-03-11 10:14:06'),
(50, 3, 'fe06659fae6e05ab1416d4a2e0cdb5b1a96c92b6de03d8b52ecb953b9e8eb766', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-10 21:21:40', '2026-03-11 15:21:40'),
(52, 3, 'ee07612796f70994a703ad4066f9090da1fd8278a1c8d8bf951fa7b2ea0eba19', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 08:39:17', '2026-03-12 02:39:17'),
(53, 3, '002968098456f393e6593db62cd26f6ee2d3beb2ac59dd74ede2837c3547c99b', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-14 22:37:03', '2026-03-15 16:37:03'),
(56, 3, 'fa9420672bdebfe1db6de79e09abf3c252d2f40cb8df47e59d1403df45bab617', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-16 19:52:17', '2026-03-17 13:52:17'),
(57, 3, '96b9ca7875e53363e94d142d2144c4ca6678444bbbfe18dae252aaaa315fe6e8', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-16 22:13:37', '2026-03-17 16:13:37'),
(60, 3, 'f93f9df9118c49b2c8db740bfae8105286549826f1cde3d66305517e1adaf0b4', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-17 01:59:24', '2026-03-17 19:59:24'),
(61, 3, '74d292b5378edbb08f46d165f71d68cc23afd0b6f00b171785a34711a1ecbd9e', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-17 18:59:08', '2026-03-18 12:59:08'),
(62, 3, '3c47e2ae25d551f9222b122fd887e18de055ed0ae19536b70e9a207f39500e59', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-17 20:24:06', '2026-03-18 14:24:06'),
(63, 3, '85429c92dde0d9de67d5c5770b0ea4d24ec99341771157a09902ef7f7b954053', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-17 20:37:23', '2026-03-18 14:37:23'),
(65, 3, 'a966507198bbb5fb38de91c0fa9aa0d47aa790dee2bc8baf836ce48bcca0eed6', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-18 01:13:19', '2026-03-18 19:13:19'),
(67, 3, '5c15c9d13ea6bb55a0546effcc7363543b78908baa70efd17294d13fe4b8fb9c', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-18 14:36:34', '2026-03-19 08:36:34'),
(68, 3, '3c16a86be019a9373c2883dc08f9e8940b289753322660ebe22d1f22570c5115', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-19 20:44:35', '2026-03-20 14:44:35'),
(69, 3, '7f992d2c6c0478d9cd1048a2d64a1d0efec54abc09806864fc364592296a3294', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-20 17:52:32', '2026-03-21 11:52:32'),
(70, 3, '076c9a42a191eafbe3b9b3191dc585a9f8070d20b2d290328e4a4e45a18ba2f6', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-20 19:26:39', '2026-03-21 13:26:39'),
(71, 3, 'f9aa08e5ef211e7fe2f45e85f907a1def40ea8e76f594e0c194a27edb6902297', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-20 22:06:05', '2026-03-21 16:06:05'),
(72, 3, '4a40651b7595f3059b8bc98eddff15743e4b8b4b72b3f8b6ce1b812d2a4a37a9', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-21 21:57:02', '2026-03-22 15:57:02'),
(73, 3, '21965c5547e07e9f8351292d75af3cc744c9ef7b00d34a6d8e76df37e026d4a4', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-22 12:50:09', '2026-03-23 06:50:09'),
(77, 3, 'fdce1600933ba5a4856de8d61f95ddb3f241aef0e4c59a0d1bd049d52aa26f83', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-23 21:16:37', '2026-03-24 15:16:37'),
(84, 3, '197520bdfbba3644ce4ba88a07058fd46e72e0833eae5207a96ea3d63d858c9b', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-24 20:50:38', '2026-03-25 14:50:38'),
(86, 3, '1c3133687f9cca617eca1f0e4c8466106edce3b453a868373306e50cbe36a5db', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-26 18:55:37', '2026-03-27 12:55:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `chat_sessions`
--
ALTER TABLE `chat_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_key` (`session_key`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `chat_settings`
--
ALTER TABLE `chat_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `custom_codes`
--
ALTER TABLE `custom_codes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_quicklinks`
--
ALTER TABLE `footer_quicklinks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_quick_links`
--
ALTER TABLE `footer_quick_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_tools`
--
ALTER TABLE `footer_tools`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_section`
--
ALTER TABLE `hero_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ip_blocks`
--
ALTER TABLE `ip_blocks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ip_address` (`ip_address`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ip` (`ip_address`),
  ADD KEY `idx_time` (`attempted_at`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `security_events`
--
ALTER TABLE `security_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_2fa`
--
ALTER TABLE `site_2fa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_number` (`ticket_number`);

--
-- Indexes for table `tool_cards`
--
ALTER TABLE `tool_cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_2fa`
--
ALTER TABLE `user_2fa`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_ip_alerts`
--
ALTER TABLE `user_ip_alerts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_page_permissions`
--
ALTER TABLE `user_page_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_page` (`user_id`,`page_id`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_token` (`session_token`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1349;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `chat_sessions`
--
ALTER TABLE `chat_sessions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `chat_settings`
--
ALTER TABLE `chat_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=485;

--
-- AUTO_INCREMENT for table `custom_codes`
--
ALTER TABLE `custom_codes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `footer_quicklinks`
--
ALTER TABLE `footer_quicklinks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `footer_quick_links`
--
ALTER TABLE `footer_quick_links`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `footer_tools`
--
ALTER TABLE `footer_tools`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `hero_section`
--
ALTER TABLE `hero_section`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ip_blocks`
--
ALTER TABLE `ip_blocks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `security_events`
--
ALTER TABLE `security_events`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `site_2fa`
--
ALTER TABLE `site_2fa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4505;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tool_cards`
--
ALTER TABLE `tool_cards`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user_ip_alerts`
--
ALTER TABLE `user_ip_alerts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_page_permissions`
--
ALTER TABLE `user_page_permissions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `user_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
