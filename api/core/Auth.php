<?php
declare(strict_types=1);

/**
 * Session-based auth context. Current user + role + permissions,
 * login (admin/student), lockout, login history, password handling.
 */
final class Auth
{
    private static ?array $user = null;

    public static function id(): ?int       { return self::user()['id'] ?? null; }
    public static function role(): ?string  { return self::user()['role'] ?? null; }
    public static function isStudent(): bool { return (self::user()['role'] ?? '') === 'student'; }
    public static function isAdmin(): bool   { return (int)(self::user()['is_admin'] ?? 0) === 1; }

    /** Full user context from session (users row + role + permissions + admin profile). */
    public static function user(): array
    {
        if (self::$user !== null) return self::$user;
        $uid = Session::get('user_id');
        if (!is_int($uid) && !ctype_digit((string)$uid)) return self::$user = [];
        $row = Db::one(
            "SELECT u.id, u.email, u.role_id, u.is_active, u.student_id, u.last_login_at,
                    r.code AS role, r.label AS role_label, r.is_admin,
                    p.name AS admin_name, p.avatar_url AS admin_avatar, p.department_id AS admin_department_id
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN admin_profiles p ON p.user_id = u.id
             WHERE u.id = ?",
            [(int)$uid]
        );
        if (!$row || (int)$row['is_active'] !== 1) {
            Session::forget('user_id');
            return self::$user = [];
        }
        $perms = Db::all(
            "SELECT DISTINCT p.code FROM role_permissions rp
             JOIN permissions p ON p.id = rp.permission_id
             WHERE rp.role_id = ?",
            [(int)$row['role_id']]
        );
        $row['permissions'] = array_column($perms, 'code');
        $row['student_id'] = $row['student_id'] !== null ? (int)$row['student_id'] : null;
        $row['admin_department_id'] = $row['admin_department_id'] !== null ? (int)$row['admin_department_id'] : null;
        return self::$user = $row;
    }

    public static function check(): bool
    {
        return self::user() !== [];
    }

    public static function can(string $permission): bool
    {
        $u = self::user();
        if (!$u) return false;
        return in_array($permission, (array)($u['permissions'] ?? []), true);
    }

    public static function deptScope(): ?int
    {
        $u = self::user();
        if (!$u || (int)$u['is_admin'] !== 1) return null;
        if (self::role() === 'dept-admin') {
            return $u['admin_department_id']; // may be null => sees nothing outside
        }
        return null;
    }

    /* ── Login: admin (email + password, role must be admin-side) ── */
    public static function loginAdmin(string $email, string $password, string $ip, string $ua): array
    {
        $email = strtolower(trim($email));
        $user = Db::one(
            "SELECT u.*, r.code AS role, r.is_admin FROM users u JOIN roles r ON r.id=u.role_id WHERE u.email = ?",
            [$email]
        );
        if (!$user || (int)$user['is_admin'] !== 1) {
            password_verify($password, '$2y$12$DUMMYHASHDUMMYHASHDUMMYHASHDUMMYHASHDUMMYHASHDUMMY'); // timing equalizer
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        return self::attemptLogin((int)$user['id'], $user, $password, $ip, $ua);
    }

    /* ── Login: student (regNo + password) ── */
    public static function loginStudent(string $regNo, string $password, string $ip, string $ua): array
    {
        $regNo = strtoupper(trim($regNo));
        $user = Db::one(
            "SELECT u.*, r.code AS role, r.is_admin FROM users u
             JOIN roles r ON r.id = u.role_id
             JOIN students s ON s.id = u.student_id
             WHERE s.reg_no = ?",
            [$regNo]
        );
        if (!$user || $user['role'] !== 'student') {
            password_verify($password, '$2y$12$DUMMYHASHDUMMYHASHDUMMYHASHDUMMYHASHDUMMYHASHDUMMYHASHDUMMY');
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        return self::attemptLogin((int)$user['id'], $user, $password, $ip, $ua);
    }

    private static function attemptLogin(int $userId, array $user, string $password, string $ip, string $ua): array
    {
        $now = new DateTimeImmutable('now');
        if ($user['locked_until'] !== null && new DateTimeImmutable((string)$user['locked_until']) > $now) {
            Db::q("INSERT INTO login_history (user_id, ip_address, user_agent, status) VALUES (?,?,?, 'locked')", [$userId, $ip, $ua]);
            return ['success' => false, 'message' => 'Account temporarily locked due to repeated failed attempts. Try again in a few minutes.'];
        }
        if (!password_verify($password, (string)$user['password_hash'])) {
            $fails = (int)$user['failed_attempts'] + 1;
            $lockedUntil = $fails >= 5 ? $now->add(new DateInterval('PT15M'))->format('Y-m-d H:i:s') : null;
            Db::q("UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id = ?", [$fails, $lockedUntil, $userId]);
            Db::q("INSERT INTO login_history (user_id, ip_address, user_agent, status) VALUES (?,?,?, 'failed')", [$userId, $ip, $ua]);
            if ($lockedUntil) {
                return ['success' => false, 'message' => 'Account temporarily locked due to repeated failed attempts.'];
            }
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        /* success */
        $hash = (string)$user['password_hash'];
        if (password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12])) {
            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        }
        Db::q("UPDATE users SET failed_attempts = 0, locked_until = NULL, last_login_at = NOW(), password_hash = ? WHERE id = ?", [$hash, $userId]);
        Db::q("INSERT INTO login_history (user_id, ip_address, user_agent, status) VALUES (?,?,?, 'success')", [$userId, $ip, $ua]);
        Session::regenerate();
        Session::set('user_id', $userId);
        Session::set('is_student', Db::val("SELECT student_id FROM users WHERE id = ?", [$userId]) !== null);
        self::$user = null;
        return ['success' => true, 'user_id' => $userId];
    }

    public static function logout(string $ip, string $ua): void
    {
        $uid = self::id();
        ActivityLogger::log('Logout', 'user', (string)($uid ?? ''), self::name() ?? 'User', 'User signed out');
        Session::destroy();
        self::$user = [];
    }

    public static function name(): ?string
    {
        $u = self::user();
        if (!$u) return null;
        if ((int)$u['is_admin'] === 1) return $u['admin_name'] ?? (string)$u['email'];
        return self::studentName();
    }

    private static function studentName(): ?string
    {
        $sid = self::user()['student_id'] ?? null;
        if (!$sid) return null;
        $s = Db::one("SELECT first_name, middle_name, last_name FROM students WHERE id = ?", [$sid]);
        return $s ? trim(($s['first_name'] . ' ' . $s['middle_name'] . ' ' . $s['last_name'])) : null;
    }

    public static function changePassword(string $current, string $new): void
    {
        $uid = self::id();
        if (!$uid) throw new HttpError('Authentication required.', 401);
        $row = Db::one("SELECT password_hash FROM users WHERE id = ?", [$uid]);
        if (!password_verify($current, (string)$row['password_hash'])) {
            throw new HttpError('Current password is incorrect.', 422, ['currentPassword' => 'Incorrect password.']);
        }
        if (strlen($new) < 8 || !preg_match('/[A-Z]/', $new) || !preg_match('/[a-z]/', $new) || !preg_match('/\d/', $new) || !preg_match('/[^A-Za-z0-9]/', $new)) {
            throw new HttpError('Password needs 8+ chars with upper, lower, digit and symbol.', 422, ['newPassword' => 'Weak password.']);
        }
        Db::q("UPDATE users SET password_hash = ? WHERE id = ?", [password_hash($new, PASSWORD_BCRYPT, ['cost' => 12]), $uid]);
    }

    /** /auth/me payload. */
    public static function mePayload(): array
    {
        $u = self::user();
        if (!$u) throw new HttpError('Authentication required.', 401);
        $student = null;
        if ((int)$u['is_admin'] === 0 && $u['student_id']) {
            $student = StudentSerializer::one((int)$u['student_id']);
        }
        return [
            'id'          => (int)$u['id'],
            'role'        => $u['role'],
            'roleLabel'   => $u['role_label'],
            'name'        => self::name(),
            'email'       => $u['email'],
            'isAdmin'     => (int)$u['is_admin'] === 1,
            'permissions' => $u['permissions'],
            'departmentId' => $u['admin_department_id'],
            'student'     => $student,
            'csrfToken'   => Csrf::token(),
        ];
    }
}
