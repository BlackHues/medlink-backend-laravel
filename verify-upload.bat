@echo off
REM File Upload Verification Script
REM This script checks if everything is set up for file uploads

echo.
echo ======================================
echo FILE UPLOAD VERIFICATION SCRIPT
echo ======================================
echo.

REM Check storage directory
echo [1] Checking storage directory...
if exist "storage\app\public" (
    echo     OK: storage\app\public exists
) else (
    echo     ERROR: storage\app\public does not exist
)

REM Check public link
echo.
echo [2] Checking public storage link...
if exist "public\storage" (
    echo     OK: public\storage exists
) else (
    echo     ERROR: public\storage does not exist
)

REM Check uploads directory
echo.
echo [3] Checking uploads directory...
if exist "storage\app\public\uploads" (
    echo     OK: storage\app\public\uploads exists
    dir "storage\app\public\uploads" /s /b
) else (
    echo     CREATING: storage\app\public\uploads
    mkdir "storage\app\public\uploads"
)

REM Check logs
echo.
echo [4] Checking logs...
if exist "storage\logs\laravel.log" (
    echo     OK: Laravel log file exists
    echo.
    echo     LAST 20 LOG LINES:
    powershell -Command "Get-Content 'storage\logs\laravel.log' -Tail 20"
) else (
    echo     INFO: No log file yet (will be created on first request)
)

REM Check database columns
echo.
echo [5] Checking database setup...
echo     Run this command in tinker to verify columns:
echo     DB::table('doctors')->first()
echo.

echo.
echo ======================================
echo VERIFICATION COMPLETE
echo ======================================
echo.
