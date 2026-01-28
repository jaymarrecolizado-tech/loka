# 🚀 LOKA FLEET MANAGEMENT - AUTOMATED VPS DEPLOYMENT

**Deployment Package:** Hostinger VPS (72.62.249.117)
**Target Domain:** lokafleet.dictr2.online
**Deployment Date:** January 27, 2026
**Architect:** Commander Valkyrie Chen

---

## 📋 DEPLOYMENT OPTIONS

You have **three deployment paths**:

### OPTION 1: Fully Automated (RECOMMENDED)
**Script:** `DEPLOY_TO_VPS.bat`

**Requirements:**
- PuTTY installed with tools in PATH (`pscp.exe` and `plink.exe`)
- SSH credentials for loka-ssh@72.62.249.117
- Database password for MySQL user 'lokadb'

**Steps:**
1. Double-click: `DEPLOY_TO_VPS.bat`
2. Enter credentials when prompted
3. Wait for upload and configuration
4. Complete CloudPanel UI steps manually (Nginx config + Cron job)

**Time:** 10-15 minutes
**Skill Level:** Beginner

---

### OPTION 2: Manual Upload + Automation
**Use when:**
- PuTTY not available
- You prefer manual control of uploads
- Network issues with automated upload

**Steps:**
1. Upload files via CloudPanel File Manager or WinSCP
2. Run `SSH_COMMANDS_REFERENCE.bat` for manual commands
3. Execute commands via PuTTY/SSH
4. Complete CloudPanel UI configuration

**Time:** 20-30 minutes
**Skill Level:** Intermediate

---

### OPTION 3: CloudPanel File Manager Only
**Use when:**
- No SSH access
- Complete beginner
- Want simple drag-and-drop deployment

**Steps:**
1. Login to CloudPanel: https://72.62.249.117:8443
2. Navigate: Sites > lokafleet.dictr2.online > File Manager > htdocs/
3. Create directory: `loka`
4. Drag-and-drop all files from `upload_package/`
5. Continue with manual configuration

**Time:** 30-45 minutes
**Skill Level:** Beginner

---

## 🛠️ PRE-DEPLOYMENT CHECKLIST

### Prerequisites
- [ ] **PuTTY installed** (for automated deployment)
  - Download: https://www.putty.org/
  - Install with tools: Add PuTTY to PATH during installation

- [ ] **SSH credentials ready**
  - Username: `loka-ssh`
  - Host: `72.62.249.117`
  - Password: [Your SSH password]

- [ ] **Database credentials ready**
  - Database: `dbloka`
  - User: `lokadb`
  - Password: [Your database password]

- [ ] **CloudPanel access**
  - URL: https://72.62.249.117:8443
  - Username: [Your CloudPanel admin]
  - Password: [Your CloudPanel password]

- [ ] **Domain DNS configured**
  - lokafleet.dictr2.online points to 72.62.249.117

---

## 📁 WHAT YOU'RE DEPLOYING

**Total Files:** 82 files
**Location:** `C:\wamp64\www\fleetManagement\LOKA\deployment\upload_package\`

**Structure:**
```
upload_package/
├── .env                          (Production config)
├── .htaccess                      (Apache fallback)
├── index.php                      (Application entry point)
├── nginx-cloudpanel.conf          (Nginx config)
├── assets/                       (CSS, JS, images)
├── classes/                      (Core PHP classes)
├── config/                       (Configuration files)
├── cron/                         (Background tasks)
├── includes/                     (Header, footer, functions)
├── logs/                         (Application logs)
├── pages/                        (All application pages)
│   ├── auth/                    (Login, register)
│   ├── dashboard/                (Main dashboard)
│   ├── requests/                (Fleet requests)
│   ├── approvals/               (Workflow)
│   ├── vehicles/                (Vehicle management)
│   ├── drivers/                 (Driver management)
│   ├── users/                   (User management)
│   ├── departments/             (Department management)
│   ├── reports/                (Reporting)
│   └── ...
└── sql/migrations/              (Database schemas)
    ├── 000_migration_tracker.sql
    ├── 001_security_tables.sql
    ├── 002_email_queue.sql
    ├── 003_workflow_selection.sql
    ├── 004_notification_enhancements.sql
    ├── 005_flexible_drivers.sql
    └── 006_passenger_enhancements.sql
```

---

## ⚡ AUTOMATED DEPLOYMENT (DEPLOY_TO_VPS.bat)

### What It Does:
1. **Prerequisites Check** - Verifies PuTTY tools available
2. **Credentials Collection** - Prompts for SSH and database passwords
3. **Configuration Setup** - Sets up paths and variables
4. **File Upload** - Uploads all files via SCP (pscp)
5. **File Permissions** - Sets correct ownership and permissions
6. **Database Migrations** - Executes all SQL migrations in order
7. **Cron Job Setup** - Provides instructions for CloudPanel cron

### Credentials Required:
```
SSH Password:      [For loka-ssh@72.62.249.117]
CloudPanel User:   [For CloudPanel UI access]
CloudPanel Pass:   [For CloudPanel UI access]
DB Password:       [For MySQL user 'lokadb']
```

### Security Features:
- Credentials only held in memory during execution
- Passwords cleared from memory after deployment
- No credentials stored in script or files

### Output:
- Progress feedback for each phase
- Error messages with troubleshooting steps
- Warning messages for non-critical failures
- Summary of manual steps remaining

---

## 🎯 POST-DEPLOYMENT STEPS (MANUAL)

### Step 1: Configure Nginx in CloudPanel (CRITICAL)

**Why:** PHP routing and security rules

**Steps:**
1. Access CloudPanel: https://72.62.249.117:8443
2. Navigate: **Sites > lokafleet.dictr2.online > Nginx Directives**
3. Open file: `upload_package/nginx-cloudpanel.conf`
4. Copy entire content
5. Paste into CloudPanel Nginx Directives box
6. Click **Save**
7. Nginx will automatically reload

**Verification:**
```bash
sudo nginx -t    # Should show "configuration file test is successful"
```

---

### Step 2: Setup Cron Job (CRITICAL)

**Why:** Email queue processor needs to run every 2 minutes

**Steps:**
1. CloudPanel: **Cronjobs > Add New**
2. Fill in:
   ```
   Command: /usr/bin/php /var/www/lokafleet.dictr2.online/htdocs/loka/cron/process_queue.php

   Schedule: */2 * * * *

   Description: LOKA Email Queue Processor
   ```
3. Click **Save**

**Verification:**
```bash
crontab -l    # Should show your new cron job
```

**Testing Cron Job:**
```bash
/usr/bin/php /var/www/lokafleet.dictr2.online/htdocs/loka/cron/process_queue.php
```

---

### Step 3: Verify SSL Certificate (AUTOMATIC)

CloudPanel automatically manages SSL via Let's Encrypt.

**Verification:**
1. CloudPanel: **Sites > lokafleet.dictr2.online > SSL**
2. Should show: ✅ **SSL Certificate Active**

**If SSL Not Active:**
1. Click **Issue Certificate** in CloudPanel SSL section
2. Wait for certificate generation (1-2 minutes)
3. Refresh page

---

### Step 4: Test Application (FINAL VERIFICATION)

**Access Points:**
```
Main Application:  https://lokafleet.dictr2.online/loka
Login Page:      https://lokafleet.dictr2.online/loka/?page=login
Registration:     https://lokafleet.dictr2.online/loka/?page=register
```

**Test Checklist:**
- [ ] Page loads without errors
- [ ] No PHP warnings or errors displayed
- [ ] Database connection successful (check logs)
- [ ] Login page appears
- [ ] Registration works (creates admin user)
- [ ] CSS, JS, and images load correctly
- [ ] No 404 errors in browser console

---

### Step 5: Create Initial Admin User

**First registered user = Administrator**

**Steps:**
1. Access: https://lokafleet.dictr2.online/loka/?page=register
2. Register with:
   - Email: admin@yourdomain.com
   - Password: [Strong password]
   - Name: Admin Name
   - Role: Administrator (automatically assigned)
3. Login with these credentials

---

## 🔧 TROUBLESHOOTING

### Issue: "PuTTY tools not found"

**Solution:**
1. Download PuTTY: https://www.putty.org/
2. Install with "Add PuTTY to PATH" option checked
3. Close and reopen Command Prompt
4. Run script again

---

### Issue: "File upload failed"

**Possible Causes:**
1. Incorrect SSH password
2. Network connectivity issues
3. VPS disk space full

**Solutions:**
```bash
# Check disk space
df -h

# If disk 95%+ full:
sudo du -sh /* | sort -rh | head -10
sudo rm -rf /tmp/*
sudo rm -rf /var/log/*.log.*.gz
```

---

### Issue: "Migration 000 failed"

**Possible Causes:**
1. Database 'dbloka' doesn't exist
2. Database credentials incorrect
3. MySQL not running

**Solutions:**
```bash
# Check MySQL status
sudo systemctl status mysql

# Check if database exists
mysql -u lokadb -p[password] -e "SHOW DATABASES;"

# Create database if missing
mysql -u lokadb -p[password] -e "CREATE DATABASE IF NOT EXISTS dbloka;"
```

---

### Issue: "Permission denied errors"

**Solution:**
```bash
cd /var/www/lokafleet.dictr2.online/htdocs/loka
sudo chown -R www-data:www-data .
sudo find . -type d -exec chmod 755 {} \;
sudo find . -type f -exec chmod 644 {} \;
sudo chmod 600 .env
sudo chmod 755 logs/
```

---

### Issue: "404 Not Found"

**Solutions:**

1. **Check Nginx configuration:**
   ```bash
   sudo nginx -t    # Test configuration
   sudo systemctl reload nginx
   ```

2. **Verify file paths:**
   ```bash
   ls -la /var/www/lokafleet.dictr2.online/htdocs/loka/
   ```

3. **Check CloudPanel Nginx Directives:**
   - Content from `nginx-cloudpanel.conf` must be pasted correctly
   - No syntax errors

---

### Issue: "Database connection error"

**Solutions:**

1. **Verify .env credentials:**
   ```bash
   cat /var/www/lokafleet.dictr2.online/htdocs/loka/.env
   ```

2. **Test database connection:**
   ```bash
   mysql -u lokadb -p[password] dbloka
   ```

3. **Check MySQL is running:**
   ```bash
   sudo systemctl status mysql
   ```

---

### Issue: "Emails not sending"

**Solutions:**

1. **Check Gmail App Password:**
   - Verify `SMTP_PASSWORD` in .env is correct
   - Must be App Password, NOT regular Gmail password

2. **Test cron job manually:**
   ```bash
   /usr/bin/php /var/www/lokafleet.dictr2.online/htdocs/loka/cron/process_queue.php
   ```

3. **Check email queue:**
   - Access: Admin Dashboard > Settings > Email Queue
   - View queued emails and error messages

4. **Check cron job status:**
   ```bash
   crontab -l
   tail -f /var/log/cron.log
   ```

---

### Issue: "HTTPS redirect loop"

**Solution:**

1. **Check .env SITE_URL:**
   ```bash
   cat /var/www/lokafleet.dictr2.online/htdocs/loka/.env | grep SITE_URL
   ```
   Must be: `https://lokafleet.dictr2.online/loka`

2. **Force HTTPS in CloudPanel:**
   - Sites > lokafleet.dictr2.online > SSL
   - Enable "Force HTTPS"

---

## 📊 DEPLOYMENT SUMMARY

| Item | Value |
|------|-------|
| **VPS IP** | 72.62.249.117 |
| **Domain** | lokafleet.dictr2.online |
| **Application URL** | https://lokafleet.dictr2.online/loka |
| **CloudPanel** | https://72.62.249.117:8443 |
| **Database** | dbloka |
| **SSH User** | loka-ssh |
| **Target Directory** | /var/www/lokafleet.dictr2.online/htdocs/loka |
| **Cron Schedule** | Every 2 minutes |
| **Files Uploaded** | 82 files |
| **Migrations** | 7 SQL files |

---

## 🛡️ SECURITY RECOMMENDATIONS

### Post-Deployment Security Steps:

1. **Rotate SSH Password:**
   ```bash
   sudo passwd loka-ssh
   ```

2. **Rotate CloudPanel Password:**
   - CloudPanel > Settings > Change Password

3. **Rotate Database Password:**
   ```bash
   mysql -u root -p
   ALTER USER 'lokadb'@'localhost' IDENTIFIED BY 'new_strong_password';
   FLUSH PRIVILEGES;
   ```
   - Update `.env` file with new password

4. **Restrict SSH Access:**
   ```bash
   # Edit fail2ban configuration
   sudo nano /etc/fail2ban/jail.local

   # Add trusted IPs
   [DEFAULT]
   ignoreip = 127.0.0.1/8 ::1 YOUR_TRUSTED_IP
   ```

5. **Enable Firewall:**
   ```bash
   sudo ufw allow 22/tcp
   sudo ufw allow 80/tcp
   sudo ufw allow 443/tcp
   sudo ufw allow 8443/tcp
   sudo ufw enable
   ```

6. **Setup Automated Backups:**
   - CloudPanel > Backups > Enable Automated Backups
   - Frequency: Daily
   - Retention: 7 days

7. **Monitor Logs:**
   ```bash
   # Application logs
   tail -f /var/www/lokafleet.dictr2.online/htdocs/loka/logs/error.log

   # Nginx logs
   tail -f /var/log/nginx/error.log

   # System logs
   journalctl -f
   ```

---

## 📚 ADDITIONAL DOCUMENTATION

- **Full Deployment Guide:** `DEPLOYMENT_CLOUDPANEL.md`
- **SSH Commands Reference:** Run `SSH_COMMANDS_REFERENCE.bat`
- **Application Guide:** `AGENTS.md`
- **Deployment Package:** `upload_package/`

---

## 🎉 DEPLOYMENT COMPLETE!

**Access Your Application:**

🚀 **https://lokafleet.dictr2.online/loka**

**Need Help?**
- Check logs: `logs/error.log` on server
- Check database: Security logs and audit logs in phpMyAdmin
- Review email queue: Admin Dashboard > Settings > Email Queue

---

**Deployed by:** Commander Valkyrie Chen
**Date:** January 27, 2026
**Status:** Production Ready

🚀 **Let's ship it!**
