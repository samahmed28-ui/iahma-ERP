-- Two-stage LCO capture: basic (first call) vs detailed (business onboarding)
ALTER TABLE lcos
  ADD COLUMN IF NOT EXISTS profile_stage ENUM('basic','detailed') NOT NULL DEFAULT 'basic' AFTER remarks,
  ADD COLUMN IF NOT EXISTS details_completed_at DATETIME NULL AFTER profile_stage;

-- MariaDB may not support IF NOT EXISTS on ADD COLUMN in older versions; run once.
-- CREATE INDEX if missing:
-- ALTER TABLE lcos ADD INDEX idx_lco_profile_stage (profile_stage);
