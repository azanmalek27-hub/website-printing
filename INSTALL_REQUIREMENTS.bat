@echo off
echo ========================================
echo   Installing Required Software
echo ========================================
echo.

echo This script will guide you through installing:
echo 1. Composer (PHP dependency manager)
echo 2. Node.js (for frontend assets)
echo 3. XAMPP (PHP, MySQL, Apache)
echo.

echo [1] Checking current installations...
echo.

echo Checking PHP...
php --version >nul 2>&1
if %errorlevel% equ 0 (
    echo ✓ PHP is installed
    php --version
) else (
    echo ✗ PHP not found - need to install XAMPP
)
echo.

echo Checking Composer...
composer --version >nul 2>&1
if %errorlevel% equ 0 (
    echo ✓ Composer is installed
    composer --version
) else (
    echo ✗ Composer not found - need to install
)
echo.

echo Checking Node.js...
node --version >nul 2>&1
if %errorlevel% equ 0 (
    echo ✓ Node.js is installed
    node --version
) else (
    echo ✗ Node.js not found - need to install
)
echo.

echo ========================================
echo   INSTALLATION INSTRUCTIONS
echo ========================================
echo.
echo Please install the missing software:
echo.
echo 1. XAMPP (if PHP missing):
echo    - Download: https://www.apachefriends.org/
echo    - Install to default location (C:\xampp)
echo    - Add C:\xampp\php to system PATH
echo.
echo 2. Composer (if missing):
echo    - Download: https://getcomposer.org/Composer-Setup.exe
echo    - Run installer and follow instructions
echo    - Restart command prompt after installation
echo.
echo 3. Node.js (if missing):
echo    - Download: https://nodejs.org/ (LTS version)
echo    - Install with default settings
echo    - Restart command prompt after installation
echo.
echo After installing, close this window and run test_system.bat again
echo.
pause