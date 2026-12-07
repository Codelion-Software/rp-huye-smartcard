<?php
declare(strict_types=1);

final class AuthController
{
    public static function adminLogin(Request $req): never
    {
        RateLimiter::enforce('login:' . $req->ip(), 15, 300);
        $b = $req->json();
        Validator::throwIfInvalid($b, ['email' => 'required email', 'password' => 'required']);
        $r = Auth::loginAdmin((string)$b['email'], (string)$b['password'], $req->ip(), $req->userAgent());
        if (!$r['success']) Response::error($r['message'], 401);
        $u = Auth::user();
        ActivityLogger::log('Login', 'user', (string)$u['id'], Auth::name() ?? 'Admin', 'Admin sign-in');
        Response::ok(Auth::mePayload(), 'Signed in.');
    }

    public static function studentLogin(Request $req): never
    {
        RateLimiter::enforce('login:' . $req->ip(), 15, 300);
        $b = $req->json();
        Validator::throwIfInvalid($b, ['regNo' => 'required regNo', 'password' => 'required']);
        $r = Auth::loginStudent((string)$b['regNo'], (string)$b['password'], $req->ip(), $req->userAgent());
        if (!$r['success']) Response::error($r['message'], 401);
        $u = Auth::user();
        ActivityLogger::log('Login', 'user', (string)$u['id'], Auth::name() ?? 'Student', 'Student sign-in');
        Response::ok(Auth::mePayload(), 'Signed in.');
    }

    public static function logout(Request $req): never
    {
        Auth::logout($req->ip(), $req->userAgent());
        Response::ok(null, 'Signed out.');
    }

    public static function me(Request $req): never
    {
        Guards::auth();
        Response::ok(Auth::mePayload());
    }

    public static function changePassword(Request $req): never
    {
        Guards::auth();
        $b = $req->json();
        Validator::throwIfInvalid($b, ['currentPassword' => 'required', 'newPassword' => 'required password']);
        Auth::changePassword((string)$b['currentPassword'], (string)$b['newPassword']);
        ActivityLogger::log('Password Changed', 'user', (string)Auth::id(), Auth::name() ?? 'User');
        Response::ok(null, 'Password changed.');
    }

    public static function health(Request $req): never
    {
        try {
            $db = Db::val("SELECT 1");
            Response::ok([
                'status' => 'ok',
                'app' => Env::get('APP_ENV'),
                'db' => $db === 1 || $db === '1' ? 'connected' : 'error',
                'time' => (new DateTimeImmutable('now'))->format(DateTimeInterface::ATOM),
            ]);
        } catch (Throwable $e) {
            Response::error('Database not reachable.', 500);
        }
    }

    /* Optional phase 9: forgot / reset password */
    public static function forgotPassword(Request $req): never
    {
        RateLimiter::enforce('forgot:' . $req->ip(), 5, 600);
        $b = $req->json();
        Validator::throwIfInvalid($b, ['identifier' => 'required']);
        $id = (string)$b['identifier'];
        $user = null;
        if (filter_var($id, FILTER_VALIDATE_EMAIL)) {
            $user = Db::one("SELECT * FROM users WHERE email = ?", [strtolower($id)]);
        } else {
            $user = Db::one("SELECT u.* FROM users u JOIN students s ON s.id = u.student_id WHERE s.reg_no = ?", [strtoupper($id)]);
        }
        /* Never reveal whether the account exists */
        if ($user) {
            $token = bin2hex(random_bytes(32));
            Db::q("INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?,?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))",
                [(int)$user['id'], hash('sha256', $token)]);
            $link = rtrim((string)Env::get('APP_URL'), '/') . '/index.html?reset=' . $token;
            $email = (string)$user['email'];
            OutboxService::queueEmail(
                $user['student_id'] !== null ? (int)$user['student_id'] : null,
                $email,
                'Password reset request',
                ['Use this link to reset your password (valid 30 minutes): ' . $link, 'If you did not request this, ignore this email.'],
                'Hello,',
                'pwreset:' . (int)$user['id']
            );
        }
        Response::ok(null, 'If the account exists, a reset link has been sent.');
    }

    public static function resetPassword(Request $req): never
    {
        $b = $req->json();
        Validator::throwIfInvalid($b, ['token' => 'required', 'newPassword' => 'required password']);
        $row = Db::one("SELECT * FROM password_resets WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() ORDER BY id DESC LIMIT 1",
            [hash('sha256', (string)$b['token'])]);
        if (!$row) Response::error('Invalid or expired reset token.', 400);
        Db::tx(function () use ($row, $b) {
            Db::q("UPDATE users SET password_hash = ? WHERE id = ?", [password_hash((string)$b['newPassword'], PASSWORD_BCRYPT, ['cost' => 12]), (int)$row['user_id']]);
            Db::q("UPDATE password_resets SET used_at = NOW() WHERE id = ?", [(int)$row['id']]);
        });
        Response::ok(null, 'Password reset. You can sign in now.');
    }
}
