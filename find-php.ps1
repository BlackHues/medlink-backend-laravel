# Quick script to find and display PHP installation
# This can help you locate PHP if it's not in your PATH

Write-Host "Searching for PHP installations..." -ForegroundColor Cyan
Write-Host ""

$found = $false

# Common PHP installation paths
$commonPaths = @(
    "C:\xampp\php",
    "C:\laragon\bin\php",
    "C:\wamp64\bin\php",
    "C:\php",
    "C:\Program Files\PHP",
    "C:\Program Files (x86)\PHP"
)

Write-Host "Checking common paths..." -ForegroundColor Yellow
foreach ($path in $commonPaths) {
    if (Test-Path $path) {
        $phpExe = Join-Path $path "php.exe"
        if (Test-Path $phpExe) {
            Write-Host "✅ Found: $phpExe" -ForegroundColor Green
            $found = $true
            & $phpExe -v
            Write-Host ""
        } elseif (Test-Path $path -PathType Container) {
            # Search in subdirectories
            $phpFiles = Get-ChildItem -Path $path -Filter "php.exe" -Recurse -ErrorAction SilentlyContinue
            foreach ($phpFile in $phpFiles) {
                Write-Host "✅ Found: $($phpFile.FullName)" -ForegroundColor Green
                $found = $true
                & $phpFile.FullName -v
                Write-Host ""
            }
        }
    }
}

# Search in Program Files
Write-Host "Searching Program Files..." -ForegroundColor Yellow
$programFilesPaths = @("C:\Program Files", "C:\Program Files (x86)")
foreach ($basePath in $programFilesPaths) {
    if (Test-Path $basePath) {
        $phpDirs = Get-ChildItem -Path $basePath -Filter "*php*" -Directory -ErrorAction SilentlyContinue
        foreach ($phpDir in $phpDirs) {
            $phpExe = Join-Path $phpDir.FullName "php.exe"
            if (Test-Path $phpExe) {
                Write-Host "✅ Found: $phpExe" -ForegroundColor Green
                $found = $true
                & $phpExe -v
                Write-Host ""
            }
        }
    }
}

if (-not $found) {
    Write-Host "❌ No PHP installation found in common locations." -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install PHP from one of these sources:" -ForegroundColor Yellow
    Write-Host "  - XAMPP: https://www.apachefriends.org/" -ForegroundColor White
    Write-Host "  - Laragon: https://laragon.org/" -ForegroundColor White
    Write-Host "  - WAMP: https://www.wampserver.com/" -ForegroundColor White
    Write-Host "  - PHP directly: https://windows.php.net/download/" -ForegroundColor White
    Write-Host ""
    Write-Host "Or manually add PHP to your system PATH." -ForegroundColor Yellow
} else {
    Write-Host "==========================================" -ForegroundColor Cyan
    Write-Host "To use PHP, add its directory to your PATH:" -ForegroundColor Yellow
    Write-Host "1. Copy the PHP directory path (e.g., C:\xampp\php)" -ForegroundColor White
    Write-Host "2. Add it to System Environment Variables > Path" -ForegroundColor White
    Write-Host "3. Restart your terminal/PowerShell" -ForegroundColor White
    Write-Host ""
    Write-Host "Or use the full path: C:\xampp\php\php.exe artisan serve" -ForegroundColor Cyan
}

