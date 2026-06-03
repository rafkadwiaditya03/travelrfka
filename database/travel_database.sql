-- ============================================================
-- DATABASE: travel
-- Untuk phpMyAdmin: username=root, password=(kosong)
-- Import file ini via phpMyAdmin > Import
-- ============================================================

CREATE DATABASE IF NOT EXISTS `travel`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `travel`;

-- ============================================================
-- Tabel: users (login & profil)
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) NULL,
  `wallet_balance` BIGINT NOT NULL DEFAULT 5000000,
  `traveler_level` VARCHAR(255) NOT NULL DEFAULT 'Traveler Amatir',
  `avatar` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: password_reset_tokens
-- ============================================================
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: sessions
-- ============================================================
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: cache
-- ============================================================
CREATE TABLE IF NOT EXISTS `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: jobs (queue)
-- ============================================================
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL,
  `reserved_at` INT UNSIGNED NULL,
  `available_at` INT UNSIGNED NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` MEDIUMTEXT NULL,
  `cancelled_at` INT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL UNIQUE,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: migrations (wajib untuk Laravel)
-- ============================================================
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: bookings (data pemesanan tiket)
-- ============================================================
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `destination` VARCHAR(255) NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `price` INT NOT NULL,
  `travelers` INT NOT NULL,
  `total` INT NOT NULL,
  `date` DATE NOT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'success',
  `type` VARCHAR(255) NOT NULL DEFAULT 'Tour',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `bookings_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: wallet_transactions (riwayat pembayaran & topup)
-- ============================================================
CREATE TABLE IF NOT EXISTS `wallet_transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `type` VARCHAR(255) NOT NULL COMMENT 'topup | payment | refund',
  `amount` BIGINT NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `wallet_transactions_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DATA DEMO: Users
-- Password: password123 (di-hash dengan bcrypt)
-- ============================================================
INSERT INTO `users`
  (`name`, `email`, `email_verified_at`, `password`, `wallet_balance`, `traveler_level`, `avatar`, `created_at`, `updated_at`)
VALUES
  (
    'Rafika Putri',
    'demo@travel.com',
    NOW(),
    '$2y$12$fu2.2QTjy.dDkqa5.xW72uxsbYBdD/lnlh65Z5hE.ALPQ4NiPFvbK', -- password: password123
    11100000,
    'Traveler Profesional',
    NULL,
    NOW(),
    NOW()
  ),
  (
    'Budi Santoso',
    'budi@travel.com',
    NOW(),
    '$2y$12$fu2.2QTjy.dDkqa5.xW72uxsbYBdD/lnlh65Z5hE.ALPQ4NiPFvbK', -- password: password123
    8500000,
    'Traveler Amatir',
    NULL,
    NOW(),
    NOW()
  );

-- ============================================================
-- DATA DEMO: Bookings
-- ============================================================
INSERT INTO `bookings`
  (`user_id`, `destination`, `image_url`, `price`, `travelers`, `total`, `date`, `status`, `type`, `created_at`, `updated_at`)
VALUES
  (1, 'Lombok, Indonesia',
   'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80',
   1200000, 1, 1200000, DATE_SUB(NOW(), INTERVAL 45 DAY), 'success', 'Flight',
   DATE_SUB(NOW(), INTERVAL 45 DAY), DATE_SUB(NOW(), INTERVAL 45 DAY)),

  (1, 'Bali, Indonesia',
   'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?auto=format&fit=crop&w=600&q=80',
   950000, 2, 1900000, DATE_SUB(NOW(), INTERVAL 30 DAY), 'success', 'Hotel',
   DATE_SUB(NOW(), INTERVAL 30 DAY), DATE_SUB(NOW(), INTERVAL 30 DAY)),

  (1, 'Raja Ampat, Papua Barat',
   'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&w=600&q=80',
   2500000, 2, 5000000, DATE_SUB(NOW(), INTERVAL 20 DAY), 'success', 'Tour',
   DATE_SUB(NOW(), INTERVAL 20 DAY), DATE_SUB(NOW(), INTERVAL 20 DAY)),

  (1, 'Tokyo, Jepang',
   'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=600&q=80',
   4500000, 1, 4500000, DATE_SUB(NOW(), INTERVAL 10 DAY), 'cancelled', 'Flight',
   DATE_SUB(NOW(), INTERVAL 15 DAY), DATE_SUB(NOW(), INTERVAL 10 DAY)),

  (1, 'Yogyakarta, Indonesia',
   'https://images.unsplash.com/photo-1625123425483-1f70ef5b5e63?auto=format&fit=crop&w=600&q=80',
   700000, 3, 2100000, DATE_ADD(NOW(), INTERVAL 7 DAY), 'success', 'Hotel',
   DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY)),

  (1, 'Singapura',
   'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?auto=format&fit=crop&w=600&q=80',
   3200000, 1, 3200000, DATE_ADD(NOW(), INTERVAL 20 DAY), 'success', 'Flight',
   DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY));

-- ============================================================
-- DATA DEMO: Wallet Transactions (riwayat pembayaran)
-- ============================================================
INSERT INTO `wallet_transactions`
  (`user_id`, `type`, `amount`, `description`, `created_at`, `updated_at`)
VALUES
  (1, 'topup',   20000000, 'Top Up Saldo Awal Bergabung',
   DATE_SUB(NOW(), INTERVAL 60 DAY), DATE_SUB(NOW(), INTERVAL 60 DAY)),

  (1, 'payment', -1200000, 'Pembayaran Tiket Flight ke Lombok, Indonesia (1 org)',
   DATE_SUB(NOW(), INTERVAL 45 DAY), DATE_SUB(NOW(), INTERVAL 45 DAY)),

  (1, 'payment', -1900000, 'Pembayaran Hotel di Bali, Indonesia (2 org)',
   DATE_SUB(NOW(), INTERVAL 30 DAY), DATE_SUB(NOW(), INTERVAL 30 DAY)),

  (1, 'payment', -5000000, 'Pembayaran Tour ke Raja Ampat, Papua Barat (2 org)',
   DATE_SUB(NOW(), INTERVAL 20 DAY), DATE_SUB(NOW(), INTERVAL 20 DAY)),

  (1, 'payment', -4500000, 'Pembayaran Tiket Flight ke Tokyo, Jepang (1 org)',
   DATE_SUB(NOW(), INTERVAL 15 DAY), DATE_SUB(NOW(), INTERVAL 15 DAY)),

  (1, 'refund',   4500000, 'Refund Pembatalan Tiket Flight ke Tokyo, Jepang',
   DATE_SUB(NOW(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 10 DAY)),

  (1, 'payment', -2100000, 'Pembayaran Hotel di Yogyakarta, Indonesia (3 org)',
   DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY)),

  (1, 'payment', -3200000, 'Pembayaran Tiket Flight ke Singapura (1 org)',
   DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY));

-- ============================================================
-- DATA migrations (agar Laravel tidak re-migrate)
-- ============================================================
INSERT INTO `migrations` (`migration`, `batch`) VALUES
  ('0001_01_01_000000_create_users_table', 1),
  ('0001_01_01_000001_create_cache_table', 1),
  ('0001_01_01_000002_create_jobs_table', 1),
  ('2026_06_01_233719_add_wallet_fields_to_users_table', 1),
  ('2026_06_01_233719_create_bookings_table', 1),
  ('2026_06_01_233719_create_wallet_transactions_table', 1);

-- ============================================================
-- SELESAI! Akun login demo:
-- Email: demo@travel.com | Password: password
-- Email: budi@travel.com | Password: password
-- ============================================================
