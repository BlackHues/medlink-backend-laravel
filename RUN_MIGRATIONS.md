# Run Migrations for Hospital and Job Requirements

## New Tables Created

1. **hospitals** - Hospital accounts
2. **job_requirements** - Job postings by hospitals

## Run Migrations

```bash
cd doctor_backend
php artisan migrate
```

This will create:
- `hospitals` table
- `job_requirements` table

## Verify Tables

After running migrations, verify tables exist:

```bash
php artisan tinker
```

Then in tinker:
```php
DB::table('hospitals')->count();
DB::table('job_requirements')->count();
```

Or check in phpMyAdmin/database tool.

## If Migration Fails

If you get errors:
1. Check database connection in `.env`
2. Make sure database exists
3. Try: `php artisan migrate:fresh` (⚠️ This will delete all data!)

## API Endpoints Available

### Hospital Authentication
- `POST /api/hospital/register` - Register hospital
- `POST /api/hospital/login` - Login hospital
- `GET /api/hospital/profile` - Get hospital profile (auth required)
- `POST /api/hospital/logout` - Logout (auth required)

### Job Requirements
- `GET /api/job-requirements` - Get all active requirements (public)
- `GET /api/hospital/my-requirements` - Get hospital's requirements (auth required)
- `POST /api/hospital/requirements` - Create requirement (auth required)
- `PUT /api/hospital/requirements/{id}` - Update requirement (auth required)
- `DELETE /api/hospital/requirements/{id}` - Delete requirement (auth required)

