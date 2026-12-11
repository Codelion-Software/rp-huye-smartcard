<?php
declare(strict_types=1);

/* ============================================================
   RP HUYE SMARTCARD – API Front Controller
   Every request to /rp-huye-smartcard/api/* lands here.
   ============================================================ */

require_once __DIR__ . '/bootstrap.php';

$req = new Request();

/* ── CSRF on state-changing requests (skips login endpoints) ── */
$csrfExempt = [
    '/auth/admin/login', '/auth/student/login',
    '/auth/forgot-password', '/auth/reset-password',
    '/health', '/public/verify',
];
if (!in_array($req->path(), $csrfExempt, true) && in_array($req->method(), ['POST','PUT','PATCH','DELETE'], true)) {
    try {
        Guards::csrf($req);
    } catch (HttpError $e) {
        Response::error($e->getMessage(), $e->getCode());
    }
}

/* ── Build routes ── */
$r = new Router();

/* Health */
$r->get('/health', [AuthController::class, 'health']);

/* Auth */
$r->post('/auth/admin/login',    [AuthController::class, 'adminLogin']);
$r->post('/auth/student/login',  [AuthController::class, 'studentLogin']);
$r->post('/auth/logout',         [AuthController::class, 'logout']);
$r->get ('/auth/me',             [AuthController::class, 'me']);
$r->post('/auth/change-password',[AuthController::class, 'changePassword']);
$r->post('/auth/forgot-password',[AuthController::class, 'forgotPassword']);
$r->post('/auth/reset-password', [AuthController::class, 'resetPassword']);

/* Lookups (any authenticated) */
$r->get('/academics',                   [LookupController::class, 'academics']);
$r->post('/academics/years',            [LookupController::class, 'years']);
$r->post('/academics/years/{id}/set-current', fn(Request $req, string $id) => LookupController::setYear(['id'=>$id], $req));
$r->delete('/academics/{kind}/{id}',    fn(Request $req, string $kind, string $id) => LookupController::deleteAcademic(['kind'=>$kind,'id'=>$id], $req));
$r->post('/academics/levels',           [LookupController::class, 'createLevel']);
$r->post('/academics/intakes',          [LookupController::class, 'createIntake']);
$r->get ('/departments',                [LookupController::class, 'departments']);
$r->post('/departments',                [LookupController::class, 'createDepartment']);
$r->get ('/departments/{id}',           fn(Request $req, string $id) => LookupController::department(['id'=>$id], $req));
$r->put ('/departments/{id}',           fn(Request $req, string $id) => LookupController::updateDepartment(['id'=>$id], $req));
$r->delete('/departments/{id}',         fn(Request $req, string $id) => LookupController::deleteDepartment(['id'=>$id], $req));
$r->get ('/programmes',                 [LookupController::class, 'programmes']);
$r->post('/programmes',                 [LookupController::class, 'createProgramme']);
$r->get ('/programmes/{id}',            fn(Request $req, string $id) => LookupController::programme(['id'=>$id], $req));
$r->put ('/programmes/{id}',            fn(Request $req, string $id) => LookupController::updateProgramme(['id'=>$id], $req));
$r->delete('/programmes/{id}',          fn(Request $req, string $id) => LookupController::deleteProgramme(['id'=>$id], $req));
$r->get ('/roles',                      [LookupController::class, 'roles']);
$r->get ('/roles/permissions',          [LookupController::class, 'rolePermissions']);
$r->put ('/roles/permissions',          [LookupController::class, 'saveRolePermissions']);
$r->get ('/faq',                        [LookupController::class, 'faq']);
$r->get ('/settings',                   [LookupController::class, 'settings']);
$r->put ('/settings',                   [LookupController::class, 'updateSettings']);
$r->post('/settings/logo',              [LookupController::class, 'uploadLogo']);

/* Students (admin) */
$r->get ('/students/check-reg',         [StudentController::class, 'checkReg']);
$r->get ('/students',                   [StudentController::class, 'index']);
$r->post('/students',                   [StudentController::class, 'store']);
$r->get ('/students/{id}',              fn(Request $req, string $id) => StudentController::show(['id'=>$id], $req));
$r->post('/students/{id}',              fn(Request $req, string $id) => StudentController::update(['id'=>$id], $req));  // _method=PUT
$r->put ('/students/{id}',              fn(Request $req, string $id) => StudentController::update(['id'=>$id], $req));  // edit form sends _method=PUT
$r->patch('/students/{id}/status',      fn(Request $req, string $id) => StudentController::changeStatus(['id'=>$id], $req));
$r->delete('/students/{id}',            fn(Request $req, string $id) => StudentController::destroy(['id'=>$id], $req));
$r->get ('/students/{id}/history',      fn(Request $req, string $id) => StudentController::history(['id'=>$id], $req));

/* Cards */
$r->get ('/cards/verify/history',       [CardController::class, 'verifyHistory']);
$r->get ('/cards/verify',               [CardController::class, 'verify']);
$r->get ('/cards/bulk/eligible',        [CardController::class, 'eligible']);
$r->get ('/cards/batches',              [CardController::class, 'batches']);
$r->get ('/cards',                      [CardController::class, 'index']);
$r->post('/cards',                      [CardController::class, 'generate']);
$r->post('/cards/bulk',                 [CardController::class, 'bulk']);
$r->get ('/cards/{id}',                 fn(Request $req, string $id) => CardController::show(['id'=>$id], $req));
$r->patch('/cards/{id}/status',         fn(Request $req, string $id) => CardController::status(['id'=>$id], $req));
$r->post('/cards/{id}/replace',         fn(Request $req, string $id) => CardController::replace(['id'=>$id], $req));
$r->post('/cards/{id}/print-record',    fn(Request $req, string $id) => CardController::printRecord(['id'=>$id], $req));
$r->get ('/public/verify',              [CardController::class, 'publicVerify']);

/* Payments (admin + fees) */
$r->get ('/payments/fees',              [MiscController::class, 'fees']);
$r->put ('/payments/fees/{id}',         fn(Request $req, string $id) => MiscController::updateFee(['id'=>$id], $req));
$r->get ('/payments',                   [MiscController::class, 'payments']);
$r->post('/payments',                   [MiscController::class, 'recordPayment']);
$r->post('/payments/{id}/confirm',      fn(Request $req, string $id) => MiscController::confirmPayment(['id'=>$id], $req));

/* Card requests (admin) */
$r->get ('/card-requests',              [RequestController::class, 'index']);
$r->get ('/card-requests/{id}',         fn(Request $req, string $id) => RequestController::show(['id'=>$id], $req));
$r->patch('/card-requests/{id}/status', fn(Request $req, string $id) => RequestController::changeStatus(['id'=>$id], $req));

/* Student update requests (admin) */
$r->get ('/update-requests',            [RequestController::class, 'updates']);
$r->get ('/update-requests/{id}',       fn(Request $req, string $id) => RequestController::updateShow(['id'=>$id], $req));
$r->patch('/update-requests/{id}',      fn(Request $req, string $id) => RequestController::updateReview(['id'=>$id], $req));

/* Card info requests (admin) */
$r->get ('/card-info-requests',         [RequestController::class, 'cirIndex']);
$r->post('/card-info-requests',         [RequestController::class, 'cirStore']);
$r->get ('/card-info-requests/{id}',    fn(Request $req, string $id) => RequestController::cirShow(['id'=>$id], $req));
$r->patch('/card-info-requests/{id}',   fn(Request $req, string $id) => RequestController::cirReview(['id'=>$id], $req));

/* Notifications (admin) */
$r->post('/notifications',              [MiscController::class, 'sendNotification']);
$r->get ('/notifications',              [MiscController::class, 'notifications']);

/* Outbox */
$r->get ('/outbox',                     [MiscController::class, 'outbox']);

/* Support (admin) */
$r->get ('/support',                    [MiscController::class, 'support']);
$r->patch('/support/{id}',              fn(Request $req, string $id) => MiscController::supportUpdate(['id'=>$id], $req));
$r->post('/support/{id}/messages',      fn(Request $req, string $id) => MiscController::supportMessage(['id'=>$id], $req));

/* Reports */
$r->get ('/reports/dashboard',          [MiscController::class, 'dashboard']);
$r->get ('/reports/badges',             [MiscController::class, 'badges']);
$r->get ('/reports/export',             [MiscController::class, 'export']);
$r->get ('/reports/monthly-cards',       fn(Request $req) => Response::ok(ReportService::monthlyCards()));
$r->get ('/reports/students-by-department', fn(Request $req) => Response::ok(ReportService::studentsByDepartment()));
$r->get ('/reports/cards-by-status',    fn(Request $req) => Response::ok(ReportService::cardsByStatus()));
$r->get ('/reports/level-distribution', fn(Request $req) => Response::ok(ReportService::levelDistribution()));
$r->get ('/reports/requests-by-type',   fn(Request $req) => Response::ok(ReportService::requestsByType()));

/* Activity logs */
$r->get ('/logs',                       [MiscController::class, 'logs']);

/* Admin users */
$r->get ('/admin-users',                [MiscController::class, 'adminUsers']);
$r->post('/admin-users',                [MiscController::class, 'createAdminUser']);
$r->put ('/admin-users/{id}',           fn(Request $req, string $id) => MiscController::updateAdminUser(['id'=>$id], $req));
$r->patch('/admin-users/{id}/status',   fn(Request $req, string $id) => MiscController::adminUserStatus(['id'=>$id], $req));
$r->post('/admin-users/{id}/reset-password', fn(Request $req, string $id) => MiscController::resetAdminPassword(['id'=>$id], $req));

/* Student self-service (/me/*) */
$r->get ('/me/dashboard',               [MeController::class, 'dashboard']);
$r->get ('/me/profile',                 [MeController::class, 'profile']);
$r->get ('/me/card',                    [MeController::class, 'card']);
$r->post('/me/card/print-record',       [MeController::class, 'printRecord']);
$r->post('/me/change-password',         [MeController::class, 'changePassword']);
$r->get ('/me/counts',                  [MeController::class, 'counts']);
$r->get ('/me/notification-prefs',      [MeController::class, 'notificationPrefs']);
$r->put ('/me/notification-prefs',      [MeController::class, 'updateNotificationPrefs']);
$r->get ('/me/notifications',           [MeController::class, 'notifications']);
$r->get ('/me/notifications/unread-count', [MeController::class, 'unreadCount']);
$r->post('/me/notifications/{id}/read', fn(Request $req, string $id) => MeController::markRead(['id'=>$id], $req));
$r->post('/me/notifications/read-all',  [MeController::class, 'markAllRead']);
$r->get ('/me/messages',                [MeController::class, 'messages']);
$r->get ('/me/payments',                [MeController::class, 'payments']);
$r->post('/me/payments',                [MeController::class, 'pay']);
$r->get ('/me/card-requests',           [MeController::class, 'cardRequests']);
$r->post('/me/card-requests',           [MeController::class, 'createCardRequest']);
$r->get ('/me/card-requests/{id}',      fn(Request $req, string $id) => MeController::cardRequest(['id'=>$id], $req));
$r->get ('/me/update-requests',         [MeController::class, 'updateRequests']);
$r->post('/me/update-requests',         [MeController::class, 'createUpdateRequest']);
$r->get ('/me/card-info-requests',      [MeController::class, 'cirList']);
$r->post('/me/card-info-requests/{id}/respond', fn(Request $req, string $id) => MeController::cirRespond(['id'=>$id], $req));
$r->get ('/me/support',                 [MeController::class, 'support']);
$r->post('/me/support',                 [MeController::class, 'createSupport']);
$r->post('/me/support/{id}/messages',   fn(Request $req, string $id) => MeController::supportMessage(['id'=>$id], $req));

/* Dispatch */
try {
    $r->dispatch($req);
} catch (HttpError $e) {
    Response::json(null, $e->getCode() ?: 400, [], $e->errors, $e->getMessage());
} catch (Throwable $e) {
    $dir = __DIR__ . '/storage/logs';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    @file_put_contents($dir . '/error.log', sprintf("[%s] %s: %s in %s:%d\n%s\n", date('c'), get_class($e), $e->getMessage(), $e->getFile(), $e->getLine(), $e->getTraceAsString()), FILE_APPEND);
    if (!Env::isProd()) {
        Response::error($e->getMessage() . ' (in ' . basename($e->getFile()) . ':' . $e->getLine() . ')', 500);
    }
    Response::error('An internal error occurred.', 500);
}
