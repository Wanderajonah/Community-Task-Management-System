CREATE DATABASE IF NOT EXISTS ctms_banda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ctms_banda;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS audit_logs, notifications, messages, conversations, ratings, withdrawals, wallet_deposits, payments, applications, task_files, tasks, worker_skills, skills, worker_profiles, organizations, profiles, password_resets, newsletter_subscribers, testimonials, partners, cms_pages, events, announcements, categories, communities, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE communities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  division VARCHAR(120) NOT NULL DEFAULT 'Nakawa Division',
  description TEXT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  INDEX idx_communities_status (status)
) ENGINE=InnoDB;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  community_id BIGINT UNSIGNED NULL,
  name VARCHAR(160) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(40) NOT NULL,
  password VARCHAR(255) NOT NULL,
  google_id VARCHAR(255) NULL,
  avatar VARCHAR(255) NULL,
  role ENUM('admin','client','worker') NOT NULL DEFAULT 'client',
  status ENUM('active','suspended','pending') NOT NULL DEFAULT 'active',
  email_verified_at TIMESTAMP NULL,
  phone_verified_at TIMESTAMP NULL,
  last_login_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  CONSTRAINT fk_users_community FOREIGN KEY (community_id) REFERENCES communities(id) ON DELETE SET NULL,
  UNIQUE KEY uq_users_google_id (google_id),
  INDEX idx_users_role_status (role,status),
  INDEX idx_users_community (community_id)
) ENGINE=InnoDB;

CREATE TABLE profiles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL UNIQUE,
  bio TEXT NULL,
  address VARCHAR(255) NULL,
  national_id VARCHAR(80) NULL,
  avatar VARCHAR(255) NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  CONSTRAINT fk_profiles_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE worker_profiles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL UNIQUE,
  availability_status ENUM('available','busy','offline') NOT NULL DEFAULT 'available',
  experience_years INT UNSIGNED NOT NULL DEFAULT 0,
  hourly_rate DECIMAL(12,2) NULL,
  portfolio_url VARCHAR(255) NULL,
  verification_status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  verified_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  CONSTRAINT fk_worker_profiles_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_worker_availability (availability_status,verification_status)
) ENGINE=InnoDB;

CREATE TABLE skills (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  created_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE worker_skills (
  worker_id BIGINT UNSIGNED NOT NULL,
  skill_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (worker_id,skill_id),
  CONSTRAINT fk_worker_skills_worker FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_worker_skills_skill FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE categories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  icon VARCHAR(80) NOT NULL DEFAULT 'bi-briefcase',
  description VARCHAR(255) NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  INDEX idx_categories_status (status)
) ENGINE=InnoDB;

-- Organisations advertising jobs in the community (e.g. NGOs, schools,
-- churches, small businesses, landlord associations and government bodies)
CREATE TABLE organizations (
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

CREATE TABLE tasks (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_id BIGINT UNSIGNED NOT NULL,
  assigned_worker_id BIGINT UNSIGNED NULL,
  category_id BIGINT UNSIGNED NOT NULL,
  community_id BIGINT UNSIGNED NULL,
  organization_id BIGINT UNSIGNED NULL,
  title VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  budget DECIMAL(12,2) NOT NULL,
  job_type ENUM('paid','volunteer') NOT NULL DEFAULT 'paid',
  pay_rate DECIMAL(12,2) NULL,
  pay_period ENUM('per_hour','per_day','per_week','per_month','per_square_metre','lump_sum','negotiable') NOT NULL DEFAULT 'lump_sum',
  qualifications TEXT NULL,
  required_skills TEXT NULL,
  min_age TINYINT UNSIGNED NULL,
  max_age TINYINT UNSIGNED NULL,
  currency CHAR(3) NOT NULL DEFAULT 'UGX',
  location VARCHAR(255) NOT NULL,
  latitude DECIMAL(10,7) NULL,
  longitude DECIMAL(10,7) NULL,
  due_at DATETIME NOT NULL,
  status ENUM('pending_approval','open','assigned','in_progress','completed','cancelled','archived') NOT NULL DEFAULT 'open',
  approval_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'approved',
  completed_at TIMESTAMP NULL,
  worker_completed_at TIMESTAMP NULL,
  client_completed_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, deleted_at TIMESTAMP NULL,
  CONSTRAINT fk_tasks_client FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_tasks_worker FOREIGN KEY (assigned_worker_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_tasks_category FOREIGN KEY (category_id) REFERENCES categories(id),
  CONSTRAINT fk_tasks_community FOREIGN KEY (community_id) REFERENCES communities(id) ON DELETE SET NULL,
  CONSTRAINT fk_tasks_organization FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL,
  INDEX idx_tasks_search (status,category_id,community_id,due_at),
  INDEX idx_tasks_client (client_id),
  FULLTEXT KEY ft_tasks (title,description,location)
) ENGINE=InnoDB;

CREATE TABLE task_files (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  task_id BIGINT UNSIGNED NOT NULL,
  uploaded_by BIGINT UNSIGNED NOT NULL,
  path VARCHAR(255) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(120) NOT NULL,
  size_bytes BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_task_files_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  CONSTRAINT fk_task_files_user FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE applications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  task_id BIGINT UNSIGNED NOT NULL,
  worker_id BIGINT UNSIGNED NOT NULL,
  message TEXT NOT NULL,
  cv_path VARCHAR(255) NULL,
  letter_path VARCHAR(255) NULL,
  bid_amount DECIMAL(12,2) NOT NULL,
  status ENUM('pending','accepted','rejected','withdrawn') NOT NULL DEFAULT 'pending',
  response TEXT NULL,
  response_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  CONSTRAINT fk_applications_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  CONSTRAINT fk_applications_worker FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY uq_task_worker (task_id,worker_id),
  INDEX idx_applications_status (status)
) ENGINE=InnoDB;

CREATE TABLE payments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  task_id BIGINT UNSIGNED NOT NULL,
  payer_id BIGINT UNSIGNED NOT NULL,
  payee_id BIGINT UNSIGNED NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  platform_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
  method ENUM('cash','mobile_money','bank') NOT NULL DEFAULT 'mobile_money',
  provider_reference VARCHAR(120) NULL,
  status ENUM('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  paid_at TIMESTAMP NULL,
  paid_out_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  CONSTRAINT fk_payments_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  CONSTRAINT fk_payments_payer FOREIGN KEY (payer_id) REFERENCES users(id),
  CONSTRAINT fk_payments_payee FOREIGN KEY (payee_id) REFERENCES users(id),
  INDEX idx_payments_status (status,paid_at)
) ENGINE=InnoDB;

CREATE TABLE wallet_deposits (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  method ENUM('mobile_money','bank','cash') NOT NULL DEFAULT 'mobile_money',
  provider_reference VARCHAR(120) NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_wallet_deposits_user FOREIGN KEY (user_id) REFERENCES users(id),
  INDEX idx_wallet_deposits_user (user_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE withdrawals (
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

CREATE TABLE ratings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  task_id BIGINT UNSIGNED NOT NULL,
  reviewer_id BIGINT UNSIGNED NOT NULL,
  reviewee_id BIGINT UNSIGNED NOT NULL,
  rating TINYINT UNSIGNED NOT NULL,
  review TEXT NULL,
  status ENUM('published','reported','hidden') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP NULL,
  CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5),
  CONSTRAINT fk_ratings_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  CONSTRAINT fk_ratings_reviewer FOREIGN KEY (reviewer_id) REFERENCES users(id),
  CONSTRAINT fk_ratings_reviewee FOREIGN KEY (reviewee_id) REFERENCES users(id),
  INDEX idx_ratings_reviewee (reviewee_id,status)
) ENGINE=InnoDB;

CREATE TABLE conversations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  task_id BIGINT UNSIGNED NOT NULL,
  client_id BIGINT UNSIGNED NOT NULL,
  worker_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  CONSTRAINT fk_conversations_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  CONSTRAINT fk_conversations_client FOREIGN KEY (client_id) REFERENCES users(id),
  CONSTRAINT fk_conversations_worker FOREIGN KEY (worker_id) REFERENCES users(id),
  UNIQUE KEY uq_conversation (task_id,client_id,worker_id)
) ENGINE=InnoDB;

CREATE TABLE messages (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  conversation_id BIGINT UNSIGNED NOT NULL,
  sender_id BIGINT UNSIGNED NOT NULL,
  body TEXT NOT NULL,
  file_path VARCHAR(255) NULL,
  read_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_messages_conversation FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
  CONSTRAINT fk_messages_sender FOREIGN KEY (sender_id) REFERENCES users(id),
  INDEX idx_messages_read (conversation_id,read_at)
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(160) NOT NULL,
  body TEXT NOT NULL,
  url VARCHAR(255) NULL,
  read_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_notifications_user_read (user_id,read_at)
) ENGINE=InnoDB;

CREATE TABLE announcements (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  type VARCHAR(60) NOT NULL DEFAULT 'announcement',
  status VARCHAR(40) NOT NULL DEFAULT 'published',
  published_at DATETIME NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  venue VARCHAR(180) NOT NULL,
  starts_at DATETIME NOT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'published',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE cms_pages (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(160) NOT NULL UNIQUE,
  title VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  type VARCHAR(60) NOT NULL DEFAULT 'page',
  status VARCHAR(40) NOT NULL DEFAULT 'published',
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

INSERT INTO cms_pages (slug, title, body, type, status, sort_order) VALUES
('how-to-post-a-task', 'How do I post a task?', 'Register as a client, then click "Post a Task" from your dashboard. Add a clear title, category, budget and location so workers in your area can find you quickly.', 'faq', 'published', 1),
('how-to-become-a-worker', 'How do I become a worker?', 'Create an account and choose "Become a Worker". Complete your profile with your skills, experience, availability and location, then start applying for tasks in your community.', 'faq', 'published', 2),
('worker-verification', 'How are workers verified?', 'Workers build trust through community verification, ratings from completed tasks, detailed profiles and admin oversight. Verified profiles are clearly marked on the platform.', 'faq', 'published', 3),
('platform-costs', 'What does it cost to use CTMS?', 'Posting tasks and applying for jobs is free. Any low-cost platform fees, where applicable, are clearly shown before you confirm a transaction.', 'faq', 'published', 4),
('how-payments-work', 'How do payments work?', 'Agree on the budget with your worker, then pay only after the task is completed to your satisfaction. Reviews are recorded after every completed job to keep quality high.', 'faq', 'published', 5),
('covered-areas', 'Which areas are covered?', 'The platform serves the Banda community in Nakawa Division and its surrounding zones, with hyper-local matching across nearby communities.', 'faq', 'published', 6);

CREATE TABLE testimonials (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(140) NOT NULL,
  role VARCHAR(140) NOT NULL,
  quote TEXT NOT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'published',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

INSERT INTO testimonials (name, role, quote, status) VALUES
('Grace Nakato', 'Homeowner, Banda', 'I posted a plumbing job in the morning and had a verified worker at my door by afternoon. So convenient compared to asking around the neighbourhood.', 'published'),
('David Okello', 'Landlord, Kireka', 'CTMS made managing repairs across my rental units much easier. Clear budgets, ratings and one place for everything.', 'published'),
('Sarah Namuli', 'Worker', 'I found regular work through the platform and my clients can see my rating. It has changed how I market my skills.', 'published');

CREATE TABLE partners (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  website VARCHAR(255) NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE newsletter_subscribers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL UNIQUE,
  created_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE password_resets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL,
  token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL,
  INDEX idx_password_resets_email (email)
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  action VARCHAR(80) NOT NULL,
  entity VARCHAR(80) NOT NULL,
  entity_id BIGINT UNSIGNED NULL,
  ip_address VARCHAR(80) NULL,
  user_agent VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_audit_entity (entity,entity_id),
  INDEX idx_audit_created (created_at)
) ENGINE=InnoDB;

DELIMITER //
CREATE TRIGGER trg_application_notify AFTER INSERT ON applications
FOR EACH ROW
BEGIN
  INSERT INTO notifications (user_id,title,body,url,created_at)
  SELECT client_id,'New task application',CONCAT('A worker applied for ',title),CONCAT('tasks/show?id=',id),NOW()
  FROM tasks WHERE id=NEW.task_id;
END//
CREATE TRIGGER trg_task_assigned_payment AFTER UPDATE ON tasks
FOR EACH ROW
BEGIN
  IF NEW.status='assigned' AND OLD.status <> 'assigned' AND NEW.assigned_worker_id IS NOT NULL THEN
    INSERT INTO notifications (user_id,title,body,url,created_at) VALUES (NEW.assigned_worker_id,'You have been hired',CONCAT('You were selected for ',NEW.title),CONCAT('tasks/show?id=',NEW.id),NOW());
  END IF;
END//
DELIMITER ;
