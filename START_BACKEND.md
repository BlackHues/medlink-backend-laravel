# Starting Backend Server for Mobile Testing

## Important: Use --host=0.0.0.0

When testing on mobile devices, you MUST start the Laravel server with `--host=0.0.0.0` to make it accessible from other devices on your network.

## Steps:

### 1. Navigate to backend directory
```bash
cd doctor_backend
```

### 2. Start Laravel server with network access
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### 3. Verify server is running
You should see:
```
INFO  Server running on [http://0.0.0.0:8000]
```

### 4. Test from your computer
Open browser and go to: `http://localhost:8000/api/test`
You should see: `{"message":"API routes working ✅"}`

### 5. Test from your phone (same WiFi network)
1. Find your computer's IP address (e.g., 192.168.1.100)
2. Open browser on phone
3. Go to: `http://192.168.1.100:8000/api/test`
4. You should see: `{"message":"API routes working ✅"}`

### 6. Update mobile app config
1. Open `AlverstoneMedLink/app/config.ts`
2. Replace `YOUR_IP_HERE` with your computer's IP (e.g., `192.168.1.100`)
3. Restart Expo: `npx expo start --clear`

## Troubleshooting

### "Connection Refused" on mobile
- ✅ Make sure server is running with `--host=0.0.0.0`
- ✅ Check firewall allows port 8000
- ✅ Verify phone and computer are on same WiFi
- ✅ Test in phone browser first

### CORS Errors
- The API routes should work without CORS issues
- If you get CORS errors, check `bootstrap/app.php` middleware configuration

### Port Already in Use
```bash
# Kill process on port 8000
# Windows:
netstat -ano | findstr :8000
taskkill /PID <PID> /F

# Mac/Linux:
lsof -ti:8000 | xargs kill
```

## Quick Start Script

Create a file `start-server.bat` (Windows) or `start-server.sh` (Mac/Linux):

**Windows (start-server.bat):**
```batch
@echo off
cd doctor_backend
php artisan serve --host=0.0.0.0 --port=8000
```

**Mac/Linux (start-server.sh):**
```bash
#!/bin/bash
cd doctor_backend
php artisan serve --host=0.0.0.0 --port=8000
```

Then run:
```bash
# Windows
start-server.bat

# Mac/Linux
chmod +x start-server.sh
./start-server.sh
```

