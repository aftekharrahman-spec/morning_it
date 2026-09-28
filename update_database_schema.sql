-- =====================================================================
-- Morning-IT / Mitlance Production Database Update Patch
-- Target Database: u388444897_morning (Hostinger / cPanel MySQL 5.7+ / 8.0+)
-- 
-- 100% NON-DESTRUCTIVE - PRESERVES ALL EXISTING USERS & APPLICATION DATA
-- Run in phpMyAdmin > u388444897_morning > SQL tab > Go
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Create Stored Procedure to safely add columns without errors if they already exist
DROP PROCEDURE IF EXISTS upgrade_morning_it_schema;
DELIMITER //
CREATE PROCEDURE upgrade_morning_it_schema()
BEGIN
    -- users table: NID and DOB verification columns
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'dob') THEN
        ALTER TABLE `users` ADD COLUMN `dob` VARCHAR(50) NULL AFTER `whatsapp`;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'nid_number') THEN
        ALTER TABLE `users` ADD COLUMN `nid_number` VARCHAR(50) NULL UNIQUE AFTER `dob`;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'nid_pin') THEN
        ALTER TABLE `users` ADD COLUMN `nid_pin` VARCHAR(50) NULL AFTER `nid_number`;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'nid_dob') THEN
        ALTER TABLE `users` ADD COLUMN `nid_dob` VARCHAR(50) NULL AFTER `nid_pin`;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'nid_front_path') THEN
        ALTER TABLE `users` ADD COLUMN `nid_front_path` VARCHAR(255) NULL AFTER `nid_dob`;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'nid_back_path') THEN
        ALTER TABLE `users` ADD COLUMN `nid_back_path` VARCHAR(255) NULL AFTER `nid_front_path`;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'is_nid_verified') THEN
        ALTER TABLE `users` ADD COLUMN `is_nid_verified` TINYINT(1) NOT NULL DEFAULT 0 AFTER `nid_back_path`;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'is_verified') THEN
        ALTER TABLE `users` ADD COLUMN `is_verified` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_nid_verified`;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'nid_verified_at') THEN
        ALTER TABLE `users` ADD COLUMN `nid_verified_at` TIMESTAMP NULL AFTER `is_verified`;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'verified_at') THEN
        ALTER TABLE `users` ADD COLUMN `verified_at` TIMESTAMP NULL AFTER `nid_verified_at`;
    END IF;

    -- courses rating columns
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'courses' AND COLUMN_NAME = 'average_rating') THEN
        ALTER TABLE `courses` ADD COLUMN `average_rating` DECIMAL(3,2) NOT NULL DEFAULT 5.00;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'courses' AND COLUMN_NAME = 'total_reviews') THEN
        ALTER TABLE `courses` ADD COLUMN `total_reviews` INT NOT NULL DEFAULT 0;
    END IF;

    -- agency_services rating columns
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'agency_services' AND COLUMN_NAME = 'average_rating') THEN
        ALTER TABLE `agency_services` ADD COLUMN `average_rating` DECIMAL(3,2) NOT NULL DEFAULT 5.00;
    END IF;
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'agency_services' AND COLUMN_NAME = 'total_reviews') THEN
        ALTER TABLE `agency_services` ADD COLUMN `total_reviews` INT NOT NULL DEFAULT 0;
    END IF;
END //
DELIMITER ;

CALL upgrade_morning_it_schema();
DROP PROCEDURE IF EXISTS upgrade_morning_it_schema;

-- 2. Create Platform Reviews table (if not already existing)
CREATE TABLE IF NOT EXISTS `platform_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewer_name` varchar(255) NOT NULL,
  `reviewer_role` varchar(255) DEFAULT 'Student / Freelancer',
  `reviewer_avatar` varchar(255) DEFAULT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `review_text` text NOT NULL,
  `review_type` varchar(50) NOT NULL DEFAULT 'platform',
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Create Cache & Concurrency Lock tables (Required for 100-1000 users protection)
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Record migrations into migrations table so Laravel knows they are done
INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES
('2026_09_20_000001_create_platform_reviews_table', 12),
('2026_09_20_000002_add_rating_to_agency_services_and_courses', 12),
('2026_09_22_000001_add_nid_fields_to_users_table', 13),
('2026_09_22_000002_add_dob_and_is_verified_to_users_table', 13),
('2026_09_22_144900_create_cache_table', 14);

SET FOREIGN_KEY_CHECKS = 1;
