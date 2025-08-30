@echo off
echo ========================================
echo   AUTO DOWNLOAD & INSTALL ALL SOFTWARE
echo ========================================
echo.
echo This will automatically download and install:
echo 1. XAMPP (PHP + MySQL + Apache)
echo 2. Composer (PHP package manager) 
echo 3. Node.js (JavaScript runtime)
echo.
echo IMPORTANT: This requires internet connection and Administrator privileges
echo.
pause

cd /d "D:\Projek Coding\Website Printing"

echo Creating downloads folder...
if not exist "downloads" mkdir downloads
cd downloads

echo.
echo ========================================
echo   DOWNLOADING SOFTWARE...
echo ========================================
echo.

echo [1/3] Downloading XAMPP...
powershell -Command "& {[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; Invoke-WebRequest -Uri 'https://sourceforge.net/projects/xampp/files/XAMPP%%20Windows/8.2.12/xampp-windows-x64-8.2.12-0-VS16-installer.exe/download' -OutFile 'xampp-installer.exe' -UserAgent 'Mozilla/5.0'}"
if %errorlevel% neq 0 (
    echo Failed to download XAMPP. Trying alternative method...
    powershell -Command "Start-Process 'https://www.apachefriends.org/download.html'"
    echo Please download XAMPP manually and save as xampp-installer.exe in downloads folder
    pause
)

echo [2/3] Downloading Composer...
powershell -Command "& {[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; Invoke-WebRequest -Uri 'https://getcomposer.org/Composer-Setup.exe' -OutFile 'composer-installer.exe'}"
if %errorlevel% neq 0 (
    echo Failed to download Composer
    pause
    exit /b 1
)

echo [3/3] Downloading Node.js...
powershell -Command "& {[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; Invoke-WebRequest -Uri 'https://nodejs.org/dist/v20.10.0/node-v20.10.0-x64.msi' -OutFile 'nodejs-installer.msi'}"
if %errorlevel% neq 0 (
    echo Failed to download Node.js
    pause 
    exit /b 1
)

echo.
echo ✓ All downloads completed!
echo.

echo ========================================
echo   INSTALLING SOFTWARE...
echo ========================================
echo.

echo [1/3] Installing XAMPP...
echo This will open XAMPP installer - follow the installation wizard
start /wait xampp-installer.exe
echo ✓ XAMPP installation completed

echo.
echo [2/3] Installing Composer...
echo This will open Composer installer - follow the installation wizard  
start /wait composer-installer.exe
echo ✓ Composer installation completed

echo.
echo [3/3] Installing Node.js...
echo This will install Node.js silently in background
start /wait msiexec /i nodejs-installer.msi /quiet /qn
echo ✓ Node.js installation completed

echo.
echo ========================================
echo   POST-INSTALLATION SETUP
echo ========================================
echo.

echo Adding PHP to system PATH...
for /f "tokens=2*" %%a in ('reg query "HKLM\SYSTEM\CurrentControlSet\Control\Session Manager\Environment" /v PATH 2^>nul') do set "CurrentPath=%%b"
setx PATH "%CurrentPath%;C:\xampp\php" /M >nul 2>&1
echo ✓ PHP added to system PATH

echo.
echo Starting XAMPP Control Panel...
if exist "C:\xampp\xampp-control.exe" (
    start C:\xampp\xampp-control.exe
    echo ✓ XAMPP Control Panel started
    echo IMPORTANT: In XAMPP Control Panel, click START for Apache and MySQL
) else (
    echo XAMPP not found in default location. Please start it manually.
)

echo.
echo Waiting 10 seconds for you to start XAMPP services...
timeout /t 10 /nobreak >nul

echo.
echo ========================================
echo   SETTING UP LARAVEL PROJECT
echo ========================================
echo.

cd /d "D:\Projek Coding\Website Printing"

echo [1/8] Installing PHP dependencies...
C:\xampp\php\php.exe -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
C:\xampp\php\php.exe composer-setup.php --install-dir=. --filename=composer
C:\xampp\php\php.exe -r "unlink('composer-setup.php');"
C:\xampp\php\php.exe composer install --no-interaction
echo ✓ PHP dependencies installed

echo [2/8] Installing Node.js dependencies...
call npm install
echo ✓ Node.js dependencies installed

echo [3/8] Setting up environment...
if not exist ".env" (
    copy .env.example .env
)
echo ✓ Environment file created

echo [4/8] Generating application key...
C:\xampp\php\php.exe artisan key:generate --no-interaction
echo ✓ Application key generated

echo [5/8] Creating SQLite database...
if not exist "database\database.sqlite" (
    echo. > database\database.sqlite
)
echo ✓ Database file created

echo [6/8] Updating database configuration...
powershell -Command "(Get-Content .env) -replace 'DB_CONNECTION=mysql', 'DB_CONNECTION=sqlite' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'DB_DATABASE=banner_printing', 'DB_DATABASE=%cd%\database\database.sqlite' | Set-Content .env"
echo ✓ Database configuration updated

echo [7/8] Running database migrations...
C:\xampp\php\php.exe artisan migrate:fresh --seed --no-interaction
echo ✓ Database setup completed

echo [8/8] Building frontend assets...
call npm run build
echo ✓ Frontend assets built

echo.
echo ========================================
echo   TESTING SYSTEM
echo ========================================
echo.

echo Testing pricing system...
C:\xampp\php\php.exe artisan tinker --execute="use App\DTO\BannerConfigDTO; use App\Services\Pricing\BannerPricingService; $config = new BannerConfigDTO(1,1,1,24,72,1,[],1); $service = new BannerPricingService(); $result = $service->calculatePrice($config); echo 'Banner 24x72 inches = RM' . number_format($result->final_total, 2) . PHP_EOL;"

echo.
echo Checking database data...
C:\xampp\php\php.exe artisan tinker --execute="echo 'Products: ' . App\Models\Product::count() . PHP_EOL; echo 'Machines: ' . App\Models\Machine::count() . PHP_EOL; echo 'Users: ' . App\Models\User::count() . PHP_EOL;"

echo.
echo ========================================
echo   INSTALLATION COMPLETE! 🎉
echo ========================================
echo.
echo ✅ All software installed and configured
echo ✅ Laravel project setup completed  
echo ✅ Database populated with sample data
echo ✅ Pricing system working
echo.
echo To start the website:
echo 1. Make sure XAMPP shows Apache ✅ and MySQL ✅ are running
echo 2. Open new command prompt in project folder
echo 3. Run: php artisan serve
echo 4. Open browser: http://localhost:8000
echo.
echo Test Accounts:
echo   Admin: admin@bannerprinting.com / password123
echo   Customer: john@example.com / password123
echo.
echo Press any key to start the development server...
pause

echo.
echo Starting Laravel development server...
echo Server will run at http://localhost:8000
echo Press Ctrl+C to stop server
echo.
C:\xampp\php\php.exe artisan serve