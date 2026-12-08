$src  = 'C:\RP_project\rp-huye-smartcard'
$dest = 'C:\xxxxx\htdocs\rp-huye-smartcard'

# Sync all JS files (including new api.js and config.js)
robocopy "$src\js" "$dest\js" /MIR /NFL /NDL /NJH /NJS 2>&1 | Out-Null
Write-Output "js/ synced"

# Sync all API PHP files (not vendor)
Get-ChildItem -Path "$src\api" -Recurse -Include '*.php','.htaccess' | 
    Where-Object { $_.FullName -notlike '*\vendor\*' } | ForEach-Object {
    $rel  = $_.FullName.Substring("$src\api".Length)
    $dst  = "$dest\api$rel"
    $dDir = Split-Path $dst -Parent
    if (-not (Test-Path $dDir)) { New-Item -ItemType Directory -Path $dDir -Force | Out-Null }
    Copy-Item $_.FullName $dst -Force
}
Write-Output "api/ synced"

# Sync admin and student HTML files
robocopy "$src\admin" "$dest\admin" "*.html" /NFL /NDL /NJH /NJS 2>&1 | Out-Null
robocopy "$src\student" "$dest\student" "*.html" /NFL /NDL /NJH /NJS 2>&1 | Out-Null
Write-Output "admin/ student/ synced"

# Sync root-level HTML
Copy-Item "$src\index.html" "$dest\index.html" -Force
Write-Output "index.html synced"

# Keep dest .env
if (-not (Test-Path "$dest\.env")) { Copy-Item "$src\.env" "$dest\.env" }

# Test
Start-Sleep -Seconds 1
Write-Output "`nTesting..."
$h = & curl.exe -s -w "|||%{http_code}" "http://localhost/rp-huye-smartcard/api/health"
Write-Output ("Health: " + ($h -split '\|\|\|')[1] + " " + ($h -split '\|\|\|')[0])

Write-Output "`nhtdocs js files:"
Get-ChildItem "$dest\js" | Select-Object Name
