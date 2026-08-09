-- =============================================================
-- Community Task Management System (CTMS) - Migration v5
-- Adds: client wallet deposits & worker self-service withdrawals.
-- * wallet_deposits - money a client tops up into their wallet.
--                     Funding a job into escrow draws from this
--                     balance, so the client must deposit first.
-- * withdrawals     - worker payout records. Withdrawing marks
--                     all of the worker's released (paid) escrow
--                     payments as paid_out, skipping the admin
--                     payout queue.
--
-- Wallet lifecycle after this migration:
--   client deposits  -> balance available to fund escrow
--   escrow pending   -> client's money is committed/hold
--   escrow released  -> worker earns it (available balance)
--   worker withdraws -> withdrawal recorded, payments paid_out
-- =============================================================

USE ctms_banda;

-- 1. Client wallet deposits
CREATE TABLE IF NOT EXISTS wallet_deposits (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  method ENUM('mobile_money','bank','cash') NOT NULL DEFAULT 'mobile_money',
  provider_reference VARCHAR(120) NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_wallet_deposits_user FOREIGN KEY (user_id) REFERENCES users(id),
  INDEX idx_wallet_deposits_user (user_id, created_at)
) ENGINE=InnoDB;

-- 2. Worker withdrawals
CREATE TABLE IF NOT EXISTS withdrawals (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  worker_id BIGINT UNSIGNED NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  method ENUM('mobile_money','bank','cash') NOT NULL DEFAULT 'mobile_money',
  account VARCHAR(120) NOT NULL,
  provider_reference VARCHAR(120) NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_withdrawals_worker FOREIGN KEY (worker_id) REFERENCES users(id),
  INDEX idx_withdrawals_worker (worker_id, created_at)
) ENGINE=InnoDB;
