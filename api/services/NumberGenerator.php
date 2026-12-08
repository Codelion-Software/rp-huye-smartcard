<?php
declare(strict_types=1);

/**
 * Race-safe number generation. Run inside a transaction;
 * retries on duplicate key.
 */
final class NumberGenerator
{
    private static function seq(string $table, string $column, string $prefix, int $year, int $padding, int $startAt): string
    {
        $like = $prefix . $year . '-%';
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $max = Db::val("SELECT `$column` FROM `$table` WHERE `$column` LIKE ? ORDER BY `$column` DESC LIMIT 1", [$like]);
            $nextNo = 0;
            if ($max !== null) {
                $nextNo = (int)substr((string)$max, strlen($prefix . $year) + 1);
            }
            $n = max($startAt, $nextNo + 1);
            $ref = sprintf('%s%d-%0' . $padding . 'd', $prefix, $year, $n);
            /* existence double-check */
            $exists = Db::val("SELECT COUNT(*) FROM `$table` WHERE `$column` = ?", [$ref]);
            if (!$exists) return $ref;
        }
        throw new HttpError('Could not allocate a unique reference number. Please retry.', 500);
    }

    public static function cardNo(): string
    {
        /* RP-H-YYYY-00001, sequence per issue year */
        $year = (int)date('Y');
<<<<<<< HEAD
        $prefix = "RP-H-{$year}-";
        for ($i = 0; $i < 3; $i++) {
            $like = $prefix . '%';
            /* highest sequence this year (numeric compare, prefix is fixed length) */
            $max = Db::val(
                "SELECT card_no FROM student_cards WHERE card_no LIKE ? ORDER BY CAST(SUBSTRING(card_no, ?) AS UNSIGNED) DESC LIMIT 1",
                [$like, strlen($prefix) + 1]
            );
            $next = $max !== null ? (int)substr((string)$max, strlen($prefix)) + 1 : 1;
            $next = max(1, $next);
=======
        for ($i = 0; $i < 3; $i++) {
            $like = "RP-H-{$year}-%";
            $max = Db::val("SELECT card_no FROM student_cards WHERE card_no LIKE ? ORDER BY card_no DESC LIMIT 1", [$like]);
            $next = $max ? (int)substr((string)$max, 9) + 1 : 1;
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
            $ref = sprintf('RP-H-%d-%05d', $year, $next);
            if (!Db::val("SELECT COUNT(*) FROM student_cards WHERE card_no = ?", [$ref])) return $ref;
        }
        throw new HttpError('Could not allocate a card number.', 500);
    }

    public static function verifyRef(string $regNo): string
    {
        return 'VRF-' . $regNo . '-' . bin2hex(random_bytes(8));
    }

    public static function creqRef(): string  { return self::seq('card_requests', 'ref_no', 'CREQ-', (int)date('Y'), 4, 1); }
    public static function sirRef(): string  { return self::seq('student_update_requests', 'ref_no', 'SIR-', (int)date('Y'), 4, 1); }
    public static function cirRef(): string  { return self::seq('card_info_requests', 'ref_no', 'CIR-', (int)date('Y'), 4, 1); }
    public static function rcpRef(): string  { return self::seq('card_payments', 'ref_no', 'RCP-', (int)date('Y'), 5, 10001); }
    public static function batchRef(): string { return self::seq('card_batches', 'batch_ref', 'BATCH-', (int)date('Y'), 3, 1); }
}
