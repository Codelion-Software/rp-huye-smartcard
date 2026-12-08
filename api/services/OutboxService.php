<?php
declare(strict_types=1);

/** Queues email/SMS rows. Real sending happens only in the CLI worker. */
final class OutboxService
{
    public static function queueEmail(?int $studentId, string $to, string $subject, array $lines, string $greeting = 'Hello,', ?string $relatedTo = null, ?string $footer = null): void
    {
        $body = $greeting . "\n\n" . implode("\n\n", $lines) . "\n\n" . ($footer ?? "RP Huye SmartCard\nRwanda Polytechnic – Huye College");
        self::queue('email', $studentId, $to, $subject, $body, $relatedTo);
    }

    public static function queueSms(?int $studentId, string $to, string $text, ?string $relatedTo = null): void
    {
        self::queue('sms', $studentId, $to, 'SMS', $text, $relatedTo);
    }

    public static function queue(string $channel, ?int $studentId, string $to, string $subject, string $body, ?string $relatedTo = null): void
    {
        try {
            Db::q(
                "INSERT INTO message_outbox (channel, student_id, to_address, from_address, subject, body, status, related_to)
                 VALUES (?,?,?,?,?,?, 'queued', ?)",
                [
                    $channel, $studentId, $to,
                    $channel === 'email' ? (Env::get('MAIL_FROM', 'rp.smartcard@rp.ac.rw') . ' | ' . (Env::get('MAIL_FROM_NAME', 'RP Huye SmartCard'))) : 'RP-HUYE',
                    $subject, $body, $relatedTo,
                ]
            );
        } catch (Throwable $e) {
            $dir = __DIR__ . '/../storage/logs';
            if (!is_dir($dir)) @mkdir($dir, 0775, true);
            @file_put_contents($dir . '/outbox.log', date('c') . " QUEUE FAIL: {$e->getMessage()}\n", FILE_APPEND);
        }
    }

    /** Convenience: notify a student both ways with Mailer-style templates. */
    public static function notifyStudent(array $student, string $subject, array $lines, string $smsText, ?string $relatedTo = null): void
    {
        self::queueEmail((int)$student['id'], (string)$student['email'], $subject, $lines, 'Hello ' . $student['firstName'] . ',', $relatedTo);
        self::queueSms((int)$student['id'], (string)$student['phone'], $smsText, $relatedTo);
    }

    public static function adminAlert(string $subject, array $lines, string $relatedTo = 'admin-alert'): void
    {
        self::queueEmail(null, 'cards@rp.ac.rw', $subject, $lines, 'Hello Administrator,', $relatedTo, 'RP Huye SmartCard (system message)');
    }
}
