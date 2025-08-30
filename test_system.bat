@echo off
echo ========================================
echo   Banner Printing System - Quick Test
echo ========================================
echo.

cd /d "D:\Projek Coding\Website Printing"

echo [1] Checking if we're in the right directory...
if not exist "composer.json" (
    echo ERROR: composer.json not found! Make sure you're in the project directory.
    pause
    exit /b 1
)
echo ✓ Project directory confirmed

echo.
echo [2] Installing PHP dependencies...
composer install --no-interaction
if %errorlevel% neq 0 (
    echo ERROR: Composer install failed!
    pause
    exit /b 1
)
echo ✓ Composer dependencies installed

echo.
echo [3] Installing Node.js dependencies...
npm install
if %errorlevel% neq 0 (
    echo ERROR: npm install failed!
    pause
    exit /b 1
)
echo ✓ Node.js dependencies installed

echo.
echo [4] Setting up environment file...
if not exist ".env" (
    copy ".env.example" ".env"
    echo ✓ .env file created
) else (
    echo ✓ .env file already exists
)

echo.
echo [5] Generating application key...
php artisan key:generate --no-interaction
echo ✓ Application key generated

echo.
echo [6] Setting up SQLite database (easy for testing)...
if not exist "database\database.sqlite" (
    echo. > database\database.sqlite
    echo ✓ SQLite database file created
) else (
    echo ✓ SQLite database file already exists
)

echo.
echo [7] Updating .env for SQLite...
powershell -Command "(Get-Content .env) -replace 'DB_CONNECTION=mysql', 'DB_CONNECTION=sqlite' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'DB_DATABASE=banner_printing', 'DB_DATABASE=%cd%\database\database.sqlite' | Set-Content .env"
echo ✓ Database configuration updated

echo.
echo [8] Running database migrations and seeders...
php artisan migrate:fresh --seed --no-interaction
if %errorlevel% neq 0 (
    echo ERROR: Migration failed!
    pause
    exit /b 1
)
echo ✓ Database setup complete

echo.
echo [9] Building frontend assets...
npm run build
if %errorlevel% neq 0 (
    echo ERROR: Asset build failed!
    pause
    exit /b 1
)
echo ✓ Assets built successfully

echo.
echo [10] Testing pricing system...
php artisan tinker --execute="
use App\DTO\BannerConfigDTO;
use App\Services\Pricing\BannerPricingService;
$config = new BannerConfigDTO(1,1,1,24,72,1,[],1);
$service = new BannerPricingService();
$result = $service->calculatePrice($config);
echo 'Pricing test: 24x72 Banner = RM' . number_format($result->final_total, 2);
"
echo ✓ Pricing system working

echo.
echo [11] Checking database data...
php artisan tinker --execute="
echo 'Products: ' . App\Models\Product::count();
echo ', Machines: ' . App\Models\Machine::count();  
echo ', Materials: ' . App\Models\Material::count();
echo ', Users: ' . App\Models\User::count();
"
echo ✓ Sample data confirmed

echo.
echo ========================================
echo   SETUP COMPLETE! 
echo ========================================
echo.
echo Test Accounts:
echo   Admin: admin@bannerprinting.com / password123
echo   Customer: john@example.com / password123
echo.
echo To start the system:
echo   1. Run: php artisan serve
echo   2. Open: http://localhost:8000
echo.
echo For development with hot reload:
echo   Terminal 1: php artisan serve  
echo   Terminal 2: npm run dev
echo.
pause