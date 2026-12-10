<?php
declare(strict_types=1);

/** Notifications (admin), payments (admin), outbox, support (admin), reports, logs, admin users. */
final class MiscController
{
    /* ── Notifications (admin) ── */
    public static function sendNotification(Request $req): never
    {
        Guards::permission('send-notification');
        $b = $req->json();
        Validator::throwIfInvalid($b, [
            'title' => 'required max:200', 'message' => 'required',
            'category' => 'required in:card-ready,request-update,registration,announcement,info-request',
            'targetType' => 'required in:all,student,dept',
        ]);
        $n = NotificationService::send(
            Auth::user(), (string)$b['title'], (string)$b['message'],
            (string)$b['category'], (string)$b['targetType'],
            !empty($b['targetId']) ? (int)$b['targetId'] : null
        );
        Response::created($n, 'Notification sent.');
    }

    public static function notifications(Request $req): never
    {
        Guards::permission('send-notification');
        [$page, $perPage, $offset] = Paginator::params($req);
        $args = []; $cond = '1=1';
        if ($q = $req->query('search')) {
            $like = '%' . $q . '%';
            $cond = '(title LIKE ? OR message LIKE ?)';
            array_push($args, $like, $like);
        }
        $total = (int)Db::val("SELECT COUNT(*) FROM notifications WHERE $cond", $args);
        $rows = Db::all("SELECT * FROM notifications WHERE $cond ORDER BY sent_at DESC LIMIT $perPage OFFSET $offset", $args);
        $out = [];
        foreach ($rows as $n) {
            $row = NotificationSerializer::row($n);
            $row['recipientCount'] = match ($n['target_type']) {
                'all' => (int)Db::val("SELECT COUNT(*) FROM students WHERE status='Active'"),
                'dept' => (int)Db::val("SELECT COUNT(*) FROM students WHERE department_id=? AND status='Active'", [(int)$n['target_id']]),
                'student' => 1,
            };
            $row['readCount'] = (int)Db::val("SELECT COUNT(*) FROM notification_recipients WHERE notification_id=? AND is_read=1", [(int)$n['id']]);
            $out[] = $row;
        }
        Response::ok($out, 'Notifications', Paginator::meta($page, $perPage, $total));
    }

    /* ── Payments (admin) ── */
    public static function payments(Request $req): never
    {
        Guards::permission('manage-payments');
        [$page, $perPage, $offset] = Paginator::params($req);
        $args = []; $cond = '1=1';
        if ($st = $req->query('status')) { $cond .= ' AND p.status = ?'; $args[] = $st; }
        if ($q = $req->query('search')) {
            $like = '%' . $q . '%';
            $cond .= " AND (p.ref_no LIKE ? OR s.reg_no LIKE ? OR CONCAT(s.first_name, ' ', s.last_name) LIKE ?)";
            array_push($args, $like, $like, $like);
        }
        $total = (int)Db::val("SELECT COUNT(*) FROM card_payments p JOIN students s ON s.id=p.student_id WHERE $cond", $args);
        $rows = Db::all("SELECT p.* FROM card_payments p JOIN students s ON s.id=p.student_id
            WHERE $cond ORDER BY p.id DESC LIMIT $perPage OFFSET $offset", $args);
        Response::ok(array_map(static fn($r) => PaymentSerializer::row($r), $rows), 'Payments', Paginator::meta($page, $perPage, $total));
    }

    public static function recordPayment(Request $req): never
    {
        Guards::permission('manage-payments');
        $b = $req->json();
        Validator::throwIfInvalid($b, [
            'studentId' => 'required int fk:students,id',
            'type' => 'required in:new-card,replacement',
            'method' => 'required in:mtn-momo,airtel-money,bank-transfer',
            'amount' => 'required numeric',
        ]);
        $p = PaymentService::adminRecord((int)$b['studentId'], (string)$b['type'], (string)$b['method'], (float)$b['amount'], $b['channelRef'] ?? null);
        Response::created($p, 'Payment recorded.');
    }

    public static function confirmPayment(array $params, Request $req): never
    {
        Guards::permission('manage-payments');
        $p = PaymentService::confirm((int)$params['id']);
        Response::ok($p, 'Payment confirmed.');
    }

    public static function updateFee(array $params, Request $req): never
    {
        Guards::permission('manage-settings');
        $b = $req->json();
        Validator::throwIfInvalid($b, ['amount' => 'required numeric']);
        Db::q("UPDATE card_fee_types SET amount = ? WHERE id = ?", [(float)$b['amount'], (int)$params['id']]);
        Response::ok(PaymentService::fees(), 'Fee updated.');
    }

    public static function fees(Request $req): never
    {
        Guards::auth();
        Response::ok(['fees' => PaymentService::fees(), 'methods' => PaymentService::methods()]);
    }

    /* ── Outbox (admin) ── */
    public static function outbox(Request $req): never
    {
        Guards::permission('view-reports');
        [$page, $perPage, $offset] = Paginator::params($req);
        $args = []; $cond = '1=1';
        if ($ch = $req->query('channel')) { $cond .= ' AND channel = ?'; $args[] = $ch; }
        if ($st = $req->query('status')) { $cond .= ' AND status = ?'; $args[] = $st; }
        $total = (int)Db::val("SELECT COUNT(*) FROM message_outbox WHERE $cond", $args);
        $rows = Db::all("SELECT * FROM message_outbox WHERE $cond ORDER BY created_at DESC LIMIT $perPage OFFSET $offset", $args);
        Response::ok(array_map([OutboxSerializer::class, 'row'], $rows), 'Outbox', Paginator::meta($page, $perPage, $total));
    }

    /* ── Support (admin) ── */
    public static function support(Request $req): never
    {
        Guards::permission('manage-support');
        [$page, $perPage, $offset] = Paginator::params($req);
        $args = []; $cond = '1=1';
        if ($st = $req->query('status')) { $cond .= ' AND r.status = ?'; $args[] = $st; }
        $total = (int)Db::val("SELECT COUNT(*) FROM support_requests r WHERE $cond", $args);
        $rows = Db::all("SELECT r.* FROM support_requests r WHERE $cond ORDER BY r.created_at DESC LIMIT $perPage OFFSET $offset", $args);
        Response::ok(array_map(static fn($r) => SupportSerializer::row($r), $rows), 'Support tickets', Paginator::meta($page, $perPage, $total));
    }

    public static function supportUpdate(array $params, Request $req): never
    {
        Guards::permission('manage-support');
        $id = (int)$params['id'];
        $b = $req->json();
        $r = Db::one("SELECT * FROM support_requests WHERE id = ?", [$id]);
        if (!$r) Response::notFound('Ticket not found.');
        $sets = []; $args = [];
        if (!empty($b['status'])) { $sets[] = 'status = ?'; $args[] = in_array($b['status'], ['open', 'in-progress', 'resolved', 'closed'], true) ? $b['status'] : 'open'; }
        if (!empty($b['assignedTo'])) { $sets[] = 'assigned_to = ?'; $args[] = (int)$b['assignedTo']; }
        if ($sets) { $args[] = $id; Db::q("UPDATE support_requests SET " . implode(', ', $sets) . " WHERE id = ?", $args); }
        ActivityLogger::log('Support Ticket Updated', 'support', (string)$id, 'Ticket #' . $id);
        Response::ok(SupportSerializer::row(Db::one("SELECT * FROM support_requests WHERE id = ?", [$id]) ?? []), 'Ticket updated.');
    }

    public static function supportMessage(array $params, Request $req): never
    {
        Guards::permission('manage-support');
        $b = $req->json();
        Validator::throwIfInvalid($b, ['message' => 'required max:2000']);
        Db::q("INSERT INTO support_messages (request_id, sender_id, message) VALUES (?,?,?)", [(int)$params['id'], Auth::id(), $b['message']]);
        Response::ok(SupportSerializer::row(Db::one("SELECT * FROM support_requests WHERE id = ?", [(int)$params['id']]) ?? []), 'Message sent.');
    }

    /* ── Reports ── */
    public static function dashboard(Request $req): never
    {
        Guards::permission('view-reports');
        Response::ok(ReportService::dashboard());
    }

    public static function report(string $kind, Request $req): never
    {
        Guards::permission('view-reports');
        $map = [
            'monthly-cards' => 'monthlyCards',
            'students-by-department' => 'studentsByDepartment',
            'cards-by-status' => 'cardsByStatus',
            'level-distribution' => 'levelDistribution',
            'requests-by-type' => 'requestsByType',
        ];
        if (!isset($map[$kind])) Response::notFound('Unknown report.');
        Response::ok(ReportService::{$map[$kind]}());
    }

    public static function badges(Request $req): never
    {
        Guards::admin();
        $args = []; $sc = '';
        $scope = Auth::deptScope();
        if ($scope !== null) { $sc = ' AND s.department_id = ?'; $args[] = $scope; }
        Response::ok([
            'pendingRequests' => (int)Db::val("SELECT COUNT(*) FROM card_requests r JOIN students s ON s.id=r.student_id WHERE r.status='pending' $sc", $args),
            'expiredCards' => (int)Db::val("SELECT COUNT(*) FROM student_cards c JOIN students s ON s.id=c.student_id WHERE (c.status='expired' OR (c.status='active' AND c.expiry_date < CURDATE())) $sc", $args),
            'pendingUpdates' => (int)Db::val("SELECT COUNT(*) FROM student_update_requests u JOIN students s ON s.id=u.student_id WHERE u.status='pending' $sc", $args),
            'submittedCirs' => (int)Db::val("SELECT COUNT(*) FROM card_info_requests c JOIN students s ON s.id=c.student_id WHERE c.status='submitted' $sc", $args),
        ]);
    }

    public static function export(Request $req): never
    {
        Guards::permission('view-reports');
        $type = $req->query('type', 'students') ?? 'students';
        if ($type === 'logs' && !Auth::can('view-activity-logs')) Response::forbidden();
        [$header, $rows] = ReportService::exportRows($type, $req);
        Response::csv('rp-huye-' . $type . '-' . date('Ymd-His') . '.csv', $header, $rows);
    }

    /* ── Activity logs ── */
    public static function logs(Request $req): never
    {
        Guards::permission('view-activity-logs');
        [$page, $perPage, $offset] = Paginator::params($req);
        $args = []; $cond = '1=1';
        if ($q = $req->query('search')) {
            $like = '%' . $q . '%';
            $cond = '(action LIKE ? OR target_label LIKE ? OR user_name LIKE ? OR description LIKE ?)';
            array_push($args, $like, $like, $like, $like);
        }
        if ($uid = $req->int('userId')) { $cond .= ' AND user_id = ?'; $args[] = $uid; }
        if ($a = $req->query('action')) { $cond .= ' AND action = ?'; $args[] = $a; }
        if ($t = $req->query('category')) { $cond .= ' AND target_type = ?'; $args[] = $t; }
        if ($from = $req->query('from')) { $cond .= ' AND DATE(created_at) >= ?'; $args[] = $from; }
        if ($to = $req->query('to')) { $cond .= ' AND DATE(created_at) <= ?'; $args[] = $to; }
        $total = (int)Db::val("SELECT COUNT(*) FROM activity_logs WHERE $cond", $args);
        $rows = Db::all("SELECT * FROM activity_logs WHERE $cond ORDER BY created_at DESC LIMIT $perPage OFFSET $offset", $args);
        Response::ok(array_map([LogSerializer::class, 'row'], $rows), 'Activity logs', Paginator::meta($page, $perPage, $total));
    }

    /* ── Admin users (Super Admin) ── */
    public static function adminUsers(Request $req): never
    {
        Guards::permission('assign-roles');
        $rows = Db::all(
            "SELECT u.id, u.email, u.is_active, u.last_login_at, u.role_id,
                    r.code AS role, r.label AS role_label,
                    p.name, p.department_id
             FROM users u
             JOIN roles r ON r.id = u.role_id
             JOIN admin_profiles p ON p.user_id = u.id
             WHERE r.is_admin = 1
             ORDER BY u.id"
        );
        Response::ok(array_map(static fn($r) => AdminUserSerializer::row($r), $rows));
    }

    public static function createAdminUser(Request $req): never
    {
        Guards::permission('assign-roles');
        $b = $req->json();
        Validator::throwIfInvalid($b, [
            'email' => 'required email max:150', 'name' => 'required max:100',
            'roleCode' => 'required', 'password' => 'required password',
        ]);
        $role = Db::one("SELECT * FROM roles WHERE code = ? AND is_admin = 1", [$b['roleCode']]);
        if (!$role) throw new HttpError('Unknown admin role.', 422, ['roleCode' => 'Unknown role.']);
        if (Db::val("SELECT COUNT(*) FROM users WHERE email = ?", [strtolower((string)$b['email'])])) {
            throw new HttpError('Email already in use.', 409, ['email' => 'Duplicate.']);
        }
        $id = Db::tx(function () use ($b, $role) {
            Db::q("INSERT INTO users (email, password_hash, role_id) VALUES (?,?,?)",
                [strtolower((string)$b['email']), password_hash((string)$b['password'], PASSWORD_BCRYPT, ['cost' => 12]), (int)$role['id']]);
            $id = (int)Db::pdo()->lastInsertId();
            Db::q("INSERT INTO admin_profiles (user_id, name, department_id) VALUES (?,?,?)",
                [$id, $b['name'], !empty($b['departmentId']) ? (int)$b['departmentId'] : null]);
            return $id;
        });
        ActivityLogger::log('Admin User Created', 'admin', (string)$id, $b['name'] . ' (' . $b['email'] . ')');
        OutboxService::queueEmail(null, strtolower((string)$b['email']), 'RP Huye SmartCard administrator account created',
            ['An administrator account was created for you.', 'Assigned role: ' . $role['label'] . '.', 'Contact the Super Admin if you did not expect this account.'],
            'Hello ' . $b['name'] . ',');
        Response::created(['id' => $id], 'Admin user created.');
    }

    public static function updateAdminUser(array $params, Request $req): never
    {
        $id = (int)$params['id'];
        $isSelf = $id === Auth::id();
        if (!$isSelf) Guards::permission('assign-roles');
        $u = Db::one("SELECT u.*, r.code AS role, r.label AS role_label, r.is_admin, p.name AS admin_name
                      FROM users u JOIN roles r ON r.id=u.role_id
                      LEFT JOIN admin_profiles p ON p.user_id=u.id WHERE u.id = ?", [$id]);
        if (!$u || (int)$u['is_admin'] !== 1) Response::notFound('Admin user not found.');
        $b = $req->json();
        if ($isSelf) {
            if (array_key_exists('roleCode', $b) || array_key_exists('departmentId', $b)) {
                throw new HttpError('You can only change your own name and email.', 403);
            }
            Validator::throwIfInvalid($b, ['name' => 'required max:100', 'email' => 'required email max:150']);
        } else {
            if (array_key_exists('name', $b)) Validator::throwIfInvalid($b, ['name' => 'required max:100']);
            if (array_key_exists('email', $b)) Validator::throwIfInvalid($b, ['email' => 'required email max:150']);
            if (array_key_exists('roleCode', $b)) Validator::throwIfInvalid($b, ['roleCode' => 'required max:30']);
            if (array_key_exists('departmentId', $b) && $b['departmentId'] !== null) {
                Validator::throwIfInvalid($b, ['departmentId' => 'required int fk:departments,id']);
            }
        }
        self::protectSuperAdmin($id, $u, $b);

        $nextEmail = array_key_exists('email', $b) ? strtolower(trim((string)$b['email'])) : (string)$u['email'];
        if ($nextEmail !== $u['email'] && Db::val("SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?", [$nextEmail, $id])) {
            throw new HttpError('Email already in use.', 409, ['email' => 'Duplicate.']);
        }
        $nextRole = null;
        if (array_key_exists('roleCode', $b)) {
            $nextRole = Db::one("SELECT id, code, label FROM roles WHERE code = ? AND is_admin = 1", [$b['roleCode']]);
            if (!$nextRole) throw new HttpError('Unknown administrator role.', 422, ['roleCode' => 'Unknown role.']);
        }
        $roleChanged = $nextRole && $nextRole['code'] !== $u['role'];

        Db::tx(function () use ($id, $b, $nextEmail, $nextRole, $roleChanged) {
            if (array_key_exists('email', $b)) Db::q("UPDATE users SET email = ? WHERE id = ?", [$nextEmail, $id]);
            if ($roleChanged) {
                Db::q("UPDATE users SET role_id = ? WHERE id = ?", [(int)$nextRole['id'], $id]);
            }
            if (!empty($b['name'])) Db::q("UPDATE admin_profiles SET name = ? WHERE user_id = ?", [$b['name'], $id]);
            if (array_key_exists('departmentId', $b)) {
                Db::q("UPDATE admin_profiles SET department_id = ? WHERE user_id = ?", [$b['departmentId'] !== null ? (int)$b['departmentId'] : null, $id]);
            }
        });
        $name = $b['name'] ?? ($u['admin_name'] ?? $u['email']);
        ActivityLogger::log('Admin User Updated', 'admin', (string)$id, $u['email']);
        if ($nextEmail !== $u['email'] || ($b['name'] ?? null) !== null || $roleChanged) {
            $changes = [];
            if ($nextEmail !== $u['email']) $changes[] = 'Your email address was changed.';
            if (($b['name'] ?? null) !== null) $changes[] = 'Your profile name was updated.';
            if ($roleChanged) $changes[] = 'Your role is now ' . $nextRole['label'] . '.';
            OutboxService::queueEmail(null, $nextEmail, 'Your SmartCard account was updated', $changes, 'Hello ' . $name . ',');
        }
        Response::ok(null, 'Admin user updated.');
    }

    public static function adminUserStatus(array $params, Request $req): never
    {
        Guards::permission('assign-roles');
        $id = (int)$params['id'];
        $u = Db::one("SELECT u.*, r.code AS role, r.is_admin, p.name AS admin_name
                      FROM users u JOIN roles r ON r.id=u.role_id
                      LEFT JOIN admin_profiles p ON p.user_id=u.id WHERE u.id = ?", [$id]);
        if (!$u || (int)$u['is_admin'] !== 1) Response::notFound('Admin user not found.');
        $b = $req->json();
        $active = !empty($b['isActive']);
        self::protectSuperAdmin($id, $u, ['isActive' => $active]);

        if ($u['role'] === 'super-admin' && !$active) {
            /* ensure at least one active super admin remains */
            $others = (int)Db::val("SELECT COUNT(*) FROM users u JOIN roles r ON r.id=u.role_id WHERE r.code='super-admin' AND u.is_active=1 AND u.id != ?", [$id]);
            if ($others < 1) throw new HttpError('The last active Super Admin cannot be deactivated.', 409);
        }
        Db::q("UPDATE users SET is_active = ? WHERE id = ?", [(int)$active, $id]);
        ActivityLogger::log('Admin User ' . ($active ? 'Activated' : 'Deactivated'), 'admin', (string)$id, $u['email']);
        OutboxService::queueEmail(null, (string)$u['email'], 'Your SmartCard administrator account status changed',
            ['Your administrator account was ' . ($active ? 'activated' : 'deactivated') . ' by a Super Admin.'],
            'Hello ' . ($u['admin_name'] ?? $u['email']) . ',');
        Response::ok(null, 'Status updated.');
    }

    public static function resetAdminPassword(array $params, Request $req): never
    {
        Guards::permission('assign-roles');
        $id = (int)$params['id'];
        $u = Db::one("SELECT u.*, r.is_admin FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id = ?", [$id]);
        if (!$u || (int)$u['is_admin'] !== 1) Response::notFound('Admin user not found.');
        $b = $req->json();
        Validator::throwIfInvalid($b, ['newPassword' => 'required password']);
        Db::q("UPDATE users SET password_hash = ? WHERE id = ?", [password_hash((string)$b['newPassword'], PASSWORD_BCRYPT, ['cost' => 12]), $id]);
        ActivityLogger::log('Admin Password Reset', 'admin', (string)$id, $u['email']);
        OutboxService::queueEmail(null, (string)$u['email'], 'Your SmartCard password was reset',
            ['A Super Admin reset your administrator password.', 'Contact the Super Admin immediately if you did not request this change.']);
        Response::ok(null, 'Password reset.');
    }

    /** A super-admin cannot demote or deactivate themselves. */
    private static function protectSuperAdmin(int $id, array $u, array $b): void
    {
        if ($u['role'] === 'super-admin' && (int)$id === Auth::id()) {
            if (isset($b['roleCode']) && $b['roleCode'] !== 'super-admin') {
                throw new HttpError('You cannot demote your own super-admin account.', 409);
            }
            if (isset($b['isActive']) && !$b['isActive']) {
                throw new HttpError('You cannot deactivate your own super-admin account.', 409);
            }
        }
    }
}
