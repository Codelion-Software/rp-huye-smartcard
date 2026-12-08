$src = 'C:\RP_project\rp-huye-smartcard\api'
$dest = 'C:\xxxxx\htdocs\rp-huye-smartcard\api'

# Sync only PHP source files (not vendor, not storage)
$changed = 0
Get-ChildItem -Path $src -Recurse -Include '*.php' | Where-Object { $_.FullName -notlike '*\vendor\*' } | ForEach-Object {
    $rel  = $_.FullName.Substring($src.Length)
    $dst  = $dest + $rel
    $dDir = Split-Path $dst -Parent
    if (-not (Test-Path $dDir)) { New-Item -ItemType Directory -Path $dDir -Force | Out-Null }
    Copy-Item $_.FullName $dst -Force
    $changed++
}
# Also copy .htaccess files
Get-ChildItem -Path $src -Recurse -Filter '.htaccess' | ForEach-Object {
    $rel  = $_.FullName.Substring($src.Length)
    $dst  = $dest + $rel
    $dDir = Split-Path $dst -Parent
    if (-not (Test-Path $dDir)) { New-Item -ItemType Directory -Path $dDir -Force | Out-Null }
    Copy-Item $_.FullName $dst -Force
    $changed++
}
Write-Output "Synced $changed files."
