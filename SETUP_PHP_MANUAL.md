# Manual PHP 8.2 Setup - Quick Guide

## Step 1: Download PHP 8.2
1. Go to: **https://windows.php.net/download/**
2. Under **PHP 8.2**, download:
   - **Thread Safe (TS) x64** ZIP file
   - Example: `php-8.2.15-Win32-vs16-x64.zip`

## Step 2: Extract PHP
1. Extract the ZIP file to: **C:\php82**
2. You should have: `C:\php82\php.exe`

## Step 3: Configure PHP
1. In `C:\php82`, copy `php.ini-development` to `php.ini`
2. Open `php.ini` in Notepad
3. Find and uncomment (remove the `;`) these lines:
   ```
   extension=curl
   extension=fileinfo
   extension=mbstring
   extension=openssl
   extension=pdo_mysql
   ```

## Step 4: Use PHP
After setup, run:
```powershell
cd doctor_backend
.\use-php82.ps1
php artisan serve --host=0.0.0.0 --port=8000
```

## Alternative: Use Setup Script
After extracting to C:\php82, run:
```powershell
.\configure-php82.ps1
```

This will automatically configure php.ini for you!




