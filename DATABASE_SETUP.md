# Database Setup Guide

## Issue: Database Connection Error

The error `SQLSTATE[HY000] [2002] No connection could be made` indicates the database is not configured or not running.

## Quick Fix Steps:

### Option 1: Use SQLite (Easiest - Recommended for Development)

1. **Create the database file:**
   ```bash
   cd doctor_backend
   touch database/database.sqlite
   ```
   Or create it manually: Create an empty file named `database.sqlite` in the `database` folder.

2. **Update .env file:**
   Make sure your `.env` file has:
   ```
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```
   (Remove or comment out DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD)

3. **Run migrations:**
   ```bash
   php artisan migrate
   ```

### Option 2: Use MySQL

1. **Create a MySQL database:**
   ```sql
   CREATE DATABASE doctor_backend;
   ```

2. **Update .env file:**
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=doctor_backend
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

3. **Run migrations:**
   ```bash
   php artisan migrate
   ```

## Verify Setup:

After setup, test the connection:
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

If successful, you'll see the PDO object. If not, check your database configuration.



