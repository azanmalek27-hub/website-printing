@echo off
echo =============================================
echo       AUTOMATED GIT WORKFLOW
echo =============================================

REM Add all changes to staging area
echo [1/4] Adding all changes to staging area...
git add .

REM Check if there are changes to commit
git diff-index --quiet HEAD --
if %ERRORLEVEL% EQU 0 (
    echo No changes to commit. Exiting...
    pause
    exit /b 0
)

REM Get timestamp for commit message
for /f "tokens=1-4 delims=/ " %%i in ('date /t') do set mydate=%%i-%%j-%%k
for /f "tokens=1-2 delims=: " %%i in ('time /t') do set mytime=%%i:%%j
set datetime=%mydate% %mytime%

REM Prompt for commit message or use default
set /p "commit_message=Enter commit message (or press Enter for auto): "
if "%commit_message%"=="" (
    set "commit_message=Auto commit: %datetime%"
)

REM Commit changes
echo [2/4] Committing changes with message: "%commit_message%"
git commit -m "%commit_message%"

REM Push to remote repository
echo [3/4] Pushing to remote repository...
git push -u origin master

REM Show final status
echo [4/4] Showing final git status...
git status

echo =============================================
echo       AUTOMATED GIT WORKFLOW COMPLETED
echo =============================================
pause