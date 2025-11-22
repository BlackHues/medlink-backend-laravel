# Auto-install PHP 8.2 - No user interaction required
# This script downloads and sets up PHP 8.2 automatically

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Auto-Installing PHP 8.2" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

$php82Path = "C:\php82"
# Try multiple possible download URLs
$phpDownloadUrls = @(
    "https://windows.php.net/downloads/releases/php-8.2.15-Win32-vs16-x64.zip",
    "https://windows.php.net/downloads/releases/php-8.2.14-Win32-vs16-x64.zip",
    "https://windows.php.net/downloads/releases/php-8.2.13-Win32-vs16-x64.zip",
    "https://windows.php.net/downloads/releases/php-8.2.12-Win32-vs16-x64.zip"
)
$phpZipFile = "$env:TEMP\php82.zip"

# Check if already installed
if (Test-Path "$php82Path\php.exe") {
    $version = & "$php82Path\php.exe" -r "echo PHP_VERSION;" 2>&1
    if ($version -match "^8\.[2-9]|^9\.") {
        Write-Host "✅ PHP 8.2+ already installed at: $php82Path" -ForegroundColor Green
        Write-Host "   Version: $version" -ForegroundColor Green
        Write-Host ""
        Write-Host "To use it, run:" -ForegroundColor Yellow
        Write-Host "  `$env:Path = `"$php82Path;`$env:Path`"" -ForegroundColor Cyan
        Write-Host "  php -v" -ForegroundColor Cyan
        exit 0
    }
}

# Create directory
Write-Host "Creating installation directory..." -ForegroundColor Yellow
if (-not (Test-Path $php82Path)) {
    New-Item -ItemType Directory -Path $php82Path -Force | Out-Null
    Write-Host "✅ Directory created: $php82Path" -ForegroundColor Green
}

# Download PHP
Write-Host ""
Write-Host "Downloading PHP 8.2.15..." -ForegroundColor Yellow
Write-Host "This may take a few minutes..." -ForegroundColor Gray
Write-Host "URL: $phpDownloadUrl" -ForegroundColor Cyan

try {
    $ProgressPreference = 'SilentlyContinue'
    Invoke-WebRequest -Uri $phpDownloadUrl -OutFile $phpZipFile -UseBasicParsing
    Write-Host "✅ Download complete!" -ForegroundColor Green
} catch {
    Write-Host "❌ Download failed: $_" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please download manually from:" -ForegroundColor Yellow
    Write-Host "  $phpDownloadUrl" -ForegroundColor Cyan
    Write-Host "  Extract to: $php82Path" -ForegroundColor Cyan
    exit 1
}

# Extract
Write-Host ""
Write-Host "Extracting PHP..." -ForegroundColor Yellow
try {
    Expand-Archive -Path $phpZipFile -DestinationPath $php82Path -Force
    Write-Host "✅ Extraction complete!" -ForegroundColor Green
} catch {
    Write-Host "❌ Extraction failed: $_" -ForegroundColor Red
    exit 1
}

# Move files from subdirectory if needed
$subDir = Get-ChildItem -Path $php82Path -Directory | Where-Object { $_.Name -like "php-*" } | Select-Object -First 1
if ($subDir) {
    Write-Host "Moving files from subdirectory..." -ForegroundColor Yellow
    Get-ChildItem -Path $subDir.FullName | Move-Item -Destination $php82Path -Force
    Remove-Item -Path $subDir.FullName -Force
    Write-Host "✅ Files moved!" -ForegroundColor Green
}

# Configure php.ini
Write-Host ""
Write-Host "Configuring php.ini..." -ForegroundColor Yellow
$phpIni = Join-Path $php82Path "php.ini"
$phpIniDev = Join-Path $php82Path "php.ini-development"

if (-not (Test-Path $phpIni) -and (Test-Path $phpIniDev)) {
    Copy-Item $phpIniDev $phpIni
    Write-Host "✅ Created php.ini from php.ini-development" -ForegroundColor Green
}

if (Test-Path $phpIni) {
    $iniContent = Get-Content $phpIni -Raw
    $extensions = @(
        @{pattern=";extension=curl"; replacement="extension=curl"},
        @{pattern=";extension=fileinfo"; replacement="extension=fileinfo"},
        @{pattern=";extension=mbstring"; replacement="extension=mbstring"},
        @{pattern=";extension=openssl"; replacement="extension=openssl"},
        @{pattern=";extension=pdo_mysql"; replacement="extension=pdo_mysql"}
    )
    
    foreach ($ext in $extensions) {
        if ($iniContent -match [regex]::Escape($ext.pattern)) {
            $iniContent = $iniContent -replace [regex]::Escape($ext.pattern), $ext.replacement
        }
    }
    
    Set-Content -Path $phpIni -Value $iniContent -NoNewline
    Write-Host "✅ Extensions enabled" -ForegroundColor Green
}

# Clean up
Write-Host ""
Write-Host "Cleaning up..." -ForegroundColor Yellow
if (Test-Path $phpZipFile) {
    Remove-Item $phpZipFile -Force
    Write-Host "✅ Temporary files removed" -ForegroundColor Green
}

# Test installation
Write-Host ""
Write-Host "Testing PHP installation..." -ForegroundColor Yellow
$phpExe = Join-Path $php82Path "php.exe"
if (Test-Path $phpExe) {
    $version = & $phpExe -r "echo PHP_VERSION;" 2>&1
    Write-Host "✅ PHP installed successfully!" -ForegroundColor Green
    Write-Host "   Version: $version" -ForegroundColor Cyan
    Write-Host "   Location: $phpExe" -ForegroundColor Cyan
} else {
    Write-Host "❌ PHP executable not found!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Installation Complete!" -ForegroundColor Green
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host ""
Write-Host "1. Add PHP to PATH for this session:" -ForegroundColor White
Write-Host "   `$env:Path = `"$php82Path;`$env:Path`"" -ForegroundColor Cyan
Write-Host ""
Write-Host "2. Verify installation:" -ForegroundColor White
Write-Host "   php -v" -ForegroundColor Cyan
Write-Host ""
Write-Host "3. Run Laravel setup:" -ForegroundColor White
Write-Host "   .\quick-setup.ps1" -ForegroundColor Cyan
Write-Host ""
Write-Host "4. Start server:" -ForegroundColor White
Write-Host "   php artisan serve --host=0.0.0.0 --port=8000" -ForegroundColor Cyan
Write-Host ""

