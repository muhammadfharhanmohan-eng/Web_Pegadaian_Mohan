-- Pegadaian Mohan — Laravel 13 SQL Dump (phpMyAdmin Ready)
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

CREATE DATABASE IF NOT EXISTS `pegadaian_mohan` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pegadaian_mohan`;

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'petugas',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin Pegadaian Mohan', 'admin@pegadaianmohan.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW(), NOW());

CREATE TABLE `tb_users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_petugas` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `jabatan` varchar(80) NOT NULL DEFAULT 'Penaksir',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tb_users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tb_users` (`id`, `nama_petugas`, `email`, `password`, `jabatan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Moll Penaksir', 'moll@pegadaianmohan.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kepala Cabang', 1, NOW(), NOW());

CREATE TABLE `layanans` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_layanan` varchar(20) NOT NULL,
  `nama_layanan` varchar(120) NOT NULL,
  `kategori_barang` varchar(80) NOT NULL,
  `bunga_persen` decimal(5,2) NOT NULL DEFAULT 1.20,
  `tenor_hari` int(11) NOT NULL DEFAULT 120,
  `ltv_persen` decimal(5,2) NOT NULL DEFAULT 85.00,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `layanans_kode_layanan_unique` (`kode_layanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `layanans` (`id`, `kode_layanan`, `nama_layanan`, `kategori_barang`, `bunga_persen`, `tenor_hari`, `ltv_persen`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'KCA-EMS', 'Gadai Emas Reguler Mohan', 'Logam Mulia & Perhiasan', 1.15, 120, 90.00, 'Pinjaman cepat berbasis emas batangan dan perhiasan.', NOW(), NOW()),
(2, 'KRE-ELK', 'Gadai Elektronik & Gadget', 'Smartphone & Laptop', 1.50, 60, 70.00, 'Taksiran unit layak pakai lengkap dengan charger/nota.', NOW(), NOW()),
(3, 'KPK-BKP', 'Gadai BPKB Kendaraan', 'Motor & Mobil', 1.00, 180, 80.00, 'Pembiayaan berbasis BPKB asli dan STNK aktif.', NOW(), NOW());

CREATE TABLE `pelanggans` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nik` varchar(16) NOT NULL,
  `nama_lengkap` varchar(120) NOT NULL,
  `no_hp` varchar(25) NOT NULL,
  `alamat` text NOT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pelanggans_nik_unique` (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pelanggans` (`id`, `nik`, `nama_lengkap`, `no_hp`, `alamat`, `pekerjaan`, `created_at`, `updated_at`) VALUES
(1, '1271012001990001', 'Rizky Pratama', '081260001122', 'Jl. Jamin Ginting No. 45, Medan', 'Wiraswasta', NOW(), NOW()),
(2, '1271025504010002', 'Siti Rahmah', '085270003344', 'Jl. Cemara No. 18, Medan', 'Karyawan Swasta', NOW(), NOW());

CREATE TABLE `transaksis` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_sbg` varchar(40) NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `layanan_id` bigint(20) UNSIGNED NOT NULL,
  `nama_barang` varchar(160) NOT NULL,
  `berat_gram` decimal(8,2) NOT NULL DEFAULT 0.00,
  `nilai_taksiran` decimal(15,2) NOT NULL,
  `pinjaman_pokok` decimal(15,2) NOT NULL,
  `estimasi_sewa_modal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tanggal_gadai` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `status` enum('aktif','lunas','jatuh_tempo','lelang') NOT NULL DEFAULT 'aktif',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaksis_no_sbg_unique` (`no_sbg`),
  KEY `transaksis_pelanggan_id_foreign` (`pelanggan_id`),
  KEY `transaksis_layanan_id_foreign` (`layanan_id`),
  CONSTRAINT `transaksis_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transaksis_layanan_id_foreign` FOREIGN KEY (`layanan_id`) REFERENCES `layanans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `transaksis` (`id`, `no_sbg`, `pelanggan_id`, `layanan_id`, `nama_barang`, `berat_gram`, `nilai_taksiran`, `pinjaman_pokok`, `estimasi_sewa_modal`, `tanggal_gadai`, `tanggal_jatuh_tempo`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 'SBG-MHN-20261222-A101', 1, 1, 'Gelang Emas 24K Antam', 10.50, 15000000.00, 13000000.00, 149500.00, '2026-12-01', '2027-03-31', 'aktif', 'Segel aman, lulus uji karat', NOW(), NOW()),
(2, 'SBG-MHN-20261222-B202', 2, 2, 'Laptop ASUS Vivobook 14', 0.00, 6500000.00, 4200000.00, 63000.00, '2026-10-10', '2026-12-09', 'jatuh_tempo', 'Sudah dihubungi via WA', NOW(), NOW());

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
