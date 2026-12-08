<?php
declare(strict_types=1);
/* ============================================================
   RP HUYE SMARTCARD – PHP Seed Script
   Run AFTER importing schema.sql and seed.sql:
     php database/seed.php
   Safe to re-run (idempotent via ON DUPLICATE KEY / guards).
   Pass --reset to wipe and re-import (dev only).
   ============================================================ */

if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }

$root = dirname(__DIR__);
$envFile = $root . '/.env';

/* ── Load .env manually (no Composer yet at seed time) ── */
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
        $k = trim($k); $v = trim($v);
        if ($k !== '' && getenv($k) === false) putenv($k . '=' . $v);
    }
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$name = getenv('DB_NAME') ?: 'rp_huye_smartcard';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$env  = getenv('APP_ENV') ?: 'development';

/* ── --reset flag (dev only) ── */
if (in_array('--reset', $argv ?? [], true)) {
    if ($env === 'production') { echo "ERROR: --reset refused in production.\n"; exit(1); }
    echo "Dropping and re-importing database…\n";
    $cmd = "C:\\xxxxx\\mysql\\bin\\mysql.exe -u $user -h $host --port=$port --default-character-set=utf8mb4";
    if ($pass !== '') $cmd .= " -p\"$pass\"";
    passthru($cmd . " < \"$root\\database\\reset_database.sql\"");
    passthru($cmd . " $name < \"$root\\database\\schema.sql\"");
    passthru($cmd . " $name < \"$root\\database\\seed.sql\"");
    echo "Re-import done. Running seed…\n";
}

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("SET time_zone = '+02:00'");
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage() . "\n");
}

function q(PDO $db, string $sql, array $p = []): PDOStatement { $st = $db->prepare($sql); $st->execute($p); return $st; }
function val(PDO $db, string $sql, array $p = []): mixed { $r = q($db,$sql,$p)->fetchColumn(); return $r === false ? null : $r; }
function h(string $pw): string { return password_hash($pw, PASSWORD_BCRYPT, ['cost' => 12]); }

/* ── Run migrations ── */
echo "Running migrations…\n";
$migrDir = $root . '/database/migrations';
$migFiles = glob($migrDir . '/*.sql') ?: [];
sort($migFiles);
foreach ($migFiles as $mf) {
    $sql = file_get_contents($mf);
    /* skip CREATE INDEX if it already exists */
    foreach (explode(';', $sql) as $stmt) {
        $stmt = trim($stmt);
        if ($stmt === '' || str_starts_with($stmt, '--') || str_starts_with($stmt, 'USE')) continue;
        try { $pdo->exec($stmt); } catch (PDOException $e) {
            /* Duplicate key name or Duplicate entry = already applied */
            if (str_contains($e->getMessage(), 'Duplicate key name') || str_contains($e->getMessage(), 'Duplicate entry') || str_contains($e->getMessage(), '1061') || str_contains($e->getMessage(), '1062')) continue;
            echo "  WARN " . basename($mf) . ": " . $e->getMessage() . "\n";
        }
    }
    echo "  applied: " . basename($mf) . "\n";
}

/* ── Admin roles lookup ── */
$roles = [];
foreach ($pdo->query("SELECT id, code FROM roles")->fetchAll() as $r) $roles[$r['code']] = (int)$r['id'];

/* ── 5 Admin users ── */
echo "Seeding admin users…\n";
$admins = [
    [1, 'Super Admin',     'admin@rp.ac.rw',       'Admin@123', 'super-admin',    null],
    [2, 'Card Officer',    'cards@rp.ac.rw',        'Card@123',  'card-officer',   null],
    [3, 'Jean Registrar',  'registrar@rp.ac.rw',    'Reg@1234',  'registrar',      null],
    [4, 'Affairs Admin',   'affairs@rp.ac.rw',      'Aff@1234',  'student-affairs',null],
    [5, 'Dept Admin ICT',  'dept.ict@rp.ac.rw',     'Dept@123',  'dept-admin',     1],
];
foreach ($admins as [$id, $name, $email, $pw, $role, $deptId]) {
    $exists = val($pdo, "SELECT COUNT(*) FROM users WHERE id = ?", [$id]);
    if ($exists) {
        echo "  skip admin #{$id} ($email) – already exists\n"; continue;
    }
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
    q($pdo, "INSERT INTO users (id, email, password_hash, role_id, is_active) VALUES (?,?,?,?,1)",
        [$id, $email, h($pw), $roles[$role]]);
    q($pdo, "INSERT INTO admin_profiles (user_id, name, department_id) VALUES (?,?,?)", [$id, $name, $deptId]);
    $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
    echo "  created admin: $email\n";
}

/* ── 15 Student users ── */
echo "Seeding student users…\n";
$students = $pdo->query("SELECT * FROM students ORDER BY id")->fetchAll();
$studentRoleId = $roles['student'];
foreach ($students as $s) {
    $uid = val($pdo, "SELECT id FROM users WHERE student_id = ?", [(int)$s['id']]);
    if ($uid) { echo "  skip student #{$s['id']} – user exists\n"; continue; }
    q($pdo, "INSERT INTO users (email, password_hash, role_id, student_id, is_active) VALUES (?,?,?,?,1)",
        [$s['email'], h('Student@123'), $studentRoleId, (int)$s['id']]);
    $uid = (int)$pdo->lastInsertId();
    /* notification prefs – all on */
    q($pdo, "INSERT IGNORE INTO student_notification_prefs (user_id, card_ready, request_status, academic_announce, card_expiry_reminder)
              VALUES (?,1,1,1,1)", [$uid]);
    echo "  created student user: {$s['reg_no']}\n";
}

/* ── 10 Cards (mix: 7 active, 1 expired, 1 replaced + replacement, matches DECISIONS D10) ── */
/* Seed rule (Decision D10 / finding 10):
   - Cards for students 1-8 issued Aug-Oct 2026, expiry 2027 → active
   - Student 3  card issued 2025-10-01, expiry 2026-10-01 → expired
   - Student 9  gets TWO cards: old (issued 2023-08-20, status=replaced) + new (issued 2026-09-01, active)
   - Student 10 gets one active card (issued 2026-08-20)
   Result: 7 active, 1 expired, 1 replaced
   generated_by = 1 (Super Admin)
*/
echo "Seeding student cards…\n";
$cardData = [
    // [student_index (1-based), issue_date, expiry_date, status, card_no_suffix, verify_ref_suffix]
    [1,  '2026-08-21', '2027-08-21', 'active',   '00001'],
    [2,  '2026-08-21', '2027-08-21', 'active',   '00002'],
    [3,  '2025-10-01', '2026-10-01', 'expired',  '00003'],
    [4,  '2026-08-22', '2027-08-22', 'active',   '00004'],
    [5,  '2026-08-22', '2027-08-22', 'active',   '00005'],
    [6,  '2026-08-23', '2027-08-23', 'active',   '00006'],
    [7,  '2026-08-23', '2027-08-23', 'active',   '00007'],
    [8,  '2026-08-24', '2027-08-24', 'active',   '00008'],
    /* student 9: old replaced card */
    [9,  '2023-08-20', '2024-08-20', 'replaced', '00009'],
    /* student 10 active */
    [10, '2026-08-20', '2027-08-20', 'active',   '00010'],
];
/* Replacement card for student 9 */
$card9Replacement = [9, '2026-09-01', '2027-09-01', 'active', '00011'];

$stuByIdx = [];
foreach ($students as $s) $stuByIdx[(int)$s['id']] = $s;

$cardIdByIdx = []; // student_id → card id
foreach ($cardData as [$sIdx, $issue, $expiry, $status, $suffix]) {
    $stu = $students[$sIdx - 1] ?? null;
    if (!$stu) continue;
    $existing = val($pdo, "SELECT id FROM student_cards WHERE student_id = ? AND issue_date = ?", [(int)$stu['id'], $issue]);
    if ($existing) {
        $cardIdByIdx[(int)$stu['id']] = (int)$existing;
        echo "  skip card for student #{$sIdx} – exists\n"; continue;
    }
    $year = substr($issue, 0, 4);
    $cardNo = "RP-H-$year-$suffix";
    $vrf = 'VRF-' . $stu['reg_no'] . '-' . bin2hex(random_bytes(8));
    q($pdo,
        "INSERT INTO student_cards (card_no, student_id, verify_ref, issue_date, expiry_date, status, generated_by, generated_at)
         VALUES (?,?,?,?,?,?,1,?)",
        [$cardNo, (int)$stu['id'], $vrf, $issue, $expiry, $status, $issue . ' 09:00:00']
    );
    $cardId = (int)$pdo->lastInsertId();
    $cardIdByIdx[(int)$stu['id']] = $cardId;
    /* sync student.card_status */
    q($pdo, "UPDATE students SET card_status = ? WHERE id = ?", [$status, (int)$stu['id']]);
    echo "  card {$cardNo}: {$status} for {$stu['reg_no']}\n";
}

/* replacement for student 9 */
$stu9 = $students[8]; // 0-indexed
$oldCard9 = val($pdo, "SELECT id FROM student_cards WHERE student_id = ? AND status = 'replaced'", [(int)$stu9['id']]);
$newCard9 = val($pdo, "SELECT id FROM student_cards WHERE student_id = ? AND status = 'active'", [(int)$stu9['id']]);
if (!$newCard9) {
    [$s9Idx, $i9, $e9, $st9, $sf9] = $card9Replacement;
    $vrf9 = 'VRF-' . $stu9['reg_no'] . '-' . bin2hex(random_bytes(8));
    q($pdo, "INSERT INTO student_cards (card_no, student_id, verify_ref, issue_date, expiry_date, status, generated_by, generated_at) VALUES (?,?,?,?,?,?,1,?)",
        ["RP-H-" . substr($i9,0,4) . "-$sf9", (int)$stu9['id'], $vrf9, $i9, $e9, $st9, $i9 . ' 09:00:00']);
    $newCard9 = (int)$pdo->lastInsertId();
    q($pdo, "UPDATE students SET card_status = 'active' WHERE id = ?", [(int)$stu9['id']]);
    echo "  replacement card for {$stu9['reg_no']}\n";
}
/* link old → new */
if ($oldCard9 && $newCard9) {
    q($pdo, "UPDATE student_cards SET replaced_by_id = ? WHERE id = ?", [(int)$newCard9, (int)$oldCard9]);
}

/* ── 9 Payments (from storage.js generateSeedPayments) ── */
echo "Seeding payments…\n";
$methodMap = [];
foreach ($pdo->query("SELECT id, code FROM payment_methods")->fetchAll() as $m) $methodMap[$m['code']] = (int)$m['id'];
$feeMap = [];
foreach ($pdo->query("SELECT id, code FROM card_fee_types")->fetchAll() as $f) $feeMap[$f['code']] = (int)$f['id'];
$methods = ['mtn-momo', 'airtel-money', 'bank-transfer'];
$paidStuIdx = [1,2,3,4,5,6,7,8,10]; // student positions (1-based)
foreach ($paidStuIdx as $i => $sIdx) {
    $stu = $students[$sIdx - 1] ?? null;
    if (!$stu) continue;
    $paidAt = date('Y-m-d H:i:s', strtotime($stu['admission_date'] . ' +2 days'));
    $refYear = substr($paidAt, 0, 4);
    $refNo = 'RCP-' . $refYear . '-' . sprintf('%05d', 10001 + $i);
    $exists = val($pdo, "SELECT COUNT(*) FROM card_payments WHERE ref_no = ?", [$refNo]);
    if ($exists) { echo "  skip payment $refNo\n"; continue; }
    $methodCode = $methods[$i % 3];
    $usedForCard = $i < 4 ? ($cardIdByIdx[(int)$stu['id']] ?? null) : null;
    $consumedAt = ($usedForCard !== null) ? $paidAt : null;
    q($pdo, "INSERT INTO card_payments (ref_no, student_id, fee_type_id, payment_method_id, amount, currency, status, channel_ref, paid_at, used_for_card_id, consumed_at)
             VALUES (?,?,?,?,2000,'RWF','completed',?,?,?,?)",
        [$refNo, (int)$stu['id'], $feeMap['new-card'], $methodMap[$methodCode], "PAY-$refNo", $paidAt, $usedForCard, $consumedAt]);
    echo "  payment $refNo for {$stu['reg_no']}\n";
}

/* ── 6 Card Requests ── */
echo "Seeding card requests…\n";
$reqTypeMap = [];
foreach ($pdo->query("SELECT id, code FROM card_request_types")->fetchAll() as $t) $reqTypeMap[$t['code']] = (int)$t['id'];
$requests = [
    ['CREQ-2026-0001', 11, 'first-time',  'New student, requires first-time card issuance.', '', 'pending',    '2026-11-15 09:30:00', null, null, ''],
    ['CREQ-2026-0002', 12, 'lost',        'Card was lost during travel.', 'Lost the card on 2026-10-20 during travel to Kigali.', 'approved', '2026-10-25 11:00:00', '2026-10-28 10:00:00', 2, 'Request approved. Please collect your replacement card from the student affairs office.'],
    ['CREQ-2026-0003', 13, 'damaged',     'Card is physically damaged and unreadable.', 'The QR code is scratched and photo is faded.', 'processing','2026-11-20 14:00:00', '2026-11-21 09:00:00', 1, 'Replacement card being prepared.'],
    ['CREQ-2026-0004', 14, 'first-time',  'First-time card for newly registered student.', '', 'pending',    '2026-11-28 10:00:00', null, null, ''],
    ['CREQ-2026-0005', 15, 'expired',     'Card expired in August 2024.', 'Card expired and needs renewal.', 'completed', '2026-10-01 08:00:00', '2026-10-03 14:00:00', 1, 'New card has been generated and is ready for collection.'],
    ['CREQ-2026-0006',  5, 'correction',  'Name was misspelled on the card.', 'First name printed as "Davide" instead of "David".', 'review', '2026-11-10 13:00:00', '2026-11-12 10:00:00', 2, 'Verification in progress with registrar.'],
];
foreach ($requests as [$ref, $stuIdx, $type, $reason, $desc, $status, $submAt, $revAt, $revBy, $resp]) {
    $exists = val($pdo, "SELECT COUNT(*) FROM card_requests WHERE ref_no = ?", [$ref]);
    if ($exists) { echo "  skip request $ref\n"; continue; }
    $stu = $students[$stuIdx - 1] ?? null;
    if (!$stu) continue;
    q($pdo, "INSERT INTO card_requests (ref_no, student_id, request_type_id, reason, description, status, reviewed_by, reviewed_at, admin_response, submitted_at)
             VALUES (?,?,?,?,?,?,?,?,?,?)",
        [$ref, (int)$stu['id'], $reqTypeMap[$type], $reason, $desc, $status, $revBy, $revAt, $resp, $submAt]);
    $reqId = (int)$pdo->lastInsertId();
    q($pdo, "INSERT INTO card_request_status_history (request_id, old_status, new_status, changed_by, note, changed_at) VALUES (?,NULL,'pending',NULL,'Submitted by student',?)", [$reqId, $submAt]);
    if ($status !== 'pending') {
        q($pdo, "INSERT INTO card_request_status_history (request_id, old_status, new_status, changed_by, note, changed_at) VALUES (?,?,?,?,?,?)",
            [$reqId, 'pending', $status, $revBy, $resp ?: null, $revAt]);
    }
    echo "  request $ref: $status\n";
}

/* ── 2 Student Update Requests ── */
echo "Seeding update requests…\n";
$updateReqs = [
    ['SIR-2026-0001', 10, 'Moved to campus residence and changed phone number.', 'pending', '2026-12-01 09:15:00', null, null, '',
     ['phone'=>['+250780123456','+250780999888'], 'address'=>['Huye, Southern Province','Huye Campus, Room B12'],
      'emergencyName'=>['Gerard BIZIMANA','Gerard BIZIMANA'], 'emergencyPhone'=>['+250788010010','+250780999000']]],
    ['SIR-2026-0002',  4, 'Emergency contact number changed.', 'approved', '2026-11-18 10:00:00', '2026-11-20 14:30:00', 1, 'Approved and applied to the record.',
     ['emergencyPhone'=>['+250788004004','+250780777666']]],
];
foreach ($updateReqs as [$ref, $stuIdx, $reason, $status, $submAt, $revAt, $revBy, $resp, $changes]) {
    $exists = val($pdo, "SELECT COUNT(*) FROM student_update_requests WHERE ref_no = ?", [$ref]);
    if ($exists) { echo "  skip update req $ref\n"; continue; }
    $stu = $students[$stuIdx - 1];
    q($pdo, "INSERT INTO student_update_requests (ref_no, student_id, reason, status, reviewed_by, reviewed_at, admin_response, applied_at, submitted_at)
             VALUES (?,?,?,?,?,?,?,?,?)",
        [$ref, (int)$stu['id'], $reason, $status, $revBy, $revAt, $resp, $status==='approved'?$revAt:null, $submAt]);
    $uid = (int)$pdo->lastInsertId();
    foreach ($changes as $field => [$oldVal, $newVal]) {
        q($pdo, "INSERT INTO student_update_field_changes (request_id, field_name, old_value, new_value) VALUES (?,?,?,?)", [$uid, $field, $oldVal, $newVal]);
    }
    echo "  update req $ref: $status\n";
}

/* ── 6 Notifications ── */
echo "Seeding notifications…\n";
$notifDeptIds = $pdo->query("SELECT id FROM departments ORDER BY id")->fetchAll(PDO::FETCH_COLUMN) ?: [1,2,3,4,5,6];
$stu1 = $students[0]; $stu2 = $students[1]; // STU001, STU002
$notifs = [
    ['Card Ready for Collection', 'Your student ID card is ready. Please collect it from the Student Affairs office.', 'card-ready', 'student', (int)$stu2['id'], '2026-11-25 10:00:00'],
    ['Card Request Approved', 'Your replacement card request (CREQ-2026-0002) has been approved.', 'request-update', 'student', (int)$students[11]['id'], '2026-10-28 10:30:00'],
    ['Registration Update Required', 'Please submit your updated emergency contact information at the registrar office.', 'registration', 'dept', (int)$notifDeptIds[0], '2026-11-20 09:00:00'],
    ['Academic Year 2026-2027 Registration Open', 'Student registration for academic year 2026-2027 is now open.', 'announcement', 'all', null, '2026-09-01 08:00:00'],
    ['Card Ready for Collection', 'Your student ID card for academic year 2026-2027 is ready for collection.', 'card-ready', 'student', (int)$stu1['id'], '2026-11-28 14:00:00'],
    ['System Maintenance Notice', 'The SmartCard portal will be under maintenance on Saturday 5th December 2026, 11pm–2am.', 'announcement', 'all', null, '2026-12-01 10:00:00'],
];
foreach ($notifs as [$title, $msg, $cat, $ttype, $tid, $sentAt]) {
    $exists = val($pdo, "SELECT COUNT(*) FROM notifications WHERE title = ? AND sent_at = ?", [$title, $sentAt]);
    if ($exists) { echo "  skip notif: $title\n"; continue; }
    q($pdo, "INSERT INTO notifications (title, message, category, target_type, target_id, sent_by, sent_at) VALUES (?,?,?,?,?,1,?)",
        [$title, $msg, $cat, $ttype, $tid, $sentAt]);
    echo "  notif: $title ($ttype)\n";
}

/* ── 10 Activity Logs ── */
echo "Seeding activity logs…\n";
$logs = [
    [1, 'Super Admin', 'Student Registered', 'student', '1', 'Kevin ISHIMWE (25RP10198)', '2025-08-20 09:00:00'],
    [1, 'Super Admin', 'Student Card Generated', 'card', '1', 'Kevin ISHIMWE – Card RP-H-2025-00001', '2025-08-21 10:30:00'],
    [2, 'Card Officer', 'Student Card Generated', 'card', '2', 'Amina UMUTONIWASE – Card RP-H-2025-00002', '2025-08-21 11:00:00'],
    [3, 'Registrar', 'Student Information Updated', 'student', '3', 'Eric NIYONZIMA (24RP20045) – Phone number updated', '2026-10-15 14:00:00'],
    [2, 'Card Officer', 'Card Request Approved', 'card_request', '2', 'CREQ-2026-0002 – Sandrine UWASE', '2026-10-28 10:00:00'],
    [1, 'Super Admin', 'Department Created', 'department', '1', 'ICT Department', '2024-01-15 08:00:00'],
    [1, 'Super Admin', 'Card Deactivated', 'card', '9', 'Card RP-H-2024-00009 – Patrick HABIMANA', '2026-09-05 09:00:00'],
    [2, 'Card Officer', 'Bulk Cards Generated', 'card', '0', '5 cards for ICT Department – Intake August 2026', '2026-09-10 15:30:00'],
    [3, 'Registrar', 'Student Registered', 'student', '10', 'Chantal BIZIMANA (26RP40011)', '2026-08-20 10:00:00'],
    [2, 'Card Officer', 'Replacement Card Generated', 'card', '11', 'Cedric NKURUNZIZA – Request CREQ-2026-0005', '2026-10-04 09:00:00'],
];
foreach ($logs as [$uid, $uname, $action, $ttype, $tid, $tlabel, $at]) {
    $exists = val($pdo, "SELECT COUNT(*) FROM activity_logs WHERE action=? AND created_at=?", [$action, $at]);
    if ($exists) { echo "  skip log: $action @ $at\n"; continue; }
    q($pdo, "INSERT INTO activity_logs (user_id, user_name, action, target_type, target_id, target_label, created_at) VALUES (?,?,?,?,?,?,?)",
        [$uid, $uname, $action, $ttype, $tid, $tlabel, $at]);
    echo "  log: $action\n";
}

/* ── Print credentials table ── */
echo "\n========================================\n";
echo " DEMO CREDENTIALS\n";
echo "========================================\n";
echo " Admin portal (admin/dashboard.html):\n";
echo "   super-admin     admin@rp.ac.rw        Admin\@123\n";
echo "   card-officer    cards@rp.ac.rw         Card\@123\n";
echo "   registrar       registrar@rp.ac.rw    Reg\@1234\n";
echo "   student-affairs affairs@rp.ac.rw      Aff\@1234\n";
echo "   dept-admin      dept.ict@rp.ac.rw     Dept\@123\n";
echo "\n Student portal (student/dashboard.html):\n";
echo "   25RP10198  Kevin ISHIMWE         Student\@123\n";
echo "   25RP11291  Amina UMUTONIWASE     Student\@123\n";
echo "   24RP20045  Eric NIYONZIMA        Student\@123\n";
echo "   26RP40011  Chantal BIZIMANA      Student\@123\n";
echo "========================================\n";
echo "Seed complete!\n";
