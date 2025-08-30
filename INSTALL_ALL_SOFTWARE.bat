@echo off
echo ========================================
echo   Auto Install All Required Software
echo ========================================
echo.

echo IMPORTANT: Please download these files first and place them in this folder:
echo.
echo 1. xampp-windows-x64-8.3.x-installer.exe
echo 2. Composer-Setup.exe  
echo 3. node-v20.x.x-x64.msi
echo 4. Git-2.x.x-64-bit.exe (optional)
echo.

pause
echo.

echo Checking for installation files...
set XAMPP_INSTALLER=
set COMPOSER_INSTALLER=
set NODE_INSTALLER=
set GIT_INSTALLER=

for %%f in (xampp-windows-*.exe) do set XAMPP_INSTALLER=%%f
for %%f in (Composer-Setup.exe) do set COMPOSER_INSTALLER=%%f
for %%f in (node-v*.msi) do set NODE_INSTALLER=%%f
for %%f in (Git-*.exe) do set GIT_INSTALLER=%%f

echo.
echo Found files:
if defined XAMPP_INSTALLER (echo ✓ XAMPP: %XAMPP_INSTALLER%) else (echo ✗ XAMPP installer not found)
if defined COMPOSER_INSTALLER (echo ✓ Composer: %COMPOSER_INSTALLER%) else (echo ✗ Composer installer not found)
if defined NODE_INSTALLER (echo ✓ Node.js: %NODE_INSTALLER%) else (echo ✗ Node.js installer not found)
if defined GIT_INSTALLER (echo ✓ Git: %GIT_INSTALLER%) else (echo - Git installer not found (optional))

echo.
if not defined XAMPP_INSTALLER (
    echo ERROR: Missing XAMPP installer!
    echo Please download from: https://www.apachefriends.org/download.html
    pause
    exit /b 1
)

if not defined COMPOSER_INSTALLER (
    echo ERROR: Missing Composer installer!
    echo Please download from: https://getcomposer.org/Composer-Setup.exe
    pause
    exit /b 1
)

if not defined NODE_INSTALLER (
    echo ERROR: Missing Node.js installer!
    echo Please download from: https://nodejs.org/en/download/
    pause
    exit /b 1
)

echo ========================================
echo   Starting Installation Process
echo ========================================
echo.

echo [1/4] Installing XAMPP...
echo This will install PHP, MySQL, and Apache web server
pause
start /wait %XAMPP_INSTALLER%
echo ✓ XAMPP installation completed

echo.
echo [2/4] Installing Composer...
echo This will install PHP dependency manager
pause
start /wait %COMPOSER_INSTALLER%
echo ✓ Composer installation completed

echo.
echo [3/4] Installing Node.js...  
echo This will install JavaScript runtime and npm
pause
start /wait msiexec /i %NODE_INSTALLER% /quiet
echo ✓ Node.js installation completed

echo.
echo [4/4] Installing Git (optional)...
if defined GIT_INSTALLER (
    echo This will install Git version control
    pause
    start /wait %GIT_INSTALLER% /SILENT
    echo ✓ Git installation completed
) else (
    echo Skipping Git installation (file not found)
)

echo.
echo ========================================
echo   Post-Installation Setup
echo ========================================
echo.

echo Adding PHP to system PATH...
setx PATH "%PATH%;C:\xampp\php" /M >nul 2>&1
echo ✓ PHP added to PATH

echo.
echo Starting XAMPP services...
start C:\xampp\xampp-control.exe
echo ✓ XAMPP Control Panel started
echo Please start Apache and MySQL services in the control panel

echo.
echo ========================================
echo   Installation Complete!
echo ========================================
echo.
echo Next Steps:
echo 1. In XAMPP Control Panel: Start Apache and MySQL
echo 2. Close this window and open NEW Command Prompt
echo 3. Navigate to project folder
echo 4. Run: test_system.bat
echo.
echo Test installations by running these commands in NEW cmd:
echo   php --version
echo   composer --version  
echo   node --version
echo   npm --version
echo.
pause