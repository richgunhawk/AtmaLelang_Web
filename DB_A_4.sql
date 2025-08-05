-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2024 at 05:48 AM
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
-- Database: `kelompok4_lelang`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pengguna` bigint(20) UNSIGNED DEFAULT NULL,
  `id_penjualan` bigint(20) UNSIGNED DEFAULT NULL,
  `id_barang` bigint(20) UNSIGNED DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `id_pengguna`, `id_penjualan`, `id_barang`, `username`, `password`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, NULL, 'admin', '$2y$12$h28MNd8h8O8Y.GTy7j2U5uv4nW1sjOV8Bf4ctkszqGF9jYY95qQ.S', '2024-12-17 20:56:12', '2024-12-17 20:56:12');

-- --------------------------------------------------------

--
-- Table structure for table `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pengguna` bigint(20) UNSIGNED NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `gambar_barang` varchar(255) NOT NULL,
  `harga_barang` decimal(15,2) NOT NULL,
  `deskripsi_barang` text DEFAULT NULL,
  `waktu_mulai` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `kondisi_barang` enum('Sangat Baik','Baik','Normal','Lecet Pemakaian','Rusak') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barangs`
--

INSERT INTO `barangs` (`id`, `id_pengguna`, `nama_barang`, `gambar_barang`, `harga_barang`, `deskripsi_barang`, `waktu_mulai`, `waktu_selesai`, `kondisi_barang`, `created_at`, `updated_at`) VALUES
(1, 1, 'HP Samsung Galaxy S23', '1734468206.jpg', 12000000.00, 'Smartphone dengan fitur terbaru dan kapasitas besar.', '2024-12-17 10:30:00', '2024-12-20 22:30:00', 'Sangat Baik', NULL, NULL),
(2, 1, 'Laptop ASUS ROG Strix', '1734468227.jpg', 15000000.00, 'Laptop gaming dengan performa tinggi untuk grafis berat.', '2024-12-17 22:35:00', '2024-12-20 12:00:00', 'Sangat Baik', NULL, NULL),
(3, 1, 'Tablet iPad Pro', '1734469444.jpg', 13000000.00, 'Tablet dengan layar besar dan fitur Apple Pencil.', '2024-12-16 22:45:00', '2024-12-20 11:30:00', 'Baik', NULL, NULL),
(4, 1, 'HP Xiaomi Redmi Note 12', '1734469473.jpg', 4000000.00, 'Smartphone dengan harga terjangkau dan spesifikasi yang baik.', '2024-12-16 22:20:00', '2024-12-23 11:40:00', 'Normal', NULL, NULL),
(5, 1, 'Laptop Dell XPS 13', '1734469496.jpg', 18000000.00, 'Laptop tipis dan ringan dengan performa tinggi.', '2024-12-17 08:30:00', '2024-12-21 22:15:00', 'Sangat Baik', NULL, NULL),
(6, 1, 'Tablet Samsung Galaxy Tab S8', '1734469517.jpg', 8000000.00, 'Tablet premium dengan performa cepat dan layar AMOLED.', '2024-12-22 22:25:00', '2024-12-25 10:10:00', 'Baik', NULL, NULL),
(7, 1, 'HP Lenovo ThinkPad X1', '1734469539.jpg', 22000000.00, 'Laptop profesional dengan build quality yang tangguh.', '2024-12-23 10:10:00', '2024-12-27 23:15:00', 'Sangat Baik', NULL, NULL),
(8, 1, 'Tablet Microsoft Surface Pro 9', '1734469560.jpg', 16000000.00, 'Tablet hybrid yang dapat digunakan sebagai laptop.', '2024-12-24 14:04:00', '2024-12-28 00:00:00', 'Sangat Baik', NULL, NULL),
(9, 1, 'HP iPhone 15 Pro', '1734469578.jpg', 25000000.00, 'Smartphone premium dengan chip terbaru dan kualitas kamera terbaik.', '2024-12-26 10:55:00', '2024-12-28 15:45:00', 'Lecet Pemakaian', NULL, NULL),
(10, 1, 'Laptop Acer Predator Helios', '1734469596.jpg', 17000000.00, 'Laptop gaming dengan performa maksimal dan sistem pendingin canggih.', '2024-12-24 14:45:00', '2024-12-26 22:40:00', 'Normal', NULL, NULL),
(11, 4, 'Laptop', '1734496035.jpg', 12000000.00, 'laptop bagus', NULL, NULL, 'Baik', NULL, NULL);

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
-- Table structure for table `lelangs`
--

CREATE TABLE `lelangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_barang` bigint(20) UNSIGNED NOT NULL,
  `id_pengguna` bigint(20) UNSIGNED DEFAULT NULL,
  `current_bid` double NOT NULL,
  `tanggal_bid` datetime NOT NULL,
  `status_pemenang` varchar(255) NOT NULL,
  `gambar_barang` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lelangs`
--

INSERT INTO `lelangs` (`id`, `id_barang`, `id_pengguna`, `current_bid`, `tanggal_bid`, `status_pemenang`, `gambar_barang`, `created_at`, `updated_at`) VALUES
(12, 1, NULL, 12000000, '2024-12-18 05:04:34', 'Belum Ada', '1734468206.jpg', '2024-12-17 22:04:34', '2024-12-17 22:04:34'),
(13, 2, NULL, 15000000, '2024-12-18 05:05:41', 'Belum Ada', '1734468227.jpg', '2024-12-17 22:05:41', '2024-12-17 22:05:41'),
(14, 3, NULL, 13000000, '2024-12-18 05:05:46', 'Belum Ada', '1734469444.jpg', '2024-12-17 22:05:46', '2024-12-17 22:05:46'),
(15, 4, NULL, 4000000, '2024-12-18 05:05:56', 'Belum Ada', '1734469473.jpg', '2024-12-17 22:05:56', '2024-12-17 22:05:56'),
(16, 5, NULL, 18000000, '2024-12-18 05:06:01', 'Belum Ada', '1734469496.jpg', '2024-12-17 22:06:01', '2024-12-17 22:06:01'),
(17, 6, NULL, 8000000, '2024-12-18 05:06:09', 'Belum Ada', '1734469517.jpg', '2024-12-17 22:06:09', '2024-12-17 22:06:09'),
(21, 7, NULL, 22000000, '2024-12-18 05:06:30', 'Belum Ada', '1734469539.jpg', '2024-12-17 22:06:30', '2024-12-17 22:06:30'),
(22, 8, NULL, 16000000, '2024-12-18 05:06:35', 'Belum Ada', '1734469560.jpg', '2024-12-17 22:06:35', '2024-12-17 22:06:35'),
(23, 9, NULL, 25000000, '2024-12-18 05:06:43', 'Belum Ada', '1734469578.jpg', '2024-12-17 22:06:43', '2024-12-17 22:06:43'),
(24, 10, NULL, 17000000, '2024-12-18 05:06:48', 'Belum Ada', '1734469596.jpg', '2024-12-17 22:06:48', '2024-12-17 22:06:48'),
(25, 6, NULL, 8000000, '2024-12-18 11:24:43', 'Belum Ada', '1734469517.jpg', '2024-12-18 04:24:43', '2024-12-18 04:24:43');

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
(21, '0001_01_01_000000_create_users_table', 1),
(22, '0001_01_01_000001_create_cache_table', 1),
(23, '0001_01_01_000002_create_jobs_table', 1),
(24, '2024_10_20_162556_create_penggunas_table', 1),
(25, '2024_10_20_165054_create_barangs_table', 1),
(26, '2024_12_13_070310_create_personal_access_tokens_table', 1),
(27, '2024_12_16_141742_create_lelangs_table', 1),
(28, '2024_12_16_141742_create_pembayarans_table', 1),
(29, '2024_12_16_141743_create_penjualans_table', 1),
(30, '2024_12_16_142244_create_admins_table', 1);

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
-- Table structure for table `pembayarans`
--

CREATE TABLE `pembayarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_lelang` bigint(20) UNSIGNED NOT NULL,
  `jumlah_bayar` double NOT NULL,
  `tanggal_pembayaran` datetime NOT NULL,
  `metode_pembayaran` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penggunas`
--

CREATE TABLE `penggunas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_telp` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penggunas`
--

INSERT INTO `penggunas` (`id`, `username`, `email`, `no_telp`, `alamat`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Nama', 'nama@gmail.com', '0987654321', 'Jalan', '$2y$12$r93lqDGKp.iBcSORcPBKTOkFolYsZZN2AU.Wupqj18xfEM4cuCT1a', '2024-12-17 20:42:49', '2024-12-17 20:42:49'),
(2, 'NAME', 'name@gmail.com', '0987654321', 'Jalan', '$2y$12$yKC2b.RjJC2d1OfHScUT/uG4m387h7ennoNLUEEICSzkGgfbTrWLu', '2024-12-18 04:11:30', '2024-12-18 04:11:30'),
(4, 'Rico', 'rico@gmail.com', '0987654321', 'jalannnn', '$2y$12$WlGYtixd3O4A5b1bFqUj2.DYcuJmTXQTFo4AUtcFZmFbkRsxHMneq', '2024-12-18 04:23:03', '2024-12-18 04:23:03');

-- --------------------------------------------------------

--
-- Table structure for table `penjualans`
--

CREATE TABLE `penjualans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_barang` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Pengguna', 1, 'User API Token', '7473a864a5b3ff94fe9816d4bdcb3fc73f0fbb481f66b04af0847a900ab19f21', '[\"*\"]', '2024-12-17 21:11:25', NULL, '2024-12-17 20:42:57', '2024-12-17 21:11:25'),
(2, 'App\\Models\\Pengguna', 1, 'User API Token', 'ccbea6313e4075412e5f1061f00145d259833e9760e41df559b9aef0d7c0b1ee', '[\"*\"]', NULL, NULL, '2024-12-17 20:56:00', '2024-12-17 20:56:00'),
(3, 'App\\Models\\Admin', 1, 'Admin API Token', 'ed99780a1e323a1398a83d62aef9540ebc2a707b2afc61d2f39a3e1f5059ca28', '[\"*\"]', '2024-12-17 20:56:21', NULL, '2024-12-17 20:56:12', '2024-12-17 20:56:21'),
(4, 'App\\Models\\Pengguna', 1, 'User API Token', '29450742fcaefa2473461f5335aeca9c79d930b5c31bc4f3d58e8dae88383e80', '[\"*\"]', '2024-12-17 22:55:08', NULL, '2024-12-17 20:56:30', '2024-12-17 22:55:08'),
(5, 'App\\Models\\Pengguna', 1, 'User API Token', 'a4d1c8c3d9a8f82a72a735909444d4db53780da8dfad276850f7d71a5472b2c2', '[\"*\"]', '2024-12-17 21:17:12', NULL, '2024-12-17 21:11:37', '2024-12-17 21:17:12'),
(6, 'App\\Models\\Pengguna', 1, 'User API Token', 'c464a64ab0c31eb8f6a8d5aa18445bc5a9a5e8cc42b4701eaa2742d5369c4433', '[\"*\"]', '2024-12-17 21:31:00', NULL, '2024-12-17 21:17:22', '2024-12-17 21:31:00'),
(7, 'App\\Models\\Admin', 1, 'Admin API Token', '8952c3a631714fbb436cbb39f56df7738b3dd2badff6679de9eeb8765bba8902', '[\"*\"]', '2024-12-17 22:02:36', NULL, '2024-12-17 21:31:12', '2024-12-17 22:02:36'),
(8, 'App\\Models\\Pengguna', 1, 'User API Token', '16e9639dc4590436744d02c6d0d7b13f6e0b5c9bba511cfb07aa48cf38f26cd5', '[\"*\"]', '2024-12-17 22:02:55', NULL, '2024-12-17 22:02:51', '2024-12-17 22:02:55'),
(9, 'App\\Models\\Admin', 1, 'Admin API Token', '5d221f8fdc4bf74abd6849240d0d2e5039427301730d72f5d048dd0ba76c7e2c', '[\"*\"]', '2024-12-17 22:55:27', NULL, '2024-12-17 22:03:06', '2024-12-17 22:55:27'),
(10, 'App\\Models\\Admin', 1, 'Admin API Token', '68e9a860397dd49d340236d74a8e81204211d17d22b6558cf246835f246bce29', '[\"*\"]', NULL, NULL, '2024-12-18 04:03:59', '2024-12-18 04:03:59'),
(11, 'App\\Models\\Pengguna', 1, 'User API Token', 'd9d20c039b24326374f1cb8ac60f375c4b55c4dd643a170168119fc10bff12df', '[\"*\"]', '2024-12-18 04:07:36', NULL, '2024-12-18 04:06:22', '2024-12-18 04:07:36'),
(12, 'App\\Models\\Pengguna', 1, 'User API Token', '6206f49dcb7af8c46c1be2710e6ed89fdb9137e2164ea393ae882182746efd45', '[\"*\"]', '2024-12-18 04:09:24', NULL, '2024-12-18 04:09:20', '2024-12-18 04:09:24'),
(13, 'App\\Models\\Pengguna', 2, 'User API Token', 'f0a9c029f3fa41e36dc148c15174e9186dbe86b4ede63dff22d3e839554bdfc2', '[\"*\"]', '2024-12-18 04:11:44', NULL, '2024-12-18 04:11:40', '2024-12-18 04:11:44'),
(17, 'App\\Models\\Admin', 1, 'Admin API Token', 'c60fc67d8c6bf747a594cbb5c17fe07955e9d11ac46bb093a6caf0fb195dac64', '[\"*\"]', '2024-12-18 04:24:46', NULL, '2024-12-18 04:23:22', '2024-12-18 04:24:46'),
(18, 'App\\Models\\Pengguna', 4, 'User API Token', '210b86cfb699a050769ccee12d040e52444696b79eb285f3fa7234a4d5e6eefe', '[\"*\"]', '2024-12-18 04:27:24', NULL, '2024-12-18 04:25:05', '2024-12-18 04:27:24'),
(19, 'App\\Models\\Pengguna', 4, 'User API Token', '053d26e09589e65c8065e64ebaff682a2b72414ef861d9be91491e701f9cf49b', '[\"*\"]', '2024-12-18 04:44:14', NULL, '2024-12-18 04:44:00', '2024-12-18 04:44:14');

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
('cpacRakCZ9DeujRjt1ZTdZAej2900yQRHd7Y9an2', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiV0UyVU9GQVJTN1FhdzZxR0JDak1zZWRUT2syM2pDMWxnRjRZNW9pZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYXltZW50P2lkPXBsYWNlaG9sZGVyIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1OiJpdGVtcyI7YToyOntpOjA7YTo3OntzOjQ6ImZvdG8iO3M6MTY6ImltYWdlL2xhcHRvcC5qcGciO3M6MTE6Im5hbWFfYmFyYW5nIjtzOjc6IkxhcHRvcDMiO3M6OToiZGVza3JpcHNpIjtzOjUzMToiTG9yZW0gaXBzdW0gZG9sb3Igc2l0IGFtZXQsIGNvbnNlY3RldHVyIGFkaXBpc2NpbmcgZWxpdCwgc2VkIGRvIGVpdXNtb2QgdGVtcG9yIGluY2lkaWR1bnQgdXQgbGFib3JlIGV0IGRvbG9yZSBtYWduYSBhbGlxdWEuIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgVXQgZW5pbSBhZCBtaW5pbSB2ZW5pYW0sIHF1aXMgbm9zdHJ1ZCBleGVyY2l0YXRpb24gdWxsYW1jbyBsYWJvcmlzIG5pc2kgdXQgYWxpcXVpcCBleCBlYSBjb21tb2RvIGNvbnNlcXVhdC4KICAgICAgICAgICAgICAgICAgICAgICAgICAgIER1aXMgYXV0ZSBpcnVyZSBkb2xvciBpbiByZXByZWhlbmRlcml0IGluIHZvbHVwdGF0ZSB2ZWxpdCBlc3NlIGNpbGx1bSBkb2xvcmUgZXUgZnVnaWF0IG51bGxhIHBhcmlhdHVyLiAKICAgICAgICAgICAgICAgICAgICAgICAgICAgIEV4Y2VwdGV1ciBzaW50IG9jY2FlY2F0IGN1cGlkYXRhdCBub24gcHJvaWRlbnQsIHN1bnQgaW4gY3VscGEgcXVpIG9mZmljaWEgZGVzZXJ1bnQgbW9sbGl0IGFuaW0gaWQgZXN0IGxhYm9ydW0uIjtzOjEwOiJoYXJnYV9hd2FsIjtpOjEyMDAwMDAwO3M6Nzoia29uZGlzaSI7czo0OiJCYWlrIjtzOjk6InN0YXJ0X2JpZCI7czoxOToiMjAyNC0xMC0yMCAxNToyMDowMCI7czo3OiJlbmRfYmlkIjtzOjE5OiIyMDI0LTEwLTI3IDE0OjIwOjE1Ijt9aToxO2E6Nzp7czo0OiJmb3RvIjtzOjEyOiJpbWFnZS90di5qcGciO3M6MTE6Im5hbWFfYmFyYW5nIjtzOjM6IlR2MyI7czo5OiJkZXNrcmlwc2kiO3M6NTMxOiJMb3JlbSBpcHN1bSBkb2xvciBzaXQgYW1ldCwgY29uc2VjdGV0dXIgYWRpcGlzY2luZyBlbGl0LCBzZWQgZG8gZWl1c21vZCB0ZW1wb3IgaW5jaWRpZHVudCB1dCBsYWJvcmUgZXQgZG9sb3JlIG1hZ25hIGFsaXF1YS4gCiAgICAgICAgICAgICAgICAgICAgICAgICAgICBVdCBlbmltIGFkIG1pbmltIHZlbmlhbSwgcXVpcyBub3N0cnVkIGV4ZXJjaXRhdGlvbiB1bGxhbWNvIGxhYm9yaXMgbmlzaSB1dCBhbGlxdWlwIGV4IGVhIGNvbW1vZG8gY29uc2VxdWF0LgogICAgICAgICAgICAgICAgICAgICAgICAgICAgRHVpcyBhdXRlIGlydXJlIGRvbG9yIGluIHJlcHJlaGVuZGVyaXQgaW4gdm9sdXB0YXRlIHZlbGl0IGVzc2UgY2lsbHVtIGRvbG9yZSBldSBmdWdpYXQgbnVsbGEgcGFyaWF0dXIuIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgRXhjZXB0ZXVyIHNpbnQgb2NjYWVjYXQgY3VwaWRhdGF0IG5vbiBwcm9pZGVudCwgc3VudCBpbiBjdWxwYSBxdWkgb2ZmaWNpYSBkZXNlcnVudCBtb2xsaXQgYW5pbSBpZCBlc3QgbGFib3J1bS4iO3M6MTA6ImhhcmdhX2F3YWwiO2k6MjUwMDAwMDA7czo3OiJrb25kaXNpIjtzOjQ6IkJhaWsiO3M6OToic3RhcnRfYmlkIjtzOjE5OiIyMDI0LTEwLTI0IDE2OjMwOjEwIjtzOjc6ImVuZF9iaWQiO3M6MTk6IjIwMjQtMTAtMjUgMTA6MjU6MDAiO319fQ==', 1734497092);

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admins_id_pengguna_foreign` (`id_pengguna`),
  ADD KEY `admins_id_penjualan_foreign` (`id_penjualan`),
  ADD KEY `admins_id_barang_foreign` (`id_barang`);

--
-- Indexes for table `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barangs_id_pengguna_foreign` (`id_pengguna`);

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
-- Indexes for table `lelangs`
--
ALTER TABLE `lelangs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lelangs_id_barang_foreign` (`id_barang`),
  ADD KEY `lelangs_id_pengguna_foreign` (`id_pengguna`);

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
-- Indexes for table `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembayarans_id_lelang_foreign` (`id_lelang`);

--
-- Indexes for table `penggunas`
--
ALTER TABLE `penggunas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penjualans`
--
ALTER TABLE `penjualans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penjualans_id_barang_foreign` (`id_barang`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
-- AUTO_INCREMENT for table `lelangs`
--
ALTER TABLE `lelangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `pembayarans`
--
ALTER TABLE `pembayarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `penggunas`
--
ALTER TABLE `penggunas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `penjualans`
--
ALTER TABLE `penjualans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `admins_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `penggunas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `admins_id_penjualan_foreign` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barangs`
--
ALTER TABLE `barangs`
  ADD CONSTRAINT `barangs_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `penggunas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lelangs`
--
ALTER TABLE `lelangs`
  ADD CONSTRAINT `lelangs_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lelangs_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `penggunas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD CONSTRAINT `pembayarans_id_lelang_foreign` FOREIGN KEY (`id_lelang`) REFERENCES `lelangs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `penjualans`
--
ALTER TABLE `penjualans`
  ADD CONSTRAINT `penjualans_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `barangs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
