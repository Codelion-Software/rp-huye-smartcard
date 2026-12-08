$ErrorActionPreference = 'Stop'
$ini = 'C:\xxxxx\php\php.ini'
$c = Get-Content $ini -Raw
$matches = ([regex]::Matches($c, '(?m)^;extension=gd\s*$')).Count
Write-Output "commented gd lines found: $matches"
if ($matches -ge 1) {
  $c = [regex]::Replace($c, '(?m)^;extension=gd\s*$', 'extension=gd', 1)
  [IO.File]::WriteAllText($ini, $c)
  Write-Output 'php.ini updated: extension=gd enabled'
}
$mods = & C:\xxxxx\php\php.exe -m
if ($mods -contains 'gd') { Write-Output 'GD: OK (CLI)' } else { Write-Output 'GD: STILL MISSING' }

# Confirm which Directory block gets AllowOverride All
$conf = Get-Content 'C:\xxxxx\apache\conf\httpd.conf'
$i = 0
foreach ($line in $conf) {
  if ($line -match '<Directory' -or $line -match 'AllowOverride' -or $line -match '</Directory') {
    Write-Output ("{0}: {1}" -f $i, $line.Trim())
  }
  $i++
}
