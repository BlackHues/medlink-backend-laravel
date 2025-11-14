@echo off
echo Adding Windows Firewall rule for port 8000...
echo This requires Administrator privileges.
echo.
netsh advfirewall firewall add rule name="Laravel Backend Port 8000" dir=in action=allow protocol=TCP localport=8000
echo.
echo Firewall rule added!
echo If you see an error, run this script as Administrator.
pause

