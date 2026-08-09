-- =============================================================
-- Community Task Management System (CTMS) - Migration v2
-- Adds: organizations table, extended job adverts on tasks,
-- CV / application-letter uploads and employer responses on
-- applications. Aligns the prototype with the Group C report
-- (job seekers vs. job posters, qualifications, age bracket,
-- paid/volunteer, pay rates, organisations and locations).
-- =============================================================

USE ctms_banda;

-- 1. Organizations that advertise jobs
CREATE TABLE IF NOT EXISTS organizations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(180) NOT NULL UNIQUE,
  sector VARCHAR(120) NOT NULL DEFAULT 'Community',
  location VARCHAR(255) NOT NULL DEFAULT 'Banda, Nakawa Division',
  contact_person VARCHAR(160) NULL,
  phone VARCHAR(40) NULL,
  email VARCHAR(160) NULL,
  website VARCHAR(255) NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  INDEX idx_organizations_status (status)
) ENGINE=InnoDB;

-- 2. Extend tasks (job adverts) with recruitment-standard fields
ALTER TABLE tasks
  ADD COLUMN organization_id BIGINT UNSIGNED NULL AFTER community_id,
  ADD COLUMN job_type ENUM('paid','volunteer') NOT NULL DEFAULT 'paid' AFTER budget,
  ADD COLUMN pay_rate DECIMAL(12,2) NULL AFTER job_type,
  ADD COLUMN pay_period ENUM('per_hour','per_day','per_week','per_month','per_square_metre','lump_sum','negotiable') NOT NULL DEFAULT 'lump_sum' AFTER pay_rate,
  ADD COLUMN qualifications TEXT NULL AFTER description,
  ADD COLUMN required_skills TEXT NULL AFTER qualifications,
  ADD COLUMN min_age TINYINT UNSIGNED NULL AFTER required_skills,
  ADD COLUMN max_age TINYINT UNSIGNED NULL AFTER min_age,
  ADD CONSTRAINT fk_tasks_organization FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL;

-- 3. Extend applications with CV / cover letter uploads and employer response
ALTER TABLE applications
  ADD COLUMN cv_path VARCHAR(255) NULL AFTER message,
  ADD COLUMN letter_path VARCHAR(255) NULL AFTER cv_path,
  ADD COLUMN response TEXT NULL AFTER status,
  ADD COLUMN response_at TIMESTAMP NULL AFTER response;
