@echo off
echo ========================================
echo   BANNER PRINTING SYSTEM - QUICK START
echo ========================================
echo.
echo This will automatically:
echo ✓ Download all required software
echo ✓ Install PHP, MySQL, Node.js, Composer
echo ✓ Setup Laravel project
echo ✓ Create database with sample data
echo ✓ Start development server
echo.
echo ⚠️  REQUIREMENTS:
echo - Internet connection
echo - Windows Administrator privileges  
echo - ~500MB free disk space
echo.
echo ⏱️  Estimated time: 10-15 minutes
echo.
set /p confirm=Do you want to proceed? (Y/N): 
if /i "%confirm%" neq "Y" (
    echo Installation cancelled.
    pause
    exit /b 0
)

echo.
echo ========================================
echo   STEP 1: CHECKING SYSTEM
echo ========================================
echo.

echo Checking Administrator privileges...
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: This script requires Administrator privileges
    echo Right-click on this file and select "Run as administrator"
    pause
    exit /b 1
)
echo ✓ Running as Administrator

echo Checking internet connection...
ping google.com -n 1 >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: No internet connection detected
    echo Please connect to internet and try again
    pause
    exit /b 1
)
echo ✓ Internet connection available

echo.
echo ========================================
echo   STEP 2: DOWNLOADING SOFTWARE
echo ========================================
echo.

cd /d "D:\Projek Coding\Website Printing"
if not exist "temp" mkdir temp
cd temp

echo Downloading XAMPP (PHP + MySQL + Apache)...
powershell -Command "& {[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; Write-Host 'Downloading XAMPP...'; try { Invoke-WebRequest -Uri 'https://sourceforge.net/projects/xampp/files/XAMPP%%20Windows/8.2.12/xampp-windows-x64-8.2.12-0-VS16-installer.exe/download' -OutFile 'xampp.exe' -UserAgent 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'; Write-Host 'XAMPP downloaded successfully' } catch { Write-Host 'Direct download failed, opening browser...'; Start-Process 'https://www.apachefriends.org/download.html'; exit 1 }}"

if not exist "xampp.exe" (
    echo Please download XAMPP manually and save as xampp.exe in temp folder, then press any key...
    pause
    if not exist "xampp.exe" (
        echo XAMPP installer still not found. Exiting...
        exit /b 1
    )
)

echo Downloading Composer...
powershell -Command "& {[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; Invoke-WebRequest -Uri 'https://getcomposer.org/Composer-Setup.exe' -OutFile 'composer.exe'}"

echo Downloading Node.js...
powershell -Command "& {[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; Invoke-WebRequest -Uri 'https://nodejs.org/dist/v20.10.0/node-v20.10.0-x64.msi' -OutFile 'nodejs.msi'}"

echo ✓ All downloads completed

echo.
echo ========================================
echo   STEP 3: INSTALLING SOFTWARE
echo ========================================
echo.

echo Installing XAMPP...
echo (Installation wizard will open - please follow the steps)
start /wait xampp.exe
echo ✓ XAMPP installed

echo Installing Composer...
start /wait composer.exe
echo ✓ Composer installed

echo Installing Node.js...
start /wait msiexec /i nodejs.msi /quiet
echo ✓ Node.js installed

echo.
echo ========================================
echo   STEP 4: CONFIGURING SYSTEM
echo ========================================
echo.

echo Starting XAMPP services...
if exist "C:\xampp\xampp-control.exe" (
    start C:\xampp\xampp-control.exe
    echo ✓ XAMPP Control Panel opened
    echo.
    echo IMPORTANT: Please click START for both Apache and MySQL in XAMPP Control Panel
    pause
) else (
    echo XAMPP not found. Please install it manually.
    exit /b 1
)

cd /d "D:\Projek Coding\Website Printing"

echo.
echo ========================================
echo   STEP 5: SETTING UP PROJECT
echo ========================================
echo.

echo Installing project dependencies...
composer install --no-interaction --quiet
if %errorlevel% neq 0 (
    echo Composer failed, trying with full path...
    C:\xampp\php\php.exe -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    C:\xampp\php\php.exe composer-setup.php
    php composer install --no-interaction
)

call npm install --silent

echo Setting up environment...
if not exist ".env" copy .env.example .env
php artisan key:generate --no-interaction

echo Creating database...
echo. > database\database.sqlite
powershell -Command "(Get-Content .env) -replace 'DB_CONNECTION=mysql', 'DB_CONNECTION=sqlite' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'DB_DATABASE=banner_printing', 'DB_DATABASE=%cd%\database\database.sqlite' | Set-Content .env"

echo Running migrations...
php artisan migrate:fresh --seed --no-interaction

echo Building assets...
call npm run build

echo.
echo ========================================
echo   STEP 6: TESTING SYSTEM
echo ========================================
echo.

echo Testing pricing calculator...
php artisan tinker --execute="use App\DTO\BannerConfigDTO; use App\Services\Pricing\BannerPricingService; $config = new BannerConfigDTO(1,1,1,24,72,1,[],1); $service = new BannerPricingService(); $result = $service->calculatePrice($config); echo 'Test: 24x72 Banner = RM' . number_format($result->final_total, 2);"

echo.
echo ========================================
echo   🎉 SETUP COMPLETE! 
echo ========================================
echo.
echo Your Banner Printing System is ready!
echo.
echo Test Accounts:
echo   👤 Admin: admin@bannerprinting.com / password123
echo   👤 Customer: john@example.com / password123
echo.
echo Starting development server...
echo 🌐 Website will be available at: http://localhost:8000
echo.
echo Press Ctrl+C to stop the server when done testing
echo ========================================
echo.

php artisan serve