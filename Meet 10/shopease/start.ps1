$ErrorActionPreference = 'Stop'
Set-Location -LiteralPath $PSScriptRoot
$phpTask = Get-Command php -ErrorAction SilentlyContinue
if ($phpTask) {
    $phpPathTask = $phpTask.Source
} else {
    $phpLocalTask = Get-ChildItem -LiteralPath 'C:\laragon\bin\php' -Directory -ErrorAction SilentlyContinue | ForEach-Object { Join-Path $_.FullName 'php.exe' } | Where-Object { Test-Path -LiteralPath $_ } | Select-Object -Last 1
    if (-not $phpLocalTask) { throw 'PHP tidak ditemukan. Tambahkan PHP 8.2+ ke PATH.' }
    $phpPathTask = $phpLocalTask
}
if (-not (Test-Path -LiteralPath 'vendor\autoload.php')) { throw 'Jalankan composer install terlebih dahulu.' }
if (-not (Test-Path -LiteralPath '.env')) { Copy-Item -LiteralPath '.env.example' -Destination '.env' }
Write-Host 'ShopEase: http://localhost:8084 — tekan Ctrl+C untuk berhenti.'
& $phpPathTask spark serve --port 8084
