@echo off
echo Setting up database...

REM Create SQLite database file if it doesn't exist
if not exist "database\database.sqlite" (
    echo Creating database.sqlite file...
    type nul > database\database.sqlite
    echo Database file created!
) else (
    echo Database file already exists.
)

REM Run migrations
echo Running migrations...
php artisan migrate --force

echo.
echo Database setup complete!
echo.
pause



