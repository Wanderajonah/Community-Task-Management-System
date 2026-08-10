-- =============================================================
-- Community Task Management System (CTMS) - Mock data
-- Consolidated demo data for the case study: Banda, Nakawa Division.
-- Combines the community zones, categories, demo accounts,
-- organisations, announcements, job adverts and applications.
--
-- Import AFTER schema.sql, e.g. in phpMyAdmin or:
--   mysql -u root < database/sql/mockdata.sql
--
-- Demo login password for every seeded account: Password@123
--   Admin :  admin@test.com
--   Client:  client@test.com   (also newclient@test.com)
--   Worker:  worker@test.com   (also anita@test.com)
--
-- Idempotent: safe to run more than once.
-- =============================================================

CREATE DATABASE IF NOT EXISTS ctms_banda;
USE ctms_banda;

-- -------------------------------------------------------------
-- 1. Banda Parish zones (Nakawa Division) - the case-study area
-- -------------------------------------------------------------
INSERT IGNORE INTO communities (id, name, division, status, created_at) VALUES
(1, 'Banda Zone B1', 'Nakawa Division', 'active', NOW()),
(2, 'Banda Zone B2', 'Nakawa Division', 'active', NOW()),
(3, 'Banda Zone B3', 'Nakawa Division', 'active', NOW()),
(4, 'Banda Zone B4', 'Nakawa Division', 'active', NOW()),
(5, 'Banda Zone B5', 'Nakawa Division', 'active', NOW());

-- -------------------------------------------------------------
-- 2. Job categories used across the platform
-- -------------------------------------------------------------
INSERT IGNORE INTO categories (id, name, icon, description, status, created_at) VALUES
(1,  'Cleaning',           'bi-brush',         'House, office and market cleaning services', 'active', NOW()),
(2,  'Plumbing',           'bi-droplet-half',  'Pipe fitting, repairs and water installations', 'active', NOW()),
(3,  'Electrical',         'bi-lightning',     'Wiring, fittings and electrical repairs', 'active', NOW()),
(4,  'Painting',           'bi-palette',       'Interior and exterior painting jobs', 'active', NOW()),
(5,  'Carpentry',          'bi-hammer',        'Furniture making, repairs and fittings', 'active', NOW()),
(6,  'Gardening',          'bi-flower1',       'Lawn care, landscaping and garden maintenance', 'active', NOW()),
(7,  'Construction',       'bi-bricks',        'Building, loading and manual labour support', 'active', NOW()),
(8,  'Domestic Work',      'bi-house-heart',   'House help, cooking and home care', 'active', NOW()),
(9,  'Delivery & Logistics','bi-truck',        'Boda deliveries, moving and errands', 'active', NOW()),
(10, 'Security',           'bi-shield-lock',   'Night guards and community patrols', 'active', NOW()),
(11, 'Teaching & Tutoring','bi-mortarboard',   'Home and holiday tutoring, adult classes', 'active', NOW()),
(12, 'Sales & Marketing',  'bi-bag-check',     'Market sales, promotion and vending', 'active', NOW());

-- -------------------------------------------------------------
-- 3. Demo accounts (admin, client, worker) - Password@123
-- -------------------------------------------------------------
INSERT IGNORE INTO users (id, community_id, name, email, phone, password, role, status, created_at, updated_at) VALUES
(1, NULL, 'System Admin',     'admin@test.com',       '+256 700 000 001', '$2y$12$F3a4jNprn2IFCEMnC5OxWOHOwnxVkPhYE6u8rQM3YnQih52A2fe1O', 'admin',   'active', NOW(), NOW()),
(2, NULL, 'Alice Client',     'client@test.com',      '+256 700 000 002', '$2y$12$F3a4jNprn2IFCEMnC5OxWOHOwnxVkPhYE6u8rQM3YnQih52A2fe1O', 'client',  'active', NOW(), NOW()),
(3, 1,    'Bob Worker',       'worker@test.com',      '+256 700 000 003', '$2y$12$F3a4jNprn2IFCEMnC5OxWOHOwnxVkPhYE6u8rQM3YnQih52A2fe1O', 'worker',  'active', NOW(), NOW()),
(5, NULL, 'New Client',       'newclient@test.com',   '+256 700 000 005', '$2y$12$F3a4jNprn2IFCEMnC5OxWOHOwnxVkPhYE6u8rQM3YnQih52A2fe1O', 'client',  'active', NOW(), NOW()),
(7, 3,    'Anita Norah',      'anita@test.com',       '+256 700 000 007', '$2y$12$F3a4jNprn2IFCEMnC5OxWOHOwnxVkPhYE6u8rQM3YnQih52A2fe1O', 'worker',  'active', NOW(), NOW());

-- Profile records for the demo accounts
INSERT IGNORE INTO profiles (user_id, bio, address, created_at, updated_at) VALUES
(1, 'Platform administrator for the Community Task Management System.', 'Banda, Nakawa Division', NOW(), NOW()),
(2, 'Hires trusted local workers for home and business tasks.', 'Banda, Nakawa Division', NOW(), NOW()),
(3, 'Experienced cleaner and handyman with over 3 years of local work.', 'Banda Zone B1', NOW(), NOW()),
(5, 'Posts jobs on behalf of the community.', 'Banda, Nakawa Division', NOW(), NOW()),
(7, 'Boda rider with a valid stage permit covering Banda and Nakawa routes.', 'Banda Zone B3', NOW(), NOW());

-- Worker profiles for the demo workers
INSERT IGNORE INTO worker_profiles (user_id, availability_status, experience_years, hourly_rate, verification_status, verified_at, created_at, updated_at) VALUES
(3, 'available', 3, 10000.00, 'verified', NOW(), NOW(), NOW()),
(7, 'available', 2, 0.00, 'verified', NOW(), NOW(), NOW());

-- -------------------------------------------------------------
-- 4. Organisations that advertise jobs in and around Banda
-- -------------------------------------------------------------
INSERT IGNORE INTO organizations (id, name, sector, location, contact_person, phone, email, website, status, created_at) VALUES
(1, 'St. Paul Banda Church of Uganda', 'School & Church', 'Banda Hill, near St. Paul Banda Primary School', 'Reverend Ssentongo David', '+256 700 112 233', 'office@stpaulbanda.org', 'https://stpaulbanda.org', 'active', NOW()),
(2, 'Reach Out Mbuya', 'NGO', 'Mbuya Hill, Banda Parish, Kinawataka-Mbuya', 'Sr. Grace Nabirye', '+256 772 445 566', 'jobs@reachoutmbuya.org', 'https://reachoutmbuya.org', 'active', NOW()),
(3, 'Banda Market Vendors Association', 'Market Association', 'Banda Market, Banda Zone B5', 'Chairperson Fatuma Nakanwagi', '+256 755 778 899', 'bandamarket@ctms.ug', NULL, 'active', NOW()),
(4, 'Banda Youth Emyooga Group', 'Community Group', 'Banda Community Hall, Banda Zone B2', 'Ndugwa Stephen', '+256 783 990 011', 'bandayouth.emyooga@gmail.com', NULL, 'active', NOW()),
(5, 'KCCA Nakawa Division', 'Local Government', 'Nakawa Division Offices, Kampala-Jinja Road', 'Division Town Clerk', '+256 414 550 000', 'nakawa@kcca.go.ug', 'https://www.kcca.go.ug', 'active', NOW()),
(6, 'Banda Boda Stage (Zone B3)', 'Transport Cooperative', 'Boda Stage, Banda Zone B3, Kampala-Jinja Highway', 'Stage Chairperson Musa Kigozi', '+256 701 223 344', 'bandabodab3@gmail.com', NULL, 'active', NOW()),
(7, 'Kyambogo Estates Residents Association', 'Landlords & Tenants', 'Kyambogo Estates, Banda Parish', 'Mukasa Joseph', '+256 770 556 677', 'kera@ctms.ug', NULL, 'active', NOW()),
(8, 'Kiwatule Joint Landlords & Tenants', 'Landlords & Tenants', 'Kiwatule, bordering Banda to the north', 'Mama Prossy Nanyonga', '+256 782 889 900', 'kiwatulejlt@ctms.ug', NULL, 'active', NOW());

-- -------------------------------------------------------------
-- 5. Job announcements posted on the Banda community notice board
-- -------------------------------------------------------------
INSERT IGNORE INTO announcements (id, title, body, type, status, published_at, created_at) VALUES
(1, 'New job: Boda delivery riders wanted (Banda Zone B3)', 'Banda Boda Stage needs 5 reliable riders for grocery and package deliveries across Banda and Nakawa Division. Daily earnings average UGX 15,000 - 25,000. Must own or access a roadworthy motorcycle and hold a valid permit.', 'opportunity', 'published', NOW(), NOW()),
(2, 'Holiday tutoring volunteers needed at St. Paul Banda Primary School', 'St. Paul Banda Church of Uganda invites job seekers with teaching skills to volunteer for holiday reading and numeracy classes for 60 pupils. Breakfast and lunch provided. A great chance for new graduates to gain experience and references.', 'training', 'published', NOW(), NOW()),
(3, 'Reach Out Mbuya home-care assistants recruitment drive', 'Reach Out Mbuya is recruiting 10 community home-care assistants to support elderly and sick residents in Banda, Mbuya and Kinawataka. 6-month paid contract, UGX 280,000 per month, training provided before deployment.', 'announcement', 'published', NOW(), NOW()),
(4, 'Banda Market weekly clean-up crews', 'The Banda Market Vendors Association contracts weekly clean-up crews every Wednesday and Saturday morning. Payment of UGX 8,000 per hour paid on the spot. Apply online with your CV or application letter.', 'opportunity', 'published', NOW(), NOW());

-- -------------------------------------------------------------
-- 6. Realistic job adverts (tasks) - qualifications, skills,
--    age bracket, paid/volunteer, pay rate and period
-- -------------------------------------------------------------
INSERT INTO tasks (client_id, category_id, community_id, organization_id, title, description,
  budget, job_type, pay_rate, pay_period, qualifications, required_skills, min_age, max_age,
  currency, location, latitude, longitude, due_at, status, approval_status, created_at)
SELECT 5, 1, 1, 3, 'Market cleaning crew (2 days, immediate)', 'Clean the market stalls, aisles and drainage channels of Banda Market ahead of the weekend trade. Tools and gloves provided. Work in a team of four under the market supervisor. Payment is per hour and paid on the spot by the association.',
  16000.00, 'paid', 8000.00, 'per_hour', 'No formal qualifications required; must be physically fit and able to work from 7:00am. Previous cleaning or market work is an added advantage. Candidates aged 18-40 preferred per community guidelines.',
  'Cleaning, team work, physical fitness', 18, 40, 'UGX', 'Banda Market, Banda Zone B5', 0.3320580, 32.6092470, DATE_ADD(NOW(), INTERVAL 3 DAY), 'open', 'approved', NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM tasks WHERE title='Market cleaning crew (2 days, immediate)');

INSERT INTO tasks (client_id, category_id, community_id, organization_id, title, description,
  budget, job_type, pay_rate, pay_period, qualifications, required_skills, min_age, max_age,
  currency, location, latitude, longitude, due_at, status, approval_status, created_at)
SELECT 5, 6, 1, 2, 'Home-care assistant (elderly support), Mbuya', 'Reach Out Mbuya needs a caring home-care assistant for home visits to elderly residents in Banda and Mbuya. Duties: bathing support, medication reminders, light cooking and companionship. 6-month contract, full training provided before deployment.',
  280000.00, 'paid', 280000.00, 'per_month', 'Primary leaving certificate minimum; certificate in nursing, home care or first aid is an advantage. Must be trustworthy, patient and able to keep records. Female candidates encouraged. Age 18-35.',
  'Home care, first aid, cooking, record keeping', 18, 35, 'UGX', 'Reach Out Mbuya, Kinawataka-Mbuya', 0.3237120, 32.6118790, DATE_ADD(NOW(), INTERVAL 10 DAY), 'open', 'approved', NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM tasks WHERE title='Home-care assistant (elderly support), Mbuya');

INSERT INTO tasks (client_id, category_id, community_id, organization_id, title, description,
  budget, job_type, pay_rate, pay_period, qualifications, required_skills, min_age, max_age,
  currency, location, latitude, longitude, due_at, status, approval_status, created_at)
SELECT 5, 9, 1, 6, 'Boda delivery rider (Banda Zone B3)', 'Deliver groceries, documents and packages within Banda and Nakawa Division. Own or have access to a roadworthy motorcycle. Riders keep 100% of delivery fees; the stage board deducts a small platform commission of 5% on completed deliveries.',
  15000.00, 'paid', 15000.00, 'per_day', 'Valid riding permit and motorcycle with a valid permit. Good knowledge of Banda and Nakawa Division routes. Trustworthy and sober. Age 18-40.',
  'Riding, navigation, punctuality', 18, 40, 'UGX', 'Banda Boda Stage, Banda Zone B3', 0.3342820, 32.6051270, DATE_ADD(NOW(), INTERVAL 7 DAY), 'open', 'approved', NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM tasks WHERE title='Boda delivery rider (Banda Zone B3)');

INSERT INTO tasks (client_id, category_id, community_id, organization_id, title, description,
  budget, job_type, pay_rate, pay_period, qualifications, required_skills, min_age, max_age,
  currency, location, latitude, longitude, due_at, status, approval_status, created_at)
SELECT 2, 2, 1, 7, 'Plumber needed - burst pipe at Kyambogo Estates', 'A landlord in Kyambogo Estates needs a plumber to replace a burst pipe and install a new water tank connector in a 4-unit rental block. Materials supplied by the owner; labour is a one-off lump-sum payment upon completion.',
  120000.00, 'paid', 120000.00, 'lump_sum', 'At least 2 years plumbing experience or a recognised apprenticeship. Must bring own tools. Ability to follow health and safety guidelines. Age 20-45.',
  'Pipe fitting, tank installation, tool handling', 20, 45, 'UGX', 'Kyambogo Estates, Banda Parish', 0.3444550, 32.6074320, DATE_ADD(NOW(), INTERVAL 5 DAY), 'open', 'approved', NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM tasks WHERE title='Plumber needed - burst pipe at Kyambogo Estates');

INSERT INTO tasks (client_id, category_id, community_id, organization_id, title, description,
  budget, job_type, pay_rate, pay_period, qualifications, required_skills, min_age, max_age,
  currency, location, latitude, longitude, due_at, status, approval_status, created_at)
SELECT 5, 4, 1, 8, 'Painter - rental unit repaint (Banda Zone B1)', 'Kiwatule Joint Landlords & Tenants needs a painter to repaint three rental rooms and the verandah of a block in Banda Zone B1. Paint and equipment provided. Pay is per square metre rate agreed before work starts.',
  90000.00, 'paid', 3000.00, 'per_square_metre', 'Painting experience of at least one year; ability to estimate paint quantities. Age 18-45.', 'Painting, surface preparation, accuracy', 18, 45, 'UGX', 'Banda Zone B1', 0.3385140, 32.6186730, DATE_ADD(NOW(), INTERVAL 8 DAY), 'open', 'approved', NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM tasks WHERE title='Painter - rental unit repaint (Banda Zone B1)');

-- -------------------------------------------------------------
-- 7. Example applications - CV + application letter submission
-- -------------------------------------------------------------
INSERT IGNORE INTO applications (task_id, worker_id, message, cv_path, letter_path, bid_amount, status, response, response_at, created_at)
SELECT t.id, 3, 'I am an experienced cleaner from Banda with over 3 years of market and household cleaning. Available immediately and can start this week.', 'uploads/documents/bob-cv.pdf', 'uploads/documents/bob-cover-letter.pdf', 15000.00, 'pending', NULL, NULL, NOW()
FROM tasks t WHERE t.title='Market cleaning crew (2 days, immediate)';

INSERT IGNORE INTO applications (task_id, worker_id, message, cv_path, letter_path, bid_amount, status, response, response_at, created_at)
SELECT t.id, 7, 'Kindly consider my application. I have a valid stage permit and know all Banda and Nakawa Division routes. I own my motorcycle.', 'uploads/documents/anita-cv.pdf', 'uploads/documents/anita-application-letter.pdf', 13000.00, 'accepted', 'Welcome to the stage! Report at Banda Boda Stage, Zone B3, Monday 7:00am with your permit and two passport photos.', DATE_SUB(NOW(), INTERVAL 1 DAY), NOW()
FROM tasks t WHERE t.title='Boda delivery rider (Banda Zone B3)';
