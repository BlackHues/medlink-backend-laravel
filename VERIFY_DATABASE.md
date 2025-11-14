# Verify Database Setup for MySQL

Since you already have MySQL set up in phpMyAdmin, follow these steps to verify:

## Step 1: Check .env File Configuration

Your `doctor_backend/.env` file should have these MySQL settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=your_password
```

**Important:** Replace `your_database_name` and `your_password` with your actual database credentials.

## Step 2: Verify Tables Exist

In phpMyAdmin, check if these tables exist in your database:

### Required Tables:
1. ✅ `doctors` - Main doctor table
2. ✅ `personal_access_tokens` - For Laravel Sanctum authentication
3. ✅ `migrations` - Laravel migration tracking

### Check Table Structure:

**doctors table should have these columns:**
- id
- name
- phone_number
- email (unique)
- password
- profile_photo
- professional_achievements
- medical_council_reg_no
- qualifications
- specialization
- experience
- current_hospital
- current_location
- preferred_work_type
- preferred_location
- degree_certificate
- id_proof
- medical_registration_certificate
- created_at
- updated_at

**personal_access_tokens table should have:**
- id
- tokenable_type
- tokenable_id
- name
- token (unique)
- abilities
- last_used_at
- expires_at
- created_at
- updated_at

## Step 3: Run Migrations (if tables don't exist)

If tables are missing, run:
```bash
cd doctor_backend
php artisan migrate
```

## Step 4: Test Database Connection

Test the connection:
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

If successful, you'll see the PDO object. If not, check your .env credentials.

## Step 5: Clear Cache

After updating .env, clear config cache:
```bash
php artisan config:clear
php artisan cache:clear
```

## Common Issues:

1. **Wrong database name**: Make sure DB_DATABASE matches your phpMyAdmin database name
2. **Wrong password**: Verify DB_PASSWORD is correct
3. **MySQL not running**: Start MySQL service
4. **Port mismatch**: Default is 3306, verify in phpMyAdmin
5. **Missing tables**: Run migrations

## Quick Fix Command:

```bash
cd doctor_backend
php artisan config:clear
php artisan cache:clear
php artisan migrate --force
```



