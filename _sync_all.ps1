$src  = 'C:\RP_project\rp-huye-smartcard'
$dest = 'C:\xxxxx\htdocs\rp-huye-smartcard'

# Kill any stuck Apache worker first
Get-Process httpd -EA SilentlyContinue | Where-Object {$_.CPU -gt 30} | ForEach-Object {
    Stop-Process -Id $_.Id -Force
    Write-Output "Killed stuck PID $($_.Id)"
}

# Sync changed files
Copy-Item "$src\admin\add-student.php"  "$dest\admin\add-student.php"  -Force
Copy-Item "$src\admin\settings.php"     "$dest\admin\settings.php"     -Force
Copy-Item "$src\register.php"           "$dest\register.php"           -Force
Copy-Item "$src\js\app.js"              "$dest\js\app.js"              -Force
Write-Output "Files synced"

# Restart Apache cleanly
& 'C:\xxxxx\apache\bin\httpd.exe' -k restart 2>&1 | Out-Null
Start-Sleep -Seconds 2
Write-Output "Apache restarted"

# Test
$cj = "$env:TEMP\rp_sa.txt"; $b = "$env:TEMP\rp_sa_b.json"
if (Test-Path $cj) { Remove-Item $cj }
'{"email":"admin@rp.ac.rw","password":"Admin@123"}' | Set-Content -Encoding Ascii $b
$r = & curl.exe -s -c $cj -b $cj -X POST -H "Content-Type: application/json" --data-binary "@$b" "http://localhost/rp-huye-smartcard/api/auth/admin/login"
$csrf = ($r | ConvertFrom-Json -EA SilentlyContinue).data.csrfToken
Write-Output "Admin login: $(($r | ConvertFrom-Json -EA SilentlyContinue).status)"

# Test student save
$fd = @(
    '--boundary123',
    'Content-Disposition: form-data; name="regNo"','','26RP88001',
    '--boundary123',
    'Content-Disposition: form-data; name="firstName"','','SaveTest',
    '--boundary123',
    'Content-Disposition: form-data; name="lastName"','','STUDENT',
    '--boundary123',
    'Content-Disposition: form-data; name="gender"','','Male',
    '--boundary123',
    'Content-Disposition: form-data; name="dob"','','2000-01-01',
    '--boundary123',
    'Content-Disposition: form-data; name="email"','','savetest88001@rp.ac.rw',
    '--boundary123',
    'Content-Disposition: form-data; name="phone"','','+250780000088',
    '--boundary123',
    'Content-Disposition: form-data; name="departmentId"','','1',
    '--boundary123',
    'Content-Disposition: form-data; name="programmeId"','','1',
    '--boundary123',
    'Content-Disposition: form-data; name="levelId"','','1',
    '--boundary123',
    'Content-Disposition: form-data; name="academicYearId"','','4',
    '--boundary123',
    'Content-Disposition: form-data; name="semesterId"','','1',
    '--boundary123',
    'Content-Disposition: form-data; name="admissionDate"','','2026-09-01',
    '--boundary123',
    'Content-Disposition: form-data; name="status"','','Active',
    '--boundary123',
    'Content-Disposition: form-data; name="sponsorship"','','Government',
    '--boundary123',
    'Content-Disposition: form-data; name="nationality"','','Rwandan',
    '--boundary123',
    'Content-Disposition: form-data; name="createLogin"','','1',
    '--boundary123--'
) -join "`r`n"
$fd | Set-Content -Encoding Ascii "$env:TEMP\rp_sa_form.txt"

$rs = & curl.exe -s -m 10 -w "|||HTTP:%{http_code}" -c $cj -b $cj -X POST `
    -H "Content-Type: multipart/form-data; boundary=boundary123" `
    -H "X-CSRF-Token: $csrf" `
    --data-binary "@$env:TEMP\rp_sa_form.txt" `
    "http://localhost/rp-huye-smartcard/api/students"
$code = ($rs -split '\|\|\|HTTP:')[1]; $body = ($rs -split '\|\|\|HTTP:')[0]
Write-Output "Student save HTTP: $code"
$sid = ($body | ConvertFrom-Json -EA SilentlyContinue).data.student.id
if ($sid) {
    & curl.exe -s -m 5 -c $cj -b $cj -X DELETE -H "X-CSRF-Token: $csrf" "http://localhost/rp-huye-smartcard/api/students/$sid" | Out-Null
    Write-Output "Test student $sid cleaned"
}

# Settings save test
$sset = '{"collegeName":"Rwanda Polytechnic - Huye College","collegeShort":"RP Huye","cardValidity":12}'
$sset | Set-Content -Encoding Ascii "$env:TEMP\rp_sa_set.json"
$rset = & curl.exe -s -m 10 -w "|||HTTP:%{http_code}" -c $cj -b $cj -X PUT `
    -H "Content-Type: application/json" -H "X-CSRF-Token: $csrf" `
    --data-binary "@$env:TEMP\rp_sa_set.json" `
    "http://localhost/rp-huye-smartcard/api/settings"
Write-Output "Settings save HTTP: $(($rset -split '\|\|\|HTTP:')[1])"

# Register page
$rr = & curl.exe -s -w "%{http_code}" -o NUL -m 5 "http://localhost/rp-huye-smartcard/register.php"
Write-Output "register.php loads: $rr"

Write-Output "`nAll done!"
Remove-Item $b,"$env:TEMP\rp_sa_form.txt","$env:TEMP\rp_sa_set.txt","$env:TEMP\rp_sa_set.json",$cj -Force -EA SilentlyContinue
