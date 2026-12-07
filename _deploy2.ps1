$src  = 'C:\RP_project\rp-huye-smartcard'
$dest = 'C:\xxxxx\htdocs\rp-huye-smartcard'
$php  = 'C:\xxxxx\php\php.exe'

Write-Output "=== Syncing project to htdocs ==="
# Mirror but keep .env if it exists in dest
robocopy $src $dest /MIR /XD ".git" "node_modules" /XF ".env" /NFL /NDL /NJH /NJS 2>&1 | Out-Null
Write-Output "robocopy done"

# .env
if (-not (Test-Path "$dest\.env")) {
    Copy-Item "$src\.env" "$dest\.env"
    Write-Output ".env copied to htdocs"
}

Write-Output "=== Running seed ==="
& $php "$dest\database\seed.php" 2>&1

Write-Output "`n=== Testing health endpoint ==="
Start-Sleep -Seconds 1
& curl.exe -s "http://localhost/rp-huye-smartcard/api/health"
Write-Output "`n"

Write-Output "=== Verifying DB counts ==="
& 'C:\xxxxx\mysql\bin\mysql.exe' -u root -N -e "USE rp_huye_smartcard; SELECT 'users' t, COUNT(*) n FROM users UNION SELECT 'students', COUNT(*) FROM students UNION SELECT 'student_cards', COUNT(*) FROM student_cards UNION SELECT 'card_requests', COUNT(*) FROM card_requests UNION SELECT 'card_payments', COUNT(*) FROM card_payments UNION SELECT 'notifications', COUNT(*) FROM notifications;" 2>&1
