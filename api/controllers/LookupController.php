<?php
declare(strict_types=1);

/** Lookups + structure: academics, departments, programmes, roles, fees, FAQ, settings. */

final class LookupController
{
    /* GET /academics (Any) – same shape as SEED_ACADEMICS */
    public static function academics(Request $req): never
    {
        Guards::auth();
        $years = array_map(static fn($y) => [
            'id' => (int)$y['id'], 'label' => $y['label'],
            'current' => (int)$y['is_current'] === 1,
            'startDate' => $y['start_date'], 'endDate' => $y['end_date'],
        ], Db::all("SELECT * FROM academic_years ORDER BY id"));
        $semesters = array_map(static fn($s) => [
            'id' => (int)$s['id'], 'name' => $s['name'], 'months' => $s['months_desc'] ?? '',
        ], Db::all("SELECT * FROM semesters ORDER BY sort_order"));
        $levels = array_map(static fn($l) => [
            'id' => (int)$l['id'], 'name' => $l['full_name'], 'shortName' => $l['short_name'],
        ], Db::all("SELECT * FROM academic_levels ORDER BY sort_order"));
        $intakes = array_map(static fn($i) => $i['label'], Db::all("SELECT label FROM intakes ORDER BY sort_order"));
        Response::ok([
            'years' => $years, 'semesters' => $semesters, 'levels' => $levels,
            'intakes' => $intakes,
            'statuses' => ['Active', 'Inactive', 'Suspended', 'Graduated', 'Deferred', 'Withdrawn'],
            'requestTypes' => array_map(static fn($t) => ['code' => $t['code'], 'label' => $t['label']], Db::all("SELECT * FROM card_request_types ORDER BY id")),
        ]);
    }

    /* CRUD for academic entities */
    public static function years(Request $req): never
    {
        Guards::permission('manage-academics');
        match ($req->method()) {
            'POST' => self::createYear($req),
            default => Response::error('Method not handled.', 405),
        };
    }

    private static function createYear(Request $req): never
    {
        $b = $req->body();
        Validator::throwIfInvalid($b, ['label' => 'required max:20', 'startDate' => 'date', 'endDate' => 'date']);
        $startDate = !empty($b['startDate']) ? $b['startDate'] : null;
        $endDate = !empty($b['endDate']) ? $b['endDate'] : null;
        if ($startDate && $endDate && $endDate < $startDate) {
            throw new HttpError('End date must be on or after the start date.', 422, ['endDate' => 'Invalid date range.']);
        }
        $isCurrent = filter_var($b['isCurrent'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (Db::val("SELECT COUNT(*) FROM academic_years WHERE label = ?", [$b['label']])) {
            throw new HttpError('Academic year already exists.', 409, ['label' => 'Duplicate.']);
        }
        $id = Db::tx(function () use ($b, $startDate, $endDate, $isCurrent) {
            if ($isCurrent) Db::q("UPDATE academic_years SET is_current = 0");
            Db::q("INSERT INTO academic_years (label, start_date, end_date, is_current) VALUES (?,?,?,?)",
                [$b['label'], $startDate, $endDate, (int)$isCurrent]);
            $id = (int)Db::pdo()->lastInsertId();
            if ($isCurrent) {
                Db::q("INSERT INTO system_settings (setting_key, setting_val, description, updated_by)
                       VALUES ('current_year_id', ?, 'FK value for academic_years.id currently active', ?)
                       ON DUPLICATE KEY UPDATE setting_val = VALUES(setting_val), updated_by = VALUES(updated_by)",
                    [(string)$id, Auth::id()]);
            }
            return $id;
        });
        ActivityLogger::log('Academic Year Created', 'academic', (string)$id, (string)$b['label']);
        Response::created(['id' => $id], 'Academic year created.');
    }

    public static function setYear(array $params, Request $req): never
    {
        Guards::permission('manage-academics');
        $id = (int)$params['id'];
        if (!Db::val("SELECT COUNT(*) FROM academic_years WHERE id = ?", [$id])) Response::notFound('Year not found.');
        Db::tx(function () use ($id) {
            Db::q("UPDATE academic_years SET is_current = 0");
            Db::q("UPDATE academic_years SET is_current = 1 WHERE id = ?", [$id]);
            Db::q("INSERT INTO system_settings (setting_key, setting_val, description) VALUES ('current_year_id', ?, 'FK value for academic_years.id currently active')
                   ON DUPLICATE KEY UPDATE setting_val = VALUES(setting_val)", [(string)$id]);
        });
        ActivityLogger::log('Current Academic Year Set', 'academic', (string)$id, (string)$id);
        Response::ok(null, 'Current academic year updated.');
    }

    public static function createLevel(Request $req): never
    {
        Guards::permission('manage-academics');
        $b = $req->body();
        Validator::throwIfInvalid($b, ['shortName' => 'required max:10', 'name' => 'required max:80']);
        Db::q("INSERT INTO academic_levels (short_name, full_name, sort_order) VALUES (?,?, (SELECT COALESCE(MAX(sort_order),0)+1 FROM academic_levels))", [$b['shortName'], $b['name']]);
        Response::created(['id' => (int)Db::pdo()->lastInsertId()], 'Level created.');
    }

    public static function createIntake(Request $req): never
    {
        Guards::permission('manage-academics');
        $b = $req->body();
        Validator::throwIfInvalid($b, ['label' => 'required max:40']);
        if (Db::val("SELECT COUNT(*) FROM intakes WHERE label = ?", [$b['label']])) {
            throw new HttpError('Intake already exists.', 409, ['label' => 'Duplicate.']);
        }
        Db::q("INSERT INTO intakes (label, sort_order) VALUES (?, (SELECT COALESCE(MAX(sort_order),0)+1 FROM (SELECT sort_order FROM intakes) x))", [$b['label']]);
        $id = (int)Db::pdo()->lastInsertId();
        ActivityLogger::log('Intake Created', 'academic', (string)$id, (string)$b['label']);
        Response::created(['id' => $id], 'Intake created.');
    }

    public static function deleteAcademic(array $params, Request $req): never
    {
        Guards::permission('manage-academics');
        [$kind, $id] = [$params['kind'], (int)$params['id']];
        $table = match ($kind) {
            'years' => 'academic_years', 'levels' => 'academic_levels', 'intakes' => 'intakes', 'semesters' => 'semesters',
            default => throw new HttpError('Unknown kind.', 400),
        };
        $inUse = match ($kind) {
            'years' => (int)Db::val("SELECT COUNT(*) FROM students WHERE academic_year_id = ?", [$id]),
            'levels' => (int)Db::val("SELECT COUNT(*) FROM students WHERE level_id = ?", [$id]),
            'intakes' => (int)Db::val("SELECT COUNT(*) FROM students WHERE intake_id = ?", [$id]),
            'semesters' => (int)Db::val("SELECT COUNT(*) FROM students WHERE semester_id = ?", [$id]),
        };
        if ($inUse) throw new HttpError('Cannot delete: in use by students.', 409);
        Db::q("DELETE FROM `$table` WHERE id = ?", [$id]);
        Response::ok(null, 'Deleted.');
    }

    public static function createIntakeReal(Request $req): never
    {
        Response::notFound();
    }

    /* Departments */
    public static function departments(Request $req): never
    {
        Guards::auth();
        $rows = Db::all("SELECT * FROM departments ORDER BY code");
        $out = array_map(static fn($d) => DeptSerializer::row($d), $rows);
        Response::ok($out);
    }

    public static function department(array $params, Request $req): never
    {
        Guards::auth();
        $d = Db::one("SELECT * FROM departments WHERE id = ?", [(int)$params['id']]);
        if (!$d) Response::notFound('Department not found.');
        Response::ok(DeptSerializer::row($d));
    }

    public static function createDepartment(Request $req): never
    {
        Guards::permission('manage-departments');
        $b = $req->body();
        Validator::throwIfInvalid($b, ['code' => 'required max:10', 'name' => 'required max:150', 'status' => 'required in:active,inactive']);
        if (Db::val("SELECT COUNT(*) FROM departments WHERE code = ?", [$b['code']])) {
            throw new HttpError('Department code already exists.', 409, ['code' => 'Duplicate.']);
        }
        Db::q("INSERT INTO departments (code, name, hod_name, description, status) VALUES (?,?,?,?,?)",
            [$b['code'], $b['name'], $b['hod'] ?? null, $b['description'] ?? null, $b['status']]);
        $id = (int)Db::pdo()->lastInsertId();
        ActivityLogger::log('Department Created', 'department', (string)$id, $b['code'] . ' – ' . $b['name']);
        Response::created(DeptSerializer::row(Db::one("SELECT * FROM departments WHERE id = ?", [$id]) ?? []), 'Department created.');
    }

    public static function updateDepartment(array $params, Request $req): never
    {
        Guards::permission('manage-departments');
        $id = (int)$params['id'];
        $d = Db::one("SELECT * FROM departments WHERE id = ?", [$id]);
        if (!$d) Response::notFound('Department not found.');
        $b = $req->body();
        Validator::throwIfInvalid($b, ['name' => 'required max:150']);
        if (isset($b['code']) && $b['code'] !== $d['code'] && Db::val("SELECT COUNT(*) FROM departments WHERE code = ? AND id != ?", [$b['code'], $id])) {
            throw new HttpError('Department code already exists.', 409, ['code' => 'Duplicate.']);
        }
        Db::q("UPDATE departments SET code=?, name=?, hod_name=?, description=?, status=? WHERE id=?",
            [$b['code'] ?? $d['code'], $b['name'], $b['hod'] ?? $d['hod_name'], $b['description'] ?? $d['description'], $b['status'] ?? $d['status'], $id]);
        ActivityLogger::log('Department Updated', 'department', (string)$id, $b['name']);
        Response::ok(DeptSerializer::row(Db::one("SELECT * FROM departments WHERE id = ?", [$id]) ?? []), 'Department updated.');
    }

    public static function deleteDepartment(array $params, Request $req): never
    {
        Guards::permission('manage-departments');
        $id = (int)$params['id'];
        if ((int)Db::val("SELECT COUNT(*) FROM programmes WHERE department_id = ?", [$id])) {
            throw new HttpError('Department has programmes and cannot be deleted.', 409);
        }
        if ((int)Db::val("SELECT COUNT(*) FROM students WHERE department_id = ?", [$id])) {
            throw new HttpError('Department has students and cannot be deleted.', 409);
        }
        $d = Db::one("SELECT * FROM departments WHERE id = ?", [$id]);
        Db::q("DELETE FROM departments WHERE id = ?", [$id]);
        ActivityLogger::log('Department Deleted', 'department', (string)$id, ($d['code'] ?? '') . ' – ' . ($d['name'] ?? ''));
        Response::ok(null, 'Department deleted.');
    }

    /* Programmes */
    public static function programmes(Request $req): never
    {
        Guards::auth();
        $args = [];
        $cond = '1=1';
        if ($d = $req->int('departmentId')) { $cond .= ' AND p.department_id = ?'; $args[] = $d; }
        $rows = Db::all("SELECT p.* FROM programmes p WHERE $cond ORDER BY p.code", $args);
        Response::ok(array_map(static fn($p) => ProgSerializer::row($p), $rows));
    }

    public static function programme(array $params, Request $req): never
    {
        Guards::auth();
        $p = Db::one("SELECT * FROM programmes WHERE id = ?", [(int)$params['id']]);
        if (!$p) Response::notFound('Programme not found.');
        Response::ok(ProgSerializer::row($p));
    }

    public static function createProgramme(Request $req): never
    {
        Guards::permission('manage-programmes');
        $b = $req->body();
        Validator::throwIfInvalid($b, [
            'code' => 'required max:10', 'name' => 'required max:200',
            'departmentId' => 'required int fk:departments,id',
        ]);
        if (Db::val("SELECT COUNT(*) FROM programmes WHERE code = ?", [$b['code']])) {
            throw new HttpError('Programme code already exists.', 409, ['code' => 'Duplicate.']);
        }
        Db::q("INSERT INTO programmes (code, name, department_id, duration_years, level, status) VALUES (?,?,?,?,?,?)",
            [$b['code'], $b['name'], (int)$b['departmentId'], (int)($b['duration'] ?? 2), $b['level'] ?? null, $b['status'] ?? 'active']);
        $id = (int)Db::pdo()->lastInsertId();
        ActivityLogger::log('Programme Created', 'department', (string)$id, $b['code'] . ' – ' . $b['name']);
        Response::created(ProgSerializer::row(Db::one("SELECT * FROM programmes WHERE id = ?", [$id]) ?? []), 'Programme created.');
    }

    public static function updateProgramme(array $params, Request $req): never
    {
        Guards::permission('manage-programmes');
        $id = (int)$params['id'];
        $p = Db::one("SELECT * FROM programmes WHERE id = ?", [$id]);
        if (!$p) Response::notFound('Programme not found.');
        $b = $req->body();
        Validator::throwIfInvalid($b, ['name' => 'required max:200']);
        Db::q("UPDATE programmes SET code=?, name=?, department_id=?, duration_years=?, level=?, status=? WHERE id=?",
            [$b['code'] ?? $p['code'], $b['name'], (int)($b['departmentId'] ?? $p['department_id']),
             (int)($b['duration'] ?? $p['duration_years']), $b['level'] ?? $p['level'], $b['status'] ?? $p['status'], $id]);
        ActivityLogger::log('Programme Updated', 'department', (string)$id, $b['name']);
        Response::ok(ProgSerializer::row(Db::one("SELECT * FROM programmes WHERE id = ?", [$id]) ?? []), 'Programme updated.');
    }

    public static function deleteProgramme(array $params, Request $req): never
    {
        Guards::permission('manage-programmes');
        $id = (int)$params['id'];
        if ((int)Db::val("SELECT COUNT(*) FROM students WHERE programme_id = ?", [$id])) {
            throw new HttpError('Programme has students and cannot be deleted.', 409);
        }
        $p = Db::one("SELECT * FROM programmes WHERE id = ?", [$id]);
        Db::q("DELETE FROM programmes WHERE id = ?", [$id]);
        ActivityLogger::log('Programme Deleted', 'department', (string)$id, ($p['code'] ?? '') . ' – ' . ($p['name'] ?? ''));
        Response::ok(null, 'Programme deleted.');
    }

    /* Roles list (for admin dropdowns) */
    public static function roles(Request $req): never
    {
        Guards::auth();
        $rows = Db::all("SELECT id, code, label, is_admin FROM roles ORDER BY id");
        Response::ok(array_map(static fn($r) => [
            'id' => (int)$r['id'], 'code' => $r['code'], 'label' => $r['label'], 'isAdmin' => (int)$r['is_admin'] === 1,
        ], $rows));
    }

    public static function rolePermissions(Request $req): never
    {
        Guards::permission('assign-roles');
        $roles = Db::all("SELECT id, code, label FROM roles WHERE is_admin = 1 AND code <> 'super-admin' ORDER BY id");
        $permissions = Db::all("SELECT code, label FROM permissions ORDER BY id");
        $roleIds = array_column($roles, 'id');
        $assigned = [];
        if ($roleIds) {
            $placeholders = implode(',', array_fill(0, count($roleIds), '?'));
            foreach (Db::all(
                "SELECT r.code AS role_code, p.code AS permission_code
                 FROM role_permissions rp
                 JOIN roles r ON r.id = rp.role_id
                 JOIN permissions p ON p.id = rp.permission_id
                 WHERE r.id IN ($placeholders)",
                $roleIds
            ) as $row) {
                $assigned[$row['role_code']][] = $row['permission_code'];
            }
        }
        Response::ok([
            'roles' => array_map(static fn($role) => [
                'code' => $role['code'],
                'label' => $role['label'],
                'permissionCodes' => $assigned[$role['code']] ?? [],
            ], $roles),
            'permissions' => array_map(static fn($permission) => [
                'code' => $permission['code'],
                'label' => $permission['label'],
            ], $permissions),
        ]);
    }

    public static function saveRolePermissions(Request $req): never
    {
        Guards::permission('assign-roles');
        $body = $req->json();
        $editableRoles = Db::all("SELECT id, code, label FROM roles WHERE is_admin = 1 AND code <> 'super-admin' ORDER BY id");
        $rolesByCode = [];
        foreach ($editableRoles as $role) $rolesByCode[$role['code']] = $role;

        if (!isset($body['roles']) || !is_array($body['roles']) || count($body['roles']) !== count($rolesByCode)) {
            throw new HttpError('Submit permissions for every editable administrator role.', 422);
        }

        $allPermissions = Db::all("SELECT id, code FROM permissions");
        $permissionsByCode = [];
        foreach ($allPermissions as $permission) $permissionsByCode[$permission['code']] = (int)$permission['id'];

        $submitted = [];
        foreach ($body['roles'] as $entry) {
            if (!is_array($entry) || !isset($entry['code']) || !is_string($entry['code']) ||
                !isset($rolesByCode[$entry['code']]) || isset($submitted[$entry['code']]) ||
                !isset($entry['permissionCodes']) || !is_array($entry['permissionCodes'])) {
                throw new HttpError('Invalid role permissions payload.', 422);
            }
            $codes = [];
            foreach ($entry['permissionCodes'] as $code) {
                if (!is_string($code) || !isset($permissionsByCode[$code])) {
                    throw new HttpError('Unknown permission code.', 422);
                }
                $codes[] = $code;
            }
            $codes = array_values(array_unique($codes));
            sort($codes);
            $submitted[$entry['code']] = $codes;
        }
        if (count($submitted) !== count($rolesByCode)) {
            throw new HttpError('Submit permissions for every editable administrator role.', 422);
        }

        $roleIds = array_column($editableRoles, 'id');
        $placeholders = implode(',', array_fill(0, count($roleIds), '?'));
        $current = [];
        if ($roleIds) {
            foreach (Db::all(
                "SELECT r.code AS role_code, p.code AS permission_code
                 FROM role_permissions rp
                 JOIN roles r ON r.id = rp.role_id
                 JOIN permissions p ON p.id = rp.permission_id
                 WHERE r.id IN ($placeholders)",
                $roleIds
            ) as $row) {
                $current[$row['role_code']][] = $row['permission_code'];
            }
        }

        $changed = [];
        foreach ($submitted as $code => $codes) {
            $oldCodes = $current[$code] ?? [];
            sort($oldCodes);
            if ($codes !== $oldCodes) $changed[] = $code;
        }
        if (!$changed) Response::ok(null, 'Permissions are already up to date.');

        Db::tx(function () use ($changed, $submitted, $rolesByCode, $permissionsByCode) {
            foreach ($changed as $roleCode) {
                $roleId = (int)$rolesByCode[$roleCode]['id'];
                Db::q("DELETE FROM role_permissions WHERE role_id = ?", [$roleId]);
                foreach ($submitted[$roleCode] as $permissionCode) {
                    Db::q("INSERT INTO role_permissions (role_id, permission_id) VALUES (?,?)",
                        [$roleId, $permissionsByCode[$permissionCode]]);
                }
            }
        });

        ActivityLogger::log('Role Permissions Updated', 'role', '', implode(', ', $changed));
        $changedPlaceholders = implode(',', array_fill(0, count($changed), '?'));
        $users = Db::all(
            "SELECT u.email, p.name, r.label
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN admin_profiles p ON p.user_id = u.id
             WHERE u.is_active = 1 AND u.id <> ? AND r.code IN ($changedPlaceholders)",
            array_merge([Auth::id()], $changed)
        );
        foreach ($users as $user) {
            OutboxService::queueEmail(null, (string)$user['email'], 'Your SmartCard access permissions changed',
                ['Permissions for your ' . $user['label'] . ' role were updated by an administrator. Your access reflects the new permissions now.'],
                'Hello ' . ($user['name'] ?: $user['email']) . ',');
        }
        Response::ok(null, 'Permissions updated. Affected users have been notified.');
    }

    /* FAQ */
    public static function faq(Request $req): never
    {
        Guards::auth();
        $rows = Db::all("SELECT id, question, answer, sort_order FROM faq_items WHERE is_active = 1 ORDER BY sort_order");
        Response::ok(array_map(static fn($r) => [
            'id' => (int)$r['id'], 'question' => $r['question'], 'answer' => $r['answer'],
        ], $rows));
    }

    /* Settings */
    public static function settings(Request $req): never
    {
        Guards::auth();
        Response::ok(SettingsSerializer::all());
    }

    public static function updateSettings(Request $req): never
    {
        Guards::permission('manage-settings');
        $b = $req->json();
        /* camelCase client keys → snake_case setting keys */
        $camelToKey = array_flip([
            'college_name' => 'collegeName', 'college_short' => 'collegeShort',
            'address' => 'address', 'po_box' => 'poBox', 'email' => 'email',
            'website' => 'website', 'phone' => 'phone', 'current_year_id' => 'currentYearId',
            'card_validity_months' => 'cardValidity', 'motto' => 'motto',
            'principal_name' => 'principalName', 'logo_path' => 'logoPath',
        ]);
        $applied = 0;
        foreach ($b as $k => $v) {
            $key = $camelToKey[$k] ?? null;
            if (!$key) continue;
            Db::q("INSERT INTO system_settings (setting_key, setting_val, updated_by) VALUES (?,?,?) ON DUPLICATE KEY UPDATE setting_val = VALUES(setting_val), updated_by = VALUES(updated_by)",
                [$key, (string)$v, Auth::id()]);
            $applied++;
        }
        ActivityLogger::log('Settings Updated', 'system', 'settings', $applied . ' keys updated');
        Response::ok(SettingsSerializer::all(), 'Settings updated.');
    }

    public static function uploadLogo(Request $req): never
    {
        Guards::permission('manage-settings');
        $f = $req->file('logo');
        if (!$f) throw new HttpError('No file uploaded (field name: logo).', 422);
        $path = Uploader::store($f, 'branding', 'logo');
        Db::q("INSERT INTO system_settings (setting_key, setting_val, updated_by) VALUES ('logo_path', ?, ?)
               ON DUPLICATE KEY UPDATE setting_val = VALUES(setting_val)", [$path, Auth::id()]);
        ActivityLogger::log('Logo Updated', 'system', 'logo', $path);
        Response::ok(['logoPath' => $path], 'Logo updated.');
    }
}
