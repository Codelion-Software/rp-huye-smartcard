Get-Process httpd -EA SilentlyContinue | Where-Object { $_.CPU -gt 30 } | ForEach-Object {
    Write-Output "Killing PID $($_.Id) CPU=$([math]::Round($_.CPU,0))s"
    Stop-Process -Id $_.Id -Force
}
Start-Sleep -Seconds 1
& 'C:\xxxxx\apache\bin\httpd.exe' -k restart 2>&1 | Out-Null
Start-Sleep -Seconds 2
Write-Output "Apache restarted"
$h = & curl.exe -s -w "HTTP:%{http_code}" -m 5 "http://localhost/rp-huye-smartcard/api/health"
Write-Output $h
