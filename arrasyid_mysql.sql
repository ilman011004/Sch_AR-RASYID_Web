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


-- Dumping database structure for arrasyid_mysql


-- Dumping structure for table arrasyid_mysql.advantages
DROP TABLE IF EXISTS `advantages`;
CREATE TABLE IF NOT EXISTS `advantages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint unsigned NOT NULL,
  `icon` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `advantages_school_id_foreign` (`school_id`),
  CONSTRAINT `advantages_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.advantages: ~0 rows (approximately)
INSERT INTO `advantages` (`id`, `school_id`, `icon`, `title`, `description`, `sort`, `created_at`, `updated_at`) VALUES
	(1, 2, '📖', 'Pembelajaran berkualitas', '[CONTOH] Jelaskan keunggulan pertama.', 0, '2026-11-03 02:39:49', '2026-11-03 02:39:49'),
	(2, 2, '🕌', 'Pembinaan akhlak', '[CONTOH] Jelaskan keunggulan kedua.', 1, '2026-11-03 02:39:49', '2026-11-03 02:39:49'),
	(3, 2, '🏆', 'Prestasi siswa', '[CONTOH] Jelaskan keunggulan ketiga.', 2, '2026-11-03 02:39:49', '2026-11-03 02:39:49'),
	(4, 2, '🌱', 'Lingkungan yang aman', '[CONTOH] Jelaskan keunggulan keempat.', 3, '2026-11-03 02:39:49', '2026-11-03 02:39:49'),
	(5, 4, ':>', 'ULWAN PINTAR', 'I;ASNADAFNA', 0, '2026-11-03 04:52:57', '2026-11-03 04:52:57'),
	(6, 3, '📚', 'Tahfidz', 'Siswa di wajibkan untuk menghafal Al-Qur\'an minimal 2 juz', 0, '2026-11-05 05:30:43', '2026-11-05 05:30:43');

-- Dumping structure for table arrasyid_mysql.cache
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.cache: ~0 rows (approximately)
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
	('website-sekolah-ar-rasyid-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1793976923),
	('website-sekolah-ar-rasyid-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1793976923;', 1793976923);

-- Dumping structure for table arrasyid_mysql.cache_locks
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.cache_locks: ~0 rows (approximately)

-- Dumping structure for table arrasyid_mysql.contact_messages
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_messages_school_id_is_read_index` (`school_id`,`is_read`),
  CONSTRAINT `contact_messages_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.contact_messages: ~0 rows (approximately)

-- Dumping structure for table arrasyid_mysql.failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table arrasyid_mysql.faqs
DROP TABLE IF EXISTS `faqs`;
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint unsigned NOT NULL,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_school_id_foreign` (`school_id`),
  CONSTRAINT `faqs_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.faqs: ~0 rows (approximately)
INSERT INTO `faqs` (`id`, `school_id`, `question`, `answer`, `sort`, `created_at`, `updated_at`) VALUES
	(1, 2, 'Bagaimana cara mendaftar?', '[CONTOH] Buka halaman Pendaftaran Siswa, baca syarat dan alurnya, lalu isi formulir online.', 0, '2026-11-03 02:39:49', '2026-11-03 02:39:49'),
	(2, 2, 'Bagaimana cara menghubungi sekolah?', '[CONTOH] Hubungi kami lewat halaman Kontak, telepon, atau WhatsApp yang tertera di bagian bawah halaman.', 1, '2026-11-03 02:39:49', '2026-11-03 02:39:49');

-- Dumping structure for table arrasyid_mysql.galleries
DROP TABLE IF EXISTS `galleries`;
CREATE TABLE IF NOT EXISTS `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'acara',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `galleries_school_id_category_index` (`school_id`,`category`),
  CONSTRAINT `galleries_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.galleries: ~0 rows (approximately)

-- Dumping structure for table arrasyid_mysql.jobs
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.jobs: ~0 rows (approximately)

-- Dumping structure for table arrasyid_mysql.job_batches
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.job_batches: ~0 rows (approximately)

-- Dumping structure for table arrasyid_mysql.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.migrations: ~1 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_11_02_000001_create_schools_table', 1),
	(5, '2026_11_02_000002_add_school_fields_to_users_table', 1),
	(6, '2026_11_02_000003_create_content_tables', 1),
	(7, '2026_11_02_000004_create_registrations_and_messages_tables', 1),
	(8, '2026_11_03_000001_add_structure_image_to_schools_table', 1),
	(9, '2026_11_04_000001_add_poster_and_user_to_ppdb', 1),
	(10, '2026_11_04_000001_create_slides_table', 1),
	(11, '2026_11_04_091836_add_operating_hours_to_schools_table', 1),
	(12, '2026_11_05_000001_add_stages_to_registrations', 1),
	(13, '2026_11_05_000001_add_video_to_slides_table', 1),
	(14, '2026_11_06_000001_add_test_schedule_to_registrations', 1),
	(15, '2026_11_06_224240_create_slider_photos_table', 2);

-- Dumping structure for table arrasyid_mysql.password_reset_tokens
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table arrasyid_mysql.posts
DROP TABLE IF EXISTS `posts`;
CREATE TABLE IF NOT EXISTS `posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'berita',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_school_id_slug_unique` (`school_id`,`slug`),
  KEY `posts_user_id_foreign` (`user_id`),
  KEY `posts_school_id_status_published_at_index` (`school_id`,`status`,`published_at`),
  CONSTRAINT `posts_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.posts: ~2 rows (approximately)
INSERT INTO `posts` (`id`, `school_id`, `user_id`, `type`, `title`, `slug`, `excerpt`, `body`, `image`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
	(1, 2, NULL, 'berita', 'Contoh berita kegiatan sekolah', 'contoh-berita-kegiatan-sekolah', '[CONTOH] Ringkasan berita.', '[CONTOH] Isi berita pertama.\n\nHapus atau ubah berita ini lewat panel admin.', NULL, 'published', '2026-11-03 02:39:49', '2026-11-03 02:39:49', '2026-11-03 02:39:49'),
	(2, 2, 1, 'berita', 'Belajar dengan Gembira, Menumbuhkan Rasa Ingin Tahu', 'belajar-dengan-gembira-menumbuhkan-rasa-ingin-tahu', 'Pembelajaran dirancang untuk mendorong peserta didik aktif bertanya, mencoba, berdiskusi, dan menyampaikan gagasan.', 'SD Islam Terpadu Ar-Rasyid terus berupaya menghadirkan pengalaman belajar yang bermakna bagi peserta didik. Melalui kegiatan pembelajaran yang melibatkan pengamatan, diskusi, praktik, dan refleksi, peserta didik didorong untuk mengembangkan rasa ingin tahu serta keberanian menyampaikan pendapat.\r\nGuru mendampingi proses belajar sesuai tujuan pembelajaran dan kebutuhan peserta didik. Kegiatan ini diharapkan dapat membantu anak memahami materi sekaligus melatih kerja sama, tanggung jawab, dan kreativitas.', 'posts/tChrxhtBVvHIwmfUXM8m953LyeJUWAUfELoHy9Iz.jpg', 'published', '2026-11-01 19:14:00', '2026-11-03 06:14:21', '2026-11-03 06:15:05');

-- Dumping structure for table arrasyid_mysql.programs
DROP TABLE IF EXISTS `programs`;
CREATE TABLE IF NOT EXISTS `programs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint unsigned NOT NULL,
  `kind` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unggulan',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `programs_school_id_foreign` (`school_id`),
  CONSTRAINT `programs_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.programs: ~0 rows (approximately)
INSERT INTO `programs` (`id`, `school_id`, `kind`, `title`, `description`, `image`, `sort`, `created_at`, `updated_at`) VALUES
	(1, 2, 'unggulan', '[CONTOH] Program unggulan', 'Deskripsi program.', NULL, 0, '2026-11-03 02:39:49', '2026-11-03 02:39:49'),
	(2, 2, 'ekstrakurikuler', '[CONTOH] Pramuka', 'Deskripsi kegiatan.', NULL, 0, '2026-11-03 02:39:49', '2026-11-03 02:39:49'),
	(3, 3, 'unggulan', 'Sholat duha Berjamaah', 'kegiatan sholat duha dilakukan pada setiap hari, sebelum pembelajaran dimulai', 'programs/J22bACFjSuACbcPpkLBzjjXDayuwUgDZsgw2grZg.jpg', 0, '2026-11-05 05:28:48', '2026-11-05 05:28:48');

-- Dumping structure for table arrasyid_mysql.registrations
DROP TABLE IF EXISTS `registrations`;
CREATE TABLE IF NOT EXISTS `registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `year` smallint unsigned NOT NULL,
  `seq` int unsigned NOT NULL,
  `reg_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stage` tinyint unsigned NOT NULL DEFAULT '1',
  `docs_verified` tinyint(1) NOT NULL DEFAULT '0',
  `test_score` decimal(5,2) DEFAULT NULL,
  `test_note` text COLLATE utf8mb4_unicode_ci,
  `test_at` datetime DEFAULT NULL,
  `test_mode` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `test_place` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `test_info` text COLLATE utf8mb4_unicode_ci,
  `interview_at` datetime DEFAULT NULL,
  `interview_place` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interview_note` text COLLATE utf8mb4_unicode_ci,
  `student_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_place` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_date` date NOT NULL,
  `religion` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `previous_school` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_job` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doc_birth_cert` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doc_family_card` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doc_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `registrations_school_id_year_seq_unique` (`school_id`,`year`,`seq`),
  UNIQUE KEY `registrations_reg_number_unique` (`reg_number`),
  KEY `registrations_school_id_status_index` (`school_id`,`status`),
  KEY `registrations_user_id_foreign` (`user_id`),
  CONSTRAINT `registrations_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  CONSTRAINT `registrations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.registrations: ~0 rows (approximately)
INSERT INTO `registrations` (`id`, `school_id`, `user_id`, `year`, `seq`, `reg_number`, `stage`, `docs_verified`, `test_score`, `test_note`, `test_at`, `test_mode`, `test_place`, `test_info`, `interview_at`, `interview_place`, `interview_note`, `student_name`, `nik`, `gender`, `birth_place`, `birth_date`, `religion`, `address`, `previous_school`, `parent_name`, `parent_phone`, `parent_email`, `parent_job`, `doc_birth_cert`, `doc_family_card`, `doc_photo`, `status`, `admin_note`, `created_at`, `updated_at`) VALUES
	(1, 2, 3, 2026, 1, 'PPDB-2026-SD-0001', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ulwan baso', '1234567890123456', 'P', 'Segumbang', '2016-06-03', 'Katolik', 'jl asrpiada', 'al fath', 'ulwan', '085349994825', 'ian@gmail.com', 'guru', 'ppdb/2/Zioqn6pwAvftUuW5achRxZra0o1dnoTWnGZnKdq9.jpg', 'ppdb/2/6D1kGusnQafRKRRIsQ6QdY963xNhfN9U3iKzLhns.jpg', 'ppdb/2/pItfRWBAY2AeGGumy0sdRi4mC7gvJZLX05F16URZ.jpg', 'diproses', 'testing', '2026-11-04 05:41:16', '2026-11-04 13:20:04'),
	(2, 2, 3, 2026, 2, 'PPDB-2026-SD-0002', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hzq', '1234567890123456', 'L', 'bjm', '2026-11-03', 'ikam', 'malang', 'masasa', 'ulwan', '085349994825', 'ian@gmail.com', 'jsandada', 'ppdb/2/Se1XIEY0g368lm3AMUGRfkKV1OZwZQxxbhDI0q4n.jpg', 'ppdb/2/LV1eDeGKSnUp3a3qgrkJk7n7Xxl76K7wOMr151EV.jpg', 'ppdb/2/UD8OldLXqylPwuP11cFKmWOp1GVk72P7vw1iEvC2.jpg', 'diproses', NULL, '2026-11-04 13:58:35', '2026-11-04 13:58:35'),
	(3, 2, 5, 2026, 3, 'PPDB-2026-SD-0003', 2, 1, 80.00, NULL, NULL, NULL, NULL, NULL, '2026-11-06 14:55:00', 'ruang kelas 8b', NULL, 'ulwan baso mhhmd', '1234567890123456', 'L', 'sgb', '2026-11-04', 'kristen', 'Jl Mutiara', 'sgb', 'ian nafian', '082253560249', 'iann@gmail.com', 'kuli', 'ppdb/2/7cPjkx4XUOM4CtzkhAaSEzOny1zfPmywUP62fXhh.jpg', 'ppdb/2/5dDqZnSRhCWHdqhD2lmSWAl4DM1WLiN9idsEBxGb.jpg', 'ppdb/2/E1o6LTMAefK2wfnn9OM3C4wCLz7k7KyMefNySkaU.jpg', 'diproses', NULL, '2026-11-05 03:48:01', '2026-11-05 04:12:04');

-- Dumping structure for table arrasyid_mysql.schools
DROP TABLE IF EXISTS `schools`;
CREATE TABLE IF NOT EXISTS `schools` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort` smallint unsigned NOT NULL DEFAULT '0',
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_color` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#0f766e',
  `foundation_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `founded_year` smallint unsigned DEFAULT NULL,
  `head_title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kepala Sekolah',
  `head_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `head_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `structure_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `welcome_message` text COLLATE utf8mb4_unicode_ci,
  `history` text COLLATE utf8mb4_unicode_ci,
  `vision` text COLLATE utf8mb4_unicode_ci,
  `mission` text COLLATE utf8mb4_unicode_ci,
  `goals` text COLLATE utf8mb4_unicode_ci,
  `curriculum` text COLLATE utf8mb4_unicode_ci,
  `address` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `operating_hours` text COLLATE utf8mb4_unicode_ci,
  `maps_embed_url` text COLLATE utf8mb4_unicode_ci,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tiktok` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat_students` int unsigned DEFAULT NULL,
  `stat_staff` int unsigned DEFAULT NULL,
  `stat_achievements` int unsigned DEFAULT NULL,
  `ppdb_open` tinyint(1) NOT NULL DEFAULT '0',
  `ppdb_year` smallint unsigned DEFAULT NULL,
  `ppdb_start` date DEFAULT NULL,
  `ppdb_end` date DEFAULT NULL,
  `ppdb_info` text COLLATE utf8mb4_unicode_ci,
  `ppdb_poster` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `schools_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.schools: ~5 rows (approximately)
INSERT INTO `schools` (`id`, `slug`, `name`, `level`, `is_active`, `sort`, `tagline`, `description`, `logo`, `primary_color`, `foundation_name`, `founded_year`, `head_title`, `head_name`, `head_photo`, `structure_image`, `welcome_message`, `history`, `vision`, `mission`, `goals`, `curriculum`, `address`, `phone`, `email`, `whatsapp`, `operating_hours`, `maps_embed_url`, `facebook`, `instagram`, `youtube`, `tiktok`, `stat_students`, `stat_staff`, `stat_achievements`, `ppdb_open`, `ppdb_year`, `ppdb_start`, `ppdb_end`, `ppdb_info`, `ppdb_poster`, `created_at`, `updated_at`) VALUES
	(1, 'paud', 'PAUD AR-Rasyid', 'paud', 1, 1, 'ayang aku', NULL, NULL, '#183a19', 'Yayasan AR-Rasyid', NULL, 'Ketua PAUD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-11-03 02:39:48', '2026-11-06 14:55:56'),
	(2, 'sd', 'SD Islam Tepadu AR-Rasyid', 'sd', 1, 2, 'Bersama AR-RASYID, Tumbuh Menjadi Generasi Hebat', 'SD Islam Terpadu AR-Rasyid berkomitmen menghadirkan pendidikan yang memadukan ilmu pengetahuan dan nilai-nilai Islam untuk membentuk generasi yang cerdas, beriman, mandiri, serta berakhlak mulia. Dengan lingkungan belajar yang positif dan inspiratif, kami mendampingi setiap anak meraih potensi terbaiknya.', 'school/xk8ORjM5ZU4E7HZvqNHTO12phad8k2PU0vripx8u.png', '#17723a', 'Yayasan AR-Rasyid', 2001, 'Kepala Sekolah', 'Muhammad Ulwan Baso S.Pd', NULL, NULL, 'Assalamu’alaikum warahmatullahi wabarakatuh.\r\nSelamat datang di website resmi SD Islam Terpadu Ar-Rasyid. Website ini kami hadirkan sebagai sarana informasi dan komunikasi bagi orang tua, peserta didik, calon peserta didik, alumni, serta masyarakat. Kami berkomitmen untuk terus membangun suasana belajar yang mendukung perkembangan ilmu pengetahuan, keterampilan, kemandirian, dan akhlak mulia.\r\nKami mengajak orang tua untuk berjalan bersama sekolah dalam mendampingi proses tumbuh kembang anak. Semoga setiap ikhtiar pendidikan menjadi langkah kebaikan dan memberi manfaat bagi masa depan generasi penerus.\r\nWassalamu’alaikum warahmatullahi wabarakatuh.', 'SD Islam Terpadu Ar-Rasyid merupakan bagian dari ikhtiar Yayasan Ar-Rasyid dalam memberikan layanan pendidikan kepada masyarakat. Sekolah ini [didirikan/ mulai beroperasi] pada tahun [tahun berdiri] dengan latar belakang [ceritakan kebutuhan masyarakat atau alasan pendirian sekolah]. Sejak awal berdiri, sekolah diarahkan untuk mendampingi peserta didik agar berkembang dalam aspek pengetahuan, keterampilan, kepribadian, dan nilai-nilai keislaman.\r\nDalam perjalanannya, SD Islam Terpadu Ar-Rasyid mengalami perkembangan dalam [jumlah peserta didik / sarana prasarana / program pembelajaran / prestasi - pilih yang benar dan lengkapi]. Dengan dukungan yayasan, tenaga pendidik dan kependidikan, orang tua, serta masyarakat, sekolah terus berupaya meningkatkan mutu layanan pendidikan.', '“Terwujudnya peserta didik yang beriman, berakhlak mulia, berilmu, mandiri, dan berprestasi.”', 'Menanamkan nilai-nilai keimanan dan ketakwaan melalui pembelajaran serta pembiasaan Islami.\r\nMenyelenggarakan pembelajaran yang aktif, menyenangkan, inklusif, dan sesuai tahap perkembangan peserta didik.\r\nMengembangkan budaya disiplin, tanggung jawab, kepedulian, kejujuran, dan santun dalam kehidupan sehari-hari.\r\nMenguatkan kemampuan literasi, numerasi, kreativitas, komunikasi, dan pemecahan masalah.\r\nMendorong pengembangan bakat dan minat peserta didik melalui kegiatan intrakurikuler, kokurikuler, dan ekstrakurikuler.\r\nMembangun kemitraan yang positif antara sekolah, orang tua, yayasan, dan masyarakat.', 'Membantu peserta didik tumbuh menjadi pribadi yang beriman, berakhlak baik, percaya diri, dan bertanggung jawab.\r\nMencapai perkembangan kompetensi akademik sesuai capaian pembelajaran dan tahap perkembangan anak.\r\n•	Membentuk kebiasaan belajar, hidup bersih dan sehat, disiplin, serta peduli terhadap lingkungan.\r\nMemberikan ruang bagi peserta didik untuk mengenali dan mengembangkan potensi, bakat, serta minatnya.\r\nMemperkuat komunikasi dan kolaborasi antara sekolah dengan keluarga.', 'SD Islam Terpadu Ar-Rasyid menyelenggarakan pembelajaran dengan mengacu pada kurikulum nasional yang berlaku dan mengintegrasikan penguatan karakter serta nilai-nilai keislaman dalam kegiatan pendidikan. Pelaksanaan kurikulum disesuaikan dengan ketentuan pemerintah, kebutuhan peserta didik, dan kebijakan satuan pendidikan.', 'Segumbang', '082253560249', 'wanmhmmdpt@gmail.com', '082253560249', 'Senin - Jumat: 08.00 - 15:30 WITA', NULL, NULL, NULL, NULL, NULL, 10000, 70, 698, 1, 2026, '2026-11-01', '2027-03-03', 'Informasi dan alur pendaftaran\r\n1.	Calon orang tua/wali membaca informasi PPDB dan ketentuan penerimaan pada website atau kanal resmi sekolah.\r\n2.	Orang tua/wali mengisi formulir pendaftaran secara online atau datang langsung ke sekolah sesuai jadwal layanan.\r\n3.	Orang tua/wali melengkapi dokumen persyaratan yang diminta panitia PPDB.\r\n4.	Panitia melakukan pemeriksaan berkas dan menghubungi orang tua/wali apabila terdapat informasi yang perlu dilengkapi.\r\n5.	Informasi hasil seleksi atau penerimaan disampaikan melalui [kanal pengumuman resmi].\r\n6.	Calon peserta didik yang diterima menyelesaikan daftar ulang sesuai batas waktu dan ketentuan sekolah.\r\nPersyaratan dokumen (contoh)\r\n•	Fotokopi akta kelahiran calon peserta didik.\r\n•	Fotokopi kartu keluarga.\r\n•	Fotokopi identitas orang tua/wali.\r\n•	Pas foto calon peserta didik sesuai ketentuan sekolah.\r\n•	Dokumen tambahan lain sesuai kebijakan panitia PPDB.', 'school/7OjpLrbdzMEm0UIlgoiRe6JLnbRbyoRTivHdcStG.jpg', '2026-11-03 02:39:48', '2026-11-04 14:51:07'),
	(3, 'smp', 'SMP AR-Rasyid', 'smp', 1, 3, 'Membangun Generasi yang Ber Karakter dan Berjiwa Nasional', 'SMP Islam Terpadu Ar-Rasyid merupakan sebuah lembaga pendidikan formal yang dikembangkan oleh Yayasan Pendidikan dna Pengembangan Insani Ar-Rasyid dengan bermitra Jaringan Sekolah Islam Terpadu (JSIT). Dengan ini sekolah kami berusaha untuk membangun karakter warga sekolah untuk mencerminkan akhlak yang terbaik.', 'school/hmuFqb8VbwRdFVGLfFGYCtAkjcELotvyXp6mo3TN.png', '#1d3167', 'Yayasan AR-Rasyid', 2001, 'Kepala Sekolah', 'M. Haerul Anwar, S.Pd.I.Gr.', 'school/nB0QtLIAtXeJ4AmLLT27xa9BZGHPlG4q2AZuYAWM.jpg', NULL, 'Perkembangan teknologi informasi sangat pesat. Perkembangan tersebut didukung oleh semakin banyaknya pengguna internet. Indonesia merupakan negera nomer 6 dengan pengguna internet terbanyak di dunia.\r\nMaka sekolah tentu terus mengikuti perkembangan tersebut. Sebagai sarana informasi dan komunikasi sekolah, maka kami meluncurkan situs resmi sekolah', NULL, 'Membentuk generasi muslim yang beriman bertaqwa berakhlak mulia cerdas dan terampil serta mandiri', 'Membangun tradisi lingkungan yang berakhlak islami\r\nMewujudkan pendidikan yang berlandaskan keislaman\r\nMengembangkan sistem pendidikan yang bertumpu pada IMTAK dan IPTEK\r\nMembangun Kepercayaan dan Kemitraan dengan orang tua murid dan masyarakat\r\nMewujudkan generasi penghafal Al – Qur\'an', 'Membantu peserta didik tumbuh menjadi pribadi yang beriman, berakhlak baik, percaya diri, dan bertanggung jawab.\r\nMencapai perkembangan kompetensi akademik sesuai capaian pembelajaran dan tahap perkembangan anak.\r\nMembentuk kebiasaan belajar, hidup bersih dan sehat, disiplin, serta peduli terhadap lingkungan.', NULL, 'malang', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 130, 25, 10, 0, NULL, NULL, NULL, NULL, NULL, '2026-11-03 02:39:48', '2026-11-05 06:16:51'),
	(4, 'sma', 'SMA AR-Rasyid', 'sma', 1, 4, 'Selamat datang di SMA AR-Rasyid', NULL, NULL, '#202b17', 'Yayasan AR-Rasyid', NULL, 'Kepala Sekolah', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-11-03 02:39:48', '2026-11-05 06:07:18'),
	(5, 'yayasan', 'Yayasan AR-Rasyid', 'yayasan', 0, 0, 'Selamat datang di Yayasan AR-Rasyid', '[CONTOH - ganti] Deskripsi singkat yayasan.', NULL, '#7eafdd', 'Yayasan AR-Rasyid', NULL, 'Ketua Yayasan', '[Nama Ketua Yayasan]', NULL, NULL, '[CONTOH - ganti] Kata sambutan ketua yayasan.', '[CONTOH - ganti] Sejarah berdirinya yayasan.', '[CONTOH - ganti] Visi yayasan.', '[CONTOH] Misi pertama\r\n[CONTOH] Misi kedua', '[CONTOH] Tujuan pertama\r\n[CONTOH] Tujuan kedua', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, '## Syarat Umum\r\n[CONTOH] Fotokopi akta kelahiran\r\n[CONTOH] Fotokopi kartu keluarga\r\n## Alur Pendaftaran\r\n[CONTOH] Pilih jenjang\r\n[CONTOH] Isi formulir online di situs jenjang', NULL, '2026-11-03 04:03:41', '2026-11-05 06:05:37');

-- Dumping structure for table arrasyid_mysql.sessions
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.sessions: ~0 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('85rObvFM6jGkBZY1YPZ2faSopxpB47nXfAdQUnuG', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJQbE0zTG52MEtid0NmS0V3VUhuaW1tTlg0ZG9xY1pBS085MkhEYm45IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvclwvZmFxIiwicm91dGUiOiJhZG1pbi5yZXNvdXJjZS5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjZiZDBkOWY0MjNjZmFmM2M4Njg3OWM1OThhZTIyMTM0YWU1ODIwNDVhY2VlNDgyMTZlMWZhZWU0ZGQyNGU2NmYiLCJhZG1pbl9zY2hvb2xfaWQiOjJ9', 1793976989);

-- Dumping structure for table arrasyid_mysql.slider_photos
DROP TABLE IF EXISTS `slider_photos`;
CREATE TABLE IF NOT EXISTS `slider_photos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint unsigned NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `slider_photos_school_id_foreign` (`school_id`),
  CONSTRAINT `slider_photos_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.slider_photos: ~0 rows (approximately)

-- Dumping structure for table arrasyid_mysql.slides
DROP TABLE IF EXISTS `slides`;
CREATE TABLE IF NOT EXISTS `slides` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint unsigned NOT NULL,
  `type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'foto',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `slides_school_id_foreign` (`school_id`),
  CONSTRAINT `slides_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.slides: ~0 rows (approximately)
INSERT INTO `slides` (`id`, `school_id`, `type`, `image`, `video`, `title`, `caption`, `sort`, `created_at`, `updated_at`) VALUES
	(1, 2, 'foto', 'slides/Ai2z3sFmtQTSwUAb5ajxJJQVPreJkkXKWOA6KHVG.jpg', NULL, NULL, NULL, 0, '2026-11-04 00:51:48', '2026-11-04 04:14:03');

-- Dumping structure for table arrasyid_mysql.staff
DROP TABLE IF EXISTS `staff`;
CREATE TABLE IF NOT EXISTS `staff` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `staff_group` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendidik',
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_school_id_foreign` (`school_id`),
  CONSTRAINT `staff_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.staff: ~0 rows (approximately)

-- Dumping structure for table arrasyid_mysql.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `school_id` bigint unsigned DEFAULT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'operator',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_school_id_foreign` (`school_id`),
  CONSTRAINT `users_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table arrasyid_mysql.users: ~6 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `school_id`, `role`, `is_active`) VALUES
	(1, 'Admin Yayasan', 'admin@yayasan.com', NULL, '$2y$12$kMN6GzR6Yg5iaCk20BEyluhV8NrK3weAulOVPmoFtIwMVKhPwQzy6', NULL, '2026-11-03 02:39:49', '2026-11-03 04:38:13', NULL, 'super_admin', 1),
	(2, 'SD ISLAM TERPADU AR-RASYID', 'SDIT@gmail.com', NULL, '$2y$12$D8/3SCX7Pes5E4NwndqepOSySkyn..Q5NsQ0HokYv3b2sMpgpt.Ge', NULL, '2026-11-04 00:26:16', '2026-11-04 00:26:16', 2, 'admin', 1),
	(3, 'ulwan', 'ian@gmail.com', NULL, '$2y$12$vA0hDgeTJ0zPtEwj0D/sxOQkOshDyx2Fq2ZwiqDiA9EydjPss9wNS', NULL, '2026-11-04 05:39:37', '2026-11-04 05:39:37', NULL, 'parent', 1),
	(4, 'SD Islam Tepadu AR-Rasyid', 'SD@gmail.com', NULL, '$2y$12$ycbM0lKHvh/CFnpTTmPo0uD5FSyaecx.o8CWn3NLGm21Lrg0Yxr8S', NULL, '2026-11-04 13:53:34', '2026-11-04 13:53:34', 2, 'operator', 1),
	(5, 'ian nafian', 'iann@gmail.com', NULL, '$2y$12$kdKce26g0JsTbh0ffwz2oONJnLWh6gtOFofoKXZTfVcpZCqiLmPEW', NULL, '2026-11-05 03:45:53', '2026-11-05 03:45:53', NULL, 'parent', 1),
	(6, 'syahrul', 'ulwan@gmail.com', NULL, '$2y$12$/YQSbB5ZXwAnxhNDDIPDG.ObfPzYp/dDDl8NVbNriXSL3fM5vdKlG', NULL, '2026-11-05 05:22:29', '2026-11-05 05:22:29', NULL, 'parent', 1);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
