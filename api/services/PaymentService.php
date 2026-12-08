<?php
declare(strict_types=1);

/**
 * Payments. PaymentGateway interface with a SimulatedGateway:
 * MoMo/Airtel complete instantly; bank-transfer stays pending
 * until an admin confirms.
 */
interface PaymentGateway
{
    /** @return array{completed: bool, channelRef: string} */
    public function charge(int $studentId, string $methodCode, float $amount, ?string $clientRef): array;
}

final class SimulatedGateway implements PaymentGateway
{
    public function charge(int $studentId, string $methodCode, float $amount, ?string $clientRef): array
    {
        if ($methodCode === 'bank-transfer') {
            return ['completed' => false, 'channelRef' => 'BT-' . strtoupper(bin2hex(random_bytes(5)))];
        }
        /* simulated MoMo/Airtel confirmation */
        $ok = true;
        return [
            'completed' => $ok,
            'channelRef' => $clientRef !== null && $clientRef !== '' ? $clientRef : strtoupper($methodCode) . '-' . strtoupper(bin2hex(random_bytes(4))),
        ];
    }
}

final class PaymentService
{
    public static function gateway(): PaymentGateway { return new SimulatedGateway(); }

    public static function fees(): array
    {
        return array_map(static fn($f) => [
            'id' => (int)$f['id'], 'code' => $f['code'], 'label' => $f['label'],
            'amount' => (float)$f['amount'], 'currency' => $f['currency'] ?? 'RWF',
            'isActive' => (int)$f['is_active'] === 1,
        ], Db::all("SELECT * FROM card_fee_types ORDER BY id"));
    }

    public static function methods(): array
    {
        return array_map(static fn($m) => [
            'id' => (int)$m['id'], 'code' => $m['code'], 'label' => $m['label'],
            'isActive' => (int)$m['is_active'] === 1,
        ], Db::all("SELECT * FROM payment_methods ORDER BY id"));
    }

    /**
     * Student records a payment for themselves (from /me/payments).
     * @return array serialized payment
     */
    public static function pay(array $student, string $typeCode, string $methodCode, ?string $clientRef): array
    {
        $fee = Db::one("SELECT * FROM card_fee_types WHERE code = ? AND is_active = 1", [$typeCode]);
        $method = Db::one("SELECT * FROM payment_methods WHERE code = ? AND is_active = 1", [$methodCode]);
        if (!$fee) throw new HttpError('Unknown fee type.', 422, ['type' => 'Invalid.']);
        if (!$method) throw new HttpError('Unknown payment method.', 422, ['method' => 'Invalid.']);

        $gw = self::gateway();
        $res = $gw->charge((int)$student['id'], $methodCode, (float)$fee['amount'], $clientRef);

        return Db::tx(function () use ($student, $fee, $method, $res, $clientRef) {
            $ref = NumberGenerator::rcpRef();
            $status = $res['completed'] ? 'completed' : 'pending';
            Db::q(
                "INSERT INTO card_payments (ref_no, student_id, fee_type_id, payment_method_id, amount, currency, status, channel_ref, paid_at)
                 VALUES (?,?,?,?,?,?,?, ?, ?)",
                [
                    $ref, (int)$student['id'], (int)$fee['id'], (int)$method['id'],
                    (float)$fee['amount'], 'RWF', $status, $res['channelRef'],
                    $res['completed'] ? date('Y-m-d H:i:s') : null,
                ]
            );
            $id = (int)Db::pdo()->lastInsertId();
            $row = Db::one("SELECT * FROM card_payments WHERE id = ?", [$id]) ?? [];

            OutboxService::notifyStudent(
                $student,
                'Card payment received – ' . $ref,
                [
                    'Your student ID card fee payment has been received.',
                    'Reference: ' . $ref,
                    'Amount: ' . number_format((float)$fee['amount']) . ' RWF (' . $method['label'] . ')',
                ],
                'RP-HUYE: Payment of ' . number_format((float)$fee['amount']) . ' RWF received (Ref ' . $ref . ').',
                (string)$id
            );
            ActivityLogger::log('Card Fee Paid', 'payment', (string)$id, $student['fullName'] . ' (' . $student['regNo'] . ') – ' . number_format((float)$fee['amount']) . ' RWF via ' . $method['label']);
            return PaymentSerializer::row($row);
        });
    }

    /** Admin confirms a pending bank-transfer payment. */
    public static function confirm(int $paymentId): array
    {
        return Db::tx(function () use ($paymentId) {
            $p = Db::one("SELECT * FROM card_payments WHERE id = ? FOR UPDATE", [$paymentId]);
            if (!$p) Response::notFound('Payment not found.');
            if ($p['status'] !== 'pending') throw new HttpError('Only pending payments can be confirmed.', 409);
            Db::q("UPDATE card_payments SET status = 'completed', paid_at = NOW() WHERE id = ?", [$paymentId]);
            $row = Db::one("SELECT * FROM card_payments WHERE id = ?", [$paymentId]) ?? [];
            ActivityLogger::log('Payment Confirmed', 'payment', (string)$paymentId, 'RCP: ' . $row['ref_no']);
            return PaymentSerializer::row($row);
        });
    }

    /** Admin records a manual/bank payment for a student. */
    public static function adminRecord(int $studentId, string $typeCode, string $methodCode, float $amount, ?string $channelRef): array
    {
        $fee = Db::one("SELECT * FROM card_fee_types WHERE code = ?", [$typeCode]);
        $method = Db::one("SELECT * FROM payment_methods WHERE code = ?", [$methodCode]);
        if (!$fee || !$method) throw new HttpError('Unknown fee type or method.', 422);
        return Db::tx(function () use ($studentId, $fee, $method, $amount, $channelRef) {
            $ref = NumberGenerator::rcpRef();
            Db::q(
                "INSERT INTO card_payments (ref_no, student_id, fee_type_id, payment_method_id, amount, currency, status, channel_ref, paid_at)
                 VALUES (?,?,?,?,?,?, 'completed', ?, NOW())",
                [$ref, $studentId, (int)$fee['id'], (int)$method['id'], $amount, 'RWF', $channelRef ?? $ref]
            );
            $id = (int)Db::pdo()->lastInsertId();
            $row = Db::one("SELECT * FROM card_payments WHERE id = ?", [$id]) ?? [];
            ActivityLogger::log('Payment Recorded', 'payment', (string)$id, 'RCP: ' . $ref . ' (manual entry)');
            return PaymentSerializer::row($row);
        });
    }

    /** A valid (completed, unconsumed) payment of the given fee type. FOR UPDATE. */
    public static function validPayment(int $studentId, string $feeTypeCode, bool $forUpdate = false): ?array
    {
        $sql = "SELECT p.* FROM card_payments p
                JOIN card_fee_types f ON f.id = p.fee_type_id
                WHERE p.student_id = ? AND p.status = 'completed'
                  AND p.used_for_card_id IS NULL AND f.code = ?
                  AND (SELECT COUNT(*) FROM student_cards c WHERE c.student_id = p.student_id AND c.status = 'active') >= 0
                ORDER BY p.paid_at ASC LIMIT 1" . ($forUpdate ? ' FOR UPDATE' : '');
        return Db::one($sql, [$studentId, $feeTypeCode]);
    }
}
