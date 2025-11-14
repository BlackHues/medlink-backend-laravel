@echo off
echo Checking if port 8000 is listening...
netstat -an | findstr :8000
echo.
echo If you see "LISTENING" above, the server is running.
echo If you see "0.0.0.0:8000", it's accessible from network.
echo If you see "127.0.0.1:8000", it's ONLY accessible locally (WRONG for mobile).
pause

