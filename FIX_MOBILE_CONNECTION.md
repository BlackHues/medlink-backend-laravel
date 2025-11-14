# Fix Mobile Connection Issues

## Problem: "Cannot connect to server" on mobile

Even though:
- ✅ Backend is running
- ✅ IP address is correct (192.168.0.174)
- ✅ Same WiFi network

## Step-by-Step Fix

### 1. Verify Backend is Running Correctly

**CRITICAL:** Backend MUST run with `--host=0.0.0.0`:

```bash
cd doctor_backend
php artisan serve --host=0.0.0.0 --port=8000
```

You should see:
```
INFO  Server running on [http://0.0.0.0:8000]
```

**NOT** `http://127.0.0.1:8000` or `http://localhost:8000`

### 2. Test from Phone Browser FIRST

**Before testing in the app**, test in your phone's browser:

1. Open browser on phone (Chrome/Safari)
2. Go to: `http://192.168.0.174:8000/api/test`
3. You should see: `{"message":"API routes working ✅",...}`

**If this doesn't work, the backend is NOT accessible from your phone.**

### 3. Check Windows Firewall

**Windows Firewall may be blocking port 8000:**

1. Open Windows Defender Firewall
2. Click "Advanced settings"
3. Click "Inbound Rules" → "New Rule"
4. Select "Port" → Next
5. TCP, Specific local ports: `8000` → Next
6. Allow the connection → Next
7. Check all profiles → Next
8. Name: "Laravel Backend Port 8000" → Finish

**Or use PowerShell (Run as Administrator):**
```powershell
New-NetFirewallRule -DisplayName "Laravel Backend" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow
```

### 4. Check Network Connection

**Verify both devices are on the same network:**

1. On your computer, run: `ipconfig`
2. Note your WiFi adapter's IPv4 Address (should be 192.168.0.174)
3. On your phone, check WiFi settings
4. Verify phone is connected to the same WiFi network

**If phone is on mobile data or different WiFi, it won't work!**

### 5. Test with Different Methods

**Method 1: Direct IP Test**
```bash
# On your computer, test if server is listening
netstat -an | findstr :8000
```

You should see:
```
TCP    0.0.0.0:8000    0.0.0.0:0    LISTENING
```

**Method 2: Test from Computer Browser**
Open on your computer: `http://192.168.0.174:8000/api/test`
This should work if backend is running.

**Method 3: Test from Phone Browser**
Open on phone: `http://192.168.0.174:8000/api/test`
This MUST work before the app will work.

### 6. Check Laravel CORS Configuration

If you get CORS errors, check `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->api(prepend: [
        \Illuminate\Http\Middleware\HandleCors::class,
    ]);
})
```

### 7. Check for Antivirus/Firewall Software

Some antivirus software (Norton, McAfee, etc.) may block connections:
- Temporarily disable to test
- Add exception for port 8000
- Or add Laravel/PHP to allowed programs

### 8. Alternative: Use Expo Tunnel

If local network doesn't work, try Expo tunnel:

```bash
npx expo start --tunnel
```

This creates a public URL but may be slower.

## Quick Diagnostic Commands

### Check if port 8000 is open:
```bash
# Windows
netstat -an | findstr :8000

# Should show: TCP    0.0.0.0:8000    0.0.0.0:0    LISTENING
```

### Check your IP address:
```bash
ipconfig
# Look for "IPv4 Address" under your WiFi adapter
```

### Test backend from command line:
```bash
# From your computer
curl http://192.168.0.174:8000/api/test

# Should return: {"message":"API routes working ✅",...}
```

## Common Issues & Solutions

### Issue: "Connection refused"
**Solution:** Backend not running or not accessible
- Start with `--host=0.0.0.0`
- Check firewall

### Issue: "Timeout"
**Solution:** Firewall blocking or wrong network
- Check firewall settings
- Verify same WiFi network

### Issue: "Network request failed"
**Solution:** IP address incorrect or network issue
- Verify IP with `ipconfig`
- Test in phone browser first

### Issue: Works in browser but not in app
**Solution:** App cache or config issue
- Restart Expo: `npx expo start --clear`
- Check Expo console for API URL being used

## Still Not Working?

1. **Check Expo Console:**
   - Look for API Configuration logs
   - Check what URL is being used
   - Look for detailed error messages

2. **Check Backend Logs:**
   - `doctor_backend/storage/logs/laravel.log`
   - See if requests are reaching the backend

3. **Try Different Port:**
   - Change to port 8080: `php artisan serve --host=0.0.0.0 --port=8080`
   - Update `app/config.ts`: `const API_PORT = '8080';`

4. **Use ngrok (Alternative):**
   ```bash
   # Install ngrok, then:
   ngrok http 8000
   # Use the ngrok URL in app/config.ts
   ```

