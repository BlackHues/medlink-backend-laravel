# Create Super Admin User
# This script creates a super admin user for the admin panel

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Creating Super Admin User" -ForegroundColor Yellow
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Check if PHP is available
if (Test-Path "C:\xampp\php\php.exe") {
    $env:Path = "C:\xampp\php;$env:Path"
    Write-Host "✅ PHP found" -ForegroundColor Green
} else {
    Write-Host "❌ PHP not found. Please run: .\add-php-to-path.ps1" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Running seeder..." -ForegroundColor Yellow
php artisan db:seed --class=AdminSeeder

Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "✅ Super Admin Created!" -ForegroundColor Green
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Login Credentials:" -ForegroundColor Yellow
Write-Host "  Email: admin@medlink.com" -ForegroundColor White
Write-Host "  Password: Admin@123" -ForegroundColor White
Write-Host ""
Write-Host "API Login Endpoint:" -ForegroundColor Cyan
Write-Host "  POST http://YOUR_IP:8000/api/admin/login" -ForegroundColor Gray
Write-Host ""

