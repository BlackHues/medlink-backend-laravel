# Admin Panel Login Credentials

## Super Admin Account

**Email:** `admin@medlink.com`  
**Password:** `Admin@123`  
**Role:** `super_admin`

## How to Login

### API Login (For React Native App)
```bash
POST http://YOUR_IP:8000/api/admin/login
Content-Type: application/json

{
  "email": "admin@medlink.com",
  "password": "Admin@123"
}
```

**Response:**
```json
{
  "status": true,
  "message": "Login successful!",
  "token": "your-auth-token",
  "admin": {
    "id": 1,
    "name": "Super Admin",
    "email": "admin@medlink.com",
    "role": "super_admin"
  }
}
```

### Web Login (For Admin Panel)
Visit: `http://YOUR_IP:8000/admin/login`

Use the same credentials:
- Email: `admin@medlink.com`
- Password: `Admin@123`

## Create New Super Admin

Run the seeder:
```bash
php artisan db:seed --class=AdminSeeder
```

Or use the PowerShell script:
```powershell
.\create-super-admin.ps1
```

## Change Password

To change the password, you can:
1. Update directly in database
2. Create a new seeder with different password
3. Use Laravel Tinker:
```bash
php artisan tinker
$admin = App\Models\Admin::where('email', 'admin@medlink.com')->first();
$admin->password = Hash::make('NewPassword123');
$admin->save();
```

## Admin Features

- ✅ View all doctors
- ✅ View all hospitals
- ✅ Verify doctor accounts
- ✅ Verify hospital accounts
- ✅ Manage job applications
- ✅ Manage job sessions
- ✅ View payment history
- ✅ Dashboard statistics

