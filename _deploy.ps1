$ErrorActionPreference = 'Stop'
$src  = 'C:\RP_project\rp-huye-smartcard'
$dest = 'C:\xxxxx\htdocs\rp-huye-smartcard'
$php  = 'C:\xxxxx\php\php.exe'
$composer = 'C:\xxxxx\php\composer.phar'

Write-Output "=== Step 1: composer install in api/ ==="
Set-Location "$src\api"
& $php $composer install --no-dev --optimize-autoloader --no-interaction 2>&1
if ($LASTEXITCODE -ne 0) { Write-Output "Composer failed with $LASTEXITCODE – continuing anyway (phpdotenv may not be needed at seed time)"; }

Write-Output "=== Step 2: Sync project to htdocs ==="
# Robocopy: mirror, exclude .git
robocopy $src $dest /MIR /XD ".git" /XF ".env" /NFL /NDL /NJH /NJS 2>&1 | Out-Null
# Copy .env separately (keep production .env if already there, don't overwrite)
if (-not (Test-Path "$dest\.env")) {
    Copy-Item "$src\.env" "$dest\.env"
    Write-Output "  .env copied"
} else { Write-Output "  .env already exists in htdocs – not overwritten" }

Write-Output "=== Step 3: Run seed ==="
Set-Location $dest
& $php database\seed.php

Write-Output "=== Step 4: Test health endpoint ==="
Start-Sleep -Seconds 1
& curl.exe -s "http://localhost/rp-huye-smartcard/api/health"
Write-Output ""
Write-Output "Done."
