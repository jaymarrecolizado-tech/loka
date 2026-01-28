@echo off
REM ============================================================
REM LOKA FLEET MANAGEMENT - MANUAL SSH COMMANDS
REM Quick reference for manual deployment steps
REM ============================================================

echo.
echo ============================================================
echo   LOKA FLEET MANAGEMENT - SSH COMMAND REFERENCE
echo ============================================================
echo.
echo This script provides SSH commands for manual deployment
echo Use if automated deployment fails or for troubleshooting
echo.
echo ============================================================
echo.

REM ============================================================
REM SSH CONNECTION STRING
REM ============================================================

echo [SSH CONNECTION INFO]
echo.
echo Host: 72.62.249.117
echo User: loka-ssh
echo.
echo To connect, open PuTTY and enter:
echo   Host: 72.62.249.117
echo   Port: 22
echo   User: loka-ssh
echo   Password: [your SSH password]
echo.
echo Or use command line (requires SSH client):
echo   ssh loka-ssh@72.62.249.117
echo.
pause

echo.
echo ============================================================
echo.
echo [MANUAL DEPLOYMENT COMMANDS]
echo.
echo Execute these commands after SSH connection is established:
echo.
echo ============================================================
echo.
echo Step 1: Navigate to deployment directory
echo ----------------------------------------
echo cd /var/www/lokafleet.dictr2.online/htdocs/loka
echo.
pause

echo.
echo Step 2: Set file permissions
echo ----------------------------------------
echo sudo chown -R www-data:www-data .
echo sudo find . -type d -exec chmod 755 {} \;
echo sudo find . -type f -exec chmod 644 {} \;
echo sudo chmod 600 .env
echo sudo chmod 755 logs/
echo.
pause

echo.
echo Step 3: Verify file permissions
echo ----------------------------------------
echo ls -la
echo.
echo Look for: .env should show -rw-------
echo            logs/ should show drwxr-xr-x
echo.
pause

echo.
echo Step 4: Check PHP-FPM status
echo ----------------------------------------
echo sudo systemctl status php8.1-fpm
echo.
echo If not running:
echo sudo systemctl start php8.1-fpm
echo sudo systemctl enable php8.1-fpm
echo.
pause

echo.
echo Step 5: Check Nginx status
echo ----------------------------------------
echo sudo systemctl status nginx
echo.
echo If not running:
echo sudo systemctl start nginx
echo sudo systemctl enable nginx
echo.
pause

echo.
echo Step 6: Test database connection
echo ----------------------------------------
echo mysql -u lokadb -p[DB_PASSWORD] dbloka
echo.
echo (Replace [DB_PASSWORD] with your actual database password)
echo.
echo If connection works, you'll see MySQL prompt.
echo Type 'exit' to quit MySQL.
echo.
pause

echo.
echo Step 7: Run individual database migration
echo ----------------------------------------
echo Example for migration 001:
echo mysql -u lokadb -p[DB_PASSWORD] dbloka ^< sql/migrations/001_security_tables.sql
echo.
echo Replace migration number for each file:
echo   000_migration_tracker.sql
echo   001_security_tables.sql
echo   002_email_queue.sql
echo   003_workflow_selection.sql
echo   004_notification_enhancements.sql
echo   005_flexible_drivers.sql
echo   006_passenger_enhancements.sql
echo.
pause

echo.
echo Step 8: Run all migrations at once
echo ----------------------------------------
echo mysql -u lokadb -p[DB_PASSWORD] dbloka ^< sql/migrations/000_migration_tracker.sql ^&^& mysql -u lokadb -p[DB_PASSWORD] dbloka ^< sql/migrations/001_security_tables.sql ^&^& mysql -u lokadb -p[DB_PASSWORD] dbloka ^< sql/migrations/002_email_queue.sql ^&^& mysql -u lokadb -p[DB_PASSWORD] dbloka ^< sql/migrations/003_workflow_selection.sql
echo.
pause

echo.
echo Step 9: Check error logs
echo ----------------------------------------
echo tail -f logs/error.log
echo.
echo Press Ctrl+C to stop viewing logs
echo.
pause

echo.
echo Step 10: Check application logs
echo ----------------------------------------
echo tail -f /var/log/nginx/error.log
echo tail -f /var/log/php8.1-fpm.log
echo.
pause

echo.
echo ============================================================
echo.
echo [CLOUD PANEL SETUP COMMANDS]
echo.
echo These are NOT SSH commands - use CloudPanel Web UI
echo.
echo ============================================================
echo.
echo Access CloudPanel: https://72.62.249.117:8443
echo.
echo 1. Configure Nginx:
echo    - Sites > lokafleet.dictr2.online > Nginx Directives
echo    - Copy content from: nginx-cloudpanel.conf
echo    - Paste into CloudPanel
echo    - Save
echo.
echo 2. Setup Cron Job:
echo    - Cronjobs > Add New
echo    - Command: /usr/bin/php /var/www/lokafleet.dictr2.online/htdocs/loka/cron/process_queue.php
echo    - Schedule: */2 * * * *
echo    - Save
echo.
echo 3. Verify SSL:
echo    - Sites > lokafleet.dictr2.online > SSL
echo    - Should show: SSL Certificate Active (green)
echo.
pause

echo.
echo ============================================================
echo.
echo [TROUBLESHOOTING COMMANDS]
echo.
echo ============================================================
echo.
echo Check disk space:
echo df -h
echo.
echo Check memory usage:
echo free -m
echo.
echo Check CPU usage:
echo top
echo.
echo Check Nginx configuration:
echo sudo nginx -t
echo.
echo Reload Nginx:
echo sudo systemctl reload nginx
echo.
echo Restart Nginx:
echo sudo systemctl restart nginx
echo.
echo Restart PHP-FPM:
echo sudo systemctl restart php8.1-fpm
echo.
echo Check all services:
echo sudo systemctl status nginx php8.1-fpm mysql
echo.
pause

echo.
echo ============================================================
echo   END OF SSH COMMAND REFERENCE
echo ============================================================
echo.
echo For full deployment guide, see:
echo   DEPLOYMENT_CLOUDPANEL.md
echo.
echo For automated deployment, run:
echo   DEPLOY_TO_VPS.bat
echo.
echo.
