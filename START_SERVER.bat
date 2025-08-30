@echo off
echo ========================================
echo   Starting Banner Printing System
echo ========================================
echo.

cd /d "D:\Projek Coding\Website Printing"

echo Checking project setup...
if not exist "vendor" (
    echo ERROR: Dependencies not installed! Run test_system.bat first.
    pause
    exit /b 1
)

if not exist ".env" (
    echo ERROR: Environment file missing! Run test_system.bat first.
    pause
    exit /b 1
)

echo ✓ Project ready
echo.
echo Starting Laravel development server...
echo.
echo ========================================
echo   Server running at: http://localhost:8000
echo ========================================
echo.
echo Test Accounts:
echo   Admin: admin@bannerprinting.com / password123
echo   Customer: john@example.com / password123
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

php artisan serve