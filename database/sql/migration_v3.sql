-- =============================================================
-- Community Task Management System (CTMS) - Migration v3
-- Adds: Google OAuth (Sign in with Google) support.
-- * google_id  - Google account identifier for a user created via
--                Sign in with Google (NULL for password accounts).
-- * avatar     - profile picture URL (Google picture / uploaded).
-- =============================================================

USE ctms_banda;

ALTER TABLE users
  ADD COLUMN google_id VARCHAR(255) NULL AFTER password,
  ADD COLUMN avatar VARCHAR(255) NULL AFTER google_id,
  ADD UNIQUE INDEX uq_users_google_id (google_id);
