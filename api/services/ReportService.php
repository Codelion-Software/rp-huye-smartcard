<?php
declare(strict_types=1);

/** All report datasets via SQL GROUP BY. Dept-scoped for dept-admin. */
final class ReportService
{
    private static function scope(array &$args, string $alias = 's'): ?string
    {
        $scope = Auth::deptScope();
        if ($scope !== null) {
            $args[] = $scope;
            return " AND {$alias}.department_id = ?";
        }
        return '';
    }

    public static function dashboard(): array
    {
        $args = [];
        $sc = self::scope($args);

        $studentsTotal = (int)Db::val("SELECT COUNT(*) FROM students s WHERE 1=1 $sc", $args);
        $studentsActive = (int)Db::val("SELECT COUNT(*) FROM students s WHERE s.status='Active' $sc", $args);
        $cardsByStatus = Db::all(
            "SELECT c.status, COUNT(*) n FROM student_cards c JOIN students s ON s.id=c.student_id WHERE 1=1 $sc GROUP BY c.status",
            $args
        );
        $requestsByStatus = Db::all("SELECT r.status, COUNT(*) n FROM card_requests r JOIN students s ON s.id=r.student_id WHERE 1=1 $sc GROUP BY r.status", $args);
        $pendingRequests = (int)Db::val("SELECT COUNT(*) FROM card_requests r JOIN students s ON s.id=r.student_id WHERE r.status='pending' $sc", $args);
        $pendingUpdates  = (int)Db::val("SELECT COUNT(*) FROM student_update_requests u JOIN students s ON s.id=u.student_id WHERE u.status='pending' $sc", $args);
        $todayVerifs = (int)Db::val("SELECT COUNT(*) FROM activity_logs WHERE action='QR Verification' AND DATE(created_at)=CURDATE()");
        $recentActivity = array_map([LogSerializer::class, 'row'], Db::all("SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 10"));

        $noCard = (int)Db::val(
            "SELECT COUNT(*) FROM students s WHERE s.status='Active' $sc
             AND NOT EXISTS (SELECT 1 FROM student_cards c WHERE c.student_id=s.id AND c.status='active')",
            $args
        );

        /* payment status (students × unconsumed payment) */
        $paidRows = Db::all(
            "SELECT s.id, s.reg_no, s.first_name, s.last_name, s.department_id,
                    (SELECT p.ref_no FROM card_payments p WHERE p.student_id = s.id AND p.status='completed' AND p.used_for_card_id IS NULL ORDER BY p.paid_at ASC LIMIT 1) AS ref_no,
                    (SELECT pm.label FROM card_payments p JOIN payment_methods pm ON pm.id=p.payment_method_id WHERE p.student_id = s.id AND p.status='completed' AND p.used_for_card_id IS NULL ORDER BY p.paid_at ASC LIMIT 1) AS method,
                    (SELECT p.paid_at FROM card_payments p WHERE p.student_id = s.id AND p.status='completed' AND p.used_for_card_id IS NULL ORDER BY p.paid_at ASC LIMIT 1) AS paid_at
             FROM students s WHERE 1=1 $sc ORDER BY s.reg_no",
            $args
        );

        return [
            'totals' => [
                'students' => $studentsTotal,
                'activeStudents' => $studentsActive,
                'noCardStudents' => $noCard,
                'cardsByStatus' => array_column($cardsByStatus, 'n', 'status'),
                'pendingRequests' => $pendingRequests,
                'requestsByStatus' => array_column($requestsByStatus, 'n', 'status'),
                'pendingUpdates' => $pendingUpdates,
                'todayVerifications' => $todayVerifs,
            ],
            'charts' => [
                'monthlyCards' => self::monthlyCards(),
                'studentsByDepartment' => self::studentsByDepartment(),
                'cardsByStatus' => self::cardsByStatus(),
                'levelDistribution' => self::levelDistribution(),
                'requestsByType' => self::requestsByType(),
            ],
            'recentActivity' => $recentActivity,
            'paymentStatus' => array_map(static function ($r) {
                return [
                    'studentId' => (int)$r['id'], 'regNo' => $r['reg_no'],
                    'studentName' => trim($r['first_name'] . ' ' . $r['last_name']),
                    'deptId' => (int)$r['department_id'],
                    'refNo' => $r['ref_no'], 'method' => $r['method'],
                    'paidAt' => $r['paid_at'], 'paid' => $r['ref_no'] !== null,
                ];
            }, $paidRows),
        ];
    }

    public static function monthlyCards(): array
    {
        $args = [];
        $sc = self::scope($args, 's');
        $rows = Db::all(
            "SELECT DATE_FORMAT(c.generated_at, '%Y-%m') ym, COUNT(*) n
             FROM student_cards c JOIN students s ON s.id=c.student_id
             WHERE c.generated_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) $sc
             GROUP BY ym",
            $args
        );
        $map = array_column($rows, 'n', 'ym');
        $out = [];
        for ($i = 11; $i >= 0; $i--) {
            $ym = date('Y-m', strtotime("-{$i} months"));
            $out[$ym] = (int)($map[$ym] ?? 0);
        }
        return ['labels' => array_map(static fn($ym) => date('M', strtotime($ym . '-01')), array_keys($out)), 'values' => array_values($out)];
    }

    public static function studentsByDepartment(): array
    {
        $args = [];
        $sc = self::scope($args);
        $rows = Db::all(
            "SELECT d.code, d.name, COUNT(s.id) n FROM departments d
             LEFT JOIN students s ON s.department_id = d.id AND 1=1 " . str_replace('s.', 's.', $sc) . "
             GROUP BY d.id, d.code, d.name ORDER BY d.code",
            $args
        );
        return ['labels' => array_column($rows, 'name'), 'values' => array_map(static fn($r) => (int)$r['n'], $rows), 'codes' => array_column($rows, 'code')];
    }

    public static function cardsByStatus(): array
    {
        $args = [];
        $sc = self::scope($args, 's');
        $rows = Db::all(
            "SELECT c.status, COUNT(*) n FROM student_cards c JOIN students s ON s.id=c.student_id WHERE 1=1 $sc GROUP BY c.status",
            $args
        );
        $map = array_column($rows, 'n', 'status');
        $out = [];
        foreach (['active', 'expired', 'deactivated', 'lost', 'damaged', 'replaced'] as $st) $out[$st] = (int)($map[$st] ?? 0);
        $out['noCard'] = (int)Db::val(
            "SELECT COUNT(*) FROM students s WHERE s.status='Active' $sc AND NOT EXISTS (SELECT 1 FROM student_cards c WHERE c.student_id=s.id AND c.status='active')",
            $args
        );
        return $out;
    }

    public static function levelDistribution(): array
    {
        $args = [];
        $sc = self::scope($args);
        $rows = Db::all(
            "SELECT l.short_name, COUNT(s.id) n FROM academic_levels l
             LEFT JOIN students s ON s.level_id = l.id AND 1=1 $sc
             GROUP BY l.id, l.short_name ORDER BY l.sort_order",
            $args
        );
        return ['labels' => array_column($rows, 'short_name'), 'values' => array_map(static fn($r) => (int)$r['n'], $rows)];
    }

    public static function requestsByType(): array
    {
        $args = [];
        $sc = self::scope($args, 's');
        $rows = Db::all(
            "SELECT t.label, COUNT(r.id) n FROM card_request_types t
             LEFT JOIN card_requests r ON r.request_type_id = t.id
             LEFT JOIN students s ON s.id = r.student_id
             WHERE 1=1 $sc
             GROUP BY t.id, t.label ORDER BY t.id",
            $args
        );
        return ['labels' => array_column($rows, 'label'), 'values' => array_map(static fn($r) => (int)$r['n'], $rows)];
    }

    /** CSV export rows: students|cards|requests|payments|logs. */
    public static function exportRows(string $type, Request $req): array
    {
        $args = [];
        $sc = self::scope($args);
        switch ($type) {
            case 'students':
                $cond = '1=1';
                if ($d = $req->int('department')) { $cond .= ' AND s.department_id = ?'; $args[] = $d; }
                if ($st = $req->query('status')) { $cond .= ' AND s.status = ?'; $args[] = $st; }
                $rows = Db::all("SELECT s.reg_no, CONCAT_WS(' ', s.first_name, s.middle_name, s.last_name) name, s.gender, s.email, s.phone,
                        d.name dept, p.name prog, l.short_name lvl, y.label yr, s.status, s.sponsorship, s.card_status
                        FROM students s
                        LEFT JOIN departments d ON d.id=s.department_id
                        LEFT JOIN programmes p ON p.id=s.programme_id
                        LEFT JOIN academic_levels l ON l.id=s.level_id
                        LEFT JOIN academic_years y ON y.id=s.academic_year_id
                        WHERE {$cond} {$sc} ORDER BY s.reg_no", $args);
                return [['Reg No', 'Name', 'Gender', 'Email', 'Phone', 'Department', 'Programme', 'Level', 'Year', 'Status', 'Sponsorship', 'Card Status'],
                    array_map(static fn($r) => array_values($r), $rows)];
            case 'cards':
                $rows = Db::all("SELECT c.card_no, s.reg_no, CONCAT_WS(' ', s.first_name, s.last_name) name, d.name dept,
                        c.issue_date, c.expiry_date, c.status, c.generated_at
                        FROM student_cards c JOIN students s ON s.id=c.student_id
                        LEFT JOIN departments d ON d.id=s.department_id
                        WHERE 1=1 $sc ORDER BY c.card_no", $args);
                return [['Card No', 'Reg No', 'Name', 'Department', 'Issue Date', 'Expiry', 'Status', 'Generated At'],
                    array_map(static fn($r) => array_values($r), $rows)];
            case 'requests':
                $rows = Db::all("SELECT r.ref_no, s.reg_no, CONCAT_WS(' ', s.first_name, s.last_name) name, t.label type, r.reason, r.status, r.submitted_at
                        FROM card_requests r JOIN students s ON s.id=r.student_id
                        JOIN card_request_types t ON t.id=r.request_type_id
                        WHERE 1=1 $sc ORDER BY r.submitted_at DESC", $args);
                return [['Ref', 'Reg No', 'Name', 'Type', 'Reason', 'Status', 'Submitted'],
                    array_map(static fn($r) => array_values($r), $rows)];
            case 'payments':
                $rows = Db::all("SELECT p.ref_no, s.reg_no, CONCAT_WS(' ', s.first_name, s.last_name) name, f.label fee, p.amount, p.currency, m.label method, p.status, p.paid_at
                        FROM card_payments p JOIN students s ON s.id=p.student_id
                        JOIN card_fee_types f ON f.id=p.fee_type_id
                        JOIN payment_methods m ON m.id=p.payment_method_id
                        WHERE 1=1 $sc ORDER BY p.paid_at DESC", $args);
                return [['Ref', 'Reg No', 'Name', 'Fee', 'Amount', 'Currency', 'Method', 'Status', 'Paid At'],
                    array_map(static fn($r) => array_values($r), $rows)];
            case 'logs':
                $rows = Db::all("SELECT created_at, user_name, action, target_type, target_label, description, ip_address FROM activity_logs ORDER BY created_at DESC LIMIT 5000");
                return [['At', 'User', 'Action', 'Type', 'Target', 'Description', 'IP'],
                    array_map(static fn($r) => array_values($r), $rows)];
        }
        throw new HttpError('Unknown export type.', 422);
    }
}
