<?php
declare(strict_types=1);

final class CardController
{
    /* GET /cards */
    public static function index(Request $req): never
    {
        Guards::permission('generate-card');
        [$page, $perPage, $offset] = Paginator::params($req);
        $args = []; $cond = '1=1';
        $scope = Auth::deptScope();
        if ($scope !== null) { $cond .= ' AND s.department_id = ?'; $args[] = $scope; }
        if ($d = $req->int('department')) { $cond .= ' AND s.department_id = ?'; $args[] = $d; }
        if ($p = $req->int('programme')) { $cond .= ' AND s.programme_id = ?'; $args[] = $p; }
        if ($y = $req->int('year')) { $cond .= ' AND s.academic_year_id = ?'; $args[] = $y; }
        if ($st = $req->query('status')) { $cond .= ' AND c.status = ?'; $args[] = $st; }
        if ($q = $req->query('search')) {
            $like = '%' . $q . '%';
            $cond .= ' AND (c.card_no LIKE ? OR s.reg_no LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR CONCAT(s.first_name, " ", s.last_name) LIKE ?)';
            array_push($args, $like, $like, $like, $like, $like);
        }
        $total = (int)Db::val("SELECT COUNT(*) FROM student_cards c JOIN students s ON s.id = c.student_id WHERE $cond", $args);
        $rows = Db::all("SELECT c.* FROM student_cards c JOIN students s ON s.id = c.student_id
            WHERE $cond ORDER BY c.generated_at DESC, c.id DESC LIMIT $perPage OFFSET $offset", $args);
        Response::ok(array_map(static fn($c) => CardSerializer::row($c), $rows), 'Cards', Paginator::meta($page, $perPage, $total));
    }

    public static function show(array $params, Request $req): never
    {
        Guards::permission('generate-card');
        $c = Db::one("SELECT * FROM student_cards WHERE id = ?", [(int)$params['id']]);
        if (!$c) Response::notFound('Card not found.');
        Response::ok(CardSerializer::row($c));
    }

    /* POST /cards {studentId, notes?, waivePayment?, waiveReason?} */
    public static function generate(Request $req): never
    {
        Guards::permission('generate-card');
        $b = $req->json();
        Validator::throwIfInvalid($b, ['studentId' => 'required int fk:students,id']);
        $card = CardService::generate(Auth::user(), (int)$b['studentId'], [
            'waivePayment' => !empty($b['waivePayment']),
            'waiveReason' => (string)($b['waiveReason'] ?? ''),
        ]);
        Response::created($card, 'Card generated.');
    }

    /* POST /cards/bulk */
    public static function bulk(Request $req): never
    {
        Guards::permission('generate-card');
        $b = $req->json();
        $ids = array_map('intval', (array)($b['studentIds'] ?? []));
        $filters = $b['filters'] ?? [];
        $waive = !empty($b['waivePayment']);
        $reason = (string)($b['waiveReason'] ?? '');
        $res = CardService::bulk(Auth::user(), $ids, $filters, $waive, $reason);
        Response::created($res, 'Bulk generation finished.');
    }

    /* GET /cards/bulk/eligible */
    public static function eligible(Request $req): never
    {
        Guards::permission('generate-card');
        Response::ok(CardService::eligible(
            $req->int('departmentId'), $req->int('programmeId'), $req->int('academicYearId'), $req->int('levelId')
        ));
    }

    /* GET /cards/batches */
    public static function batches(Request $req): never
    {
        Guards::permission('generate-card');
        $rows = Db::all("SELECT b.*, (SELECT name FROM admin_profiles p WHERE p.user_id = b.generated_by) AS generated_by_name
                         FROM card_batches b ORDER BY b.created_at DESC LIMIT 100");
        Response::ok(array_map(static fn($b) => [
            'id' => (int)$b['id'], 'batchRef' => $b['batch_ref'],
            'generatedBy' => (int)$b['generated_by'], 'generatedByName' => $b['generated_by_name'],
            'totalRequested' => (int)$b['total_requested'], 'totalGenerated' => (int)$b['total_generated'],
            'totalFailed' => (int)$b['total_failed'], 'status' => $b['status'],
            'createdAt' => (new DateTimeImmutable((string)$b['created_at']))->format(DateTimeInterface::ATOM),
        ], $rows));
    }

    /* PATCH /cards/{id}/status */
    public static function status(array $params, Request $req): never
    {
        Guards::permission('manage-cards');
        $b = $req->json();
        Validator::throwIfInvalid($b, ['status' => 'required in:active,deactivated,lost,damaged,expired']);
        $card = CardService::changeStatus((int)$params['id'], (string)$b['status'], $b['notes'] ?? null);
        Response::ok($card, 'Card status updated.');
    }

    /* POST /cards/{id}/replace */
    public static function replace(array $params, Request $req): never
    {
        Guards::permission('generate-card');
        $c = Db::one("SELECT * FROM student_cards WHERE id = ?", [(int)$params['id']]);
        if (!$c) Response::notFound('Card not found.');
        $card = CardService::generate(Auth::user(), (int)$c['student_id'], []);
        Response::created($card, 'Replacement card generated.');
    }

    /* POST /cards/{id}/print-record */
    public static function printRecord(array $params, Request $req): never
    {
        Guards::permission('manage-cards');
        $b = $req->json();
        $type = in_array($b['printType'] ?? 'admin-print', ['admin-print', 'admin-pdf'], true) ? ($b['printType'] ?? 'admin-print') : 'admin-print';
        $id = (int)$params['id'];
        if (!Db::val("SELECT COUNT(*) FROM student_cards WHERE id = ?", [$id])) Response::notFound('Card not found.');
        Db::q("INSERT INTO card_print_records (card_id, printed_by, print_type) VALUES (?,?,?)", [$id, Auth::id(), $type]);
        Db::q("UPDATE student_cards SET printed_at = NOW() WHERE id = ?", [$id]);
        ActivityLogger::log('Card Printed', 'card', (string)$id, 'Card #' . $id);
        Response::ok(['recorded' => true]);
    }

    /* GET /cards/verify?ref=|regNo=|cardNo= (any admin) */
    public static function verify(Request $req): never
    {
        Guards::admin();
        RateLimiter::enforce('verify:' . $req->ip(), 60, 60);
        $res = CardService::verify($req->query('ref'), $req->query('regNo'), $req->query('cardNo'));
        Response::ok($res, $res['valid'] ? 'Card is valid.' : 'Card not valid (' . $res['reason'] . ').');
    }

    /* GET /public/verify?ref= – minimal, rate-limited */
    public static function publicVerify(Request $req): never
    {
        RateLimiter::enforce('pverify:' . $req->ip(), 30, 60);
        $ref = $req->query('ref');
        if ($ref === null || strlen(trim($ref)) > 100) Response::error('Bad request.', 400);
        $res = CardService::verify($ref, null, null);
        Response::json([
            'valid' => $res['valid'],
            'reason' => $res['reason'],
            'name' => $res['student']['fullName'] ?? null,
            'status' => $res['student']['status'] ?? null,
        ], 200);
    }

    /* GET /cards/verify/history (recent QR verifications for the admin scanner page) */
    public static function verifyHistory(Request $req): never
    {
        Guards::admin();
        $rows = Db::all("SELECT * FROM activity_logs WHERE action='QR Verification' ORDER BY created_at DESC LIMIT 20");
        Response::ok(array_map(static fn($r) => [
            'id' => (int)$r['id'],
            'target' => $r['target_label'] ?? '',
            'description' => $r['description'] ?? '',
            'result' => str_contains((string)($r['target_label'] ?? ''), 'VALID') ? 'valid' : 'invalid',
            'time' => (new DateTimeImmutable((string)$r['created_at']))->format(DateTimeInterface::ATOM),
        ], $rows));
    }
}
