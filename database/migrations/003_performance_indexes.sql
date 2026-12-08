-- Migration 003: performance indexes for common queries (D17)
-- idx_students_name  : full-name search (LIKE on first/last)
-- idx_cp_stu_status  : payment lookup by student + status
-- idx_outbox_status  : outbox worker query
-- idx_nr_stu_read    : unread notification counts

USE rp_huye_smartcard;

CREATE INDEX idx_students_name ON students (last_name, first_name);
CREATE INDEX idx_cp_stu_status ON card_payments (student_id, status, used_for_card_id);
CREATE INDEX idx_outbox_status ON message_outbox (status, created_at);
CREATE INDEX idx_nr_stu_read ON notification_recipients (student_id, is_read);
