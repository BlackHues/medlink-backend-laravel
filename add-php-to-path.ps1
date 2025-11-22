# Quick script to add PHP to PATH for current PowerShell session
# Run this in any PowerShell window to make PHP available

Write-Host "Adding PHP to PATH for this session..." -ForegroundColor Yellow

$phpFound = $false
$commonPaths = @(
    "C:\xampp\php",
    "C:\php82",
    "C:\php",
    "C:\laragon\bin\php\php-8.2",
    "C:\laragon\bin\php\php-8.3",
    "C:\wamp64\bin\php\php8.2.0"
)

foreach ($phpDir in $commonPaths) {
    $phpExe = Join-Path $phpDir "php.exe"
    if (Test-Path $phpExe) {
        $env:Path = "$phpDir;$env:Path"
        Write-Host "✅ PHP added to PATH: $phpDir" -ForegroundColor Green
        $phpFound = $true
        
        # Verify
        Write-Host ""
        Write-Host "Verifying PHP..." -ForegroundColor Yellow
        php -v
        Write-Host ""
        Write-Host "✅ PHP is now available in this PowerShell session!" -ForegroundColor Green
        Write-Host ""
        Write-Host "You can now run:" -ForegroundColor Yellow
        Write-Host "  php artisan serve --host=0.0.0.0 --port=8000" -ForegroundColor Cyan
        break
    }
}

if (-not $phpFound) {
    Write-Host "❌ PHP not found in common locations!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please:" -ForegroundColor Yellow
    Write-Host "1. Install PHP 8.2+ from: https://windows.php.net/download/" -ForegroundColor White
    Write-Host "2. Extract to: C:\php82" -ForegroundColor White
    Write-Host "3. Run this script again" -ForegroundColor White
}


