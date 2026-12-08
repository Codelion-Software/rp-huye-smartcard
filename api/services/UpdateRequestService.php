<?php
declare(strict_types=1);

/**
 * Student information update requests (registrar corrections).
 * Whitelist of editable fields only.
 */
final class UpdateRequestService
{
    public const EDITABLE = [
        'firstName' => 'first_name', 'middleName' => 'middle_name', 'lastName' => 'last_name',
        'phone' => 'phone', 'email' => 'email', 'address' => 'address',
        'emergencyName' => 'emergency_name', 'emergencyPhone' => 'emergency_phone',
        'dob' => 'dob', 'gender' => 'gender',
    ];

    /** Student creates a request (multipart: changes JSON + optional photo). */
    public static function create(array $student, array $changes, ?string $photoPath, string $reason): array
    {
        if (Db::val("SELECT COUNT(*) FROM student_update_requests WHERE student_id = ? AND status = 'pending'", [(int)$student['id']])) {
            throw new HttpError('You already have a pending update request.', 409);
        }
        $allowed = array_keys(self::EDITABLE);
        $clean = [];
        foreach ($changes as $k => $v) {
            if (in_array($k, $allowed, true) && $v !== null && trim((string)$v) !== '' && trim((string)$v) !== (string)($student[$k] ?? '')) {
                $clean[$k] = trim((string)$v);
            }
        }
        if (!$clean && !$photoPath) {
            throw new HttpError('Nothing to update: change at least one field or attach a new photo.', 422);
        }

        return Db::tx(function () use ($student, $clean, $photoPath, $reason) {
            $ref = NumberGenerator::sirRef();
            Db::q(
<<<<<<< HEAD
                "INSERT INTO student_update_requests (ref_no, student_id, reason, status, submitted_at) VALUES (?,?,?,'pending', NOW())",
=======
                "INSERT INTO student_update_requests (ref_no, student_id, reason, status, submitted_at)
                 VALUES (?,?,?,'pending', NOW())",
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
                [$ref, (int)$student['id'], $reason]
            );
            $id = (int)Db::pdo()->lastInsertId();

            foreach ($clean as $field => $newVal) {
                $col = self::EDITABLE[$field];
                $oldVal = Db::val("SELECT `$col` FROM students WHERE id = ?", [(int)$student['id']]);
<<<<<<< HEAD
                Db::q("INSERT INTO student_update_field_changes (request_id, field_name, old_value, new_value) VALUES (?,?,?,?)",
                    [$id, $field, (string)($oldVal ?? ''), $newVal]);
=======
                Db::q(
                    "INSERT INTO student_update_field_changes (request_id, field_name, old_value, new_value) VALUES (?,?,?,?)",
                    [$id, $field, (string)($oldVal ?? ''), $newVal]
                );
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
            }
            if ($photoPath) {
                Db::q("INSERT INTO student_update_photos (request_id, photo_url) VALUES (?,?)", [$id, $photoPath]);
            }
<<<<<<< HEAD
=======

            /* notify the student in-app */
            $sysUser = Db::one("SELECT u.id FROM users u JOIN roles r ON r.id = u.role_id WHERE r.code = 'super-admin' LIMIT 1");
            if ($sysUser) {
                NotificationService::send(
                    ['id' => (int)$sysUser['id']],
                    'Update Request Received',
                    'Your information update request (' . $ref . ') was submitted and is pending admin approval.',
                    'request-update', 'student', (int)$student['id']
                );
            }
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
            $row = Db::one("SELECT * FROM student_update_requests WHERE id = ?", [$id]) ?? [];
            return UpdateSerializer::row($row);
        });
    }

    /** Admin approves (applies changes) or rejects. */
    public static function review(array $actor, int $requestId, string $decision, string $adminResponse): array
    {
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            throw new HttpError('Decision must be approved or rejected.', 422);
        }
<<<<<<< HEAD

        $result = Db::tx(function () use ($actor, $requestId, $decision, $adminResponse) {
=======
        return Db::tx(function () use ($actor, $requestId, $decision, $adminResponse) {
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
            $r = Db::one("SELECT * FROM student_update_requests WHERE id = ? FOR UPDATE", [$requestId]);
            if (!$r) Response::notFound('Update request not found.');
            if ($r['status'] !== 'pending') throw new HttpError('Request already reviewed.', 409);

<<<<<<< HEAD
            if ($decision === 'approved') {
=======
            $student = StudentSerializer::one((int)$r['student_id']) ?? [];

            if ($decision === 'approved') {
                /* apply whitelisted fields */
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
                foreach (Db::all("SELECT * FROM student_update_field_changes WHERE request_id = ?", [$requestId]) as $ch) {
                    $col = self::EDITABLE[$ch['field_name']] ?? null;
                    if (!$col) continue;
                    Db::q("UPDATE students SET `$col` = ? WHERE id = ?", [$ch['new_value'], (int)$r['student_id']]);
                }
<<<<<<< HEAD
                $photo = Db::one("SELECT * FROM student_update_photos WHERE request_id = ?", [$requestId]);
                if ($photo) {
                    $oldPhoto = Db::val("SELECT photo_url FROM students WHERE id = ?", [(int)$r['student_id']]);
                    Db::q("UPDATE students SET photo_url = ? WHERE id = ?", [$photo['photo_url'], (int)$r['student_id']]);
                    if ($oldPhoto && str_starts_with((string)$oldPhoto, 'uploads/')) Uploader::remove((string)$oldPhoto);
=======
                /* photo: move from update photos to student */
                $photo = Db::one("SELECT * FROM student_update_photos WHERE request_id = ?", [$requestId]);
                if ($photo) {
                    $oldPhoto = Db::val("SELECT photo_url FROM students WHERE id = ?", [(int)$r['student_id']]);
                    /* update photo stored relative path same as proposed: copy is already a path under uploads */
                    Db::q("UPDATE students SET photo_url = ? WHERE id = ?", [$photo['photo_url'], (int)$r['student_id']]);
                    if ($oldPhoto && str_starts_with((string)$oldPhoto, 'uploads/')) {
                        Uploader::remove((string)$oldPhoto);
                    }
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
                }
                Db::q("UPDATE student_update_requests SET status='approved', reviewed_by=?, reviewed_at=NOW(), admin_response=?, applied_at=NOW() WHERE id=?",
                    [(int)$actor['id'], $adminResponse, $requestId]);
            } else {
                $photo = Db::one("SELECT * FROM student_update_photos WHERE request_id = ?", [$requestId]);
<<<<<<< HEAD
                if ($photo) Uploader::remove((string)$photo['photo_url']);
                Db::q("UPDATE student_update_requests SET status='rejected', reviewed_by=?, reviewed_at=NOW(), admin_response=? WHERE id=?",
                    [(int)$actor['id'], $adminResponse, $requestId]);
            }
            return $r;
        });

        /* Notifications outside the transaction to avoid nesting */
        $r = $result;
        $student = StudentSerializer::one((int)$r['student_id']) ?? [];

        try {
=======
                if ($photo) Uploader::remove((string)$photo['photo_url']); // discard proposed photo
                Db::q("UPDATE student_update_requests SET status='rejected', reviewed_by=?, reviewed_at=NOW(), admin_response=? WHERE id=?",
                    [(int)$actor['id'], $adminResponse, $requestId]);
            }

            /* linked CIR flows forward automatically (linked_sur_id already set) */
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
            NotificationService::send(
                $actor,
                'Information Update ' . ($decision === 'approved' ? 'Approved' : 'Rejected'),
                'Your information update request (' . $r['ref_no'] . ') was ' . $decision . '. ' . ($adminResponse ?: ''),
                'request-update', 'student', (int)$r['student_id']
            );
<<<<<<< HEAD
        } catch (Throwable) {}

        OutboxService::notifyStudent(
            $student,
            'Information update ' . $decision . ' – ' . $r['ref_no'],
            $decision === 'approved'
                ? ['Your information update request (' . $r['ref_no'] . ') was approved and applied to your record.']
                : ['Your information update request (' . $r['ref_no'] . ') was rejected.', 'Reason: ' . ($adminResponse ?: '—')],
            'RP-HUYE: Info update ' . $r['ref_no'] . ' ' . $decision . '.',
            (string)$requestId
        );
        ActivityLogger::log(
            'Student Update ' . ucfirst($decision), 'update_request',
            (string)$requestId, $r['ref_no'] . ' – ' . ($student['fullName'] ?? '')
        );

        $row = Db::one("SELECT * FROM student_update_requests WHERE id = ?", [$requestId]) ?? [];
        return UpdateSerializer::row($row);
=======
            OutboxService::notifyStudent(
                $student,
                'Information update ' . $decision . ' – ' . $r['ref_no'],
                $decision === 'approved'
                    ? ['Your information update request (' . $r['ref_no'] . ') was approved and applied to your record.']
                    : ['Your information update request (' . $r['ref_no'] . ') was rejected.', 'Reason: ' . ($adminResponse ?: '—')],
                'RP-HUYE: Info update ' . $r['ref_no'] . ' ' . $decision . '.',
                (string)$requestId
            );
            ActivityLogger::log('Student Update ' . ucfirst($decision), 'update_request', (string)$requestId, $r['ref_no'] . ' – ' . ($student['fullName'] ?? ''));

            $row = Db::one("SELECT * FROM student_update_requests WHERE id = ?", [$requestId]) ?? [];
            return UpdateSerializer::row($row);
        });
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
    }
}
