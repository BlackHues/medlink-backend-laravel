# Email Setup Guide - SMTP Configuration

## Quick Setup

Run the PowerShell script:
```powershell
.\setup-email-smtp.ps1
```

This will add basic SMTP configuration to your `.env` file.

## Manual Setup

Add these lines to your `.env` file:

```env
# Email Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Alverstone MedLink"
```

## Gmail Setup

### Step 1: Enable 2-Step Verification
1. Go to [Google Account Settings](https://myaccount.google.com/)
2. Security → 2-Step Verification
3. Enable it if not already enabled

### Step 2: Generate App Password
1. Go to [App Passwords](https://myaccount.google.com/apppasswords)
2. Select "Mail" and "Other (Custom name)"
3. Enter "Laravel App" as name
4. Click "Generate"
5. Copy the 16-character password
6. Use this in `MAIL_PASSWORD` in `.env`

### Step 3: Update .env
```env
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=abcd efgh ijkl mnop  # ← 16-char app password
MAIL_FROM_ADDRESS=your-email@gmail.com
```

## Other Email Providers

### Outlook/Hotmail
```env
MAIL_HOST=smtp-mail.outlook.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
```

### Yahoo
```env
MAIL_HOST=smtp.mail.yahoo.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
```

### Custom SMTP Server
```env
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=587  # or 465 for SSL
MAIL_ENCRYPTION=tls  # or ssl for port 465
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
```

## Testing

### Test Email Sending
```bash
GET http://YOUR_IP:8000/api/debug/test-email/YOUR_EMAIL
```

### Check Mail Configuration
```bash
GET http://YOUR_IP:8000/api/debug/mail-config
```

### Check OTP Status
```bash
GET http://YOUR_IP:8000/api/debug/otp-status/YOUR_EMAIL
```

## Troubleshooting

### Emails not sending?
1. Check `.env` file has correct values
2. Restart Laravel server: `php artisan serve`
3. Check logs: `storage/logs/laravel.log`
4. Verify SMTP credentials are correct
5. Check firewall allows port 587/465

### Gmail "Less secure app" error?
- Use App Password instead of regular password
- Make sure 2-Step Verification is enabled

### Still using log mailer?
- Make sure `MAIL_MAILER=smtp` in `.env`
- Clear config cache: `php artisan config:clear`

## Development Mode (Log Emails)

If you want to keep logging emails for development:
```env
MAIL_MAILER=log
```

OTPs will be:
- Saved in database
- Logged in `storage/logs/laravel.log`
- Returned in API response (in dev mode)

