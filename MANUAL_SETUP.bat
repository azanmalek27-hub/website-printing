@echo off
echo ========================================
echo   Manual Setup (No Composer Required)
echo ========================================
echo.

cd /d "D:\Projek Coding\Website Printing"

echo [1] This will setup the system without external dependencies
echo [2] You can test the core functionality
echo.

echo Creating basic .env file...
if not exist ".env" (
    (
        echo APP_NAME="Banner Printing System"
        echo APP_ENV=local
        echo APP_KEY=base64:YourAppKeyHere
        echo APP_DEBUG=true
        echo APP_URL=http://localhost:8000
        echo.
        echo DB_CONNECTION=sqlite
        echo DB_DATABASE=%cd%\database\database.sqlite
        echo.
        echo SESSION_DRIVER=file
        echo FILESYSTEM_DISK=local
        echo QUEUE_CONNECTION=sync
        echo.
        echo MAIL_MAILER=log
    ) > .env
    echo ✓ Basic .env created
) else (
    echo ✓ .env already exists
)

echo.
echo Creating SQLite database...
if not exist "database\database.sqlite" (
    echo. > database\database.sqlite
    echo ✓ SQLite database created
) else (
    echo ✓ SQLite database exists
)

echo.
echo ========================================
echo   NEXT STEPS:
echo ========================================
echo.
echo 1. Install required software first:
echo    Run: INSTALL_REQUIREMENTS.bat
echo.
echo 2. Download and install in this order:
echo    a) XAMPP (https://www.apachefriends.org/)
echo    b) Composer (https://getcomposer.org/Composer-Setup.exe)  
echo    c) Node.js (https://nodejs.org/)
echo.
echo 3. After installing, restart command prompt
echo.
echo 4. Then run: test_system.bat
echo.
echo ========================================
echo   ALTERNATIVE: Quick PHP Test
echo ========================================
echo.
echo If you have PHP installed via XAMPP:
echo.
echo 1. Start XAMPP Control Panel
echo 2. Start Apache and MySQL
echo 3. Open new command prompt as Administrator
echo 4. Run: C:\xampp\php\php.exe artisan serve
echo.
pause