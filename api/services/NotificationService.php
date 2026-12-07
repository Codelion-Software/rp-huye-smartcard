<?php
declare(strict_types=1);

/**
 * Notification send + read-time visibility resolution.
 * No fan-out rows at send time: a student sees a notification if
 * target=all, target=dept & target_id=their dept, or target=student & target_id=their id.
 */
final class NotificationService
{
    public static function send(array $actor, string $title, string $message, string $category, string $targetType, ?int $targetId): array
    {
        $validCats = ['card-ready', 'request-update', 'registration', 'announcement', 'info-request'];
        if (!in_array($category, $validCats, true)) throw new HttpError('Invalid category.', 422, ['category' => 'Invalid.']);
        if (!in_array($targetType, ['all', 'student', 'dept'], true)) throw new HttpError('Invalid target type.', 422, ['targetType' => 'Invalid.']);

        if ($targetType === 'student') {
            if (!$targetId || !Db::val("SELECT COUNT(*) FROM students WHERE id = ?", [$targetId])) {
                throw new HttpError('Target student does not exist.', 422, ['targetId' => 'Unknown student.']);
            }
        }
        if ($targetType === 'dept') {
            if (!$targetId || !Db::val("SELECT COUNT(*) FROM departments WHERE id = ?", [$targetId])) {
                throw new HttpError('Target department does not exist.', 422, ['targetId' => 'Unknown department.']);
            }
        }

        return Db::tx(function () use ($actor, $title, $message, $category, $targetType, $targetId) {
            Db::q(
                "INSERT INTO notifications (title, message, category, target_type, target_id, sent_by, sent_at)
                 VALUES (?,?,?,?,?,?, NOW())",
                [$title, $message, $category, $targetType, $targetType === 'all' ? null : $targetId, (int)$actor['id']]
            );
            $id = (int)Db::pdo()->lastInsertId();

            /* outbox fan-out (queued, not blocking) */
            $targets = match ($targetType) {
                'all' => Db::all("SELECT id, first_name, email, phone FROM students WHERE status = 'Active'"),
                'student' => Db::all("SELECT id, first_name, email, phone FROM students WHERE id = ?", [$targetId]),
                'dept' => Db::all("SELECT id, first_name, email, phone FROM students WHERE department_id = ? AND status = 'Active'", [$targetId]),
            };
            foreach ($targets as $s) {
                OutboxService::queueEmail((int)$s['id'], (string)$s['email'], $title, [$message], 'Hello ' . $s['first_name'] . ',', (string)$id);
                OutboxService::queueSms((int)$s['id'], (string)$s['phone'], 'RP-HUYE: ' . $title . ' – ' . mb_substr($message, 0, 120), (string)$id);
            }

            $label = $targetType === 'all' ? 'All students' : ($targetId === null ? '?' : (string)$targetId);
            ActivityLogger::log('Notification Sent', 'notification', (string)$id, '"' . $title . '" → ' . $label);

            $n = Db::one("SELECT * FROM notifications WHERE id = ?", [$id]) ?? [];
            return NotificationSerializer::row($n);
        });
    }

    /** WHERE clause for notifications visible to a student. */
    private static function visibleWhere(int $studentId, int $deptId): array
    {
        return [
            "(n.target_type = 'all' OR (n.target_type = 'student' AND n.target_id = ?) OR (n.target_type = 'dept' AND n.target_id = ?))",
            [$studentId, $deptId],
        ];
    }

    public static function forStudent(int $studentId, int $deptId, string $filter = 'all', int $page = 1, int $perPage = 50): array
    {
        [$where, $params] = self::visibleWhere($studentId, $deptId);
        $read = "SELECT COUNT(*) FROM notification_recipients nr WHERE nr.notification_id = n.id AND nr.student_id = " . (int)$studentId;
        $cond = $where;
        $args = $params;
        if ($filter === 'unread') { $cond .= " AND NOT EXISTS (SELECT 1 FROM notification_recipients x WHERE x.notification_id = n.id AND x.student_id = ? AND x.is_read = 1)"; $args[] = $studentId; }

        /* respect prefs: disabled categories excluded from unread count */
        $total = (int)Db::val("SELECT COUNT(*) FROM notifications n WHERE $cond", $args);
        $rows = Db::all(
            "SELECT n.*, ($read) AS is_read FROM notifications n
             WHERE $cond
             ORDER BY n.sent_at DESC LIMIT " . (int)$perPage . ' OFFSET ' . (int)(($page - 1) * $perPage),
            $args
        );
        return ['rows' => $rows, 'total' => $total];
    }

    public static function unreadCount(int $studentId, int $deptId): int
    {
        /* prefs: off categories excluded */
        $prefs = Db::one("SELECT card_ready, request_status, academic_announce FROM student_notification_prefs WHERE user_id = (SELECT id FROM users WHERE student_id = ?)", [$studentId]);
        $off = [];
        if ($prefs) {
            if ((int)$prefs['card_ready'] === 0) $off[] = 'card-ready';
            if ((int)$prefs['request_status'] === 0) $off[] = 'request-update';
            if ((int)$prefs['academic_announce'] === 0) { $off[] = 'registration'; $off[] = 'announcement'; }
        }
        [$where, $params] = self::visibleWhere($studentId, $deptId);
        $notOff = $off ? " AND n.category NOT IN ('" . implode("','", $off) . "')" : '';
        $sql = "SELECT COUNT(*) FROM notifications n
                WHERE $where $notOff
                AND NOT EXISTS (SELECT 1 FROM notification_recipients x WHERE x.notification_id = n.id AND x.student_id = ? AND x.is_read = 1)";
        return (int)Db::val($sql, array_merge($params, [$studentId]));
    }

    public static function markRead(int $notificationId, int $studentId): void
    {
        /* upsert */
        Db::q(
            "INSERT INTO notification_recipients (notification_id, student_id, is_read, read_at)
             VALUES (?,?, 1, NOW())
             ON DUPLICATE KEY UPDATE is_read = 1, read_at = NOW()",
            [$notificationId, $studentId]
        );
    }

    public static function markAllRead(int $studentId, int $deptId): int
    {
        [$where, $params] = self::visibleWhere($studentId, $deptId);
        $rows = Db::all("SELECT n.id FROM notifications n WHERE $where", $params);
        foreach ($rows as $r) self::markRead((int)$r['id'], $studentId);
        return count($rows);
    }
}
