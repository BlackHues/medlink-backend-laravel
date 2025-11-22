# PHP Version Upgrade Required

## Current Status
- **Installed PHP**: 8.0.30
- **Required PHP**: 8.2+ (Laravel 12 requirement)
- **Issue**: PHP 8.0 doesn't support the `readonly` keyword used in Laravel 12 dependencies

## Solutions

### Option 1: Upgrade XAMPP (Recommended)
1. Download latest XAMPP with PHP 8.2+ from: https://www.apachefriends.org/
2. Install it (you can keep your existing databases)
3. Update the scripts to use the new PHP path

### Option 2: Install PHP 8.2+ Separately
1. Download PHP 8.2+ from: https://windows.php.net/download/
2. Extract to `C:\php82` or similar
3. Update your scripts to use this path

### Option 3: Use Laragon (Alternative)
Laragon comes with multiple PHP versions:
1. Download Laragon from: https://laragon.org/
2. Install and switch to PHP 8.2 or 8.3
3. Update scripts to use Laragon's PHP path

## Quick Fix Script
After upgrading PHP, run:
```powershell
.\quick-setup.ps1
```

## Temporary Workaround
If you need to test the database setup first, you can manually create the database:
```sql
CREATE DATABASE doctor_db;
```

Then once PHP is upgraded, run migrations.

