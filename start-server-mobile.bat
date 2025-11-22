@echo off
echo ==========================================
echo Starting Laravel Server for Mobile Access
echo ==========================================
echo.
echo This will start the server on ALL network interfaces (0.0.0.0)
echo so your mobile device can connect to it.
echo.
echo Your mobile device must be on the same WiFi network.
echo.
echo Press Ctrl+C to stop the server
echo.

cd /d "%~dp0"

REM Start Laravel server on all interfaces
php artisan serve --host=0.0.0.0 --port=8000

pause

