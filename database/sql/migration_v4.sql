-- =============================================================
-- Community Task Management System (CTMS) - Migration v4
-- Adds: Escrow & payout support on the payments table.
-- * paid_out_at - timestamp of when the platform actually paid the
--                 worker. NULL while released earnings are still
--                 sitting in the admin payout queue.
--
-- Payment lifecycle after this migration:
--   pending    -> client funded the job, money held in escrow
--   completed  -> client released the escrow (worker earned the
--                 amount, platform fee is recognised as revenue)
--   paid_out_at set -> admin confirmed the physical payout
-- =============================================================

USE ctms_banda;

ALTER TABLE payments
  ADD COLUMN paid_out_at TIMESTAMP NULL AFTER paid_at;
