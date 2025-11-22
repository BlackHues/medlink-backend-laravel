# OTP Email Debugging Guide

## Current Issue
Your mail configuration is set to **'log'** mode, which means emails are being saved to log files instead of actually being sent.

## Quick Fix - View OTP in Response

I've updated the code so that in development mode, the OTP is returned in the API response. Check the response when you call `/api/send-otp`:

```json
{
  "status": true,
  "message": "OTP sent successfully to your email",
  "otp": "123456",  // ← OTP is here in development mode!
  "debug": true,
  "expires_at": "2025-01-20 10:15:00"
}
```

## Check OTP Status

### 1. Check OTP for an email:
```
GET http://YOUR_IP:8000/api/debug/otp-status/YOUR_EMAIL
```

### 2. View recent OTPs:
```
GET http://YOUR_IP:8000/api/debug/recent-otps
```

### 3. Check mail configuration:
```
GET http://YOUR_IP:8000/api/debug/mail-config
```

### 4. Test email sending:
```
GET http://YOUR_IP:8000/api/debug/test-email/YOUR_EMAIL
```

## View Logged Emails

Since mail is set to 'log', check the log file:
```
doctor_backend/storage/logs/laravel.log
```

Search for "OTP" in the log file to see all OTP emails.

## Setup Real Email (SMTP)

To actually send emails, update `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Alverstone MedLink"
```

Then restart the server.

## For Development - Use Log Mailer

If you want to keep using log mailer (recommended for development), the OTP will be:
1. Saved in database (check `email_verifications` table)
2. Returned in API response (in development mode)
3. Logged in `storage/logs/laravel.log`

