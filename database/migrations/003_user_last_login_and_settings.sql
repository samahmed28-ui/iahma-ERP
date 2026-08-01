-- Purpose: Add last_login on user; create app_settings key/value store.
-- Preconditions: Table `user` exists.
-- Backup warning: Take a full DB backup before applying.
--
-- ========== FORWARD ==========

ALTER TABLE `user`
  ADD COLUMN `last_login` DATETIME NULL DEFAULT NULL AFTER `created_at`;

CREATE TABLE IF NOT EXISTS `app_settings` (
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `app_settings` (`setting_key`, `setting_value`) VALUES
  ('company_name', 'IAHMA TECHNOLOGY'),
  ('currency', 'INR'),
  ('default_gst_rate', '18'),
  ('timezone', 'Asia/Kolkata'),
  ('date_display_format', 'd M Y'),
  ('pagination_size', '25')
ON DUPLICATE KEY UPDATE `setting_key` = `setting_key`;

-- ========== ROLLBACK ==========
-- DELETE FROM `app_settings` WHERE `setting_key` IN (
--   'company_name','currency','default_gst_rate','timezone','date_display_format','pagination_size'
-- );
-- DROP TABLE IF EXISTS `app_settings`;
-- ALTER TABLE `user` DROP COLUMN `last_login`;
