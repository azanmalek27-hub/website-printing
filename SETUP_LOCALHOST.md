# Setup Banner Printing System - Localhost

## Keperluan Sistem

### Software Yang Diperlukan:
1. **XAMPP** atau **Laragon** (untuk PHP, MySQL, Apache)
2. **Composer** (PHP dependency manager)
3. **Node.js** (untuk frontend assets)
4. **Git** (optional, untuk version control)

## Langkah 1: Install Software

### Install XAMPP
1. Download dari https://www.apachefriends.org/
2. Install dan pastikan PHP versi 8.3+
3. Start Apache dan MySQL dari XAMPP Control Panel

### Install Composer
1. Download dari https://getcomposer.org/download/
2. Install globally
3. Test: buka Command Prompt, type `composer --version`

### Install Node.js
1. Download dari https://nodejs.org/ (LTS version)
2. Install dengan default settings
3. Test: buka Command Prompt, type `node --version`

## Langkah 2: Setup Project

### 1. Navigate ke folder project
```bash
cd "D:\Projek Coding\Website Printing"
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Install Node.js dependencies
```bash
npm install
```

### 4. Setup environment file
```bash
copy .env.example .env
```

### 5. Generate application key
```bash
php artisan key:generate
```

## Langkah 3: Configure .env File

Edit file `.env` dengan settings berikut:

```env
APP_NAME="Banner Printing System"
APP_ENV=local
APP_KEY=base64:xxx (akan auto generate)
APP_DEBUG=true
APP_TIMEZONE=Asia/Kuala_Lumpur
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=banner_printing
DB_USERNAME=root
DB_PASSWORD=

# Atau guna SQLite untuk mudah (recommended untuk testing)
# DB_CONNECTION=sqlite
# DB_DATABASE=D:\Projek Coding\Website Printing\database\database.sqlite

SESSION_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync

MAIL_MAILER=log
MAIL_FROM_ADDRESS="admin@bannerprinting.local"
MAIL_FROM_NAME="${APP_NAME}"

# Default pricing settings
DEFAULT_BASE_PRICE_PER_SQFT=1.30
MIN_SQFT_AREA=1.0
SAME_DAY_SURCHARGE_PERCENT=50
NEXT_DAY_SURCHARGE_PERCENT=30
SST_RATE=6
```

## Langkah 4: Setup Database

### Pilihan A: Guna MySQL (XAMPP)
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Create database baru nama `banner_printing`
3. Run migration:
```bash
php artisan migrate --seed
```

### Pilihan B: Guna SQLite (Mudah untuk testing)
1. Create SQLite file:
```bash
# Windows Command Prompt
echo. > database\database.sqlite

# Atau create file kosong manual dalam folder database/
```

2. Update .env file guna SQLite settings di atas

3. Run migration:
```bash
php artisan migrate --seed
```

## Langkah 5: Build Assets

```bash
# Build untuk development (dengan hot reload)
npm run dev

# Atau build untuk production
npm run build
```

## Langkah 6: Start Development Server

Buka 2 terminal/command prompt:

### Terminal 1: Laravel Server
```bash
cd "D:\Projek Coding\Website Printing"
php artisan serve
```

### Terminal 2: Vite Dev Server (untuk hot reload)
```bash
cd "D:\Projek Coding\Website Printing"  
npm run dev
```

## Langkah 7: Test Sistem

### Access URLs:
- **Main site**: http://localhost:8000
- **Admin login**: http://localhost:8000/login

### Default Test Accounts:
```
Admin:
Email: admin@bannerprinting.com
Password: password123

Staff:  
Email: staff@bannerprinting.com
Password: password123

Customer:
Email: john@example.com  
Password: password123
```

## Langkah 8: Test Pricing Calculator

### Manual Test via Tinker:
```bash
php artisan tinker
```

```php
// Test pricing service
use App\DTO\BannerConfigDTO;
use App\Services\Pricing\BannerPricingService;

$config = new BannerConfigDTO(
    product_id: 1,
    machine_id: 1, 
    material_id: 1,
    width_inch: 24,
    height_inch: 72,
    quantity: 1,
    finishing_options: [
        ['finishing_option_id' => 1, 'qty' => 1]
    ],
    service_level_id: 1,
    user_tier: 'normal'
);

$pricing = new BannerPricingService();
$result = $pricing->calculatePrice($config);
dd($result->toArray());
```

### Expected Output:
- 24" × 72" = 2' × 6' = 12 sqft
- Base: 12 × RM1.30 = RM15.60
- Plus finishing, service charges, tax
- Final total around RM18-20

## Langkah 9: Test Database Data

```bash
php artisan tinker
```

```php
// Check seeded data
\App\Models\Product::count();           // Should be 5
\App\Models\Machine::count();           // Should be 5  
\App\Models\Material::count();          // Should be 9
\App\Models\FinishingOption::count();   // Should be 10
\App\Models\ServiceLevel::count();      // Should be 5
\App\Models\User::count();              // Should be 6

// Check user roles
\App\Models\User::with('roles')->get();
```

## Troubleshooting

### Error: "Class not found"
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Error: Database connection
- Pastikan XAMPP MySQL running
- Check database name betul dalam .env
- Atau guna SQLite untuk mudah

### Error: NPM/Node issues  
```bash
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
```

### Error: Permission denied (Windows)
- Run Command Prompt as Administrator
- Atau guna PowerShell as Administrator

### Error: Port already in use
```bash
# Guna port lain
php artisan serve --port=8001
```

## Testing Checklist

### ✅ Basic System
- [ ] Webpage loads di http://localhost:8000
- [ ] Login page accessible
- [ ] Can login with test accounts
- [ ] Database tables created (check phpMyAdmin)

### ✅ Pricing System
- [ ] Pricing calculator works via tinker
- [ ] Different machines give different prices  
- [ ] Service levels affect pricing
- [ ] Tier discounts working

### ✅ Data Integrity
- [ ] 5 products seeded
- [ ] 5 machines with different multipliers
- [ ] 9 materials with different GSM/pricing
- [ ] User roles assigned correctly

### ✅ File Structure
- [ ] All migrations run successfully
- [ ] Models load without errors
- [ ] Services can be instantiated

## Next Steps untuk Full Testing

Setelah basic setup berjaya, boleh continue dengan:

1. **Build Controllers** - untuk API endpoints
2. **Create Vue Components** - untuk product pages  
3. **Test File Upload** - artwork management
4. **Test Real-time Updates** - order status
5. **Payment Integration** - FPX/Billplz stubs

## Help & Support

Jika ada masalah:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Check browser console untuk frontend errors
3. Use `php artisan tinker` untuk test backend logic
4. Check database structure dalam phpMyAdmin

---

**Status**: Ready untuk local development testing ✅