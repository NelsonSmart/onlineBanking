-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 07, 2025 at 09:14 PM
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
-- Database: `mib`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `number` varchar(255) NOT NULL,
  `type` enum('savings','checking','business','joint') NOT NULL,
  `routing_number` varchar(255) DEFAULT NULL,
  `swift_code` varchar(255) DEFAULT NULL,
  `iban` varchar(255) DEFAULT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','frozen','closed') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `user_id`, `name`, `number`, `type`, `routing_number`, `swift_code`, `iban`, `balance`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Primary Account', 'MIB17516321964058', 'savings', NULL, NULL, NULL, 84924.00, 'active', '2025-07-04 11:29:56', '2025-07-07 04:49:19'),
(2, 3, 'Primary Account', 'MIB17517076774897', 'savings', NULL, NULL, NULL, 800.00, 'active', '2025-07-05 08:27:57', '2025-07-07 04:38:31'),
(3, 4, 'Primary Account', 'MIB17517079044818', 'savings', NULL, NULL, NULL, 500.00, 'active', '2025-07-05 08:31:44', '2025-07-07 02:16:20'),
(4, 5, 'Primary Account', 'MIB17519092799418', 'savings', NULL, NULL, NULL, 0.00, 'active', '2025-07-07 16:27:59', '2025-07-07 16:27:59');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel_cache_richardmichael.mail@gmail.com|127.0.0.1', 'i:1;', 1751648389),
('laravel_cache_richardmichael.mail@gmail.com|127.0.0.1:timer', 'i:1751648389;', 1751648389),
('laravel_cache_tecksec.tech@gmail.com|127.0.0.1', 'i:1;', 1751631916),
('laravel_cache_tecksec.tech@gmail.com|127.0.0.1:timer', 'i:1751631916;', 1751631916),
('marks_international_bank_cache_1b6453892473a467d07372d45eb05abc2031647a', 'i:2;', 1751910685),
('marks_international_bank_cache_1b6453892473a467d07372d45eb05abc2031647a:timer', 'i:1751910685;', 1751910685),
('marks_international_bank_cache_356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1751909149),
('marks_international_bank_cache_356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1751909149;', 1751909149),
('marks_international_bank_cache_77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:2;', 1751910535),
('marks_international_bank_cache_77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1751910535;', 1751910535),
('marks_international_bank_cache_ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4', 'i:2;', 1751910117),
('marks_international_bank_cache_ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4:timer', 'i:1751910117;', 1751910117);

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
-- Table structure for table `cards`
--

CREATE TABLE `cards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `card_number` varchar(255) NOT NULL,
  `card_holder_name` varchar(255) NOT NULL,
  `cvv` varchar(255) NOT NULL,
  `expiry_date` varchar(255) NOT NULL,
  `type` enum('virtual','physical') NOT NULL,
  `status` enum('active','blocked','expired') NOT NULL DEFAULT 'active',
  `limit` decimal(15,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deposit_methods`
--

CREATE TABLE `deposit_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `instructions` text DEFAULT NULL,
  `account_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`account_details`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `disputes`
--

CREATE TABLE `disputes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `reason` text NOT NULL,
  `status` enum('open','investigating','resolved','rejected') NOT NULL DEFAULT 'open',
  `resolution` text DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"fab61cbb-5c09-4d6d-ab55-08e5fd90df6c\",\"displayName\":\"App\\\\Notifications\\\\CustomVerifyEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:1;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:35:\\\"App\\\\Notifications\\\\CustomVerifyEmail\\\":1:{s:2:\\\"id\\\";s:36:\\\"f37155c0-1a16-4b7f-a838-f75a7da685e6\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1751908288,\"delay\":null}', 0, NULL, 1751908289, 1751908289),
(2, 'default', '{\"uuid\":\"5f0abda1-f1f2-4920-9dc4-2a128ad170e5\",\"displayName\":\"App\\\\Notifications\\\\CustomVerifyEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:1;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:35:\\\"App\\\\Notifications\\\\CustomVerifyEmail\\\":1:{s:2:\\\"id\\\";s:36:\\\"f4f0650c-e2ac-4b7c-b341-e6e5a3d447c2\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1751908471,\"delay\":null}', 0, NULL, 1751908471, 1751908471),
(3, 'default', '{\"uuid\":\"aada3f29-36c8-4374-81ea-a8742da45cfb\",\"displayName\":\"App\\\\Notifications\\\\CustomVerifyEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:1;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:35:\\\"App\\\\Notifications\\\\CustomVerifyEmail\\\":1:{s:2:\\\"id\\\";s:36:\\\"94a4ff89-e993-47e8-85ab-eb4a366c47af\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1751908891,\"delay\":null}', 0, NULL, 1751908891, 1751908891),
(4, 'default', '{\"uuid\":\"72a752aa-b4dc-4ef1-9a7a-482fd7cfc21d\",\"displayName\":\"App\\\\Notifications\\\\CustomVerifyEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:1;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:35:\\\"App\\\\Notifications\\\\CustomVerifyEmail\\\":1:{s:2:\\\"id\\\";s:36:\\\"79e5ddbe-ae1d-4a6f-8643-a169e9e60f4e\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1751909089,\"delay\":null}', 0, NULL, 1751909089, 1751909089),
(5, 'default', '{\"uuid\":\"1c1f750c-e473-432f-8a21-43fcd698670d\",\"displayName\":\"App\\\\Notifications\\\\CustomVerifyEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:5;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:35:\\\"App\\\\Notifications\\\\CustomVerifyEmail\\\":1:{s:2:\\\"id\\\";s:36:\\\"6bafc13a-9f54-44ad-83c5-3fe2b3743b59\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1751909279,\"delay\":null}', 0, NULL, 1751909279, 1751909279),
(6, 'default', '{\"uuid\":\"dd76169e-96d2-4935-a78c-35845c274726\",\"displayName\":\"App\\\\Notifications\\\\CustomVerifyEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:5;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:35:\\\"App\\\\Notifications\\\\CustomVerifyEmail\\\":1:{s:2:\\\"id\\\";s:36:\\\"4022e364-7d62-405e-9c06-a5828f4645a0\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1751909506,\"delay\":null}', 0, NULL, 1751909506, 1751909506),
(7, 'default', '{\"uuid\":\"1ba3e896-b192-4c50-8fb1-43f753f8a937\",\"displayName\":\"App\\\\Notifications\\\\CustomVerifyEmail\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:5;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:35:\\\"App\\\\Notifications\\\\CustomVerifyEmail\\\":1:{s:2:\\\"id\\\";s:36:\\\"5d8bbc65-5548-459e-b655-64ad53ff465f\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1751909763,\"delay\":null}', 0, NULL, 1751909763, 1751909763);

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
(4, '2025_07_04_024544_create_accounts_table', 1),
(5, '2025_07_04_024618_create_transactions_table', 1),
(6, '2025_07_04_024641_create_cards_table', 1),
(7, '2025_07_04_024711_create_recipients_table', 1),
(8, '2025_07_04_024807_create_deposit_methods_table', 1),
(9, '2025_07_04_024831_create_disputes_table', 1),
(10, '2025_07_07_180120_create_password_resets_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('ada@gmail.com', '$2y$12$PMr.03nBVIGRkGjzYH.70OhbMFJq7sbOkfaFkFeFBub6t85lxfcNu', '2025-07-07 17:03:10');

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
-- Table structure for table `recipients`
--

CREATE TABLE `recipients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_code` varchar(255) DEFAULT NULL,
  `type` enum('user','bank_account','external') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recipients`
--

INSERT INTO `recipients` (`id`, `user_id`, `name`, `email`, `account_number`, `bank_name`, `bank_code`, `type`, `created_at`, `updated_at`) VALUES
(1, 1, 'bebe', 'mark@gmail.com', 'MIB17517076774897', NULL, NULL, 'user', '2025-07-05 09:50:26', '2025-07-05 09:50:26'),
(2, 1, 'richard trump', 'richy@gmail.com', 'MIB17517079044818', NULL, NULL, 'user', '2025-07-05 10:12:27', '2025-07-05 10:12:27'),
(3, 1, 'john lee', 'richy@gmail.com', '3456787654', 'chase', '3456765', 'bank_account', '2025-07-06 02:05:36', '2025-07-06 02:05:36'),
(4, 1, 'bonny james', 'bonny@gmail.com', '572915637492', 'Bank of America', '2223475', 'bank_account', '2025-07-06 02:22:28', '2025-07-06 02:22:28'),
(5, 4, 'mark juniro', 'mark@gmail.com', 'MIB17517076774897', NULL, NULL, 'user', '2025-07-06 14:32:33', '2025-07-06 14:32:33');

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
('cConCrr23DmlKCEegg8yvDGDYG6lArNHo87K1Tw8', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:140.0) Gecko/20100101 Firefox/140.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMWZiZkRFeEVqZW9wcEJQOEZaRHY5NEMwTVpoQVk0NE9FQzBSdXd0dyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kc2giO319', 1751915087);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(255) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `type` enum('credit','debit') NOT NULL,
  `status` enum('pending','completed','failed','reversed') NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `recipient_name` varchar(255) DEFAULT NULL,
  `recipient_account` varchar(255) DEFAULT NULL,
  `sender_name` varchar(255) DEFAULT NULL,
  `sender_account` varchar(255) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `account_id`, `reference`, `amount`, `type`, `status`, `description`, `recipient_name`, `recipient_account`, `sender_name`, `sender_account`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 1, 'INT-68693E2978EFD', 500.00, 'debit', 'pending', 'rent', 'bebe', 'MIB17517076774897', 'john okeke', 'MIB17516321964058', '\"{\\\"recipient_id\\\":1}\"', '2025-07-05 14:00:57', '2025-07-05 14:00:57'),
(2, 1, 'INT-68693E8852C07', 1000.00, 'debit', 'pending', 'shopping', 'richard trump', 'MIB17517079044818', 'john okeke', 'MIB17516321964058', '\"{\\\"recipient_id\\\":2}\"', '2025-07-05 14:02:32', '2025-07-05 14:02:32'),
(3, 1, 'EXT-6869F35FBE144', 300.00, 'debit', 'pending', NULL, 'bonny james', '572915637492', 'john okeke', 'MIB17516321964058', '\"{\\\"recipient_id\\\":4,\\\"bank_name\\\":\\\"Bank of America\\\",\\\"bank_code\\\":\\\"2223475\\\"}\"', '2025-07-06 02:54:07', '2025-07-06 02:54:07'),
(4, 1, 'TRF-686A0439482ED', 1015.00, 'debit', 'pending', 'Transfer to john oekek', 'john oekek', '3456787654', 'john okeke', 'MIB17516321964058', '\"{\\\"country\\\":\\\"CA\\\",\\\"bank_name\\\":\\\"Bank of America\\\",\\\"swift_code\\\":\\\"4432\\\",\\\"purpose\\\":\\\"business_payment\\\"}\"', '2025-07-06 04:06:01', '2025-07-06 04:06:01'),
(5, 1, 'DEP-686A14E378546', 1002.00, 'credit', 'pending', 'Deposit via Usdt', 'Deposit Account', '0x', 'john okeke', NULL, '\"{\\\"depositMethod\\\":\\\"usdt\\\"}\"', '2025-07-06 05:17:07', '2025-07-06 05:17:07'),
(6, 1, 'DEP-686A155ECBB87', 1002.00, 'credit', 'pending', 'Deposit via Bitcoin', 'Deposit Account', 'bc1q', 'john okeke', NULL, '\"{\\\"depositMethod\\\":\\\"bitcoin\\\"}\"', '2025-07-06 05:19:10', '2025-07-06 05:19:10'),
(7, 1, 'DEP-686A17AADFDA2', 100.00, 'credit', 'pending', 'Deposit via Bank', 'Deposit Account', 'Bank Account', 'john okeke', NULL, '\"{\\\"depositMethod\\\":\\\"bank\\\"}\"', '2025-07-06 05:28:58', '2025-07-06 05:28:58'),
(8, 1, 'DEP-686A1939B8E3E', 200.00, 'credit', 'completed', 'Deposit via Usdt', 'Deposit Account', '0x', 'john okeke', NULL, '\"{\\\"depositMethod\\\":\\\"usdt\\\"}\"', '2025-07-06 05:35:37', '2025-07-06 05:35:37'),
(9, 1, 'DEP-686A1AB8F010E', 30.00, 'credit', 'completed', 'Deposit via Usdt', 'Deposit Account', '0x', 'john okeke', NULL, '\"{\\\"depositMethod\\\":\\\"usdt\\\"}\"', '2025-07-06 05:42:00', '2025-07-07 02:04:19'),
(10, 1, 'DEP-686A1B8AD6C3E', 30.00, 'credit', 'completed', 'Deposit via Usdt', 'Deposit Account', '0x', 'john okeke', NULL, '\"{\\\"depositMethod\\\":\\\"usdt\\\"}\"', '2025-07-06 05:45:30', '2025-07-07 02:06:08'),
(11, 2, 'DEP-686A255085189', 10000.00, 'credit', 'completed', 'Deposit via Usdt', 'Deposit Account', '0x', 'mark juniro', NULL, '\"{\\\"depositMethod\\\":\\\"usdt\\\"}\"', '2025-07-06 06:27:12', '2025-07-07 03:35:37'),
(12, 1, 'INT-686A70043AF12', 800.00, 'debit', 'completed', 'Gift Card', 'richard trump', 'MIB17517079044818', 'john okeke', 'MIB17516321964058', '\"{\\\"recipient_id\\\":2}\"', '2025-07-06 11:45:56', '2025-07-07 04:37:54'),
(14, 1, 'INT-686B5FDFBDCEA', 5000.00, 'debit', 'pending', 'school fees', 'richard trump', 'MIB17517079044818', 'john doe', 'MIB17516321964058', '\"{\\\"recipient_id\\\":2}\"', '2025-07-07 04:49:19', '2025-07-07 04:49:19'),
(15, 1, 'DEP-686B60064C910', 100.00, 'credit', 'pending', 'Deposit via Usdt', 'Deposit Account', '0x', 'john doe', NULL, '\"{\\\"depositMethod\\\":\\\"usdt\\\"}\"', '2025-07-07 04:49:58', '2025-07-07 04:49:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','suspended','pending') NOT NULL DEFAULT 'active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `username`, `email`, `phone_number`, `is_admin`, `status`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'john', 'doe', 'johnny', 'john@gmail.com', '1254839356', 0, 'active', NULL, '$2y$12$AfIR1XEcw8JFS34qaA4stuBBx1HuBesPaA/uLYRJ0OmKE8AOfR15i', NULL, '2025-07-04 11:29:56', '2025-07-04 11:29:56'),
(3, 'mark', 'juniro', 'marky', 'mark@gmail.com', '34464829151', 0, 'active', '2025-07-07 16:48:24', '$2y$12$TakUjEnqtaBvpD86QmAl.OlQgGx9GkemXinPsOh7JrbFJvFEoGQXa', NULL, '2025-07-05 08:27:57', '2025-07-07 16:48:24'),
(4, 'richard', 'trump', 'richy', 'richy@gmail.com', '45786980265762', 1, 'active', '2025-07-07 16:50:43', '$2y$12$VmE0q0KS3cLVXfa6rTUk3.G2dKWgmrj4Q9IX4yunbGXZpOmr2sGE6', NULL, '2025-07-05 08:31:44', '2025-07-07 16:50:43'),
(5, 'ada', 'pthon', 'adday', 'ada@gmail.com', '73925272936', 0, 'active', '2025-07-07 16:41:41', '$2y$12$R4yCyNIYOdQx1AqFtFTUvO8qkPw6gDB8TcCNShlwBlAZBU.GhIUju', NULL, '2025-07-07 16:27:59', '2025-07-07 16:41:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `accounts_number_unique` (`number`),
  ADD KEY `accounts_user_id_foreign` (`user_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cards`
--
ALTER TABLE `cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cards_account_id_foreign` (`account_id`);

--
-- Indexes for table `deposit_methods`
--
ALTER TABLE `deposit_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `disputes`
--
ALTER TABLE `disputes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `disputes_user_id_foreign` (`user_id`),
  ADD KEY `disputes_transaction_id_foreign` (`transaction_id`);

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
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `recipients`
--
ALTER TABLE `recipients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recipients_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_reference_unique` (`reference`),
  ADD KEY `transactions_account_id_foreign` (`account_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cards`
--
ALTER TABLE `cards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deposit_methods`
--
ALTER TABLE `deposit_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `disputes`
--
ALTER TABLE `disputes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `recipients`
--
ALTER TABLE `recipients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cards`
--
ALTER TABLE `cards`
  ADD CONSTRAINT `cards_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `disputes`
--
ALTER TABLE `disputes`
  ADD CONSTRAINT `disputes_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `disputes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recipients`
--
ALTER TABLE `recipients`
  ADD CONSTRAINT `recipients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
