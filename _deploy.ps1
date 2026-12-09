$src  = 'C:\RP_project\rp-huye-smartcard'
$dest = 'C:\xxxxx\htdocs\rp-huye-smartcard'

# Only copy the files that were changed
Copy-Item "$src\js\app.js" "$dest\js\app.js" -Force
Write-Output "app.js synced (loader fix)"

# Verify API + dashboard data
$cj = "$env:TEMP\rp_d.txt"
$b  = "$env:TEMP\rp_d_b.json"
if (Test-Path $cj) { Remove-Item $cj }
'{"email":"admin@rp.ac.rw","password":"Admin@123"}' | Set-Content -Encoding Ascii $b
$r = & curl.exe -s -c $cj -b $cj -X POST -H "Content-Type: application/json" --data-binary "@$b" "http://localhost/rp-huye-smartcard/api/auth/admin/login"
Write-Output "Login: $(($r | ConvertFrom-Json -EA SilentlyContinue).status)"
$csrf = ($r | ConvertFrom-Json -EA SilentlyContinue).data.csrfToken

$rd = & curl.exe -s -m 10 -c $cj -b $cj "http://localhost/rp-huye-smartcard/api/reports/dashboard"
$t = ($rd | ConvertFrom-Json -EA SilentlyContinue).data.totals
Write-Output "Dashboard data: students=$($t.students), active_cards=$($t.cardsByStatus.active), pending_requests=$($t.pendingRequests)"

$rs = & curl.exe -s -m 10 -c $cj -b $cj "http://localhost/rp-huye-smartcard/api/settings"
$sdata = ($rs | ConvertFrom-Json -EA SilentlyContinue).data
Write-Output "Settings: college='$($sdata.collegeName)', validity=$($sdata.cardValidity)mo"

Remove-Item $b,$cj -Force -EA SilentlyContinue
Write-Output "`nDone. Open http://localhost/rp-huye-smartcard/index.php"
