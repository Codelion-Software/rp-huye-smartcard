-- =============================================================
-- RP HUYE SMARTCARD – Complete Database Schema
-- Rwanda Polytechnic – Huye College
-- MySQL 8.0+ / InnoDB / utf8mb4_unicode_ci
-- =============================================================
-- Run order: execute this file once against a fresh MySQL server.
-- Do NOT use this file to reset – use reset_database.sql instead.
-- =============================================================

CREATE DATABASE IF NOT EXISTS rp_huye_smartcard
  CHARACTER SET  utf8mb4
  COLLATE        utf8mb4_unicode_ci;

USE rp_huye_smartcard;

-- Ensure FK checks are on for this session
SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================
-- MODULE A: AUTHENTICATION & USERS
-- =============================================================

-- A1. roles – system roles for both admins and students
CREATE TABLE IF NOT EXISTS roles (
  id          TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  code        VARCHAR(30)      NOT NULL COMMENT 'machine key, e.g. super-admin',
  label       VARCHAR(80)      NOT NULL COMMENT 'display name',
  description VARCHAR(255)     NULL,
  is_admin    TINYINT(1)       NOT NULL DEFAULT 1 COMMENT '1=admin portal role, 0=student role',
  created_at  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_roles_code (code)
) ENGINE=InnoDB COMMENT='System roles shared across admin and student users';

-- A2. permissions – granular permission codes
CREATE TABLE IF NOT EXISTS permissions (
  id          SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  code        VARCHAR(60)       NOT NULL COMMENT 'e.g. generate-card, view-students',
  label       VARCHAR(100)      NOT NULL,
  description VARCHAR(255)      NULL,
  created_at  TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_permissions_code (code)
) ENGINE=InnoDB COMMENT='Granular permission codes';

-- A3. role_permissions – many-to-many
CREATE TABLE IF NOT EXISTS role_permissions (
  role_id       TINYINT UNSIGNED  NOT NULL,
  permission_id SMALLINT UNSIGNED NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  CONSTRAINT fk_rp_role       FOREIGN KEY (role_id)       REFERENCES roles(id)       ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_rp_permission FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Role-to-permission assignments';

-- A4. users – unified login table for admins AND students
CREATE TABLE IF NOT EXISTS users (
  id              INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  email           VARCHAR(150)     NOT NULL,
  password_hash   VARCHAR(255)     NOT NULL COMMENT 'bcrypt hash via PHP password_hash()',
  role_id         TINYINT UNSIGNED NOT NULL,
  is_active       TINYINT(1)       NOT NULL DEFAULT 1,
  student_id      INT UNSIGNED     NULL COMMENT 'FK to students.id; NULL for admin users',
  last_login_at   DATETIME         NULL,
  failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until    DATETIME         NULL COMMENT 'account lock after repeated failures',
  created_at      TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role (role_id),
  KEY idx_users_student (student_id)
  -- FK to students added after students table is created (see bottom of this file)
) ENGINE=InnoDB COMMENT='Unified authentication for all portal users';

-- A5. admin_profiles – extra info for admin users (not students)
CREATE TABLE IF NOT EXISTS admin_profiles (
  user_id    INT UNSIGNED NOT NULL,
  name       VARCHAR(100) NOT NULL,
  avatar_url VARCHAR(500) NULL,
  department_id INT UNSIGNED NULL COMMENT 'For dept-admin scope restriction; NULL = all depts',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  CONSTRAINT fk_ap_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Admin-specific profile data';

-- A6. login_history – audit trail of all login events
CREATE TABLE IF NOT EXISTS login_history (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED    NOT NULL,
  ip_address  VARCHAR(45)     NULL COMMENT 'IPv4 or IPv6',
  user_agent  VARCHAR(500)    NULL,
  status      ENUM('success','failed','locked') NOT NULL DEFAULT 'success',
  attempted_at DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_lh_user (user_id),
  KEY idx_lh_attempted (attempted_at),
  CONSTRAINT fk_lh_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Login attempt audit log';

-- A7. password_resets – secure reset tokens
CREATE TABLE IF NOT EXISTS password_resets (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED NOT NULL,
  token_hash  VARCHAR(255) NOT NULL COMMENT 'SHA-256 hash of reset token',
  expires_at  DATETIME     NOT NULL,
  used_at     DATETIME     NULL,
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_pr_user    (user_id),
  KEY idx_pr_expires (expires_at),
  CONSTRAINT fk_pr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Password reset token store';

-- A8. student_notification_prefs – per-student notification toggles
CREATE TABLE IF NOT EXISTS student_notification_prefs (
  user_id              INT UNSIGNED NOT NULL,
  card_ready           TINYINT(1) NOT NULL DEFAULT 1,
  request_status       TINYINT(1) NOT NULL DEFAULT 1,
  academic_announce    TINYINT(1) NOT NULL DEFAULT 1,
  card_expiry_reminder TINYINT(1) NOT NULL DEFAULT 1,
  updated_at           TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  CONSTRAINT fk_snp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Per-student notification preferences from settings.html';

-- =============================================================
-- MODULE B: DEPARTMENTS
-- =============================================================

CREATE TABLE IF NOT EXISTS departments (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  code          VARCHAR(10)  NOT NULL COMMENT 'Short code e.g. ICT, ENG',
  name          VARCHAR(150) NOT NULL,
  hod_name      VARCHAR(150) NULL COMMENT 'Head of Department display name',
  description   TEXT         NULL,
  status        ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_dept_code (code)
) ENGINE=InnoDB COMMENT='Academic departments';

-- =============================================================
-- MODULE C: PROGRAMMES
-- =============================================================

CREATE TABLE IF NOT EXISTS programmes (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  code          VARCHAR(10)  NOT NULL COMMENT 'e.g. DIT, DCN',
  name          VARCHAR(200) NOT NULL,
  department_id INT UNSIGNED NOT NULL,
  duration_years TINYINT UNSIGNED NOT NULL DEFAULT 2 COMMENT 'Programme length in years',
  level         VARCHAR(80)  NULL COMMENT 'e.g. Advanced Diploma, Diploma',
  status        ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_prog_code (code),
  KEY idx_prog_dept (department_id),
  CONSTRAINT fk_prog_dept FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Academic programmes belonging to departments';

-- =============================================================
-- MODULE D: ACADEMIC MANAGEMENT
-- =============================================================

-- D1. academic_years
CREATE TABLE IF NOT EXISTS academic_years (
  id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  label       VARCHAR(20)   NOT NULL COMMENT 'e.g. 2024-2025',
  start_date  DATE          NULL,
  end_date    DATE          NULL,
  is_current  TINYINT(1)    NOT NULL DEFAULT 0,
  created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_ay_label (label)
) ENGINE=InnoDB COMMENT='Academic years; only one may have is_current=1';

-- D2. semesters
CREATE TABLE IF NOT EXISTS semesters (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(80)  NOT NULL COMMENT 'e.g. Semester 1',
  months_desc VARCHAR(80)  NULL COMMENT 'e.g. September – January',
  sort_order  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sem_name (name)
) ENGINE=InnoDB COMMENT='Fixed semester/period definitions';

-- D3. academic_levels
CREATE TABLE IF NOT EXISTS academic_levels (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  short_name  VARCHAR(10)  NOT NULL COMMENT 'e.g. L4Y1',
  full_name   VARCHAR(80)  NOT NULL COMMENT 'e.g. Level 4 Year 1',
  sort_order  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_al_short (short_name)
) ENGINE=InnoDB COMMENT='Student academic levels (year of study)';

-- D4. intakes
CREATE TABLE IF NOT EXISTS intakes (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  label       VARCHAR(40)  NOT NULL COMMENT 'e.g. August 2025',
  sort_order  INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_intake_label (label)
) ENGINE=InnoDB COMMENT='Admission intake periods';

-- =============================================================
-- MODULE E: STUDENTS
-- =============================================================

CREATE TABLE IF NOT EXISTS students (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  reg_no           VARCHAR(20)  NOT NULL COMMENT 'e.g. 25RP10198',
  first_name       VARCHAR(80)  NOT NULL,
  middle_name      VARCHAR(80)  NULL,
  last_name        VARCHAR(80)  NOT NULL,
  gender           ENUM('Male','Female','Other') NOT NULL,
  dob              DATE         NOT NULL,
  nationality      VARCHAR(60)  NOT NULL DEFAULT 'Rwandan',
  email            VARCHAR(150) NOT NULL,
  phone            VARCHAR(20)  NOT NULL,
  department_id    INT UNSIGNED NOT NULL,
  programme_id     INT UNSIGNED NOT NULL,
  level_id         INT UNSIGNED NOT NULL,
  academic_year_id INT UNSIGNED NOT NULL,
  semester_id      INT UNSIGNED NOT NULL,
  intake_id        INT UNSIGNED NULL,
  admission_date   DATE         NOT NULL,
  graduation_date  DATE         NULL,
  status           ENUM('Active','Inactive','Suspended','Graduated','Deferred','Withdrawn') NOT NULL DEFAULT 'Active',
  sponsorship      ENUM('Government','Private','Scholarship','Other') NOT NULL DEFAULT 'Government',
  photo_url        VARCHAR(500) NULL COMMENT 'URL or path to profile photo',
  address          VARCHAR(255) NULL,
  emergency_name   VARCHAR(150) NULL COMMENT 'Emergency contact full name',
  emergency_phone  VARCHAR(20)  NULL,
  card_status      ENUM('none','active','expired','deactivated','lost','replaced','damaged') NOT NULL DEFAULT 'none',
  created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_student_reg (reg_no),
  UNIQUE KEY uq_student_email (email),
  KEY idx_student_dept   (department_id),
  KEY idx_student_prog   (programme_id),
  KEY idx_student_year   (academic_year_id),
  KEY idx_student_status (status),
  CONSTRAINT fk_stu_dept   FOREIGN KEY (department_id)    REFERENCES departments(id)     ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_stu_prog   FOREIGN KEY (programme_id)     REFERENCES programmes(id)      ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_stu_level  FOREIGN KEY (level_id)         REFERENCES academic_levels(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_stu_year   FOREIGN KEY (academic_year_id) REFERENCES academic_years(id)  ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_stu_sem    FOREIGN KEY (semester_id)      REFERENCES semesters(id)       ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_stu_intake FOREIGN KEY (intake_id)        REFERENCES intakes(id)         ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Core student records; reg_no and email must be unique';

-- E2. student_enrolments – academic history when students progress
CREATE TABLE IF NOT EXISTS student_enrolments (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id       INT UNSIGNED NOT NULL,
  academic_year_id INT UNSIGNED NOT NULL,
  semester_id      INT UNSIGNED NOT NULL,
  level_id         INT UNSIGNED NOT NULL,
  programme_id     INT UNSIGNED NOT NULL,
  status           ENUM('Active','Inactive','Suspended','Graduated','Deferred','Withdrawn') NOT NULL DEFAULT 'Active',
  enrolled_at      DATE         NOT NULL,
  ended_at         DATE         NULL,
  notes            VARCHAR(255) NULL,
  created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_enrl_student (student_id),
  KEY idx_enrl_year    (academic_year_id),
  CONSTRAINT fk_enrl_student FOREIGN KEY (student_id)       REFERENCES students(id)        ON DELETE CASCADE  ON UPDATE CASCADE,
  CONSTRAINT fk_enrl_year    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id)  ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_enrl_sem     FOREIGN KEY (semester_id)      REFERENCES semesters(id)       ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_enrl_level   FOREIGN KEY (level_id)         REFERENCES academic_levels(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_enrl_prog    FOREIGN KEY (programme_id)     REFERENCES programmes(id)      ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Historical academic enrolment records per student';

-- E3. student_status_history
CREATE TABLE IF NOT EXISTS student_status_history (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id  INT UNSIGNED NOT NULL,
  old_status  VARCHAR(30)  NULL,
  new_status  VARCHAR(30)  NOT NULL,
  changed_by  INT UNSIGNED NULL COMMENT 'admin user id',
  reason      VARCHAR(255) NULL,
  changed_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_ssh_student (student_id),
  CONSTRAINT fk_ssh_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Audit trail of student status changes';

-- =============================================================
-- MODULE F: STUDENT ID CARDS
-- =============================================================

-- F1. card_batches – for bulk generation tracking
CREATE TABLE IF NOT EXISTS card_batches (
  id              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  batch_ref       VARCHAR(40)   NOT NULL COMMENT 'e.g. BATCH-2026-001',
  generated_by    INT UNSIGNED  NOT NULL COMMENT 'admin user id',
  department_id   INT UNSIGNED  NULL,
  programme_id    INT UNSIGNED  NULL,
  academic_year_id INT UNSIGNED NULL,
  total_requested INT UNSIGNED  NOT NULL DEFAULT 0,
  total_generated INT UNSIGNED  NOT NULL DEFAULT 0,
  total_failed    INT UNSIGNED  NOT NULL DEFAULT 0,
  status          ENUM('pending','processing','completed','failed') NOT NULL DEFAULT 'pending',
  notes           TEXT          NULL,
  created_at      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  completed_at    DATETIME      NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_batch_ref (batch_ref),
  KEY idx_cb_generated_by (generated_by),
  CONSTRAINT fk_cb_gen_by FOREIGN KEY (generated_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Bulk card generation batch records';

-- F2. student_cards – the core card lifecycle table
CREATE TABLE IF NOT EXISTS student_cards (
  id              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  card_no         VARCHAR(30)   NOT NULL COMMENT 'e.g. RP-H-2025-00001',
  student_id      INT UNSIGNED  NOT NULL,
  verify_ref      VARCHAR(100)  NOT NULL COMMENT 'unique QR token, e.g. VRF-25RP10198-abc123',
  issue_date      DATE          NOT NULL,
  expiry_date     DATE          NOT NULL,
  status          ENUM('active','expired','deactivated','lost','replaced','damaged') NOT NULL DEFAULT 'active',
  generated_by    INT UNSIGNED  NOT NULL COMMENT 'admin user id',
  generated_at    DATETIME      NOT NULL,
  batch_id        INT UNSIGNED  NULL,
  printed_at      DATETIME      NULL,
  replaced_by_id  INT UNSIGNED  NULL COMMENT 'FK to new card when replaced',
  notes           TEXT          NULL,
  created_at      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_card_no      (card_no),
  UNIQUE KEY uq_card_verify  (verify_ref),
  KEY idx_sc_student   (student_id),
  KEY idx_sc_status    (status),
  KEY idx_sc_expiry    (expiry_date),
  KEY idx_sc_generated (generated_by),
  CONSTRAINT fk_sc_student    FOREIGN KEY (student_id)   REFERENCES students(id)    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_sc_gen_by     FOREIGN KEY (generated_by) REFERENCES users(id)       ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_sc_batch      FOREIGN KEY (batch_id)     REFERENCES card_batches(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_sc_replaced   FOREIGN KEY (replaced_by_id) REFERENCES student_cards(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Student ID card lifecycle; one active card per student at a time';

-- F3. card_print_records – track every print event
CREATE TABLE IF NOT EXISTS card_print_records (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  card_id     INT UNSIGNED NOT NULL,
  printed_by  INT UNSIGNED NULL COMMENT 'admin user or NULL if student PDF download',
  print_type  ENUM('admin-print','student-download','admin-pdf') NOT NULL DEFAULT 'admin-print',
  printed_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_cpr_card (card_id),
  CONSTRAINT fk_cpr_card FOREIGN KEY (card_id) REFERENCES student_cards(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='History of every card print and download event';

-- F4. card_template_settings – stored configurable values
CREATE TABLE IF NOT EXISTS card_template_settings (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  setting_key     VARCHAR(80)  NOT NULL,
  setting_value   TEXT         NULL,
  description     VARCHAR(255) NULL,
  updated_by      INT UNSIGNED NULL,
  updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cts_key (setting_key),
  CONSTRAINT fk_cts_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Card template configuration values (validity, layout flags, etc.)';

-- =============================================================
-- MODULE G: CARD REQUESTS
-- =============================================================

-- G1. card_request_types
CREATE TABLE IF NOT EXISTS card_request_types (
  id    TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  code  VARCHAR(20)      NOT NULL COMMENT 'e.g. first-time, lost, damaged',
  label VARCHAR(60)      NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_crt_code (code)
) ENGINE=InnoDB COMMENT='Lookup for card request types';

-- G2. card_requests – main request table
CREATE TABLE IF NOT EXISTS card_requests (
  id              INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  ref_no          VARCHAR(30)      NOT NULL COMMENT 'e.g. CREQ-2026-0001',
  student_id      INT UNSIGNED     NOT NULL,
  request_type_id TINYINT UNSIGNED NOT NULL,
  reason          VARCHAR(500)     NOT NULL,
  description     TEXT             NULL,
  support_doc_url VARCHAR(500)     NULL,
  status          ENUM('pending','review','approved','rejected','processing','completed') NOT NULL DEFAULT 'pending',
  reviewed_by     INT UNSIGNED     NULL COMMENT 'admin user id',
  reviewed_at     DATETIME         NULL,
  admin_response  TEXT             NULL,
  submitted_at    DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cr_ref (ref_no),
  KEY idx_cr_student (student_id),
  KEY idx_cr_status  (status),
  KEY idx_cr_type    (request_type_id),
  CONSTRAINT fk_cr_student     FOREIGN KEY (student_id)      REFERENCES students(id)           ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_cr_type        FOREIGN KEY (request_type_id) REFERENCES card_request_types(id)  ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_cr_reviewed_by FOREIGN KEY (reviewed_by)     REFERENCES users(id)               ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Card requests submitted by students';

-- G3. card_request_status_history – preserve decision trail
CREATE TABLE IF NOT EXISTS card_request_status_history (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  request_id INT UNSIGNED NOT NULL,
  old_status VARCHAR(20)  NULL,
  new_status VARCHAR(20)  NOT NULL,
  changed_by INT UNSIGNED NULL,
  note       VARCHAR(255) NULL,
  changed_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_crsh_request (request_id),
  CONSTRAINT fk_crsh_request    FOREIGN KEY (request_id) REFERENCES card_requests(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_crsh_changed_by FOREIGN KEY (changed_by) REFERENCES users(id)         ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Full status change history for card requests';

-- =============================================================
-- MODULE H: STUDENT INFORMATION UPDATE REQUESTS
-- =============================================================

-- H1. student_update_requests
CREATE TABLE IF NOT EXISTS student_update_requests (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ref_no          VARCHAR(30)  NOT NULL COMMENT 'e.g. SIR-2026-0001',
  student_id      INT UNSIGNED NOT NULL,
  reason          VARCHAR(500) NULL,
  status          ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  reviewed_by     INT UNSIGNED NULL,
  reviewed_at     DATETIME     NULL,
  admin_response  TEXT         NULL,
  applied_at      DATETIME     NULL COMMENT 'When changes were written to students table',
  submitted_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sur_ref (ref_no),
  KEY idx_sur_student (student_id),
  KEY idx_sur_status  (status),
  CONSTRAINT fk_sur_student     FOREIGN KEY (student_id)  REFERENCES students(id) ON DELETE CASCADE  ON UPDATE CASCADE,
  CONSTRAINT fk_sur_reviewed_by FOREIGN KEY (reviewed_by) REFERENCES users(id)    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Student-requested information changes; applied only on approval';

-- H2. student_update_field_changes – the actual requested values
CREATE TABLE IF NOT EXISTS student_update_field_changes (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  request_id INT UNSIGNED NOT NULL,
  field_name VARCHAR(50)  NOT NULL COMMENT 'e.g. phone, address, emergency_name',
  old_value  TEXT         NULL COMMENT 'Value at time of request',
  new_value  TEXT         NULL COMMENT 'Requested new value',
  PRIMARY KEY (id),
  KEY idx_sufc_request (request_id),
  CONSTRAINT fk_sufc_request FOREIGN KEY (request_id) REFERENCES student_update_requests(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Per-field proposed changes in a student update request';

-- H3. student_update_photos – stores proposed new photo
CREATE TABLE IF NOT EXISTS student_update_photos (
  request_id  INT UNSIGNED NOT NULL,
  photo_url   VARCHAR(500) NOT NULL COMMENT 'URL/path to proposed photo file',
  uploaded_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (request_id),
  CONSTRAINT fk_sup_request FOREIGN KEY (request_id) REFERENCES student_update_requests(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Proposed profile photo attached to an update request';

-- =============================================================
-- MODULE I: CARD INFO CONFIRMATION REQUESTS
-- =============================================================

CREATE TABLE IF NOT EXISTS card_info_requests (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ref_no            VARCHAR(30)  NOT NULL COMMENT 'e.g. CIR-2026-0001',
  student_id        INT UNSIGNED NOT NULL,
  sent_by           INT UNSIGNED NOT NULL COMMENT 'admin user who created the request',
  request_type      ENUM('new-card','replacement') NOT NULL DEFAULT 'new-card',
  message_to_student TEXT        NULL COMMENT 'Admin message explaining why info is needed',
  required_fields   VARCHAR(500) NULL COMMENT 'Comma-separated field names student must confirm',
  status            ENUM('pending','submitted','approved','rejected','card-generated') NOT NULL DEFAULT 'pending',
  student_note      TEXT         NULL COMMENT 'Optional note added by student on submit',
  reviewed_by       INT UNSIGNED NULL,
  reviewed_at       DATETIME     NULL,
  admin_note        TEXT         NULL,
  sent_at           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  responded_at      DATETIME     NULL,
  updated_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  linked_sur_id     INT UNSIGNED NULL COMMENT 'FK to student_update_requests if admin approved fields',
  PRIMARY KEY (id),
  UNIQUE KEY uq_cir_ref (ref_no),
  KEY idx_cir_student   (student_id),
  KEY idx_cir_sent_by   (sent_by),
  KEY idx_cir_status    (status),
  CONSTRAINT fk_cir_student     FOREIGN KEY (student_id)   REFERENCES students(id)                ON DELETE CASCADE  ON UPDATE CASCADE,
  CONSTRAINT fk_cir_sent_by     FOREIGN KEY (sent_by)      REFERENCES users(id)                   ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_cir_reviewed_by FOREIGN KEY (reviewed_by)  REFERENCES users(id)                   ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_cir_linked_sur  FOREIGN KEY (linked_sur_id) REFERENCES student_update_requests(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Admin-initiated requests for students to confirm info before card generation';

-- I2. card_info_response_fields – student-submitted field values
CREATE TABLE IF NOT EXISTS card_info_response_fields (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  cir_id     INT UNSIGNED NOT NULL,
  field_name VARCHAR(50)  NOT NULL,
  field_value TEXT        NULL,
  PRIMARY KEY (id),
  KEY idx_cirf_cir (cir_id),
  CONSTRAINT fk_cirf_cir FOREIGN KEY (cir_id) REFERENCES card_info_requests(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Per-field values submitted by student in response to a CIR';

-- =============================================================
-- MODULE J: CARD FEE PAYMENTS
-- =============================================================

-- J1. card_fee_types
CREATE TABLE IF NOT EXISTS card_fee_types (
  id          TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  code        VARCHAR(20)      NOT NULL COMMENT 'new-card, replacement',
  label       VARCHAR(80)      NOT NULL,
  amount      DECIMAL(10,2)    NOT NULL COMMENT 'Base fee in RWF',
  currency    CHAR(3)          NOT NULL DEFAULT 'RWF',
  is_active   TINYINT(1)       NOT NULL DEFAULT 1,
  updated_at  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cft_code (code)
) ENGINE=InnoDB COMMENT='Card fee schedule: new-card=2000 RWF, replacement=3000 RWF';

-- J2. payment_methods
CREATE TABLE IF NOT EXISTS payment_methods (
  id    TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  code  VARCHAR(30)      NOT NULL COMMENT 'mtn-momo, airtel-money, bank-transfer',
  label VARCHAR(60)      NOT NULL,
  is_active TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pm_code (code)
) ENGINE=InnoDB COMMENT='Available payment methods';

-- J3. card_payments – the core payment record
CREATE TABLE IF NOT EXISTS card_payments (
  id                 INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  ref_no             VARCHAR(30)      NOT NULL COMMENT 'e.g. RCP-2025-10001',
  student_id         INT UNSIGNED     NOT NULL,
  fee_type_id        TINYINT UNSIGNED NOT NULL,
  payment_method_id  TINYINT UNSIGNED NOT NULL,
  amount             DECIMAL(10,2)    NOT NULL,
  currency           CHAR(3)          NOT NULL DEFAULT 'RWF',
  status             ENUM('pending','completed','failed','refunded') NOT NULL DEFAULT 'completed',
  channel_ref        VARCHAR(100)     NULL COMMENT 'External transaction ref (MoMo, bank slip, etc.)',
  paid_at            DATETIME         NULL COMMENT 'When payment was confirmed',
  used_for_card_id   INT UNSIGNED     NULL COMMENT 'FK to student_cards; NULL until consumed',
  consumed_at        DATETIME         NULL COMMENT 'Set when card is generated against this payment',
  created_at         TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at         TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cp_ref (ref_no),
  KEY idx_cp_student  (student_id),
  KEY idx_cp_status   (status),
  KEY idx_cp_used_for (used_for_card_id),
  CONSTRAINT fk_cp_student      FOREIGN KEY (student_id)        REFERENCES students(id)       ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_cp_fee_type     FOREIGN KEY (fee_type_id)       REFERENCES card_fee_types(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_cp_method       FOREIGN KEY (payment_method_id) REFERENCES payment_methods(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_cp_used_for     FOREIGN KEY (used_for_card_id)  REFERENCES student_cards(id)  ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Card fee payment records; each row consumed at most once';

-- =============================================================
-- MODULE K: NOTIFICATIONS
-- =============================================================

-- K1. notifications – single notification record (not duplicated per recipient)
CREATE TABLE IF NOT EXISTS notifications (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title        VARCHAR(200) NOT NULL,
  message      TEXT         NOT NULL,
  category     ENUM('card-ready','request-update','registration','announcement','info-request') NOT NULL DEFAULT 'announcement',
  target_type  ENUM('all','student','dept') NOT NULL DEFAULT 'all',
  target_id    INT UNSIGNED NULL COMMENT 'student_id or dept_id depending on target_type',
  sent_by      INT UNSIGNED NOT NULL COMMENT 'admin user id',
  sent_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_notif_sent_by  (sent_by),
  KEY idx_notif_target   (target_type, target_id),
  KEY idx_notif_category (category),
  CONSTRAINT fk_notif_sent_by FOREIGN KEY (sent_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='One row per notification message; recipients tracked separately';

-- K2. notification_recipients – per-student delivery and read state
CREATE TABLE IF NOT EXISTS notification_recipients (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  notification_id INT UNSIGNED    NOT NULL,
  student_id      INT UNSIGNED    NOT NULL,
  is_read         TINYINT(1)      NOT NULL DEFAULT 0,
  read_at         DATETIME        NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_nr_notif_student (notification_id, student_id),
  KEY idx_nr_student (student_id),
  KEY idx_nr_is_read (is_read),
  CONSTRAINT fk_nr_notification FOREIGN KEY (notification_id) REFERENCES notifications(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_nr_student      FOREIGN KEY (student_id)      REFERENCES students(id)       ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Per-student read/unread state for each notification';

-- =============================================================
-- MODULE L: EMAIL / SMS OUTBOX
-- =============================================================

CREATE TABLE IF NOT EXISTS message_outbox (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  channel       ENUM('email','sms') NOT NULL,
  student_id    INT UNSIGNED    NULL COMMENT 'NULL for admin-to-admin messages',
  to_address    VARCHAR(200)    NOT NULL COMMENT 'Email or phone number',
  from_address  VARCHAR(200)    NULL COMMENT 'Sender email or SMS sender ID',
  subject       VARCHAR(300)    NULL COMMENT 'Email subject; NULL for SMS',
  body          TEXT            NOT NULL,
  status        ENUM('queued','sent','failed','skipped') NOT NULL DEFAULT 'queued',
  error_message TEXT            NULL,
  related_to    VARCHAR(60)     NULL COMMENT 'Free-form reference: request id, payment id, etc.',
  scheduled_at  DATETIME        NULL,
  sent_at       DATETIME        NULL,
  created_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_mo_student  (student_id),
  KEY idx_mo_channel  (channel),
  KEY idx_mo_status   (status),
  KEY idx_mo_sent     (sent_at),
  CONSTRAINT fk_mo_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Outgoing email/SMS queue; status set by delivery agent, not by enqueueing';

-- =============================================================
-- MODULE M: ACTIVITY & AUDIT LOGS
-- =============================================================

CREATE TABLE IF NOT EXISTS activity_logs (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id      INT UNSIGNED    NULL COMMENT 'NULL for system actions',
  user_name    VARCHAR(120)    NULL COMMENT 'Snapshot of name at log time',
  action       VARCHAR(120)    NOT NULL COMMENT 'e.g. Student Registered, Card Generated',
  target_type  VARCHAR(60)     NULL COMMENT 'e.g. student, card, department',
  target_id    VARCHAR(60)     NULL COMMENT 'ID of the affected record',
  target_label VARCHAR(255)    NULL COMMENT 'Human-readable target e.g. student name and reg no',
  description  TEXT            NULL,
  ip_address   VARCHAR(45)     NULL,
  created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_al_user       (user_id),
  KEY idx_al_action     (action),
  KEY idx_al_target     (target_type, target_id),
  KEY idx_al_created    (created_at),
  CONSTRAINT fk_al_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Immutable activity log; covers student, card, and admin actions';

-- =============================================================
-- MODULE N: SYSTEM SETTINGS
-- =============================================================

CREATE TABLE IF NOT EXISTS system_settings (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  setting_key VARCHAR(80)  NOT NULL,
  setting_val TEXT         NULL,
  description VARCHAR(255) NULL,
  updated_by  INT UNSIGNED NULL,
  updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_ss_key (setting_key),
  CONSTRAINT fk_ss_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Key-value store for all system configuration from settings.html';

-- =============================================================
-- MODULE O: STUDENT SUPPORT
-- =============================================================

-- O1. support_requests – from student support.html contact form
CREATE TABLE IF NOT EXISTS support_requests (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id  INT UNSIGNED NOT NULL,
  subject     ENUM('Card Problem','Incorrect Student Information','Lost Card','Portal Access Issue','Other Inquiry') NOT NULL,
  message     TEXT         NOT NULL,
  status      ENUM('open','in-progress','resolved','closed') NOT NULL DEFAULT 'open',
  assigned_to INT UNSIGNED NULL COMMENT 'admin user id',
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sr_student (student_id),
  KEY idx_sr_status  (status),
  CONSTRAINT fk_sr_student     FOREIGN KEY (student_id)  REFERENCES students(id) ON DELETE CASCADE  ON UPDATE CASCADE,
  CONSTRAINT fk_sr_assigned_to FOREIGN KEY (assigned_to) REFERENCES users(id)    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Student support tickets from the Help & Support page';

-- O2. support_messages – threaded replies
CREATE TABLE IF NOT EXISTS support_messages (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  request_id  INT UNSIGNED NOT NULL,
  sender_id   INT UNSIGNED NOT NULL COMMENT 'student or admin user id',
  message     TEXT         NOT NULL,
  sent_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sm_request (request_id),
  CONSTRAINT fk_sm_request FOREIGN KEY (request_id) REFERENCES support_requests(id) ON DELETE CASCADE  ON UPDATE CASCADE,
  CONSTRAINT fk_sm_sender  FOREIGN KEY (sender_id)  REFERENCES users(id)             ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Threaded messages within a support ticket';

-- O3. faq_items – static FAQ shown in support.html (dynamic management-ready)
CREATE TABLE IF NOT EXISTS faq_items (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  question    VARCHAR(300) NOT NULL,
  answer      TEXT         NOT NULL,
  sort_order  INT UNSIGNED NOT NULL DEFAULT 0,
  is_active   TINYINT(1)   NOT NULL DEFAULT 1,
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB COMMENT='FAQ items displayed on the student support page';

-- =============================================================
-- DEFERRED FK: users.student_id → students.id
-- (Added after students table exists)
-- =============================================================

ALTER TABLE users
  ADD CONSTRAINT fk_users_student
    FOREIGN KEY (student_id) REFERENCES students(id)
    ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE admin_profiles
  ADD CONSTRAINT fk_ap_dept
    FOREIGN KEY (department_id) REFERENCES departments(id)
    ON DELETE SET NULL ON UPDATE CASCADE;

-- =============================================================
-- END OF SCHEMA
-- =============================================================
