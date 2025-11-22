# Quick script to use PHP 8.2+ if installed
# This adds PHP 8.2 to PATH for current session

Write-Host "Setting up PHP 8.2+ for this session..." -ForegroundColor Yellow
Write-Host ""

$phpPaths = @(
    "C:\php82\php.exe",
    "C:\php\php.exe",
    "C:\laragon\bin\php\php-8.2\php.exe",
    "C:\laragon\bin\php\php-8.3\php.exe",
    "C:\xampp\php\php8.2\php.exe"
)

$foundPhp = $null

foreach ($path in $phpPaths) {
    if (Test-Path $path) {
        $version = & $path -r "echo PHP_VERSION;" 2>&1
        if ($version -match "^8\.[2-9]|^9\.") {
            $foundPhp = $path
            Write-Host "✅ Found PHP $version at: $path" -ForegroundColor Green
            break
        }
    }
}

if (-not $foundPhp) {
    Write-Host "❌ PHP 8.2+ not found!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install PHP 8.2+ first:" -ForegroundColor Yellow
    Write-Host "  Run: .\install-php82.ps1" -ForegroundColor Cyan
    Write-Host "  Or download from: https://windows.php.net/download/" -ForegroundColor Cyan
    exit 1
}

# Add to PATH
$phpDir = Split-Path $foundPhp -Parent
$env:Path = "$phpDir;$env:Path"

Write-Host "✅ PHP 8.2+ added to PATH for this session" -ForegroundColor Green
Write-Host ""

# Verify
Write-Host "Verifying PHP version..." -ForegroundColor Yellow
php -v
Write-Host ""

Write-Host "You can now run:" -ForegroundColor Yellow
Write-Host "  php artisan serve --host=0.0.0.0 --port=8000" -ForegroundColor Cyan
Write-Host "  .\quick-setup.ps1" -ForegroundColor Cyan
Write-Host ""




