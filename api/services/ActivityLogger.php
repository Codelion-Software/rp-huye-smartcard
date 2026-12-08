<?php
declare(strict_types=1);

final class ActivityLogger
{
    /**
     * @param string $action  e.g. 'Student Registered'
     * @param string $targetType 'student'|'card'|'request'|'department'|'notification'|'user'|'payment'|'support'|'system'
     */
    public static function log(
        string $action,
        string $targetType,
        string $targetId,
        string $targetLabel,
        ?string $description = null
    ): void {
        try {
            $uid = Auth::id();
            $name = Auth::name() ?? 'System';
            Db::q(
                "INSERT INTO activity_logs (user_id, user_name, action, target_type, target_id, target_label, description, ip_address)
                 VALUES (?,?,?,?,?,?,?,?)",
                [$uid, $name, $action, $targetType, $targetId, $targetLabel, $description, $_SERVER['REMOTE_ADDR'] ?? null]
            );
        } catch (Throwable $e) {
            /* never break the main flow on logging failure */
            $dir = __DIR__ . '/../storage/logs';
            if (!is_dir($dir)) @mkdir($dir, 0775, true);
            @file_put_contents($dir . '/logger.log', date('c') . " LOG FAIL: {$e->getMessage()}\n", FILE_APPEND);
        }
    }

    public static function categoryFor(string $targetType): string
    {
        return match ($targetType) {
            'student' => 'student',
            'card' => 'card',
            'request', 'card_request', 'update_request', 'cir' => 'request',
            'department', 'programme', 'academic' => 'department',
            'notification' => 'notification',
            'user', 'admin' => 'admin',
            'payment' => 'payment',
            'support' => 'support',
            default => 'system',
        };
    }
}
