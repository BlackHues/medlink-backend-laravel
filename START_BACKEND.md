# How to Start Laravel Backend

## Prerequisites

1. **PHP 8.2+** (Required - Laravel 12 needs PHP 8.2+)
2. **MySQL** (Running via XAMPP)
3. **Database** `doctor_db` (Already created)

## Quick Start (3 Steps)

### Step 1: Install PHP 8.2+ (If Not Already Installed)

**Option A: Manual Download (Recommended)**
1. Download PHP 8.2 from: https://windows.php.net/download/
2. Choose: **PHP 8.2.x Thread Safe (TS) x64** ZIP
3. Extract to: `C:\php82`
4. Run configuration:
   ```powershell
   .\configure-php82.ps1
   ```

**Option B: Use Existing PHP 8.2+**
If you already have PHP 8.2+ installed:
```powershell
.\use-php82.ps1
```

### Step 2: Setup Database & Run Migrations

```powershell
.\quick-setup.ps1
```

This will:
- ✅ Detect PHP automatically
- ✅ Check database connection
- ✅ Run all migrations
- ✅ Clear caches

### Step 3: Start the Server

**Option A: Using Helper Script (Recommended)**
```powershell
.\start-with-php8.ps1
```

**Option B: Manual Start**
```powershell
php artisan serve --host=0.0.0.0 --port=8000
```

## Server URLs

After starting, the server will be accessible at:
- **Local**: http://127.0.0.1:8000
- **Network**: http://192.168.29.9:8000
- **API Base**: http://192.168.29.9:8000/api

## Troubleshooting

### "PHP not found"
- Run: `.\find-php.ps1` to locate PHP
- Or install PHP 8.2+ (see Step 1)

### "PHP version too old"
- You need PHP 8.2+ (current: 8.0.30)
- Install PHP 8.2+ (see Step 1)

### "Database connection failed"
- Ensure MySQL is running (XAMPP Control Panel)
- Check `.env` file database credentials
- Run: `.\create-database.ps1`

### "Port 8000 already in use"
- Stop any other server using port 8000
- Or use different port: `php artisan serve --port=9000`

## All-in-One Command (After PHP 8.2+ is Installed)

```powershell
# 1. Use PHP 8.2
.\use-php82.ps1

# 2. Setup & Start
.\quick-setup.ps1
.\start-with-php8.ps1
```

## Helper Scripts Available

| Script | Purpose |
|--------|---------|
| `find-php.ps1` | Find PHP installations |
| `use-php82.ps1` | Use PHP 8.2+ if installed |
| `configure-php82.ps1` | Configure PHP 8.2 after extraction |
| `create-database.ps1` | Create database |
| `quick-setup.ps1` | Full setup (migrations, etc.) |
| `start-with-php8.ps1` | Start server with version check |
| `start-server.ps1` | Simple server start |

## Notes

- **PHP 8.0.30 is too old** - You MUST upgrade to PHP 8.2+
- Database `doctor_db` is already created ✅
- All scripts auto-detect PHP from common locations
- Server must run on `0.0.0.0` (not `127.0.0.1`) for mobile access


