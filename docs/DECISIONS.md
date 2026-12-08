# RP Huye SmartCard — Engineering Decisions & Audit Findings (Phase 0)

Source-of-truth order applied: `schema.sql` (fixed) → `seed.sql` → `storage.js` + pages (behaviour/demo data) → prompt.

## Audit numbers

- **39 tables** in `schema.sql` (the prompt said 38 — actual count is 39: A–O modules, `faq_items` included). `schema.sql` is treated as fixed regardless.
- Admin pages: **23** in `/admin/` (not 15). Student pages: **11**. `index.html` is a login page; no self-registration exists anywhere.
- The folder previously had a `qr-verification.html` admin page and a `bulk-generation.html` page; all 23 current pages are mapped in MIGRATION_MAP.md.

## Inconsistencies found (schema vs seed vs storage.js vs pages)

1. **Missing permissions (as the prompt predicted):** no `manage-payments` and no `manage-support` in `seed.sql`. Migration `001_add_payment_support_permissions.sql` will add them (super-admin + card-officer for payments; super-admin + student-affairs for support).
2. **`reset_database.sql` referenced but missing** — schema.sql header says to use it for resets. Created in Phase 2 (dev only, refuses when `APP_ENV=production`).
3. **`seed.php` referenced but missing** — seed.sql comments defer users/cards/notifications to it. Created in Phase 2.
4. **`replaced_by_id` direction is ambiguous.** Column comment says "FK to new card when replaced" and sits on `student_cards`. Decision: **the OLD card's row gets `replaced_by_id` = new card's id** (old points to its replacement), matching the prototype's `replacedBy` on the old card. When a replacement is generated: old card → status `replaced`, `replaced_by_id` = new card id. `replaced` is terminal.
5. **Card status enum mismatch:** `students.card_status` includes `none`; `student_cards.status` does not. Serializer translates: a student with no card row (or only replaced cards) reports `cardStatus:'none'`.
6. **No DB constraint for "one active card per student" or "payment consumed once"** (MySQL limitation) — both enforced in `CardService` transactions (`SELECT … FOR UPDATE` on the student row, and `used_for_card_id IS NULL` + `FOR UPDATE` on the payment). A migration adds a unique index on `card_payments.used_for_card_id` (NULLs allowed, multiple NULLs permitted) to make consumption DB-safe.
7. **Notification `year` target type exists only in the prototype.** DB enum is `all|student|dept`. Decision: drop `year` targeting in the API; the registration seed notification in the prototype used `dept` anyway. If year-targeting is needed later it requires an enum migration — recorded, not implemented.
8. **Payment `status` defaults to `completed` in the schema.** All inserts set status explicitly; the SimulatedGateway records `pending` then flips to `completed` only via its confirm step (for MoMo/Airtel types; bank-transfer stays `pending` until an admin confirms — see D12).
9. **Card `verify_ref` in the prototype used `Date.now()`** (predictable). API uses `VRF-{regNo}-{16 hex from random_bytes(8)}`.
10. **Expiry seed trap:** prototype computes expiry = admission + 1 year, which at today's date (Dec 2026) makes nearly every seeded card expired. Seed rule (documented per prompt §8): students 1–8 get **issue dates in Aug–Oct 2026** (expiry late 2027 → active), student 9 keeps the `replaced` story (old card expired + replaced), one card (student 3) gets an issue date of Oct 2025 (expiry Oct 2026 → expired). Result: 6+ active, 1 expired, 1 replaced. All seeded activity-log/card timestamps are adjusted to match these dates.
11. **Student users all reference academic_year 4 (2026-2027, current)** even for 2023/24/25 reg nos — kept as seeded; history belongs in `student_enrolments` (empty).
12. **Mixed ON DELETE semantics on students:** `card_requests`/`card_payments`/`student_cards` RESTRICT, `student_update_requests`/`card_info_requests`/`notifications`-adjacent CASCADE. `DELETE /students/{id}` therefore: hard-delete only when no cards/requests/payments exist; 409 with guidance otherwise (per prompt §7.10). Update-request/CIR history may cascade — acceptable, documented.
13. **`login_history.user_id` is NOT NULL** — attempts with unknown identifiers are not written there (only per-IP rate-limit counter), per prompt.
14. **Logs CSV export** is used by the prototype (activity-logs export) but not listed in the prompt's export types; adding `type=logs` to `GET /reports/export` (permission `view-activity-logs`).
15. **Frontend XSS surface (must fix in phase 8):** `escHtml` exists in app.js but is applied inconsistently. Raw interpolations found: photo `src` attributes everywhere (incl. `onerror="…'${getInitials(fullName)}'"` breakout in student-layout), regNo in tables, refNo/cardNo spans, departments.html `viewDept` modal (worst: renders dept/programme names raw), app.js `Toast`/`Confirm`/notification-dropdown titles unescaped. Plan: add `escapeHtml` alias, escape every interpolation of API data, and use `textContent` where possible.
16. **Dead/broken prototype code** (fixed or dropped during migration, no API impact): `students.html?prog=` filter never consumed; dashboard `filterPaymentTable` undefined; settings `initRolesTab()` never called; `viewStudent` dead; bulk "Download All as PDF" stub; departments search no-op; add-intake not in sidebar.
17. **Prototype role matrix vs seed role_permissions differ:** auth.js's hardcoded matrix omits permissions the seed grants (card-officer also gets `view-activity-logs`, `send-info-request`; registrar also gets `approve-updates`; student-affairs also gets `approve-updates`). **The DB mapping wins** (prompt's table matches seed). Also registrar's prompt-listed `manage-academics` exists in seed; dept-admin has only `view-students` + `view-reports`.
18. **Student status changes deactivating cards:** prototype has no such rule, prompt §10 requires it. Implemented in the status endpoint (Suspended/Withdrawn/Graduated → deactivate active card, sync `card_status`, verification invalid).
19. **QR verification table doesn't exist** — scans logged to `activity_logs` (action `QR Verification`), per prompt §7.6.
20. **`dept scoping for dept-admin is not implemented in the prototype at all** (only the permission hint). Backend implements it on every student/card/request/report/export query via `admin_profiles.department_id`; tests cover it.
21. **Prototype admin role-edit writes plaintext role changes straight to `rp_admin_users`** — replaced by `/admin-users` endpoints (assign-roles, super-admin only, self-protection rules).
22. **`notifications.target_id` and `card_batches` scope columns have no FKs** — validated in the service layer before insert.
23. **Seed semester 3 label** is `Trimester / Recess` (months `July – August`), statuses enum capitalized — serializers preserve exact labels.

## Decisions (D-numbers)

- **D1 API shape:** serializers emit exactly the prototype's camelCase fields plus joined labels (`deptName`, `progName`, `progCode`, `levelShort`, `levelName`, `yearLabel`, `intake`, `fullName`, `methodLabel`, `typeLabel`, `generatedByName`). Integer ids everywhere; string ids never emitted.
- **D2 Student status enum case:** keep DB's capitalized values; serializers pass through (frontend `statusBadge` already maps both).
- **D3 Replacement linkage:** see finding 4.
- **D4 Notification delivery:** resolve visibility at read time (all | dept=target_id | student=target_id); read state via upsert into `notification_recipients`; unread count = visible − read, minus categories disabled in `student_notification_prefs` (category→pref map: `card-ready`→`card_ready`, `request-update`→`request_status`, `registration|announcement`→`academic_announce`, `info-request`→`request_status`). Disabled categories still visible under "All" but excluded from unread (per prompt).
- **D5 Outbox:** one `message_outbox` row per (student × channel); email body stored rendered (greeting/lines/footer flattened); CLI worker sends, retries ≤3, marks sent/failed. No API request blocks on mail.
- **D6 Payments:** `PaymentGateway` interface + `SimulatedGateway`. MoMo/Airtel complete instantly (simulated confirmation id in `channel_ref`); bank-transfer inserts `pending` and an admin (manage-payments) confirms — this replaces the prototype's instant-complete for that method and keeps the demo usable.
- **D7 Uploads:** single `Uploader`; finfo + getimagesize + GD re-encode (strips EXIF), max 600px wide for student photos; random hex filenames; paths under `api/uploads/…`; old file deleted on replace; transaction-failed uploads cleaned up. Pravatar seed URLs pass through unchanged (they're absolute http URLs).
- **D8 Auth:** PHP sessions; `/auth/me` returns `{id, role, roleLabel, name, permissions[], departmentId, student, csrfToken}`; lockout 5 tries/15 min; generic "Invalid credentials"; dummy verify for unknown users; per-IP rate limit on both login endpoints.
- **D9 Year-target notifications:** dropped (finding 7).
- **D10 Numbers:** per-year sequences inside the generating transaction with duplicate-key retry: card `RP-H-YYYY-00001` (5 digits), `CREQ-/SIR-/CIR-` 4 digits, `RCP-YYYY-10001`, `BATCH-YYYY-001`.
- **D11 Request transitions:** `pending→review→approved→processing→completed`, `pending|review→rejected`, `approved→completed` allowed; anything else 422.
- **D12 Bank transfer pending state** (see D6).
- **D13 Card generation requires payment** (prototype did not enforce it; prompt does): 422 "No valid payment for this student" with the right fee type (`new-card` for first, `replacement` for lost/damaged/expired). Super-admin-only `waivePayment` on bulk, logged.
- **D14 Logs export:** added `type=logs` to reports export.
- **D15 CSV:** UTF-8 BOM; cells starting with `= + - @` prefixed with `'`.
- **D16 Frontend keeps Bootstrap modals/Chart.js/QR/jsPDF/html2canvas** exactly as-is; only data plumbing changes; `useCORS:true` for html2canvas photos.
- **D17 Migrations ledger:** every schema addition lives in `database/migrations/NNN_*.sql`, listed here. Planned: `001_add_payment_support_permissions.sql` (permissions + role_permissions), `002_payment_consumption_unique_index.sql` (unique on `card_payments.used_for_card_id`), `003_support_payment_indexes.sql` (message_outbox (status,scheduled_at), notification_recipients (student_id,is_read), card_payments (student_id,status), students name-search index).

## Open questions (not blocking; safe defaults chosen)

- Bank-transfer confirmation flow (D6/D12) — flag if you want transfers auto-completing like the prototype.
- `type=logs` export (D14) — flag if unwanted.
- Year-targeted notifications dropped (D9) — flag if actually needed.


## Run A blocker — environment findings (2026-12-07)

1. **Workspace location:** project is at `C:\RP_project\rp-huye-smartcard`, not inside `C:\xampp\htdocs`. Per instruction, no build was started; awaiting move.
2. **XAMPP at `C:\xampp` is a broken/empty install:** `C:\xampp\php` contains **0 files** (no `php.exe`, no `php.ini`), `C:\xampp\mysql` contains 1 file total (no `mysqld.exe`, no `mysql.exe` client), `C:\xampp\apache` contains 1 file total (no `httpd.conf`, no modules). `C:\xampp\htdocs` exists and contains only the default XAMPP dashboard files.
3. **No PHP, Composer, or MySQL on the system PATH** — none of the three commands resolve.

**Required before Run A can proceed:** reinstall XAMPP (PHP ≥ 8.2), then move the project to `C:\xampp\htdocs\rp-huye-smartcard`, reopen that folder as the Kiro workspace, and re-run the environment checks (PHP version, extensions `pdo_mysql, mysqli, mbstring, fileinfo, gd, openssl`, `mod_rewrite`/`AllowOverride`, `composer --version`).
