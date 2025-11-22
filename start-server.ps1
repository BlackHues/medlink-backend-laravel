# Start Laravel Backend Server
# This script starts the Laravel development server

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Starting Laravel Backend Server" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Function to find PHP automatically
function Find-PHP {
    # Common PHP installation paths
    $commonPaths = @(
        "C:\xampp\php",
        "C:\laragon\bin\php\php-8.2\php.exe",
        "C:\laragon\bin\php\php-8.1\php.exe",
        "C:\laragon\bin\php\php-8.3\php.exe",
        "C:\wamp64\bin\php\php8.2.0\php.exe",
        "C:\wamp64\bin\php\php8.1.0\php.exe",
        "C:\wamp64\bin\php\php8.3.0\php.exe",
        "C:\php",
        "C:\Program Files\PHP",
        "C:\Program Files (x86)\PHP"
    )
    
    # First, check if PHP is in PATH
    $phpInPath = Get-Command php -ErrorAction SilentlyContinue
    if ($phpInPath) {
        return $phpInPath.Source
    }
    
    # Search common installation directories
    foreach ($path in $commonPaths) {
        if (Test-Path $path) {
            if (Test-Path "$path\php.exe") {
                return "$path\php.exe"
            } elseif (Test-Path $path -PathType Container) {
                # Check for php.exe in subdirectories
                $phpExe = Get-ChildItem -Path $path -Filter "php.exe" -Recurse -ErrorAction SilentlyContinue | Select-Object -First 1
                if ($phpExe) {
                    return $phpExe.FullName
                }
            }
        }
    }
    
    # Search in Program Files
    $programFilesPaths = @("C:\Program Files", "C:\Program Files (x86)")
    foreach ($basePath in $programFilesPaths) {
        if (Test-Path $basePath) {
            $phpDirs = Get-ChildItem -Path $basePath -Filter "*php*" -Directory -ErrorAction SilentlyContinue
            foreach ($phpDir in $phpDirs) {
                $phpExe = Join-Path $phpDir.FullName "php.exe"
                if (Test-Path $phpExe) {
                    return $phpExe
                }
            }
        }
    }
    
    return $null
}

# Check if PHP is available
Write-Host "Checking for PHP..." -ForegroundColor Yellow
$phpPath = Get-Command php -ErrorAction SilentlyContinue
if (-not $phpPath) {
    Write-Host "PHP not found in PATH. Searching common installation directories..." -ForegroundColor Yellow
    $foundPhp = Find-PHP
    
    if ($foundPhp) {
        Write-Host "✅ PHP found at: $foundPhp" -ForegroundColor Green
        # Add PHP directory to PATH for this session
        $phpDir = Split-Path $foundPhp -Parent
        $env:Path = "$phpDir;$env:Path"
        Write-Host "✅ PHP directory added to PATH for this session" -ForegroundColor Green
    } else {
        Write-Host "❌ PHP is not found!" -ForegroundColor Red
        Write-Host ""
        Write-Host "Please install PHP or provide the path to PHP executable." -ForegroundColor Yellow
        Write-Host ""
        Write-Host "Common PHP installation paths:" -ForegroundColor Yellow
        Write-Host "  - XAMPP: C:\xampp\php" -ForegroundColor White
        Write-Host "  - Laragon: C:\laragon\bin\php\php-8.2" -ForegroundColor White
        Write-Host "  - WAMP: C:\wamp64\bin\php\php8.2.0" -ForegroundColor White
        Write-Host ""
        $customPath = Read-Host "Enter full path to php.exe (e.g., C:\xampp\php\php.exe) or press Enter to exit"
        if ($customPath -and (Test-Path $customPath)) {
            $phpDir = Split-Path $customPath -Parent
            $env:Path = "$phpDir;$env:Path"
            Write-Host "✅ PHP path added to session" -ForegroundColor Green
        } else {
            Write-Host "Exiting..." -ForegroundColor Red
            exit 1
        }
    }
} else {
    Write-Host "✅ PHP found: $($phpPath.Source)" -ForegroundColor Green
}

# Get current IP address for mobile access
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

