-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 24, 2026 at 06:49 AM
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
-- Database: `techzonelk`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-07-19 04:09:17', '2026-07-19 04:09:17'),
(2, 2, '2026-07-19 04:58:37', '2026-07-19 04:58:37'),
(3, 4, '2026-07-19 05:31:54', '2026-07-19 05:31:54'),
(4, 7, '2026-07-22 08:00:05', '2026-07-22 08:00:05'),
(5, 8, '2026-07-22 19:33:41', '2026-07-22 19:33:41'),
(6, 9, '2026-07-22 20:00:13', '2026-07-22 20:00:13'),
(7, 10, '2026-07-22 23:07:18', '2026-07-22 23:07:18'),
(8, 11, '2026-07-23 00:23:36', '2026-07-23 00:23:36'),
(9, 12, '2026-07-23 04:35:53', '2026-07-23 04:35:53');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(5, 3, 72, 1, '2026-07-19 05:31:54', '2026-07-19 05:31:54');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Gaming Laptops', 'gaming-laptops', '2026-07-05 10:20:50', '2026-07-05 10:20:50'),
(2, 'Gaming PCs', 'gaming-pcs', '2026-07-05 10:20:50', '2026-07-05 10:20:50'),
(3, 'Smartphones', 'smartphones', '2026-07-05 10:20:50', '2026-07-05 10:20:50'),
(4, 'Components', 'components', '2026-07-05 10:20:50', '2026-07-05 10:20:50'),
(5, 'Accessories', 'accessories', '2026-07-05 10:20:50', '2026-07-05 10:20:50');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_06_27_134839_create_categories_table', 1),
(5, '2026_06_27_134915_create_products_table', 1),
(6, '2026_06_27_134931_create_product_images_table', 1),
(7, '2026_06_27_143234_create_carts_table', 1),
(8, '2026_06_27_143300_create_cart_items_table', 1),
(9, '2026_06_27_143317_create_orders_table', 1),
(10, '2026_06_27_143334_create_order_items_table', 1),
(11, '2026_06_27_143358_create_payments_table', 1),
(12, '2026_06_27_143410_create_reviews_table', 1),
(13, '2026_07_05_000000_update_products_table_columns', 2),
(14, '2026_07_15_175457_add_details_to_orders_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `shipping_address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `total_amount`, `status`, `shipping_address`, `created_at`, `updated_at`) VALUES
(1, 'ORD-6A5C9B9F81C99', 1, 260446.00, 'pending', '559/c,Kuda Nelumkulama,Galkulama,Anuradhpura | Phone: 0718877033', '2026-07-19 04:10:47', '2026-07-19 04:10:47'),
(2, 'ORD-6A5CA7DE63911', 2, 382780.00, 'pending', 'No. 128/A, Main Street, Kurunegala | Phone: 0715698745', '2026-07-19 05:03:02', '2026-07-19 05:03:02'),
(3, 'ORD-6A5CA98B6209B', 2, 170710.00, 'pending', 'No. 128/A, Main Street, Kurunegala | Phone: 0715698745', '2026-07-19 05:10:11', '2026-07-19 05:10:11'),
(4, 'ORD-6A60C62B7446E', 7, 1259750.00, 'pending', 'A/545,deweni patumaga,kurunegala | Phone: 0725487658', '2026-07-22 08:01:23', '2026-07-22 08:01:23'),
(5, 'ORD-6A6168934B64F', 8, 225000.00, 'pending', 'A/second ane,vijaya mawtha,Rthnapura | Phone: 0745896587', '2026-07-22 19:34:19', '2026-07-22 19:34:19'),
(6, 'ORD-6A6169B734A17', 8, 225000.00, 'pending', 'A/second ane,vijaya mawtha,Rthnapura | Phone: 0745896587', '2026-07-22 19:39:11', '2026-07-22 19:39:11'),
(7, 'ORD-6A616EB747200', 9, 275822.00, 'pending', 'B/thrd ane,ruwanwea,kurunegala | Phone: 0745698756', '2026-07-22 20:00:31', '2026-07-22 20:00:31'),
(8, 'ORD-6A619A925A4B8', 10, 437742.00, 'pending', 'A/ 456,paliya para ,ratmalana | Phone: 0714569875', '2026-07-22 23:07:38', '2026-07-22 23:07:38'),
(9, 'ORD-6A61AC7471583', 11, 437742.00, 'pending', '587/C , Jayamawayha,kurunegla | Phone: 0745896587', '2026-07-23 00:23:56', '2026-07-23 00:23:56'),
(10, 'ORD-6A61E797C716F', 12, 35446.00, 'pending', 'A/555,KUDAneumkuama,galkulam | Phone: 0714569875', '2026-07-23 04:36:15', '2026-07-23 04:36:15');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 122, 1, 225000.00, '2026-07-19 04:10:47', '2026-07-19 04:10:47'),
(2, 1, 74, 2, 17723.00, '2026-07-19 04:10:47', '2026-07-19 04:10:47'),
(3, 2, 71, 1, 382780.00, '2026-07-19 05:03:02', '2026-07-19 05:03:02'),
(4, 3, 86, 1, 170710.00, '2026-07-19 05:10:11', '2026-07-19 05:10:11'),
(5, 4, 71, 2, 382780.00, '2026-07-22 08:01:23', '2026-07-22 08:01:23'),
(6, 4, 62, 1, 335951.00, '2026-07-22 08:01:23', '2026-07-22 08:01:23'),
(7, 4, 78, 1, 158239.00, '2026-07-22 08:01:23', '2026-07-22 08:01:23'),
(8, 5, 122, 1, 225000.00, '2026-07-22 19:34:19', '2026-07-22 19:34:19'),
(9, 6, 122, 1, 225000.00, '2026-07-22 19:39:11', '2026-07-22 19:39:11'),
(10, 7, 76, 1, 275822.00, '2026-07-22 20:00:31', '2026-07-22 20:00:31'),
(11, 8, 65, 1, 437742.00, '2026-07-22 23:07:38', '2026-07-22 23:07:38'),
(12, 9, 65, 1, 437742.00, '2026-07-23 00:23:56', '2026-07-23 00:23:56'),
(13, 10, 74, 2, 17723.00, '2026-07-23 04:36:15', '2026-07-23 04:36:15');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'cash', 'pending', '2026-07-19 04:10:47', '2026-07-19 04:10:47'),
(2, 2, 'cash', 'pending', '2026-07-19 05:03:02', '2026-07-19 05:03:02'),
(3, 3, 'cash', 'pending', '2026-07-19 05:10:11', '2026-07-19 05:10:11'),
(4, 4, 'cash', 'pending', '2026-07-22 08:01:23', '2026-07-22 08:01:23'),
(5, 5, 'cash', 'pending', '2026-07-22 19:34:19', '2026-07-22 19:34:19'),
(6, 6, 'cash', 'pending', '2026-07-22 19:39:11', '2026-07-22 19:39:11'),
(7, 7, 'cash', 'pending', '2026-07-22 20:00:31', '2026-07-22 20:00:31'),
(8, 8, 'cash', 'pending', '2026-07-22 23:07:38', '2026-07-22 23:07:38'),
(9, 9, 'cash', 'pending', '2026-07-23 00:23:56', '2026-07-23 00:23:56'),
(10, 10, 'cash', 'pending', '2026-07-23 04:36:15', '2026-07-23 04:36:15');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `stock` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `specifications` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specifications`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `brand`, `price`, `is_active`, `stock`, `description`, `specifications`, `created_at`, `updated_at`) VALUES
(62, 4, '16gb Ddr5 Ram', '16gb-ddr5-ram-6a4a86b809d82', NULL, 335951.00, 1, 34, 'High quality 16gb Ddr5 Ram with official warranty.', '{\"Description\":\"16GB DDR5 RAM provides fast and efficient system performance for gaming, multitasking, and professional applications. It offers higher speed, improved bandwidth, and better power efficiency compared to previous DDR generations. It is suitable for modern laptops and desktop computers.\"}', '2026-07-05 11:00:48', '2026-07-20 10:45:18'),
(63, 4, '32gb Ddr5 Ram', '32gb-ddr5-ram-6a4a86b80d5ee', NULL, 105466.00, 1, 37, 'High quality 32gb Ddr5 Ram with official warranty.', '{\"Description\":\"32GB DDR5 RAM is designed for high-performance computing, gaming, and professional workloads. It provides excellent multitasking capability, faster data processing, and improved system responsiveness. It is ideal for content creators, developers, gamers, and advanced users.\"}', '2026-07-05 11:00:48', '2026-07-20 10:47:47'),
(64, 1, 'Acer Nitro V15', 'acer-nitro-v15-6a4a86b80f900', NULL, 331728.00, 1, 12, 'High quality Acer Nitro V15 with official warranty.', '{\"Description\":\"Acer Nitro V15 is a powerful gaming laptop designed for gamers and creators. It is equipped with the latest Intel Core i5\\/i7 or AMD Ryzen processors with NVIDIA GeForce RTX graphics for smooth gaming and high-performance tasks. It comes with DDR5 RAM, fast PCIe NVMe SSD storage, and a Full HD high refresh rate display for an immersive viewing experience. The laptop features advanced cooling technology, Windows 11 operating system, and reliable warranty support.\"}', '2026-07-05 11:00:48', '2026-07-20 10:50:12'),
(65, 1, 'Acer Predator Helios', 'acer-predator-helios-6a4a86b812d00', NULL, 437742.00, 1, 33, 'High quality Acer Predator Helios with official warranty.', '{\"Description\":\"Acer Predator Helios is a premium gaming laptop built for high-performance gaming and professional workloads. It features powerful Intel Core processors, NVIDIA GeForce RTX series graphics, high-speed DDR5 memory, and PCIe NVMe SSD storage. The high refresh rate display delivers smooth visuals with excellent color accuracy. Advanced thermal management, RGB keyboard, Windows 11 support, and durable build quality make it ideal for demanding users.\"}', '2026-07-05 11:00:48', '2026-07-20 17:40:27'),
(67, 2, 'Alienware Aurora', 'alienware-aurora-6a4a86b81741b', NULL, 138718.00, 1, 20, 'High quality Alienware Aurora with official warranty.', '{\"Description\":\"Alienware Aurora is a premium gaming desktop built for high-end gaming and professional applications. It comes with powerful Intel Core or AMD Ryzen processors, NVIDIA GeForce RTX graphics, high-speed DDR5 memory, and ultra-fast SSD storage. The advanced cooling system ensures efficient thermal performance during demanding tasks. With a stylish design, customizable RGB lighting, Windows 11 support, and premium build quality, it delivers an exceptional gaming experience.\"}', '2026-07-05 11:00:48', '2026-07-20 17:46:09'),
(68, 4, 'Amd Ryzen 5 5600', 'amd-ryzen-5-5600-6a4a86b819f5d', NULL, 289470.00, 1, 23, 'High quality Amd Ryzen 5 5600 with official warranty.', '{\"Brand\":\"NVIDIA \\/ ASUS \\/ MSI\",\"Type\":\"Desktop Graphics Card\",\"VRAM\":\"12GB GDDR6X\",\"CUDA Cores\":\"7680\",\"Boost Clock\":\"2610 MHz\",\"Interface\":\"PCI Express 4.0\",\"Recommended PSU\":\"750W\"}', '2026-07-05 11:00:48', '2026-07-20 17:49:18'),
(69, 4, 'Amd Ryzen 7 7700', 'amd-ryzen-7-7700-6a4a86b81bd52', NULL, 150424.00, 1, 23, 'High quality Amd Ryzen 7 7700 with official warranty.', '{\"Brand\":\"NVIDIA \\/ ASUS \\/ MSI\",\"Type\":\"Desktop Graphics Card\",\"VRAM\":\"12GB GDDR6X\",\"CUDA Cores\":\"7680\",\"Boost Clock\":\"2610 MHz\",\"Interface\":\"PCI Express 4.0\",\"Recommended PSU\":\"750W\"}', '2026-07-05 11:00:48', '2026-07-15 13:52:57'),
(70, 2, 'Asus Rog Gaming Pc', 'asus-rog-gaming-pc-6a4a86b81e384', NULL, 171275.00, 1, 13, 'High quality Asus Rog Gaming Pc with official warranty.', '{\"Description\":\"Asus ROG Gaming PC is designed for gamers who need powerful performance and reliability. It features high-performance Intel Core or AMD Ryzen processors, NVIDIA GeForce RTX graphics, DDR5 RAM, and fast PCIe NVMe SSD storage. The system provides smooth gaming performance, efficient cooling, RGB lighting, and upgrade flexibility. It is suitable for gaming, streaming, video editing, and professional workloads.\"}', '2026-07-05 11:00:48', '2026-07-20 17:57:49'),
(71, 1, 'Asus Rog Strix G16', 'asus-rog-strix-g16-6a4a86b820468', NULL, 382780.00, 1, 19, 'High quality Asus Rog Strix G16 with official warranty.', '{\"Description\":\"Asus ROG Strix G16 is a high-performance gaming laptop designed for competitive gaming and creative work. It comes with Intel Core processors, NVIDIA GeForce RTX graphics, DDR5 RAM, and high-speed SSD storage. The 16-inch high refresh rate display provides smooth gameplay and detailed visuals. With advanced cooling technology, RGB lighting, Windows 11, and premium gaming features, it delivers an exceptional gaming experience.\"}', '2026-07-05 11:00:48', '2026-07-20 18:00:28'),
(72, 1, 'Asus Tuf A15', 'asus-tuf-a15-6a4a86b8230ca', NULL, 417294.00, 1, 24, 'High quality Asus Tuf A15 with official warranty.', '{\"Description\":\"Asus TUF A15 is a durable gaming laptop featuring AMD Ryzen processors and NVIDIA GeForce RTX graphics. It provides excellent performance with DDR5 memory and fast NVMe SSD storage. The laptop includes a Full HD high refresh rate display, military-grade durability, efficient cooling system, and Windows 11 operating system. It is suitable for gaming, programming, and everyday professional use.\"}', '2026-07-05 11:00:48', '2026-07-20 18:03:02'),
(74, 5, 'Fantech Mk853 Keyboard', 'fantech-mk853-keyboard-6a4a86b827aaa', NULL, 17723.00, 1, 42, 'High quality Fantech Mk853 Keyboard with official warranty.', '{\"Description\":\"Fantech MK853 is a mechanical gaming keyboard designed for gamers who need fast response and accurate control. It features durable mechanical switches, RGB backlighting, anti-ghosting technology, and a comfortable ergonomic design. The keyboard provides reliable performance for gaming, programming, and everyday typing with a strong build quality and long-lasting durability.\"}', '2026-07-05 11:00:48', '2026-07-20 18:12:05'),
(75, 5, 'Fantech Mouse Pad', 'fantech-mouse-pad-6a4a86b829ee9', NULL, 53867.00, 1, 45, 'High quality Fantech Mouse Pad with official warranty.', '{\"Description\":\"Fantech Mouse Pad is designed to provide smooth and accurate mouse movement for gaming and professional use. It features a high-quality surface optimized for precise tracking, a non-slip rubber base, and durable materials for long-term usage. It is suitable for gaming setups, office work, and creative applications.\"}', '2026-07-05 11:00:48', '2026-07-20 18:42:32'),
(76, 3, 'Google Pixel 9', 'google-pixel-9-6a4a86b82bd94', NULL, 275822.00, 1, 20, 'High quality Google Pixel 9 with official warranty.', '{\"Description\":\"Google Pixel 9 is a premium smartphone designed with advanced AI features and powerful performance. It is powered by the Google Tensor processor, providing smooth multitasking, fast app performance, and intelligent AI capabilities. The device features a high-quality OLED display, advanced dual-camera system, long-lasting battery, and the latest Android operating system. With excellent security features and regular software updates, Pixel 9 delivers a premium smartphone experience.\"}', '2026-07-05 11:00:48', '2026-07-20 18:42:04'),
(77, 1, 'Hp Victus 15', 'hp-victus-15-6a4a86b82e0f5', NULL, 63356.00, 1, 20, 'High quality Hp Victus 15 with official warranty.', '{\"Description\":\"HP Victus 15 is a versatile gaming laptop designed for gaming, studies, and professional tasks. It features Intel Core or AMD Ryzen processors, NVIDIA GeForce RTX graphics, DDR5 RAM, and fast SSD storage. The Full HD display provides clear visuals, while the advanced cooling system ensures stable performance. It comes with Windows 11 and reliable HP warranty support.\"}', '2026-07-05 11:00:48', '2026-07-20 18:45:56'),
(78, 5, 'Hyperx Cloud Stinger', 'hyperx-cloud-stinger-6a4a86b82ff32', NULL, 158239.00, 1, 20, 'High quality Hyperx Cloud Stinger with official warranty.', '{\"Description\":\"HyperX Cloud Stinger is a lightweight gaming headset designed for comfort and immersive audio performance. It features powerful 50mm drivers, noise-isolating ear cups, a flexible microphone, and comfortable memory foam cushions. The headset provides clear sound quality for gaming, communication, music, and entertainment.\"}', '2026-07-05 11:00:48', '2026-07-20 18:56:22'),
(79, 2, 'I5 12400f Rtx3060', 'i5-12400f-rtx3060-6a4a86b832329', NULL, 396337.00, 1, 16, 'High quality I5 12400f Rtx3060 with official warranty.', '{\"Brand\":\"NVIDIA \\/ ASUS \\/ MSI\",\"Type\":\"Desktop Graphics Card\",\"VRAM\":\"12GB GDDR6X\",\"CUDA Cores\":\"7680\",\"Boost Clock\":\"2610 MHz\",\"Interface\":\"PCI Express 4.0\",\"Recommended PSU\":\"750W\"}', '2026-07-05 11:00:48', '2026-07-20 22:34:53'),
(80, 2, 'I5 13400f Rtx4060', 'i5-13400f-rtx4060-6a4a86b833fc8', NULL, 47086.00, 1, 27, 'High quality I5 13400f Rtx4060 with official warranty.', '{\"Brand\":\"NVIDIA \\/ ASUS \\/ MSI\",\"Type\":\"Desktop Graphics Card\",\"VRAM\":\"12GB GDDR6X\",\"CUDA Cores\":\"7680\",\"Boost Clock\":\"2610 MHz\",\"Interface\":\"PCI Express 4.0\",\"Recommended PSU\":\"750W\"}', '2026-07-05 11:00:48', '2026-07-20 22:34:53'),
(81, 2, 'I7 14700f Rtx4070', 'i7-14700f-rtx4070-6a4a86b83626e', NULL, 298030.00, 1, 29, 'High quality I7 14700f Rtx4070 with official warranty.', '{\"Brand\":\"NVIDIA \\/ ASUS \\/ MSI\",\"Type\":\"Desktop Graphics Card\",\"VRAM\":\"12GB GDDR6X\",\"CUDA Cores\":\"7680\",\"Boost Clock\":\"2610 MHz\",\"Interface\":\"PCI Express 4.0\",\"Recommended PSU\":\"750W\"}', '2026-07-05 11:00:48', '2026-07-20 22:34:53'),
(82, 4, 'Intel Core I5 12400f', 'intel-core-i5-12400f-6a4a86b837ec9', NULL, 354501.00, 1, 20, 'High quality Intel Core I5 12400f with official warranty.', '{\"Brand\":\"NVIDIA \\/ ASUS \\/ MSI\",\"Type\":\"Desktop Graphics Card\",\"VRAM\":\"12GB GDDR6X\",\"CUDA Cores\":\"7680\",\"Boost Clock\":\"2610 MHz\",\"Interface\":\"PCI Express 4.0\",\"Recommended PSU\":\"750W\"}', '2026-07-05 11:00:48', '2026-07-15 13:52:57'),
(83, 4, 'Intel Core I7 14700f', 'intel-core-i7-14700f-6a4a86b83a1e5', NULL, 303436.00, 1, 45, 'High quality Intel Core I7 14700f with official warranty.', '{\"Brand\":\"NVIDIA \\/ ASUS \\/ MSI\",\"Type\":\"Desktop Graphics Card\",\"VRAM\":\"12GB GDDR6X\",\"CUDA Cores\":\"7680\",\"Boost Clock\":\"2610 MHz\",\"Interface\":\"PCI Express 4.0\",\"Recommended PSU\":\"750W\"}', '2026-07-05 11:00:48', '2026-07-15 13:52:57'),
(84, 3, 'Iphone 13', 'iphone-13-6a4a86b83be89', NULL, 334017.00, 1, 47, 'High quality Iphone 13 with official warranty.', '{\"Description\":\"iPhone 13 is a powerful smartphone featuring Apple\\u2019s A15 Bionic chip for fast and efficient performance. It comes with a Super Retina XDR OLED display, advanced dual-camera system, 5G connectivity, and excellent battery performance. The device supports iOS updates, Face ID security, and premium build quality with water resistance, making it suitable for everyday use, gaming, and professional tasks.\"}', '2026-07-05 11:00:48', '2026-07-20 19:53:02'),
(85, 3, 'Iphone 14', 'iphone-14-6a4a86b83e2ae', NULL, 157360.00, 1, 29, 'High quality Iphone 14 with official warranty.', '{\"Description\":\"iPhone 14 delivers powerful performance with the Apple A15 Bionic chip and advanced camera technology. It features a Super Retina XDR OLED display, improved low-light photography, 5G connectivity, and enhanced safety features. With iOS support, strong battery life, premium design, and reliable performance, it provides a smooth and secure user experience.\"}', '2026-07-05 11:00:48', '2026-07-20 19:57:17'),
(86, 3, 'Iphone 15', 'iphone-15-6a4a86b84015d', NULL, 170710.00, 1, 47, 'High quality Iphone 15 with official warranty.', '{\"Description\":\"iPhone 15 is a modern smartphone powered by the Apple A16 Bionic chip for high-speed performance. It features a Super Retina XDR OLED display, advanced 48MP camera system, USB-C connectivity, and improved battery efficiency. With iOS, Dynamic Island technology, 5G support, and premium aluminum design, it offers excellent performance for photography, gaming, and daily activities.\"}', '2026-07-05 11:00:48', '2026-07-20 19:58:58'),
(87, 3, 'Iphone 16', 'iphone-16-6a4a86b8426d7', NULL, 253188.00, 1, 15, 'High quality Iphone 16 with official warranty.', '{\"Description\":\"iPhone 16 is a next-generation smartphone featuring the powerful Apple A18 chip with advanced AI capabilities. It includes an advanced camera system, Super Retina XDR display, improved battery performance, and enhanced security features. With iOS, USB-C connectivity, 5G support, and premium design, it delivers powerful performance and a modern smartphone experience.\"}', '2026-07-05 11:00:48', '2026-07-20 20:03:07'),
(88, 1, 'Lenovo Legion 5', 'lenovo-legion-5-6a4a86b844483', NULL, 228778.00, 1, 43, 'High quality Lenovo Legion 5 with official warranty.', '{\"Description\":\"Lenovo Legion 5 is a premium gaming laptop offering powerful performance with AMD Ryzen or Intel Core processors and NVIDIA GeForce RTX graphics. It features high-speed DDR5 memory, PCIe SSD storage, and a high refresh rate display for smooth gaming. The advanced cooling system, durable design, RGB keyboard, and Windows 11 support make it suitable for gamers and creators.\"}', '2026-07-05 11:00:48', '2026-07-20 20:05:46'),
(89, 2, 'Lenovo Legion Tower', 'lenovo-legion-tower-6a4a86b846719', NULL, 25157.00, 1, 44, 'High quality Lenovo Legion Tower with official warranty.', '{\"Brand\":\"Custom Build TechZone\",\"Processor\":\"Intel Core i7 13700K\",\"Motherboard\":\"Z790 Gaming WiFi\",\"Graphics\":\"NVIDIA GeForce RTX 4080 16GB\",\"Memory\":\"32GB (16x2) DDR5 RGB 6000MHz\",\"Storage\":\"2TB NVMe M.2 SSD\",\"Power Supply\":\"850W 80+ Gold Fully Modular\",\"Case\":\"Premium ATX Mid Tower with ARGB\"}', '2026-07-05 11:00:48', '2026-07-20 20:08:55'),
(90, 1, 'Lenovo Loq 15', 'lenovo-loq-15-6a4a86b8488c8', NULL, 448466.00, 1, 29, 'High quality Lenovo Loq 15 with official warranty.', '{\"Description\":\"Lenovo LOQ 15 is a performance-focused gaming laptop equipped with powerful processors and NVIDIA GeForce RTX graphics. It offers fast DDR5 memory, NVMe SSD storage, and a Full HD high refresh rate display. The laptop provides efficient cooling, strong build quality, and Windows 11 support for gaming and productivity applications.\"}', '2026-07-05 11:00:48', '2026-07-20 20:29:44'),
(91, 5, 'Logitech C920 Webcam', 'logitech-c920-webcam-6a4a86b84ad3d', NULL, 157511.00, 1, 36, 'High quality Logitech C920 Webcam with official warranty.', '{\"Description\":\"Logitech C920 is a professional-quality webcam designed for video calls, streaming, and online meetings. It features Full HD 1080p video recording, automatic light correction, stereo audio, and autofocus technology. With reliable performance and wide compatibility, it is suitable for content creators, students, and professionals.\"}', '2026-07-05 11:00:48', '2026-07-20 20:36:00'),
(92, 5, 'Logitech G102 Mouse', 'logitech-g102-mouse-6a4a86b84cc67', NULL, 257610.00, 1, 34, 'High quality Logitech G102 Mouse with official warranty.', '{\"Description\":\"Logitech G102 is a reliable gaming mouse designed for accurate control and fast response. It features a high-precision optical sensor, customizable RGB lighting, programmable buttons, and lightweight design. The mouse provides excellent performance for gaming, productivity, and everyday computer use.\"}', '2026-07-05 11:00:48', '2026-07-20 20:39:32'),
(93, 5, 'Logitech G304 Mouse', 'logitech-g304-mouse-6a4a86b84f54b', NULL, 81744.00, 1, 36, 'High quality Logitech G304 Mouse with official warranty.', '{\"Description\":\"Logitech G304 is a wireless gaming mouse featuring Logitech LIGHTSPEED wireless technology for fast and stable connectivity. It includes a high-precision HERO optical sensor, long battery life, lightweight design, and programmable buttons. It is suitable for competitive gaming and professional users who need wireless performance.\"}', '2026-07-05 11:00:48', '2026-07-16 20:19:09'),
(94, 5, 'Logitech G435 Headset', 'logitech-g435-headset-6a4a86b851f29', NULL, 159209.00, 1, 46, 'High quality Logitech G435 Headset with official warranty.', '{\"Description\":\"Logitech G435 is a lightweight wireless gaming headset designed for comfort and portability. It features LIGHTSPEED wireless and Bluetooth connectivity, high-quality audio drivers, built-in microphones, and eco-friendly materials. The headset provides clear sound, low latency performance, and comfortable long-term usage.\"}', '2026-07-05 11:00:48', '2026-07-16 20:19:09'),
(95, 4, 'Msi B650 Motherboard', 'msi-b650-motherboard-6a4a86b8541e3', NULL, 221231.00, 1, 34, 'High quality Msi B650 Motherboard with official warranty.', '{\"Description\":\"MSI B650 Motherboard is designed for AMD Ryzen processors with advanced features and reliable performance. It supports DDR5 memory, PCIe Gen5\\/Gen4 technology, high-speed storage, and advanced connectivity options. It provides excellent stability and upgrade flexibility for gaming and professional PCs.\"}', '2026-07-05 11:00:48', '2026-07-20 20:41:39'),
(96, 1, 'Msi Cyborg 15', 'msi-cyborg-15-6a4a86b857082', NULL, 280265.00, 1, 47, 'High quality Msi Cyborg 15 with official warranty.', '{\"Description\":\"MSI Cyborg 15 is a stylish gaming laptop featuring Intel Core processors and NVIDIA GeForce RTX graphics. It includes DDR5 RAM, PCIe NVMe SSD storage, and a high refresh rate display for smooth performance. The lightweight design, efficient cooling system, RGB keyboard, and Windows 11 operating system make it a great choice for modern gamers.\"}', '2026-07-05 11:00:48', '2026-07-20 20:52:04'),
(97, 2, 'Msi Gaming Pc', 'msi-gaming-pc-6a4a86b859965', NULL, 186568.00, 1, 10, 'High quality Msi Gaming Pc with official warranty.', '{\"Description\":\"MSI Gaming PC delivers powerful performance for gaming, streaming, and creative applications. It is equipped with advanced Intel Core or AMD Ryzen processors, NVIDIA GeForce RTX graphics, high-speed DDR5 memory, and fast SSD storage. The optimized cooling system ensures stable performance during heavy usage. With premium components, RGB design, Windows 11 compatibility, and reliable support, it provides a complete gaming solution.\"}', '2026-07-05 11:00:48', '2026-07-20 21:08:50'),
(98, 1, 'Msi Katana Gf66', 'msi-katana-gf66-6a4a86b85c1f2', NULL, 331153.00, 1, 21, 'High quality Msi Katana Gf66 with official warranty.', '{\"Description\":\"MSI Katana GF66 is a powerful gaming laptop designed for high-performance gaming. It comes with Intel Core processors, NVIDIA GeForce RTX graphics, DDR4\\/DDR5 memory, and fast SSD storage. The high refresh rate display provides smooth gaming visuals, while the Cooler Boost technology helps maintain stable performance during heavy workloads.\"}', '2026-07-05 11:00:48', '2026-07-20 22:15:31'),
(99, 1, 'Msi Thin 15', 'msi-thin-15-6a4a86b85ead6', NULL, 315430.00, 1, 43, 'High quality Msi Thin 15 with official warranty.', '{\"Description\":\"MSI Thin 15 is a lightweight gaming laptop that combines portability with strong performance. It features Intel Core processors, NVIDIA GeForce RTX graphics, DDR5 RAM, and NVMe SSD storage. The Full HD display, advanced cooling system, Windows 11 support, and slim design make it suitable for gaming, studying, and professional tasks.\"}', '2026-07-05 11:00:48', '2026-07-20 22:17:22'),
(100, 3, 'Poco X7 Pro', 'poco-x7-pro-6a4a86b861087', NULL, 242283.00, 1, 13, 'High quality Poco X7 Pro with official warranty.', '{\"Description\":\"Poco X7 Pro is a high-performance smartphone designed for gaming and power users. It features a powerful MediaTek Dimensity processor, high-refresh-rate AMOLED display, advanced cooling technology, and a large battery with fast charging support. With a high-quality camera system and modern Android features, it provides excellent performance at a competitive price.\"}', '2026-07-05 11:00:48', '2026-07-20 22:20:42'),
(101, 5, 'Ps5 Dualsense Controller', 'ps5-dualsense-controller-6a4a86b863bc9', NULL, 224430.00, 1, 18, 'High quality Ps5 Dualsense Controller with official warranty.', '{\"Description\":\"PS5 DualSense Controller is an advanced gaming controller designed for PlayStation 5 users. It features adaptive triggers, haptic feedback, motion sensors, built-in microphone, and ergonomic design. The controller provides immersive gameplay experiences with precise control and realistic feedback.\"}', '2026-07-05 11:00:48', '2026-07-20 22:20:10'),
(102, 1, 'Razer Blade 16', 'razer-blade-16-6a4a86b865e80', NULL, 143259.00, 1, 23, 'High quality Razer Blade 16 with official warranty.', '{\"Description\":\"Razer Blade 16 is a premium gaming laptop built for professional gamers and creators. It features high-end Intel Core processors, NVIDIA GeForce RTX graphics, DDR5 memory, and ultra-fast SSD storage. The advanced display technology provides exceptional image quality, while the CNC aluminum design, advanced cooling, RGB keyboard, and Windows 11 deliver a premium user experience.\"}', '2026-07-05 11:00:48', '2026-07-20 22:22:01'),
(103, 5, 'Razer Deathadder Essential', 'razer-deathadder-essential-6a4a86b867f9b', NULL, 247700.00, 1, 17, 'High quality Razer Deathadder Essential with official warranty.', '{\"Description\":\"Razer DeathAdder Essential is a popular gaming mouse designed for precision and durability. It features a high-accuracy optical sensor, ergonomic design, five programmable buttons, and reliable mechanical switches. It provides smooth control and comfortable handling for gaming and daily computer tasks.\"}', '2026-07-05 11:00:48', '2026-07-20 22:13:33'),
(104, 5, 'Razer Kraken X', 'razer-kraken-x-6a4a86b86a549', NULL, 328315.00, 1, 32, 'High quality Razer Kraken X with official warranty.', '{\"Description\":\"Razer Kraken X is a lightweight gaming headset designed for immersive audio and comfortable gaming sessions. It features 7.1 surround sound support, 40mm drivers, noise-isolating ear cushions, and a flexible microphone. The headset delivers clear communication and enhanced gaming audio performance.\"}', '2026-07-05 11:00:48', '2026-07-20 22:12:17'),
(105, 3, 'Redmi Note 14', 'redmi-note-14-6a4a86b86c877', NULL, 93758.00, 1, 30, 'High quality Redmi Note 14 with official warranty.', '{\"Description\":\"Redmi Note 14 is a feature-rich smartphone offering strong performance and value. It includes a high-quality AMOLED display, efficient processor, advanced camera setup, and a large battery for long usage. With fast charging, modern connectivity options, and Xiaomi\\u2019s optimized software experience, it is suitable for entertainment, gaming, and daily tasks.\"}', '2026-07-05 11:00:48', '2026-07-20 22:10:45'),
(106, 5, 'Redragon K552 Keyboard', 'redragon-k552-keyboard-6a4a86b86ee06', NULL, 240912.00, 1, 25, 'High quality Redragon K552 Keyboard with official warranty.', '{\"Description\":\"Redragon K552 is a mechanical gaming keyboard designed for durability and responsive performance. It features mechanical switches, RGB backlighting, anti-ghosting keys, and a compact design. The keyboard provides accurate typing and gaming control with a strong metal construction.\"}', '2026-07-05 11:00:48', '2026-07-20 22:09:54'),
(107, 4, 'Rtx 3050', 'rtx-3050-6a4a86b873922', NULL, 321940.00, 1, 26, 'High quality Rtx 3050 with official warranty.', '{\"Description\":\"NVIDIA GeForce RTX 3050 is an entry-level gaming graphics card designed for smooth Full HD gaming and creative applications. It features NVIDIA Ampere architecture, dedicated ray tracing cores, AI-powered DLSS technology, and efficient performance. It provides excellent graphics quality for gaming, editing, and everyday GPU-based workloads.\"}', '2026-07-05 11:00:48', '2026-07-16 20:19:08'),
(108, 4, 'Rtx 4060', 'rtx-4060-6a4a86b876078', NULL, 30978.00, 1, 31, 'High quality Rtx 4060 with official warranty.', '{\"Description\":\"NVIDIA GeForce RTX 4060 is a powerful mid-range graphics card featuring advanced Ada Lovelace architecture. It supports ray tracing, DLSS 3 technology, and efficient power performance. With modern gaming features and excellent Full HD performance, it is suitable for gaming, streaming, and content creation.\"}', '2026-07-05 11:00:48', '2026-07-16 20:19:08'),
(109, 4, 'Rtx 4070', 'rtx-4070-6a4a86b878660', NULL, 438261.00, 1, 17, 'High quality Rtx 4070 with official warranty.', '{\"Description\":\"NVIDIA GeForce RTX 4070 is a high-performance graphics card designed for advanced gaming and professional workloads. It features Ada Lovelace architecture, ray tracing technology, DLSS 3 support, and high-speed memory performance. It delivers smooth gameplay, realistic visuals, and excellent performance for creative applications.\"}', '2026-07-05 11:00:48', '2026-07-16 20:19:08'),
(110, 4, 'Rtx 5070', 'rtx-5070-6a4a86b87ad79', NULL, 66179.00, 1, 25, 'High quality Rtx 5070 with official warranty.', '{\"Description\":\"NVIDIA GeForce RTX 5070 is a next-generation graphics card designed for high-performance gaming and AI-powered applications. It provides advanced graphics performance, improved efficiency, modern ray tracing capabilities, and enhanced AI features. It is suitable for high-resolution gaming, content creation, and professional workloads.\"}', '2026-07-05 11:00:48', '2026-07-20 22:08:14'),
(111, 2, 'Ryzen5 5600 Rtx3060 Pc', 'ryzen5-5600-rtx3060-pc-6a4a86b87d4f3', NULL, 94597.00, 1, 37, 'High quality Ryzen5 5600 Rtx3060 Pc with official warranty.', '{\"Description\":\"Ryzen 5 5600 RTX 3060 PC is a powerful gaming desktop featuring an AMD Ryzen 5 5600 processor and NVIDIA GeForce RTX 3060 graphics card. It delivers excellent gaming performance with smooth frame rates and high-quality visuals. The system includes high-speed DDR4\\/DDR5 RAM, fast NVMe SSD storage, and efficient cooling technology. It is suitable for gaming, streaming, programming, and everyday professional tasks.\"}', '2026-07-05 11:00:48', '2026-07-20 22:34:53'),
(112, 2, 'Ryzen5 5600 Rtx4060 Pc', 'ryzen5-5600-rtx4060-pc-6a4a86b87facc', NULL, 321658.00, 1, 40, 'High quality Ryzen5 5600 Rtx4060 Pc with official warranty.', '{\"Description\":\"Ryzen 5 5600 RTX 4060 PC provides outstanding gaming performance with the AMD Ryzen 5 5600 processor and NVIDIA GeForce RTX 4060 GPU. It supports advanced graphics features, AI-powered performance, and smooth gameplay. With fast RAM, PCIe NVMe SSD storage, and optimized cooling, this PC is ideal for modern gaming, content creation, and multitasking.\"}', '2026-07-05 11:00:48', '2026-07-20 22:34:53'),
(113, 2, 'Ryzen7 5700x Rtx4060', 'ryzen7-5700x-rtx4060-6a4a86b8841a3', NULL, 239829.00, 1, 13, 'High quality Ryzen7 5700x Rtx4060 with official warranty.', '{\"Description\":\"Ryzen 7 5700X RTX 4060 PC is built for high-performance gaming and productivity. It combines the powerful AMD Ryzen 7 5700X processor with NVIDIA GeForce RTX 4060 graphics for excellent speed and visual performance. The system includes high-speed memory, fast SSD storage, and efficient cooling solutions. It is suitable for gaming, video editing, software development, and demanding applications.\"}', '2026-07-05 11:00:48', '2026-07-20 22:34:53'),
(114, 2, 'Ryzen7 7700 Rtx4070', 'ryzen7-7700-rtx4070-6a4a86b88615b', NULL, 146886.00, 1, 38, 'High quality Ryzen7 7700 Rtx4070 with official warranty.', '{\"Description\":\"Ryzen 7 7700 RTX 4070 PC is a premium gaming system designed for high-end performance. It features an AMD Ryzen 7 7700 processor and NVIDIA GeForce RTX 4070 graphics card for advanced gaming and professional workloads. With DDR5 memory, PCIe Gen4 NVMe SSD storage, and powerful cooling, it delivers fast processing, realistic graphics, and smooth multitasking performance.\"}', '2026-07-05 11:00:48', '2026-07-20 22:34:53'),
(115, 4, 'Samsung 990 Pro 1tb', 'samsung-990-pro-1tb-6a4a86b889380', NULL, 153315.00, 1, 26, 'High quality Samsung 990 Pro 1tb with official warranty.', '{\"Description\":\"Samsung 990 Pro 1TB is a high-performance PCIe Gen4 NVMe SSD designed for fast storage performance. It provides extremely fast read and write speeds, quick system boot times, faster application loading, and improved overall responsiveness. It is suitable for gaming PCs, workstations, and professional users.\"}', '2026-07-05 11:00:48', '2026-07-20 21:54:34'),
(116, 3, 'Samsung Galaxy A16', 'samsung-galaxy-a16-6a4a86b88bacd', NULL, 213070.00, 1, 41, 'High quality Samsung Galaxy A16 with official warranty.', '{\"Description\":\"Samsung Galaxy A16 is an affordable smartphone designed for everyday performance and entertainment. It features a high-quality AMOLED display, efficient processor, multi-camera system, and long-lasting battery. With expandable storage support, modern Android features, and Samsung\\u2019s reliable build quality, it is suitable for daily use, browsing, and multimedia consumption.\"}', '2026-07-05 11:00:48', '2026-07-20 21:49:58'),
(117, 3, 'Samsung Galaxy A26', 'samsung-galaxy-a26-6a4a86b88dd84', NULL, 279895.00, 1, 18, 'High quality Samsung Galaxy A26 with official warranty.', '{\"Description\":\"Samsung Galaxy A26 is a mid-range smartphone offering excellent performance and features. It comes with a powerful processor, Super AMOLED display, advanced camera system, and a large battery for extended usage. With 5G connectivity, modern Android software, and Samsung\\u2019s security features, it provides a balanced smartphone experience.\"}', '2026-07-05 11:00:48', '2026-07-20 18:40:31'),
(118, 3, 'Samsung Galaxy A56', 'samsung-galaxy-a56-6a4a86b890b20', NULL, 36759.00, 1, 27, 'High quality Samsung Galaxy A56 with official warranty.', '{\"Description\":\"Samsung Galaxy A56 is a premium mid-range smartphone designed for performance and style. It features a powerful processor, Super AMOLED display, advanced AI-powered camera system, and large battery capacity. With 5G connectivity, fast charging support, Samsung Knox security, and modern design, it is suitable for gaming, photography, and everyday productivity.\"}', '2026-07-05 11:00:48', '2026-07-20 18:38:40'),
(119, 3, 'Samsung Galaxy S25 Ultra', 'samsung-galaxy-s25-ultra-6a4a86b89336a', NULL, 420468.00, 1, 15, 'High quality Samsung Galaxy S25 Ultra with official warranty.', '{\"Description\":\"Samsung Galaxy S25 Ultra is a flagship smartphone built for premium performance and professional users. It features a powerful Snapdragon processor, advanced AI technology, Dynamic AMOLED display, and a professional-grade camera system with high-resolution photography capabilities. With S Pen support, large battery capacity, 5G connectivity, and premium titanium design, it delivers an outstanding mobile experience.\"}', '2026-07-05 11:00:48', '2026-07-20 18:32:54'),
(121, 5, 'Xbox Controller', 'xbox-controller-6a4a86b897ef2', NULL, 197009.00, 1, 47, 'High quality Xbox Controller with official warranty.', '{\"Description\":\"Xbox Controller is a versatile gaming controller designed for Xbox consoles and PC gaming. It features ergonomic grips, responsive buttons, precise analog sticks, wireless connectivity, and improved comfort. It provides smooth control for gaming, cloud gaming, and PC applications.\"}', '2026-07-05 11:00:48', '2026-07-16 20:19:10'),
(122, 3, 'OPPO Reno15 5G', 'oppo-reno15-5g-6a4fd7a685771', NULL, 225000.00, 1, 12, 'The OPPO Reno15 5G is a premium smartphone designed for users who want a balance of style, performance, and advanced photography features. It features a sleek and modern design with a vibrant AMOLED display that delivers sharp visuals and smooth scrolling. Powered by a high-performance processor and equipped with 5G connectivity, the device ensures fast multitasking, gaming, and seamless internet browsing. Its AI-enhanced camera system captures high-quality photos and videos in various lighting conditions, while the large battery and fast-charging technology provide reliable all-day performance. Running on the latest ColorOS, the Reno15 5G offers an intuitive user experience with enhanced security, customization options, and productivity features.', '{\"Description\":\"OPPO Reno15 5G is a stylish smartphone designed with powerful performance and advanced photography features. It includes a high-resolution AMOLED display, efficient 5G processor, AI-powered camera system, and fast charging technology. With a premium design, smooth software experience, and long-lasting battery, it is ideal for users who need performance and style.\"}', '2026-07-09 11:47:26', '2026-07-20 18:28:29');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_main` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `is_main`, `created_at`, `updated_at`) VALUES
(1, 62, 'products/6a4a86b80bcab_16gb-ddr5-ram.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(2, 63, 'products/6a4a86b80e233_32gb-ddr5-ram.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(3, 64, 'products/6a4a86b8113aa_acer-nitro-v15.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(4, 65, 'products/6a4a86b813949_acer-predator-helios.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(6, 67, 'products/6a4a86b817de3_alienware-aurora.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(7, 68, 'products/6a4a86b81a99c_amd-ryzen-5-5600.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(8, 69, 'products/6a4a86b81ccc9_amd-ryzen-7-7700.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(9, 70, 'products/6a4a86b81eead_asus-rog-gaming-pc.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(10, 71, 'products/6a4a86b821ad0_asus-rog-strix-g16.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(11, 72, 'products/6a4a86b823af7_asus-tuf-a15.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(13, 74, 'products/6a4a86b828500_fantech-mk853-keyboard.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(14, 75, 'products/6a4a86b82a9a5_fantech-mouse-pad.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(15, 76, 'products/6a4a86b82c741_google-pixel-9.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(16, 77, 'products/6a4a86b82ec33_hp-victus-15.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(17, 78, 'products/6a4a86b830908_hyperx-cloud-stinger.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(18, 79, 'products/6a4a86b832d4f_i5-12400f-rtx3060.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(19, 80, 'products/6a4a86b83498e_i5-13400f-rtx4060.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(20, 81, 'products/6a4a86b836c79_i7-14700f-rtx4070.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(21, 82, 'products/6a4a86b838951_intel-core-i5-12400f.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(22, 83, 'products/6a4a86b83abdd_intel-core-i7-14700f.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(23, 84, 'products/6a4a86b83c83a_iphone-13.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(24, 85, 'products/6a4a86b83ed38_iphone-14.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(25, 86, 'products/6a4a86b840d5b_iphone-15.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(26, 87, 'products/6a4a86b8431f8_iphone-16.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(27, 88, 'products/6a4a86b844e4f_lenovo-legion-5.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(28, 89, 'products/6a4a86b84739f_lenovo-legion-tower.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(29, 90, 'products/6a4a86b8495cc_lenovo-loq-15.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(30, 91, 'products/6a4a86b84b85c_logitech-c920-webcam.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(31, 92, 'products/6a4a86b84de08_logitech-g102-mouse.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(32, 93, 'products/6a4a86b850348_logitech-g304-mouse.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(33, 94, 'products/6a4a86b852c5f_logitech-g435-headset.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(34, 95, 'products/6a4a86b85526b_msi-b650-motherboard.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(35, 96, 'products/6a4a86b857efa_msi-cyborg-15.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(36, 97, 'products/6a4a86b85ac84_msi-gaming-pc.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(37, 98, 'products/6a4a86b85cdd6_msi-katana-gf66.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(38, 99, 'products/6a4a86b85f689_msi-thin-15.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(39, 100, 'products/6a4a86b86232a_poco-x7-pro.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(40, 101, 'products/6a4a86b8647d0_ps5-dualsense-controller.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(41, 102, 'products/6a4a86b866b53_razer-blade-16.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(42, 103, 'products/6a4a86b868ba0_razer-deathadder-essential.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(43, 104, 'products/6a4a86b86b12c_razer-kraken-x.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(44, 105, 'products/6a4a86b86d431_redmi-note-14.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(45, 106, 'products/6a4a86b86f921_redragon-k552-keyboard.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(46, 107, 'products/6a4a86b874849_rtx-3050.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(47, 108, 'products/6a4a86b8770a1_rtx-4060.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(48, 109, 'products/6a4a86b879214_rtx-4070.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(49, 110, 'products/6a4a86b87ba9b_rtx-5070.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(50, 111, 'products/6a4a86b87e2c5_ryzen5-5600-rtx3060-pc.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(51, 112, 'products/6a4a86b8805f7_ryzen5-5600-rtx4060-pc.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(52, 113, 'products/6a4a86b884cdc_ryzen7-5700x-rtx4060.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(53, 114, 'products/6a4a86b887f96_ryzen7-7700-rtx4070.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(54, 115, 'products/6a4a86b889fca_samsung-990-pro-1tb.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(55, 116, 'products/6a4a86b88c6c7_samsung-galaxy-a16.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(56, 117, 'products/6a4a86b88ee8d_samsung-galaxy-a26.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(57, 118, 'products/6a4a86b8916cf_samsung-galaxy-a56.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(58, 119, 'products/6a4a86b894095_samsung-galaxy-s25-ultra.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(60, 121, 'products/6a4a86b898ac1_xbox-controller.jpg', 1, '2026-07-05 11:00:48', '2026-07-05 11:00:48'),
(61, 122, 'products/Cva1cQXxMmqNY60dA4Zrmxmlu5uiFTIVAhizTZcY.jpg', 1, '2026-07-09 11:47:26', '2026-07-09 11:47:26'),
(62, 64, 'products/WXVVHPUxznV94yxz1RCRvgWg8Se4ZeW9Gd6le0b4.jpg', 0, '2026-07-20 10:40:00', '2026-07-20 10:40:00'),
(63, 64, 'products/Hp0HiN1aJ7KVDERgz2RjjbwFCAXHQJV9u0hLEf1K.jpg', 0, '2026-07-20 10:40:00', '2026-07-20 10:40:00'),
(64, 64, 'products/7z89PFuRX1EIKVGBo2QBCXOD1mNG8zfhmWRpmVnc.jpg', 0, '2026-07-20 10:40:00', '2026-07-20 10:40:00'),
(65, 62, 'products/K1m2RLDGVfaAo2w1z7YXMUvpNcd683C2keygThoI.jpg', 0, '2026-07-20 10:45:18', '2026-07-20 10:45:18'),
(66, 62, 'products/FrJwG8H9IF3DE4SbKfgMPW6Hv9N0DinfNg7IkmTH.jpg', 0, '2026-07-20 10:45:18', '2026-07-20 10:45:18'),
(67, 62, 'products/xeOPiQUL6oDDUmnrSOo88FrLFPAOcBBRlYoFlXQ7.jpg', 0, '2026-07-20 10:45:18', '2026-07-20 10:45:18'),
(68, 63, 'products/8oWU3ZFt5NpcIgaQItcWvOZFgpieG95geqS0fAdh.jpg', 0, '2026-07-20 10:47:47', '2026-07-20 10:47:47'),
(69, 63, 'products/FIPzaykoZOHYa58CkgJKerxH9v2Une3FtoYVbR70.jpg', 0, '2026-07-20 10:47:47', '2026-07-20 10:47:47'),
(70, 63, 'products/EzveSK4wenl6FFpjYOEkstjx3bKL3ucoOyb2croY.jpg', 0, '2026-07-20 10:47:47', '2026-07-20 10:47:47'),
(74, 65, 'products/IMLRiGUn66AEMsWRwFjHZDBlAkEdUWr9dC0n0VsE.jpg', 0, '2026-07-20 17:40:27', '2026-07-20 17:40:27'),
(75, 65, 'products/qg1DRrQgi1u361GcPHFi9lj07LxMU6DnpcRudrtc.jpg', 0, '2026-07-20 17:40:27', '2026-07-20 17:40:27'),
(76, 65, 'products/T0BfWwjalvcCStY0FFvOyp53XXqChqWRaqGOEnCa.jpg', 0, '2026-07-20 17:40:27', '2026-07-20 17:40:27'),
(77, 67, 'products/hqCDCr50pVrMbiLVQ7LNPsjpaQiahlQ09eAEwqjS.jpg', 0, '2026-07-20 17:46:09', '2026-07-20 17:46:09'),
(78, 67, 'products/JbH3FR1IucTs24dC5CGL0vcS3dFm8elrfg1fv5dm.jpg', 0, '2026-07-20 17:46:09', '2026-07-20 17:46:09'),
(79, 67, 'products/glFKOLU1sHRKBXkSr2hLI54geizRICZHFdD6MjWn.jpg', 0, '2026-07-20 17:46:09', '2026-07-20 17:46:09'),
(80, 68, 'products/5XSJdW4t7BemujZpGn33GJyvqAhlCuvK1l7O5I81.jpg', 0, '2026-07-20 17:49:19', '2026-07-20 17:49:19'),
(81, 68, 'products/SQbcLWfTHOWRsWPjz7jH6Xdsnbm01DjMSZ2LMDYO.jpg', 0, '2026-07-20 17:49:19', '2026-07-20 17:49:19'),
(82, 68, 'products/IpmpS3iCd4h2w0Vh8mYzil9ffLJ1Q7bUQ7DKcSbE.jpg', 0, '2026-07-20 17:49:19', '2026-07-20 17:49:19'),
(86, 70, 'products/fXhHG5c4paJcDS9xTUlEGyj6PdFTuzAFApHEhOoi.jpg', 0, '2026-07-20 17:57:49', '2026-07-20 17:57:49'),
(87, 70, 'products/S4MVQAofUPQRcyVHDxOf2ZWz6wkvlUMB1m8nMIWC.jpg', 0, '2026-07-20 17:57:49', '2026-07-20 17:57:49'),
(88, 70, 'products/mnRWwnMddKg4kxUDIXoLOPyDExt62SR9RZeRZV9z.jpg', 0, '2026-07-20 17:57:49', '2026-07-20 17:57:49'),
(89, 71, 'products/4EPOlJsV9ErOFNhHtZgsaNJfRJI8smbpoRQc9Wdm.jpg', 0, '2026-07-20 18:00:28', '2026-07-20 18:00:28'),
(90, 71, 'products/rRDTWqUqEfHfiTduqglNWKwnNtQJGLzWPFwvhHje.jpg', 0, '2026-07-20 18:00:28', '2026-07-20 18:00:28'),
(91, 71, 'products/Od865582drA2Rn8pSC0UEym0cV5zdPINfLz0bsOn.jpg', 0, '2026-07-20 18:00:28', '2026-07-20 18:00:28'),
(93, 72, 'products/KPxwd4jK7hk67q4G064rJMqGais1b6FawXUoGtSa.jpg', 0, '2026-07-20 18:03:02', '2026-07-20 18:03:02'),
(94, 72, 'products/F85QjaUUjYhBP6kiDobxuGdStYBwczZJ7321qyBE.jpg', 0, '2026-07-20 18:03:02', '2026-07-20 18:03:02'),
(96, 74, 'products/30GEEVWXX5wioX969nj1vdT4ukUxxj2jJbcUgdfe.jpg', 0, '2026-07-20 18:12:05', '2026-07-20 18:12:05'),
(97, 74, 'products/YfwJ0t2ms5A2aPArPWRTZagU36mtqKqUZqczf4UR.jpg', 0, '2026-07-20 18:12:05', '2026-07-20 18:12:05'),
(98, 74, 'products/guwuPCEdxdIqJ7iYoc4CVw4MWu4sdfCqfLkBBqEv.jpg', 0, '2026-07-20 18:12:05', '2026-07-20 18:12:05'),
(99, 75, 'products/QHvAKPvcoyU9OuXQCgpSE5Yenyb5qKoc89Angz6X.jpg', 0, '2026-07-20 18:14:44', '2026-07-20 18:14:44'),
(100, 75, 'products/trAYUOyEkrmzTWvf5pvz7WJZdLO6vmwjazgOJFjq.jpg', 0, '2026-07-20 18:14:44', '2026-07-20 18:14:44'),
(101, 122, 'products/bC5oimlovoi0DvjhiMZnNfOBwKmq8kkXJKRv1VKh.jpg', 0, '2026-07-20 18:28:13', '2026-07-20 18:28:13'),
(102, 122, 'products/NOOz3lPt1qzBM35LhHRL1zq05U1X1KrgFTibkGNY.jpg', 0, '2026-07-20 18:28:29', '2026-07-20 18:28:29'),
(105, 119, 'products/y5RSNhjrak23eFovkBvRGzPEOvKhGnGgLfwTumcQ.jpg', 0, '2026-07-20 18:32:54', '2026-07-20 18:32:54'),
(106, 119, 'products/PgzJQ4u8PA26GRzxJLWxEIiNpZNn68Fu0XZhMlXL.jpg', 0, '2026-07-20 18:32:54', '2026-07-20 18:32:54'),
(107, 118, 'products/7Bo2lDA3fjSGukrkUx8vH76IRbBAIslNVl74mV3o.jpg', 0, '2026-07-20 18:38:40', '2026-07-20 18:38:40'),
(108, 118, 'products/4opRYsDlom7rkuHkX9P02thCI0zoFgHJu4fRydJy.jpg', 0, '2026-07-20 18:38:40', '2026-07-20 18:38:40'),
(109, 117, 'products/hyp33qUH0ysW9iYDzMCWnznfleLfzeH53XTkdD73.jpg', 0, '2026-07-20 18:40:31', '2026-07-20 18:40:31'),
(110, 76, 'products/55NXd7KjPzAFEtIap0MMP4ZDMXCCO19X5x2Dc71w.jpg', 0, '2026-07-20 18:42:04', '2026-07-20 18:42:04'),
(111, 75, 'products/cVfnZpNZCSDYkatwubZEwf5wf5c89iVxX52DQpPA.jpg', 0, '2026-07-20 18:42:32', '2026-07-20 18:42:32'),
(112, 77, 'products/OmML4sL1HY1Tf6Awq4wuDVmkUvdiThbJSYknnTvw.jpg', 0, '2026-07-20 18:45:56', '2026-07-20 18:45:56'),
(113, 77, 'products/toCSlESYAUEM5Sjz9mgt2XSz6eVJ0kR3Lwl9qbqQ.jpg', 0, '2026-07-20 18:45:56', '2026-07-20 18:45:56'),
(114, 78, 'products/MpAM9HDowZ5Q7hnAGg9CEjfKIYbGAbnz76tXmd2J.jpg', 0, '2026-07-20 18:56:22', '2026-07-20 18:56:22'),
(115, 78, 'products/aj7cyeNv6WfMGnNp7lQpIbFIaVLhOOKqB83kGEsj.jpg', 0, '2026-07-20 18:56:22', '2026-07-20 18:56:22'),
(116, 78, 'products/hUPU7R0vuqvMJ490xyW5y6TvPKP34rsTMx0VOsmn.jpg', 0, '2026-07-20 18:56:22', '2026-07-20 18:56:22'),
(117, 79, 'products/8CENHZhhpzcPl7XL6owZwrJ0hVrfgjI3rjPDxzlC.jpg', 0, '2026-07-20 18:58:32', '2026-07-20 18:58:32'),
(118, 80, 'products/4vKt6dnTBDAJd0U2D0IVCepp2A9QorcCqHRjA2Tu.jpg', 0, '2026-07-20 19:00:18', '2026-07-20 19:00:18'),
(119, 81, 'products/sDDx6gBpJGNpsOfS09g5PGMIjytdStQffYCyMhmm.jpg', 0, '2026-07-20 19:03:59', '2026-07-20 19:03:59'),
(120, 84, 'products/OlFYgMxG0kTXUNmmUJGE16FaF7VD92SI0Wu8OnhS.jpg', 0, '2026-07-20 19:53:02', '2026-07-20 19:53:02'),
(121, 84, 'products/Bj0lO9cM4F382X0UOXIxTh5jHBqPgVwKWZSplNZ0.png', 0, '2026-07-20 19:53:02', '2026-07-20 19:53:02'),
(122, 85, 'products/DIb08SGpA1qwqMcyLX0IKoP3wgi8SJ6Ut9fLfZBL.jpg', 0, '2026-07-20 19:57:17', '2026-07-20 19:57:17'),
(123, 85, 'products/E2eyqSrKwgbYANnQYwg6Pe1UtKKjPtLj5WCAfmjn.jpg', 0, '2026-07-20 19:57:17', '2026-07-20 19:57:17'),
(124, 86, 'products/zbdHXknG84Vd0LNxxjSup3W07QPyoCTRkt1hU6tG.jpg', 0, '2026-07-20 19:58:58', '2026-07-20 19:58:58'),
(125, 86, 'products/nUnwaGnuemM9VmIbTSu4W4GsU5EIjMT7sO2yFYFX.jpg', 0, '2026-07-20 19:58:58', '2026-07-20 19:58:58'),
(126, 87, 'products/VLP94ZCCGvqQVpY9wyJXwvsDDWA9YrVcjYfEKXTy.jpg', 0, '2026-07-20 20:03:07', '2026-07-20 20:03:07'),
(127, 87, 'products/rUTxIUsYiE8wP5q6kCnJYnMDZ4ed1iKGivt3TcjA.jpg', 0, '2026-07-20 20:03:07', '2026-07-20 20:03:07'),
(128, 88, 'products/1YOVBZkdu9dfWlbmQAtEAF2Te8YpzImNvxGEeiew.jpg', 0, '2026-07-20 20:05:46', '2026-07-20 20:05:46'),
(129, 89, 'products/N7L9E0kk6QRgwWjEWMvQS99XguN1kt5f5OUb2aJG.jpg', 0, '2026-07-20 20:08:55', '2026-07-20 20:08:55'),
(130, 89, 'products/b2ncimkbKUG7zd47MLTznYw2soGYrhS1lPXmwJ3P.jpg', 0, '2026-07-20 20:08:55', '2026-07-20 20:08:55'),
(131, 89, 'products/kiVVnGL9KH8eDYBhp66Fe4jSH8bIvDbVro7FmBrs.jpg', 0, '2026-07-20 20:08:55', '2026-07-20 20:08:55'),
(132, 90, 'products/QCuAq7UAkvPHJeh1cFNIw90cjw5jgAt6Ac30WVxU.jpg', 0, '2026-07-20 20:29:44', '2026-07-20 20:29:44'),
(133, 90, 'products/SJRD24c60SjjeHhMPH4SretBm1ZY0r5XBtBUb7Ub.jpg', 0, '2026-07-20 20:29:44', '2026-07-20 20:29:44'),
(134, 91, 'products/U2o44F7V4IG3N6UxKOz8zMwwwjyJDFkfQq2z7U9b.webp', 0, '2026-07-20 20:36:00', '2026-07-20 20:36:00'),
(135, 92, 'products/ZKNmEFZuU1BLLLbhRRtVugcPlQ5aZaMRJEoOebSw.png', 0, '2026-07-20 20:39:32', '2026-07-20 20:39:32'),
(136, 95, 'products/KoYSX56uf7L84Hpdr5VEgPfT8aVAgqkihB3kg16U.jpg', 0, '2026-07-20 20:41:39', '2026-07-20 20:41:39'),
(137, 96, 'products/cWOyotTUKj6gDiu07eC9zo6CxyfpTghVo6hBk0SE.jpg', 0, '2026-07-20 20:52:04', '2026-07-20 20:52:04'),
(138, 96, 'products/Rjc9PZlBtWctumCIxXhh7uh5MtHNswVPyQv1I3bX.jpg', 0, '2026-07-20 20:52:04', '2026-07-20 20:52:04'),
(139, 97, 'products/bhoeshGhfexwu1nz94TMvgE7UKwu4jjrfxpXzjMj.jpg', 0, '2026-07-20 21:08:51', '2026-07-20 21:08:51'),
(140, 97, 'products/gsB3jJqrPmZKZfJLLhnZQzi7bzk25blXRKMmkENm.jpg', 0, '2026-07-20 21:08:51', '2026-07-20 21:08:51'),
(141, 97, 'products/NmpbiWtZGnjklFx1u3gKI06PoUwJz6YUUjCS8fw1.jpg', 0, '2026-07-20 21:08:51', '2026-07-20 21:08:51'),
(143, 116, 'products/puWP5jSgmUuo3QPo7m8lb02QG7DU1danIJaYlmWL.jpg', 0, '2026-07-20 21:49:58', '2026-07-20 21:49:58'),
(144, 116, 'products/Qrd1zG6pdp4DHILfTuMcs1U4g8XYERGMUJ4yRJLY.png', 0, '2026-07-20 21:49:58', '2026-07-20 21:49:58'),
(145, 115, 'products/Q3MFP4fnFTbYl1keMJWh8n9uh36ifC8NifY2K0fN.webp', 0, '2026-07-20 21:54:34', '2026-07-20 21:54:34'),
(146, 114, 'products/EeC3OWAxYrU5Aw6O7bRiODEWsvduZfYm2rCx2T0J.jpg', 0, '2026-07-20 21:56:54', '2026-07-20 21:56:54'),
(147, 114, 'products/68aWvGMZHft0DJxvBgDm9Xg2l48rYn1vTvKmUbCU.png', 0, '2026-07-20 21:56:54', '2026-07-20 21:56:54'),
(148, 114, 'products/rmbPSJdHZhs3kbcjQtMrhg7EKOck2WVEaeKAqUkW.jpg', 0, '2026-07-20 21:56:54', '2026-07-20 21:56:54'),
(149, 113, 'products/D2UgByZ9zsAhFBqPakNIt5JIjjWnkhLuwj7llYoV.jpg', 0, '2026-07-20 21:58:14', '2026-07-20 21:58:14'),
(150, 113, 'products/KSm6ECTiI3RCkXbRzIVjzFvzeGArTG6wOoAmVAeY.jpg', 0, '2026-07-20 21:58:42', '2026-07-20 21:58:42'),
(151, 112, 'products/nhnzTIO9vPI5B6g7JwRcdFOtmWk3Gaq5UyHSGVoF.jpg', 0, '2026-07-20 22:00:02', '2026-07-20 22:00:02'),
(152, 112, 'products/4xmDJhcPGKVrb4cqtuqbz1qVtL8tXqKjQHMZfHua.jpg', 0, '2026-07-20 22:00:02', '2026-07-20 22:00:02'),
(153, 111, 'products/QpO2UrUqSEQhh5idD58FzIjEqhau4CQnoQmlPiu1.jpg', 0, '2026-07-20 22:05:11', '2026-07-20 22:05:11'),
(154, 111, 'products/Fyxso3Q3tInKDQ6I9qP28Nfge4tjOGigBEsa3Ibd.jpg', 0, '2026-07-20 22:05:11', '2026-07-20 22:05:11'),
(155, 110, 'products/WN7HBJmyU8yyx4CE7DPRG33hh40FobwdyH1btYdK.jpg', 0, '2026-07-20 22:08:14', '2026-07-20 22:08:14'),
(156, 106, 'products/QLLMZKIKXC5TeMF0fL7bzMzoFKDD3kGVBoH7wy1w.jpg', 0, '2026-07-20 22:09:54', '2026-07-20 22:09:54'),
(157, 105, 'products/v1ven2Vl3hgH92f6y3re0CFHPTFh0CQG5vu0OiPw.jpg', 0, '2026-07-20 22:10:46', '2026-07-20 22:10:46'),
(158, 104, 'products/zOaPCud0pQekZZySsnL54QA8GQZiWmGHyE5pUsxC.jpg', 0, '2026-07-20 22:12:17', '2026-07-20 22:12:17'),
(159, 104, 'products/8yaSl380xfWTcYlV5bsFGhtW1gS3PRM5S08IyPeT.jpg', 0, '2026-07-20 22:12:17', '2026-07-20 22:12:17'),
(160, 103, 'products/mddd5v0YLHX9h6N4Z8CMXfEZthRoLgSnrKYFUCiU.jpg', 0, '2026-07-20 22:13:33', '2026-07-20 22:13:33'),
(161, 98, 'products/9KzlmSBnAwkAlCq0VF70nO5FOZAr125mjht1jiUM.jpg', 0, '2026-07-20 22:14:50', '2026-07-20 22:14:50'),
(162, 98, 'products/j1dadvUZWY2Jrx29sL15QJrELoHMzImpiWfQaEvH.jpg', 0, '2026-07-20 22:15:31', '2026-07-20 22:15:31'),
(163, 99, 'products/CsqDgqvsrw5tqMTzmDr37TlXYaPIbVHGbqmoRFA0.jpg', 0, '2026-07-20 22:17:22', '2026-07-20 22:17:22'),
(164, 100, 'products/vX00aR3u5IJz7S9aJFp5KE9HZFqcd1nMXNM7ir1Q.jpg', 0, '2026-07-20 22:18:18', '2026-07-20 22:18:18'),
(165, 101, 'products/1f5VjcLd4hj64821TLXgRt9CTZESvrvT15btEjsV.jpg', 0, '2026-07-20 22:20:10', '2026-07-20 22:20:10'),
(166, 100, 'products/Ga4neP9f1M0P8lZjaWKBI1t82M2nxOAXyeKIvUBM.jpg', 0, '2026-07-20 22:20:42', '2026-07-20 22:20:42'),
(167, 102, 'products/0izmRg0Fllr03CeBSyLVrKMJ7LaXKf6s08em9LJw.jpg', 0, '2026-07-20 22:22:01', '2026-07-20 22:22:01');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 2, 86, 5, '\"I purchased a smartphone from this online store and I am very happy with my experience. The ordering process was simple and convenient. The phone arrived on time, safely packaged, and the product quality is excellent. The device works perfectly and matches the description on the website. Customer support was helpful and responsive. I highly recommend this online store for buying smartphones.\"', '2026-07-19 05:08:24', '2026-07-19 05:08:24'),
(2, 4, 72, 4, '\"I purchased a laptop from this online store and I am very satisfied with my purchase. The ordering process was easy, and the delivery was fast and secure. The laptop arrived in perfect condition with proper packaging. The performance, build quality, and battery life are excellent. The product matched the description provided on the website. Customer service was friendly and helpful. I highly recommend this online store for purchasing laptops.\"', '2026-07-19 05:32:37', '2026-07-19 05:32:37');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('fVldbARgSh9atKMLxO1nFtUYZyNgbl0iyoFa5i68', 12, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoianpwRVFNcXRQeGx0NXY3dFFIbThRSUx6M3JKTWttZFJlbGJ4YzA3SSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9vcmRlci8xMC9pbnZvaWNlIjtzOjU6InJvdXRlIjtzOjEzOiJvcmRlci5pbnZvaWNlIjt9czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjEyO30=', 1784801179);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'customer',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Venura Sankalpa Thilakarathna', 'venurasankalapa5053@gmail.com', '0718877033', '559/c,Kuda Nelumkulama,Galkulama,Anuradhpura', 'customer', NULL, '$2y$12$vM1WyCpGUUWI.WTWwIdede0clN2quXZlpZzIvjEZ.0iPIe2OMME4i', NULL, '2026-07-19 04:08:25', '2026-07-19 04:08:25'),
(2, 'Nadun kumara', 'nadun@gmail.com', '0715698745', 'No. 128/A, Main Street, Kurunegala', 'customer', NULL, '$2y$12$Cc7j737.Dfxn0QyMZRKJ0Oe0Nr9GThjG8QU7WgdMjSblUlGgrbnIO', NULL, '2026-07-19 04:57:32', '2026-07-19 04:57:32'),
(3, 'Gihan kumara', 'gihan@gmail.com', '0724569874', 'No. 67/C, Station Road, Matara', 'customer', NULL, '$2y$12$uutcSJzn/hAc.SVoqNmPuuoe/THFO3KxzrYAM2fuRrOjCMAqTrTT6', NULL, '2026-07-19 05:23:20', '2026-07-19 05:23:20'),
(4, 'sunil perera', 'sunil@gmail.com', '0756987549', 'No. 91/A, New Town Road, Badulla', 'customer', NULL, '$2y$12$nW1COhtuemSHgGA/B3ymUurdKGDcSN.wkMZGjm8ZupXtb5FHdicEG', NULL, '2026-07-19 05:31:24', '2026-07-19 05:31:24'),
(5, 'vihaga kumara', 'vihaga@gmail.com', '0725469875', 'No. 23/D, Lake View Road, Galle', 'admin', NULL, '$2y$12$ac1//nco/StFn95Ylalst.xPnacrd0YZXrRTk0F73S271siE83/8G', NULL, '2026-07-20 10:29:07', '2026-07-20 10:36:29'),
(6, 'dimuthu kumara', 'dimuthu@gmail.com', '0754869875', 'No. 112/A, Beach Road, Negombo', 'customer', NULL, '$2y$12$AvhNQVrRJOohFxyMkSBwAu2dvspRP1CBcXt9/X4BrsVhSQKj54HxG', NULL, '2026-07-20 22:39:24', '2026-07-20 22:39:24'),
(7, 'buddika kumara', 'buddi@gmail.com', '0725487658', 'A/545,deweni patumaga,kurunegala', 'customer', NULL, '$2y$12$3DwiDzmzuAhY.okTt7OdC.IATGGFqQeMaw/ABO4MaBeEgFJHZAoV2', NULL, '2026-07-22 07:59:52', '2026-07-22 07:59:52'),
(8, 'nadun kumara', 'nadun@gmai.com', '0745896587', 'A/second ane,vijaya mawtha,Rthnapura', 'customer', NULL, '$2y$12$jV9BuKxmlonoOpsbjcoSveJ0QjPNC4F.dQ0IKS9yCHcyYrE1aTk3G', NULL, '2026-07-22 19:33:34', '2026-07-22 19:33:34'),
(9, 'kumari hansikaka', 'kumari@gmail.com', '0745698756', 'B/thrd ane,ruwanwea,kurunegala', 'customer', NULL, '$2y$12$4A.6vhBg2/SMJrw4AEIb3uBOz6uWHzke6FpCMMM8JRA1lVzUT5FGS', NULL, '2026-07-22 19:59:55', '2026-07-22 19:59:55'),
(10, 'gamunu kumara', 'gamunu@gmail.com', '0714569875', 'A/ 456,paliya para ,ratmalana', 'customer', NULL, '$2y$12$axpSxgd2orQ9mHa9C0WJFek8S4w2BWAmeZvWydqLLkE4PAJAfVIZ.', NULL, '2026-07-22 23:06:51', '2026-07-22 23:06:51'),
(11, 'nimal rathnayaka', 'nimal@gmail.com', '0745896587', '587/C , Jayamawayha,kurunegla', 'customer', NULL, '$2y$12$4JH7.FKnrjUpmD4I.YWGMeBzn6dWEX.pwY0gfaYIfsVrfs./lf.QG', NULL, '2026-07-23 00:23:29', '2026-07-23 00:23:29'),
(12, 'sadaru nipun', 'sadaru@gmail.com', '0714569875', 'A/555,KUDAneumkuama,galkulam', 'customer', NULL, '$2y$12$4.E5TRmPDIszgn.7u2t1r.Rdfq3nj8A..A1M0K0y.ofCjhak0Zu7y', NULL, '2026-07-23 04:34:42', '2026-07-23 04:34:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_cart_id_foreign` (`cart_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_order_id_foreign` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=168;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
