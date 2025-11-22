# Start Laravel Server - Checks PHP version and provides upgrade instructions
# This script attempts to start the server and guides you if PHP needs upgrade

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Starting Laravel Backend Server" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Find PHP
$phpPath = $null
$commonPaths = @(
    "C:\xampp\php\php.exe",
    "C:\laragon\bin\php\php-8.2\php.exe",
    "C:\laragon\bin\php\php-8.3\php.exe",
    "C:\wamp64\bin\php\php8.2.0\php.exe"
)

foreach ($path in $commonPaths) {
    if (Test-Path $path) {
        $phpPath = $path
        break
    }
}

if (-not $phpPath) {
    $phpInPath = Get-Command php -ErrorAction SilentlyContinue
    if ($phpInPath) {
        $phpPath = $phpInPath.Source
    }
}

if (-not $phpPath) {
    Write-Host "❌ PHP not found!" -ForegroundColor Red
    exit 1
}

# Check PHP version
Write-Host "Checking PHP version..." -ForegroundColor Yellow
$phpVersion = & $phpPath -r "echo PHP_VERSION;"
$phpMajor = [int]($phpVersion -split '\.')[0]
$phpMinor = [int]($phpVersion -split '\.')[1]

Write-Host "PHP Version: $phpVersion" -ForegroundColor Cyan

if ($phpMajor -lt 8 -or ($phpMajor -eq 8 -and $phpMinor -lt 2)) {
    Write-Host ""
    Write-Host "❌ PHP version too old!" -ForegroundColor Red
    Write-Host "   Current: $phpVersion" -ForegroundColor Yellow
    Write-Host "   Required: PHP 8.2 or higher" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Please upgrade PHP:" -ForegroundColor Yellow
    Write-Host "1. Download latest XAMPP with PHP 8.2+: https://www.apachefriends.org/" -ForegroundColor White
    Write-Host "2. Or install PHP 8.2+ separately: https://windows.php.net/download/" -ForegroundColor White
    Write-Host "3. See UPGRADE_PHP.md for details" -ForegroundColor White
    Write-Host ""
    exit 1
}

Write-Host "✅ PHP version is compatible!" -ForegroundColor Green
Write-Host ""

# Add PHP to PATH
$phpDir = Split-Path $phpPath -Parent
$env:Path = "$phpDir;$env:Path"

# Get current IP address
$ipAddress = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object { $_.IPAddress -like "192.168.*" } | Select-Object -First 1).IPAddress
if (-not $ipAddress) {
    $ipAddress = "127.0.0.1"
}

Write-Host "Server will be accessible at:" -ForegroundColor Yellow
Write-Host "  Local:   http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host "  Network: http://$ipAddress:8000" -ForegroundColor Cyan
Write-Host ""
Write-Host "API Base URL: http://$ipAddress:8000/api" -ForegroundColor Green
Write-Host ""
Write-Host "Starting server..." -ForegroundColor Yellow
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Gray
Write-Host ""

# Start the server
php artisan serve --host=0.0.0.0 --port=8000

