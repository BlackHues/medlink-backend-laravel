# Quick Setup Script - Automatically detects and uses PHP
# This script sets up PHP path and runs the full setup

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Quick Setup - Auto PHP Detection" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Auto-detect PHP
$phpPath = $null
$commonPaths = @(
    "C:\xampp\php\php.exe",
    "C:\laragon\bin\php\php-8.2\php.exe",
    "C:\laragon\bin\php\php-8.1\php.exe",
    "C:\laragon\bin\php\php-8.3\php.exe",
    "C:\wamp64\bin\php\php8.2.0\php.exe",
    "C:\wamp64\bin\php\php8.1.0\php.exe",
    "C:\wamp64\bin\php\php8.3.0\php.exe"
)

Write-Host "Detecting PHP..." -ForegroundColor Yellow
foreach ($path in $commonPaths) {
    if (Test-Path $path) {
        $phpPath = $path
        Write-Host "✅ PHP found: $phpPath" -ForegroundColor Green
        & $phpPath -v
        break
    }
}

# Also check if PHP is already in PATH
if (-not $phpPath) {
    $phpInPath = Get-Command php -ErrorAction SilentlyContinue
    if ($phpInPath) {
        $phpPath = $phpInPath.Source
        Write-Host "✅ PHP found in PATH: $phpPath" -ForegroundColor Green
    }
}

if (-not $phpPath) {
    Write-Host "❌ PHP not found!" -ForegroundColor Red
    Write-Host "Please run: .\find-php.ps1" -ForegroundColor Yellow
    exit 1
}

# Add PHP directory to PATH for this session
$phpDir = Split-Path $phpPath -Parent
$env:Path = "$phpDir;$env:Path"
Write-Host ""
Write-Host "✅ PHP added to PATH for this session" -ForegroundColor Green
Write-Host ""

# Now run the full setup
Write-Host "Starting full setup..." -ForegroundColor Cyan
Write-Host ""
& ".\setup-new-system.ps1"

