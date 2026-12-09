-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 02:36 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sikor`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `description` text NOT NULL,
  `location` varchar(150) NOT NULL,
  `status` enum('planned','ongoing','completed','cancelled') NOT NULL DEFAULT 'planned',
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `name`, `start_date`, `end_date`, `description`, `location`, `status`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Pelatihan eum qui', '2026-11-05', '2026-11-07', 'Porro accusamus atque quis quas alias accusamus earum optio. Assumenda distinctio eaque dolorum aut. Commodi illo laborum rerum corporis eligendi. Deserunt eveniet perferendis harum illo perspiciatis.', 'Aula Kampus', 'completed', 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(2, 'Workshop nisi et', '2026-10-13', '2026-10-14', 'Facilis tempore dicta fuga sapiente voluptas et voluptate. Molestiae placeat dolore animi dignissimos et doloribus mollitia. Repudiandae ad assumenda distinctio eligendi voluptate ipsam distinctio. Dolores odit et laudantium esse alias.', 'Aula Kampus', 'completed', 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(3, 'Bakti Sosial fugit ullam', '2026-12-09', '2026-12-09', 'Rerum iure temporibus non rerum eligendi incidunt. Qui exercitationem adipisci in. Voluptatem possimus veritatis voluptatum eum dolore. Assumenda dolor blanditiis molestiae et quo accusantium libero illo.', 'Aula Kampus', 'planned', 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40');

-- --------------------------------------------------------

--
-- Table structure for table `activity_documents`
--

CREATE TABLE `activity_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `activity_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('photo','document') NOT NULL,
  `title` varchar(150) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `uploaded_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_documents`
--

INSERT INTO `activity_documents` (`id`, `activity_id`, `type`, `title`, `file_path`, `file_size`, `uploaded_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'photo', 'Foto veniam dicta', 'activities/595a313d-2b44-402f-9ed7-493e925833df.jpg', 548975, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(2, 2, 'document', 'Dokumen ut beatae', 'activities/f6f5ac0c-1791-459c-b733-941c2a9cffa7.pdf', 254836, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(3, 2, 'document', 'Dokumen dolor maiores', 'activities/d996eabf-0a40-43fa-92a2-6fbbeb26ac8a.pdf', 1536910, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(4, 2, 'document', 'Dokumen asperiores suscipit', 'activities/cc6fd559-cc34-48aa-ac27-fd245b029ce7.pdf', 106712, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(5, 3, 'photo', 'Foto nisi exercitationem', 'activities/569913b0-9398-40bb-8b35-a78d0a67d9e3.jpg', 1541719, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES
(1, 1, 'login', 'auth', 'Administrator SIKOR berhasil login', '127.0.0.1', '2026-11-17 04:32:40'),
(2, 2, 'login', 'auth', 'Bendahara SIKOR berhasil login', '127.0.0.1', '2026-11-17 04:32:40'),
(3, 1, 'created', 'member', 'Menambahkan data anggota baru', '127.0.0.1', '2026-11-17 04:32:40'),
(4, 2, 'updated', 'category', 'Memperbarui kategori Operasional', '127.0.0.1', '2026-11-17 04:32:40'),
(5, 2, 'created', 'transaction', 'Mencatat transaksi pemasukan baru', '127.0.0.1', '2026-11-17 04:32:40'),
(6, 1, 'created', 'activity', 'Mengunggah dokumentasi kegiatan', '127.0.0.1', '2026-11-17 04:32:40'),
(7, NULL, 'login_failed', 'auth', 'Percobaan login gagal (email tidak terdaftar)', '127.0.0.1', '2026-11-17 04:32:40'),
(8, NULL, 'login_failed', 'auth', 'Percobaan login gagal.', '127.0.0.1', '2026-11-23 05:20:37'),
(9, NULL, 'login_failed', 'auth', 'Percobaan login gagal.', '127.0.0.1', '2026-11-23 05:21:23'),
(10, 1, 'login', 'auth', 'Pengguna berhasil login.', '127.0.0.1', '2026-11-23 05:21:52');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('income','expense') NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `type`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Iuran Anggota', 'income', 'Iuran rutin bulanan anggota organisasi', 1, '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(2, 'Sumbangan', 'income', 'Donasi dari alumni atau pihak eksternal', 1, '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(3, 'Dana Bantuan', 'income', 'Bantuan dari fakultas/instansi', 1, '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(4, 'Pendapatan Kegiatan', 'income', 'Hasil kegiatan seperti seminar atau bazar', 1, '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(5, 'Konsumsi', 'expense', 'Konsumsi rapat dan kegiatan', 1, '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(6, 'Transportasi', 'expense', 'Biaya perjalanan kegiatan', 1, '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(7, 'Perlengkapan', 'expense', 'Alat dan bahan perlengkapan', 1, '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(8, 'Operasional', 'expense', 'Biaya operasional harian organisasi', 1, '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(9, 'Dokumentasi', 'expense', 'Biaya dokumentasi dan cetak materi', 1, '2026-11-17 04:32:39', '2026-11-17 04:32:39');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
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
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `position` varchar(50) NOT NULL,
  `join_date` date NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `full_name`, `nim`, `phone`, `position`, `join_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Tami Pertiwi', '2194614331', '088492106493', 'Koordinator Bidang', '2026-02-14', 'active', '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(2, 'Wardi Waskita S.Pd', '2187164616', '084459292461', 'Bendahara', '2025-04-08', 'active', '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(3, 'Hasim Kusumo', '2176065972', '088826081987', 'Wakil Ketua', '2026-08-16', 'active', '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(4, 'Belinda Hani Laksita', '2190298160', '083909821499', 'Wakil Ketua', '2025-12-16', 'active', '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(5, 'Cengkal Irawan', '2120080700', '088917169893', 'Ketua', '2026-06-29', 'active', '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(6, 'Juli Winarsih S.I.Kom', '2198307675', '084201513463', 'Ketua', '2026-04-27', 'inactive', '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(7, 'Samiah Hassanah M.Kom.', '2130225567', '081406476162', 'Koordinator Bidang', '2026-10-01', 'active', '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(8, 'Maryadi Gunarto', '2182065866', '087470121266', 'Koordinator Bidang', '2025-01-16', 'inactive', '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(9, 'Yulia Lala Agustina S.Farm', '2108558700', '083952439710', 'Anggota', '2025-07-13', 'active', '2026-11-17 04:32:39', '2026-11-17 04:32:39'),
(10, 'Puput Widiastuti', '2174681066', '084086315991', 'Anggota', '2025-12-02', 'inactive', '2026-11-17 04:32:39', '2026-11-17 04:32:39');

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
(4, '2026_11_17_112652_add_role_and_is_active_to_users_table', 1),
(5, '2026_11_17_112653_create_members_table', 1),
(6, '2026_11_17_112654_create_categories_table', 1),
(7, '2026_11_17_112655_create_activities_table', 1),
(8, '2026_11_17_112656_create_transactions_table', 1),
(9, '2026_11_17_112657_create_activity_documents_table', 1),
(10, '2026_11_17_112658_create_transaction_logs_table', 1),
(11, '2026_11_17_112659_create_activity_logs_table', 1);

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
('9zGYQ4Rd9uZKrVPAn24WSDZM4ngWucfLR1HpECP4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0', 'eyJfdG9rZW4iOiJtZmNESmpiSXlpT3ZHNjF1azdoaEhtc293RXpoSnB6TU5MdnZqd0NhIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796088837),
('dkEL1i4UslO7t2tIdEOh0MAEwsHL4i7tyuczitMq', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0', 'eyJfdG9rZW4iOiJFajRzNmdLU1VKaEZFWVVsWXJ5bzIxV3dEUVdVZnVGRzJZRjlCUE9mIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tZW1iZXJzIiwicm91dGUiOiJtZW1iZXJzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjE5Y2JiZmYxNjBiYWI3ZGM1NmFiZDNkOWZhNzRmYzUxYjE4MjA0MDE4ZThmOWE5N2VlOWNmMDg5ZWRmOGU3MyJ9', 1795436530),
('HZF0n1Pe7W8xfoSvg3eNdt5yDnrwnjbZFq4xTHns', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; id-ID) WindowsPowerShell/5.1.26100.9818', 'eyJfdG9rZW4iOiJpWTN4UTdqaFRjMmxpZ2pjYk1MQWVzdzlVZWNSWHBhYmhsdUhGTWt1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795436045),
('iS3dt8gi13dsDA0lbxQiLkWEaSpDHekljpU4NsAW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ3cVZlQnJmaHRZM3VLdUp2NE9DaGlHQzVuc283NnR4MDJsTUJIcWpRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1794915576);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_number` varchar(40) NOT NULL,
  `type` enum('income','expense') NOT NULL,
  `transaction_date` date NOT NULL,
  `amount` decimal(14,2) NOT NULL,
  `description` text NOT NULL,
  `proof_path` varchar(255) DEFAULT NULL,
  `status` enum('active','cancelled') NOT NULL DEFAULT 'active',
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `activity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `transaction_number`, `type`, `transaction_date`, `amount`, `description`, `proof_path`, `status`, `cancelled_at`, `category_id`, `member_id`, `activity_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'TRX-IN-20260503-0001', 'income', '2026-05-03', 1901851.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 2, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(2, 'TRX-IN-20260503-0002', 'income', '2026-05-03', 1545705.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 2, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(3, 'TRX-EX-20260508-0001', 'expense', '2026-05-08', 124530.00, 'Cetak dan dokumentasi kegiatan', NULL, 'active', NULL, 9, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(4, 'TRX-IN-20260511-0001', 'income', '2026-05-11', 2611189.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 2, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(5, 'TRX-IN-20260512-0001', 'income', '2026-05-12', 62369.00, 'Iuran bulanan Tami Pertiwi', NULL, 'cancelled', '2026-11-17 04:32:40', 1, 1, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(6, 'TRX-IN-20260517-0001', 'income', '2026-05-17', 2232949.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 1, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(7, 'TRX-EX-20260520-0001', 'expense', '2026-05-20', 87940.00, 'Kebutuhan operasional organisasi', NULL, 'active', NULL, 8, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(8, 'TRX-IN-20260521-0001', 'income', '2026-05-21', 2190970.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 1, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(9, 'TRX-IN-20260526-0001', 'income', '2026-05-26', 1688270.00, 'Sumbangan alumni untuk program organisasi', NULL, 'active', NULL, 2, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(10, 'TRX-IN-20260527-0001', 'income', '2026-05-27', 1280260.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 1, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(11, 'TRX-IN-20260601-0001', 'income', '2026-06-01', 1845607.00, 'Dana bantuan dari fakultas', NULL, 'active', NULL, 3, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(12, 'TRX-IN-20260603-0001', 'income', '2026-06-03', 637010.00, 'Sumbangan alumni untuk program organisasi', NULL, 'active', NULL, 2, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(13, 'TRX-EX-20260606-0001', 'expense', '2026-06-06', 71399.00, 'Transportasi menuju lokasi kegiatan', NULL, 'active', NULL, 6, NULL, 2, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(14, 'TRX-IN-20260608-0001', 'income', '2026-06-08', 1827861.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 1, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(15, 'TRX-EX-20260611-0001', 'expense', '2026-06-11', 296653.00, 'Pembelian perlengkapan kegiatan', NULL, 'active', NULL, 7, NULL, 2, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(16, 'TRX-IN-20260615-0001', 'income', '2026-06-15', 2816309.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 3, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(17, 'TRX-EX-20260616-0001', 'expense', '2026-06-16', 115010.00, 'Konsumsi rapat dan kegiatan', NULL, 'active', NULL, 5, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(18, 'TRX-IN-20260620-0001', 'income', '2026-06-20', 71527.00, 'Iuran bulanan Yulia Lala Agustina S.Farm', NULL, 'cancelled', '2026-11-17 04:32:40', 1, 9, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(19, 'TRX-IN-20260622-0001', 'income', '2026-06-22', 1535225.00, 'Dana bantuan dari fakultas', NULL, 'active', NULL, 3, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(20, 'TRX-EX-20260627-0001', 'expense', '2026-06-27', 132485.00, 'Transportasi menuju lokasi kegiatan', NULL, 'active', NULL, 6, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(21, 'TRX-IN-20260629-0001', 'income', '2026-06-29', 1736762.00, 'Sumbangan alumni untuk program organisasi', NULL, 'active', NULL, 2, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(22, 'TRX-IN-20260701-0001', 'income', '2026-07-01', 2112066.00, 'Dana bantuan dari fakultas', NULL, 'active', NULL, 3, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(23, 'TRX-EX-20260706-0001', 'expense', '2026-07-06', 114961.00, 'Cetak dan dokumentasi kegiatan', NULL, 'active', NULL, 9, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(24, 'TRX-IN-20260709-0001', 'income', '2026-07-09', 1598743.00, 'Sumbangan alumni untuk program organisasi', NULL, 'active', NULL, 2, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(25, 'TRX-IN-20260712-0001', 'income', '2026-07-12', 1387889.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 1, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(26, 'TRX-IN-20260712-0002', 'income', '2026-07-12', 85440.00, 'Iuran bulanan Yulia Lala Agustina S.Farm', NULL, 'active', NULL, 1, 9, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(27, 'TRX-IN-20260717-0001', 'income', '2026-07-17', 1843591.00, 'Sumbangan alumni untuk program organisasi', NULL, 'active', NULL, 2, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(28, 'TRX-IN-20260718-0001', 'income', '2026-07-18', 2242190.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 3, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(29, 'TRX-EX-20260723-0001', 'expense', '2026-07-23', 423848.00, 'Pembelian perlengkapan kegiatan', NULL, 'active', NULL, 7, NULL, 3, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(30, 'TRX-IN-20260726-0001', 'income', '2026-07-26', 2648463.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 2, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(31, 'TRX-IN-20260728-0001', 'income', '2026-07-28', 1741109.00, 'Sumbangan alumni untuk program organisasi', NULL, 'active', NULL, 2, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(32, 'TRX-EX-20260731-0001', 'expense', '2026-07-31', 64193.00, 'Kebutuhan operasional organisasi', NULL, 'active', NULL, 8, NULL, 2, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(33, 'TRX-IN-20260804-0001', 'income', '2026-08-04', 76551.00, 'Iuran bulanan Yulia Lala Agustina S.Farm', NULL, 'active', NULL, 1, 9, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(34, 'TRX-EX-20260805-0001', 'expense', '2026-08-05', 205143.00, 'Konsumsi rapat dan kegiatan', NULL, 'active', NULL, 5, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(35, 'TRX-IN-20260809-0001', 'income', '2026-08-09', 88728.00, 'Iuran bulanan Samiah Hassanah M.Kom.', NULL, 'active', NULL, 1, 7, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(36, 'TRX-EX-20260812-0001', 'expense', '2026-08-12', 112913.00, 'Transportasi menuju lokasi kegiatan', NULL, 'active', NULL, 6, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(37, 'TRX-EX-20260815-0001', 'expense', '2026-08-15', 270103.00, 'Konsumsi rapat dan kegiatan', NULL, 'active', NULL, 5, NULL, 2, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(38, 'TRX-EX-20260816-0001', 'expense', '2026-08-16', 63695.00, 'Kebutuhan operasional organisasi', NULL, 'active', NULL, 8, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(39, 'TRX-EX-20260819-0001', 'expense', '2026-08-19', 293531.00, 'Pembelian perlengkapan kegiatan', NULL, 'active', NULL, 7, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(40, 'TRX-IN-20260822-0001', 'income', '2026-08-22', 56416.00, 'Iuran bulanan Tami Pertiwi', NULL, 'active', NULL, 1, 1, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(41, 'TRX-IN-20260826-0001', 'income', '2026-08-26', 1077124.00, 'Sumbangan alumni untuk program organisasi', NULL, 'active', NULL, 2, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(42, 'TRX-IN-20260828-0001', 'income', '2026-08-28', 2243034.00, 'Dana bantuan dari fakultas', NULL, 'active', NULL, 3, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(43, 'TRX-IN-20260831-0001', 'income', '2026-08-31', 88745.00, 'Iuran bulanan Yulia Lala Agustina S.Farm', NULL, 'active', NULL, 1, 9, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(44, 'TRX-IN-20260905-0001', 'income', '2026-09-05', 2515140.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 1, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(45, 'TRX-EX-20260907-0001', 'expense', '2026-09-07', 100750.00, 'Transportasi menuju lokasi kegiatan', NULL, 'active', NULL, 6, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(46, 'TRX-IN-20260910-0001', 'income', '2026-09-10', 577085.00, 'Sumbangan alumni untuk program organisasi', NULL, 'active', NULL, 2, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(47, 'TRX-EX-20260914-0001', 'expense', '2026-09-14', 148548.00, 'Transportasi menuju lokasi kegiatan', NULL, 'active', NULL, 6, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(48, 'TRX-IN-20260916-0001', 'income', '2026-09-16', 1994754.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 1, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(49, 'TRX-EX-20260919-0001', 'expense', '2026-09-19', 57176.00, 'Kebutuhan operasional organisasi', NULL, 'active', NULL, 8, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(50, 'TRX-EX-20260920-0001', 'expense', '2026-09-20', 75234.00, 'Kebutuhan operasional organisasi', NULL, 'active', NULL, 8, NULL, 3, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(51, 'TRX-EX-20260923-0001', 'expense', '2026-09-23', 150075.00, 'Konsumsi rapat dan kegiatan', NULL, 'cancelled', '2026-11-17 04:32:40', 5, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(52, 'TRX-EX-20260927-0001', 'expense', '2026-09-27', 76990.00, 'Kebutuhan operasional organisasi', NULL, 'active', NULL, 8, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(53, 'TRX-EX-20261001-0001', 'expense', '2026-10-01', 89118.00, 'Kebutuhan operasional organisasi', NULL, 'active', NULL, 8, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(54, 'TRX-EX-20261003-0001', 'expense', '2026-10-03', 118935.00, 'Cetak dan dokumentasi kegiatan', NULL, 'active', NULL, 9, NULL, NULL, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(55, 'TRX-EX-20261007-0001', 'expense', '2026-10-07', 225071.00, 'Konsumsi rapat dan kegiatan', NULL, 'active', NULL, 5, NULL, 3, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(56, 'TRX-IN-20261008-0001', 'income', '2026-10-08', 2262749.00, 'Dana bantuan dari fakultas', NULL, 'active', NULL, 3, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(57, 'TRX-EX-20261011-0001', 'expense', '2026-10-11', 176272.00, 'Pembelian perlengkapan kegiatan', NULL, 'active', NULL, 7, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(58, 'TRX-EX-20261015-0001', 'expense', '2026-10-15', 112971.00, 'Konsumsi rapat dan kegiatan', NULL, 'active', NULL, 5, NULL, 2, 1, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(59, 'TRX-IN-20261019-0001', 'income', '2026-10-19', 2102801.00, 'Pendapatan pendaftaran kegiatan', NULL, 'active', NULL, 4, NULL, 1, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40'),
(60, 'TRX-EX-20261022-0001', 'expense', '2026-10-22', 96564.00, 'Transportasi menuju lokasi kegiatan', NULL, 'cancelled', '2026-11-17 04:32:40', 6, NULL, NULL, 2, '2026-11-17 04:32:40', '2026-11-17 04:32:40');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_logs`
--

CREATE TABLE `transaction_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` enum('created','updated','cancelled') NOT NULL,
  `old_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_data`)),
  `new_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_data`)),
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaction_logs`
--

INSERT INTO `transaction_logs` (`id`, `transaction_id`, `user_id`, `action`, `old_data`, `new_data`, `note`, `created_at`) VALUES
(1, 1, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260503-0001\",\"type\":\"income\",\"amount\":\"1901851.00\",\"transaction_date\":\"2026-05-03\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(2, 2, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260503-0002\",\"type\":\"income\",\"amount\":\"1545705.00\",\"transaction_date\":\"2026-05-03\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(3, 3, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260508-0001\",\"type\":\"expense\",\"amount\":\"124530.00\",\"transaction_date\":\"2026-05-08\",\"description\":\"Cetak dan dokumentasi kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(4, 4, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260511-0001\",\"type\":\"income\",\"amount\":\"2611189.00\",\"transaction_date\":\"2026-05-11\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(5, 5, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260512-0001\",\"type\":\"income\",\"amount\":\"62369.00\",\"transaction_date\":\"2026-05-12\",\"description\":\"Iuran bulanan Tami Pertiwi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(6, 6, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260517-0001\",\"type\":\"income\",\"amount\":\"2232949.00\",\"transaction_date\":\"2026-05-17\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(7, 7, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260520-0001\",\"type\":\"expense\",\"amount\":\"87940.00\",\"transaction_date\":\"2026-05-20\",\"description\":\"Kebutuhan operasional organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(8, 8, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260521-0001\",\"type\":\"income\",\"amount\":\"2190970.00\",\"transaction_date\":\"2026-05-21\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(9, 9, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260526-0001\",\"type\":\"income\",\"amount\":\"1688270.00\",\"transaction_date\":\"2026-05-26\",\"description\":\"Sumbangan alumni untuk program organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(10, 10, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260527-0001\",\"type\":\"income\",\"amount\":\"1280260.00\",\"transaction_date\":\"2026-05-27\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(11, 11, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260601-0001\",\"type\":\"income\",\"amount\":\"1845607.00\",\"transaction_date\":\"2026-06-01\",\"description\":\"Dana bantuan dari fakultas\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(12, 12, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260603-0001\",\"type\":\"income\",\"amount\":\"637010.00\",\"transaction_date\":\"2026-06-03\",\"description\":\"Sumbangan alumni untuk program organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(13, 13, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260606-0001\",\"type\":\"expense\",\"amount\":\"71399.00\",\"transaction_date\":\"2026-06-06\",\"description\":\"Transportasi menuju lokasi kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(14, 14, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260608-0001\",\"type\":\"income\",\"amount\":\"1827861.00\",\"transaction_date\":\"2026-06-08\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(15, 15, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260611-0001\",\"type\":\"expense\",\"amount\":\"296653.00\",\"transaction_date\":\"2026-06-11\",\"description\":\"Pembelian perlengkapan kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(16, 16, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260615-0001\",\"type\":\"income\",\"amount\":\"2816309.00\",\"transaction_date\":\"2026-06-15\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(17, 17, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260616-0001\",\"type\":\"expense\",\"amount\":\"115010.00\",\"transaction_date\":\"2026-06-16\",\"description\":\"Konsumsi rapat dan kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(18, 18, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260620-0001\",\"type\":\"income\",\"amount\":\"71527.00\",\"transaction_date\":\"2026-06-20\",\"description\":\"Iuran bulanan Yulia Lala Agustina S.Farm\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(19, 19, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260622-0001\",\"type\":\"income\",\"amount\":\"1535225.00\",\"transaction_date\":\"2026-06-22\",\"description\":\"Dana bantuan dari fakultas\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(20, 20, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260627-0001\",\"type\":\"expense\",\"amount\":\"132485.00\",\"transaction_date\":\"2026-06-27\",\"description\":\"Transportasi menuju lokasi kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(21, 21, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260629-0001\",\"type\":\"income\",\"amount\":\"1736762.00\",\"transaction_date\":\"2026-06-29\",\"description\":\"Sumbangan alumni untuk program organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(22, 22, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260701-0001\",\"type\":\"income\",\"amount\":\"2112066.00\",\"transaction_date\":\"2026-07-01\",\"description\":\"Dana bantuan dari fakultas\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(23, 23, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260706-0001\",\"type\":\"expense\",\"amount\":\"114961.00\",\"transaction_date\":\"2026-07-06\",\"description\":\"Cetak dan dokumentasi kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(24, 24, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260709-0001\",\"type\":\"income\",\"amount\":\"1598743.00\",\"transaction_date\":\"2026-07-09\",\"description\":\"Sumbangan alumni untuk program organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(25, 25, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260712-0001\",\"type\":\"income\",\"amount\":\"1387889.00\",\"transaction_date\":\"2026-07-12\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(26, 26, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260712-0002\",\"type\":\"income\",\"amount\":\"85440.00\",\"transaction_date\":\"2026-07-12\",\"description\":\"Iuran bulanan Yulia Lala Agustina S.Farm\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(27, 27, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260717-0001\",\"type\":\"income\",\"amount\":\"1843591.00\",\"transaction_date\":\"2026-07-17\",\"description\":\"Sumbangan alumni untuk program organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(28, 28, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260718-0001\",\"type\":\"income\",\"amount\":\"2242190.00\",\"transaction_date\":\"2026-07-18\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(29, 29, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260723-0001\",\"type\":\"expense\",\"amount\":\"423848.00\",\"transaction_date\":\"2026-07-23\",\"description\":\"Pembelian perlengkapan kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(30, 30, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260726-0001\",\"type\":\"income\",\"amount\":\"2648463.00\",\"transaction_date\":\"2026-07-26\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(31, 31, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260728-0001\",\"type\":\"income\",\"amount\":\"1741109.00\",\"transaction_date\":\"2026-07-28\",\"description\":\"Sumbangan alumni untuk program organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(32, 32, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260731-0001\",\"type\":\"expense\",\"amount\":\"64193.00\",\"transaction_date\":\"2026-07-31\",\"description\":\"Kebutuhan operasional organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(33, 33, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260804-0001\",\"type\":\"income\",\"amount\":\"76551.00\",\"transaction_date\":\"2026-08-04\",\"description\":\"Iuran bulanan Yulia Lala Agustina S.Farm\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(34, 34, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260805-0001\",\"type\":\"expense\",\"amount\":\"205143.00\",\"transaction_date\":\"2026-08-05\",\"description\":\"Konsumsi rapat dan kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(35, 35, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260809-0001\",\"type\":\"income\",\"amount\":\"88728.00\",\"transaction_date\":\"2026-08-09\",\"description\":\"Iuran bulanan Samiah Hassanah M.Kom.\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(36, 36, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260812-0001\",\"type\":\"expense\",\"amount\":\"112913.00\",\"transaction_date\":\"2026-08-12\",\"description\":\"Transportasi menuju lokasi kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(37, 37, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260815-0001\",\"type\":\"expense\",\"amount\":\"270103.00\",\"transaction_date\":\"2026-08-15\",\"description\":\"Konsumsi rapat dan kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(38, 38, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260816-0001\",\"type\":\"expense\",\"amount\":\"63695.00\",\"transaction_date\":\"2026-08-16\",\"description\":\"Kebutuhan operasional organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(39, 39, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260819-0001\",\"type\":\"expense\",\"amount\":\"293531.00\",\"transaction_date\":\"2026-08-19\",\"description\":\"Pembelian perlengkapan kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(40, 40, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260822-0001\",\"type\":\"income\",\"amount\":\"56416.00\",\"transaction_date\":\"2026-08-22\",\"description\":\"Iuran bulanan Tami Pertiwi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(41, 41, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260826-0001\",\"type\":\"income\",\"amount\":\"1077124.00\",\"transaction_date\":\"2026-08-26\",\"description\":\"Sumbangan alumni untuk program organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(42, 42, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260828-0001\",\"type\":\"income\",\"amount\":\"2243034.00\",\"transaction_date\":\"2026-08-28\",\"description\":\"Dana bantuan dari fakultas\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(43, 43, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260831-0001\",\"type\":\"income\",\"amount\":\"88745.00\",\"transaction_date\":\"2026-08-31\",\"description\":\"Iuran bulanan Yulia Lala Agustina S.Farm\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(44, 44, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260905-0001\",\"type\":\"income\",\"amount\":\"2515140.00\",\"transaction_date\":\"2026-09-05\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(45, 45, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260907-0001\",\"type\":\"expense\",\"amount\":\"100750.00\",\"transaction_date\":\"2026-09-07\",\"description\":\"Transportasi menuju lokasi kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(46, 46, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260910-0001\",\"type\":\"income\",\"amount\":\"577085.00\",\"transaction_date\":\"2026-09-10\",\"description\":\"Sumbangan alumni untuk program organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(47, 47, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260914-0001\",\"type\":\"expense\",\"amount\":\"148548.00\",\"transaction_date\":\"2026-09-14\",\"description\":\"Transportasi menuju lokasi kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(48, 48, 1, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20260916-0001\",\"type\":\"income\",\"amount\":\"1994754.00\",\"transaction_date\":\"2026-09-16\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(49, 49, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260919-0001\",\"type\":\"expense\",\"amount\":\"57176.00\",\"transaction_date\":\"2026-09-19\",\"description\":\"Kebutuhan operasional organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(50, 50, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260920-0001\",\"type\":\"expense\",\"amount\":\"75234.00\",\"transaction_date\":\"2026-09-20\",\"description\":\"Kebutuhan operasional organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(51, 51, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260923-0001\",\"type\":\"expense\",\"amount\":\"150075.00\",\"transaction_date\":\"2026-09-23\",\"description\":\"Konsumsi rapat dan kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(52, 52, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20260927-0001\",\"type\":\"expense\",\"amount\":\"76990.00\",\"transaction_date\":\"2026-09-27\",\"description\":\"Kebutuhan operasional organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(53, 53, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20261001-0001\",\"type\":\"expense\",\"amount\":\"89118.00\",\"transaction_date\":\"2026-10-01\",\"description\":\"Kebutuhan operasional organisasi\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(54, 54, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20261003-0001\",\"type\":\"expense\",\"amount\":\"118935.00\",\"transaction_date\":\"2026-10-03\",\"description\":\"Cetak dan dokumentasi kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(55, 55, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20261007-0001\",\"type\":\"expense\",\"amount\":\"225071.00\",\"transaction_date\":\"2026-10-07\",\"description\":\"Konsumsi rapat dan kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(56, 56, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20261008-0001\",\"type\":\"income\",\"amount\":\"2262749.00\",\"transaction_date\":\"2026-10-08\",\"description\":\"Dana bantuan dari fakultas\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(57, 57, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20261011-0001\",\"type\":\"expense\",\"amount\":\"176272.00\",\"transaction_date\":\"2026-10-11\",\"description\":\"Pembelian perlengkapan kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(58, 58, 1, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20261015-0001\",\"type\":\"expense\",\"amount\":\"112971.00\",\"transaction_date\":\"2026-10-15\",\"description\":\"Konsumsi rapat dan kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(59, 59, 2, 'created', NULL, '{\"transaction_number\":\"TRX-IN-20261019-0001\",\"type\":\"income\",\"amount\":\"2102801.00\",\"transaction_date\":\"2026-10-19\",\"description\":\"Pendapatan pendaftaran kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(60, 60, 2, 'created', NULL, '{\"transaction_number\":\"TRX-EX-20261022-0001\",\"type\":\"expense\",\"amount\":\"96564.00\",\"transaction_date\":\"2026-10-22\",\"description\":\"Transportasi menuju lokasi kegiatan\",\"status\":\"active\"}', NULL, '2026-11-17 04:32:40'),
(61, 51, 1, 'cancelled', '{\"transaction_number\":\"TRX-EX-20260923-0001\",\"type\":\"expense\",\"amount\":\"150075.00\",\"transaction_date\":\"2026-09-23\",\"description\":\"Konsumsi rapat dan kegiatan\",\"status\":\"cancelled\"}', '{\"transaction_number\":\"TRX-EX-20260923-0001\",\"type\":\"expense\",\"amount\":\"150075.00\",\"transaction_date\":\"2026-09-23\",\"description\":\"Konsumsi rapat dan kegiatan\",\"status\":\"cancelled\"}', 'Data demo: dibatalkan untuk uji mekanisme pembatalan', '2026-11-17 04:32:40'),
(62, 5, 1, 'cancelled', '{\"transaction_number\":\"TRX-IN-20260512-0001\",\"type\":\"income\",\"amount\":\"62369.00\",\"transaction_date\":\"2026-05-12\",\"description\":\"Iuran bulanan Tami Pertiwi\",\"status\":\"cancelled\"}', '{\"transaction_number\":\"TRX-IN-20260512-0001\",\"type\":\"income\",\"amount\":\"62369.00\",\"transaction_date\":\"2026-05-12\",\"description\":\"Iuran bulanan Tami Pertiwi\",\"status\":\"cancelled\"}', 'Data demo: dibatalkan untuk uji mekanisme pembatalan', '2026-11-17 04:32:40'),
(63, 60, 1, 'cancelled', '{\"transaction_number\":\"TRX-EX-20261022-0001\",\"type\":\"expense\",\"amount\":\"96564.00\",\"transaction_date\":\"2026-10-22\",\"description\":\"Transportasi menuju lokasi kegiatan\",\"status\":\"cancelled\"}', '{\"transaction_number\":\"TRX-EX-20261022-0001\",\"type\":\"expense\",\"amount\":\"96564.00\",\"transaction_date\":\"2026-10-22\",\"description\":\"Transportasi menuju lokasi kegiatan\",\"status\":\"cancelled\"}', 'Data demo: dibatalkan untuk uji mekanisme pembatalan', '2026-11-17 04:32:40'),
(64, 18, 1, 'cancelled', '{\"transaction_number\":\"TRX-IN-20260620-0001\",\"type\":\"income\",\"amount\":\"71527.00\",\"transaction_date\":\"2026-06-20\",\"description\":\"Iuran bulanan Yulia Lala Agustina S.Farm\",\"status\":\"cancelled\"}', '{\"transaction_number\":\"TRX-IN-20260620-0001\",\"type\":\"income\",\"amount\":\"71527.00\",\"transaction_date\":\"2026-06-20\",\"description\":\"Iuran bulanan Yulia Lala Agustina S.Farm\",\"status\":\"cancelled\"}', 'Data demo: dibatalkan untuk uji mekanisme pembatalan', '2026-11-17 04:32:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator SIKOR', 'admin@sikor.test', '2026-11-17 04:32:37', '$2y$12$yqaCqGrVf7ae5lQodY2.U.vqY11Xt7suYxI.4yHC7gJqqo8JjS5GO', 'admin', 1, NULL, '2026-11-17 04:32:38', '2026-11-17 04:32:38'),
(2, 'Bendahara SIKOR', 'bendahara@sikor.test', '2026-11-17 04:32:38', '$2y$12$/ElzWEsNmHp7Me3wdcOUqO0Kgp2xN5BzMaisWwvq3L8Pq.DZgJZ8u', 'user', 1, NULL, '2026-11-17 04:32:39', '2026-11-17 04:32:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activities_user_id_foreign` (`user_id`);

--
-- Indexes for table `activity_documents`
--
ALTER TABLE `activity_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_documents_activity_id_foreign` (`activity_id`),
  ADD KEY `activity_documents_uploaded_by_foreign` (`uploaded_by`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`),
  ADD KEY `activity_logs_module_created_at_index` (`module`,`created_at`);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_type_unique` (`name`,`type`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `members_nim_unique` (`nim`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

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
  ADD UNIQUE KEY `transactions_transaction_number_unique` (`transaction_number`),
  ADD KEY `transactions_category_id_foreign` (`category_id`),
  ADD KEY `transactions_member_id_foreign` (`member_id`),
  ADD KEY `transactions_activity_id_foreign` (`activity_id`),
  ADD KEY `transactions_user_id_foreign` (`user_id`),
  ADD KEY `transactions_type_transaction_date_index` (`type`,`transaction_date`),
  ADD KEY `transactions_transaction_date_index` (`transaction_date`),
  ADD KEY `transactions_status_index` (`status`);

--
-- Indexes for table `transaction_logs`
--
ALTER TABLE `transaction_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_logs_user_id_foreign` (`user_id`),
  ADD KEY `transaction_logs_transaction_id_created_at_index` (`transaction_id`,`created_at`);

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
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `activity_documents`
--
ALTER TABLE `activity_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `transaction_logs`
--
ALTER TABLE `transaction_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `activity_documents`
--
ALTER TABLE `activity_documents`
  ADD CONSTRAINT `activity_documents_activity_id_foreign` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `activity_documents_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_activity_id_foreign` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `transactions_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `transaction_logs`
--
ALTER TABLE `transaction_logs`
  ADD CONSTRAINT `transaction_logs_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
