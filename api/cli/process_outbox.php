<?php
declare(strict_types=1);
/* CLI: php api/cli/process_outbox.php
   Sends queued emails (PHPMailer), logs SMS, retries up to 3 times. */

if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }

chdir(dirname(__DIR__, 1));
require_once __DIR__ . '/../bootstrap.php';

$logDir = __DIR__ . '/../storage/logs';
if (!is_dir($logDir)) @mkdir($logDir, 0775, true);

$items = Db::all(
    "SELECT * FROM message_outbox
     WHERE status IN ('queued','failed') AND (retry_count IS NULL OR retry_count < 3)
     ORDER BY created_at ASC LIMIT 50"
);

$sent = 0; $failed = 0;
foreach ($items as $item) {
    if ($item['channel'] === 'sms') {
        $provider = Env::get('SMS_PROVIDER', 'log');
        if ($provider === 'log') {
            Db::q("UPDATE message_outbox SET status='skipped', sent_at=NOW(), error_message='SMS provider=log' WHERE id=?", [(int)$item['id']]);
            @file_put_contents($logDir . '/sms.log', date('c') . " SMS to {$item['to_address']}: {$item['body']}\n", FILE_APPEND);
        }
        $sent++;
        continue;
    }

    /* Email */
    $mailHost = Env::get('MAIL_HOST');
    if (!$mailHost) {
        /* No SMTP config: skip and log */
        Db::q("UPDATE message_outbox SET status='skipped', sent_at=NOW(), error_message='No SMTP config' WHERE id=?", [(int)$item['id']]);
        @file_put_contents($logDir . '/mail.log', date('c') . " SKIPPED (no SMTP) to {$item['to_address']}: {$item['subject']}\n", FILE_APPEND);
        $sent++;
        continue;
    }

    try {
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            throw new RuntimeException('PHPMailer not installed. Run composer install in api/.');
        }
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $mailHost;
        $mail->SMTPAuth = true;
        $mail->Username = (string)Env::get('MAIL_USERNAME');
        $mail->Password = (string)Env::get('MAIL_PASSWORD');
        $mail->SMTPSecure = $item['port'] ?? 587 == 465 ? 'ssl' : 'tls';
        $mail->Port = (int)Env::get('MAIL_PORT', '587');
        $mail->setFrom((string)Env::get('MAIL_FROM', 'rp.smartcard@rp.ac.rw'), (string)Env::get('MAIL_FROM_NAME', 'RP Huye SmartCard'));
        $mail->addAddress((string)$item['to_address']);
        $mail->Subject = (string)$item['subject'];
        $mail->Body = nl2br(htmlspecialchars((string)$item['body']));
        $mail->AltBody = (string)$item['body'];
        $mail->CharSet = 'UTF-8';
        $mail->send();

        Db::q("UPDATE message_outbox SET status='sent', sent_at=NOW(), error_message=NULL WHERE id=?", [(int)$item['id']]);
        $sent++;
        @file_put_contents($logDir . '/mail.log', date('c') . " SENT to {$item['to_address']}: {$item['subject']}\n", FILE_APPEND);
    } catch (Throwable $e) {
        $retry = (int)($item['retry_count'] ?? 0) + 1;
        $status = $retry >= 3 ? 'failed' : 'queued';
        Db::q("UPDATE message_outbox SET status=?, retry_count=?, error_message=? WHERE id=?", [$status, $retry, mb_substr($e->getMessage(), 0, 500), (int)$item['id']]);
        $failed++;
        @file_put_contents($logDir . '/mail.log', date('c') . " FAIL #{$retry} to {$item['to_address']}: {$e->getMessage()}\n", FILE_APPEND);
    }
}

echo date('c') . " Outbox: {$sent} sent, {$failed} failed.\n";
