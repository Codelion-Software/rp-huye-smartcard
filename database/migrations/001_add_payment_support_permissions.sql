-- Migration 001: add manage-payments and manage-support permissions (D17)
-- Safe to run more than once: INSERT IGNORE throughout.

USE rp_huye_smartcard;

INSERT IGNORE INTO permissions (id, code, label) VALUES
  (19, 'manage-payments', 'View and confirm payments'),
  (20, 'manage-support',  'Manage student support tickets');

-- super-admin gets both
INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (1, 19), (1, 20);
-- card-officer gets manage-payments
INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (2, 19);
-- student-affairs gets manage-support
INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (4, 20);
