# Fix Database Connection Issue

Since you already have MySQL set up in phpMyAdmin, follow these steps:

## Step 1: Verify Database Connection

Run this command to test your database connection:
```bash
cd doctor_backend
php check-database.php
```

Or test manually:
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

## Step 2: Check if Tables Exist

In phpMyAdmin:
1. Select your database `doctor_db`
2. Check if these tables exist:
   - ✅ `doctors`
   - ✅ `personal_access_tokens`
   - ✅ `migrations`

## Step 3: If Tables Don't Exist, Run Migrations

```bash
cd doctor_backend
php artisan migrate
```

This will create all necessary tables.

## Step 4: If Tables Exist but Structure is Wrong

If tables exist but columns are missing, you can:

**Option A: Drop and recreate (WARNING: This will delete data)**
```bash
php artisan migrate:fresh
```

**Option B: Create missing columns manually in phpMyAdmin**

## Step 5: Clear Cache and Restart Server

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

Then restart your Laravel server:
```bash
php artisan serve
```

## Step 6: Verify .env File

Make sure your `.env` file has:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=doctor_db
DB_USERNAME=root
DB_PASSWORD=
```

**Important:** If your MySQL password is not empty, add it to `DB_PASSWORD`.

## Step 7: Check MySQL is Running

Make sure MySQL service is running:
- Open XAMPP/WAMP control panel
- Start MySQL service
- Or check Windows Services for MySQL

## Common Issues:

1. **"No connection could be made"** → MySQL service not running
2. **"Access denied"** → Wrong username/password in .env
3. **"Unknown database"** → Database name doesn't exist
4. **"Table doesn't exist"** → Run migrations

## Quick Fix:

```bash
cd doctor_backend
php artisan config:clear
php artisan cache:clear
php artisan migrate --force
php artisan serve
```



