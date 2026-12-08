$php   = 'C:\xxxxx\php\php.exe'
$mysql = 'C:\xxxxx\mysql\bin\mysql.exe'
$dest  = 'C:\xxxxx\htdocs\rp-huye-smartcard'
$src   = 'C:\RP_project\rp-huye-smartcard'
$base  = 'http://localhost/rp-huye-smartcard/api'
$cjA   = "$src\_audit_admin.txt"
$cjS   = "$src\_audit_student.txt"

foreach ($f in @($cjA,$cjS)) { if (Test-Path $f) { Remove-Item $f -Force } }

Write-Output "========================================"
Write-Output " PHASE 1: ENVIRONMENT"
Write-Output "========================================"

Write-Output "`n--- PHP Version ---"
& $php -v | Select-Object -First 1

Write-Output "`n--- PHP Extensions ---"
$mods = & $php -m 2>&1
foreach ($m in @('pdo_mysql','gd','fileinfo','mbstring','openssl','zip','json','curl')) {
    $ok = ($mods | Select-String "^$m$" -Quiet)
    Write-Output ("  " + $m + ": " + $(if($ok){"OK"}else{"MISSING"}))
}

Write-Output "`n--- Composer & Vendor ---"
Write-Output ("  composer.json: " + (Test-Path "$dest\api\composer.json"))
Write-Output ("  composer.lock: " + (Test-Path "$dest\api\composer.lock"))
Write-Output ("  vendor/autoload: " + (Test-Path "$dest\api\vendor\autoload.php"))
Write-Output ("  phpdotenv: " + (Test-Path "$dest\api\vendor\vlucas\phpdotenv\src\Dotenv.php"))
Write-Output ("  phpmailer: " + (Test-Path "$dest\api\vendor\phpmailer\phpmailer\src\PHPMailer.php"))

Write-Output "`n--- PHP Syntax: All backend files ---"
$phpFiles = Get-ChildItem -Path "$src\api" -Recurse -Include '*.php' | Where-Object { $_.FullName -notlike '*\vendor\*' }
$syntaxErrors = 0
foreach ($f in $phpFiles) {
    $r = & $php -l $f.FullName 2>&1
    if ($r -notlike '*No syntax errors*') { Write-Output "  FAIL: $($f.Name) - $r"; $syntaxErrors++ }
}
if ($syntaxErrors -eq 0) { Write-Output "  All $($phpFiles.Count) files: OK" } else { Write-Output "  ERRORS: $syntaxErrors" }

Write-Output "`n--- .htaccess ---"
Write-Output ("  api/.htaccess: " + (Test-Path "$dest\api\.htaccess"))
Write-Output ("  uploads/.htaccess: " + (Test-Path "$dest\api\uploads\.htaccess"))

Write-Output "`n========================================"
Write-Output " PHASE 2: DATABASE"
Write-Output "========================================"

Write-Output "`n--- Table counts ---"
& $mysql -u root --default-character-set=utf8mb4 -N rp_huye_smartcard -e "
SELECT table_name, table_rows FROM information_schema.tables
WHERE table_schema='rp_huye_smartcard' ORDER BY table_name;" 2>&1

Write-Output "`n--- Key record counts ---"
& $mysql -u root --default-character-set=utf8mb4 -N rp_huye_smartcard -e "
SELECT 'users' t,COUNT(*) n FROM users
UNION SELECT 'students',COUNT(*) FROM students
UNION SELECT 'student_cards',COUNT(*) FROM student_cards
UNION SELECT 'card_payments',COUNT(*) FROM card_payments
UNION SELECT 'card_requests',COUNT(*) FROM card_requests
UNION SELECT 'notifications',COUNT(*) FROM notifications
UNION SELECT 'activity_logs',COUNT(*) FROM activity_logs
UNION SELECT 'role_permissions',COUNT(*) FROM role_permissions;" 2>&1

Write-Output "`n--- Card status distribution ---"
& $mysql -u root --default-character-set=utf8mb4 -N rp_huye_smartcard -e "
SELECT status, COUNT(*) n FROM student_cards GROUP BY status;" 2>&1

Write-Output "`n--- User roles ---"
& $mysql -u root --default-character-set=utf8mb4 -N rp_huye_smartcard -e "
SELECT u.email, r.code, u.is_active FROM users u JOIN roles r ON r.id=u.role_id ORDER BY u.id;" 2>&1

Write-Output "`n========================================"
Write-Output " PHASE 3: API ENDPOINTS"
Write-Output "========================================"

$b_admin = "$src\_b_adm_audit.json"
$b_stu   = "$src\_b_stu_audit.json"
'{"email":"admin@rp.ac.rw","password":"Admin@123"}' | Set-Content -Encoding Ascii $b_admin
'{"regNo":"25RP10198","password":"Student@123"}' | Set-Content -Encoding Ascii $b_stu

# Admin login
$r1 = & curl.exe -s -c $cjA -b $cjA -X POST -H "Content-Type: application/json" --data-binary "@$b_admin" "$base/auth/admin/login"
$csrf = ($r1 | ConvertFrom-Json -EA SilentlyContinue).data.csrfToken
$adminOk = ($r1 | ConvertFrom-Json -EA SilentlyContinue).status -eq 'success'
Write-Output ("  Admin login: " + $(if($adminOk){"PASS"}else{"FAIL - $r1"}))

# Student login
$r2 = & curl.exe -s -c $cjS -b $cjS -X POST -H "Content-Type: application/json" --data-binary "@$b_stu" "$base/auth/student/login"
$csrfS = ($r2 | ConvertFrom-Json -EA SilentlyContinue).data.csrfToken
$stuOk = ($r2 | ConvertFrom-Json -EA SilentlyContinue).status -eq 'success'
Write-Output ("  Student login: " + $(if($stuOk){"PASS"}else{"FAIL - $r2"}))

function GET {
    param([string]$ep, [string]$cj, [int]$expect=200)
    $r = & curl.exe -s -w "|||%{http_code}" -c $cj -b $cj "$base$ep" 2>&1
    $parts = $r -split '\|\|\|'
    $code = if($parts.Count -ge 2){$parts[1].Trim()}else{'000'}
    $ok = ($code -eq $expect)
    return @{ok=$ok;code=$code;body=$parts[0]}
}

function POST_J {
    param([string]$ep, [string]$body, [string]$cj, [string]$csrf='', [int]$expect=200)
    $f = "$src\_tmp_body.json"; $body | Set-Content -Encoding Ascii $f
    $args = @('-s','-w','|||%{http_code}','-c',$cj,'-b',$cj,'-X','POST','-H','Content-Type: application/json','--data-binary',"@$f")
    if ($csrf) { $args += @('-H',"X-CSRF-Token: $csrf") }
    $r = & curl.exe @args "$base$ep" 2>&1
    Remove-Item $f -Force -EA SilentlyContinue
    $parts = $r -split '\|\|\|'
    $code = if($parts.Count -ge 2){$parts[1].Trim()}else{'000'}
    return @{ok=($code -eq $expect);code=$code;body=$parts[0]}
}

function PATCH_J {
    param([string]$ep, [string]$body, [string]$cj, [string]$csrf='', [int]$expect=200)
    $f = "$src\_tmp_body.json"; $body | Set-Content -Encoding Ascii $f
    $args = @('-s','-w','|||%{http_code}','-c',$cj,'-b',$cj,'-X','PATCH','-H','Content-Type: application/json','--data-binary',"@$f")
    if ($csrf) { $args += @('-H',"X-CSRF-Token: $csrf") }
    $r = & curl.exe @args "$base$ep" 2>&1
    Remove-Item $f -Force -EA SilentlyContinue
    $parts = $r -split '\|\|\|'
    $code = if($parts.Count -ge 2){$parts[1].Trim()}else{'000'}
    return @{ok=($code -eq $expect);code=$code;body=$parts[0]}
}

$tests = @{}
$tests["Health"] = (GET "/health" $cjA).ok
$tests["Auth/me admin"] = (GET "/auth/me" $cjA).ok
$tests["Auth/me student"] = (GET "/auth/me" $cjS).ok
$tests["Students list"] = (GET "/students?perPage=5" $cjA).ok
$tests["Student detail /1"] = (GET "/students/1" $cjA).ok
$tests["Student history /1"] = (GET "/students/1/history" $cjA).ok
$tests["Check-reg free"] = (GET "/students/check-reg?regNo=99RP99999" $cjA).ok
$tests["Academics"] = (GET "/academics" $cjA).ok
$tests["Departments"] = (GET "/departments" $cjA).ok
$tests["Programmes"] = (GET "/programmes" $cjA).ok
$tests["Settings"] = (GET "/settings" $cjA).ok
$tests["FAQ"] = (GET "/faq" $cjA).ok
$tests["Roles"] = (GET "/roles" $cjA).ok
$tests["Cards list"] = (GET "/cards?perPage=5" $cjA).ok
$tests["Card /1"] = (GET "/cards/1" $cjA).ok
$tests["Card verify by regNo"] = (GET "/cards/verify?regNo=25RP10198" $cjA).ok
$tests["Card eligible"] = (GET "/cards/bulk/eligible" $cjA).ok
$tests["Card batches"] = (GET "/cards/batches" $cjA).ok
$tests["Card verify history"] = (GET "/cards/verify/history" $cjA).ok
$tests["Card requests"] = (GET "/card-requests" $cjA).ok
$tests["Update requests"] = (GET "/update-requests" $cjA).ok
$tests["CIR list"] = (GET "/card-info-requests" $cjA).ok
$tests["Payments list"] = (GET "/payments" $cjA).ok
$tests["Payment fees"] = (GET "/payments/fees" $cjA).ok
$tests["Outbox"] = (GET "/outbox" $cjA).ok
$tests["Notifications"] = (GET "/notifications" $cjA).ok
$tests["Reports dashboard"] = (GET "/reports/dashboard" $cjA).ok
$tests["Reports monthly"] = (GET "/reports/monthly-cards" $cjA).ok
$tests["Reports by-dept"] = (GET "/reports/students-by-department" $cjA).ok
$tests["Reports cards-status"] = (GET "/reports/cards-by-status" $cjA).ok
$tests["Reports level-dist"] = (GET "/reports/level-distribution" $cjA).ok
$tests["Reports req-type"] = (GET "/reports/requests-by-type" $cjA).ok
$tests["Reports badges"] = (GET "/reports/badges" $cjA).ok
$tests["Logs"] = (GET "/logs" $cjA).ok
$tests["Admin users"] = (GET "/admin-users" $cjA).ok
# Student portal
$tests["Me dashboard"] = (GET "/me/dashboard" $cjS).ok
$tests["Me profile"] = (GET "/me/profile" $cjS).ok
$tests["Me card"] = (GET "/me/card" $cjS).ok
$tests["Me payments"] = (GET "/me/payments" $cjS).ok
$tests["Me notifications"] = (GET "/me/notifications" $cjS).ok
$tests["Me unread count"] = (GET "/me/notifications/unread-count" $cjS).ok
$tests["Me card-requests"] = (GET "/me/card-requests" $cjS).ok
$tests["Me update-requests"] = (GET "/me/update-requests" $cjS).ok
$tests["Me CIR list"] = (GET "/me/card-info-requests" $cjS).ok
$tests["Me messages"] = (GET "/me/messages" $cjS).ok
$tests["Me support"] = (GET "/me/support" $cjS).ok
$tests["Me counts"] = (GET "/me/counts" $cjS).ok
$tests["Me notif-prefs"] = (GET "/me/notification-prefs" $cjS).ok
# Protection
$tests["No auth = 401"] = (GET "/students" "" 401).ok
$tests["Student can't admin"] = (GET "/students" $cjS 403).ok
$tests["Public verify"] = (GET "/public/verify?ref=BADINVALIDREF" $cjA).ok
# Write ops
$wr1 = POST_J "/me/notifications/read-all" '{}' $cjS $csrfS 200
$tests["Mark all notif read"] = $wr1.ok
$wr2 = POST_J "/me/support" '{"subject":"Portal Access Issue","message":"Testing support ticket submission from audit"}' $cjS $csrfS 201
$tests["Submit support ticket"] = $wr2.ok
$wr3 = PATCH_J "/card-requests/4/status" '{"status":"approved","adminResponse":"Audit approval test"}' $cjA $csrf 200
$tests["Change req status"] = $wr3.ok
$wr4 = POST_J "/cards" '{"studentId":11,"waivePayment":true,"waiveReason":"Audit test card generation"}' $cjA $csrf 201
$tests["Generate card (waive)"] = $wr4.ok
$wr5 = POST_J "/notifications" '{"title":"Audit Test","message":"Audit notification test","category":"announcement","targetType":"all"}' $cjA $csrf 201
$tests["Send notification"] = $wr5.ok

$pass = ($tests.Values | Where-Object {$_}).Count
$fail = ($tests.Values | Where-Object {!$_}).Count
Write-Output "`n--- Results ---"
foreach ($k in $tests.Keys) {
    if ($tests[$k]) { Write-Output ("  PASS: " + $k) } else { Write-Output ("  FAIL: " + $k) }
}
Write-Output "`n  TOTAL: $($pass+$fail) | PASS: $pass | FAIL: $fail"

Write-Output "`n========================================"
Write-Output " PHASE 4: ERROR LOG"
Write-Output "========================================"
$logFile = "$dest\api\storage\logs\error.log"
if (Test-Path $logFile) {
    $lines = Get-Content $logFile
    $recent = $lines | Select-Object -Last 20
    if ($recent) { $recent } else { "Empty" }
} else { Write-Output "No error log found" }

Write-Output "`n========================================"
Write-Output " PHASE 5: FRONTEND JS ANALYSIS"  
Write-Output "========================================"
Write-Output "`n--- Checking for Storage./localStorage in JS files ---"
$jsFiles = Get-ChildItem -Path "$src\js" -Filter '*.js'
$htmlFiles = Get-ChildItem -Path $src -Recurse -Include '*.html' | Where-Object {$_.FullName -notlike '*\.git*'}
$storageHits = 0
foreach ($f in ($jsFiles + $htmlFiles)) {
    $content = Get-Content $f.FullName -Raw -EA SilentlyContinue
    if ($content -match 'Storage\.' -or $content -match 'localStorage\.' -or $content -match 'SEED_|generateSeed|DEFAULT_SETTINGS') {
        $storageHits++
        Write-Output ("  HAS localStorage: " + $f.Name)
    }
}
Write-Output "  Total files using Storage/localStorage: $storageHits"

Write-Output "`n--- Checking for API config.js ---"
Write-Output ("  js/config.js: " + (Test-Path "$src\js\config.js"))
Write-Output ("  js/api.js: " + (Test-Path "$src\js\api.js"))

# Cleanup
Remove-Item $b_admin,$b_stu -Force -EA SilentlyContinue
Remove-Item $cjA,$cjS -Force -EA SilentlyContinue
Write-Output "`nAudit complete."
