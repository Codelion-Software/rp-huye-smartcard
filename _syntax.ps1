$files = @('js\student-layout.js','js\storage.js','js\mailer.js','admin\departments.html','student\payment.html','student\messages.html')
foreach ($f in $files) {
  if ($f -match '\.html$') {
    $c = Get-Content $f -Raw -Encoding UTF8
    $ms = [regex]::Matches($c, '(?s)<script>(.*?)</script>')
    $n = 0
    foreach ($m in $ms) {
      if ($m.Groups[1].Value.Trim().Length -eq 0) { continue }
      $tmp = [System.IO.Path]::GetTempFileName() + '.js'
      [IO.File]::WriteAllText($tmp, $m.Groups[1].Value)
      $out = & node --check $tmp 2>&1
      if ($LASTEXITCODE -ne 0) { Write-Output ("SYNTAX ERROR $f block $n : " + ($out -join ' ')) }
      Remove-Item $tmp -Force; $n++
    }
    if ($n -gt 0) { Write-Output "HTML $f : $n block(s) checked OK" }
  } else {
    $tmp = [System.IO.Path]::GetTempFileName() + '.js'
    Copy-Item $f $tmp
    $out = & node --check $tmp 2>&1
    if ($LASTEXITCODE -ne 0) { Write-Output ("SYNTAX ERROR $f : " + ($out -join ' ')) } else { Write-Output "JS $f : OK" }
    Remove-Item $tmp -Force
  }
}
Write-Output "done"
