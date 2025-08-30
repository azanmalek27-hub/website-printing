# Software Download & Installation Guide

## 📥 Download Links - Semua Yang Diperlukan

### 1. XAMPP (PHP + MySQL + Apache)
**Download**: https://www.apachefriends.org/download.html
- Pilih: **XAMPP for Windows**
- Version: **PHP 8.3.x** (latest)
- File size: ~150MB

### 2. Composer (PHP Dependency Manager)  
**Download**: https://getcomposer.org/Composer-Setup.exe
- Direct link: https://getcomposer.org/Composer-Setup.exe
- File size: ~2MB

### 3. Node.js (JavaScript Runtime)
**Download**: https://nodejs.org/en/download/
- Pilih: **Windows Installer (.msi)** - **LTS Version**  
- Architecture: **x64** (64-bit) untuk Windows modern
- File size: ~30MB

### 4. Git (Optional - untuk version control)
**Download**: https://git-scm.com/download/win
- Pilih: **64-bit Git for Windows Setup**
- File size: ~50MB

---

## 🛠️ Installation Instructions

### STEP 1: Install XAMPP
1. **Run** `xampp-windows-x64-8.3.x-installer.exe` as Administrator
2. **Installation Directory**: Keep default `C:\xampp`
3. **Components**: Select semua (Apache, MySQL, PHP, phpMyAdmin)
4. **Finish** installation
5. **Start XAMPP Control Panel**
6. **Start Services**: Apache ✅ dan MySQL ✅

**Verify**: Buka browser → http://localhost → Should see XAMPP dashboard

### STEP 2: Install Composer
1. **Run** `Composer-Setup.exe` as Administrator
2. **PHP Location**: Should auto-detect `C:\xampp\php\php.exe`
3. **Proxy Settings**: Leave blank (unless behind corporate proxy)
4. **Install** dan tunggu selesai
5. **Restart** Command Prompt selepas install

**Verify**: Open new Command Prompt → type `composer --version`

### STEP 3: Install Node.js
1. **Run** `node-v20.x.x-x64.msi` as Administrator  
2. **Welcome Screen**: Click Next
3. **License Agreement**: Accept ✅
4. **Installation Path**: Keep default `C:\Program Files\nodejs\`
5. **Custom Setup**: Keep all default features
6. **Tools for Native Modules**: ✅ Check this box
7. **Install** dan tunggu selesai

**Verify**: Open new Command Prompt → type `node --version` and `npm --version`

### STEP 4: Install Git (Optional)
1. **Run** `Git-2.x.x-64-bit.exe`
2. **Components**: Keep defaults
3. **Default Editor**: Keep default or choose your preference
4. **PATH Environment**: **Git from command line and 3rd-party software**
5. **HTTPS Transport**: **Use bundled OpenSSL library**
6. **Line Ending**: **Checkout Windows-style, commit Unix-style**
7. **Terminal**: **Use Windows default console**
8. **Install**

---

## 🔧 System Configuration

### Add PHP to System PATH (Important!)
1. **Right-click** "This PC" → Properties
2. **Advanced System Settings** → Environment Variables
3. **System Variables** → Select "Path" → Edit
4. **New** → Add: `C:\xampp\php`
5. **OK** semua dialogs
6. **Restart** Command Prompt

### Verify All Installations
Open **NEW Command Prompt** and test:
```cmd
php --version
composer --version
node --version
npm --version
git --version
```

---

## 📁 Quick Installation Batch File

Selepas download semua file, letakkan dalam folder dan run batch file ini: