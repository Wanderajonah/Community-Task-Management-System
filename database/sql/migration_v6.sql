-- =============================================================
-- Community Task Management System (CTMS) - Migration v6
-- Adds: mutual escrow completion. Money in escrow is released
-- automatically once BOTH parties confirm the job is complete.
-- * worker_completed_at - set when the worker marks the job done
-- * client_completed_at - set when the client confirms the work
--
-- When both timestamps are set, the pending payment is marked
-- completed (worker earns it) and the task becomes 'completed'.
-- This replaces the previous flow where the client alone could
-- release the escrow with a single click.
-- =============================================================

USE ctms_banda;

ALTER TABLE tasks
  ADD COLUMN worker_completed_at TIMESTAMP NULL AFTER completed_at,
  ADD COLUMN client_completed_at TIMESTAMP NULL AFTER worker_completed_at;
