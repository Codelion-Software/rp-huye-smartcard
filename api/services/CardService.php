<?php
declare(strict_types=1);

/**
 * Card generation, replacement, lifecycle, verification.
 * One active card per student; payment consumed at most once.
 */
final class CardService
{
    /**
     * Generate a card (first or replacement). All in one transaction.
     *
     * $opts: ['waivePayment' => bool, 'waiveReason' => string, 'batchId' => ?int]
     * @return array serialized new card
     */
    public static function generate(array $actor, int $studentId, array $opts = []): array
    {
        $waive = !empty($opts['waivePayment']);
        $waiveReason = trim((string)($opts['waiveReason'] ?? ''));
        $batchId = $opts['batchId'] ?? null;

        if ($waive && !in_array(Auth::role(), ['super-admin', 'card-officer'], true)) {
            throw new HttpError('Only a Super Admin or Card Officer may waive the payment requirement.', 403);
        }
        if ($waive && $waiveReason === '') {
            throw new HttpError('A written reason is required when waiving payment.', 422, ['waiveReason' => 'Required when waiving payment.']);
        }

        /* Dept admin scope */
        $scope = Auth::deptScope();
        if ($scope !== null) {
            $stu = Db::one("SELECT department_id FROM students WHERE id = ?", [$studentId]);
            if (!$stu || (int)$stu['department_id'] !== $scope) {
                throw new HttpError('Student is outside your department scope.', 403);
            }
        }

        $validity = (int)(Db::val("SELECT setting_val FROM system_settings WHERE setting_key = 'card_validity_months'") ?? 12 ?: 12);

<<<<<<< HEAD
        $txResult = Db::tx(function () use ($actor, $studentId, $waive, $waiveReason, $batchId, $scope, $validity) {
=======
        return Db::tx(function () use ($actor, $studentId, $waive, $waiveReason, $batchId, $scope, $validity) {
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
            /* lock the student row */
            $s = Db::one("SELECT * FROM students WHERE id = ? FOR UPDATE", [$studentId]);
            if (!$s) throw new HttpError('Student not found.', 404);
            if ($s['status'] !== 'Active') {
                throw new HttpError('Student is not Active (status: ' . $s['status'] . ').', 422);
            }
            if ($scope !== null && (int)$s['department_id'] !== $scope) {
                throw new HttpError('Student is outside your department scope.', 403);
            }

            /* existing active card? */
            $existing = Db::one("SELECT * FROM student_cards WHERE student_id = ? AND status = 'active' FOR UPDATE", [$studentId]);
            $isReplacement = $existing !== null;
            if ($isReplacement && $batchId === null) {
                /* direct replacement: allowed (old card marked replaced below) */
            }

            /* payment gate (D13 + override) */
            $feeCode = $isReplacement ? 'replacement' : 'new-card';
            $payment = PaymentService::validPayment($studentId, $feeCode, true);
            if (!$payment) {
                if (!$waive) {
                    throw new HttpError('No valid payment for this student. The ' . str_replace('-', ' ', $feeCode) . ' fee must be paid first.', 422);
                }
            }

            /* number + refs */
            $cardNo = NumberGenerator::cardNo();
            $verifyRef = NumberGenerator::verifyRef((string)$s['reg_no']);
            $issue = date('Y-m-d');
            $expiry = (new DateTimeImmutable($issue))->add(new DateInterval('P' . $validity . 'M'))->format('Y-m-d');

<<<<<<< HEAD
            /* Mark old card replaced */
            if ($isReplacement) {
=======
            /* mark old card replaced (old points to new) */
            if ($isReplacement) {
                $newIdPlaceholder = null; /* filled after insert */
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
                Db::q("UPDATE student_cards SET status = 'replaced', updated_at = NOW() WHERE id = ?", [(int)$existing['id']]);
            }

            Db::q(
                "INSERT INTO student_cards (card_no, student_id, verify_ref, issue_date, expiry_date, status, generated_by, generated_at, batch_id, notes)
                 VALUES (?,?,?,?,?, 'active', ?, NOW(), ?, ?)",
                [$cardNo, $studentId, $verifyRef, $issue, $expiry, (int)$actor['id'], $batchId, $waive ? ('Payment waived: ' . $waiveReason) : null]
            );
            $cardId = (int)Db::pdo()->lastInsertId();

            if ($isReplacement) {
                Db::q("UPDATE student_cards SET replaced_by_id = ? WHERE id = ?", [$cardId, (int)$existing['id']]);
            }

            /* consume payment */
            if ($payment) {
                Db::q("UPDATE card_payments SET used_for_card_id = ?, consumed_at = NOW() WHERE id = ?", [$cardId, (int)$payment['id']]);
            }

            /* sync student card_status */
            Db::q("UPDATE students SET card_status = 'active' WHERE id = ?", [$studentId]);

            /* linked requests → completed */
            Db::q("UPDATE card_requests SET status = 'completed', reviewed_by = COALESCE(reviewed_by, ?), reviewed_at = COALESCE(reviewed_at, NOW())
                   WHERE student_id = ? AND status IN ('approved','processing')", [(int)$actor['id'], $studentId]);
            /* linked CIRs → card-generated */
            Db::q("UPDATE card_info_requests SET status = 'card-generated' WHERE student_id = ? AND status = 'approved'", [$studentId]);

<<<<<<< HEAD
            return ['cardId' => $cardId, 'cardNo' => $cardNo, 'studentId' => $studentId, 'isReplacement' => $isReplacement, 'waive' => $waive, 'waiveReason' => $waiveReason, 'payment' => $payment];
        });

        /* Notifications & logging outside the transaction to avoid nesting */
        ['cardId' => $cardId, 'cardNo' => $cardNo, 'studentId' => $studentId, 'isReplacement' => $isReplacement, 'waive' => $waive, 'waiveReason' => $waiveReason, 'payment' => $payment] = $txResult;
        $student = StudentSerializer::one($studentId) ?? [];
        try {
=======
            /* notification + outbox */
            $student = StudentSerializer::one($studentId) ?? [];
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
            NotificationService::send(
                $actor,
                'Card Ready for Collection',
                'Your student ID card (' . $cardNo . ') has been generated. You can download it from the portal or collect it at the Student Affairs office.',
<<<<<<< HEAD
                'card-ready', 'student', $studentId
            );
        } catch (Throwable) {}
        OutboxService::notifyStudent(
            $student,
            'Your student ID card is ready – ' . $cardNo,
            ['Your student ID card has been generated.', 'Card number: ' . $cardNo, 'You can now download it from the portal or collect the printed copy at the Student Affairs office.'],
            'RP-HUYE: Your ID card ' . $cardNo . ' is ready. Collect at Student Affairs office.',
            (string)$cardId
        );
        ActivityLogger::log(
            $isReplacement ? 'Replacement Card Generated' : 'Student Card Generated',
            'card',
            (string)$cardId,
            ($student['fullName'] ?? '') . ' – Card ' . $cardNo,
            $waive ? ('Payment waived: ' . $waiveReason) : ('Payment ' . ($payment['ref_no'] ?? 'n/a'))
        );

        $row = Db::one("SELECT * FROM student_cards WHERE id = ?", [$cardId]) ?? [];
        return CardSerializer::row($row);
=======
                'card-ready',
                'student',
                $studentId
            );
            OutboxService::notifyStudent(
                $student,
                'Your student ID card is ready – ' . $cardNo,
                ['Your student ID card has been generated.', 'Card number: ' . $cardNo, 'You can now download it from the portal or collect the printed copy at the Student Affairs office.'],
                'RP-HUYE: Your ID card ' . $cardNo . ' is ready. Collect at Student Affairs office.',
                (string)$cardId
            );
            ActivityLogger::log(
                $isReplacement ? 'Replacement Card Generated' : 'Student Card Generated',
                'card',
                (string)$cardId,
                ($student['fullName'] ?? '') . ' – Card ' . $cardNo,
                $waive ? ('Payment waived: ' . $waiveReason) : ('Payment ' . ($payment['ref_no'] ?? 'n/a'))
            );

            $row = Db::one("SELECT * FROM student_cards WHERE id = ?", [$cardId]) ?? [];
            return CardSerializer::row($row);
        });
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
    }

    /** Status lifecycle: active⇄deactivated, active→lost|damaged|expired. replaced is terminal. */
    public static function changeStatus(int $cardId, string $newStatus, ?string $notes): array
    {
        $allowed = [
            'active' => ['deactivated'],
            'deactivated' => ['active'],
            'lost' => [],
            'damaged' => [],
            'expired' => [],
            'replaced' => [],
        ];
        return Db::tx(function () use ($cardId, $newStatus, $notes, $allowed) {
            $c = Db::one("SELECT * FROM student_cards WHERE id = ? FOR UPDATE", [$cardId]);
            if (!$c) Response::notFound('Card not found.');
            $old = (string)$c['status'];
            if ($old === $newStatus) throw new HttpError('Card already has this status.', 409);
            if ($newStatus === 'replaced') throw new HttpError('replaced is set only by generating a replacement.', 422);
            if (!in_array($newStatus, ['active', 'deactivated', 'lost', 'damaged', 'expired'], true)) {
                throw new HttpError('Invalid card status.', 422);
            }
            if (!in_array($newStatus, $allowed[$old] ?? [], true) && !($old === 'active' && in_array($newStatus, ['deactivated', 'lost', 'damaged', 'expired'], true))) {
                throw new HttpError("Transition {$old} → {$newStatus} is not allowed.", 422);
            }

            /* lost/damaged implies deactivated semantics for validity; we keep status as chosen */
            Db::q("UPDATE student_cards SET status = ?, notes = COALESCE(?, notes) WHERE id = ?", [$newStatus, $notes, $cardId]);

            /* sync student.card_status */
            $cs = match ($newStatus) {
                'active' => 'active',
                'deactivated' => 'deactivated',
                'lost' => 'lost',
                'damaged' => 'damaged',
                'expired' => 'expired',
            };
            Db::q("UPDATE students SET card_status = ? WHERE id = ?", [$cs, (int)$c['student_id']]);

            $student = StudentSerializer::one((int)$c['student_id']) ?? [];
            ActivityLogger::log(
                'Card ' . ucfirst($newStatus),
                'card',
                (string)$cardId,
                'Card ' . $c['card_no'] . ' – ' . ($student['fullName'] ?? ''),
                $notes
            );
            $row = Db::one("SELECT * FROM student_cards WHERE id = ?", [$cardId]) ?? [];
            return CardSerializer::row($row);
        });
    }

    /** Verification. valid only if active, not expired, student Active. */
    public static function verify(?string $ref, ?string $regNo, ?string $cardNo): array
    {
        $card = null;
        if ($ref !== null && $ref !== '') {
            $ref = trim($ref);
            if (strlen($ref) > 100) throw new HttpError('Reference too long.', 400);
            $card = Db::one("SELECT * FROM student_cards WHERE verify_ref = ?", [$ref]);
        } elseif ($regNo !== null && $regNo !== '') {
            $regNo = strtoupper(trim($regNo));
            if (strlen($regNo) > 20) throw new HttpError('Registration number too long.', 400);
            $card = Db::one(
                "SELECT c.* FROM student_cards c
                 JOIN students s ON s.id = c.student_id
                 WHERE s.reg_no = ? AND c.status <> 'replaced'
                 ORDER BY (c.status = 'active') DESC, c.id DESC LIMIT 1",
                [$regNo]
            );
        } elseif ($cardNo !== null && $cardNo !== '') {
            $cardNo = trim($cardNo);
            if (strlen($cardNo) > 30) throw new HttpError('Card number too long.', 400);
            $card = Db::one("SELECT * FROM student_cards WHERE card_no = ?", [$cardNo]);
        }

        if (!$card) {
            ActivityLogger::log('QR Verification', 'card', $ref ?? ($regNo ?? $cardNo ?? 'unknown'), 'Verification failed – no card found');
            return ['valid' => false, 'reason' => 'invalid', 'card' => null, 'student' => null];
        }

        $student = StudentSerializer::one((int)$card['student_id']) ?? [];
        $expiredByDate = $card['expiry_date'] < date('Y-m-d');
        $isExpired = $card['status'] === 'expired' || ($card['status'] === 'active' && $expiredByDate);

        $reason = 'valid';
        if ($student['status'] !== 'Active') $reason = 'student-inactive';
        elseif ($isExpired) $reason = 'expired';
        elseif ($card['status'] === 'deactivated') $reason = 'deactivated';
        elseif ($card['status'] === 'lost') $reason = 'lost';
        elseif ($card['status'] === 'damaged') $reason = 'damaged';
        elseif ($card['status'] === 'replaced') $reason = 'replaced';
        elseif ($card['status'] !== 'active') $reason = $card['status'];

        $valid = ($reason === 'valid');
        ActivityLogger::log('QR Verification', 'card', (string)$card['id'], 'Card ' . $card['card_no'] . ' – ' . ($valid ? 'VALID' : strtoupper($reason)));

        return [
            'valid' => $valid,
            'reason' => $reason,
            'card' => [
                'id' => (int)$card['id'], 'cardNo' => $card['card_no'], 'verifyRef' => $card['verify_ref'],
                'issueDate' => $card['issue_date'], 'expiryDate' => $card['expiry_date'],
                'status' => $isExpired && $card['status'] === 'active' ? 'expired' : $card['status'],
            ],
            'student' => $valid || in_array($reason, ['expired', 'deactivated', 'lost', 'damaged'], true) ? $student : null,
        ];
    }

    /** Eligible students for bulk generation: Active, no active card, valid payment (unless waived). */
    public static function eligible(?int $dept, ?int $prog, ?int $year, ?int $level): array
    {
        $cond = "s.status = 'Active' AND NOT EXISTS (SELECT 1 FROM student_cards c WHERE c.student_id = s.id AND c.status = 'active')";
        $args = [];
        $scope = Auth::deptScope();
        if ($scope !== null) { $cond .= ' AND s.department_id = ?'; $args[] = $scope; }
        if ($dept) { $cond .= ' AND s.department_id = ?'; $args[] = $dept; }
        if ($prog) { $cond .= ' AND s.programme_id = ?'; $args[] = $prog; }
        if ($year) { $cond .= ' AND s.academic_year_id = ?'; $args[] = $year; }
        if ($level) { $cond .= ' AND s.level_id = ?'; $args[] = $level; }
        $rows = Db::all(
            "SELECT s.id, s.reg_no, s.first_name, s.middle_name, s.last_name, s.department_id, s.card_status,
                    (SELECT COUNT(*) FROM card_payments p JOIN card_fee_types f ON f.id=p.fee_type_id
                      WHERE p.student_id = s.id AND p.status='completed' AND p.used_for_card_id IS NULL AND f.code='new-card') AS has_payment
             FROM students s WHERE $cond ORDER BY s.reg_no",
            $args
        );
        return array_map(static fn($r) => [
            'id' => (int)$r['id'],
            'regNo' => $r['reg_no'],
            'fullName' => trim($r['first_name'] . ' ' . $r['middle_name'] . ' ' . $r['last_name']),
            'deptId' => (int)$r['department_id'],
            'cardStatus' => $r['card_status'],
            'hasPayment' => (int)$r['has_payment'] > 0,
        ], $rows);
    }

    /** Bulk generation: one batch, per-student failures collected. */
    public static function bulk(array $actor, array $studentIds, ?array $filters, bool $waive, string $waiveReason): array
    {
        if ($waive && !in_array(Auth::role(), ['super-admin', 'card-officer'], true)) {
            throw new HttpError('Only a Super Admin or Card Officer may waive payment.', 403);
        }
        if ($waive && trim($waiveReason) === '') {
            throw new HttpError('A written reason is required when waiving payment.', 422, ['waiveReason' => 'Required.']);
        }

        if (!$studentIds && $filters) {
            /* resolve from filters */
            $ids = array_map(static fn($e) => $e['id'], self::eligible(
                $filters['departmentId'] ?? null, $filters['programmeId'] ?? null,
                $filters['academicYearId'] ?? null, $filters['levelId'] ?? null
            ));
            /* keep only students with a valid payment unless waived */
            if (!$waive) {
                $ids = array_values(array_filter($ids, static fn($id) => PaymentService::validPayment((int)$id, 'new-card') !== null));
            }
            $studentIds = $ids;
        }

        /* create the batch row first (own transaction) */
        $batchRef = NumberGenerator::batchRef();
        Db::tx(function () use ($actor, $studentIds, $filters, &$batchId, $batchRef) {
            Db::q(
                "INSERT INTO card_batches (batch_ref, generated_by, department_id, programme_id, academic_year_id, total_requested, status)
                 VALUES (?,?,?,?,?,?,'processing')",
                [
                    $batchRef, (int)$actor['id'],
                    $filters['departmentId'] ?? null, $filters['programmeId'] ?? null, $filters['academicYearId'] ?? null,
                    count($studentIds),
                ]
            );
            $batchId = (int)Db::pdo()->lastInsertId();
        });

        /* each card in its own transaction: one failure never aborts the batch */
        $generated = 0; $failed = [];
        foreach ($studentIds as $sid) {
            try {
                self::generate($actor, (int)$sid, ['waivePayment' => $waive, 'waiveReason' => $waiveReason, 'batchId' => $batchId]);
                $generated++;
            } catch (Throwable $e) {
                $failed[] = [
                    'studentId' => (int)$sid,
                    'reason' => $e instanceof HttpError ? $e->getMessage() : 'Generation failed.',
                ];
            }
        }

        Db::tx(function () use ($batchId, $generated, $failed) {
            Db::q("UPDATE card_batches SET total_generated = ?, total_failed = ?, status = 'completed', completed_at = NOW() WHERE id = ?",
                [$generated, count($failed), $batchId]);
        });
        ActivityLogger::log('Bulk Cards Generated', 'card', (string)$batchId, $generated . ' cards (batch ' . $batchRef . '): ' . count($failed) . ' failed');
        return [
            'generated' => $generated,
            'failed' => $failed,
            'batch' => ['id' => $batchId, 'batchRef' => $batchRef],
        ];
    }
}
