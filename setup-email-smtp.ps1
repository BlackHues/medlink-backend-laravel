# Setup Basic SMTP Email Configuration
# This script adds Gmail SMTP settings to .env file

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Setting Up SMTP Email Configuration" -ForegroundColor Yellow
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

$envFile = ".env"

if (-not (Test-Path $envFile)) {
    Write-Host "❌ .env file not found!" -ForegroundColor Red
    Write-Host "Creating from .env.example..." -ForegroundColor Yellow
    if (Test-Path ".env.example") {
        Copy-Item ".env.example" ".env"
    } else {
        Write-Host "❌ .env.example also not found!" -ForegroundColor Red
        exit 1
    }
}

Write-Host "✅ .env file found" -ForegroundColor Green
Write-Host ""

# Read current .env
$envContent = Get-Content $envFile -Raw

# Remove existing mail config if present
$envContent = $envContent -replace "(?m)^MAIL_MAILER=.*$", ""
$envContent = $envContent -replace "(?m)^MAIL_HOST=.*$", ""
$envContent = $envContent -replace "(?m)^MAIL_PORT=.*$", ""
$envContent = $envContent -replace "(?m)^MAIL_USERNAME=.*$", ""
$envContent = $envContent -replace "(?m)^MAIL_PASSWORD=.*$", ""
$envContent = $envContent -replace "(?m)^MAIL_ENCRYPTION=.*$", ""
$envContent = $envContent -replace "(?m)^MAIL_FROM_ADDRESS=.*$", ""
$envContent = $envContent -replace "(?m)^MAIL_FROM_NAME=.*$", ""

# Add new mail configuration
$mailConfig = @"

# ============================================
# Email Configuration (SMTP)
# ============================================
# Mail Driver: smtp, log, array, etc.
MAIL_MAILER=smtp

# Gmail SMTP Settings (Change these to your email)
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls

# Email From Address
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Alverstone MedLink"

"@

# Append mail config to .env
$envContent = $envContent.TrimEnd() + "`n`n" + $mailConfig

# Write back to .env
$envContent | Set-Content $envFile -NoNewline

Write-Host "✅ Email configuration added to .env" -ForegroundColor Green
Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Edit .env file and update:" -ForegroundColor White
Write-Host "   - MAIL_USERNAME: your Gmail address" -ForegroundColor Gray
Write-Host "   - MAIL_PASSWORD: your Gmail App Password" -ForegroundColor Gray
Write-Host "   - MAIL_FROM_ADDRESS: your Gmail address" -ForegroundColor Gray
Write-Host ""
Write-Host "2. How to get Gmail App Password:" -ForegroundColor Yellow
Write-Host "   a. Go to Google Account Settings" -ForegroundColor Gray
Write-Host "   b. Security → 2-Step Verification (enable if not)" -ForegroundColor Gray
Write-Host "   c. App Passwords → Generate new app password" -ForegroundColor Gray
Write-Host "   d. Use that 16-character password in MAIL_PASSWORD" -ForegroundColor Gray
Write-Host ""
Write-Host "3. For other email providers:" -ForegroundColor Yellow
Write-Host "   - Outlook: smtp-mail.outlook.com:587" -ForegroundColor Gray
Write-Host "   - Yahoo: smtp.mail.yahoo.com:587" -ForegroundColor Gray
Write-Host "   - Custom SMTP: Update MAIL_HOST and MAIL_PORT" -ForegroundColor Gray
Write-Host ""
Write-Host "4. Test email:" -ForegroundColor Yellow
Write-Host "   GET http://YOUR_IP:8000/api/debug/test-email/YOUR_EMAIL" -ForegroundColor Gray
Write-Host ""
Write-Host "5. Restart Laravel server after changes" -ForegroundColor Yellow
Write-Host ""

