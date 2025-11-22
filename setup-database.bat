@echo off
echo Setting up MySQL database...
echo.

REM Check if .env file exists
if not exist ".env" (
    echo Error: .env file not found!
    echo Please create .env file from .env.example and configure MySQL settings.
    pause
    exit /b 1
)

REM Check MySQL connection
echo Checking MySQL connection...
php artisan migrate:status
if %errorlevel% neq 0 (
    echo.
    echo Warning: Could not connect to MySQL database.
    echo Please check your .env file settings:
    echo   DB_CONNECTION=mysql
    echo   DB_HOST=127.0.0.1
    echo   DB_PORT=3306
    echo   DB_DATABASE=your_database_name
    echo   DB_USERNAME=your_username
    echo   DB_PASSWORD=your_password
    echo.
    pause
    exit /b 1
)

REM Run migrations
echo Running migrations...
php artisan migrate --force

echo.
echo Database setup complete!
echo Make sure your MySQL database is created and accessible via phpMyAdmin.
echo.
pause



