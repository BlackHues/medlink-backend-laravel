# Configure PHP 8.2 after manual installation
# Run this after you've extracted PHP 8.2 to C:\php82

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Configuring PHP 8.2" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

$php82Path = "C:\php82"
$phpExe = Join-Path $php82Path "php.exe"
$phpIni = Join-Path $php82Path "php.ini"
$phpIniDev = Join-Path $php82Path "php.ini-development"

# Check if PHP exists
if (-not (Test-Path $phpExe)) {
    Write-Host "❌ PHP not found at: $php82Path" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please:" -ForegroundColor Yellow
    Write-Host "1. Download PHP 8.2 from: https://windows.php.net/download/" -ForegroundColor White
    Write-Host "2. Extract to: C:\php82" -ForegroundColor White
    Write-Host "3. Run this script again" -ForegroundColor White
    Write-Host ""
    Write-Host "See SETUP_PHP_MANUAL.md for detailed instructions" -ForegroundColor Cyan
    exit 1
}

Write-Host "✅ PHP found at: $phpExe" -ForegroundColor Green
$version = & $phpExe -r "echo PHP_VERSION;" 2>&1
Write-Host "   Version: $version" -ForegroundColor Cyan
Write-Host ""

# Check if php.ini exists
if (-not (Test-Path $phpIni)) {
    if (Test-Path $phpIniDev) {
        Write-Host "Creating php.ini from php.ini-development..." -ForegroundColor Yellow
        Copy-Item $phpIniDev $phpIni
        Write-Host "✅ php.ini created" -ForegroundColor Green
    } else {
        Write-Host "⚠️  php.ini-development not found!" -ForegroundColor Yellow
        Write-Host "   Please create php.ini manually" -ForegroundColor Yellow
    }
}

# Configure extensions
if (Test-Path $phpIni) {
    Write-Host "Configuring extensions..." -ForegroundColor Yellow
    $iniContent = Get-Content $phpIni -Raw
    
    $extensions = @(
        @{pattern=";extension=curl"; replacement="extension=curl"},
        @{pattern=";extension=fileinfo"; replacement="extension=fileinfo"},
        @{pattern=";extension=mbstring"; replacement="extension=mbstring"},
        @{pattern=";extension=openssl"; replacement="extension=openssl"},
        @{pattern=";extension=pdo_mysql"; replacement="extension=pdo_mysql"}
    )
    
    $changes = 0
    foreach ($ext in $extensions) {
        if ($iniContent -match [regex]::Escape($ext.pattern)) {
            $iniContent = $iniContent -replace [regex]::Escape($ext.pattern), $ext.replacement
            $changes++
        }
    }
    
    Set-Content -Path $phpIni -Value $iniContent -NoNewline
    Write-Host "✅ Enabled $changes extensions" -ForegroundColor Green
} else {
    Write-Host "⚠️  php.ini not found, skipping extension configuration" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Configuration Complete!" -ForegroundColor Green
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host ""
Write-Host "1. Add PHP to PATH for this session:" -ForegroundColor White
Write-Host "   `$env:Path = `"$php82Path;`$env:Path`"" -ForegroundColor Cyan
Write-Host ""
Write-Host "2. Or use the helper script:" -ForegroundColor White
Write-Host "   .\use-php82.ps1" -ForegroundColor Cyan
Write-Host ""
Write-Host "3. Then run Laravel setup:" -ForegroundColor White
Write-Host "   .\quick-setup.ps1" -ForegroundColor Cyan
Write-Host ""
Write-Host "4. Start server:" -ForegroundColor White
Write-Host "   php artisan serve --host=0.0.0.0 --port=8000" -ForegroundColor Cyan
Write-Host ""




