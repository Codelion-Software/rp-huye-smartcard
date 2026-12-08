# RP Huye SmartCard — Local Setup (XAMPP)

## Environment (verified 2026-12-08)

| Component | Value |
|---|---|
| Stack | XAMPP at `C:\xxxxx` (Apache 2.4 + MariaDB 10.11.19 + PHP 8.5.13) |
| Web root | `C:\xxxxx\htdocs` |
| Project | `C:\xxxxx\htdocs\rp-huye-smartcard` |
| URL (frontend) | http://localhost/rp-huye-smartcard/ |
| URL (API) | http://localhost/rp-huye-smartcard/api/ |
| Health check | http://localhost/rp-huye-smartcard/api/health |
| DB | `rp_huye_smartcard`, user `root`, empty password, TCP 127.0.0.1:3306 |
| PHP extensions | pdo_mysql, gd, fileinfo, mbstring, openssl, zip, json, curl — all enabled |

Note: the MariaDB client defaults to `localhost` (named pipe); the API connects via `127.0.0.1` (TCP) as configured in `.env`.

## Install from scratch

```powershell
# 1. Start Apache + MySQL from the XAMPP Control Panel (C:\xxxxx\xampp-control.exe)

# 2. Import schema + seed
C:\xxxxx\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 -e "CREATE DATABASE IF NOT EXISTS rp_huye_smartcard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
C:\xxxxx\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 rp_huye_smartcard < database\schema.sql
C:\xxxxx\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 rp_huye_smartcard < database\seed.sql

# 3. Run the PHP seed (users, cards, requests, payments, notifications, logs)
C:\xxxxx\php\php.exe database\seed.php

# 4. Verify
curl http://localhost/rp-huye-smartcard/api/health
# expect: {"status":"success",...,"data":{"db":"connected"}}
```

## Composer dependencies

Already installed in `api/vendor/` (phpdotenv 5.8, PHPMailer 7.5).
To reinstall: `C:\xxxxx\php\php.exe C:\xxxxx\php\composer.phar install` from the `api/` directory.
Note: the ZIP PHP extension must be enabled in `C:\xxxxx\php\php.ini` (`extension=zip`) — already done.

## Demo credentials

**Admin portal** — http://localhost/rp-huye-smartcard/admin/dashboard.html

| Role | Email | Password |
|---|---|---|
| Super Admin | admin@rp.ac.rw | Admin@123 |
| Card Officer | cards@rp.ac.rw | Card@123 |
| Registrar | registrar@rp.ac.rw | Reg@1234 |
| Student Affairs | affairs@rp.ac.rw | Aff@1234 |
| Dept Admin (ICT) | dept.ict@rp.ac.rw | Dept@123 |

**Student portal** — reg no + `Student@123`:
`25RP10198` Kevin ISHIMWE, `25RP11291` Amina UMUTONIWASE, `24RP20045` Eric NIYONZIMA, `26RP40011` Chantal BIZIMANA (and the other 11 seeded students).

## CLI workers (optional)

```powershell
C:\xxxxx\php\php.exe api\cli\expire_cards.php     # flips expired cards, queues reminders
C:\xxxxx\php\php.exe api\cli\process_outbox.php   # sends queued mail (needs MAIL_* in .env)
```

Email: with no SMTP configured in `.env` (`MAIL_HOST` empty), outbox messages are marked `skipped` — nothing is lost, nothing is faked. SMS provider is `log` only.

## Reset (dev only)

```powershell
C:\xxxxx\php\php.exe database\seed.php --reset
```
Refuses to run when `APP_ENV=production`.

## Deployment sync

Source of truth for code: `C:\RP_project\rp-huye-smartcard`.
`_quicksync.ps1` copies all PHP/htaccess files into `C:\xxxxx\htdocs\rp-huye-smartcard\api`.
Run `_audit.ps1` for the full 56-endpoint regression suite.
