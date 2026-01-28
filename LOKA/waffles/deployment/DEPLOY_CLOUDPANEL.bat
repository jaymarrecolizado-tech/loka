@echo off
REM ================================================================================
REM LOKA Fleet Management - CloudPanel Deployment Assistant
REM Target: lokafleet.dictr2.online (Hostinger VPS with CloudPanel)
REM ================================================================================

echo ================================================================================
echo LOKA Fleet Management - CloudPanel Deployment Assistant
echo ================================================================================
echo.
echo Target: lokafleet.dictr2.online
echo Upload Method: SCP/SFTP
echo.

REM Configuration
set VPS_HOST=72.62.249.117
set SSH_USER=loka-ssh
set SSH_PASSWORD=WGKkep38yxpZ53Dl9ytn
set REMOTE_DIR=/var/www/lokafleet.dictr2.online/htdocs/loka
set LOCAL_DIR=C:\wamp64\www\fleetManagement\LOKA

echo ================================================================================
echo STEP 1: Prepare Deployment Package
echo ================================================================================
echo.

REM Check if deployment directory exists
if not exist "%LOCAL_DIR%\deployment" (
    echo ERROR: Deployment directory not found!
    echo Please run from the correct directory.
    pause
    exit /b 1
)

echo [✓] Local deployment directory found
echo.

echo ================================================================================
echo STEP 2: Upload Files to VPS
echo ================================================================================
echo.
echo Method Selection:
echo   1. Use CloudPanel File Manager (Recommended - easier)
echo   2. Use SCP with provided credentials (Advanced)
echo   3. Skip upload (already uploaded manually)
echo.

set /p METHOD="Select method (1/2/3): "

if "%METHOD%"=="1" goto CLOUDPANEL_UPLOAD
if "%METHOD%"=="2" goto SCP_UPLOAD
if "%METHOD%"=="3" goto CONFIGURATION
echo Invalid selection. Exiting.
pause
exit /b 1

:CLOUDPANEL_UPLOAD
echo.
echo ================================================================================
echo CLOUDPANEL FILE MANAGER INSTRUCTIONS
echo ================================================================================
echo.
echo Follow these steps:
echo.
echo 1. Open your browser and go to:
echo    https://%VPS_HOST%:8443
echo.
echo 2. Login to CloudPanel with your admin credentials
echo.
echo 3. Navigate to:
echo    Sites ^> lokafleet.dictr2.online ^> File Manager
echo.
echo 4. Go to: htdocs/
echo.
echo 5. Create a new directory named: loka
echo.
echo 6. Upload these directories and files:
echo    - pages/ (all subdirectories and files)
echo    - includes/
echo    - assets/
echo    - cron/
echo    - classes/
echo    - config/
echo    - sql/migrations/
echo    - index.php
echo    - .htaccess
echo    - .env (from deployment folder)
echo.
echo 7. Set file permissions (CloudPanel should handle this automatically)
echo.
echo Press any key to continue to configuration instructions...
pause >nul
goto CONFIGURATION

:SCP_UPLOAD
echo.
echo ================================================================================
echo SCP/SFTP UPLOAD
echo ================================================================================
echo.
echo Checking for SCP tool...

REM Check if scp is available
where scp >nul 2>&1
if %ERRORLEVEL% EQU 0 (
    echo [✓] SCP found
    echo.
    echo WARNING: This will overwrite files on the server!
    echo Press Ctrl+C to cancel, or any key to continue...
    pause >nul
    echo.

    REM Create remote directory first
    echo Creating remote directory...
    plink -ssh %SSH_USER%@%VPS_HOST% -pw %SSH_PASSWORD% "mkdir -p %REMOTE_DIR%"

    REM Upload deployment files
    echo Uploading files (this may take several minutes)...
    pscp -pw %SSH_PASSWORD% -r "%LOCAL_DIR%\deployment\*" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%

    REM Upload core files from parent
    echo Uploading core application files...
    pscp -pw %SSH_PASSWORD% -r "%LOCAL_DIR%\pages" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%/
    pscp -pw %SSH_PASSWORD% -r "%LOCAL_DIR%\includes" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%/
    pscp -pw %SSH_PASSWORD% -r "%LOCAL_DIR%\assets" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%/
    pscp -pw %SSH_PASSWORD% -r "%LOCAL_DIR%\cron" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%/
    pscp -pw %SSH_PASSWORD% -r "%LOCAL_DIR%\classes" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%/
    pscp -pw %SSH_PASSWORD% -r "%LOCAL_DIR%\config" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%/
    pscp -pw %SSH_PASSWORD% -r "%LOCAL_DIR%\sql\migrations" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%/
    pscp -pw %SSH_PASSWORD% "%LOCAL_DIR%\index.php" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%/
    pscp -pw %SSH_PASSWORD% "%LOCAL_DIR%\.htaccess" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%/
    pscp -pw %SSH_PASSWORD% "%LOCAL_DIR%\.gitignore" %SSH_USER%@%VPS_HOST%:%REMOTE_DIR%/

    echo.
    echo [✓] Upload completed!
) else (
    echo [✗] SCP not found
    echo.
    echo Please install PuTTY tools from: https://www.chiark.greenend.org.uk/~sgtatham/putty/
    echo Or use CloudPanel File Manager (Method 1)
    echo.
    pause
    exit /b 1
)

goto CONFIGURATION

:CONFIGURATION
echo.
echo ================================================================================
echo NEXT STEPS: SERVER CONFIGURATION
echo ================================================================================
echo.
echo Follow the steps in: DEPLOYMENT_CLOUDPANEL.md
echo.
echo SUMMARY:
echo 1. Configure Nginx in CloudPanel (use nginx-cloudpanel.conf)
echo 2. Set file permissions via SSH
echo 3. Run database migrations
echo 4. Set up cron job for email queue
echo 5. Verify SSL is active
echo 6. Test the application
echo.

echo ================================================================================
echo SSH CONNECTION COMMANDS (for copy-paste)
echo ================================================================================
echo.
echo Connect to VPS:
echo   ssh loka-ssh@72.62.249.117
echo.
echo Navigate to LOKA:
echo   cd /var/www/lokafleet.dictr2.online/htdocs/loka
echo.
echo Set permissions:
echo   sudo chown -R www-data:www-data .
echo   find . -type d -exec chmod 755 {} \;
echo   find . -type f -exec chmod 644 {} \;
echo   chmod 600 .env
echo   chmod 755 logs/
echo.

echo ================================================================================
echo IMPORTANT URLs
echo ================================================================================
echo.
echo CloudPanel Admin:    https://72.62.249.117:8443
echo Application:          https://lokafleet.dictr2.online/loka
echo Login:                https://lokafleet.dictr2.online/loka/?page=login
echo.

echo ================================================================================
echo DEPLOYMENT ASSISTANT COMPLETE
echo ================================================================================
echo.
echo Next: Follow DEPLOYMENT_CLOUDPANEL.md for server configuration steps
echo.
pause
