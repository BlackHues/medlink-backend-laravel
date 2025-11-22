# Quick Start Guide - Fix PHP Version Issue

## Current Problem
- ❌ PHP 8.0.30 installed (too old)
- ✅ Database `doctor_db` created
- ❌ Laravel 12 requires PHP 8.2+

## Solution Options

### Option 1: Automatic PHP 8.2 Installation (Easiest)
```powershell
.\install-php82.ps1
```
This will:
- Download PHP 8.2 automatically
- Extract to C:\php82
- Configure php.ini
- Enable required extensions

### Option 2: Manual PHP 8.2 Installation
1. Download PHP 8.2 Thread Safe (TS) x64:
   - https://windows.php.net/downloads/releases/php-8.2.15-Win32-vs16-x64.zip
   
2. Extract to: `C:\php82`

3. Copy `php.ini-development` to `php.ini`

4. Edit `php.ini` and uncomment these lines:
   ```
   extension=curl
   extension=fileinfo
   extension=mbstring
   extension=openssl
   extension=pdo_mysql
   ```

5. Add `C:\php82` to System PATH

### Option 3: Upgrade XAMPP
1. Download latest XAMPP: https://www.apachefriends.org/
2. Install (keeps your databases)
3. New XAMPP includes PHP 8.2+

### Option 4: Use Laragon (Recommended for Development)
1. Download Laragon: https://laragon.org/download/
2. Install (includes PHP 8.2, 8.3, MySQL, etc.)
3. Easy switching between PHP versions

## After Installing PHP 8.2+

### Step 1: Verify PHP Version
```powershell
.\use-php82.ps1
# Or manually:
C:\php82\php.exe -v
```

### Step 2: Run Setup
```powershell
.\quick-setup.ps1
```

### Step 3: Start Server
```powershell
.\start-with-php8.ps1
# Or:
php artisan serve --host=0.0.0.0 --port=8000
```

## Quick Commands Reference

| Task | Command |
|------|---------|
| Find PHP | `.\find-php.ps1` |
| Install PHP 8.2 | `.\install-php82.ps1` |
| Use PHP 8.2 | `.\use-php82.ps1` |
| Full Setup | `.\quick-setup.ps1` |
| Start Server | `.\start-with-php8.ps1` |
| Create DB | `.\create-database.ps1` |

## Server URLs (After Starting)
- Local: http://127.0.0.1:8000
- Network: http://192.168.29.9:8000
- API: http://192.168.29.9:8000/api

## Troubleshooting

### "PHP not found"
- Run `.\find-php.ps1` to locate PHP
- Add PHP directory to PATH
- Or use full path: `C:\php82\php.exe artisan serve`

### "Database connection failed"
- Ensure MySQL is running (XAMPP Control Panel)
- Check `.env` file database credentials
- Run `.\create-database.ps1`

### "Parse error: readonly"
- PHP version is too old (need 8.2+)
- Install PHP 8.2+ using one of the options above




