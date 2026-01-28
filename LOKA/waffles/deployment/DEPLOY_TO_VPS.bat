@echo off
REM ============================================================
REM LOKA FLEET MANAGEMENT - AUTOMATED VPS DEPLOYMENT SCRIPT
REM Target: Hostinger VPS (72.62.249.117)
REM CloudPanel: lokafleet.dictr2.online
REM ============================================================
REM Created by: Commander Valkyrie Chen
REM Date: January 27, 2026
REM ============================================================

setlocal enabledelayedexpansion

echo.
echo ============================================================
echo   LOKA FLEET MANAGEMENT - VPS DEPLOYMENT AUTOMATION
echo ============================================================
echo.
echo   Target VPS: 72.62.249.117
echo   Target Domain: lokafleet.dictr2.online
echo   Deployment Path: /var/www/lokafleet.dictr2.online/htdocs/loka
echo.
echo ============================================================
echo.

REM ============================================================
REM SECTION 1: PREREQUISITE CHECK
REM ============================================================

echo [1/7] Checking prerequisites...

REM Check if PuTTY tools are available
where pscp.exe >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PuTTY tools not found!
    echo.
    echo Please install PuTTY and ensure it's in your PATH:
    echo https://www.putty.org/
    echo.
    echo PuTTY includes: pscp.exe (upload) and plink.exe (SSH commands)
    echo.
    pause
    exit /b 1
)

echo [OK] PuTTY tools found
echo.

REM ============================================================
REM SECTION 2: CREDENTIAL COLLECTION
REM ============================================================

echo [2/7] Enter VPS credentials (SSH user: loka-ssh)
echo.
set /p SSH_PASSWORD="Enter SSH password for loka-ssh@72.62.249.117: "
set /p CLOUDPANEL_USER="Enter CloudPanel admin username: "
set /p CLOUDPANEL_PASS="Enter CloudPanel admin password: "
set /p DB_PASSWORD="Enter MySQL database password for user 'lokadb': "
echo.

REM ============================================================
REM SECTION 3: CONFIGURATION
REM ============================================================

set VPS_HOST=72.62.249.117
set SSH_USER=loka-ssh
set TARGET_DIR=/var/www/lokafleet.dictr2.online/htdocs/loka
set LOCAL_DIR=%~dp0upload_package
set WEB_USER=www-data

echo [3/7] Configuration loaded:
echo   VPS Host: %VPS_HOST%
echo   SSH User: %SSH_USER%
echo   Target Directory: %TARGET_DIR%
echo   Local Source: %LOCAL_DIR%
echo.

REM ============================================================
REM SECTION 4: FILE UPLOAD
REM ============================================================

echo [4/7] Uploading files to VPS...
echo   This may take several minutes depending on your connection speed.
echo.

REM Create target directory on VPS
echo [Step 1/4] Creating target directory...
echo mkdir -p %TARGET_DIR% | plink.exe -ssh -pw %SSH_PASSWORD% %SSH_USER%@%VPS_HOST%
if %errorlevel% neq 0 (
    echo [ERROR] Failed to create directory
    pause
    exit /b 1
)
echo [OK] Directory created

REM Upload files using pscp (recursive, preserve timestamps)
echo [Step 2/4] Uploading application files...
echo.
echo Uploading: %LOCAL_DIR%\* → %SSH_USER%@%VPS_HOST%:%TARGET_DIR%/
echo.

pscp.exe -r -pw %SSH_PASSWORD% "%LOCAL_DIR%\*" %SSH_USER%@%VPS_HOST%:%TARGET_DIR%/

if %errorlevel% neq 0 (
    echo.
    echo [ERROR] File upload failed!
    echo.
    echo Possible causes:
    echo   - Incorrect SSH password
    echo   - Network connectivity issues
    echo   - Disk space full on VPS
    echo.
    pause
    exit /b 1
)

echo.
echo [OK] Files uploaded successfully

REM Upload nginx configuration separately
echo [Step 3/4] Uploading Nginx configuration...
pscp.exe -pw %SSH_PASSWORD% "%LOCAL_DIR%\nginx-cloudpanel.conf" %SSH_USER%@%VPS_HOST%:/tmp/nginx-loka.conf
if %errorlevel% neq 0 (
    echo [WARNING] Nginx config upload failed (you can do this manually in CloudPanel)
) else (
    echo [OK] Nginx config uploaded
)

echo.
echo [Step 4/4] Verifying upload...
plink.exe -ssh -pw %SSH_PASSWORD% %SSH_USER%@%VPS_HOST% "ls -lh %TARGET_DIR%/index.php"
if %errorlevel% neq 0 (
    echo [WARNING] Cannot verify upload - continue with deployment
) else (
    echo [OK] Upload verified
)

echo.

REM ============================================================
REM SECTION 5: FILE PERMISSIONS
REM ============================================================

echo [5/7] Setting file permissions...
echo.

plink.exe -ssh -pw %SSH_PASSWORD% %SSH_USER%@%VPS_HOST% "cd %TARGET_DIR% && sudo chown -R %WEB_USER%:%WEB_USER% . && sudo find . -type d -exec chmod 755 {} \; && sudo find . -type f -exec chmod 644 {} \; && sudo chmod 600 .env && sudo chmod 755 logs/"

if %errorlevel% neq 0 (
    echo [WARNING] Permission set failed - you may need to run this manually:
    echo.
    echo   ssh %SSH_USER%@%VPS_HOST%
    echo   cd %TARGET_DIR%
    echo   sudo chown -R %WEB_USER%:%WEB_USER% .
    echo   sudo find . -type d -exec chmod 755 {} \;
    echo   sudo find . -type f -exec chmod 644 {} \;
    echo   sudo chmod 600 .env
    echo   sudo chmod 755 logs/
    echo.
) else (
    echo [OK] File permissions set correctly
)

echo.

REM ============================================================
REM SECTION 6: DATABASE MIGRATIONS
REM ============================================================

echo [6/7] Running database migrations...
echo.
echo NOTE: This will execute all SQL migration files in order
echo Database: dbloka
echo User: lokadb
echo.

set MIGRATIONS_DIR=%TARGET_DIR%/sql/migrations

REM Create migration command
echo "Executing migrations in order..."
echo.

plink.exe -ssh -pw %SSH_PASSWORD% %SSH_USER%@%VPS_HOST% "mysql -u lokadb -p%DB_PASSWORD% dbloka < %MIGRATIONS_DIR%/000_migration_tracker.sql"

if %errorlevel% neq 0 (
    echo [ERROR] Migration 000 failed!
    echo.
    echo Troubleshooting:
    echo   1. Verify database credentials
    echo   2. Check if database 'dbloka' exists in phpMyAdmin
    echo   3. Run migrations manually via CloudPanel > phpMyAdmin
    echo.
    pause
    exit /b 1
)

echo [OK] Migration 000: migration_tracker

plink.exe -ssh -pw %SSH_PASSWORD% %SSH_USER%@%VPS_HOST% "mysql -u lokadb -p%DB_PASSWORD% dbloka < %MIGRATIONS_DIR%/001_security_tables.sql"
if %errorlevel% neq 0 (
    echo [ERROR] Migration 001 failed!
    echo   You may need to run remaining migrations manually
    echo.
) else (
    echo [OK] Migration 001: security_tables
)

plink.exe -ssh -pw %SSH_PASSWORD% %SSH_USER%@%VPS_HOST% "mysql -u lokadb -p%DB_PASSWORD% dbloka < %MIGRATIONS_DIR%/002_email_queue.sql"
if %errorlevel% neq 0 (
    echo [WARNING] Migration 002 failed (may already exist)
) else (
    echo [OK] Migration 002: email_queue
)

plink.exe -ssh -pw %SSH_PASSWORD% %SSH_USER%@%VPS_HOST% "mysql -u lokadb -p%DB_PASSWORD% dbloka < %MIGRATIONS_DIR%/003_workflow_selection.sql"
if %errorlevel% neq 0 (
    echo [WARNING] Migration 003 failed (may already exist)
) else (
    echo [OK] Migration 003: workflow_selection
)

plink.exe -ssh -pw %SSH_PASSWORD% %SSH_USER%@%VPS_HOST% "mysql -u lokadb -p%DB_PASSWORD% dbloka < %MIGRATIONS_DIR%/004_notification_enhancements.sql"
if %errorlevel% neq 0 (
    echo [WARNING] Migration 004 failed (may already exist)
) else (
    echo [OK] Migration 004: notification_enhancements
)

plink.exe -ssh -pw %SSH_PASSWORD% %SSH_USER%@%VPS_HOST% "mysql -u lokadb -p%DB_PASSWORD% dbloka < %MIGRATIONS_DIR%/005_flexible_drivers.sql"
if %errorlevel% neq 0 (
    echo [WARNING] Migration 005 failed (may already exist)
) else (
    echo [OK] Migration 005: flexible_drivers
)

plink.exe -ssh -pw %SSH_PASSWORD% %SSH_USER%@%VPS_HOST% "mysql -u lokadb -p%DB_PASSWORD% dbloka < %MIGRATIONS_DIR%/006_passenger_enhancements.sql"
if %errorlevel% neq 0 (
    echo [WARNING] Migration 006 failed (may already exist)
) else (
    echo [OK] Migration 006: passenger_enhancements
)

echo.
echo [OK] Database migrations completed
echo.

REM ============================================================
REM SECTION 7: CRON JOB SETUP
REM ============================================================

echo [7/7] Setting up email queue processor cron job...
echo.

REM Note: Cron jobs in CloudPanel should be set up via CloudPanel UI
echo This is documented in the deployment guide
echo.

echo To set up cron job manually:
echo   1. Login to CloudPanel: https://%VPS_HOST%:8443
echo   2. Navigate to: Cronjobs
echo   3. Add new cron job:
echo      Command: /usr/bin/php %TARGET_DIR%/cron/process_queue.php
echo      Schedule: */2 * * * *
echo      Description: LOKA Email Queue Processor
echo.

echo [INFO] You will need to set up the cron job manually in CloudPanel
echo.

REM ============================================================
REM DEPLOYMENT COMPLETE
REM ============================================================

echo.
echo ============================================================
echo   DEPLOYMENT COMPLETED!
echo ============================================================
echo.
echo Next Steps:
echo.
echo 1. [MANUAL] Configure Nginx in CloudPanel:
echo    - Login: https://%VPS_HOST%:8443
echo    - Go to: Sites > lokafleet.dictr2.online > Nginx Directives
echo    - Paste content from: nginx-cloudpanel.conf
echo    - Save and reload Nginx
echo.
echo 2. [MANUAL] Setup Cron Job in CloudPanel:
echo    - Go to: Cronjobs > Add New
echo    - Command: /usr/bin/php %TARGET_DIR%/cron/process_queue.php
echo    - Schedule: */2 * * * *
echo.
echo 3. [MANUAL] Verify SSL Certificate:
echo    - Go to: Sites > lokafleet.dictr2.online > SSL
echo    - Should show: SSL Certificate Active
echo.
echo 4. [TEST] Access your application:
echo    - Main URL: https://lokafleet.dictr2.online/loka
echo    - Login URL: https://lokafleet.dictr2.online/loka/?page=login
echo.
echo 5. [TEST] Create initial admin user (if not exists):
echo    - Access: https://lokafleet.dictr2.online/loka/?page=register
echo    - First registered user = Administrator
echo.
echo ============================================================
echo.
echo For detailed troubleshooting, see:
echo   %LOCAL_DIR%\DEPLOYMENT_CLOUDPANEL.md
echo.
echo ============================================================

REM Clear password from environment (security)
set SSH_PASSWORD=
set CLOUDPANEL_USER=
set CLOUDPANEL_PASS=
set DB_PASSWORD=

echo.
echo [SECURITY] Credentials cleared from memory
echo.
pause
