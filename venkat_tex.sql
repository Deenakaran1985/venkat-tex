-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 16, 2026 at 09:57 AM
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
-- Database: `venkat_tex`
--

-- --------------------------------------------------------

--
-- Table structure for table `beams`
--

CREATE TABLE `beams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `beam_number` varchar(255) NOT NULL,
  `beam_type` varchar(255) NOT NULL,
  `empty_weight` decimal(10,2) NOT NULL,
  `current_weight` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('available','in_use','maintenance','discarded') NOT NULL DEFAULT 'available',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `beams`
--

INSERT INTO `beams` (`id`, `beam_number`, `beam_type`, `empty_weight`, `current_weight`, `status`, `remarks`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'BEAM26020001', 'own', 55.00, 300.00, 'in_use', 'Demo Beam 1', '2026-02-09 02:13:18', '2026-02-09 03:33:23', NULL),
(2, 'BEAM26020002', 'own', 60.00, 60.00, 'available', 'Demo Beam 2', '2026-02-09 02:13:18', '2026-02-09 02:13:18', NULL),
(3, 'BEAM26020003', 'own', 65.00, 65.00, 'available', 'Demo Beam 3', '2026-02-09 02:13:18', '2026-02-09 02:13:18', NULL),
(4, 'BEAM26020004', 'external', 70.00, 70.00, 'available', 'Demo Beam 4', '2026-02-09 02:13:18', '2026-02-09 02:13:18', NULL),
(5, 'BEAM26020005', 'external', 75.00, 75.00, 'available', 'Demo Beam 5', '2026-02-09 02:13:18', '2026-02-09 02:13:18', NULL),
(6, 'BEAM26020006', 'own', 50.00, 50.00, 'available', NULL, '2026-02-09 06:09:46', '2026-02-09 06:09:46', NULL);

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
-- Table structure for table `daily_productions`
--

CREATE TABLE `daily_productions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loom_assignment_id` bigint(20) UNSIGNED NOT NULL,
  `production_date` date NOT NULL,
  `loom_number` varchar(255) NOT NULL,
  `shift` enum('morning','evening','night') DEFAULT NULL,
  `length_produced` decimal(10,2) NOT NULL,
  `weight_produced` decimal(10,2) NOT NULL,
  `waste_length` decimal(10,2) NOT NULL DEFAULT 0.00,
  `waste_weight` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fabric_roll_number` varchar(255) NOT NULL,
  `quality_grade` enum('A','B','C','D') NOT NULL DEFAULT 'A',
  `remarks` text DEFAULT NULL,
  `submitted_by` bigint(20) UNSIGNED NOT NULL,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `designs`
--

CREATE TABLE `designs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `design_code` varchar(255) NOT NULL,
  `design_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `fabric_type` varchar(255) DEFAULT NULL,
  `total_ends` int(11) DEFAULT 0,
  `total_picks` int(11) DEFAULT 0,
  `warp_length` decimal(10,2) NOT NULL DEFAULT 0.00,
  `yarn_type` varchar(255) DEFAULT NULL,
  `yarn_count` varchar(255) DEFAULT NULL,
  `yarn_weight` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `designs`
--

INSERT INTO `designs` (`id`, `design_code`, `design_name`, `description`, `fabric_type`, `total_ends`, `total_picks`, `warp_length`, `yarn_type`, `yarn_count`, `yarn_weight`, `is_active`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'DES260208001', 'Cotton Saree Border', 'Traditional cotton saree border design', 'Cotton', 4000, 120, 100.00, '20s Cotton', '20s', 150.00, 1, 4, '2026-02-08 02:04:59', '2026-02-08 02:04:59', NULL),
(3, 'DES260208002', 'Cotton Saree Border', 'Traditional cotton saree border design', 'Cotton', 4000, 120, 100.00, '20s Cotton', '20s', 150.00, 1, 4, '2026-02-08 02:10:10', '2026-02-08 02:10:10', NULL),
(5, 'DES260209001', 'DMK Towel', 'DMK Towel', 'Cotton', 1400, 100, 1400.00, 'Cotton', '40s', 120.00, 1, 4, '2026-02-09 02:13:18', '2026-02-10 05:09:08', NULL),
(6, 'DES260209002', 'Polyester Shirt Material', 'Lightweight polyester for shirts', 'Polyester', 5000, 110, 90.00, 'Polyester', '30s', 130.00, 1, 4, '2026-02-09 02:13:18', '2026-02-09 02:13:18', NULL),
(7, 'DES260210001', 'NTK Towel', NULL, 'Cotton', 0, 0, 1500.00, 'Cotton', NULL, 5.00, 1, 2, '2026-02-10 05:28:10', '2026-02-10 05:28:10', NULL);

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
-- Table structure for table `loom_assignments`
--

CREATE TABLE `loom_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `warp_operation_id` bigint(20) UNSIGNED NOT NULL,
  `loom_person_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_by` bigint(20) UNSIGNED NOT NULL,
  `assigned_length` decimal(10,2) NOT NULL,
  `assigned_weight` decimal(10,2) DEFAULT NULL,
  `rate_per_meter` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `advance_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance_amount` decimal(10,2) NOT NULL,
  `status` enum('assigned','in_progress','completed','cancelled') NOT NULL DEFAULT 'assigned',
  `assignment_date` date NOT NULL,
  `expected_completion_date` date NOT NULL,
  `completed_at` datetime DEFAULT NULL,
  `total_produced_length` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_produced_weight` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quality_rating` int(11) DEFAULT NULL,
  `quality_remarks` text DEFAULT NULL,
  `fabric_roll_prefix` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loom_person_details`
--

CREATE TABLE `loom_person_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `employee_code` varchar(255) DEFAULT NULL,
  `loom_type` varchar(255) DEFAULT NULL,
  `loom_count` int(11) NOT NULL DEFAULT 1,
  `shift` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `experience_years` int(11) NOT NULL DEFAULT 0,
  `salary` decimal(10,2) DEFAULT NULL,
  `bank_account` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `ifsc_code` varchar(255) DEFAULT NULL,
  `aadhar_number` varchar(255) DEFAULT NULL,
  `pan_number` varchar(255) DEFAULT NULL,
  `specialization` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `emergency_contact_name` varchar(255) DEFAULT NULL,
  `emergency_contact_phone` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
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
(4, '2026_02_08_065636_create_designs_table', 2),
(5, '2026_02_08_065636_create_warps_table', 2),
(6, '2026_02_08_065637_create_beams_table', 2),
(7, '2026_02_08_065637_create_paper_stocks_table', 2),
(8, '2026_02_08_072651_create_warp_operations_table', 2),
(9, '2026_02_09_132500_create_tamil_ocr_results_table', 3),
(10, '2026_02_09_172020_add_code_and_meta_to_users_table', 4),
(11, '2026_02_09_172104_create_loom_assignments_table', 4),
(12, '2026_02_10_110823_create_loom_person_details_table', 5),
(13, '2026_02_10_110908_create_warp_person_details_table', 5),
(14, '2026_02_10_111322_create_loom_person_details_table', 6),
(15, '2026_02_10_111325_create_warp_person_details_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `paper_stocks`
--

CREATE TABLE `paper_stocks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `paper_code` varchar(255) NOT NULL,
  `paper_type` varchar(255) NOT NULL,
  `paper_size` varchar(255) NOT NULL,
  `initial_weight` decimal(10,2) NOT NULL,
  `current_weight` decimal(10,2) NOT NULL,
  `weight_per_sheet` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `total_sheets` int(11) NOT NULL DEFAULT 0,
  `used_weight` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('available','in_use','exhausted') NOT NULL DEFAULT 'available',
  `purchase_date` date DEFAULT NULL,
  `cost_per_kg` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paper_stocks`
--

INSERT INTO `paper_stocks` (`id`, `paper_code`, `paper_type`, `paper_size`, `initial_weight`, `current_weight`, `weight_per_sheet`, `total_sheets`, `used_weight`, `status`, `purchase_date`, `cost_per_kg`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'PAPER26020001', 'Newsprint', 'A2', 90.00, 30.00, 0.0500, 1800, 60.00, 'available', '2026-01-09', 40.00, '2026-02-09 02:13:18', '2026-02-09 03:33:23', NULL),
(2, 'PAPER26020002', 'Craft Paper', 'A2', 100.00, 100.00, 0.0500, 2000, 0.00, 'available', '2026-01-08', 45.00, '2026-02-09 02:13:18', '2026-02-09 02:13:18', NULL),
(3, 'PAPER26020003', 'Butter Paper', 'A2', 110.00, 110.00, 0.0500, 2200, 0.00, 'available', '2026-01-07', 50.00, '2026-02-09 02:13:18', '2026-02-09 02:13:18', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tamil_ocr_results`
--

CREATE TABLE `tamil_ocr_results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `ocr_type` enum('tamil_only','bilingual') NOT NULL DEFAULT 'tamil_only',
  `raw_result` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_result`)),
  `tamil_text` text DEFAULT NULL,
  `english_text` text DEFAULT NULL,
  `document_type` varchar(255) DEFAULT NULL,
  `confidence_score` decimal(5,2) DEFAULT NULL,
  `language_detected` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tamil_ocr_results`
--

INSERT INTO `tamil_ocr_results` (`id`, `filename`, `image_path`, `ocr_type`, `raw_result`, `tamil_text`, `english_text`, `document_type`, `confidence_score`, `language_detected`, `created_at`, `updated_at`) VALUES
(1, 'WhatsApp Image 2026-02-09 at 3.18.59 PM.jpeg', 'tamil-ocr/yp8FbCX30EWFZTJaThWv23QJuls9yTGTPUVhcDQG.jpg', 'tamil_only', '\"{\\\"success\\\":false,\\\"error\\\":\\\"Error! The command \\\\\\\"tesseract\\\\\\\" was not found.\\\\r\\\\n\\\\r\\\\nMake sure you have Tesseract OCR installed on your system:\\\\r\\\\nhttps:\\\\\\/\\\\\\/github.com\\\\\\/tesseract-ocr\\\\\\/tesseract\\\\r\\\\n\\\\r\\\\nThe current $PATH is c:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\Code\\\\\\\\User\\\\\\\\globalStorage\\\\\\\\github.copilot-chat\\\\\\\\debugCommand;c:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\Code\\\\\\\\User\\\\\\\\globalStorage\\\\\\\\github.copilot-chat\\\\\\\\copilotCli;C:\\\\\\\\WINDOWS\\\\\\\\system32;C:\\\\\\\\WINDOWS;C:\\\\\\\\WINDOWS\\\\\\\\System32\\\\\\\\Wbem;C:\\\\\\\\WINDOWS\\\\\\\\System32\\\\\\\\WindowsPowerShell\\\\\\\\v1.0\\\\\\\\;C:\\\\\\\\WINDOWS\\\\\\\\System32\\\\\\\\OpenSSH\\\\\\\\;D:\\\\\\\\XAMPP\\\\\\\\php;C:\\\\\\\\composer;C:\\\\\\\\Program Files\\\\\\\\nodejs\\\\\\\\;C:\\\\\\\\Program Files\\\\\\\\Git\\\\\\\\cmd;C:\\\\\\\\Program Files\\\\\\\\Git\\\\\\\\bin;C:\\\\\\\\ffmpeg\\\\\\\\bin;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Local\\\\\\\\Microsoft\\\\\\\\WindowsApps;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\Composer\\\\\\\\vendor\\\\\\\\bin;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\npm;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Local\\\\\\\\Programs\\\\\\\\Microsoft VS Code\\\\\\\\bin;\\\",\\\"raw_text\\\":\\\"\\\"}\"', NULL, NULL, NULL, NULL, NULL, '2026-02-09 09:13:09', '2026-02-09 09:13:09'),
(2, 'WhatsApp Image 2026-02-09 at 3.18.59 PM.jpeg', 'tamil-ocr/jVEwyjBIStdiV1b07S2rdox8B3HV1jjLXcZcp3XS.jpg', 'tamil_only', '\"{\\\"success\\\":false,\\\"error\\\":\\\"Error! The command \\\\\\\"tesseract\\\\\\\" was not found.\\\\r\\\\n\\\\r\\\\nMake sure you have Tesseract OCR installed on your system:\\\\r\\\\nhttps:\\\\\\/\\\\\\/github.com\\\\\\/tesseract-ocr\\\\\\/tesseract\\\\r\\\\n\\\\r\\\\nThe current $PATH is c:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\Code\\\\\\\\User\\\\\\\\globalStorage\\\\\\\\github.copilot-chat\\\\\\\\debugCommand;c:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\Code\\\\\\\\User\\\\\\\\globalStorage\\\\\\\\github.copilot-chat\\\\\\\\copilotCli;C:\\\\\\\\WINDOWS\\\\\\\\system32;C:\\\\\\\\WINDOWS;C:\\\\\\\\WINDOWS\\\\\\\\System32\\\\\\\\Wbem;C:\\\\\\\\WINDOWS\\\\\\\\System32\\\\\\\\WindowsPowerShell\\\\\\\\v1.0\\\\\\\\;C:\\\\\\\\WINDOWS\\\\\\\\System32\\\\\\\\OpenSSH\\\\\\\\;D:\\\\\\\\XAMPP\\\\\\\\php;C:\\\\\\\\composer;C:\\\\\\\\Program Files\\\\\\\\nodejs\\\\\\\\;C:\\\\\\\\Program Files\\\\\\\\Git\\\\\\\\cmd;C:\\\\\\\\Program Files\\\\\\\\Git\\\\\\\\bin;C:\\\\\\\\ffmpeg\\\\\\\\bin;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Local\\\\\\\\Microsoft\\\\\\\\WindowsApps;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\Composer\\\\\\\\vendor\\\\\\\\bin;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\npm;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Local\\\\\\\\Programs\\\\\\\\Microsoft VS Code\\\\\\\\bin;\\\",\\\"raw_text\\\":\\\"\\\"}\"', NULL, NULL, NULL, NULL, NULL, '2026-02-09 09:15:03', '2026-02-09 09:15:03'),
(3, 'WhatsApp Image 2026-02-09 at 3.18.59 PM.jpeg', 'tamil-ocr/GeOhtp4LvbR2DmnpnAbn0CtoNePPHQ2XJmPpIcjE.jpg', 'tamil_only', '\"{\\\"success\\\":false,\\\"error\\\":\\\"Error! The command \\\\\\\"tesseract\\\\\\\" was not found.\\\\r\\\\n\\\\r\\\\nMake sure you have Tesseract OCR installed on your system:\\\\r\\\\nhttps:\\\\\\/\\\\\\/github.com\\\\\\/tesseract-ocr\\\\\\/tesseract\\\\r\\\\n\\\\r\\\\nThe current $PATH is c:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\Code\\\\\\\\User\\\\\\\\globalStorage\\\\\\\\github.copilot-chat\\\\\\\\debugCommand;c:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\Code\\\\\\\\User\\\\\\\\globalStorage\\\\\\\\github.copilot-chat\\\\\\\\copilotCli;C:\\\\\\\\WINDOWS\\\\\\\\system32;C:\\\\\\\\WINDOWS;C:\\\\\\\\WINDOWS\\\\\\\\System32\\\\\\\\Wbem;C:\\\\\\\\WINDOWS\\\\\\\\System32\\\\\\\\WindowsPowerShell\\\\\\\\v1.0\\\\\\\\;C:\\\\\\\\WINDOWS\\\\\\\\System32\\\\\\\\OpenSSH\\\\\\\\;D:\\\\\\\\XAMPP\\\\\\\\php;C:\\\\\\\\composer;C:\\\\\\\\Program Files\\\\\\\\nodejs\\\\\\\\;C:\\\\\\\\Program Files\\\\\\\\Git\\\\\\\\cmd;C:\\\\\\\\Program Files\\\\\\\\Git\\\\\\\\bin;C:\\\\\\\\ffmpeg\\\\\\\\bin;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Local\\\\\\\\Microsoft\\\\\\\\WindowsApps;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\Composer\\\\\\\\vendor\\\\\\\\bin;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Roaming\\\\\\\\npm;C:\\\\\\\\Users\\\\\\\\ICT SECTION\\\\\\\\AppData\\\\\\\\Local\\\\\\\\Programs\\\\\\\\Microsoft VS Code\\\\\\\\bin;\\\",\\\"raw_text\\\":\\\"\\\"}\"', NULL, NULL, NULL, NULL, NULL, '2026-02-09 09:15:21', '2026-02-09 09:15:21'),
(4, 'WhatsApp Image 2026-02-09 at 3.18.59 PM.jpeg', 'tamil-ocr/CWifeRXFXHfJ4lvPh9fXQNMHTzclYHhFdjkBEzfv.jpg', 'bilingual', '{\"success\":false,\"error\":\"Error! The command \\\"tesseract\\\" was not found.\\r\\n\\r\\nMake sure you have Tesseract OCR installed on your system:\\r\\nhttps:\\/\\/github.com\\/tesseract-ocr\\/tesseract\\r\\n\\r\\nThe current $PATH is c:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Code\\\\User\\\\globalStorage\\\\github.copilot-chat\\\\debugCommand;c:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Code\\\\User\\\\globalStorage\\\\github.copilot-chat\\\\copilotCli;C:\\\\WINDOWS\\\\system32;C:\\\\WINDOWS;C:\\\\WINDOWS\\\\System32\\\\Wbem;C:\\\\WINDOWS\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\WINDOWS\\\\System32\\\\OpenSSH\\\\;D:\\\\XAMPP\\\\php;C:\\\\composer;C:\\\\Program Files\\\\nodejs\\\\;C:\\\\Program Files\\\\Git\\\\cmd;C:\\\\Program Files\\\\Git\\\\bin;C:\\\\ffmpeg\\\\bin;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Local\\\\Microsoft\\\\WindowsApps;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Composer\\\\vendor\\\\bin;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\npm;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Local\\\\Programs\\\\Microsoft VS Code\\\\bin;\"}', NULL, NULL, NULL, NULL, NULL, '2026-02-09 09:36:36', '2026-02-09 09:36:36'),
(5, 'WhatsApp Image 2026-02-09 at 3.18.58 PM.jpeg', 'tamil-ocr/s3ycYzNlsvIcwuY6DqbLwtBSmLlvBeNg80TZSbKZ.jpg', 'bilingual', '{\"success\":false,\"error\":\"Error! The command \\\"tesseract\\\" was not found.\\r\\n\\r\\nMake sure you have Tesseract OCR installed on your system:\\r\\nhttps:\\/\\/github.com\\/tesseract-ocr\\/tesseract\\r\\n\\r\\nThe current $PATH is c:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Code\\\\User\\\\globalStorage\\\\github.copilot-chat\\\\debugCommand;c:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Code\\\\User\\\\globalStorage\\\\github.copilot-chat\\\\copilotCli;C:\\\\WINDOWS\\\\system32;C:\\\\WINDOWS;C:\\\\WINDOWS\\\\System32\\\\Wbem;C:\\\\WINDOWS\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\WINDOWS\\\\System32\\\\OpenSSH\\\\;D:\\\\XAMPP\\\\php;C:\\\\composer;C:\\\\Program Files\\\\nodejs\\\\;C:\\\\Program Files\\\\Git\\\\cmd;C:\\\\Program Files\\\\Git\\\\bin;C:\\\\ffmpeg\\\\bin;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Local\\\\Microsoft\\\\WindowsApps;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Composer\\\\vendor\\\\bin;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\npm;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Local\\\\Programs\\\\Microsoft VS Code\\\\bin;\"}', NULL, NULL, NULL, NULL, NULL, '2026-02-09 09:37:12', '2026-02-09 09:37:12'),
(6, 'dIB3ue2.png', 'tamil-ocr/FvlBAYU4e7b7NuGM0GYm0UXXNCSIsgfTbQZEDuxf.png', 'bilingual', '{\"success\":false,\"error\":\"Error! The command \\\"tesseract\\\" was not found.\\r\\n\\r\\nMake sure you have Tesseract OCR installed on your system:\\r\\nhttps:\\/\\/github.com\\/tesseract-ocr\\/tesseract\\r\\n\\r\\nThe current $PATH is c:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Code\\\\User\\\\globalStorage\\\\github.copilot-chat\\\\debugCommand;c:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Code\\\\User\\\\globalStorage\\\\github.copilot-chat\\\\copilotCli;C:\\\\WINDOWS\\\\system32;C:\\\\WINDOWS;C:\\\\WINDOWS\\\\System32\\\\Wbem;C:\\\\WINDOWS\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\WINDOWS\\\\System32\\\\OpenSSH\\\\;D:\\\\XAMPP\\\\php;C:\\\\composer;C:\\\\Program Files\\\\nodejs\\\\;C:\\\\Program Files\\\\Git\\\\cmd;C:\\\\Program Files\\\\Git\\\\bin;C:\\\\ffmpeg\\\\bin;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Local\\\\Microsoft\\\\WindowsApps;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Composer\\\\vendor\\\\bin;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\npm;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Local\\\\Programs\\\\Microsoft VS Code\\\\bin;\"}', NULL, NULL, NULL, NULL, NULL, '2026-02-09 10:12:17', '2026-02-09 10:12:17'),
(7, 'dIB3ue2.png', 'tamil-ocr/xqfPja3H7irZItyEL9BNLt0Hcl4zzoK5zpmepxlu.png', 'tamil_only', '{\"success\":false,\"error\":\"Error! The command \\\"tesseract\\\" was not found.\\r\\n\\r\\nMake sure you have Tesseract OCR installed on your system:\\r\\nhttps:\\/\\/github.com\\/tesseract-ocr\\/tesseract\\r\\n\\r\\nThe current $PATH is c:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Code\\\\User\\\\globalStorage\\\\github.copilot-chat\\\\debugCommand;c:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Code\\\\User\\\\globalStorage\\\\github.copilot-chat\\\\copilotCli;C:\\\\WINDOWS\\\\system32;C:\\\\WINDOWS;C:\\\\WINDOWS\\\\System32\\\\Wbem;C:\\\\WINDOWS\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\WINDOWS\\\\System32\\\\OpenSSH\\\\;D:\\\\XAMPP\\\\php;C:\\\\composer;C:\\\\Program Files\\\\nodejs\\\\;C:\\\\Program Files\\\\Git\\\\cmd;C:\\\\Program Files\\\\Git\\\\bin;C:\\\\ffmpeg\\\\bin;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Local\\\\Microsoft\\\\WindowsApps;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Composer\\\\vendor\\\\bin;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\npm;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Local\\\\Programs\\\\Microsoft VS Code\\\\bin;\",\"raw_text\":\"\"}', NULL, NULL, NULL, NULL, NULL, '2026-02-09 10:29:00', '2026-02-09 10:29:00'),
(8, 'dIB3ue2.png', 'tamil-ocr/HJ4quuJYejpXX7SGLqbZaRVCG6mJFFVgmdgnzfBI.png', 'tamil_only', '{\"success\":false,\"error\":\"Error! The command \\\"tesseract\\\" was not found.\\r\\n\\r\\nMake sure you have Tesseract OCR installed on your system:\\r\\nhttps:\\/\\/github.com\\/tesseract-ocr\\/tesseract\\r\\n\\r\\nThe current $PATH is c:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Code\\\\User\\\\globalStorage\\\\github.copilot-chat\\\\debugCommand;c:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Code\\\\User\\\\globalStorage\\\\github.copilot-chat\\\\copilotCli;C:\\\\WINDOWS\\\\system32;C:\\\\WINDOWS;C:\\\\WINDOWS\\\\System32\\\\Wbem;C:\\\\WINDOWS\\\\System32\\\\WindowsPowerShell\\\\v1.0\\\\;C:\\\\WINDOWS\\\\System32\\\\OpenSSH\\\\;D:\\\\XAMPP\\\\php;C:\\\\composer;C:\\\\Program Files\\\\nodejs\\\\;C:\\\\Program Files\\\\Git\\\\cmd;C:\\\\Program Files\\\\Git\\\\bin;C:\\\\ffmpeg\\\\bin;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Local\\\\Microsoft\\\\WindowsApps;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\Composer\\\\vendor\\\\bin;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Roaming\\\\npm;C:\\\\Users\\\\ICT SECTION\\\\AppData\\\\Local\\\\Programs\\\\Microsoft VS Code\\\\bin;\",\"raw_text\":\"\"}', NULL, NULL, NULL, NULL, NULL, '2026-02-09 10:30:54', '2026-02-09 10:30:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','loomperson','warpperson','accountant') NOT NULL DEFAULT 'admin',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `profile_image` varchar(255) DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `code`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `address`, `is_active`, `profile_image`, `meta`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 'Venkat Tex Super Admin', 'superadmin@venkattex.com', NULL, '$2y$12$XmBbSwxaXUROX1fmhyJ8deV5ZcKM74O0weCG1Q0e7dXv5xS6Ik3L.', 'super_admin', '+91 9876543210', 'Textile Complex, Coimbatore, Tamil Nadu', 1, NULL, NULL, NULL, '2026-02-08 00:55:52', '2026-02-08 00:55:52', NULL),
(2, NULL, 'Venkat Tex Admin', 'admin@venkattex.com', NULL, '$2y$12$rzCUyzxEeJ3x5k/K.xZ48eDBG2ZJeHP2Xm.J7XdkzJYu1LeHKHs9O', 'admin', '+91 9876543211', 'Textile Complex, Coimbatore, Tamil Nadu', 1, NULL, NULL, NULL, '2026-02-08 00:55:52', '2026-02-08 00:55:52', NULL),
(3, NULL, 'Loom Department Head', 'loom@venkattex.com', NULL, '$2y$12$KcqDhWLdn3/D2Df8kwjOIe5zE2apEMXlnd1YP5JzTlaHtR2rsxCKS', 'loomperson', '+91 9876543212', NULL, 1, NULL, NULL, NULL, '2026-02-08 00:55:52', '2026-02-08 00:55:52', NULL),
(4, NULL, 'Warp Department Head', 'warp@venkattex.com', NULL, '$2y$12$oStOHzqJOfzMDcYP7oOmz.d9ZlSk6Xe0pVTuyCNPuqxLj93SVAI3u', 'warpperson', '+91 9876543213', NULL, 1, NULL, NULL, NULL, '2026-02-08 00:55:52', '2026-02-08 00:55:52', NULL),
(5, NULL, 'Chief Accountant', 'accountant@venkattex.com', NULL, '$2y$12$Xq0FIuznoE5aXMhhErzKOePnOAHO4ZuokvAaYFBnRezZgIf8KvC5m', 'accountant', '+91 9876543214', NULL, 1, NULL, NULL, NULL, '2026-02-08 00:55:52', '2026-02-08 00:55:52', NULL),
(6, NULL, 'Dinakaran', 'deena.karan@gmail.com', NULL, '$2y$12$Deu/K110ff8rTGNqE.vAC.dldGcbUWCggXgQ.TY6TvM0T9LS3wBXe', 'loomperson', NULL, NULL, 1, NULL, NULL, NULL, '2026-02-08 01:08:56', '2026-02-08 01:08:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `warps`
--

CREATE TABLE `warps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `warp_number` varchar(255) NOT NULL,
  `design_id` bigint(20) UNSIGNED NOT NULL,
  `warp_name` varchar(255) NOT NULL,
  `warp_sequence` int(11) NOT NULL DEFAULT 1,
  `warp_date` date NOT NULL,
  `status` enum('pending','in_progress','completed','surrendered') NOT NULL DEFAULT 'pending',
  `total_ends` int(11) NOT NULL,
  `total_length` decimal(10,2) NOT NULL,
  `yarn_weight` decimal(10,2) NOT NULL,
  `yarn_lot` varchar(255) DEFAULT NULL,
  `warpperson_id` bigint(20) UNSIGNED NOT NULL,
  `supervisor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `surrendered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warps`
--

INSERT INTO `warps` (`id`, `warp_number`, `design_id`, `warp_name`, `warp_sequence`, `warp_date`, `status`, `total_ends`, `total_length`, `yarn_weight`, `yarn_lot`, `warpperson_id`, `supervisor_id`, `started_at`, `completed_at`, `surrendered_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'WARPWAR2602090001', 1, 'Cotton Saree Border - Batch 1', 1, '2026-02-06', 'pending', 4000, 100.00, 150.00, 'LOT202602091001', 4, 2, NULL, NULL, NULL, '2026-02-09 02:13:18', '2026-02-09 06:12:32', '2026-02-09 06:12:32'),
(2, 'WARPWAR2602090002', 1, 'Cotton Saree Border - Batch 2', 2, '2026-02-03', 'surrendered', 4000, 100.00, 150.00, 'LOT202602092001', 4, 2, '2026-02-02 02:13:18', '2026-02-09 03:40:44', '2026-02-09 03:41:01', '2026-02-09 02:13:18', '2026-02-09 03:41:01', NULL),
(3, 'WARPWAR2602090003', 5, 'DMK Towel', 1, '2026-02-06', 'surrendered', 6000, 80.00, 120.00, 'LOT202602091001', 4, 2, '2026-02-09 03:32:00', '2026-02-09 03:33:23', '2026-02-09 03:39:48', '2026-02-09 02:13:18', '2026-02-09 03:39:48', NULL),
(4, 'WARPWAR2602090004', 5, 'Silk Dress Material - Batch 2', 2, '2026-02-03', 'surrendered', 6000, 80.00, 120.00, 'LOT202602092001', 4, 2, '2026-02-02 02:13:18', '2026-02-09 06:10:37', '2026-02-09 06:11:03', '2026-02-09 02:13:18', '2026-02-09 06:11:03', NULL),
(5, 'WARPWAR2602090005', 6, 'Polyester Shirt Material - Batch 1', 1, '2026-02-06', 'pending', 5000, 90.00, 130.00, 'LOT202602091002', 4, 2, NULL, NULL, NULL, '2026-02-09 02:13:18', '2026-02-09 02:13:18', NULL),
(6, 'WARPWAR2602090006', 6, 'Polyester Shirt Material - Batch 2', 2, '2026-02-03', 'in_progress', 5000, 90.00, 130.00, 'LOT202602092002', 4, 2, '2026-02-02 02:13:18', NULL, NULL, '2026-02-09 02:13:18', '2026-02-09 02:13:18', NULL),
(7, 'WARPVEN2602090001', 5, 'DMK Towel', 3, '2026-02-09', 'in_progress', 1400, 1400.00, 150.00, NULL, 1, 1, '2026-02-09 06:11:48', NULL, NULL, '2026-02-09 06:11:48', '2026-02-09 06:12:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `warp_operations`
--

CREATE TABLE `warp_operations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `warp_id` bigint(20) UNSIGNED NOT NULL,
  `beam_id` bigint(20) UNSIGNED NOT NULL,
  `paper_stock_id` bigint(20) UNSIGNED NOT NULL,
  `paper_weight_before` decimal(10,2) NOT NULL,
  `paper_weight_after` decimal(10,2) NOT NULL,
  `paper_used_weight` decimal(10,2) NOT NULL,
  `beam_empty_weight` decimal(10,2) NOT NULL,
  `beam_final_weight` decimal(10,2) NOT NULL,
  `warp_final_weight` decimal(10,2) NOT NULL,
  `total_weight` decimal(10,2) NOT NULL,
  `net_warp_weight` decimal(10,2) NOT NULL,
  `operation_date` date NOT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `operator_id` bigint(20) UNSIGNED NOT NULL,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('pending','in_progress','completed','verified') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warp_operations`
--

INSERT INTO `warp_operations` (`id`, `warp_id`, `beam_id`, `paper_stock_id`, `paper_weight_before`, `paper_weight_after`, `paper_used_weight`, `beam_empty_weight`, `beam_final_weight`, `warp_final_weight`, `total_weight`, `net_warp_weight`, `operation_date`, `started_at`, `completed_at`, `remarks`, `operator_id`, `verified_by`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 1, 1, 90.00, 30.00, 60.00, 55.00, 300.00, 120.00, 300.00, 5.00, '2026-02-09', NULL, '2026-02-09 03:33:23', '1400 meter', 4, 2, 'verified', '2026-02-09 03:33:23', '2026-02-09 03:37:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `warp_person_details`
--

CREATE TABLE `warp_person_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `employee_code` varchar(255) DEFAULT NULL,
  `warp_machine_type` varchar(255) DEFAULT NULL,
  `machine_count` int(11) NOT NULL DEFAULT 1,
  `shift` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `experience_years` int(11) NOT NULL DEFAULT 0,
  `salary` decimal(10,2) DEFAULT NULL,
  `bank_account` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `ifsc_code` varchar(255) DEFAULT NULL,
  `aadhar_number` varchar(255) DEFAULT NULL,
  `pan_number` varchar(255) DEFAULT NULL,
  `specialization` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `emergency_contact_name` varchar(255) DEFAULT NULL,
  `emergency_contact_phone` varchar(255) DEFAULT NULL,
  `efficiency_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `average_speed` decimal(5,2) DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `beams`
--
ALTER TABLE `beams`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `beams_beam_number_unique` (`beam_number`);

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
-- Indexes for table `daily_productions`
--
ALTER TABLE `daily_productions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `daily_productions_fabric_roll_number_unique` (`fabric_roll_number`),
  ADD KEY `daily_productions_verified_by_foreign` (`verified_by`),
  ADD KEY `daily_productions_production_date_index` (`production_date`),
  ADD KEY `daily_productions_loom_number_index` (`loom_number`),
  ADD KEY `daily_productions_loom_assignment_id_production_date_index` (`loom_assignment_id`,`production_date`),
  ADD KEY `daily_productions_submitted_by_production_date_index` (`submitted_by`,`production_date`),
  ADD KEY `daily_productions_status_index` (`status`),
  ADD KEY `daily_productions_quality_grade_index` (`quality_grade`);

--
-- Indexes for table `designs`
--
ALTER TABLE `designs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `designs_design_code_unique` (`design_code`),
  ADD KEY `designs_created_by_foreign` (`created_by`);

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
-- Indexes for table `loom_assignments`
--
ALTER TABLE `loom_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loom_assignments_warp_operation_id_foreign` (`warp_operation_id`),
  ADD KEY `loom_assignments_assigned_by_foreign` (`assigned_by`),
  ADD KEY `loom_assignments_status_index` (`status`),
  ADD KEY `loom_assignments_loom_person_id_status_index` (`loom_person_id`,`status`),
  ADD KEY `loom_assignments_assignment_date_index` (`assignment_date`),
  ADD KEY `loom_assignments_expected_completion_date_index` (`expected_completion_date`),
  ADD KEY `loom_assignments_fabric_roll_prefix_index` (`fabric_roll_prefix`);

--
-- Indexes for table `loom_person_details`
--
ALTER TABLE `loom_person_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loom_person_details_employee_code_unique` (`employee_code`),
  ADD UNIQUE KEY `loom_person_details_aadhar_number_unique` (`aadhar_number`),
  ADD UNIQUE KEY `loom_person_details_pan_number_unique` (`pan_number`),
  ADD KEY `loom_person_details_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paper_stocks`
--
ALTER TABLE `paper_stocks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `paper_stocks_paper_code_unique` (`paper_code`);

--
-- Indexes for table `tamil_ocr_results`
--
ALTER TABLE `tamil_ocr_results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_code_index` (`code`),
  ADD KEY `users_role_is_active_index` (`role`,`is_active`);

--
-- Indexes for table `warps`
--
ALTER TABLE `warps`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `warps_warp_number_unique` (`warp_number`),
  ADD KEY `warps_design_id_foreign` (`design_id`),
  ADD KEY `warps_warpperson_id_foreign` (`warpperson_id`),
  ADD KEY `warps_supervisor_id_foreign` (`supervisor_id`);

--
-- Indexes for table `warp_operations`
--
ALTER TABLE `warp_operations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `warp_operations_warp_id_foreign` (`warp_id`),
  ADD KEY `warp_operations_beam_id_foreign` (`beam_id`),
  ADD KEY `warp_operations_paper_stock_id_foreign` (`paper_stock_id`),
  ADD KEY `warp_operations_operator_id_foreign` (`operator_id`),
  ADD KEY `warp_operations_verified_by_foreign` (`verified_by`);

--
-- Indexes for table `warp_person_details`
--
ALTER TABLE `warp_person_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `warp_person_details_employee_code_unique` (`employee_code`),
  ADD UNIQUE KEY `warp_person_details_aadhar_number_unique` (`aadhar_number`),
  ADD UNIQUE KEY `warp_person_details_pan_number_unique` (`pan_number`),
  ADD KEY `warp_person_details_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `beams`
--
ALTER TABLE `beams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `daily_productions`
--
ALTER TABLE `daily_productions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `designs`
--
ALTER TABLE `designs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
-- AUTO_INCREMENT for table `loom_assignments`
--
ALTER TABLE `loom_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loom_person_details`
--
ALTER TABLE `loom_person_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `paper_stocks`
--
ALTER TABLE `paper_stocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tamil_ocr_results`
--
ALTER TABLE `tamil_ocr_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `warps`
--
ALTER TABLE `warps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `warp_operations`
--
ALTER TABLE `warp_operations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `warp_person_details`
--
ALTER TABLE `warp_person_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `daily_productions`
--
ALTER TABLE `daily_productions`
  ADD CONSTRAINT `daily_productions_loom_assignment_id_foreign` FOREIGN KEY (`loom_assignment_id`) REFERENCES `loom_assignments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `daily_productions_submitted_by_foreign` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `daily_productions_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `designs`
--
ALTER TABLE `designs`
  ADD CONSTRAINT `designs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `loom_assignments`
--
ALTER TABLE `loom_assignments`
  ADD CONSTRAINT `loom_assignments_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `loom_assignments_loom_person_id_foreign` FOREIGN KEY (`loom_person_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `loom_assignments_warp_operation_id_foreign` FOREIGN KEY (`warp_operation_id`) REFERENCES `warp_operations` (`id`);

--
-- Constraints for table `loom_person_details`
--
ALTER TABLE `loom_person_details`
  ADD CONSTRAINT `loom_person_details_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `warps`
--
ALTER TABLE `warps`
  ADD CONSTRAINT `warps_design_id_foreign` FOREIGN KEY (`design_id`) REFERENCES `designs` (`id`),
  ADD CONSTRAINT `warps_supervisor_id_foreign` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `warps_warpperson_id_foreign` FOREIGN KEY (`warpperson_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `warp_operations`
--
ALTER TABLE `warp_operations`
  ADD CONSTRAINT `warp_operations_beam_id_foreign` FOREIGN KEY (`beam_id`) REFERENCES `beams` (`id`),
  ADD CONSTRAINT `warp_operations_operator_id_foreign` FOREIGN KEY (`operator_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `warp_operations_paper_stock_id_foreign` FOREIGN KEY (`paper_stock_id`) REFERENCES `paper_stocks` (`id`),
  ADD CONSTRAINT `warp_operations_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `warp_operations_warp_id_foreign` FOREIGN KEY (`warp_id`) REFERENCES `warps` (`id`);

--
-- Constraints for table `warp_person_details`
--
ALTER TABLE `warp_person_details`
  ADD CONSTRAINT `warp_person_details_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
