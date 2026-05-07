-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table raport.guru
CREATE TABLE IF NOT EXISTS `guru` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `nip` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `mapel` varchar(50) DEFAULT NULL,
  `alamat` text,
  `tanggal_lahir` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nip` (`nip`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `guru_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.guru: ~9 rows (approximately)
INSERT INTO `guru` (`id`, `user_id`, `nip`, `nama_lengkap`, `mapel`, `alamat`, `tanggal_lahir`) VALUES
	(7, 9, '1093756382', 'Indriyani', 'BIN01', 'Sukakarya', '2001-04-10'),
	(9, 14, '1029374628484', 'Firhan Nur Akbar', 'SBD01', 'Madiun', '2000-06-08'),
	(10, 15, '103846234729', 'Ninik Maslukha', 'IPA01', 'Jombang', '2000-02-17'),
	(11, 16, '10926364727', 'Rizal', 'TIK01', 'Pasuruan', '1999-07-15'),
	(12, 17, '10983647346', 'Lilik Himawan', 'BIG01', 'Jombang', '2001-08-15'),
	(13, 18, '109287437641', 'Gusti Pramugara', 'PAI01', 'Madura', '1987-07-15'),
	(14, 19, '19838734212', 'Aldi Prayoga', 'PJK01', 'Sumatera Selatan', '2002-11-15'),
	(16, 33, '8973286146', 'Danan Bagus Wijayanto', 'IPS01', 'Sidoarjo', '1999-02-10');

-- Dumping structure for table raport.jadwal_mengajar
CREATE TABLE IF NOT EXISTS `jadwal_mengajar` (
  `id_jadwal` int NOT NULL AUTO_INCREMENT,
  `id_guru` int DEFAULT NULL,
  `id_kelas` int DEFAULT NULL,
  `id_mapel` int DEFAULT NULL,
  `id_semester` int DEFAULT NULL,
  `id_tahun_ajaran` int DEFAULT NULL,
  `hari` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jadwal`),
  KEY `id_guru` (`id_guru`),
  KEY `id_kelas` (`id_kelas`),
  KEY `id_mapel` (`id_mapel`),
  KEY `id_semester` (`id_semester`),
  KEY `fk_jadwal_tahun` (`id_tahun_ajaran`),
  CONSTRAINT `fk_jadwal_tahun` FOREIGN KEY (`id_tahun_ajaran`) REFERENCES `tahun_ajaran` (`id`),
  CONSTRAINT `jadwal_mengajar_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id`),
  CONSTRAINT `jadwal_mengajar_ibfk_2` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`),
  CONSTRAINT `jadwal_mengajar_ibfk_3` FOREIGN KEY (`id_mapel`) REFERENCES `mapel` (`id_mapel`),
  CONSTRAINT `jadwal_mengajar_ibfk_4` FOREIGN KEY (`id_semester`) REFERENCES `semester` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.jadwal_mengajar: ~3 rows (approximately)
INSERT INTO `jadwal_mengajar` (`id_jadwal`, `id_guru`, `id_kelas`, `id_mapel`, `id_semester`, `id_tahun_ajaran`, `hari`, `created_at`, `updated_at`) VALUES
	(6, 7, 4, 2, 1, 3, 'Selasa', '2025-09-12 03:28:27', '2025-09-15 04:48:38'),
	(8, 9, 2, 8, 1, 3, 'Rabu', '2025-09-15 11:41:37', '2025-09-15 11:41:37'),
	(10, 10, 4, 3, 1, 3, 'Rabu', '2025-09-15 11:46:11', '2025-09-15 11:46:11');

-- Dumping structure for table raport.kelas
CREATE TABLE IF NOT EXISTS `kelas` (
  `id_kelas` int NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(50) NOT NULL,
  `tingkat` int NOT NULL,
  `id_wali_kelas` int DEFAULT NULL,
  PRIMARY KEY (`id_kelas`),
  KEY `id_wali_kelas` (`id_wali_kelas`),
  CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`id_wali_kelas`) REFERENCES `guru` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.kelas: ~7 rows (approximately)
INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `tingkat`, `id_wali_kelas`) VALUES
	(1, 'Kelas 1', 1, 7),
	(2, 'Kelas 2', 2, 9),
	(4, 'Kelas 4', 4, 10),
	(5, 'Kelas 5', 5, 11),
	(10, 'Kelas 3A', 0, 13),
	(11, 'Kelas 3B', 0, 12),
	(12, 'Kelas 6', 0, 14);

-- Dumping structure for table raport.mapel
CREATE TABLE IF NOT EXISTS `mapel` (
  `id_mapel` int NOT NULL AUTO_INCREMENT,
  `kode_mapel` varchar(10) NOT NULL,
  `nama_mapel` varchar(100) NOT NULL,
  `kkm` int NOT NULL DEFAULT '75',
  PRIMARY KEY (`id_mapel`),
  UNIQUE KEY `kode_mapel` (`kode_mapel`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.mapel: ~10 rows (approximately)
INSERT INTO `mapel` (`id_mapel`, `kode_mapel`, `nama_mapel`, `kkm`) VALUES
	(2, 'BIN01', 'Bahasa Indonesia', 80),
	(3, 'BIG01', 'Bahasa Inggris', 75),
	(4, 'IPA01', 'Ilmu Pengetahuan Alam', 75),
	(5, 'IPS01', 'Ilmu Pengetahuan Sosial', 75),
	(6, 'PKN01', 'Pendidikan Kewarganegaraan', 75),
	(7, 'PAI01', 'Pendidikan Agama Islam', 75),
	(8, 'SBD01', 'Seni Budaya', 75),
	(9, 'PJK01', 'Pendidikan Jasmani, Olahraga, dan Kesehatan', 75),
	(10, 'TIK01', 'Teknologi Informasi dan Komunikasi', 75),
	(11, 'F380MO', 'Sains', 60);

-- Dumping structure for table raport.nilai
CREATE TABLE IF NOT EXISTS `nilai` (
  `id_nilai` int NOT NULL AUTO_INCREMENT,
  `id_jadwal` int DEFAULT NULL,
  `id_siswa` int NOT NULL,
  `id_mapel` int NOT NULL,
  `id_guru` int NOT NULL,
  `tahun_ajaran` varchar(9) NOT NULL,
  `semester` enum('1','2') NOT NULL,
  `nilai_tugas` decimal(5,2) DEFAULT '0.00',
  `nilai_uts` decimal(5,2) DEFAULT '0.00',
  `nilai_uas` decimal(5,2) DEFAULT '0.00',
  `catatan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_nilai`),
  KEY `id_siswa` (`id_siswa`),
  KEY `id_mapel` (`id_mapel`),
  KEY `id_guru` (`id_guru`),
  CONSTRAINT `nilai_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`),
  CONSTRAINT `nilai_ibfk_2` FOREIGN KEY (`id_mapel`) REFERENCES `mapel` (`id_mapel`),
  CONSTRAINT `nilai_ibfk_3` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.nilai: ~5 rows (approximately)
INSERT INTO `nilai` (`id_nilai`, `id_jadwal`, `id_siswa`, `id_mapel`, `id_guru`, `tahun_ajaran`, `semester`, `nilai_tugas`, `nilai_uts`, `nilai_uas`, `catatan`, `created_at`, `updated_at`) VALUES
	(1, 6, 2, 2, 7, '3', '1', 90.00, 80.00, 10.00, 'Baik Sekali', '2025-09-13 15:32:41', '2026-01-25 02:04:36'),
	(2, 8, 5, 8, 9, '3', '1', 0.00, 0.00, 0.00, NULL, '2025-09-15 11:41:37', '2025-09-15 11:45:02'),
	(3, 8, 6, 8, 9, '3', '1', 0.00, 0.00, 0.00, NULL, '2025-09-15 11:41:37', '2025-09-15 11:45:06'),
	(4, 10, 11, 3, 10, '3', '1', 0.00, 0.00, 0.00, NULL, '2025-09-15 11:46:11', '2025-09-15 11:46:11'),
	(5, 10, 12, 3, 10, '3', '1', 0.00, 0.00, 0.00, NULL, '2025-09-15 11:46:11', '2025-09-15 11:46:11');

-- Dumping structure for table raport.riwayat_kelas
CREATE TABLE IF NOT EXISTS `riwayat_kelas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_siswa` int NOT NULL,
  `id_kelas` int NOT NULL,
  `id_tahun_ajaran` int NOT NULL,
  `id_wali_kelas` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.riwayat_kelas: ~10 rows (approximately)
INSERT INTO `riwayat_kelas` (`id`, `id_siswa`, `id_kelas`, `id_tahun_ajaran`, `id_wali_kelas`, `created_at`, `updated_at`) VALUES
	(1, 2, 4, 1, 9, '2025-09-15 00:35:37', '2025-09-15 08:36:45'),
	(2, 2, 5, 3, 9, '2025-09-15 03:21:35', '2025-09-15 08:48:01'),
	(3, 5, 2, 3, NULL, '2025-09-15 03:39:42', '2025-09-15 12:01:49'),
	(4, 6, 2, 3, NULL, '2025-09-15 03:40:42', '2025-09-15 12:01:51'),
	(5, 7, 10, 3, NULL, '2025-09-15 03:41:17', '2025-09-15 12:01:41'),
	(6, 8, 10, 3, NULL, '2025-09-15 03:41:48', '2025-09-15 12:01:44'),
	(7, 9, 11, 3, NULL, '2025-09-15 03:42:32', '2025-09-15 12:01:28'),
	(8, 10, 11, 3, NULL, '2025-09-15 03:44:24', '2025-09-15 12:01:33'),
	(9, 11, 4, 3, 10, '2025-09-15 03:45:05', '2025-09-15 11:58:45'),
	(10, 12, 4, 3, 10, '2025-09-15 03:45:42', '2025-09-15 11:58:50');

-- Dumping structure for table raport.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_role` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_role` (`nama_role`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.roles: ~3 rows (approximately)
INSERT INTO `roles` (`id`, `nama_role`) VALUES
	(1, 'admin'),
	(2, 'guru'),
	(3, 'siswa');

-- Dumping structure for table raport.semester
CREATE TABLE IF NOT EXISTS `semester` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `status` enum('active','nonactive') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.semester: ~2 rows (approximately)
INSERT INTO `semester` (`id`, `nama`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Ganjil', 'active', '2025-09-10 00:42:27', NULL),
	(2, 'Genap', 'nonactive', '2025-09-10 00:42:43', NULL);

-- Dumping structure for table raport.siswa
CREATE TABLE IF NOT EXISTS `siswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `alamat` text,
  `tanggal_lahir` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nis` (`nis`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.siswa: ~9 rows (approximately)
INSERT INTO `siswa` (`id`, `user_id`, `nis`, `nama_lengkap`, `kelas`, `alamat`, `tanggal_lahir`) VALUES
	(2, 12, '927473461', 'Bella Sadewo', '5', 'Dharma Sakti', '2016-02-03'),
	(3, 20, '108483487243', 'Imam', '1', 'Jombang', '2015-03-23'),
	(4, 21, '298792911433', 'Andri', '1', 'Jombang', '2015-06-15'),
	(5, 22, '198234789', 'Aldi', '2', 'Jombang', '2015-08-15'),
	(6, 23, '8723987324', 'Ardi', '2', 'Jombang', '2016-01-15'),
	(7, 24, '894798427', 'Zaki', '10', 'Jombang', '2015-09-15'),
	(8, 25, '987432198', 'Latif', '10', 'Jombang', '2015-10-15'),
	(9, 26, '97439847', 'Arif', '11', 'Jombang', '2015-12-15'),
	(10, 27, '984718246', 'Naufal', '11', 'Jombang', '2015-11-15'),
	(11, 28, '98147987', 'Anggi', '4', 'Jombang', '2016-06-15'),
	(12, 29, '874987349', 'Udin', '4', 'Jombang', '2016-05-15');

-- Dumping structure for table raport.tahun_ajaran
CREATE TABLE IF NOT EXISTS `tahun_ajaran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `start_year` varchar(255) DEFAULT NULL,
  `end_year` varchar(255) DEFAULT NULL,
  `status` enum('active','nonactive') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.tahun_ajaran: ~1 rows (approximately)
INSERT INTO `tahun_ajaran` (`id`, `start_year`, `end_year`, `status`, `created_at`, `updated_at`) VALUES
	(1, '2024', '2025', 'nonactive', NULL, NULL),
	(3, '2025', '2026', 'active', NULL, NULL),
	(4, '2026', '2027', 'active', NULL, NULL);

-- Dumping structure for table raport.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table raport.users: ~21 rows (approximately)
INSERT INTO `users` (`id`, `username`, `password`, `role_id`, `created_at`, `updated_at`) VALUES
	(1, 'arya1410', '$2y$10$u7aWb8jvcPcyNpPRKsH65uLjpIif8NQIa8em8FY8aFvL1E6Shp0bu', 2, '2025-09-08 07:05:31', '2025-09-08 07:05:31'),
	(3, 'admin123', '$2y$10$l44iSRQNrVHYsAy/ouHws.XGlEhaxo2/UmGWrVF/DZS6u0w0e0p86', 1, '2025-09-08 08:25:35', '2025-09-08 08:25:35'),
	(9, 'indri', '$2y$10$NxZYOZ/8kJw/dJjYbLTsdumJGEvcqrMfuz9oEdJ2C12NWo6wH4N5W', 2, '2025-09-09 06:50:47', '2025-09-09 06:50:47'),
	(12, 'bella123', '$2y$10$mZNeu62Z6wcHFplbaekhq.TSipb7z./99B6/x6hCBE13lgx6X2LTq', 3, '2025-09-09 08:32:55', '2025-09-09 08:32:55'),
	(14, 'firhannur12', '$2y$10$hncGlPPhvoL8wBs7.uGd6uKypLtGJfPITjFqbQOYmzwJiReVum4Ti', 2, '2025-09-15 01:50:22', '2025-09-15 01:50:22'),
	(15, 'ninik123', '$2y$10$QRLYVMXKnEFOq7FjBEfw0.VomqpSyfnP6Ev3P4LcG6Jnr9IetpBem', 2, '2025-09-15 01:51:46', '2025-09-15 01:51:46'),
	(16, 'rizal123', '$2y$10$SZWTDJt34AmH1ICM1077WO2dXF1GRT4AlYge35Ypz9ypyXZ93r0du', 2, '2025-09-15 01:55:20', '2025-09-15 01:55:20'),
	(17, 'lilik123', '$2y$10$NlJt.EetoIa53BWI9BaRMeV28EM8JwDB7VsMhgPbRnx9dsyzPbxsW', 2, '2025-09-15 02:02:37', '2025-09-15 02:02:37'),
	(18, 'gusti123', '$2y$10$38jfT1kZa12Kxm8RjOthfuNuR7sH4Skm4iGTlXPLLv8NKsC3rmeMC', 2, '2025-09-15 02:03:34', '2025-09-15 02:03:34'),
	(19, 'aldi123', '$2y$10$tz3jFVAHFiLBX98zgs3CV.64rX3sZ/8uOkxtCKSrciaC15fz/pb76', 2, '2025-09-15 02:05:51', '2025-09-15 02:05:51'),
	(20, 'imam123', '$2y$10$a/eVXM9GEoGlGw9DjMy8heDfr7.craRWcOCzCcesGFjdZUZplSbBu', 3, '2025-09-15 03:36:27', '2025-09-15 03:36:27'),
	(21, 'andri123', '$2y$10$jm3LCAWegwc6fKe6TWt0duOjDOKrso1XMVhyJvYl6YPf7vVU5.Fii', 3, '2025-09-15 03:37:05', '2025-09-15 03:37:05'),
	(22, 'aldiku123', '$2y$10$FNdlISi8FUpQU82IZ5Hz4eM9g5bTeFW4FL35pMpXt8DhdGoNXDUC2', 3, '2025-09-15 03:39:42', '2025-09-15 03:39:42'),
	(23, 'ardi123', '$2y$10$MpoaKTLghjg9JgcD1OmV2uAB4dln/jkWdfPhp3GzCm3FBRbrP1iHW', 3, '2025-09-15 03:40:42', '2025-09-15 03:40:42'),
	(24, 'jeki123', '$2y$10$sZ8QSgbGJp.Pi9YbFxy0fOXEaU5FXRWplI0ehs/2FrQC5YyAFpaOe', 3, '2025-09-15 03:41:17', '2025-09-15 03:41:17'),
	(25, 'latif123', '$2y$10$bqPd/0ypIhuVTcjPfYFuwORS9lWOBmkMlAb.NCfWdGfYdaKPM.4Tu', 3, '2025-09-15 03:41:48', '2025-09-15 03:41:48'),
	(26, 'arif123', '$2y$10$KOTE/bTDcqYwzYruoOOHNesgxk2ky4yo7caJMyZdSrYePFejZoaTS', 3, '2025-09-15 03:42:32', '2025-09-15 03:42:32'),
	(27, 'naufal123', '$2y$10$sZa3.zdWZMK/YgCu8JT10u3Qf9FbilgB5BYkYYCp2WUAqQ02h700C', 3, '2025-09-15 03:44:24', '2025-09-15 03:44:24'),
	(28, 'anggi123', '$2y$10$xOhF1XgabvlXquJ/63QA7egjlUQo7U8raD.QSaBDDoEFHEc1OIciO', 3, '2025-09-15 03:45:05', '2025-09-15 03:45:05'),
	(29, 'udin123', '$2y$10$8OcmTLyR2mXBqpZCG6xGZuoZxcIAszzgnqNTpAwe7iyLbikrYNVtu', 3, '2025-09-15 03:45:42', '2025-09-15 03:45:42'),
	(33, 'danan123', '$2y$10$580fPieTCI8jO293OuDSruYmXgcdIHcLt4v0L8WxkoYoZHPuIC2UO', 2, '2026-01-25 01:53:53', '2026-01-25 01:53:53');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
