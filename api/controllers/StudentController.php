<?php
declare(strict_types=1);

final class StudentController
{
    public const FIELDS = [
        'firstName' => 'first_name', 'middleName' => 'middle_name', 'lastName' => 'last_name',
        'gender' => 'gender', 'dob' => 'dob', 'nationality' => 'nationality',
        'email' => 'email', 'phone' => 'phone', 'address' => 'address',
        'emergencyName' => 'emergency_name', 'emergencyPhone' => 'emergency_phone',
    ];
    private const LINKS = ['departmentId' => 'department_id', 'programmeId' => 'programme_id', 'levelId' => 'level_id',
        'academicYearId' => 'academic_year_id', 'semesterId' => 'semester_id', 'intakeId' => 'intake_id',
        'admissionDate' => 'admission_date', 'graduationDate' => 'graduation_date',
        'status' => 'status', 'sponsorship' => 'sponsorship'];

    /* GET /students – search/filter/pagination */
    public static function index(Request $req): never
    {
        Guards::permission('view-students');
        [$page, $perPage, $offset] = Paginator::params($req);
        $args = [];
        $cond = '1=1';

        $scope = Auth::deptScope();
        if ($scope !== null) { $cond .= ' AND s.department_id = ?'; $args[] = $scope; }
        if ($d = $req->int('department')) { $cond .= ' AND s.department_id = ?'; $args[] = $d; }
        if ($p = $req->int('programme')) { $cond .= ' AND s.programme_id = ?'; $args[] = $p; }
        if ($l = $req->int('level')) { $cond .= ' AND s.level_id = ?'; $args[] = $l; }
        if ($y = $req->int('year')) { $cond .= ' AND s.academic_year_id = ?'; $args[] = $y; }
        if ($st = $req->query('status')) { $cond .= ' AND s.status = ?'; $args[] = $st; }
        if ($cs = $req->query('cardStatus')) {
            if ($cs === 'none') $cond .= " AND NOT EXISTS (SELECT 1 FROM student_cards c WHERE c.student_id = s.id AND c.status='active')";
            else $cond .= ' AND s.card_status = ?'; $args[] = $cs;
        }
        if ($q = $req->query('search')) {
            $like = '%' . $q . '%';
            $cond .= " AND (s.first_name LIKE ? OR s.middle_name LIKE ? OR s.last_name LIKE ? OR s.reg_no LIKE ? OR s.email LIKE ? OR s.phone LIKE ?
                        OR CONCAT_WS(' ', s.first_name, s.middle_name, s.last_name) LIKE ?)";
            array_push($args, $like, $like, $like, $like, $like, $like, $like);
        }

        [$sortCol, $order] = Paginator::sort($req, ['reg_no', 'first_name', 'created_at', 'status'], 'reg_no');

        $total = (int)Db::val("SELECT COUNT(*) FROM students s WHERE $cond", $args);
        $ids = Db::all("SELECT s.id FROM students s WHERE $cond ORDER BY s.$sortCol $order LIMIT $perPage OFFSET $offset", $args);
        $students = array_map(static fn($r) => StudentSerializer::one((int)$r['id']), $ids);
        Response::ok(array_filter($students), 'Students', Paginator::meta($page, $perPage, $total));
    }

    public static function show(array $params, Request $req): never
    {
        Guards::permission('view-students');
        $s = self::scopedStudent((int)$params['id']);
        Response::ok($s);
    }

    /* GET /students/check-reg?regNo= */
    public static function checkReg(Request $req): never
    {
        Guards::permission('add-student');
        $reg = strtoupper((string)$req->query('regNo', ''));
        if (!preg_match('/^\d{2}RP\d{5}$/', $reg)) {
            throw new HttpError('Invalid registration number format.', 422, ['regNo' => 'Format must be like 25RP10198.']);
        }
        $exists = Db::val("SELECT COUNT(*) FROM students WHERE reg_no = ?", [$reg]);
        Response::ok(['regNo' => $reg, 'available' => !$exists]);
    }

    /* POST /students (multipart) */
    public static function store(Request $req): never
    {
        Guards::permission('add-student');
        if ($req->isMultipart()) $b = $req->form();
        else $b = $req->json();

        Validator::throwIfInvalid($b, [
            'regNo' => 'required regNo', 'firstName' => 'required max:80', 'lastName' => 'required max:80',
            'gender' => 'required in:Male,Female,Other', 'dob' => 'required date',
            'email' => 'required email max:150', 'phone' => 'required phone',
            'departmentId' => 'required int fk:departments,id', 'programmeId' => 'required int fk:programmes,id',
            'levelId' => 'required int fk:academic_levels,id', 'academicYearId' => 'required int fk:academic_years,id',
            'semesterId' => 'required int fk:semesters,id',
            'admissionDate' => 'required date', 'status' => 'required in:Active,Inactive,Suspended,Graduated,Deferred,Withdrawn',
            'sponsorship' => 'required in:Government,Private,Scholarship,Other',
        ]);
        $reg = strtoupper((string)$b['regNo']);
        if (Db::val("SELECT COUNT(*) FROM students WHERE reg_no = ?", [$reg])) {
            throw new HttpError('A student with this registration number already exists.', 409, ['regNo' => 'Duplicate.']);
        }
        $email = strtolower((string)$b['email']);
        if (Db::val("SELECT COUNT(*) FROM students WHERE email = ?", [$email])) {
            throw new HttpError('A student with this email already exists.', 409, ['email' => 'Duplicate.']);
        }

        /* dept-admin scope */
        $scope = Auth::deptScope();
        if ($scope !== null && (int)$b['departmentId'] !== $scope) {
            throw new HttpError('You can only add students to your own department.', 403);
        }

        /* photo upload */
        $photoPath = null;
        if ($f = $req->file('photo')) $photoPath = Uploader::store($f, 'students', 'photo');

        $intakeId = $b['intakeId'] ?? null;
        if ($intakeId && !Db::val("SELECT COUNT(*) FROM intakes WHERE id = ?", [(int)$intakeId])) {
            Uploader::remove($photoPath);
            throw new HttpError('Unknown intake.', 422, ['intakeId' => 'Unknown.']);
        }

        $createLogin = ($b['createLogin'] ?? '1') === '1' || ($b['createLogin'] ?? true) === true;

        $id = Db::tx(function () use ($b, $reg, $email, $photoPath, $intakeId, $createLogin) {
            $cols = ['reg_no' => $reg, 'email' => $email, 'photo_url' => $photoPath];
            foreach (self::FIELDS as $camel => $col) {
                if (isset($b[$camel])) $cols[$col] = $b[$camel];
            }
            foreach (self::LINKS as $camel => $col) {
                if (isset($b[$camel]) && $b[$camel] !== '') $cols[$col] = $b[$camel];
            }
            $cols['card_status'] = 'none';
            $sql = "INSERT INTO students (" . implode(',', array_keys($cols)) . ") VALUES (" . rtrim(str_repeat('?,', count($cols)), ',') . ")";
            Db::q($sql, array_values($cols));
            $id = (int)Db::pdo()->lastInsertId();

            /* optional login account, default password Student@123 */
            if ($createLogin) {
                $role = Db::val("SELECT id FROM roles WHERE code = 'student'");
                Db::q("INSERT INTO users (email, password_hash, role_id, student_id) VALUES (?,?,?,?)",
                    [$email, password_hash('Student@123', PASSWORD_BCRYPT, ['cost' => 12]), $role, $id]);
                $uid = (int)Db::pdo()->lastInsertId();
                Db::q("INSERT INTO student_notification_prefs (user_id) VALUES (?)", [$uid]);
            }
            return $id;
        });

        ActivityLogger::log('Student Registered', 'student', (string)$id, ($b['firstName'] . ' ' . $b['lastName']) . ' (' . $reg . ')');
        Response::created(['student' => StudentSerializer::one($id), 'loginCreated' => $createLogin, 'defaultPassword' => $createLogin ? 'Student@123' : null],
            'Student registered.');
    }

    /* POST /students/{id} with _method=PUT (multipart update) */
    public static function update(array $params, Request $req): never
    {
        Guards::permission('edit-students');
        $id = (int)$params['id'];
        self::scopedStudent($id);
        $b = $req->isMultipart() ? $req->form() : $req->json();

        $old = Db::one("SELECT * FROM students WHERE id = ?", [$id]);
        if (isset($b['email']) && strtolower((string)$b['email']) !== $old['email']) {
            $email = strtolower((string)$b['email']);
            if (Db::val("SELECT COUNT(*) FROM students WHERE email = ? AND id != ?", [$email, $id])) {
                throw new HttpError('Email already in use.', 409, ['email' => 'Duplicate.']);
            }
        }

        $photoPath = null;
        if ($f = $req->file('photo')) $photoPath = Uploader::store($f, 'students', 'photo');

        Db::tx(function () use ($id, $b, $old, $photoPath) {
            $sets = []; $args = [];
            foreach (self::FIELDS as $camel => $col) {
                if (array_key_exists($camel, $b)) { $sets[] = "`$col` = ?"; $args[] = $b[$camel]; }
            }
            foreach (self::LINKS as $camel => $col) {
                if (array_key_exists($camel, $b) && $b[$camel] !== '') { $sets[] = "`$col` = ?"; $args[] = $b[$camel]; }
            }
            if ($photoPath) { $sets[] = 'photo_url = ?'; $args[] = $photoPath; }
            if ($sets) {
                $args[] = $id;
                Db::q("UPDATE students SET " . implode(', ', $sets) . " WHERE id = ?", $args);
                if ($photoPath && str_starts_with((string)($old['photo_url'] ?? ''), 'uploads/')) {
                    Uploader::remove((string)$old['photo_url']);
                }
                /* keep login email in sync */
                if (isset($b['email'])) Db::q("UPDATE users SET email = ? WHERE student_id = ?", [strtolower((string)$b['email']), $id]);
            }
        });

        ActivityLogger::log('Student Information Updated', 'student', (string)$id, ($b['firstName'] ?? $old['first_name']) . ' (' . $old['reg_no'] . ')');
        Response::ok(StudentSerializer::one($id), 'Student updated.');
    }

    /* PATCH /students/{id}/status */
    public static function changeStatus(array $params, Request $req): never
    {
        Guards::permission('edit-students');
        $id = (int)$params['id'];
        self::scopedStudent($id);
        $b = $req->json();
        Validator::throwIfInvalid($b, ['status' => 'required in:Active,Inactive,Suspended,Graduated,Deferred,Withdrawn']);
        $new = (string)$b['status'];
        $reason = trim((string)($b['reason'] ?? ''));

        Db::tx(function () use ($id, $new, $reason) {
            $old = Db::one("SELECT status FROM students WHERE id = ?", [$id]);
            Db::q("UPDATE students SET status = ? WHERE id = ?", [$new, $id]);
            Db::q("INSERT INTO student_status_history (student_id, old_status, new_status, changed_by, reason) VALUES (?,?,?,?,?)",
                [$id, $old['status'], $new, Auth::id(), $reason]);
            /* deactivating statuses also deactivate the active card */
            if (in_array($new, ['Suspended', 'Withdrawn', 'Graduated'], true)) {
                $c = Db::one("SELECT id, card_no FROM student_cards WHERE student_id = ? AND status = 'active' FOR UPDATE", [$id]);
                if ($c) {
                    Db::q("UPDATE student_cards SET status = 'deactivated' WHERE id = ?", [(int)$c['id']]);
                    Db::q("UPDATE students SET card_status = 'deactivated' WHERE id = ?", [$id]);
                }
            }
        });

        $s = StudentSerializer::one($id);
        ActivityLogger::log('Student Status Changed to ' . $new, 'student', (string)$id, ($s['fullName'] ?? '') . ' (' . ($s['regNo'] ?? '') . ')', $reason);
        Response::ok($s, 'Status updated.');
    }

    /* DELETE /students/{id} – 409 when dependents exist */
    public static function destroy(array $params, Request $req): never
    {
        Guards::permission('delete-student');
        $id = (int)$params['id'];
        $s = self::scopedStudent($id);
        $dep = (int)Db::val("SELECT
            (SELECT COUNT(*) FROM student_cards WHERE student_id = ?) +
            (SELECT COUNT(*) FROM card_requests WHERE student_id = ?) +
            (SELECT COUNT(*) FROM card_payments WHERE student_id = ?)", [$id, $id, $id]);
        if ($dep > 0) {
            throw new HttpError('This student has cards, requests or payments and cannot be deleted. Set the status to Inactive or Withdrawn instead.', 409);
        }
        Db::tx(function () use ($id) {
            Db::q("DELETE FROM student_status_history WHERE student_id = ?", [$id]);
            $u = Db::one("SELECT id FROM users WHERE student_id = ?", [$id]);
            if ($u) {
                Db::q("DELETE FROM student_notification_prefs WHERE user_id = ?", [(int)$u['id']]);
                Db::q("DELETE FROM users WHERE id = ?", [(int)$u['id']]);
            }
            Db::q("DELETE FROM students WHERE id = ?", [$id]);
        });
        $photo = $s['photo'] ?? null;
        if ($photo && str_contains($photo, '/api/uploads/')) {
            Uploader::remove('uploads/' . substr($photo, strpos($photo, '/api/uploads/') + strlen('/api/uploads/')));
        }
        ActivityLogger::log('Student Deleted', 'student', (string)$id, ($s['fullName'] ?? '') . ' (' . ($s['regNo'] ?? '') . ')');
        Response::ok(null, 'Student deleted.');
    }

    /* GET /students/{id}/history */
    public static function history(array $params, Request $req): never
    {
        Guards::permission('view-students');
        $id = (int)$params['id'];
        self::scopedStudent($id);
        $status = array_map(static fn($r) => [
            'oldStatus' => $r['old_status'], 'newStatus' => $r['new_status'],
            'reason' => $r['reason'], 'changedAt' => (new DateTimeImmutable((string)$r['changed_at']))->format(DateTimeInterface::ATOM),
        ], Db::all("SELECT * FROM student_status_history WHERE student_id = ? ORDER BY changed_at DESC", [$id]));
        $cards = array_map(static fn($c) => CardSerializer::row($c), Db::all("SELECT * FROM student_cards WHERE student_id = ? ORDER BY id DESC", [$id]));
        $requests = array_map(static fn($r) => RequestSerializer::row($r), Db::all("SELECT * FROM card_requests WHERE student_id = ? ORDER BY submitted_at DESC", [$id]));
<<<<<<< HEAD
        $logs = array_map([LogSerializer::class, 'row'], Db::all(
            "SELECT * FROM activity_logs
             WHERE (target_type = 'student' AND target_id = ?)
                OR (target_type = 'card' AND target_id IN (SELECT CAST(id AS CHAR) FROM student_cards WHERE student_id = ?))
             ORDER BY created_at DESC LIMIT 50",
            [(string)$id, $id]
        ));
=======
        $logs = array_map([LogSerializer::class, 'row'], Db::all("SELECT * FROM activity_logs WHERE (target_type='student' AND target_id=?) OR (target_type='card' AND target_id IN (SELECT CAST(id AS CHAR) FROM student_cards WHERE student_id=?)) ORDER BY created_at DESC LIMIT 50", [$id, $id]));
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
        Response::ok(['status' => $status, 'cards' => $cards, 'requests' => $requests, 'logs' => $logs]);
    }

    private static function scopedStudent(int $id): array
    {
        $s = StudentSerializer::one($id);
        if (!$s) Response::notFound('Student not found.');
        $scope = Auth::deptScope();
        if ($scope !== null && $s['deptId'] !== $scope) {
            Response::forbidden('Student is outside your department scope.');
        }
        return $s;
    }
}
