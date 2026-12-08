<?php
declare(strict_types=1);

/** Card requests (admin side), update requests (admin), card info requests (admin). */
final class RequestController
{
    /* GET /card-requests */
    public static function index(Request $req): never
    {
        Guards::permission('view-requests');
        [$page, $perPage, $offset] = Paginator::params($req);
        $args = []; $cond = '1=1';
        $scope = Auth::deptScope();
        if ($scope !== null) { $cond .= ' AND s.department_id = ?'; $args[] = $scope; }
        if ($t = $req->query('type')) { $cond .= ' AND t.code = ?'; $args[] = $t; }
        if ($st = $req->query('status')) { $cond .= ' AND r.status = ?'; $args[] = $st; }
        if ($d = $req->int('department')) { $cond .= ' AND s.department_id = ?'; $args[] = $d; }
        if ($q = $req->query('search')) {
            $like = '%' . $q . '%';
            $cond .= ' AND (r.ref_no LIKE ? OR s.reg_no LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR r.reason LIKE ?)';
            array_push($args, $like, $like, $like, $like, $like);
        }
        $total = (int)Db::val("SELECT COUNT(*) FROM card_requests r JOIN students s ON s.id=r.student_id JOIN card_request_types t ON t.id=r.request_type_id WHERE $cond", $args);
        $rows = Db::all("SELECT r.* FROM card_requests r JOIN students s ON s.id=r.student_id JOIN card_request_types t ON t.id=r.request_type_id
            WHERE $cond ORDER BY r.submitted_at DESC LIMIT $perPage OFFSET $offset", $args);
        Response::ok(array_map(static fn($r) => RequestSerializer::row($r), $rows), 'Card requests', Paginator::meta($page, $perPage, $total));
    }

    public static function show(array $params, Request $req): never
    {
        Guards::permission('view-requests');
        $r = Db::one("SELECT * FROM card_requests WHERE id = ?", [(int)$params['id']]);
        if (!$r) Response::notFound('Request not found.');
        $scope = Auth::deptScope();
        $s = StudentSerializer::one((int)$r['student_id']);
        if ($scope !== null && $s['deptId'] !== $scope) Response::forbidden('Outside your department scope.');
        $history = Db::all("SELECT * FROM card_request_status_history WHERE request_id = ? ORDER BY changed_at ASC", [(int)$params['id']]);
        Response::ok([
            'request' => RequestSerializer::row($r),
            'student' => $s,
            'history' => array_map(static fn($h) => [
                'oldStatus' => $h['old_status'], 'newStatus' => $h['new_status'], 'note' => $h['note'],
                'changedAt' => (new DateTimeImmutable((string)$h['changed_at']))->format(DateTimeInterface::ATOM),
            ], $history),
        ]);
    }

    /* PATCH /card-requests/{id}/status */
    public static function changeStatus(array $params, Request $req): never
    {
        Guards::permission('process-requests');
        $id = (int)$params['id'];
        $b = $req->json();
        Validator::throwIfInvalid($b, ['status' => 'required in:pending,review,approved,rejected,processing,completed']);
        $new = (string)$b['status'];
        $response = trim((string)($b['adminResponse'] ?? ''));

        $r = Db::one("SELECT * FROM card_requests WHERE id = ? FOR UPDATE", [$id]);
        if (!$r) Response::notFound('Request not found.');
        $old = (string)$r['status'];

        $allowed = [
            'pending' => ['review', 'approved', 'rejected'],
            'review' => ['approved', 'rejected', 'processing'],
            'approved' => ['processing', 'completed'],
            'processing' => ['completed'],
            'completed' => [],
            'rejected' => [],
        ];
        if ($old === $new || !in_array($new, $allowed[$old] ?? [], true)) {
            throw new HttpError("Transition {$old} → {$new} is not allowed.", 422, ['status' => 'Invalid transition.']);
        }
        if (in_array($new, ['rejected', 'approved'], true) && $response === '' && $new === 'rejected') {
            throw new HttpError('A rejection reason (admin response) is required.', 422, ['adminResponse' => 'Required for rejection.']);
        }

        Db::tx(function () use ($id, $old, $new, $response, $r) {
            Db::q("UPDATE card_requests SET status=?, reviewed_by=?, reviewed_at=NOW(), admin_response=? WHERE id=?",
                [$new, Auth::id(), $response, $id]);
            Db::q("INSERT INTO card_request_status_history (request_id, old_status, new_status, changed_by, note) VALUES (?,?,?,?,?)",
                [$id, $old, $new, Auth::id(), $response ?: null]);
<<<<<<< HEAD
        });

        /* Notifications & logging outside the transaction to avoid nesting */
        $s = StudentSerializer::one((int)$r['student_id']) ?? [];
        try {
=======

            $s = StudentSerializer::one((int)$r['student_id']) ?? [];
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
            NotificationService::send(
                Auth::user(),
                'Card Request ' . ucfirst($new),
                'Your card request (' . $r['ref_no'] . ') status is now ' . $new . '. ' . ($response ?: ''),
                'request-update', 'student', (int)$r['student_id']
            );
<<<<<<< HEAD
        } catch (Throwable) { /* notification failure must not break the status update */ }
        OutboxService::notifyStudent(
            $s,
            'Card request ' . $new . ' – ' . $r['ref_no'],
            ['Your card request (' . $r['ref_no'] . ') is now ' . $new . '.', $response ?: 'It will be processed shortly.'],
            'RP-HUYE: Card request ' . $r['ref_no'] . ' ' . $new . '.',
            (string)$id
        );
        ActivityLogger::log('Card Request ' . ucfirst($new), 'card_request', (string)$id, $r['ref_no'] . ' – ' . ($s['fullName'] ?? ''), $response ?: null);
=======
            OutboxService::notifyStudent(
                $s,
                'Card request ' . $new . ' – ' . $r['ref_no'],
                ['Your card request (' . $r['ref_no'] . ') is now ' . $new . '.', $response ?: 'It will be processed shortly.'],
                'RP-HUYE: Card request ' . $r['ref_no'] . ' ' . $new . '.',
                (string)$id
            );
            ActivityLogger::log('Card Request ' . ucfirst($new), 'card_request', (string)$id, $r['ref_no'] . ' – ' . ($s['fullName'] ?? ''), $response ?: null);
        });
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95

        $row = Db::one("SELECT * FROM card_requests WHERE id = ?", [$id]) ?? [];
        Response::ok(RequestSerializer::row($row), 'Request status updated.');
    }

    /* ── Student update requests (admin) ── */
    public static function updates(Request $req): never
    {
        Guards::permission('approve-updates');
        [$page, $perPage, $offset] = Paginator::params($req);
        $args = []; $cond = '1=1';
        $scope = Auth::deptScope();
        if ($scope !== null) { $cond .= ' AND s.department_id = ?'; $args[] = $scope; }
        if ($st = $req->query('status')) { $cond .= ' AND u.status = ?'; $args[] = $st; }
        if ($q = $req->query('search')) {
            $like = '%' . $q . '%';
            $cond .= ' AND (u.ref_no LIKE ? OR s.reg_no LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ?)';
            array_push($args, $like, $like, $like, $like);
        }
        $total = (int)Db::val("SELECT COUNT(*) FROM student_update_requests u JOIN students s ON s.id=u.student_id WHERE $cond", $args);
        $rows = Db::all("SELECT u.* FROM student_update_requests u JOIN students s ON s.id=u.student_id
            WHERE $cond ORDER BY u.submitted_at DESC LIMIT $perPage OFFSET $offset", $args);
        $out = array_map(static fn($r) => UpdateSerializer::row($r), $rows);
        Response::ok($out, 'Update requests', Paginator::meta($page, $perPage, $total));
    }

    public static function updateShow(array $params, Request $req): never
    {
        Guards::permission('approve-updates');
        $r = Db::one("SELECT * FROM student_update_requests WHERE id = ?", [(int)$params['id']]);
        if (!$r) Response::notFound('Update request not found.');
        $u = UpdateSerializer::row($r);
        $u['student'] = StudentSerializer::one((int)$r['student_id']);
        Response::ok($u);
    }

    public static function updateReview(array $params, Request $req): never
    {
        Guards::permission('approve-updates');
        $b = $req->json();
        Validator::throwIfInvalid($b, ['decision' => 'required in:approved,rejected']);
        $u = UpdateRequestService::review(Auth::user(), (int)$params['id'], (string)$b['decision'], (string)($b['adminResponse'] ?? ''));
        Response::ok($u, 'Update request ' . $b['decision'] . '.');
    }

    /* ── Card info requests (admin) ── */
    public static function cirIndex(Request $req): never
    {
        Guards::permission('send-info-request');
        [$page, $perPage, $offset] = Paginator::params($req);
        $args = []; $cond = '1=1';
        if ($st = $req->query('status')) { $cond .= ' AND c.status = ?'; $args[] = $st; }
        if ($q = $req->query('search')) {
            $like = '%' . $q . '%';
            $cond .= ' AND (c.ref_no LIKE ? OR s.reg_no LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ?)';
            array_push($args, $like, $like, $like, $like);
        }
        $total = (int)Db::val("SELECT COUNT(*) FROM card_info_requests c JOIN students s ON s.id=c.student_id WHERE $cond", $args);
        $rows = Db::all("SELECT c.* FROM card_info_requests c JOIN students s ON s.id=c.student_id
            WHERE $cond ORDER BY c.sent_at DESC LIMIT $perPage OFFSET $offset", $args);
        Response::ok(array_map(static fn($r) => CirSerializer::row($r), $rows), 'Card info requests', Paginator::meta($page, $perPage, $total));
    }

    public static function cirStore(Request $req): never
    {
        Guards::permission('send-info-request');
        $b = $req->json();
        Validator::throwIfInvalid($b, [
            'studentId' => 'required int fk:students,id',
            'requestType' => 'required in:new-card,replacement',
            'message' => 'required max:2000',
        ]);
        $fields = (array)($b['requiredFields'] ?? []);
        $valid = ['firstName', 'middleName', 'lastName', 'dob', 'phone', 'email', 'address', 'emergencyName', 'emergencyPhone', 'photo'];
        $fields = array_values(array_intersect($fields, $valid));
        if (!$fields) throw new HttpError('Select at least one required field.', 422, ['requiredFields' => 'At least one.']);

        $s = StudentSerializer::one((int)$b['studentId']);
        if (!$s) Response::notFound('Student not found.');
        $scope = Auth::deptScope();
        if ($scope !== null && $s['deptId'] !== $scope) Response::forbidden('Outside your department scope.');
        if (Db::val("SELECT COUNT(*) FROM card_info_requests WHERE student_id = ? AND status IN ('pending','submitted')", [(int)$b['studentId']])) {
            throw new HttpError('This student already has an open info request.', 409);
        }

        $id = Db::tx(function () use ($b, $fields, $s) {
            $ref = NumberGenerator::cirRef();
            Db::q("INSERT INTO card_info_requests (ref_no, student_id, sent_by, request_type, message_to_student, required_fields, sent_at)
                   VALUES (?,?,?,?,?,?, NOW())",
                [$ref, (int)$b['studentId'], Auth::id(), $b['requestType'], $b['message'], implode(',', $fields)]);
            $id = (int)Db::pdo()->lastInsertId();

            NotificationService::send(
                Auth::user(),
                'Card Info Request: ' . $ref,
                'The administration asks you to confirm/update your information before your card is generated. Please open Info Requests in your portal.',
                'info-request', 'student', (int)$b['studentId']
            );
            OutboxService::notifyStudent(
                $s,
                'Card info confirmation requested – ' . $ref,
                ['The administration needs you to confirm your information before your card is generated.',
                 'Reference: ' . $ref, 'Please open Info Requests in your portal to respond.'],
                'RP-HUYE: Info confirmation requested (' . $ref . ').',
                (string)$id
            );
            ActivityLogger::log('Card Info Request Sent', 'cir', (string)$id, $ref . ' – ' . $s['fullName'] . ' (' . $s['regNo'] . ')');
            return $id;
        });
        $row = Db::one("SELECT * FROM card_info_requests WHERE id = ?", [$id]) ?? [];
        Response::created(CirSerializer::row($row), 'Info request sent.');
    }

    public static function cirShow(array $params, Request $req): never
    {
        Guards::permission('send-info-request');
        $r = Db::one("SELECT * FROM card_info_requests WHERE id = ?", [(int)$params['id']]);
        if (!$r) Response::notFound('Info request not found.');
        $cir = CirSerializer::row($r);
        $cir['student'] = StudentSerializer::one((int)$r['student_id']);
        if ($r['linked_sur_id']) $cir['linkedUpdateRequest'] = UpdateSerializer::row(Db::one("SELECT * FROM student_update_requests WHERE id = ?", [(int)$r['linked_sur_id']]) ?? []);
        Response::ok($cir);
    }

    /* PATCH /card-info-requests/{id}: approve/reject the student's submission */
    public static function cirReview(array $params, Request $req): never
    {
        Guards::permission('send-info-request');
        $id = (int)$params['id'];
        $cir = Db::one("SELECT * FROM card_info_requests WHERE id = ?", [$id]);
        if (!$cir) Response::notFound('Info request not found.');
        if ($cir['status'] !== 'submitted') throw new HttpError('Only submitted requests can be reviewed.', 409);
        $b = $req->json();
        $decision = in_array($b['decision'] ?? '', ['approved', 'rejected'], true) ? (string)$b['decision'] : null;
        if (!$decision) throw new HttpError('decision must be approved or rejected.', 422);

        if ($decision === 'approved' && $cir['linked_sur_id']) {
            /* the linked update request goes through the normal approval */
            UpdateRequestService::review(Auth::user(), (int)$cir['linked_sur_id'], 'approved', (string)($b['adminResponse'] ?? 'Approved via card info request.'));
        }
        Db::q("UPDATE card_info_requests SET status=?, reviewed_by=?, reviewed_at=NOW(), admin_note=? WHERE id=?",
            [$decision, Auth::id(), (string)($b['adminResponse'] ?? ''), $id]);

        $s = StudentSerializer::one((int)$cir['student_id']) ?? [];
        NotificationService::send(Auth::user(), 'Card Info ' . ucfirst($decision), 'Your information submission (' . $cir['ref_no'] . ') was ' . $decision . '.', 'info-request', 'student', (int)$cir['student_id']);
        ActivityLogger::log('Card Info ' . ucfirst($decision), 'cir', (string)$id, $cir['ref_no'] . ' – ' . ($s['fullName'] ?? ''));
        Response::ok(CirSerializer::row(Db::one("SELECT * FROM card_info_requests WHERE id = ?", [$id]) ?? []), 'Info request ' . $decision . '.');
    }
}
