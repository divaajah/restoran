$env:Path = "C:\laragon\bin\nodejs\node-v20;C:\laragon\bin\nodejs\node-v20\node_modules\npm\bin;" + $env:Path
Set-Location $PSScriptRoot
Write-Host "Membangun asset production..." -ForegroundColor Cyan
npm run build
