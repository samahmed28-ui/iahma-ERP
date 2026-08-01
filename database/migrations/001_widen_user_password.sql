-- Purpose: Widen user.password so password_hash() values (bcrypt ~60 chars) fit.
-- Preconditions: Table `user` exists with a password column.
-- Backup warning: Take a full DB backup before applying.
--
-- Notes:
--   Application login will auto-upgrade legacy plaintext passwords to
--   password_hash(..., PASSWORD_DEFAULT) on successful login.
--   Do NOT truncate or blank existing passwords.
--
-- ========== FORWARD ==========

ALTER TABLE `user`
  MODIFY COLUMN `password` VARCHAR(255) NOT NULL;

-- ========== ROLLBACK ==========
-- WARNING: Rolling back will TRUNCATE any hashed passwords longer than 20 chars
-- and break login for upgraded accounts. Prefer restoring from backup.
--
-- ALTER TABLE `user`
--   MODIFY COLUMN `password` VARCHAR(20) NOT NULL;
