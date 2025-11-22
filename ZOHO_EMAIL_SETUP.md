# Zoho Email Setup for Hostinger

This guide will help you configure Zoho Mail with your Laravel application hosted on Hostinger.

## Prerequisites

1. A Zoho Mail account (free or paid)
2. A domain name configured with Zoho Mail
3. Access to your Hostinger hosting account

## Step 1: Configure Zoho Mail

1. **Sign up for Zoho Mail** (if you haven't already)
   - Go to https://www.zoho.com/mail/
   - Sign up with your domain email (e.g., noreply@yourdomain.com)

2. **Set up your domain in Zoho**
   - Add your domain to Zoho Mail
   - Verify domain ownership by adding DNS records
   - Configure MX records as provided by Zoho

## Step 2: Generate App Password

1. **Enable Two-Factor Authentication (2FA)**
   - Go to Zoho Account Security: https://accounts.zoho.com/home#security
   - Enable 2FA if not already enabled

2. **Generate App Password**
   - Go to: https://accounts.zoho.com/home#security/app-passwords
   - Click "Generate New Password"
   - Give it a name (e.g., "Laravel App")
   - Copy the generated password (you'll need this for .env file)

## Step 3: Configure Laravel .env File

Add the following configuration to your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.zoho.com
MAIL_PORT=587
MAIL_USERNAME=your-email@yourdomain.com
MAIL_PASSWORD=your-zoho-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@yourdomain.com
MAIL_FROM_NAME="Alverstone MedLink"
```

### Configuration Details:

- **MAIL_HOST**: `smtp.zoho.com` (for Zoho Mail)
- **MAIL_PORT**: `587` (for TLS) or `465` (for SSL)
- **MAIL_ENCRYPTION**: `tls` (for port 587) or `ssl` (for port 465)
- **MAIL_USERNAME**: Your full Zoho email address
- **MAIL_PASSWORD**: The App Password generated in Step 2
- **MAIL_FROM_ADDRESS**: Should match MAIL_USERNAME
- **MAIL_FROM_NAME**: Display name for emails

## Step 4: Test Email Configuration

1. **Clear Laravel config cache**:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

2. **Test email sending**:
   ```bash
   php artisan tinker
   ```
   Then run:
   ```php
   Mail::raw('Test email', function ($message) {
       $message->to('your-test-email@gmail.com')
                ->subject('Test Email');
   });
   ```

## Step 5: Hostinger-Specific Configuration

If you're using Hostinger shared hosting:

1. **Check PHP mail() function**:
   - Some Hostinger plans may have restrictions
   - SMTP (Zoho) is recommended over PHP mail()

2. **Firewall Settings**:
   - Ensure outbound SMTP connections (port 587/465) are allowed
   - Contact Hostinger support if emails are blocked

3. **PHP Configuration**:
   - Ensure `allow_url_fopen` is enabled
   - Check PHP version compatibility (Laravel 11 requires PHP 8.2+)

## Troubleshooting

### Emails not sending:

1. **Check logs**:
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Verify credentials**:
   - Double-check email and app password
   - Ensure 2FA is enabled on Zoho account

3. **Test SMTP connection**:
   ```bash
   php artisan tinker
   ```
   ```php
   try {
       Mail::raw('Test', function($m) {
           $m->to('test@example.com')->subject('Test');
       });
       echo "Email sent successfully!";
   } catch (\Exception $e) {
       echo "Error: " . $e->getMessage();
   }
   ```

### Common Issues:

- **"Authentication failed"**: Check app password is correct
- **"Connection timeout"**: Check firewall settings on Hostinger
- **"SSL/TLS error"**: Try changing port from 587 to 465 and encryption to ssl

## Alternative: Using Zoho API (Advanced)

For higher email volumes, consider using Zoho Mail API instead of SMTP. This requires additional configuration and API credentials.

## Support

- Zoho Mail Support: https://help.zoho.com/portal/en/kb/mail
- Laravel Mail Documentation: https://laravel.com/docs/mail
- Hostinger Support: https://www.hostinger.com/contact

