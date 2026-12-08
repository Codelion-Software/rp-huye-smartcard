$base = 'http://localhost/rp-huye-smartcard'
$api  = "$base/api"
$cj   = 'C:\RP_project\rp-huye-smartcard\_sc_admin.txt'
if (Test-Path $cj) { Remove-Item $cj }

# Test health
$h = & curl.exe -s -w "|||%{http_code}" "$api/health"
Write-Output ("Health: " + ($h -split '\|\|\|')[1] + " " + (($h -split '\|\|\|')[0] | ConvertFrom-Json -EA SilentlyContinue).data.db)

# Test login
$b = 'C:\RP_project\rp-huye-smartcard\_sc_b.json'
'{"email":"admin@rp.ac.rw","password":"Admin@123"}' | Set-Content -Encoding Ascii $b
$r = & curl.exe -s -c $cj -b $cj -X POST -H "Content-Type: application/json" --data-binary "@$b" "$api/auth/admin/login"
$csrf = ($r | ConvertFrom-Json -EA SilentlyContinue).data.csrfToken
Write-Output ("Login: " + ($r | ConvertFrom-Json -EA SilentlyContinue).status + " csrf:" + $csrf.Substring(0,8) + "...")

# Test a few pages load from htdocs
$pages = @("$base/admin/dashboard.html", "$base/admin/students.html", "$base/student/dashboard.html", "$base/index.html")
foreach ($p in $pages) {
    $r2 = & curl.exe -s -w "%{http_code}" -o NUL $p
    Write-Output ("$p : $r2")
}

# Check which files are in htdocs
Write-Output "`nhtdocs admin php files:"
Get-ChildItem 'C:\xxxxx\htdocs\rp-huye-smartcard\admin' -Filter '*.php' -EA SilentlyContinue | Select-Object Name
Write-Output "`nhtdocs admin html files count: $((Get-ChildItem 'C:\xxxxx\htdocs\rp-huye-smartcard\admin' -Filter '*.html' -EA SilentlyContinue).Count)"

Write-Output "`nhtdocs js files:"
Get-ChildItem 'C:\xxxxx\htdocs\rp-huye-smartcard\js' -EA SilentlyContinue | Select-Object Name

Remove-Item $b -Force -EA SilentlyContinue
