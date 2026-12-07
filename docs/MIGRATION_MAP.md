# RP Huye SmartCard — Migration Map (Phase 0 Audit)

Page-by-page mapping of the localStorage prototype (`js/storage.js`) to the new PHP/MySQL REST API.
Base path: `/rp-huye-smartcard/api`. All responses use the camelCase shapes from `storage.js` (see §"Entity shapes").

**Counts verified in the audit:** 23 admin pages (`/admin/*.html`), 11 student pages (`/student/*.html`), plus `index.html` (login, not a registration page — no self-registration form exists). The prompt's "15 admin / 7 student" split does not match the repo; the actual split is 23/11 (24 counting `index.html`), all covered below.

---

## Entity shapes (old field → new field)

IDs move from strings (`STU001`, `D001`) to integers. Human codes (`regNo`, `cardNo`, `refNo`, `verifyRef`) keep their formats. Joined display labels are computed server-side (the prototype computed them client-side with helpers).

| Prototype (localStorage) | API / DB | Notes |
|---|---|---|
| `id: 'STU001'` | `id` (int, `students.id`) | |
| `regNo` | `regNo` (`students.reg_no`) | `^\d{2}RP\d{5}$` |
| `firstName/middleName/lastName` | `first_name/middle_name/last_name` | |
| `fullName` | computed | `first [middle] last` |
| `gender, dob, nationality, email, phone, address` | same columns | |
| `deptId: 'D001'` | `deptId` (int) + `deptName` | |
| `progId: 'P001'` | `progId` (int) + `progName`, `progCode` | |
| `level: 'L6Y1'` | `levelId` (int) + `levelName`, `levelShort` | prototype stored the short code |
| `academicYear: 'AY004'` | `academicYearId` (int) + `yearLabel` | |
| `semester: 'S1'` | `semesterId` (int) | |
| `intake: 'August 2025'` | `intakeId` (int) + `intake` label | |
| `admissionDate/graduationDate/status/sponsorship` | same | student status enum is Capitalized |
| `photo` (dataURL/pravatar URL) | `photo_url` → `photo` (URL) | absolute URLs passed through |
| `emergencyName/emergencyPhone` | `emergency_name/emergency_phone` | |
| `cardStatus` | `students.card_status` | synced by CardService |
| card `id: 'CARD0001'` | `id` (int) | |
| card `cardNo` (`RP-H-YYYY-NNNNN`) | `student_cards.card_no` | server-generated sequence |
| card `verifyRef` (`VRF-…`) | `student_cards.verify_ref` | server-generated, `random_bytes` |
| card `status` (`active`…) | `student_cards.status` | no `'none'` value on cards |
| card `generatedBy: 'ADM001'` | `generated_by` (int user id) + serialized `generatedByName` | |
| card `printedAt` | `printed_at` | also written per print record |
| card `replacedBy` | `replaced_by_id` (on the OLD card, pointing to the NEW card) | see DECISIONS D3 |
| request `id/refNo/type/reason/description/status` | `card_requests` (`request_type_id` → serialized `type` code) | `type` serialized as the code (`lost`), plus `typeLabel` |
| request `supportDoc` | `support_doc_url` | upload path |
| update `changes: {phone…}` | one `student_update_field_changes` row per field | `field_name` = camelCase key |
| update `photo` (dataURL) | `student_update_photos.photo_url` | |
| payment `type` (`new-card`/`replacement`) | `fee_type_id` → serialized `type` code + `amount` | |
| payment `method` (`'MTN MoMo'`) | `payment_method_id` → serialized `method` code (`mtn-momo`) + `methodLabel` | |
| payment `usedForCard: 'CARD0001'` | `used_for_card_id` (int) | |
| notif `targetType: 'all'|'student'|'dept'|'year'` | `target_type` — **no `year` type in DB** | see DECISIONS D9 |
| notif `readBy: [ids]` | `notification_recipients` rows (upsert on read) | read state resolved at read time |
| outbox msg `lines[]/greeting/footer` | `body` (rendered HTML/plain text) | |
| log `adminId/adminName` | `user_id` + `user_name` snapshot | |
| log `target` (free text) | `target_type` + `target_id` + `target_label` | |
| log `category` | derived from `target_type` | |
| settings `collegeName`… | `system_settings` keys `college_name`… | camelCase in serializer |
| admin user `id:'ADM001', role, roleLabel, password (PLAINTEXT)` | `users` + `admin_profiles`, bcrypt hash | password never serialized |
| student login by `regNo` | `users` row with `student_id` | |
| `newId(prefix)` (Date.now-based) | server-generated ids/refs | client id generation removed |
| ref formats `CREQ-/SIR-/CIR-/RCP-/BATCH-` | NumberGenerator, race-safe | |
| `Storage.getDeptName()/getProgName()/getLevelName()/getYearLabel()` | `Lookups` cache + joined labels in serializers | |

localStorage keys to eliminate: `rp_students, rp_departments, rp_programmes, rp_academics, rp_cards, rp_card_requests, rp_notifications, rp_activity_log, rp_settings, rp_current_user, rp_admin_users, rp_student_updates, rp_card_payments, rp_message_outbox, rp_card_info_req, rp_seeded` (plus UI-state keys `sidebar_collapsed`, `sp_nav_*`, `sp_sidebar_collapsed`, `dept_view`, `verify_history` which may stay — they are UI preferences, not data).

---

## Admin pages (23)

| Page | Reads (Storage) | Writes | Replacing endpoint(s) |
|---|---|---|---|
| dashboard.html | getStudents, getCards, getRequests, getCardByStudent, getStudentUpdates, getPayments, getDepts, getLog, getAcademics | resetDemoData (Storage.reset) | `GET /reports/dashboard` (one call: totals + charts + recent + pending + activity + payment-status join). **Trend chart is hard-coded demo data** → `GET /reports/monthly-cards`. Remove/reset the reset-data button (dev-only or removed). |
| students.html | getStudents, getDepts, getAcademics, getCardByStudent, getStudent, dept/prog/level/year helpers | deleteStudent + addLog | `GET /students` (search/department/programme/level/year/status/cardStatus + page/sort — server-side), `GET /students/check-reg?regNo=`, `DELETE /students/{id}` (409 if dependents), `GET /reports/export?type=students` replaces exportStudentsCSV |
| add-student.html | getAcademics, getDepts, getProgs, getStudentByReg, getStudent (edit ?edit=) | addStudent / updateStudent + addLog; photo as FileReader dataURL | `GET /academics`, `GET /departments`, `GET /programmes?departmentId=`, `POST /students` (multipart, photo file), `POST /students/{id}` `_method=PUT`, `GET /students/check-reg` |
| student-details.html | getStudent, getCardByStudent, getRequests, getLog, lookups | updateStudent (status), updateCard (deactivate/reactivate), addLog | `GET /students/{id}`, `GET /students/{id}/history` (requests+card+log tabs), `PATCH /students/{id}/status`, `PATCH /cards/{id}/status`; card render data from `GET /me/card`-equivalent admin payload (`GET /cards?studentId=` or `GET /cards/{id}`) |
| departments.html | getDepts, getStudents, getProgs, getDept, getLevelName; `dept_view` UI key | deleteDept | `GET /departments` (returns `studentCount`, `programmeCount` — computed), `DELETE /departments/{id}` (409 if dependents) |
| add-department.html | getDept (edit), getDepts | addDept / updateDept + addLog | `POST /departments`, `PUT /departments/{id}` |
| programmes.html | getDepts, getProgs, getStudents (counts) | deleteProg | `GET /programmes?departmentId=`, `DELETE /programmes/{id}` (409 if students) |
| add-programme.html | getDepts, getProg (edit) | addProg / updateProg + addLog | `POST /programmes`, `PUT /programmes/{id}` |
| academics.html | getAcademics, getStudents (counts) | saveAcademics (delete year/level/intake, set current year) | `GET /academics`, `DELETE /academics/{years|levels|intakes}/{id}`, `POST /academics/years/{id}/set-current` |
| add-academic-year.html | getAcademics | saveAcademics push + addLog | `POST /academics/years` |
| add-level.html | getAcademics | push level | `POST /academics/levels` |
| add-intake.html | getAcademics | push intake | `POST /academics/intakes` |
| activity-logs.html | getLog | none | `GET /logs` (search, userId, action, category, from, to, page) + server-side pagination. Export via `GET /reports/export?type=logs` (new; see DECISIONS D14) |
| notifications.html | getNotifications, getDeptName, getStudent, getAdminUsers | none | `GET /notifications` (with recipientCount / readCount) |
| compose-notification.html | getDepts, getStudents | Notifications.send → addNotification + addLog + Mailer fan-out | `POST /notifications` (server fans out in-app notification + outbox queue) |
| reports.html | getStudents, getCards, getRequests, getDepts, getProgs, getAcademics | none | `GET /reports/*` datasets + `GET /reports/export?type=…&format=csv` |
| card-management.html | getStudents (search), getStudent, getCards, getCard, getCardByStudent, lookups | updateCard(replaced/active/deactivated/printedAt), addCard, updateStudent(cardStatus), addLog, Mailer.cardReady | `POST /cards` (CardService: payment check, number gen, QR, sync, notify, log), `GET /cards` (filters+search+page), `GET /cards/{id}`, `PATCH /cards/{id}/status`, `POST /cards/{id}/replace`, `POST /cards/{id}/print-record`; client `Math.random()` cardNo and `QRGen.makeVerifyRef` removed |
| bulk-generation.html | getDepts/getProgs/getAcademics, getStudents, getCardByStudent | per-student addCard/updateCard, addLog | `GET /cards/bulk/eligible`, `POST /cards/bulk` (creates batch, per-student results), `GET /cards/batches` |
| card-requests.html | getRequests, getStudent, getCardByStudent, lookups | updateRequest (status/reviewedBy/adminResponse), addLog | `GET /card-requests` (filters+search+page), `PATCH /card-requests/{id}/status` (writes history + notification + outbox + log), CSV export |
| card-info-requests.html | getCardInfoRequests, getStudents (search), getStudent, getDepts | addCardInfoRequest, updateCardInfoRequest (approve→apply to student), Notifications.send, Mailer, addLog | `POST /card-info-requests`, `GET /card-info-requests`, `PATCH /card-info-requests/{id}`; approval writes `linked_sur_id` + field changes and reuses the update-approval path |
| student-updates.html | getStudentUpdates, getStudent, getDepts, getAdminUsers | applyStudentUpdate, updateStudentUpdate, addNotification, Mailer.infoUpdateResult, addLog | `GET /update-requests`, `PATCH /update-requests/{id}` (applies whitelisted fields transactionally) |
| settings.html | getSettings, getCurrentUser, getAdminUsers | saveSettings, role mutation via `Storage.set('rp_admin_users')`, resetDemoData | `GET /settings`, `PUT /settings` (manage-settings), `POST /settings/logo`, `GET/PUT/PATCH /admin-users/*` (assign-roles); role tab to use real admin-users endpoints |
| qr-verification.html | getCards, getCardByRef, getStudent, lookups; sessionStorage history | sessionStorage verify_history (client-only, may stay) | `GET /cards/verify?ref=|regNo=|cardNo=` (any admin; logs scan, judges validity incl. date-based expiry) |

## Student pages (11) — all use `Auth.requireStudent()` + `StudentLayout.init(key)`; every endpoint is under `/me`

| Page | Reads | Writes | Replacing endpoint(s) |
|---|---|---|---|
| dashboard.html | getStudent, lookups, getCardByStudent, getRequests, Notifications.getForUser, markNotifRead | markNotifRead | `GET /me/dashboard` (summary+card+unread+latest request), `POST /me/notifications/{id}/read` |
| my-card.html | getStudent, getCardByStudent, hasValidPayment | none (downloads gated client-side) | `GET /me/card` (card + student + paid flag), `POST /me/card/print-record` (type student-download). Payment gate becomes server response flag |
| card-requests.html | getStudent, hasValidPayment, getRequests, getRequest | addRequest + Mailer.cardRequestReceived | `POST /me/card-requests` (multipart: type/reason/description/supportDoc), `GET /me/card-requests`, `GET /me/card-requests/{id}` (status history for 5-step tracker). Client refNo generation removed |
| update-request.html | getStudent, getPendingStudentUpdate, getStudentUpdates | addStudentUpdate (changes JSON + photo dataURL), addNotification | `POST /me/update-requests` (multipart: `changes` JSON, photo file), `GET /me/update-requests` |
| profile.html | getStudent, lookups, getPendingStudentUpdate | none | `GET /me/profile` |
| payment.html | getStudent, hasValidPayment, getCardByStudent, getPayments, getPaymentsFor | addPayment + addLog('Card Fee Paid') + Mailer.paymentReceived | `GET /payments/fees`, `POST /me/payments` {type, method, channelRef?} (SimulatedGateway), `GET /me/payments` |
| notifications.html | Notifications.getForUser, markNotifRead | markNotifRead ×N | `GET /me/notifications?filter=all|unread`, `GET /me/notifications/unread-count`, `POST /me/notifications/{id}/read`, `POST /me/notifications/read-all` |
| messages.html | getOutboxForStudent | none | `GET /me/messages` (outbox per student, email+sms) |
| info-request.html | getStudent, getPendingCardInfoRequest, getCardInfoRequestsForStudent | updateCardInfoRequest (studentResponse), addNotification, Mailer.email | `GET /me/card-info-requests`, `POST /me/card-info-requests/{id}/respond` (multipart fields + photo) → creates linked SUR |
| support.html | FAQ hard-coded in page | **NOTHING is persisted** — sendMessage() is a stub | `GET /faq`, `POST /me/support`, `GET /me/support`, `POST /me/support/{id}/messages` |
| settings.html | getStudent | changePwd (demo stub), prefs checkboxes (not wired) | `GET/PUT /me/notification-prefs`, `POST /me/change-password` |

## index.html (login)

Admin pane (`#admin-email` + `#admin-password`) → `POST /auth/admin/login`.
Student pane (`#student-reg` + `#student-password`) → `POST /auth/student/login`.
The 8-hour `rp_current_user` auto-redirect must be replaced with a call to `GET /auth/me` (redirect only if 200). Forgot-password stub → optional phase 9. There is no registration form — students are created admin-side only; nothing to build for "Registration Portal" beyond login.

## Shared JS modules

| Module | Change |
|---|---|
| js/auth.js | Real `/auth/*` calls; `requireAuth({role, permission})` calls `/auth/me` and gates/hides UI; no user object in localStorage |
| js/storage.js | Gutted: seeds, generators, password handling removed; replaced by lookups cache; eventually deleted |
| js/notifications.js | Client fan-out removed; server-side; unread count from `GET /me/notifications/unread-count` |
| js/mailer.js | Outbox reads via `GET /me/messages`; renderers kept for Gmail-like UI; no client writes |
| js/app.js | `escHtml` exists (rename/alias `escapeHtml` per spec); badges from server counts; `exportTableToCSV` replaced by server CSV; `resetDemoData` removed |
| js/student-layout.js | Badges from `/me/dashboard`; `sp_nav_*`/`sp_sidebar_collapsed` UI keys may remain |
| js/qr-generator.js | `makeVerifyRef` removed (server generates); QR rendering kept from `verifyRef` |
| js/qr-scanner.js | Unchanged; scanned text → `GET /cards/verify` |
| js/card-template.js, card-canvas.js, card-template-image.js, pdf-generator.js | Unchanged rendering; data from API; `useCORS:true` on html2canvas for photos |
| js/validation.js | Kept for client-side UX; server Validator is authoritative |
