# Install PHP 8.2+ Script
# This script helps download and set up PHP 8.2+ for Laravel 12

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "PHP 8.2+ Installation Helper" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

$php82Path = "C:\php82"
$phpDownloadUrl = "https://windows.php.net/downloads/releases/php-8.2.15-Win32-vs16-x64.zip"
$phpZipFile = "$env:TEMP\php82.zip"

# Check if PHP 8.2+ already exists
Write-Host "Checking for existing PHP 8.2+ installation..." -ForegroundColor Yellow
$existingPhp = $null

$checkPaths = @(
    "C:\php82\php.exe",
    "C:\php\php.exe",
    "C:\laragon\bin\php\php-8.2\php.exe",
    "C:\laragon\bin\php\php-8.3\php.exe",
    "C:\xampp\php\php8.2\php.exe"
)

foreach ($path in $checkPaths) {
    if (Test-Path $path) {
        $version = & $path -r "echo PHP_VERSION;" 2>&1
        if ($version -match "^8\.[2-9]|^9\.") {
            $existingPhp = $path
            Write-Host "✅ Found PHP $version at: $path" -ForegroundColor Green
            break
        }
    }
}

if ($existingPhp) {
    Write-Host ""
    Write-Host "PHP 8.2+ is already installed!" -ForegroundColor Green
    Write-Host "You can use it by running:" -ForegroundColor Yellow
    Write-Host "  `$env:Path = `"$(Split-Path $existingPhp -Parent);`$env:Path`"" -ForegroundColor Cyan
    Write-Host "  php artisan serve --host=0.0.0.0 --port=8000" -ForegroundColor Cyan
    exit 0
}

Write-Host "PHP 8.2+ not found." -ForegroundColor Yellow
Write-Host ""

# Option 1: Manual download instructions
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Option 1: Manual Download (Recommended)" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Download PHP 8.2 from:" -ForegroundColor Yellow
Write-Host "   https://windows.php.net/download/" -ForegroundColor Cyan
Write-Host "   Choose: PHP 8.2.x Thread Safe (TS) x64" -ForegroundColor White
Write-Host ""
Write-Host "2. Extract to: C:\php82" -ForegroundColor Yellow
Write-Host ""
Write-Host "3. Copy php.ini-development to php.ini" -ForegroundColor Yellow
Write-Host ""
Write-Host "4. Enable extensions in php.ini:" -ForegroundColor Yellow
Write-Host "   - extension=curl" -ForegroundColor White
Write-Host "   - extension=fileinfo" -ForegroundColor White
Write-Host "   - extension=mbstring" -ForegroundColor White
Write-Host "   - extension=openssl" -ForegroundColor White
Write-Host "   - extension=pdo_mysql" -ForegroundColor White
Write-Host ""
Write-Host "5. Add C:\php82 to your system PATH" -ForegroundColor Yellow
Write-Host ""

# Option 2: Try automatic download
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Option 2: Automatic Download (Experimental)" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
$autoDownload = Read-Host "Would you like to try automatic download? (y/n)"

if ($autoDownload -eq 'y' -or $autoDownload -eq 'Y') {
    Write-Host ""
    Write-Host "Downloading PHP 8.2..." -ForegroundColor Yellow
    
    try {
        # Check if Invoke-WebRequest is available
        if (Get-Command Invoke-WebRequest -ErrorAction SilentlyContinue) {
            Write-Host "Downloading from: $phpDownloadUrl" -ForegroundColor Cyan
            Invoke-WebRequest -Uri $phpDownloadUrl -OutFile $phpZipFile -UseBasicParsing
            Write-Host "✅ Download complete!" -ForegroundColor Green
            
            Write-Host "Extracting to $php82Path..." -ForegroundColor Yellow
            if (-not (Test-Path $php82Path)) {
                New-Item -ItemType Directory -Path $php82Path -Force | Out-Null
            }
            
            Expand-Archive -Path $phpZipFile -DestinationPath $php82Path -Force
            Write-Host "✅ Extraction complete!" -ForegroundColor Green
            
            # Check if php.ini exists, if not copy from development
            $phpIni = Join-Path $php82Path "php.ini"
            $phpIniDev = Join-Path $php82Path "php.ini-development"
            if (-not (Test-Path $phpIni) -and (Test-Path $phpIniDev)) {
                Copy-Item $phpIniDev $phpIni
                Write-Host "✅ Created php.ini from php.ini-development" -ForegroundColor Green
            }
            
            # Enable required extensions
            Write-Host "Configuring php.ini..." -ForegroundColor Yellow
            if (Test-Path $phpIni) {
                $iniContent = Get-Content $phpIni -Raw
                $extensions = @("curl", "fileinfo", "mbstring", "openssl", "pdo_mysql")
                foreach ($ext in $extensions) {
                    $pattern = ";extension=$ext"
                    $replacement = "extension=$ext"
                    if ($iniContent -match $pattern) {
                        $iniContent = $iniContent -replace [regex]::Escape($pattern), $replacement
                    }
                }
                Set-Content -Path $phpIni -Value $iniContent -NoNewline
                Write-Host "✅ Extensions enabled" -ForegroundColor Green
            }
            
            Write-Host ""
            Write-Host "==========================================" -ForegroundColor Cyan
            Write-Host "Installation Complete!" -ForegroundColor Green
            Write-Host "==========================================" -ForegroundColor Cyan
            Write-Host ""
            Write-Host "PHP 8.2 installed at: $php82Path" -ForegroundColor Green
            Write-Host ""
            Write-Host "Next steps:" -ForegroundColor Yellow
            Write-Host "1. Add to PATH (temporary for this session):" -ForegroundColor White
            Write-Host "   `$env:Path = `"$php82Path;`$env:Path`"" -ForegroundColor Cyan
            Write-Host ""
            Write-Host "2. Or add permanently to System Environment Variables" -ForegroundColor White
            Write-Host ""
            Write-Host "3. Verify installation:" -ForegroundColor White
            Write-Host "   C:\php82\php.exe -v" -ForegroundColor Cyan
            Write-Host ""
            Write-Host "4. Then run:" -ForegroundColor White
            Write-Host "   .\quick-setup.ps1" -ForegroundColor Cyan
            Write-Host ""
            
            # Test the installation
            $phpExe = Join-Path $php82Path "php.exe"
            if (Test-Path $phpExe) {
                Write-Host "Testing PHP installation..." -ForegroundColor Yellow
                & $phpExe -v
                Write-Host ""
                Write-Host "✅ PHP is working!" -ForegroundColor Green
            }
        } else {
            Write-Host "❌ Invoke-WebRequest not available" -ForegroundColor Red
            Write-Host "Please use Option 1 (Manual Download)" -ForegroundColor Yellow
        }
    } catch {
        Write-Host "❌ Download failed: $_" -ForegroundColor Red
        Write-Host "Please use Option 1 (Manual Download)" -ForegroundColor Yellow
    }
}

Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Alternative: Use Laragon" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Laragon comes with multiple PHP versions pre-installed:" -ForegroundColor Yellow
Write-Host "  Download: https://laragon.org/download/" -ForegroundColor Cyan
Write-Host "  - Includes PHP 8.2, 8.3, and more" -ForegroundColor White
Write-Host "  - Easy switching between versions" -ForegroundColor White
Write-Host "  - Includes MySQL, Apache, etc." -ForegroundColor White
Write-Host ""




