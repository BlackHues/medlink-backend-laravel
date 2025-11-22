# Quick OTP Status Checker
# This script checks if OTP system is working

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "OTP System Status Check" -ForegroundColor Yellow
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Check if PHP is available
if (Test-Path "C:\xampp\php\php.exe") {
    $env:Path = "C:\xampp\php;$env:Path"
    Write-Host "✅ PHP found" -ForegroundColor Green
} else {
    Write-Host "❌ PHP not found" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Checking recent OTPs..." -ForegroundColor Yellow

# Use MySQL directly to check OTPs
if (Test-Path "C:\xampp\mysql\bin\mysql.exe") {
    $mysqlPath = "C:\xampp\mysql\bin\mysql.exe"
    
    $query = "SELECT email, otp, type, verified, created_at, expires_at FROM email_verifications ORDER BY created_at DESC LIMIT 5;"
    
    $result = & $mysqlPath -u root doctor_db -e $query 2>&1
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host ""
        Write-Host "Recent OTPs:" -ForegroundColor Green
        Write-Host $result
    } else {
        Write-Host "Could not query database" -ForegroundColor Yellow
    }
} else {
    Write-Host "MySQL not found, using Laravel..." -ForegroundColor Yellow
    php artisan tinker --execute="`$otps = App\Models\EmailVerification::orderBy('created_at', 'desc')->limit(5)->get(); foreach(`$otps as `$otp) { echo `$otp->email . ' | OTP: ' . `$otp->otp . ' | ' . `$otp->created_at . PHP_EOL; }"
}

Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Email Configuration:" -ForegroundColor Yellow
Write-Host "==========================================" -ForegroundColor Cyan

# Check mail config from .env (basic check)
if (Test-Path ".env") {
    $envContent = Get-Content ".env" | Where-Object { $_ -match "^MAIL_" }
    Write-Host ""
    foreach ($line in $envContent) {
        if ($line -match "MAIL_PASSWORD") {
            Write-Host "  MAIL_PASSWORD=***" -ForegroundColor Gray
        } else {
            Write-Host "  $line" -ForegroundColor White
        }
    }
}

Write-Host ""
Write-Host "To get OTP for an email:" -ForegroundColor Cyan
Write-Host "  GET http://YOUR_IP:8000/api/debug/otp-status/YOUR_EMAIL" -ForegroundColor Gray
Write-Host ""

