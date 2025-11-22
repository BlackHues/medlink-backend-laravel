# Auto-start script - Uses existing PHP and starts server
# This will work even if PHP 8.2+ is not installed (but may show errors)

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Starting Laravel Backend Server" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Find any PHP installation
$phpPath = $null
$commonPaths = @(
    "C:\xampp\php\php.exe",
    "C:\php82\php.exe",
    "C:\php\php.exe",
    "C:\laragon\bin\php\php-8.2\php.exe",
    "C:\laragon\bin\php\php-8.3\php.exe",
    "C:\wamp64\bin\php\php8.2.0\php.exe"
)

Write-Host "Searching for PHP..." -ForegroundColor Yellow
foreach ($path in $commonPaths) {
    if (Test-Path $path) {
        $phpPath = $path
        Write-Host "✅ Found PHP at: $path" -ForegroundColor Green
        break
    }
}

# Also check if PHP is in PATH
if (-not $phpPath) {
    $phpInPath = Get-Command php -ErrorAction SilentlyContinue
    if ($phpInPath) {
        $phpPath = $phpInPath.Source
        Write-Host "✅ Found PHP in PATH: $phpPath" -ForegroundColor Green
    }
}

if (-not $phpPath) {
    Write-Host "❌ PHP not found!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install PHP:" -ForegroundColor Yellow
    Write-Host "1. Download: https://windows.php.net/download/" -ForegroundColor White
    Write-Host "2. Extract to: C:\php82" -ForegroundColor White
    Write-Host "3. Run: .\configure-php82.ps1" -ForegroundColor White
    exit 1
}

# Check PHP version
Write-Host ""
Write-Host "Checking PHP version..." -ForegroundColor Yellow
$version = & $phpPath -r "echo PHP_VERSION;" 2>&1
$phpMajor = [int]($version -split '\.')[0]
$phpMinor = [int]($version -split '\.')[1]

Write-Host "PHP Version: $version" -ForegroundColor Cyan

if ($phpMajor -lt 8 -or ($phpMajor -eq 8 -and $phpMinor -lt 2)) {
    Write-Host ""
    Write-Host "⚠️  WARNING: PHP version is too old!" -ForegroundColor Yellow
    Write-Host "   Current: $version" -ForegroundColor Yellow
    Write-Host "   Required: PHP 8.2+" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "The server may start but Laravel commands will fail." -ForegroundColor Yellow
    Write-Host "Please upgrade to PHP 8.2+ for full functionality." -ForegroundColor Yellow
    Write-Host ""
    $continue = Read-Host "Continue anyway? (y/n)"
    if ($continue -ne 'y' -and $continue -ne 'Y') {
        Write-Host "Exiting..." -ForegroundColor Red
        exit 1
    }
} else {
    Write-Host "✅ PHP version is compatible!" -ForegroundColor Green
}

# Add PHP to PATH for this session
$phpDir = Split-Path $phpPath -Parent
$env:Path = "$phpDir;$env:Path"
Write-Host ""
Write-Host "✅ PHP added to PATH for this session" -ForegroundColor Green

# Get current IP address
$ipAddress = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object { $_.IPAddress -like "192.168.*" } | Select-Object -First 1).IPAddress
if (-not $ipAddress) {
    $ipAddress = "127.0.0.1"
}

Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Starting Laravel Server" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Server will be accessible at:" -ForegroundColor Yellow
Write-Host "  Local:   http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host "  Network: http://$ipAddress:8000" -ForegroundColor Cyan
Write-Host ""
Write-Host "API Base URL: http://$ipAddress:8000/api" -ForegroundColor Green
Write-Host ""
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Gray
Write-Host ""

# Start the server
php artisan serve --host=0.0.0.0 --port=8000


