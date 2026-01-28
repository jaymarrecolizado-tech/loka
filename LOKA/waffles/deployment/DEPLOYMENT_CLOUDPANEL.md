# 🚀 LOKA Fleet Management - CloudPanel Deployment Guide
# Target: Hostinger VPS (KVM 2) with CloudPanel
# Domain: lokafleet.dictr2.online

================================================================================
📋 DEPLOYMENT CHECKLIST
================================================================================

PRE-DEPLOYMENT:
[✓] Database created (dbloka)
[✓] Database credentials ready
[✓] Domain pointing to VPS (72.62.249.117)
[✓] Gmail App Password obtained
[✓] .env configuration prepared
[✓] Nginx configuration ready

================================================================================
🎯 DEPLOYMENT PHASES
================================================================================

PHASE 1: PACKAGE PREPARATION (Windows Local)
----------------------------------------------
✓ COMPLETED
✓ .env file created with production credentials
✓ Nginx configuration created for CloudPanel
✓ Deployment package ready

PHASE 2: UPLOAD TO VPS
----------------------------------------------
Choose your upload method:

METHOD A: CloudPanel File Manager (Recommended for non-SSH users)
1. Login to CloudPanel: https://72.62.249.117:8443
2. Navigate to: Sites > lokafleet.dictr2.online > File Manager
3. Go to: htdocs/
4. Create directory: loka
5. Upload all files from: C:\wamp64\www\fleetManagement\LOKA\deployment\
6. Upload additional files from parent LOKA directory:
   - pages/ (all subdirectories)
   - includes/
   - assets/
   - cron/
   - classes/
   - config/ (keep existing config files)
   - sql/migrations/
   - index.php
   - .htaccess (for fallback, though Nginx will be used)

METHOD B: SCP/SFTP (For advanced users)
1. Use WinSCP or similar SFTP client
2. Connect: lokafleet.dictr2.online:22 with user loka-ssh
3. Navigate to: /var/www/lokafleet.dictr2.online/htdocs/loka
4. Upload all deployment files

PHASE 3: CONFIGURE CLOUDPANEL
----------------------------------------------
1. Login to CloudPanel: https://72.62.249.117:8443
2. Navigate to: Sites > lokafleet.dictr2.online
3. Click: Nginx Directives
4. Add the content from: nginx-cloudpanel.conf
5. Save and reload Nginx

PHASE 4: FILE PERMISSIONS
----------------------------------------------
SSH into your VPS and run these commands:

ssh loka-ssh@72.62.249.117

# Navigate to LOKA directory
cd /var/www/lokafleet.dictr2.online/htdocs/loka

# Set correct ownership
sudo chown -R www-data:www-data .

# Set file permissions
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
chmod 600 .env
chmod 755 logs/

PHASE 5: DATABASE MIGRATION
----------------------------------------------
Option A: Use CloudPanel phpMyAdmin
1. Login to CloudPanel: https://72.62.249.117:8443
2. Navigate to: Databases > phpMyAdmin
3. Select database: dbloka
4. Import SQL files in order from: sql/migrations/
   - 000_migration_tracker.sql
   - 001_security_tables.sql
   - 002_email_queue.sql
   - 003_workflow_selection.sql
   - 004_notification_enhancements.sql
   - 005_performance_indexes.sql
   - 006_critical_indexes.sql

Option B: Command Line Migration
SSH into VPS and run:

cd /var/www/lokafleet.dictr2.online/htdocs/loka

# Run each migration in order
mysql -u lokadb -p dbloka < sql/migrations/000_migration_tracker.sql
mysql -u lokadb -p dbloka < sql/migrations/001_security_tables.sql
mysql -u lokadb -p dbloka < sql/migrations/002_email_queue.sql
mysql -u lokadb -p dbloka < sql/migrations/003_workflow_selection.sql
mysql -u lokadb -p dbloka < sql/migrations/004_notification_enhancements.sql
mysql -u lokadb -p dbloka < sql/migrations/005_performance_indexes.sql
mysql -u lokadb -p dbloka < sql/migrations/006_critical_indexes.sql

PHASE 6: CRON JOB SETUP
----------------------------------------------
CloudPanel Cron Jobs:

1. Login to CloudPanel: https://72.62.249.117:8443
2. Navigate to: Cronjobs
3. Add new cron job:
   - Command: /usr/bin/php /var/www/lokafleet.dictr2.online/htdocs/loka/cron/process_queue.php
   - Time: */2 * * * *
   - Description: LOKA Email Queue Processor

PHASE 7: SSL VERIFICATION
----------------------------------------------
CloudPanel automatically manages SSL certificates.

1. Login to CloudPanel: https://72.62.249.117:8443
2. Navigate to: Sites > lokafleet.dictr2.online > SSL
3. Verify SSL is active (green checkmark)
4. Force HTTPS redirect should be enabled

PHASE 8: FINAL VERIFICATION
----------------------------------------------
Access the application:

1. Main URL: https://lokafleet.dictr2.online/loka
2. Login URL: https://lokafleet.dictr2.online/loka/?page=login

Test Features:
[ ] Page loads correctly
[ ] Database connection works
[ ] Login functionality works (may need to create initial admin user)
[ ] Email notifications work (test by creating a request)
[ ] Cron job is processing email queue

================================================================================
⚠️ TROUBLESHOOTING
================================================================================

ISSUE: 404 Not Found
SOLUTION: Check Nginx configuration and file paths

ISSUE: Database connection error
SOLUTION: Verify .env credentials match phpMyAdmin credentials

ISSUE: Permission denied errors
SOLUTION: Run the file permissions commands from PHASE 4

ISSUE: Emails not sending
SOLUTION:
- Verify Gmail App Password in .env
- Check email queue: Admin Dashboard > Settings > Email Queue
- Test cron job manually: php cron/process_queue.php

ISSUE: HTTPS redirect loop
SOLUTION: Check SITE_URL in .env uses https://

================================================================================
📊 DEPLOYMENT SUMMARY
================================================================================

Application URL: https://lokafleet.dictr2.online/loka
Database: dbloka
Email: jelite.demo@gmail.com
Web Root: /var/www/lokafleet.dictr2.online/htdocs/loka
Cron Job: Every 2 minutes

================================================================================
✅ POST-DEPLOYMENT TASKS
================================================================================

1. Create initial admin user (if not exists)
2. Configure email templates
3. Set up automated backups (CloudPanel > Backups)
4. Monitor logs: logs/error.log
5. Review security settings
6. Train users on the system

================================================================================
📞 SUPPORT
================================================================================

For issues:
1. Check logs: logs/error.log
2. Check database: security_logs, audit_logs tables
3. Review email queue: Admin Dashboard > Settings > Email Queue
4. Check CloudPanel logs: /var/log/cloudpanel/

================================================================================
Deployment complete! 🚀
================================================================================
