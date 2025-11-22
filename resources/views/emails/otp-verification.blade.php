<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification OTP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2563eb;
            margin: 0;
        }
        .otp-box {
            background-color: #f8fafc;
            border: 2px dashed #2563eb;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
        }
        .otp-code {
            font-size: 32px;
            font-weight: bold;
            color: #2563eb;
            letter-spacing: 8px;
            margin: 10px 0;
        }
        .message {
            margin: 20px 0;
            color: #64748b;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }
        .warning {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Alverstone MedLink</h1>
            <p>Email Verification</p>
        </div>
        
        @if($name)
        <p>Hello {{ $name }},</p>
        @else
        <p>Hello,</p>
        @endif
        
        <p class="message">
            Thank you for registering with Alverstone MedLink! Please use the OTP (One-Time Password) below to verify your email address.
        </p>
        
        <div class="otp-box">
            <p style="margin: 0 0 10px 0; color: #64748b; font-size: 14px;">Your Verification Code:</p>
            <div class="otp-code">{{ $otp }}</div>
            <p style="margin: 10px 0 0 0; color: #64748b; font-size: 12px;">This code will expire in 10 minutes</p>
        </div>
        
        <div class="warning">
            <strong>⚠️ Security Notice:</strong> Never share this OTP with anyone. Alverstone MedLink staff will never ask for your OTP.
        </div>
        
        <p class="message">
            If you didn't request this verification code, please ignore this email or contact our support team.
        </p>
        
        <div class="footer">
            <p>© {{ date('Y') }} Alverstone MedLink. All rights reserved.</p>
            <p>This is an automated email, please do not reply.</p>
        </div>
    </div>
</body>
</html>

