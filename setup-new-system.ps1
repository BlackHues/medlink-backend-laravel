# Setup Script for New Laravel Backend System
# This script sets up the database, runs migrations, and starts the server

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Laravel Backend Setup - New System" -ForegroundColor Cyan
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
        & $foundPhp -v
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
            & $customPath -v
        } else {
            Write-Host "Exiting..." -ForegroundColor Red
            exit 1
        }
    }
} else {
    Write-Host "✅ PHP found: $($phpPath.Source)" -ForegroundColor Green
    php -v
}

Write-Host ""

# Check if .env file exists
Write-Host "Checking .env file..." -ForegroundColor Yellow
if (-not (Test-Path ".env")) {
    Write-Host "❌ .env file not found!" -ForegroundColor Red
    if (Test-Path ".env.example") {
        Write-Host "Creating .env from .env.example..." -ForegroundColor Yellow
        Copy-Item ".env.example" ".env"
        Write-Host "✅ .env file created" -ForegroundColor Green
        Write-Host "⚠️  Please edit .env file and configure database settings!" -ForegroundColor Yellow
        Write-Host "   Required settings:" -ForegroundColor Yellow
        Write-Host "   - DB_CONNECTION=mysql" -ForegroundColor White
        Write-Host "   - DB_HOST=127.0.0.1" -ForegroundColor White
        Write-Host "   - DB_PORT=3306" -ForegroundColor White
        Write-Host "   - DB_DATABASE=doctor_db" -ForegroundColor White
        Write-Host "   - DB_USERNAME=root" -ForegroundColor White
        Write-Host "   - DB_PASSWORD=(your password)" -ForegroundColor White
        Write-Host ""
        $continue = Read-Host "Press Enter after configuring .env file to continue"
    } else {
        Write-Host "❌ .env.example file not found!" -ForegroundColor Red
        exit 1
    }
} else {
    Write-Host "✅ .env file exists" -ForegroundColor Green
}

Write-Host ""

# Generate application key if needed
Write-Host "Checking application key..." -ForegroundColor Yellow
$envContent = Get-Content .env -Raw
if ($envContent -notmatch "APP_KEY=base64:") {
    Write-Host "Generating application key..." -ForegroundColor Yellow
    php artisan key:generate
    Write-Host "✅ Application key generated" -ForegroundColor Green
} else {
    Write-Host "✅ Application key exists" -ForegroundColor Green
}

Write-Host ""

# Check MySQL connection and create database
Write-Host "Checking database connection..." -ForegroundColor Yellow
try {
    # Try to get database name from .env
    $dbName = ""
    $dbUser = ""
    $dbPass = ""
    $dbHost = ""
    
    $envLines = Get-Content .env
    foreach ($line in $envLines) {
        if ($line -match "^DB_DATABASE=(.+)") {
            $dbName = $matches[1].Trim()
        }
        if ($line -match "^DB_USERNAME=(.+)") {
            $dbUser = $matches[1].Trim()
        }
        if ($line -match "^DB_PASSWORD=(.+)") {
            $dbPass = $matches[1].Trim()
        }
        if ($line -match "^DB_HOST=(.+)") {
            $dbHost = $matches[1].Trim()
        }
    }
    
    if (-not $dbName) {
        Write-Host "⚠️  Could not read DB_DATABASE from .env" -ForegroundColor Yellow
        $dbName = Read-Host "Enter database name (default: doctor_db)"
        if (-not $dbName) { $dbName = "doctor_db" }
    }
    
    Write-Host "Database name: $dbName" -ForegroundColor Cyan
    Write-Host "Database host: $dbHost" -ForegroundColor Cyan
    Write-Host "Database user: $dbUser" -ForegroundColor Cyan
    
    # Try to create database using MySQL command
    Write-Host "Attempting to create database if it doesn't exist..." -ForegroundColor Yellow
    
    $mysqlPath = Get-Command mysql -ErrorAction SilentlyContinue
    if ($mysqlPath) {
        $createDbCmd = "CREATE DATABASE IF NOT EXISTS \`$dbName\`;"
        if ($dbPass) {
            $mysqlArgs = "-h$dbHost", "-u$dbUser", "-p$dbPass", "-e", $createDbCmd
        } else {
            $mysqlArgs = "-h$dbHost", "-u$dbUser", "-e", $createDbCmd
        }
        
        & mysql $mysqlArgs 2>&1 | Out-Null
        if ($LASTEXITCODE -eq 0) {
            Write-Host "✅ Database '$dbName' is ready" -ForegroundColor Green
        } else {
            Write-Host "⚠️  Could not create database automatically. Please create it manually:" -ForegroundColor Yellow
            Write-Host "   CREATE DATABASE $dbName;" -ForegroundColor White
        }
    } else {
        Write-Host "⚠️  MySQL command not found. Please create database manually:" -ForegroundColor Yellow
        Write-Host "   CREATE DATABASE $dbName;" -ForegroundColor White
        Write-Host "   Or use phpMyAdmin to create the database." -ForegroundColor White
    }
    
} catch {
    Write-Host "⚠️  Could not check database automatically" -ForegroundColor Yellow
    Write-Host "   Please ensure MySQL is running and database '$dbName' exists" -ForegroundColor Yellow
}

Write-Host ""

# Test database connection
Write-Host "Testing database connection..." -ForegroundColor Yellow
php artisan migrate:status 2>&1 | Out-Null
if ($LASTEXITCODE -eq 0) {
    Write-Host "✅ Database connection successful!" -ForegroundColor Green
} else {
    Write-Host "❌ Database connection failed!" -ForegroundColor Red
    Write-Host "Please check:" -ForegroundColor Yellow
    Write-Host "1. MySQL service is running" -ForegroundColor White
    Write-Host "2. Database '$dbName' exists" -ForegroundColor White
    Write-Host "3. Credentials in .env file are correct" -ForegroundColor White
    Write-Host ""
    $continue = Read-Host "Press Enter to continue anyway (migrations may fail)"
}

Write-Host ""

# Run migrations
Write-Host "Running database migrations..." -ForegroundColor Yellow
php artisan migrate --force
if ($LASTEXITCODE -eq 0) {
    Write-Host "✅ Migrations completed successfully!" -ForegroundColor Green
} else {
    Write-Host "❌ Migrations failed!" -ForegroundColor Red
    Write-Host "Please check the error messages above." -ForegroundColor Yellow
    exit 1
}

Write-Host ""

# Clear caches
Write-Host "Clearing caches..." -ForegroundColor Yellow
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
Write-Host "✅ Caches cleared" -ForegroundColor Green

Write-Host ""

# Summary
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Setup Complete!" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host "1. Start the Laravel server:" -ForegroundColor White
Write-Host "   php artisan serve --host=0.0.0.0 --port=8000" -ForegroundColor Cyan
Write-Host ""
Write-Host "2. The server will be accessible at:" -ForegroundColor White
Write-Host "   http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host "   http://192.168.29.9:8000 (for mobile devices)" -ForegroundColor Cyan
Write-Host ""
Write-Host "3. API endpoints will be available at:" -ForegroundColor White
Write-Host "   http://192.168.29.9:8000/api" -ForegroundColor Cyan
Write-Host ""

