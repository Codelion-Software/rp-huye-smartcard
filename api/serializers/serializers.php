<?php
declare(strict_types=1);

/* DB row → prototype camelCase JSON shape. All entity serializers together. */

final class StudentSerializer
{
    public static function one(int $id): ?array
    {
        $r = Db::one(
            "SELECT s.*, d.name AS dept_name, d.code AS dept_code,
                    p.name AS prog_name, p.code AS prog_code,
                    l.short_name AS level_short, l.full_name AS level_name,
                    y.label AS year_label, i.label AS intake_label
             FROM students s
             LEFT JOIN departments d ON d.id = s.department_id
             LEFT JOIN programmes p ON p.id = s.programme_id
             LEFT JOIN academic_levels l ON l.id = s.level_id
             LEFT JOIN academic_years y ON y.id = s.academic_year_id
             LEFT JOIN intakes i ON i.id = s.intake_id
             WHERE s.id = ?", [$id]);
        return $r ? self::row($r) : null;
    }

    /** @param array $r full joined row (see one()) */
    public static function row(array $r): array
    {
        $first = (string)$r['first_name'];
        $middle = trim((string)($r['middle_name'] ?? ''));
        $last = (string)$r['last_name'];
        $fullName = trim($first . ' ' . $middle . ' ' . $last);
        return [
            'id' => (int)$r['id'],
            'regNo' => $r['reg_no'],
            'firstName' => $first,
            'middleName' => $middle,
            'lastName' => $last,
            'fullName' => $fullName,
            'gender' => $r['gender'],
            'dob' => $r['dob'],
            'nationality' => $r['nationality'],
            'email' => $r['email'],
            'phone' => $r['phone'],
            'deptId' => (int)$r['department_id'],
            'deptName' => $r['dept_name'] ?? 'Unknown Department',
            'deptCode' => $r['dept_code'] ?? '',
            'progId' => (int)$r['programme_id'],
            'progName' => $r['prog_name'] ?? 'Unknown Programme',
            'progCode' => $r['prog_code'] ?? '',
            'levelId' => (int)$r['level_id'],
            'levelShort' => $r['level_short'] ?? '',
            'levelName' => $r['level_name'] ?? '',
            'academicYearId' => (int)$r['academic_year_id'],
            'yearLabel' => $r['year_label'] ?? '',
            'semesterId' => (int)$r['semester_id'],
            'intakeId' => $r['intake_id'] !== null ? (int)$r['intake_id'] : null,
            'intake' => $r['intake_label'] ?? null,
            'admissionDate' => $r['admission_date'],
            'graduationDate' => $r['graduation_date'],
            'status' => $r['status'],
            'sponsorship' => $r['sponsorship'],
            'photo' => self::photo($r['photo_url'] ?? null),
            'address' => $r['address'] ?? '',
            'emergencyName' => $r['emergency_name'] ?? '',
            'emergencyPhone' => $r['emergency_phone'] ?? '',
            'cardStatus' => $r['card_status'],
            'createdAt' => self::iso($r['created_at'] ?? null),
            'updatedAt' => self::iso($r['updated_at'] ?? null),
        ];
    }

    public static function photo(?string $url): ?string
    {
        if (!$url) return null;
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) return $url;
        return self::apiBase() . '/' . ltrim($url, '/');
    }

    /* URL path of the api folder, whatever the project folder is called */
    public static function apiBase(): string
    {
        return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    }

    public static function iso(?string $dt): ?string
    {
        return $dt ? (new DateTimeImmutable($dt))->format(DateTimeInterface::ATOM) : null;
    }
}

final class CardSerializer
{
    public static function row(array $c, ?array $s = null): array
    {
        $s ??= StudentSerializer::one((int)$c['student_id']) ?? [];
        return [
            'id' => (int)$c['id'],
            'cardNo' => $c['card_no'],
            'studentId' => (int)$c['student_id'],
            'regNo' => $s['regNo'] ?? '',
            'verifyRef' => $c['verify_ref'],
            'issueDate' => $c['issue_date'],
            'expiryDate' => $c['expiry_date'],
            'status' => $c['status'],
            'generatedBy' => (int)$c['generated_by'],
            'generatedByName' => self::adminName((int)$c['generated_by']),
            'generatedAt' => (new DateTimeImmutable((string)$c['generated_at']))->format(DateTimeInterface::ATOM),
            'batchId' => $c['batch_id'] !== null ? (int)$c['batch_id'] : null,
            'printedAt' => $c['printed_at'] ? (new DateTimeImmutable((string)$c['printed_at']))->format(DateTimeInterface::ATOM) : null,
            'replacedById' => $c['replaced_by_id'] !== null ? (int)$c['replaced_by_id'] : null,
            'notes' => (string)($c['notes'] ?? ''),
            'student' => $s ?: null,
        ];
    }

    public static function adminName(int $uid): string
    {
        return (string)(Db::val("SELECT name FROM admin_profiles WHERE user_id = ?", [$uid]) ?? 'System');
    }
}

final class RequestSerializer
{
    /** @var array<string,int> prototype type code → card_request_types.id */
    private static array $typeMap = [];
    private static function typeMap(): array
    {
        if (!self::$typeMap) {
            foreach (Db::all("SELECT id, code FROM card_request_types") as $t) self::$typeMap[$t['code']] = (int)$t['id'];
        }
        return self::$typeMap;
    }

    public static function row(array $r): array
    {
        $t = Db::one("SELECT code, label FROM card_request_types WHERE id = ?", [(int)$r['request_type_id']]) ?? [];
        $s = StudentSerializer::one((int)$r['student_id']) ?? [];
        return [
            'id' => (int)$r['id'],
            'refNo' => $r['ref_no'],
            'studentId' => (int)$r['student_id'],
            'regNo' => $s['regNo'] ?? '',
            'studentName' => $s['fullName'] ?? '',
            'deptName' => $s['deptName'] ?? '',
            'type' => $t['code'] ?? '',
            'typeLabel' => $t['label'] ?? $r['request_type_id'],
            'reason' => (string)$r['reason'],
            'description' => (string)($r['description'] ?? ''),
            'supportDoc' => $r['support_doc_url'] ? (str_starts_with((string)$r['support_doc_url'], 'http') ? $r['support_doc_url'] : rtrim((string)Env::get('APP_URL', ''), '/') . '/api/' . $r['support_doc_url']) : null,
            'status' => $r['status'],
            'reviewedBy' => $r['reviewed_by'] !== null ? (int)$r['reviewed_by'] : null,
            'reviewedByName' => $r['reviewed_by'] !== null ? CardSerializer::adminName((int)$r['reviewed_by']) : null,
            'reviewedAt' => $r['reviewed_at'] ? (new DateTimeImmutable((string)$r['reviewed_at']))->format(DateTimeInterface::ATOM) : null,
            'adminResponse' => (string)($r['admin_response'] ?? ''),
            'submittedAt' => (new DateTimeImmutable((string)$r['submitted_at']))->format(DateTimeInterface::ATOM),
        ];
    }

    public static function typeCode(int $id): string
    {
        foreach (self::typeMap() as $code => $tid) if ($tid === $id) return $code;
        return '';
    }

    public static function typeId(string $code): ?int
    {
        return self::typeMap()[$code] ?? null;
    }
}

final class UpdateSerializer
{
    public static function row(array $r): array
    {
        $changes = Db::all("SELECT field_name, old_value, new_value FROM student_update_field_changes WHERE request_id = ?", [(int)$r['id']]);
        $photo = Db::val("SELECT photo_url FROM student_update_photos WHERE request_id = ?", [(int)$r['id']]);
        $s = StudentSerializer::one((int)$r['student_id']) ?? [];
        $map = [];
        foreach ($changes as $c) $map[$c['field_name']] = ['old' => $c['old_value'], 'new' => $c['new_value']];
        return [
            'id' => (int)$r['id'],
            'refNo' => $r['ref_no'],
            'studentId' => (int)$r['student_id'],
            'regNo' => $s['regNo'] ?? '',
            'studentName' => $s['fullName'] ?? '',
            'deptName' => $s['deptName'] ?? '',
            'changes' => $map,
            'photo' => $photo ? (str_starts_with((string)$photo, 'http') ? $photo : StudentSerializer::apiBase() . '/' . $photo) : null,
            'reason' => (string)($r['reason'] ?? ''),
            'status' => $r['status'],
            'reviewedBy' => $r['reviewed_by'] !== null ? (int)$r['reviewed_by'] : null,
            'reviewedByName' => $r['reviewed_by'] !== null ? CardSerializer::adminName((int)$r['reviewed_by']) : null,
            'reviewedAt' => $r['reviewed_at'] ? (new DateTimeImmutable((string)$r['reviewed_at']))->format(DateTimeInterface::ATOM) : null,
            'adminResponse' => (string)($r['admin_response'] ?? ''),
            'appliedAt' => $r['applied_at'] ? (new DateTimeImmutable((string)$r['applied_at']))->format(DateTimeInterface::ATOM) : null,
            'submittedAt' => (new DateTimeImmutable((string)$r['submitted_at']))->format(DateTimeInterface::ATOM),
        ];
    }
}

final class PaymentSerializer
{
    public static function row(array $r): array
    {
        $fee = Db::one("SELECT code, label FROM card_fee_types WHERE id = ?", [(int)$r['fee_type_id']]) ?? [];
        $m = Db::one("SELECT code, label FROM payment_methods WHERE id = ?", [(int)$r['payment_method_id']]) ?? [];
        $s = StudentSerializer::one((int)$r['student_id']) ?? [];
        return [
            'id' => (int)$r['id'],
            'refNo' => $r['ref_no'],
            'studentId' => (int)$r['student_id'],
            'regNo' => $s['regNo'] ?? '',
            'studentName' => $s['fullName'] ?? '',
            'deptName' => $s['deptName'] ?? '',
            'type' => $fee['code'] ?? '',
            'typeLabel' => $fee['label'] ?? '',
            'amount' => (float)$r['amount'],
            'currency' => $r['currency'] ?? 'RWF',
            'method' => $m['code'] ?? '',
            'methodLabel' => $m['label'] ?? '',
            'status' => $r['status'],
            'channelRef' => $r['channel_ref'] ?? '',
            'paidAt' => $r['paid_at'] ? (new DateTimeImmutable((string)$r['paid_at']))->format(DateTimeInterface::ATOM) : null,
            'usedForCard' => $r['used_for_card_id'] !== null ? (int)$r['used_for_card_id'] : null,
            'consumedAt' => $r['consumed_at'] ? (new DateTimeImmutable((string)$r['consumed_at']))->format(DateTimeInterface::ATOM) : null,
        ];
    }
}

final class NotificationSerializer
{
    public static function row(array $r): array
    {
        return [
            'id' => (int)$r['id'],
            'title' => $r['title'],
            'message' => $r['message'],
            'category' => $r['category'],
            'targetType' => $r['target_type'],
            'targetId' => $r['target_id'] !== null ? (int)$r['target_id'] : null,
            'sentBy' => (int)$r['sent_by'],
            'sentByName' => CardSerializer::adminName((int)$r['sent_by']),
            'sentAt' => (new DateTimeImmutable((string)$r['sent_at']))->format(DateTimeInterface::ATOM),
            'isRead' => isset($r['is_read']) ? (int)$r['is_read'] === 1 : false,
        ];
    }
}

final class LogSerializer
{
    public static function row(array $r): array
    {
        return [
            'id' => (int)$r['id'],
            'adminId' => $r['user_id'] !== null ? (int)$r['user_id'] : null,
            'adminName' => $r['user_name'] ?? 'System',
            'action' => $r['action'],
            'targetType' => $r['target_type'] ?? '',
            'target' => $r['target_label'] ?? '',
            'targetId' => $r['target_id'] ?? '',
            'category' => ActivityLogger::categoryFor((string)($r['target_type'] ?? '')),
            'description' => $r['description'] ?? '',
            'createdAt' => (new DateTimeImmutable((string)$r['created_at']))->format(DateTimeInterface::ATOM),
        ];
    }
}

final class OutboxSerializer
{
    public static function row(array $r): array
    {
        return [
            'id' => (int)$r['id'],
            'channel' => $r['channel'],
            'studentId' => $r['student_id'] !== null ? (int)$r['student_id'] : null,
            'to' => $r['to_address'],
            'from' => $r['from_address'],
            'subject' => (string)($r['subject'] ?? ''),
            'body' => (string)$r['body'],
            'status' => $r['status'],
            'relatedTo' => $r['related_to'] ?? '',
            'sentAt' => $r['sent_at'] ? (new DateTimeImmutable((string)$r['sent_at']))->format(DateTimeInterface::ATOM) : null,
            'createdAt' => (new DateTimeImmutable((string)$r['created_at']))->format(DateTimeInterface::ATOM),
        ];
    }
}

final class SupportSerializer
{
    public static function row(array $r): array
    {
        $s = StudentSerializer::one((int)$r['student_id']) ?? [];
        $msgs = Db::all("SELECT m.*, u.email AS sender_email FROM support_messages m LEFT JOIN users u ON u.id = m.sender_id WHERE m.request_id = ? ORDER BY m.sent_at ASC", [(int)$r['id']]);
        return [
            'id' => (int)$r['id'],
            'studentId' => (int)$r['student_id'],
            'regNo' => $s['regNo'] ?? '',
            'studentName' => $s['fullName'] ?? '',
            'subject' => $r['subject'],
            'message' => $r['message'],
            'status' => $r['status'],
            'assignedTo' => $r['assigned_to'] !== null ? (int)$r['assigned_to'] : null,
            'assignedToName' => $r['assigned_to'] !== null ? CardSerializer::adminName((int)$r['assigned_to']) : null,
            'createdAt' => (new DateTimeImmutable((string)$r['created_at']))->format(DateTimeInterface::ATOM),
            'messages' => array_map(static fn($m) => [
                'id' => (int)$m['id'],
                'senderId' => (int)$m['sender_id'],
                'senderEmail' => $m['sender_email'] ?? '',
                'message' => $m['message'],
                'sentAt' => (new DateTimeImmutable((string)$m['sent_at']))->format(DateTimeInterface::ATOM),
            ], $msgs),
        ];
    }
}

final class CirSerializer
{
    public static function row(array $r): array
    {
        $fields = Db::all("SELECT field_name, field_value FROM card_info_response_fields WHERE cir_id = ?", [(int)$r['id']]);
        $s = StudentSerializer::one((int)$r['student_id']) ?? [];
        return [
            'id' => (int)$r['id'],
            'refNo' => $r['ref_no'],
            'studentId' => (int)$r['student_id'],
            'regNo' => $s['regNo'] ?? '',
            'studentName' => $s['fullName'] ?? '',
            'deptName' => $s['deptName'] ?? '',
            'type' => $r['request_type'],
            'message' => (string)($r['message_to_student'] ?? ''),
            'requiredFields' => array_filter(array_map('trim', explode(',', (string)($r['required_fields'] ?? '')))),
            'status' => $r['status'],
            'studentNote' => $r['student_note'] ?? '',
            'sentBy' => (int)$r['sent_by'],
            'sentByName' => CardSerializer::adminName((int)$r['sent_by']),
            'sentAt' => (new DateTimeImmutable((string)$r['sent_at']))->format(DateTimeInterface::ATOM),
            'respondedAt' => $r['responded_at'] ? (new DateTimeImmutable((string)$r['responded_at']))->format(DateTimeInterface::ATOM) : null,
            'adminNote' => (string)($r['admin_note'] ?? ''),
            'linkedSurId' => $r['linked_sur_id'] !== null ? (int)$r['linked_sur_id'] : null,
            'response' => $fields,
        ];
    }
}

final class DeptSerializer
{
    public static function row(array $d, ?int $studentCount = null, ?int $progCount = null): array
    {
        return [
            'id' => (int)$d['id'],
            'code' => $d['code'],
            'name' => $d['name'],
            'hod' => $d['hod_name'] ?? '',
            'description' => (string)($d['description'] ?? ''),
            'status' => $d['status'],
            'studentCount' => $studentCount ?? (int)(Db::val("SELECT COUNT(*) FROM students WHERE department_id = ?", [(int)$d['id']]) ?? 0),
            'programmeCount' => $progCount ?? (int)(Db::val("SELECT COUNT(*) FROM programmes WHERE department_id = ?", [(int)$d['id']]) ?? 0),
        ];
    }
}

final class ProgSerializer
{
    public static function row(array $p): array
    {
        return [
            'id' => (int)$p['id'],
            'code' => $p['code'],
            'name' => $p['name'],
            'deptId' => (int)$p['department_id'],
            'deptName' => (string)(Db::val("SELECT name FROM departments WHERE id = ?", [(int)$p['department_id']]) ?? ''),
            'duration' => (int)$p['duration_years'],
            'level' => $p['level'] ?? '',
            'status' => $p['status'],
            'studentCount' => (int)(Db::val("SELECT COUNT(*) FROM students WHERE programme_id = ?", [(int)$p['id']]) ?? 0),
        ];
    }
}

final class AdminUserSerializer
{
    public static function row(array $u): array
    {
        return [
            'id' => (int)$u['id'],
            'email' => $u['email'],
            'name' => $u['name'] ?? '',
            'role' => $u['role'] ?? '',
            'roleLabel' => $u['role_label'] ?? '',
            'departmentId' => $u['department_id'] !== null ? (int)$u['department_id'] : null,
            'isActive' => (int)$u['is_active'] === 1,
            'lastLoginAt' => $u['last_login_at'] ? (new DateTimeImmutable((string)$u['last_login_at']))->format(DateTimeInterface::ATOM) : null,
        ];
    }
}

final class SettingsSerializer
{
    private const MAP = [
        'college_name' => 'collegeName', 'college_short' => 'collegeShort',
        'address' => 'address', 'po_box' => 'poBox', 'email' => 'email',
        'website' => 'website', 'phone' => 'phone', 'current_year_id' => 'currentYear',
        'card_validity_months' => 'cardValidity', 'motto' => 'motto',
        'principal_name' => 'principalName', 'logo_path' => 'logoPath',
    ];

    public static function all(): array
    {
        $out = array_fill_keys(array_values(self::MAP), null);
        $out['currentYear'] = null;
        foreach (Db::all("SELECT setting_key, setting_val FROM system_settings") as $r) {
            $camel = self::MAP[$r['setting_key']] ?? null;
            if ($camel) $out[$camel] = $r['setting_val'];
        }
        /* currentYear becomes its label */
        if ($out['currentYear']) {
            $out['currentYearId'] = (int)$out['currentYear'];
            $out['currentYear'] = (string)(Db::val("SELECT label FROM academic_years WHERE id = ?", [(int)$out['currentYear']]) ?? '');
        }
        $out['cardValidity'] = (int)($out['cardValidity'] ?? 12);
        return $out;
    }

    public static function allowedKeys(): array { return array_keys(self::MAP); }
}
