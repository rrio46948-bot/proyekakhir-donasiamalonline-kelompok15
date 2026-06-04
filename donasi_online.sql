-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 30, 2026 at 10:45 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `donasi_online`
--

-- --------------------------------------------------------

--
-- Table structure for table `donasi`
--

CREATE TABLE `donasi` (
  `id_donasi` int NOT NULL,
  `user_id` int NOT NULL,
  `id_kampanye` int NOT NULL,
  `kode_transaksi` varchar(100) DEFAULT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `pesan` text,
  `status` enum('pending','berhasil','gagal') DEFAULT 'pending',
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `tanggal_donasi` datetime DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `expired_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `donasi`
--

INSERT INTO `donasi` (`id_donasi`, `user_id`, `id_kampanye`, `kode_transaksi`, `nominal`, `pesan`, `status`, `metode_pembayaran`, `tanggal_donasi`, `created_at`, `updated_at`, `expired_at`) VALUES
(1, 1, 1, 'DONASI-1779111346106', 1000000.00, 'jjdcn', 'berhasil', 'BNI Virtual Account', '2026-05-18 20:35:46', '2026-05-18 13:35:46', '2026-05-18 14:19:19', NULL),
(9, 1, 1, 'DONASI-1779114066891', 689273.00, 'jknjhih', 'berhasil', 'QRIS', '2026-05-18 21:21:06', '2026-05-18 14:21:06', '2026-05-19 09:50:55', NULL),
(14, 1, 5, 'DONASI-1779715751593', 90000.00, 'hhhh', 'berhasil', 'BCA Virtual Account', '2026-05-25 20:29:11', '2026-05-25 13:29:11', '2026-05-25 13:29:28', NULL),
(15, 1, 5, 'DONASI-1779718977370', 900000.00, '', 'gagal', 'Tidak Diketahui', '2026-05-25 21:22:57', '2026-05-25 14:22:57', '2026-05-27 17:23:28', NULL),
(16, 1, 6, 'DONASI-1779724108936', 20000.00, 'semogaa', 'berhasil', 'QRIS', '2026-05-25 22:48:28', '2026-05-25 15:48:28', '2026-05-25 15:48:30', NULL),
(17, 1, 6, 'DONASI-1779724162302', 5000000.00, 'djddn', 'berhasil', 'QRIS', '2026-05-25 22:49:22', '2026-05-25 15:49:22', '2026-05-25 15:49:23', NULL),
(19, 1, 6, 'DONASI-1779766804964', 80000.00, 'dfghjk', 'berhasil', 'QRIS', '2026-05-26 10:40:04', '2026-05-26 03:40:04', '2026-05-26 04:14:07', NULL),
(20, 1, 5, 'DONASI-1779768751430', 100000.00, 'jjjw', 'berhasil', 'QRIS', '2026-05-26 11:12:31', '2026-05-26 04:12:31', '2026-05-27 16:44:24', NULL),
(21, 1, 5, 'DONASI-1779946381467', 10000.00, 'semoga semoga', 'berhasil', 'QRIS', '2026-05-28 12:33:01', '2026-05-28 05:33:01', '2026-05-28 05:33:29', NULL),
(22, 1, 5, 'DONASI-1779946459713', 100000.00, 'sdfghj', 'berhasil', 'BCA Virtual Account', '2026-05-28 12:34:19', '2026-05-28 05:34:19', '2026-05-28 05:34:25', NULL),
(24, 1, 11, 'DONASI-1780063552949', 90000.00, 'Semoga saya menjadi salah satu anggota warga lab', 'berhasil', 'BNI Virtual Account', '2026-05-29 21:05:52', '2026-05-29 14:05:52', '2026-05-29 14:05:59', NULL),
(25, 1, 13, 'DONASI-1780080942403', 20000.00, 'Semoga berkah', 'berhasil', 'Mandiri Virtual Account', '2026-05-30 01:55:42', '2026-05-29 18:55:42', '2026-05-29 18:55:47', NULL),
(26, 8, 12, 'DONASI-1780083267431', 60000000.00, 'Semoga berkah dan disembuhkan segala penyakitnya', 'berhasil', 'BCA Virtual Account', '2026-05-30 02:34:27', '2026-05-29 19:34:27', '2026-05-29 19:34:30', NULL),
(27, 8, 13, 'DONASI-1780083753637', 90000.00, 'semoga segera mendapatkan kendaraan sppg', 'berhasil', 'Mandiri Virtual Account', '2026-05-30 02:42:33', '2026-05-29 19:42:33', '2026-05-29 19:45:01', NULL),
(28, 8, 14, 'DONASI-1780095689665', 90000.00, 'semoga berkah', 'berhasil', 'QRIS', '2026-05-30 06:01:29', '2026-05-29 23:01:29', '2026-05-29 23:18:21', '2026-05-30 06:11:29'),
(29, 8, 7, 'DONASI-1780096912234', 10000.00, 'semoga berkah', 'gagal', 'Tidak Diketahui', '2026-05-30 06:21:52', '2026-05-29 23:21:52', '2026-05-29 23:29:19', '2026-05-30 06:31:52'),
(30, 8, 5, 'DONASI-1780098412173', 20000.00, 'semoga berkah', 'gagal', 'Tidak Diketahui', '2026-05-30 06:46:52', '2026-05-29 23:46:52', '2026-05-30 00:02:27', '2026-05-30 06:56:52'),
(31, 8, 11, 'DONASI-1780098451902', 10000.00, 'semoga berkah', 'berhasil', 'BCA Virtual Account', '2026-05-30 06:47:31', '2026-05-29 23:47:31', '2026-05-29 23:47:47', '2026-05-30 06:57:31'),
(32, 10, 13, 'DONASI-1780133068957', 9000000.00, 'Semoga bisa tercapai mendapatkan ambulance', 'berhasil', 'GoPay', '2026-05-30 16:24:28', '2026-05-30 09:24:28', '2026-05-30 09:26:22', '2026-05-30 16:34:28'),
(33, 10, 11, 'DONASI-1780133314928', 15000000.00, 'Semoga saya dipermudahkan segala urusannya', 'gagal', 'Tidak Diketahui', '2026-05-30 16:28:34', '2026-05-30 09:28:34', '2026-05-30 09:28:39', '2026-05-30 16:38:34'),
(37, 1, 7, 'DONASI-1780180053654', 10000.00, '', 'berhasil', 'Mandiri Virtual Account', '2026-05-31 05:27:33', '2026-05-30 22:27:33', '2026-05-30 22:27:36', '2026-05-31 05:37:33');

-- --------------------------------------------------------

--
-- Table structure for table `kampanye`
--

CREATE TABLE `kampanye` (
  `id_kampanye` int NOT NULL,
  `id_kategori` int NOT NULL,
  `judul_kampanye` varchar(200) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `target_donasi` decimal(15,2) NOT NULL,
  `dana_terkumpul` decimal(15,2) DEFAULT '0.00',
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_berakhir` date DEFAULT NULL,
  `status` enum('aktif','nonaktif','selesai') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kampanye`
--

INSERT INTO `kampanye` (`id_kampanye`, `id_kategori`, `judul_kampanye`, `slug`, `deskripsi`, `target_donasi`, `dana_terkumpul`, `gambar`, `tanggal_mulai`, `tanggal_berakhir`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Peduli Korban Gempa Bumi dan Pemulihan Hunian', 'peduli-korban-gempa-bumi-dan-pemulihan-hunian', 'Gempa bumi telah merusak rumah dan fasilitas umum yang menjadi tempat tinggal masyarakat. Dana yang terkumpul akan digunakan untuk membantu pembangunan hunian sementara, distribusi logistik, serta kebutuhan dasar bagi keluarga terdampak.', 150000000.00, 1689273.00, '6a199a3325eb9.jpg', '2026-05-17', '2026-06-05', 'aktif', '2026-05-16 17:27:15', '2026-05-30 22:41:29'),
(5, 2, 'Bantuan Darurat Korban Banjir di Jawa Timur', 'bantuan-darurat-korban-banjir-di-jawa-timur', 'Banjir yang melanda beberapa wilayah di Jawa Timur menyebabkan banyak warga kehilangan tempat tinggal dan kebutuhan pokok. Donasi akan digunakan untuk menyediakan makanan, air bersih, pakaian, selimut, obat-obatan, serta kebutuhan darurat lainnya bagi para korban.', 75000000.00, 300000.00, '6a1999d780c6e.jpg', '2026-05-25', '2026-06-06', 'aktif', '2026-05-25 13:23:31', '2026-05-30 22:41:29'),
(6, 5, 'Donasi Laptop dan Komputer untuk Sekolah', 'donasi-laptop-dan-komputer-untuk-sekolah', 'Membantu pengadaan perangkat komputer dan laptop guna mendukung pembelajaran digital di sekolah yang memiliki keterbatasan fasilitas.', 80000000.00, 5100000.00, '6a1999529de64.jpg', '2026-05-25', '2026-05-28', 'aktif', '2026-05-25 15:48:13', '2026-05-30 22:41:29'),
(7, 8, 'Bantu Kebutuhan Harian Panti Asuhan Harapan Bangsa', 'bantu-kebutuhan-harian-panti-asuhan-harapan-bangsa', 'Membantu memenuhi kebutuhan sehari-hari anak-anak panti asuhan seperti makanan, pakaian, perlengkapan mandi, dan kebutuhan sekolah agar mereka dapat hidup dengan layak dan nyaman.', 25000000.00, 10000.00, '6a19950d68c4c.jpg', '2026-05-29', '2026-07-29', 'aktif', '2026-05-29 13:30:53', '2026-05-30 22:41:29'),
(8, 8, 'Renovasi Asrama Anak Panti yang Tidak Layak', 'renovasi-asrama-anak-panti-yang-tidak-layak', 'Penggalangan dana untuk memperbaiki bangunan asrama yang mengalami kerusakan pada atap, lantai, dan fasilitas kamar agar anak-anak dapat tinggal dengan aman.', 50000000.00, 0.00, '6a19959beca1e.jpg', '2026-05-29', '2026-05-29', 'aktif', '2026-05-29 13:33:15', '2026-05-29 13:33:15'),
(9, 7, 'Santunan Bulanan untuk Anak Yatim dan Dhuafa', 'santunan-bulanan-untuk-anak-yatim-dan-dhuafa', 'Menyalurkan bantuan berupa uang santunan dan paket sembako kepada anak-anak yatim dan keluarga dhuafa yang membutuhkan.', 30000000.00, 0.00, '6a1996807f865.jpg', '2026-05-29', '2026-05-29', 'aktif', '2026-05-29 13:37:04', '2026-05-29 13:37:04'),
(10, 7, 'Program Paket Sembako Keluarga Dhuafa', 'program-paket-sembako-keluarga-dhuafa', 'Membantu keluarga kurang mampu dengan menyediakan paket sembako berisi beras, minyak goreng, gula, dan kebutuhan pokok lainnya.', 20000000.00, 0.00, '6a1996ede1334.jpg', '2026-05-29', '2026-05-29', 'aktif', '2026-05-29 13:38:53', '2026-05-29 13:38:53'),
(11, 7, 'Bantuan Pendidikan untuk Anak Yatim Berprestasi', 'bantuan-pendidikan-untuk-anak-yatim-berprestasi', 'Memberikan bantuan biaya pendidikan kepada anak-anak yatim berprestasi agar dapat melanjutkan sekolah tanpa terkendala biaya.', 35000000.00, 100000.00, '6a199759ad788.jpg', '2026-05-29', '2026-07-29', 'aktif', '2026-05-29 13:40:41', '2026-05-29 23:47:47'),
(12, 6, 'Bantuan Pengobatan Pasien Kanker', 'bantuan-pengobatan-pasien-kanker', 'Membantu biaya kemoterapi, obat-obatan, dan kebutuhan medis bagi pasien kanker yang sedang berjuang melawan penyakitnya.', 75000000.00, 60000000.00, '6a1997bf179e0.jpg', '2026-05-29', '2026-07-29', 'aktif', '2026-05-29 13:42:23', '2026-05-29 19:34:30'),
(13, 6, 'Donasi Ambulans untuk Daerah Terpencil', 'donasi-ambulans-untuk-daerah-terpencil', 'Pengadaan ambulans yang akan digunakan untuk membantu masyarakat di daerah terpencil mendapatkan akses layanan kesehatan yang lebih cepat.', 250000000.00, 9110000.00, '6a19988b07eee.jpg', '2026-05-29', '2026-07-29', 'aktif', '2026-05-29 13:45:47', '2026-05-30 22:41:29'),
(14, 5, 'Beasiswa Sekolah untuk Siswa Kurang Mampu', 'beasiswa-sekolah-untuk-siswa-kurang-mampu', 'Membantu siswa dari keluarga kurang mampu agar dapat melanjutkan pendidikan melalui program beasiswa dan bantuan biaya sekolah.', 40000000.00, 90000.00, '6a1998f5eb3e4.jpg', '2026-05-29', '2026-07-29', 'aktif', '2026-05-29 13:47:33', '2026-05-30 22:41:29');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`, `created_at`, `updated_at`) VALUES
(2, 'Bencana Alam', 'Donasi untuk korban banjir, gempa bumi, tanah longsor, kebakaran, tsunami, dan bencana alam lainnya.', '2026-05-16 17:25:31', '2026-05-29 12:54:12'),
(5, 'Pendidikan', 'Donasi untuk membantu biaya sekolah, beasiswa, perlengkapan belajar, dan pembangunan fasilitas pendidikan.', '2026-05-25 15:46:50', '2026-05-29 12:38:20'),
(6, 'Kesehatan', 'Donasi untuk pengobatan pasien, pembelian obat, biaya operasi, alat kesehatan, dan bantuan medis lainnya.\r\n', '2026-05-29 12:37:25', '2026-05-29 12:37:25'),
(7, 'Anak Yatim &amp; Dhuafa', 'Donasi khusus untuk membantu kebutuhan hidup, pendidikan, dan kesejahteraan anak yatim serta keluarga dhuafa.', '2026-05-29 12:37:56', '2026-05-29 12:37:56'),
(8, 'Panti Asuhan', 'Donasi untuk memenuhi kebutuhan anak-anak panti asuhan seperti makanan, pakaian, pendidikan, dan kesehatan.', '2026-05-29 12:54:35', '2026-05-29 12:54:35');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_donasi` int NOT NULL,
  `payment_gateway` varchar(50) DEFAULT NULL,
  `payment_type` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `va_number` varchar(100) DEFAULT NULL,
  `qr_code` text,
  `status_pembayaran` enum('pending','paid','expired','failed') DEFAULT 'pending',
  `waktu_pembayaran` datetime DEFAULT NULL,
  `expired_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_donasi`, `payment_gateway`, `payment_type`, `transaction_id`, `va_number`, `qr_code`, `status_pembayaran`, `waktu_pembayaran`, `expired_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Simulasi Gateway', 'Simulasi', 'TRX-1779111353', NULL, NULL, 'failed', '2026-05-18 20:35:53', NULL, '2026-05-18 13:35:53', '2026-05-18 13:35:53'),
(2, 1, 'Simulasi Gateway', 'Simulasi', 'TRX-1779111353', NULL, NULL, 'failed', '2026-05-18 20:35:53', NULL, '2026-05-18 13:35:53', '2026-05-18 13:35:53'),
(7, 1, 'Simulasi Gateway', 'BNI Virtual Account', 'TRX-1779113959778', NULL, NULL, 'paid', '2026-05-18 21:19:19', NULL, '2026-05-18 14:19:19', '2026-05-18 14:19:19'),
(12, 9, 'Simulasi Gateway', 'QRIS', 'TRX-1779184255473', NULL, NULL, 'paid', '2026-05-19 16:50:55', NULL, '2026-05-19 09:50:55', '2026-05-19 09:50:55'),
(20, 14, 'Simulasi Gateway', 'BCA Virtual Account', 'TRX-1779715768431', NULL, NULL, 'paid', '2026-05-25 20:29:28', NULL, '2026-05-25 13:29:28', '2026-05-25 13:29:28'),
(21, 16, 'Simulasi Gateway', 'QRIS', 'TRX-1779724110611', NULL, NULL, 'paid', '2026-05-25 22:48:30', NULL, '2026-05-25 15:48:30', '2026-05-25 15:48:30'),
(22, 17, 'Simulasi Gateway', 'QRIS', 'TRX-1779724163102', NULL, NULL, 'paid', '2026-05-25 22:49:23', NULL, '2026-05-25 15:49:23', '2026-05-25 15:49:23'),
(23, 17, 'Simulasi Gateway', 'QRIS', 'TRX-1779724168636', NULL, NULL, 'paid', '2026-05-25 22:49:28', NULL, '2026-05-25 15:49:28', '2026-05-25 15:49:28'),
(25, 19, 'Simulasi Gateway', 'Tidak Diketahui', 'TRX-1779766969578', NULL, NULL, 'failed', '2026-05-26 10:42:49', NULL, '2026-05-26 03:42:49', '2026-05-26 03:42:49'),
(26, 19, 'Simulasi Gateway', 'QRIS', 'TRX-1779766976847', NULL, NULL, 'paid', '2026-05-26 10:42:56', NULL, '2026-05-26 03:42:56', '2026-05-26 03:42:56'),
(27, 19, 'Simulasi Gateway', 'Tidak Diketahui', 'TRX-1779767242498', NULL, NULL, 'failed', '2026-05-26 10:47:22', NULL, '2026-05-26 03:47:22', '2026-05-26 03:47:22'),
(28, 20, 'Simulasi Gateway', 'QRIS', 'TRX-1779768752985', NULL, NULL, 'paid', '2026-05-26 11:12:32', NULL, '2026-05-26 04:12:32', '2026-05-26 04:12:32'),
(29, 20, 'Simulasi Gateway', 'Tidak Diketahui', 'TRX-1779768775712', NULL, NULL, 'failed', '2026-05-26 11:12:55', NULL, '2026-05-26 04:12:55', '2026-05-26 04:12:55'),
(30, 20, 'Simulasi Gateway', 'QRIS', 'TRX-1779768809280', NULL, NULL, 'paid', '2026-05-26 11:13:29', NULL, '2026-05-26 04:13:29', '2026-05-26 04:13:29'),
(31, 20, 'Simulasi Gateway', 'QRIS', 'TRX-1779768811707', NULL, NULL, 'paid', '2026-05-26 11:13:31', NULL, '2026-05-26 04:13:31', '2026-05-26 04:13:31'),
(32, 19, 'Simulasi Gateway', 'QRIS', 'TRX-1779768847857', NULL, NULL, 'paid', '2026-05-26 11:14:07', NULL, '2026-05-26 04:14:07', '2026-05-26 04:14:07'),
(33, 20, 'Simulasi Gateway', 'GoPay', 'TRX-1779887898400', NULL, NULL, 'paid', '2026-05-27 20:18:18', NULL, '2026-05-27 13:18:18', '2026-05-27 13:18:18'),
(34, 20, 'Simulasi Gateway', 'QRIS', 'TRX-1779900264329', NULL, NULL, 'paid', '2026-05-27 23:44:24', NULL, '2026-05-27 16:44:24', '2026-05-27 16:44:24'),
(35, 15, 'Simulasi Gateway', 'Tidak Diketahui', 'TRX-1779902608231', NULL, NULL, 'failed', '2026-05-28 00:23:28', NULL, '2026-05-27 17:23:28', '2026-05-27 17:23:28'),
(36, 21, 'Simulasi Gateway', 'GoPay', 'TRX-1779946390277', NULL, NULL, 'paid', '2026-05-28 12:33:10', NULL, '2026-05-28 05:33:10', '2026-05-28 05:33:10'),
(37, 21, 'Simulasi Gateway', 'QRIS', 'TRX-1779946409253', NULL, NULL, 'paid', '2026-05-28 12:33:29', NULL, '2026-05-28 05:33:29', '2026-05-28 05:33:29'),
(38, 22, 'Simulasi Gateway', 'BCA Virtual Account', 'TRX-1779946465127', NULL, NULL, 'paid', '2026-05-28 12:34:25', NULL, '2026-05-28 05:34:25', '2026-05-28 05:34:25'),
(39, 24, 'Simulasi Gateway', 'BNI Virtual Account', 'TRX-1780063559245', NULL, NULL, 'paid', '2026-05-29 21:05:59', NULL, '2026-05-29 14:05:59', '2026-05-29 14:05:59'),
(40, 25, 'Simulasi Gateway', 'Mandiri Virtual Account', 'TRX-1780080947983', NULL, NULL, 'paid', '2026-05-30 01:55:47', NULL, '2026-05-29 18:55:47', '2026-05-29 18:55:47'),
(41, 26, 'Simulasi Gateway', 'BCA Virtual Account', 'TRX-1780083270654', NULL, NULL, 'paid', '2026-05-30 02:34:30', NULL, '2026-05-29 19:34:30', '2026-05-29 19:34:30'),
(42, 27, 'Simulasi Gateway', 'GoPay', 'TRX-1780083762828', NULL, NULL, 'paid', '2026-05-30 02:42:42', NULL, '2026-05-29 19:42:42', '2026-05-29 19:42:42'),
(43, 27, 'Simulasi Gateway', 'Tidak Diketahui', 'TRX-1780083772488', NULL, NULL, 'failed', '2026-05-30 02:42:52', NULL, '2026-05-29 19:42:52', '2026-05-29 19:42:52'),
(44, 27, 'Simulasi Gateway', 'BCA Virtual Account', 'TRX-1780083797249', NULL, NULL, 'paid', '2026-05-30 02:43:17', NULL, '2026-05-29 19:43:17', '2026-05-29 19:43:17'),
(45, 27, 'Simulasi Gateway', 'Tidak Diketahui', 'TRX-1780083806432', NULL, NULL, 'failed', '2026-05-30 02:43:26', NULL, '2026-05-29 19:43:26', '2026-05-29 19:43:26'),
(46, 27, 'Simulasi Gateway', 'QRIS', 'TRX-1780083821951', NULL, NULL, 'paid', '2026-05-30 02:43:41', NULL, '2026-05-29 19:43:41', '2026-05-29 19:43:41'),
(47, 27, 'Simulasi Gateway', 'Tidak Diketahui', 'TRX-1780083873402', NULL, NULL, 'failed', '2026-05-30 02:44:33', NULL, '2026-05-29 19:44:33', '2026-05-29 19:44:33'),
(48, 27, 'Simulasi Gateway', 'Mandiri Virtual Account', 'TRX-1780083901291', NULL, NULL, 'paid', '2026-05-30 02:45:01', NULL, '2026-05-29 19:45:01', '2026-05-29 19:45:01'),
(49, 28, 'Simulasi Gateway', 'QRIS', 'TRX-1780096701202', NULL, NULL, 'paid', '2026-05-30 06:18:21', NULL, '2026-05-29 23:18:21', '2026-05-29 23:18:21'),
(50, 29, 'Simulasi Gateway', 'Tidak Diketahui', 'TRX-1780097359149', NULL, NULL, 'failed', '2026-05-30 06:29:19', NULL, '2026-05-29 23:29:19', '2026-05-29 23:29:19'),
(51, 31, 'Simulasi Gateway', 'BCA Virtual Account', 'TRX-1780098467603', NULL, NULL, 'paid', '2026-05-30 06:47:47', NULL, '2026-05-29 23:47:47', '2026-05-29 23:47:47'),
(52, 30, 'Simulasi Gateway', 'Tidak Diketahui', 'TRX-1780099347385', NULL, NULL, 'failed', '2026-05-30 07:02:27', NULL, '2026-05-30 00:02:27', '2026-05-30 00:02:27'),
(53, 32, 'Simulasi Gateway', 'GoPay', 'TRX-1780133182440', NULL, NULL, 'paid', '2026-05-30 16:26:22', NULL, '2026-05-30 09:26:22', '2026-05-30 09:26:22'),
(54, 33, 'Simulasi Gateway', 'Tidak Diketahui', 'TRX-1780133319610', NULL, NULL, 'failed', '2026-05-30 16:28:39', NULL, '2026-05-30 09:28:39', '2026-05-30 09:28:39'),
(58, 37, 'Simulasi Gateway', 'Mandiri Virtual Account', 'TRX-1780180056857', NULL, NULL, 'paid', '2026-05-31 05:27:36', NULL, '2026-05-30 22:27:36', '2026-05-30 22:27:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` enum('aktif','blokir') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `no_hp`, `alamat`, `role`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Farrell Danendra', 'admin@gmail.com', '$2y$10$FRbQexFrS83h.YFhtIfSieALurybMsb004EdLhYRxS1n/pVn41kmu', '0857123456', 'Sidoarjo, Jawa Timur', 'admin', '2026-05-16 16:58:45', '2026-05-28 06:05:49', 'aktif'),
(2, 'Arby Danendra', 'arby@gmail.com', '$2y$10$8DJDoNyWJ6yMwLG3lP4hM.olgzdx2tiPZmK0heZq2Hwv15h6bvm9W', '0123456789', 'Nganjuk, Jawa Timur', 'user', '2026-05-16 17:00:09', '2026-05-26 14:11:57', 'aktif'),
(3, 'Rezaldhi Satrio Pradana', 'rio@gmail.com', '$2y$10$oBfiKauuW0cAssdFJoTsq.QE4qiyPQfNBJfqBtqCucRoYOyusZ.96', '085600822961', 'kamal', 'user', '2026-05-19 09:57:10', '2026-05-26 14:06:41', 'aktif'),
(4, 'Farrell Danendra ', 'farrell@gmail.com', '$2y$10$XHWgAu2Smpy7ks9nTs5PLe6ycAof.tVqS4KBB6iiyJ3/Njw8VzswW', '234567890', 'darjo', 'admin', '2026-05-25 16:16:59', '2026-05-26 14:13:29', 'blokir'),
(8, 'asbak', 'asbak@gmail.com', '$2y$10$Pxn82xMCC1p/ioqiuREgq.dK1AMzI9ZLCtc7O.dbmDRo0OARZTc.q', '92929229', 'jdjdj', 'user', '2026-05-28 08:00:28', '2026-05-30 09:33:55', 'aktif'),
(10, 'Budi', 'budi@gmail.com', '$2y$10$jWBmdLWEypKM8xORa0dU0.n66vLZMKoE91aoFL9HcX/eCykwQgxl6', '08571234567', 'Kamal Indah, Nganjuk, Jawa Selatan', 'user', '2026-05-30 09:21:41', '2026-05-30 09:33:58', 'blokir');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `donasi`
--
ALTER TABLE `donasi`
  ADD PRIMARY KEY (`id_donasi`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `id_kampanye` (`id_kampanye`);

--
-- Indexes for table `kampanye`
--
ALTER TABLE `kampanye`
  ADD PRIMARY KEY (`id_kampanye`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_donasi` (`id_donasi`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `donasi`
--
ALTER TABLE `donasi`
  MODIFY `id_donasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `kampanye`
--
ALTER TABLE `kampanye`
  MODIFY `id_kampanye` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `donasi`
--
ALTER TABLE `donasi`
  ADD CONSTRAINT `donasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `donasi_ibfk_2` FOREIGN KEY (`id_kampanye`) REFERENCES `kampanye` (`id_kampanye`) ON DELETE CASCADE;

--
-- Constraints for table `kampanye`
--
ALTER TABLE `kampanye`
  ADD CONSTRAINT `kampanye_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_donasi`) REFERENCES `donasi` (`id_donasi`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
