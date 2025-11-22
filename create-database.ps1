# Create Database Script
# This script creates the doctor_db database using XAMPP MySQL

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Creating Database" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

$mysqlPath = "C:\xampp\mysql\bin\mysql.exe"
$dbName = "doctor_db"

if (-not (Test-Path $mysqlPath)) {
    Write-Host "❌ MySQL not found at: $mysqlPath" -ForegroundColor Red
    Write-Host "Please ensure XAMPP MySQL is installed." -ForegroundColor Yellow
    exit 1
}

Write-Host "Creating database: $dbName" -ForegroundColor Yellow

# Try to create database
try {
    $result = & $mysqlPath -u root -e "CREATE DATABASE IF NOT EXISTS $dbName;" 2>&1
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✅ Database '$dbName' created successfully!" -ForegroundColor Green
        
        # Verify database exists
        $verify = & $mysqlPath -u root -e "SHOW DATABASES LIKE '$dbName';" 2>&1
        if ($verify -match $dbName) {
            Write-Host "✅ Database verified!" -ForegroundColor Green
        }
    } else {
        Write-Host "⚠️  Database creation had issues. Error:" -ForegroundColor Yellow
        Write-Host $result -ForegroundColor Red
        
        # Try with password prompt
        Write-Host ""
        Write-Host "If you have a MySQL password, please run manually:" -ForegroundColor Yellow
        Write-Host "  C:\xampp\mysql\bin\mysql.exe -u root -p" -ForegroundColor Cyan
        Write-Host "  Then run: CREATE DATABASE doctor_db;" -ForegroundColor Cyan
    }
} catch {
    Write-Host "❌ Error creating database: $_" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please ensure:" -ForegroundColor Yellow
    Write-Host "1. XAMPP MySQL service is running" -ForegroundColor White
    Write-Host "2. MySQL is accessible" -ForegroundColor White
    Write-Host ""
    Write-Host "You can also create it manually using phpMyAdmin:" -ForegroundColor Yellow
    Write-Host "  http://localhost/phpmyadmin" -ForegroundColor Cyan
}

Write-Host ""

