-- =============================================================
-- RP HUYE SMARTCARD – Seed Data (SQL portion)
-- Inserts all lookup values, configuration, and demo records
-- EXCEPT user passwords — those are in seed.php
-- =============================================================
-- Safe to run more than once: uses INSERT IGNORE throughout
-- =============================================================

USE rp_huye_smartcard;

SET FOREIGN_KEY_CHECKS = 0;

-- =============================================================
-- A. ROLES & PERMISSIONS
-- =============================================================

INSERT IGNORE INTO roles (id, code, label, description, is_admin) VALUES
  (1, 'super-admin',    'Super Administrator',           'Full system access; can assign/remove roles',      1),
  (2, 'card-officer',   'Card Management Officer',       'Generate, manage and process cards',               1),
  (3, 'registrar',      'Registrar',                     'Manage student records and academic data',         1),
  (4, 'student-affairs','Student Affairs Administrator', 'Manage student welfare and notifications',         1),
  (5, 'dept-admin',     'Department Administrator',      'View students and reports within own department',  1),
  (6, 'student',        'Student',                       'Student portal access',                            0);

INSERT IGNORE INTO permissions (id, code, label) VALUES
  (1,  'view-students',      'View student records'),
  (2,  'add-student',        'Register new students'),
  (3,  'edit-student',       'Edit student information'),
  (4,  'delete-student',     'Delete/deactivate students'),
  (5,  'generate-card',      'Generate student ID cards'),
  (6,  'manage-cards',       'Activate/deactivate/replace cards'),
  (7,  'view-requests',      'View card requests'),
  (8,  'process-requests',   'Approve/reject card requests'),
  (9,  'send-notification',  'Send notifications to students'),
  (10, 'view-reports',       'View analytics and reports'),
  (11, 'manage-academics',   'Manage academic years, levels, intakes'),
  (12, 'manage-departments', 'Create/edit departments'),
  (13, 'manage-programmes',  'Create/edit programmes'),
  (14, 'manage-settings',    'Change system settings'),
  (15, 'assign-roles',       'Assign/remove admin roles (Super Admin only)'),
  (16, 'view-activity-logs', 'View full activity audit log'),
  (17, 'approve-updates',    'Approve student information update requests'),
  (18, 'send-info-request',  'Send card info confirmation requests to students');

-- role_permissions: super-admin gets everything
INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES
  (1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,8),(1,9),(1,10),
  (1,11),(1,12),(1,13),(1,14),(1,15),(1,16),(1,17),(1,18);

-- card-officer
INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES
  (2,1),(2,5),(2,6),(2,7),(2,8),(2,10),(2,16),(2,18);

-- registrar
INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES
  (3,1),(3,2),(3,3),(3,10),(3,11),(3,17);

-- student-affairs
INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES
  (4,1),(4,2),(4,3),(4,7),(4,8),(4,9),(4,17);

-- dept-admin
INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES
  (5,1),(5,10);

-- =============================================================
-- B. DEPARTMENTS (D001–D006 from storage.js)
-- =============================================================

INSERT IGNORE INTO departments (id, code, name, hod_name, description, status) VALUES
  (1, 'ICT', 'Information and Communication Technology',
      'Dr. Jean Pierre NSHIMIYIMANA',
      'Covers computing, networking, and software development programmes.', 'active'),
  (2, 'ENG', 'Engineering',
      'Eng. Alice UWIMANA',
      'Mechanical, Electrical and Civil Engineering disciplines.', 'active'),
  (3, 'BUS', 'Business and Management',
      'Dr. Patrick HABIMANA',
      'Commerce, accounting and entrepreneurship programmes.', 'active'),
  (4, 'AGR', 'Agriculture',
      'Agr. Marie MUKAMANA',
      'Crop science, animal production, and agribusiness.', 'active'),
  (5, 'HSC', 'Health Sciences',
      'Dr. Emmanuel BIZIMANA',
      'Nursing, public health, and community health.', 'active'),
  (6, 'TOU', 'Tourism and Hospitality',
      'Ms. Diane UWASE',
      'Tourism management and hotel administration.', 'active');

-- =============================================================
-- C. PROGRAMMES (P001–P009 from storage.js)
-- =============================================================

INSERT IGNORE INTO programmes (id, code, name, department_id, duration_years, level, status) VALUES
  (1, 'DIT', 'Diploma in Information Technology',          1, 3, 'Advanced Diploma', 'active'),
  (2, 'DCN', 'Diploma in Computer Networking',             1, 3, 'Advanced Diploma', 'active'),
  (3, 'DME', 'Diploma in Mechanical Engineering',          2, 3, 'Advanced Diploma', 'active'),
  (4, 'DEE', 'Diploma in Electrical Engineering',          2, 3, 'Advanced Diploma', 'active'),
  (5, 'DBA', 'Diploma in Business Administration',         3, 2, 'Diploma',          'active'),
  (6, 'DAC', 'Diploma in Accounting',                      3, 2, 'Diploma',          'active'),
  (7, 'DCP', 'Diploma in Crop Production',                 4, 2, 'Diploma',          'active'),
  (8, 'DNG', 'Advanced Diploma in Nursing',                5, 3, 'Advanced Diploma', 'active'),
  (9, 'DTH', 'Diploma in Tourism and Hotel Management',    6, 2, 'Diploma',          'active');

-- =============================================================
-- D. ACADEMIC YEARS, SEMESTERS, LEVELS, INTAKES
-- =============================================================

INSERT IGNORE INTO academic_years (id, label, start_date, end_date, is_current) VALUES
  (1, '2023-2024', '2023-09-01', '2024-08-31', 0),
  (2, '2024-2025', '2024-09-01', '2025-08-31', 0),
  (3, '2025-2026', '2025-09-01', '2026-08-31', 0),
  (4, '2026-2027', '2026-09-01', '2027-08-31', 1);

INSERT IGNORE INTO semesters (id, name, months_desc, sort_order) VALUES
  (1, 'Semester 1',              'September – January', 1),
  (2, 'Semester 2',              'February – June',     2),
  (3, 'Trimester / Recess',      'July – August',       3);

INSERT IGNORE INTO academic_levels (id, short_name, full_name, sort_order) VALUES
  (1, 'L4Y1', 'Level 4 Year 1', 1),
  (2, 'L4Y2', 'Level 4 Year 2', 2),
  (3, 'L5Y1', 'Level 5 Year 1', 3),
  (4, 'L5Y2', 'Level 5 Year 2', 4),
  (5, 'L6Y1', 'Level 6 Year 1', 5),
  (6, 'L6Y2', 'Level 6 Year 2', 6),
  (7, 'L6Y3', 'Level 6 Year 3', 7);

INSERT IGNORE INTO intakes (id, label, sort_order) VALUES
  (1, 'August 2023',  1),
  (2, 'January 2024', 2),
  (3, 'August 2024',  3),
  (4, 'January 2025', 4),
  (5, 'August 2025',  5),
  (6, 'August 2026',  6);

-- =============================================================
-- E. STUDENTS (STU001–STU015 from storage.js)
-- =============================================================
-- Note: users table entries (student accounts) are inserted by seed.php
-- photo_url uses pravatar demo URLs from storage.js

INSERT IGNORE INTO students
  (id, reg_no, first_name, middle_name, last_name, gender, dob, nationality,
   email, phone, department_id, programme_id, level_id, academic_year_id,
   semester_id, intake_id, admission_date, graduation_date,
   status, sponsorship, photo_url, address, emergency_name, emergency_phone, card_status)
VALUES
  (1,  '25RP10198', 'Kevin',    NULL,    'ISHIMWE',       'Male',   '2003-05-14', 'Rwandan',
       'keivinishimwe8@gmail.com',     '+250788123456', 1, 1, 5, 4, 1, 5,
       '2025-08-20', '2026-08-31', 'Active',    'Government',
       'https://i.pravatar.cc/150?img=1',  'KN 5 Ave, Kigali',
       'Jean ISHIMWE', '+250788001001', 'none'),

  (2,  '25RP11291', 'Amina',    NULL,    'UMUTONIWASE',   'Female', '2004-02-28', 'Rwandan',
       'amina.umutoniwase@rp.ac.rw',   '+250782345678', 1, 1, 5, 4, 1, 5,
       '2025-08-20', '2026-08-31', 'Active',    'Government',
       'https://i.pravatar.cc/150?img=2',  'Huye District, Southern Province',
       'Pierre UMUTONIWASE', '+250788002002', 'none'),

  (3,  '24RP20045', 'Eric',     NULL,    'NIYONZIMA',     'Male',   '2003-11-10', 'Rwandan',
       'eric.niyonzima@rp.ac.rw',      '+250783456789', 2, 3, 4, 4, 1, 3,
       '2024-08-20', '2027-08-31', 'Active',    'Government',
       'https://i.pravatar.cc/150?img=3',  'Muhanga, Southern Province',
       'Alice NIYONZIMA', '+250788003003', 'none'),

  (4,  '24RP20098', 'Grace',    NULL,    'UWIMANA',       'Female', '2004-07-22', 'Rwandan',
       'grace.uwimana@rp.ac.rw',       '+250784567890', 3, 5, 2, 4, 1, 3,
       '2024-08-20', '2026-08-31', 'Active',    'Private',
       'https://i.pravatar.cc/150?img=4',  'Ruhango, Southern Province',
       'John UWIMANA', '+250788004004', 'none'),

  (5,  '23RP30123', 'David',    NULL,    'HAKIZIMANA',    'Male',   '2002-09-05', 'Rwandan',
       'david.hakizimana@rp.ac.rw',    '+250785678901', 1, 2, 7, 4, 1, 1,
       '2023-08-20', '2026-08-31', 'Active',    'Government',
       'https://i.pravatar.cc/150?img=5',  'Nyanza, Southern Province',
       'Marie HAKIZIMANA', '+250788005005', 'none'),

  (6,  '25RP10234', 'Liliane',  NULL,    'MUKAMANA',      'Female', '2004-04-18', 'Rwandan',
       'liliane.mukamana@rp.ac.rw',    '+250786789012', 5, 8, 3, 4, 1, 5,
       '2025-08-20', '2027-08-31', 'Active',    'Government',
       'https://i.pravatar.cc/150?img=6',  'Gisagara, Southern Province',
       'Paul MUKAMANA', '+250788006006', 'none'),

  (7,  '25RP10301', 'Jean',     'Pierre','NSHIMIYIMANA',  'Male',   '2003-12-30', 'Rwandan',
       'jp.nshimiyimana@rp.ac.rw',     '+250787890123', 2, 4, 3, 4, 1, 5,
       '2025-08-20', '2028-08-31', 'Active',    'Government',
       'https://i.pravatar.cc/150?img=7',  'Kamonyi, Southern Province',
       'Claudine NSHIMIYIMANA', '+250788007007', 'none'),

  (8,  '24RP20156', 'Sandrine', NULL,    'UWASE',         'Female', '2004-08-11', 'Rwandan',
       'sandrine.uwase@rp.ac.rw',      '+250788901234', 6, 9, 2, 4, 1, 3,
       '2024-08-20', '2026-08-31', 'Active',    'Private',
       'https://i.pravatar.cc/150?img=8',  'Butare, Southern Province',
       'Emmanuel UWASE', '+250788008008', 'none'),

  (9,  '23RP30210', 'Patrick',  NULL,    'HABIMANA',      'Male',   '2002-06-25', 'Rwandan',
       'patrick.habimana@rp.ac.rw',    '+250789012345', 4, 7, 4, 4, 1, 1,
       '2023-08-20', '2025-08-31', 'Graduated', 'Government',
       'https://i.pravatar.cc/150?img=9',  'Nyaruguru, Southern Province',
       'Diane HABIMANA', '+250788009009', 'none'),

  (10, '26RP40011', 'Chantal',  NULL,    'BIZIMANA',      'Female', '2005-01-15', 'Rwandan',
       'chantal.bizimana@rp.ac.rw',    '+250780123456', 1, 1, 1, 4, 1, 6,
       '2026-08-20', '2028-08-31', 'Active',    'Government',
       'https://i.pravatar.cc/150?img=10', 'Huye, Southern Province',
       'Gerard BIZIMANA', '+250788010010', 'none'),

  (11, '26RP40022', 'Innocent', NULL,    'NZABONIMPA',    'Male',   '2005-03-20', 'Rwandan',
       'innocent.nzabonimpa@rp.ac.rw', '+250781234567', 3, 6, 1, 4, 1, 6,
       '2026-08-20', '2028-08-31', 'Active',    'Private',
       'https://i.pravatar.cc/150?img=11', 'Rusizi, Western Province',
       'Monique NZABONIMPA', '+250788011011', 'none'),

  (12, '24RP20178', 'Vestine',  NULL,    'NYIRANEZA',     'Female', '2003-10-07', 'Rwandan',
       'vestine.nyiraneza@rp.ac.rw',   '+250782345670', 2, 3, 4, 4, 1, 3,
       '2024-08-20', '2027-08-31', 'Inactive',  'Government',
       'https://i.pravatar.cc/150?img=12', 'Ngoma, Eastern Province',
       'Daniel NYIRANEZA', '+250788012012', 'none'),

  (13, '25RP10399', 'Faustin',  NULL,    'MUGABO',        'Male',   '2003-07-14', 'Rwandan',
       'faustin.mugabo@rp.ac.rw',      '+250783456701', 5, 8, 3, 4, 1, 5,
       '2025-08-20', '2027-08-31', 'Active',    'Government',
       'https://i.pravatar.cc/150?img=13', 'Muhanga, Southern Province',
       'Josiane MUGABO', '+250788013013', 'none'),

  (14, '26RP40033', 'Brigitte', NULL,    'UWINGABIRE',    'Female', '2005-05-30', 'Rwandan',
       'brigitte.uwingabire@rp.ac.rw', '+250784567012', 6, 9, 1, 4, 1, 6,
       '2026-08-20', '2028-08-31', 'Active',    'Government',
       'https://i.pravatar.cc/150?img=14', 'Rubavu, Western Province',
       'Albert UWINGABIRE', '+250788014014', 'none'),

  (15, '23RP30299', 'Cedric',   NULL,    'NKURUNZIZA',    'Male',   '2001-12-04', 'Rwandan',
       'cedric.nkurunziza@rp.ac.rw',   '+250785678013', 4, 7, 6, 4, 1, 1,
       '2023-08-20', '2025-08-31', 'Active',    'Government',
       'https://i.pravatar.cc/150?img=15', 'Karongi, Western Province',
       'Solange NKURUNZIZA', '+250788015015', 'none');

-- =============================================================
-- F. STUDENT CARDS (CARD0001–CARD0010)
-- Note: generated_by = admin user id 1 (Super Admin, inserted by seed.php)
-- We defer these to seed.php since they depend on user IDs from that script.
-- A placeholder comment marks where seed.php will add them.
-- =============================================================
-- Card data inserted by seed.php after admin users are created.

-- =============================================================
-- G. CARD REQUEST TYPES
-- =============================================================

INSERT IGNORE INTO card_request_types (id, code, label) VALUES
  (1, 'first-time',  'First-Time Card'),
  (2, 'lost',        'Lost Card Replacement'),
  (3, 'damaged',     'Damaged Card Replacement'),
  (4, 'correction',  'Information Correction'),
  (5, 'expired',     'Expired Card Replacement');

-- =============================================================
-- J. CARD FEE TYPES & PAYMENT METHODS
-- =============================================================

INSERT IGNORE INTO card_fee_types (id, code, label, amount, currency) VALUES
  (1, 'new-card',    'New Student ID Card',              2000.00, 'RWF'),
  (2, 'replacement', 'Replacement Card (lost/damaged)', 3000.00, 'RWF');

INSERT IGNORE INTO payment_methods (id, code, label) VALUES
  (1, 'mtn-momo',      'MTN MoMo'),
  (2, 'airtel-money',  'Airtel Money'),
  (3, 'bank-transfer', 'Bank Transfer');

-- =============================================================
-- N. SYSTEM SETTINGS (from storage.js DEFAULT_SETTINGS)
-- =============================================================

INSERT INTO system_settings (setting_key, setting_val, description)
VALUES
  ('college_name',       'Rwanda Polytechnic – Huye College',  'Full college name'),
  ('college_short',      'RP Huye',                             'Short name for cards and UI'),
  ('address',            'Huye District, Southern Province',    'College physical address'),
  ('po_box',             'P.O BOX: 572 HUYE-RWANDA',           'Postal address'),
  ('email',              'info@iprchuye.rp.ac.rw',             'Official contact email'),
  ('website',            'www.iprchuye.rp.ac.rw',              'College website'),
  ('phone',              '+250 791 447 408',                    'Main phone number'),
  ('current_year_id',    '4',                                   'FK value for academic_years.id currently active'),
  ('card_validity_months','12',                                  'How many months a card is valid after issue'),
  ('motto',              'Skills for a better destiny',         'College motto for cards'),
  ('principal_name',     'The Principal',                       'Printed on card as signature label'),
  ('logo_path',          NULL,                                  'Path/URL to college logo image')
ON DUPLICATE KEY UPDATE setting_val = VALUES(setting_val);

-- =============================================================
-- K. NOTIFICATIONS (6 from storage.js)
-- Note: sent_by references admin user id 1; inserted by seed.php
-- These are inserted by seed.php after users are created.
-- =============================================================

-- =============================================================
-- O. FAQ ITEMS (from student/support.html accordion)
-- =============================================================

INSERT IGNORE INTO faq_items (id, question, answer, sort_order, is_active) VALUES
  (1, 'How do I get my student ID card?',
      'Your student ID card is generated by administration after you complete registration. You will receive a notification when it is ready. You can also submit a first-time card request through the Card Requests page.',
      1, 1),
  (2, 'How long is my card valid?',
      'Student ID cards are typically valid for one academic year. You will need to request a renewal at the start of each new academic year.',
      2, 1),
  (3, 'What do I do if I lose my card?',
      'Report the loss immediately through the Card Requests page by selecting "Lost Card Replacement". Lost cards will be deactivated to prevent misuse.',
      3, 1),
  (4, 'Can I download a digital copy of my card?',
      'Yes. Visit "My Student Card" and click "Download Card as PDF" to save a digital copy.',
      4, 1),
  (5, 'How do I correct wrong information on my card?',
      'Submit a correction request through your Profile page or via the Card Requests section. The Registrar will review and update your records.',
      5, 1),
  (6, 'How is the QR code on my card used?',
      'The QR code links to a unique verification reference. College security or administration can scan it to confirm your card is valid, active and belongs to you.',
      6, 1);

-- =============================================================
-- CARD TEMPLATE SETTINGS
-- =============================================================

INSERT IGNORE INTO card_template_settings (setting_key, setting_value, description) VALUES
  ('card_width_in',   '3.375', 'Card physical width in inches (CR-80 standard)'),
  ('card_height_in',  '2.125', 'Card physical height in inches'),
  ('card_color_top',  '#0d2137', 'Top gradient color on card front'),
  ('card_color_bot',  '#1565C0', 'Bottom gradient color on card front'),
  ('show_qr_front',   '1',     '1 = show QR on card front'),
  ('show_qr_back',    '1',     '1 = show QR on card back'),
  ('qr_size_px',      '90',    'QR code size in pixels on rendered card');

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================
-- END OF seed.sql
-- =============================================================
