$api = 'http://localhost/rp-huye-smartcard/api'
$cj  = "$env:TEMP\rp_tss.txt"
$b   = "$env:TEMP\rp_tss_b.json"
if (Test-Path $cj) { Remove-Item $cj }

# Admin login
'{"email":"admin@rp.ac.rw","password":"Admin@123"}' | Set-Content -Encoding Ascii $b
$r = & curl.exe -s -c $cj -b $cj -X POST -H "Content-Type: application/json" --data-binary "@$b" "$api/auth/admin/login"
$csrf = ($r | ConvertFrom-Json -EA SilentlyContinue).data.csrfToken
Write-Output "CSRF: $($csrf.Substring(0,16))..."

# Test student save (multipart/form-data - same way the form sends it)
$boundary = "boundary123456"
$formBody = @"
--$boundary
Content-Disposition: form-data; name="regNo"

26RP99001
--$boundary
Content-Disposition: form-data; name="firstName"

TestFirst
--$boundary
Content-Disposition: form-data; name="lastName"

TESTLAST
--$boundary
Content-Disposition: form-data; name="gender"

Male
--$boundary
Content-Disposition: form-data; name="dob"

2000-01-15
--$boundary
Content-Disposition: form-data; name="email"

test.student99001@rp.ac.rw
--$boundary
Content-Disposition: form-data; name="phone"

+250780000099
--$boundary
Content-Disposition: form-data; name="departmentId"

1
--$boundary
Content-Disposition: form-data; name="programmeId"

1
--$boundary
Content-Disposition: form-data; name="levelId"

1
--$boundary
Content-Disposition: form-data; name="academicYearId"

4
--$boundary
Content-Disposition: form-data; name="semesterId"

1
--$boundary
Content-Disposition: form-data; name="admissionDate"

2026-09-01
--$boundary
Content-Disposition: form-data; name="status"

Active
--$boundary
Content-Disposition: form-data; name="sponsorship"

Government
--$boundary
Content-Disposition: form-data; name="nationality"

Rwandan
--$boundary
Content-Disposition: form-data; name="createLogin"

1
--$boundary--
"@
$formBody | Set-Content -Encoding Ascii "$env:TEMP\rp_form.txt"
$rstu = & curl.exe -s -w "|||HTTP:%{http_code}" -c $cj -b $cj -X POST `
    -H "Content-Type: multipart/form-data; boundary=$boundary" `
    -H "X-CSRF-Token: $csrf" `
    --data-binary "@$env:TEMP\rp_form.txt" `
    "$api/students"
$code = ($rstu -split '\|\|\|HTTP:')[1]
$body = ($rstu -split '\|\|\|HTTP:')[0]
Write-Output "Save student HTTP: $code"
Write-Output "Response: $body"

# Cleanup test student
$sid = ($body | ConvertFrom-Json -EA SilentlyContinue).data.student.id
if ($sid) {
    & curl.exe -s -c $cj -b $cj -X DELETE -H "X-CSRF-Token: $csrf" "$api/students/$sid" | Out-Null
    Write-Output "Test student $sid cleaned up"
}

# Also check what error log says
$log = 'C:\xxxxx\htdocs\rp-huye-smartcard\api\storage\logs\error.log'
if (Test-Path $log) {
    $recent = Get-Content $log | Select-Object -Last 6
    if ($recent) { Write-Output "`nError log:"; $recent }
}
Remove-Item $b,"$env:TEMP\rp_form.txt",$cj -Force -EA SilentlyContinue
