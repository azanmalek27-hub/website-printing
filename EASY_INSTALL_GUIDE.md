# PANDUAN MUDAH - Install Software Step by Step

## 🎯 Cara Paling Mudah (Klik dan Ikut)

### STEP 1: Download Software (5 minit)

**Buka browser dan download 3 file ini:**

1. **XAMPP** - https://www.apachefriends.org/download.html
   - Klik "Download" untuk Windows
   - File: xampp-windows-x64-8.3.x-installer.exe

2. **Composer** - https://getcomposer.org/Composer-Setup.exe  
   - Direct download link, terus klik
   - File: Composer-Setup.exe

3. **Node.js** - https://nodejs.org/
   - Klik butang hijau "Download Node.js (LTS)"
   - File: node-v20.x.x-x64.msi

### STEP 2: Install XAMPP (3 minit)

1. **Double-click** xampp-windows-x64-8.3.x-installer.exe
2. **"Do you want to allow..."** → Klik **Yes**
3. **Welcome screen** → Klik **Next**
4. **Select Components** → Biar semua ticked ✅ → **Next**
5. **Installation folder** → Biar C:\xampp → **Next**
6. **Ready to Install** → Klik **Next**
7. **Tunggu install selesai** (2-3 minit)
8. **Completing Setup** → Tick "Do you want to start Control Panel" ✅ → **Finish**

### STEP 3: Start XAMPP Services (1 minit)

1. **XAMPP Control Panel** akan buka
2. Klik **Start** sebelah Apache ✅
3. Klik **Start** sebelah MySQL ✅  
4. **Minimize** (jangan close) XAMPP Control Panel

### STEP 4: Install Composer (2 minit)

1. **Double-click** Composer-Setup.exe
2. **"Do you want to allow..."** → Klik **Yes**
3. **Installation Options** → Biar default → **Next**
4. **Settings Check** → Should show PHP path C:\xampp\php\php.exe → **Next**
5. **Proxy Settings** → Biar kosong → **Next**
6. **Ready to Install** → **Install**
7. **Information** → **Next**
8. **Completing** → **Finish**

### STEP 5: Install Node.js (2 minit)

1. **Double-click** node-v20.x.x-x64.msi
2. **"Do you want to allow..."** → Klik **Yes**
3. **Welcome** → **Next**
4. **License Agreement** → Tick "I accept" ✅ → **Next**
5. **Destination Folder** → Biar default → **Next**
6. **Custom Setup** → Biar semua default → **Next**
7. **Tools for Native Modules** → **Tick the checkbox** ✅ → **Next**
8. **Ready to install** → **Install**
9. **Completed** → **Finish**

### STEP 6: Test Installation (1 minit)

1. **Tekan Windows Key + R**
2. Type **cmd** → Press **Enter**
3. **In black window, type each command and press Enter:**

```
php --version
```
Should show: PHP 8.3.x

```
composer --version  
```
Should show: Composer version 2.x.x

```
node --version
```
Should show: v20.x.x

```
npm --version
```
Should show: 10.x.x

4. **Jika semua berjaya**, close command prompt

---

## 🚀 STEP 7: Setup Laravel Project (5 minit)

1. **Open File Explorer** → Navigate to `D:\Projek Coding\Website Printing`

2. **Right-click** dalam folder → **Open in Terminal** (atau **Open PowerShell window here**)

3. **Copy paste commands ini satu-satu:**

```cmd
composer install
```
Tunggu 2-3 minit (install PHP packages)

```cmd
npm install  
```
Tunggu 1-2 minit (install JavaScript packages)

```cmd
copy .env.example .env
```

```cmd
php artisan key:generate
```

```cmd
echo. > database\database.sqlite
```

```cmd
php artisan migrate --seed
```

```cmd
npm run build
```

4. **Test pricing system:**
```cmd
php artisan tinker
```

Kemudian copy-paste ini:
```php
use App\DTO\BannerConfigDTO; use App\Services\Pricing\BannerPricingService; $config = new BannerConfigDTO(1,1,1,24,72,1,[],1); $service = new BannerPricingService(); $result = $service->calculatePrice($config); echo "Price: RM" . number_format($result->final_total, 2);
```

Press **Enter** → Should show "Price: RM18.xx"

Type `exit` and press Enter.

## 🎉 STEP 8: Start Website (1 minit)

1. **In same terminal, type:**
```cmd
php artisan serve
```

2. **Should show:** "Laravel development server started: http://127.0.0.1:8000"

3. **Open browser** → Go to **http://localhost:8000**

4. **Login test:**
   - Click **Login**
   - Email: `admin@bannerprinting.com`
   - Password: `password123`

---

## ✅ SUCCESS!

Jika semua step berjaya:
- ✅ Website running di http://localhost:8000
- ✅ Can login dengan test account
- ✅ Pricing system working
- ✅ Database with sample data

Total time: **~15 minit**

---

## 🆘 Jika Ada Masalah

**"Command not recognized":**
- Close all command prompts
- Open NEW command prompt
- Try again

**"Permission denied":**
- Right-click Command Prompt
- Choose "Run as administrator"

**"Port already in use":**
- Try: `php artisan serve --port=8001`
- Then use http://localhost:8001

**"Can't connect to database":**
- Make sure XAMPP Control Panel shows Apache ✅ and MySQL ✅ are green/running