@echo off
REM ============================================================
REM SIMPLE LOKA DEPLOYMENT - No PuTTY required
REM ============================================================

echo.
echo ============================================================
echo   LOKA FLEET MANAGEMENT - SIMPLE DEPLOYMENT
echo ============================================================
echo.
echo This script provides step-by-step instructions
echo for manual deployment without requiring PuTTY tools.
echo.
echo ============================================================
echo.

echo Step 1: Access CloudPanel
echo ------------------------------
echo Open in browser:
echo   https://72.62.249.117:8443
echo.
echo Login with your CloudPanel credentials
echo.
pause

echo.
echo Step 2: Upload Files via File Manager
echo ------------------------------
echo 1. In CloudPanel, go to: Sites
echo 2. Click on: lokafleet.dictr2.online
echo 3. Click: File Manager
echo 4. Navigate to: htdocs/
echo 5. Create folder named: loka
echo 6. Open the loka folder
echo 7. Upload all files from this directory:
echo.
echo    C:\wamp64\www\fleetManagement\LOKA\deployment\upload_package\
echo.
echo You can drag-and-drop or use the Upload button.
echo.
pause

echo.
echo Step 3: Set File Permissions
echo ------------------------------
echo CloudPanel automatically sets permissions.
echo If you get permission errors, manually set:
echo.
echo   Directories: 755
echo   Files: 644
echo   .env file: 600
echo   logs/: 755
echo.
pause

echo.
echo Step 4: Run Database Migrations
echo ------------------------------
echo Option A: Via CloudPanel phpMyAdmin
echo.
echo 1. In CloudPanel, go to: Databases
echo 2. Click: phpMyAdmin
echo 3. Select database: dbloka
echo 4. Click: Import tab
echo 5. Upload these SQL files in ORDER:
echo.
echo    File 1: 000_migration_tracker.sql
echo    File 2: 001_security_tables.sql
echo    File 3: 002_email_queue.sql
echo    File 4: 003_workflow_selection.sql
echo    File 5: 004_notification_enhancements.sql
echo    File 6: 005_flexible_drivers.sql
echo    File 7: 006_passenger_enhancements.sql
echo.
echo Location of files on server:
echo   /var/www/lokafleet.dictr2.online/htdocs/loka/sql/migrations/
echo.
pause

echo.
echo Step 5: Configure Nginx
echo ------------------------------
echo 1. In CloudPanel, go to: Sites
echo 2. Click on: lokafleet.dictr2.online
echo 3. Click: Nginx Directives
echo 4. Open this file on your computer:
echo.
echo    C:\wamp64\www\fleetManagement\LOKA\deployment\upload_package\nginx-cloudpanel.conf
echo.
echo 5. Copy ALL content from that file
echo 6. Paste into CloudPanel Nginx Directives box
echo 7. Click: Save
echo 8. Nginx will reload automatically
echo.
pause

echo.
echo Step 6: Setup Cron Job
echo ------------------------------
echo 1. In CloudPanel, go to: Cronjobs
echo 2. Click: Add New
echo 3. Enter these values:
echo.
echo    Command:
echo    /usr/bin/php /var/www/lokafleet.dictr2.online/htdocs/loka/cron/process_queue.php
echo.
echo    Schedule: */2 * * * *
echo.
echo    Description: LOKA Email Queue Processor
echo.
echo 4. Click: Save
echo.
pause

echo.
echo Step 7: Verify SSL Certificate
echo ------------------------------
echo 1. In CloudPanel, go to: Sites
echo 2. Click on: lokafleet.dictr2.online
echo 3. Click: SSL
echo 4. Verify: SSL Certificate Active (green checkmark)
echo 5. If not active, click: Issue Certificate
echo.
pause

echo.
echo ============================================================
echo   DEPLOYMENT COMPLETE - TEST YOUR APPLICATION
echo ============================================================
echo.
echo Access your application:
echo.
echo   Main URL:  https://lokafleet.dictr2.online/loka
echo   Login URL: https://lokafleet.dictr2.online/loka/?page=login
echo.
echo First registered user = Administrator
echo.
echo Test Checklist:
echo   [ ] Page loads without errors
echo   [ ] Login form appears
echo   [ ] Register to create admin account
echo   [ ] Dashboard loads after login
echo   [ ] No database errors
echo.
echo ============================================================
echo.
echo TROUBLESHOOTING
echo ============================================================
echo.
echo Issue: 404 Not Found
echo Solution: Check Nginx configuration in CloudPanel
echo.
echo Issue: Database connection error
echo Solution: Verify .env credentials match phpMyAdmin
echo.
echo Issue: Permission denied
echo Solution: Set file permissions via CloudPanel File Manager
echo.
echo Issue: Emails not sending
echo Solution: Check Gmail App Password in .env file
echo.
echo For detailed help, see:
echo   C:\wamp64\www\fleetManagement\LOKA\deployment\README_AUTOMATED_DEPLOYMENT.md
echo.
echo ============================================================
echo.

echo Open application in browser? (Y/N)
set /p OPEN_BROWSER="Press Y to open browser: "

if /i "%OPEN_BROWSER%"=="Y" (
    start https://lokafleet.dictr2.online/loka
)

echo.
echo Deployment guide complete!
echo.
pause
