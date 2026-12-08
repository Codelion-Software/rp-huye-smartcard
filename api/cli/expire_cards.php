<?php
declare(strict_types=1);
/* CLI: php api/cli/expire_cards.php
   - Flips active cards past their expiry_date to expired
   - Syncs student.card_status
   - Queues expiry-reminder notifications for cards expiring in 30 days
   Must NOT run in a web request (CLI only). */

if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }

chdir(dirname(__DIR__, 1));
require_once __DIR__ . '/../bootstrap.php';

$expired = Db::all("SELECT c.id, c.card_no, c.student_id FROM student_cards c
    WHERE c.status = 'active' AND c.expiry_date < CURDATE()");

foreach ($expired as $c) {
    Db::tx(function () use ($c) {
        Db::q("UPDATE student_cards SET status = 'expired' WHERE id = ?", [(int)$c['id']]);
        Db::q("UPDATE students SET card_status = 'expired' WHERE id = ?", [(int)$c['student_id']]);
        $logDir = __DIR__ . '/../storage/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0775, true);
        @file_put_contents($logDir . '/expire_cards.log', date('c') . " Expired card {$c['card_no']} (student #{$c['student_id']})\n", FILE_APPEND);
    });
}
echo date('c') . " Expired " . count($expired) . " card(s).\n";

/* Expiry reminders: cards expiring in exactly 30 days */
$soon = Db::all("SELECT c.id, c.card_no, c.student_id, c.expiry_date FROM student_cards c
    WHERE c.status = 'active' AND c.expiry_date = DATE_ADD(CURDATE(), INTERVAL 30 DAY)");

$sysUser = Db::one("SELECT u.id FROM users u JOIN roles r ON r.id=u.role_id WHERE r.code='super-admin' LIMIT 1");
$actor = $sysUser ? ['id' => (int)$sysUser['id']] : ['id' => 1];

foreach ($soon as $c) {
    $s = Db::one("SELECT id, first_name, email, phone, department_id FROM students WHERE id = ?", [(int)$c['student_id']]);
    if (!$s) continue;
    NotificationService::send(
        $actor,
        'Card Expiry Reminder',
        'Your student ID card (' . $c['card_no'] . ') expires on ' . $c['expiry_date'] . '. Please renew it on time.',
        'card-ready',
        'student',
        (int)$c['student_id']
    );
    echo date('c') . " Reminder sent for card {$c['card_no']} (expires {$c['expiry_date']}).\n";
}
echo date('c') . " Done.\n";
