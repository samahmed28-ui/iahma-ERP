-- Purpose: Create audit_logs table for security and operational auditing.
-- Preconditions: None (additive).
-- Backup warning: Take a full DB backup before applying.
--
-- ========== FORWARD ==========

CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL DEFAULT NULL,
  `user_email` VARCHAR(255) NULL DEFAULT NULL,
  `action` VARCHAR(64) NOT NULL,
  `record_type` VARCHAR(64) NULL DEFAULT NULL,
  `record_id` VARCHAR(64) NULL DEFAULT NULL,
  `meta_json` TEXT NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_user` (`user_id`),
  KEY `idx_audit_action` (`action`),
  KEY `idx_audit_record` (`record_type`, `record_id`),
  KEY `idx_audit_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========== ROLLBACK ==========
-- DROP TABLE IF EXISTS `audit_logs`;
