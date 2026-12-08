<?php
declare(strict_types=1);

/** All student self-service endpoints. Student identity comes from the session only. */
final class MeController
{
    private static function student(): array
    {
        Guards::student();
        $u = Auth::user();
        $s = StudentSerializer::one((int)$u['student_id']);
        if (!$s) Response::notFound('Student record not found.');
        return $s;
    }

    public static function dashboard(Request $req): never
    {
        $s = self::student();
        $card = Db::one("SELECT * FROM student_cards WHERE student_id = ? AND status <> 'replaced' ORDER BY (status='active') DESC, id DESC LIMIT 1", [(int)$s['id']]);
        $cardData = $card ? CardSerializer::row($card, $s) : null;
        $validPayment = PaymentService::validPayment((int)$s['id'], $card ? 'replacement' : 'new-card');
        Response::ok([
            'student' => $s,
            'card' => $cardData,
            'cardStatus' => $cardData ? $cardData['status'] : 'none',
            'hasValidPayment' => $validPayment !== null,
            'unreadCount' => NotificationService::unreadCount((int)$s['id'], (int)$s['deptId']),
            'pendingCardInfoRequest' => self::pendingCir($s) !== null,
            'openRequestCount' => (int)Db::val("SELECT COUNT(*) FROM card_requests WHERE student_id = ?", [(int)$s['id']]),
        ]);
    }

    public static function profile(Request $req): never
    {
        $s = self::student();
        Response::ok($s);
    }

    public static function card(Request $req): never
    {
        $s = self::student();
        $card = Db::one("SELECT * FROM student_cards WHERE student_id = ? AND status <> 'replaced' ORDER BY (status='active') DESC, id DESC LIMIT 1", [(int)$s['id']]);
        $validPayment = PaymentService::validPayment((int)$s['id'], $card ? 'replacement' : 'new-card');
        Response::ok([
            'card' => $card ? CardSerializer::row($card, $s) : null,
            'student' => $s,
            'hasValidPayment' => $validPayment !== null,
        ]);
    }

    public static function printRecord(Request $req): never
    {
        $s = self::student();
        $card = Db::one("SELECT * FROM student_cards WHERE student_id = ? AND status <> 'replaced' ORDER BY id DESC LIMIT 1", [(int)$s['id']]);
        if (!$card) Response::notFound('No card to record.');
        Db::q("INSERT INTO card_print_records (card_id, printed_by, print_type) VALUES (?, NULL, 'student-download')", [(int)$card['id']]);
        Db::q("UPDATE student_cards SET printed_at = NOW() WHERE id = ?", [(int)$card['id']]);
        Response::ok(['recorded' => true]);
    }

    public static function changePassword(Request $req): never
    {
        Guards::student();
        $b = $req->json();
        Validator::throwIfInvalid($b, ['currentPassword' => 'required', 'newPassword' => 'required password']);
        Auth::changePassword((string)$b['currentPassword'], (string)$b['newPassword']);
        Response::ok(null, 'Password changed.');
    }

    public static function notificationPrefs(Request $req): never
    {
        $s = self::student();
        $u = Db::one("SELECT * FROM users WHERE student_id = ?", [(int)$s['id']]);
        $prefs = Db::one("SELECT * FROM student_notification_prefs WHERE user_id = ?", [(int)$u['id']]);
        if (!$prefs) {
            Db::q("INSERT INTO student_notification_prefs (user_id) VALUES (?)", [(int)$u['id']]);
            $prefs = Db::one("SELECT * FROM student_notification_prefs WHERE user_id = ?", [(int)$u['id']]);
        }
        Response::ok([
            'cardReady' => (int)$prefs['card_ready'] === 1,
            'requestStatus' => (int)$prefs['request_status'] === 1,
            'academicAnnounce' => (int)$prefs['academic_announce'] === 1,
            'cardExpiryReminder' => (int)$prefs['card_expiry_reminder'] === 1,
        ]);
    }

    public static function updateNotificationPrefs(Request $req): never
    {
        $s = self::student();
        $b = $req->json();
        $u = Db::one("SELECT id FROM users WHERE student_id = ?", [(int)$s['id']]);
        $existing = Db::one("SELECT * FROM student_notification_prefs WHERE user_id = ?", [(int)$u['id']]);
        if (!$existing) {
            Db::q("INSERT INTO student_notification_prefs (user_id) VALUES (?)", [(int)$u['id']]);
            $existing = Db::one("SELECT * FROM student_notification_prefs WHERE user_id = ?", [(int)$u['id']]);
        }
        Db::q("UPDATE student_notification_prefs SET card_ready=?, request_status=?, academic_announce=?, card_expiry_reminder=? WHERE user_id=?",
            [
                array_key_exists('cardReady', $b) ? (!empty($b['cardReady']) ? 1 : 0) : (int)$existing['card_ready'],
                array_key_exists('requestStatus', $b) ? (!empty($b['requestStatus']) ? 1 : 0) : (int)$existing['request_status'],
                array_key_exists('academicAnnounce', $b) ? (!empty($b['academicAnnounce']) ? 1 : 0) : (int)$existing['academic_announce'],
                array_key_exists('cardExpiryReminder', $b) ? (!empty($b['cardExpiryReminder']) ? 1 : 0) : (int)$existing['card_expiry_reminder'],
                (int)$u['id'],
            ]);
        Response::ok(null, 'Preferences saved.');
    }

    /* /me/counts */
    public static function counts(Request $req): never
    {
        $s = self::student();
        Response::ok([
            'unreadNotifications' => NotificationService::unreadCount((int)$s['id'], (int)$s['deptId']),
            'openRequests' => (int)Db::val("SELECT COUNT(*) FROM card_requests WHERE student_id = ? AND status IN ('pending','review','approved','processing')", [(int)$s['id']]),
            'pendingCardInfoRequest' => self::pendingCir($s) !== null,
            'pendingUpdateRequest' => (bool)Db::val("SELECT COUNT(*) FROM student_update_requests WHERE student_id = ? AND status='pending'", [(int)$s['id']]),
        ]);
    }

    /* /me/payments */
    public static function payments(Request $req): never
    {
        $s = self::student();
        $rows = Db::all("SELECT * FROM card_payments WHERE student_id = ? ORDER BY paid_at DESC, id DESC", [(int)$s['id']]);
        Response::ok(array_map(static fn($r) => PaymentSerializer::row($r), $rows));
    }

    public static function pay(Request $req): never
    {
        $s = self::student();
        $b = $req->json();
        Validator::throwIfInvalid($b, ['type' => 'required in:new-card,replacement', 'method' => 'required in:mtn-momo,airtel-money,bank-transfer']);
        $p = PaymentService::pay($s, (string)$b['type'], (string)$b['method'], $b['channelRef'] ?? null);
        Response::created($p, 'Payment recorded.');
    }

    /* /me/card-requests */
    public static function cardRequests(Request $req): never
    {
        $s = self::student();
        $rows = Db::all("SELECT * FROM card_requests WHERE student_id = ? ORDER BY submitted_at DESC", [(int)$s['id']]);
        Response::ok(array_map(static fn($r) => RequestSerializer::row($r), $rows));
    }

    public static function cardRequest(array $params, Request $req): never
    {
        $s = self::student();
        $r = Db::one("SELECT * FROM card_requests WHERE id = ?", [(int)$params['id']]);
        if (!$r || (int)$r['student_id'] !== (int)$s['id']) Response::notFound('Request not found.');
        $history = Db::all("SELECT * FROM card_request_status_history WHERE request_id = ? ORDER BY changed_at ASC", [(int)$params['id']]);
        Response::ok([
            'request' => RequestSerializer::row($r),
            'history' => array_map(static fn($h) => [
                'oldStatus' => $h['old_status'], 'newStatus' => $h['new_status'],
                'note' => $h['note'], 'changedAt' => (new DateTimeImmutable((string)$h['changed_at']))->format(DateTimeInterface::ATOM),
            ], $history),
        ]);
    }

    public static function createCardRequest(Request $req): never
    {
        $s = self::student();
        $b = $req->isMultipart() ? $req->form() : $req->json();
        Validator::throwIfInvalid($b, ['type' => 'required in:first-time,lost,damaged,correction,expired', 'reason' => 'required max:500']);
        $typeId = RequestSerializer::typeId((string)$b['type']);
        if (!$typeId) throw new HttpError('Unknown request type.', 422);

        /* payment gate */
        $hasCard = (bool)Db::val("SELECT COUNT(*) FROM student_cards WHERE student_id = ? AND status <> 'replaced'", [(int)$s['id']]);
        if (!PaymentService::validPayment((int)$s['id'], $hasCard ? 'replacement' : 'new-card')) {
            throw new HttpError('Card requests require a valid (unused) payment. Please pay the card fee first.', 422, ['payment' => 'Required.']);
        }
        /* no two open requests of same type */
        if (Db::val("SELECT COUNT(*) FROM card_requests WHERE student_id = ? AND request_type_id = ? AND status NOT IN ('completed','rejected')", [(int)$s['id'], $typeId])) {
            throw new HttpError('You already have an open request of this type.', 409);
        }

        $docPath = null;
        if ($f = $req->file('supportDoc')) $docPath = Uploader::store($f, 'support-docs', 'support-doc');

        $id = Db::tx(function () use ($s, $typeId, $b, $docPath) {
            $ref = NumberGenerator::creqRef();
            Db::q("INSERT INTO card_requests (ref_no, student_id, request_type_id, reason, description, support_doc_url) VALUES (?,?,?,?,?,?)",
                [$ref, (int)$s['id'], $typeId, (string)$b['reason'], $b['description'] ?? null, $docPath]);
            $id = (int)Db::pdo()->lastInsertId();
            Db::q("INSERT INTO card_request_status_history (request_id, old_status, new_status, changed_by, note) VALUES (?,NULL,'pending',NULL,'Submitted by student')", [$id]);
            ActivityLogger::log('Card Request Submitted', 'request', (string)$id, $ref . ' – ' . $s['fullName'] . ' (' . $s['regNo'] . ')');
            OutboxService::notifyStudent(
                $s,
                'Card request received – ' . $ref,
                ['We have received your student ID card request.', 'Reference: ' . $ref, 'You will be notified when it is reviewed and processed.'],
                'RP-HUYE: Card request ' . $ref . ' received and pending review.',
                (string)$id
            );
            return $id;
        });
        $row = Db::one("SELECT * FROM card_requests WHERE id = ?", [$id]) ?? [];
        Response::created(RequestSerializer::row($row), 'Request submitted.');
    }

    /* /me/update-requests */
    public static function updateRequests(Request $req): never
    {
        $s = self::student();
        $rows = Db::all("SELECT * FROM student_update_requests WHERE student_id = ? ORDER BY submitted_at DESC", [(int)$s['id']]);
        $out = array_map(static fn($r) => UpdateSerializer::row($r), $rows);
        foreach ($out as &$u) { $u['pending'] = $u['status'] === 'pending'; }
        Response::ok($out);
    }

    public static function createUpdateRequest(Request $req): never
    {
        $s = self::student();
        $b = $req->isMultipart() ? $req->form() : $req->json();
        $changes = json_decode((string)($b['changes'] ?? '{}'), true) ?: [];
        $reason = trim((string)($b['reason'] ?? ''));
        if ($reason === '') throw new HttpError('Reason is required.', 422, ['reason' => 'Required.']);

        $photoPath = null;
        if ($f = $req->file('photo')) $photoPath = Uploader::store($f, 'students', 'photo');

        $u = UpdateRequestService::create($s, $changes, $photoPath, $reason);
        Response::created($u, 'Update request submitted.');
    }

    /* /me/card-info-requests */
    public static function cirList(Request $req): never
    {
        $s = self::student();
        $rows = Db::all("SELECT * FROM card_info_requests WHERE student_id = ? ORDER BY sent_at DESC", [(int)$s['id']]);
        Response::ok(array_map(static fn($r) => CirSerializer::row($r), $rows));
    }

    public static function cirRespond(array $params, Request $req): never
    {
        $s = self::student();
        $cir = Db::one("SELECT * FROM card_info_requests WHERE id = ?", [(int)$params['id']]);
        if (!$cir || (int)$cir['student_id'] !== (int)$s['id']) Response::notFound('Info request not found.');
        if ($cir['status'] !== 'pending') throw new HttpError('This info request is not awaiting your response.', 409);

        $b = $req->isMultipart() ? $req->form() : $req->json();
        $fields = json_decode((string)($b['fields'] ?? '{}'), true) ?: [];
        $note = trim((string)($b['note'] ?? ''));
        $allowed = array_filter(array_map('trim', explode(',', (string)($cir['required_fields'] ?? ''))));

        $hasChange = false;
        foreach ($fields as $k => $v) {
            if (!in_array($k, $allowed, true) && $k !== 'photo') continue;
            if (trim((string)$v) !== (string)($s[$k] ?? '')) $hasChange = true;
        }

        $photoPath = null;
        if ($f = $req->file('photo')) {
            if (!in_array('photo', $allowed, true)) throw new HttpError('No photo was requested.', 422);
            $photoPath = Uploader::store($f, 'students', 'photo');
            $hasChange = true;
        }
        if (!$hasChange && $note === '') {
            /* allowed: student confirms current info is correct */
        }

        $surId = Db::tx(function () use ($s, $cir, $fields, $note, $photoPath, $allowed, $hasChange) {
            /* store response fields */
            foreach ($fields as $k => $v) {
                if (!in_array($k, $allowed, true)) continue;
                Db::q("INSERT INTO card_info_response_fields (cir_id, field_name, field_value) VALUES (?,?,?)", [(int)$cir['id'], $k, (string)$v]);
            }

            $ref = NumberGenerator::sirRef();
            $changes = [];
            foreach ($fields as $k => $v) {
                if (in_array($k, array_keys(UpdateRequestService::EDITABLE), true)) $changes[$k] = trim((string)$v);
            }
            /* build the linked update request so the admin approval path handles it */
            Db::q("INSERT INTO student_update_requests (ref_no, student_id, reason, status, submitted_at) VALUES (?,?,?,'pending', NOW())",
                [$ref, (int)$s['id'], 'Response to card info request ' . $cir['ref_no'] . ($note ? ' – ' . $note : '')]);
            $surId = (int)Db::pdo()->lastInsertId();
            foreach ($changes as $field => $newVal) {
                if (trim((string)$newVal) === (string)($s[$field] ?? '')) continue;
                $col = UpdateRequestService::EDITABLE[$field];
                Db::q("INSERT INTO student_update_field_changes (request_id, field_name, old_value, new_value) VALUES (?,?,?,?)",
                    [$surId, $field, (string)($s[$field] ?? ''), $newVal]);
            }
            if ($photoPath) Db::q("INSERT INTO student_update_photos (request_id, photo_url) VALUES (?,?)", [$surId, $photoPath]);

            Db::q("UPDATE card_info_requests SET status='submitted', responded_at=NOW(), student_note=?, linked_sur_id=? WHERE id=?",
                [$note, $surId, (int)$cir['id']]);

            ActivityLogger::log('Card Info Response Submitted', 'cir', (string)$cir['id'], $cir['ref_no'] . ' – ' . $s['fullName']);
            OutboxService::notifyStudent(
                $s,
                'Submission Received – ' . $cir['ref_no'],
                ['Thank you! Your information has been submitted and is pending review by the administration.', 'Reference: ' . $cir['ref_no']],
                'RP-HUYE: Info submission received (' . $cir['ref_no'] . ').',
                (string)$cir['id']
            );
            OutboxService::adminAlert('Student responded: ' . $cir['ref_no'],
                [$s['fullName'] . ' (' . $s['regNo'] . ') has submitted their info for review. Please approve and generate the card.'],
                'cir:' . $cir['id']);
            return $surId;
        });

        $row = Db::one("SELECT * FROM card_info_requests WHERE id = ?", [(int)$cir['id']]) ?? [];
        Response::ok(CirSerializer::row($row), 'Response submitted.');
    }

    /* /me/notifications */
    public static function notifications(Request $req): never
    {
        $s = self::student();
        $filter = $req->query('filter', 'all') ?? 'all';
        [$page, $perPage] = Paginator::params($req);
        $res = NotificationService::forStudent((int)$s['id'], (int)$s['deptId'], $filter, $page, $perPage);
        Response::ok(array_map([NotificationSerializer::class, 'row'], $res['rows']), 'Notifications', Paginator::meta($page, $perPage, $res['total']));
    }

    public static function unreadCount(Request $req): never
    {
        $s = self::student();
        Response::ok(['count' => NotificationService::unreadCount((int)$s['id'], (int)$s['deptId'])]);
    }

    public static function markRead(array $params, Request $req): never
    {
        $s = self::student();
        $n = Db::one("SELECT * FROM notifications WHERE id = ?", [(int)$params['id']]);
        if (!$n) Response::notFound('Notification not found.');
        NotificationService::markRead((int)$params['id'], (int)$s['id']);
        Response::ok(null, 'Marked as read.');
    }

    public static function markAllRead(Request $req): never
    {
        $s = self::student();
        $n = NotificationService::markAllRead((int)$s['id'], (int)$s['deptId']);
        Response::ok(['marked' => $n], 'All notifications marked as read.');
    }

    /* /me/messages (outbox) */
    public static function messages(Request $req): never
    {
        $s = self::student();
        $rows = Db::all("SELECT * FROM message_outbox WHERE student_id = ? ORDER BY created_at DESC", [(int)$s['id']]);
        Response::ok(array_map([OutboxSerializer::class, 'row'], $rows));
    }

    /* /me/support */
    public static function support(Request $req): never
    {
        $s = self::student();
        $rows = Db::all("SELECT * FROM support_requests WHERE student_id = ? ORDER BY created_at DESC", [(int)$s['id']]);
        Response::ok(array_map(static fn($r) => SupportSerializer::row($r), $rows));
    }

    public static function createSupport(Request $req): never
    {
        $s = self::student();
        $b = $req->json();
<<<<<<< HEAD
        $allowedSubjects = ['Card Problem', 'Incorrect Student Information', 'Lost Card', 'Portal Access Issue', 'Other Inquiry'];
        if (empty($b['subject']) || !in_array($b['subject'], $allowedSubjects, true)) {
            throw new HttpError('Invalid subject.', 422, ['subject' => 'Allowed: ' . implode(', ', $allowedSubjects)]);
        }
        if (empty($b['message']) || mb_strlen(trim((string)$b['message'])) > 2000) {
            throw new HttpError('Message is required (max 2000 chars).', 422, ['message' => 'Required.']);
        }
=======
        Validator::throwIfInvalid($b, [
            'subject' => 'required in:Card Problem,Incorrect Student Information,Lost Card,Portal Access Issue,Other Inquiry',
            'message' => 'required max:2000',
        ]);
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
        Db::q("INSERT INTO support_requests (student_id, subject, message) VALUES (?,?,?)", [(int)$s['id'], $b['subject'], $b['message']]);
        $id = (int)Db::pdo()->lastInsertId();
        OutboxService::adminAlert('New support ticket #' . $id, [$s['fullName'] . ' (' . $s['regNo'] . '): ' . $b['subject'], mb_substr((string)$b['message'], 0, 400)], 'support:' . $id);
        Response::created(SupportSerializer::row(Db::one("SELECT * FROM support_requests WHERE id = ?", [$id]) ?? []), 'Support request submitted.');
    }

    public static function supportMessage(array $params, Request $req): never
    {
        $s = self::student();
        $r = Db::one("SELECT * FROM support_requests WHERE id = ?", [(int)$params['id']]);
        if (!$r || (int)$r['student_id'] !== (int)$s['id']) Response::notFound('Ticket not found.');
        $b = $req->json();
        Validator::throwIfInvalid($b, ['message' => 'required max:2000']);
        $u = Db::one("SELECT id FROM users WHERE student_id = ?", [(int)$s['id']]);
        Db::q("INSERT INTO support_messages (request_id, sender_id, message) VALUES (?,?,?)", [(int)$params['id'], (int)$u['id'], $b['message']]);
        Response::created(SupportSerializer::row(Db::one("SELECT * FROM support_requests WHERE id = ?", [(int)$params['id']]) ?? []), 'Message sent.');
    }

    private static function pendingCir(array $s): ?array
    {
        return Db::one("SELECT * FROM card_info_requests WHERE student_id = ? AND status = 'pending'", [(int)$s['id']]);
    }
}
