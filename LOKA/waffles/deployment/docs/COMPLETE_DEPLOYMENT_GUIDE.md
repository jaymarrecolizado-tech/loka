# LOKA - Complete Deployment Guide for Hostinger VPS

## Overview

This guide will walk you through deploying LOKA Fleet Management System to your Hostinger VPS step-by-step.

**⚠️ SECURITY IMPORTANT:** Do NOT share your credentials in any chat, email, or unencrypted channel!

---

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [Gather Your Credentials](#gather-your-credentials)
3. [Choose Deployment Method](#choose-deployment-method)
4. [Method A: Automated Deployment](#method-a-automated-deployment)
5. [Method B: Manual Deployment](#method-b-manual-deployment)
6. [Post-Deployment Setup](#post-deployment-setup)
7. [Testing & Verification](#testing--verification)
8. [Troubleshooting](#troubleshooting)

---

## Prerequisites

### What You'll Need:

✅ **Hostinger VPS**
- SSH access credentials
- Control Panel login
- VPS IP address

✅ **Domain**
- Domain name pointing to Hostinger VPS
- DNS propagated (24-48 hours)

✅ **Database**
- MySQL database credentials (from Hostinger Control Panel)
- Database name, username, password

✅ **Email (Gmail)**
- Gmail account
- 2-Step Verification enabled
- App Password generated

✅ **Local Computer**
- Deployment package: `deployment/` folder
- SSH client (optional, for Windows: PuTTY or Git Bash)
- FTP/SFTP client (optional: FileZilla or WinSCP)

---

## Gather Your Credentials

### Step 1: Hostinger SSH Credentials

1. Login to [Hostinger Control Panel](https://hpanel.hostinger.com)
2. Navigate to **VPS** > **SSH Access**
3. Note down:
   ```
   SSH Host: your-vps-ip-address
   SSH User: root (or your username)
   SSH Password: [Your SSH password]
   ```

### Step 2: Domain Information

```
Domain Name: yourdomain.com
Subdirectory: LOKA (or empty if root)
Full URL: https://yourdomain.com/LOKA
```

### Step 3: Database Credentials

1. In Hostinger Control Panel, go to **Databases** > **MySQL Databases**
2. Create new database:
   - Database Name: `fleet_management` (or any name)
   - Username: Create new user
   - Password: Generate strong password
3. Note down:
   ```
   DB Host: localhost
   DB Name: u123456789_fleet_management
   DB User: u123456789_admin
   DB Password: [Your database password]
   ```

### Step 4: Gmail SMTP Configuration

1. Go to [Google Account Settings](https://myaccount.google.com/security)
2. Enable **2-Step Verification** (if not enabled)
3. Go to [App Passwords](https://myaccount.google.com/apppasswords)
4. Generate App Password:
   - Select: Mail
   - Select: Other (Custom name)
   - Name: `LOKA Fleet Management`
   - Click: **Generate**
5. **Copy the 16-character password** (format: `abcd efgh ijkl mnop`)

```
SMTP Host: smtp.gmail.com
SMTP Port: 587
SMTP Encryption: tls
SMTP User: your_email@gmail.com
SMTP Password: your_16char_app_password (NOT your regular password!)
```

### Step 5: Fill in Deployment Worksheet

Open `deployment/DEPLOYMENT_CREDENTIALS.txt` and fill in all details.

**⚠️ SECURITY:** Never share this file via email or chat!

---

## Choose Deployment Method

| Method | Difficulty | Time | Best For |
|--------|-----------|------|----------|
| **A: Automated** | Beginner | 10 min | Linux/Mac users |
| **B: Manual** | Intermediate | 20 min | Windows users without Git Bash |

---

## Method A: Automated Deployment (Linux/Mac)

### Step A1: Prepare Deployment Script

1. Open terminal/command prompt
2. Navigate to deployment folder:
   ```bash
   cd /path/to/fleetManagement/LOKA/deployment
   ```

3. Make deployment script executable:
   ```bash
   chmod +x deploy.sh
   ```

### Step A2: Run Deployment Wizard

```bash
./deploy.sh
```

The script will prompt you for:
1. SSH connection details
2. Domain configuration
3. Database credentials
4. Email configuration

The script will:
- SSH into your VPS
- Create directory structure
- Upload all files automatically
- Create .env file with your credentials
- Set correct file permissions

### Step A3: Complete Server-Side Setup

1. SSH into your VPS:
   ```bash
   ssh root@your-vps-ip
   ```

2. Navigate to deployment directory:
   ```bash
   cd /var/www/html/LOKA
   ```

3. Run database migrations:
   ```bash
   php scripts/migrate_database.php
   ```

4. Test cron job:
   ```bash
   php cron/process_queue.php
   ```

5. Exit SSH:
   ```bash
   exit
   ```

### Step A4: Set Up Cron Job

1. In Hostinger Control Panel, go to **Advanced** > **Cron Jobs**
2. Add new cron job:
   - **Minute:** `*/2`
   - **Hour:** `*`
   - **Day:** `*`
   - **Month:** `*`
   - **Weekday:** `*`
   - **Command:** `/usr/bin/php /var/www/html/LOKA/cron/process_queue.php`

---

## Method B: Manual Deployment (Windows/Linux)

### Step B1: Create Database

1. In Hostinger Control Panel > **Databases** > **MySQL Databases**
2. Click **Create Database**
3. Fill in:
   - Database name: `fleet_management`
   - Username: Create new user
   - Password: Generate strong password
4. Click **Create**

### Step B2: Upload Files

**Option 1: Using SFTP (Recommended)**

1. Download and install [FileZilla](https://filezilla-project.org/) or [WinSCP](https://winscp.net/)
2. Connect to your VPS:
   ```
   Host: your-vps-ip
   Port: 22 (SFTP) or 21 (FTP)
   User: root (or your username)
   Password: [Your SSH password]
   ```
3. Navigate to `/var/www/html/`
4. Create folder `LOKA/`
5. Upload ALL files from `deployment/` folder to `LOKA/`
6. Wait for upload to complete

**Option 2: Using Hostinger File Manager**

1. In Hostinger Control Panel, click **File Manager**
2. Navigate to `/var/www/html/`
3. Click **New Folder**
4. Name it `LOKA`
5. Click **Upload**
6. Select ALL files from `deployment/` folder on your computer
7. Wait for upload to complete

### Step B3: SSH into VPS

**Windows Users:**
1. Download [PuTTY](https://www.putty.org/)
2. Enter VPS IP address
3. Click **Open**
4. Login with username and password

**Linux/Mac Users:**
```bash
ssh root@your-vps-ip
```

### Step B4: Navigate and Set Permissions

```bash
# Navigate to deployment directory
cd /var/www/html/LOKA

# Set directory permissions (755)
chmod 755 logs
find . -type d -exec chmod 755 {} \;

# Set file permissions (644)
find . -type f -name "*.php" -exec chmod 644 {} \;
find . -type f -name "*.css" -exec chmod 644 {} \;
find . -type f -name "*.js" -exec chmod 644 {} \;

# Set .env permissions (600)
chmod 600 .env
```

### Step B5: Create .env File

```bash
# Copy .env.example to .env
cp .env.example .env

# Edit .env file
nano .env
```

Fill in your credentials:
```bash
APP_ENV=production

DB_HOST=localhost
DB_NAME=u123456789_fleet_management
DB_USER=u123456789_admin
DB_PASSWORD=your_secure_database_password

APP_URL=/LOKA
SITE_URL=https://yourdomain.com/LOKA

SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USER=your_email@gmail.com
SMTP_PASSWORD=your_16char_gmail_app_password
SMTP_FROM_NAME=LOKA Fleet Management
SMTP_FROM_EMAIL=your_email@gmail.com
```

Save and exit (Ctrl+X, Y, Enter)

### Step B6: Run Migrations

```bash
php scripts/migrate_database.php
```

Expected output:
```
✓ Database connection successful
✓ Database exists or created
✓ Migration 000_migration_tracker.sql completed
✓ Migration 001_security_tables.sql completed
✓ Migration 002_email_queue.sql completed
✓ Migration 003_workflow_selection.sql completed
✓ Migration 004_notification_enhancements.sql completed
✓ Migration 005_performance_indexes.sql completed
✓ Migration 006_critical_indexes.sql completed
Migration Complete!
```

### Step B7: Test Cron Job

```bash
php cron/process_queue.php
```

Expected output:
```
[2026-01-24 12:00:00] Starting queue processor
  Pending: 0, Processing: 0
[2026-01-24 12:00:00] Processed: Sent=0, Failed=0
[2026-01-24 12:00:00] Queue processor finished
```

### Step B8: Set Up Cron Job (Hostinger Control Panel)

1. Login to [Hostinger Control Panel](https://hpanel.hostinger.com)
2. Go to **Advanced** > **Cron Jobs**
3. Click **Add New Cron Job**
4. Configure:
   - **Minute:** `*/2`
   - **Hour:** `*`
   - **Day:** `*`
   - **Month:** `*`
   - **Weekday:** `*`
   - **Command:** `/usr/bin/php /var/www/html/LOKA/cron/process_queue.php`
5. Click **Save**

---

## Post-Deployment Setup

### Step 1: Install SSL Certificate

1. In Hostinger Control Panel, go to **SSL/TLS**
2. Find your domain
3. Click **Set up**
4. Choose **Let's Encrypt** (Free)
5. Click **Install**
6. Wait for installation (1-2 minutes)

**Verify SSL:** Access `https://yourdomain.com/LOKA` and check for padlock icon in browser.

### Step 2: Create Admin Account

1. Access application: `https://yourdomain.com/LOKA/?page=login`
2. Click **Register**
3. Create your admin account
4. Access database via Hostinger Control Panel > **Databases** > **phpMyAdmin**
5. Run this SQL to make user an admin:
   ```sql
   UPDATE users 
   SET role = 'admin' 
   WHERE email = 'your_email@gmail.com';
   ```
6. Logout and login again

### Step 3: Test Email Notifications

1. Create a test request as requester
2. Wait 2 minutes (for cron job to run)
3. Check your email for notification

---

## Testing & Verification

### Basic Functionality

- [ ] Login works with admin account
- [ ] Dashboard loads correctly
- [ ] Can create new request
- [ ] Can view request details
- [ ] Can edit own request
- [ ] Navigation menu works

### Approval Workflow

- [ ] Approver sees pending requests
- [ ] Can approve request
- [ ] Can reject request with reason
- [ ] Motorpool head sees requests
- [ ] Can assign vehicle/driver

### Notifications

- [ ] In-app notifications appear
- [ ] Notification badge shows correct count
- [ ] Notifications page loads
- [ ] Email notifications received
- [ ] Email queue processes

### Security Features

- [ ] HTTPS enforced (no mixed content)
- [ ] CSRF tokens working (403 without token)
- [ ] XSS protection (script tags escaped)
- [ ] Brute force protection (6 failed logins = lockout)
- [ ] Session security (HttpOnly, Secure cookies)

---

## Troubleshooting

### Issue: "Database connection failed"

**Solution:**
1. Check .env file has correct credentials
2. Verify database exists in Hostinger control panel
3. Check database user has proper permissions
4. Verify database host is correct (usually `localhost`)

### Issue: "SMTP connection failed"

**Solution:**
1. Verify Gmail App Password (16 characters, NOT regular password)
2. Check 2-Step Verification is enabled
3. Verify SMTP settings in .env
4. Test SMTP connection manually:
   ```bash
   php -r "
       \$smtp = fsockopen('smtp.gmail.com', 587, \$errno, \$errstr, 10);
       if (\$smtp) {
           echo 'SMTP connection successful\n';
           fclose(\$smtp);
       } else {
           echo 'SMTP connection failed: ' . \$errstr . '\n';
       }
   "
   ```

### Issue: "Cron job not running"

**Solution:**
1. Verify PHP path: `which php` (should return `/usr/bin/php`)
2. Check file path in cron command
3. Verify file permissions: `chmod 644 cron/process_queue.php`
4. Check cron job status in Hostinger control panel
5. Test cron job manually: `php cron/process_queue.php`

### Issue: "403 Forbidden"

**Solution:**
1. Check .htaccess file exists in root
2. Verify file permissions:
   ```bash
   find . -type d -exec chmod 755 {} \;
   find . -type f -name "*.php" -exec chmod 644 {} \;
   ```
3. Check Apache error logs:
   ```bash
   tail -f /var/log/apache2/error.log
   ```

### Issue: "HTTPS not working"

**Solution:**
1. Install SSL certificate in Hostinger control panel
2. Wait for SSL to propagate (may take up to 24 hours)
3. Verify SITE_URL uses `https://` in .env
4. Clear browser cache and cookies
5. Check for mixed content warnings in browser console

### Issue: "Emails not sending"

**Solution:**
1. Check email queue in Admin Dashboard
2. Verify cron job is running
3. Check SMTP settings in .env
4. Verify Gmail App Password is correct
5. Check logs/error.log for errors
6. Test email queue manually: `php cron/process_queue.php`

---

## Support Resources

### Hostinger Support

- **Control Panel:** https://hpanel.hostinger.com
- **Knowledge Base:** https://support.hostinger.com
- **Live Chat:** Available in control panel

### Application Documentation

- **Quick Start:** `deployment/docs/QUICK_START.md`
- **Deployment Checklist:** `deployment/docs/DEPLOYMENT_CHECKLIST.md`
- **Application Features:** See `AGENTS.md` in project root

### Server Commands

```bash
# Check PHP version
php -v

# Check installed modules
php -m

# Check MySQL status
systemctl status mysql

# Check Apache status
systemctl status apache2

# View error logs
tail -f /var/www/html/LOKA/logs/error.log

# Restart Apache
systemctl restart apache2

# Restart MySQL
systemctl restart mysql
```

---

## Security Post-Deployment

### After Deployment, Complete These Steps:

1. **Delete Deployment Files**
   - Remove `DEPLOYMENT_CREDENTIALS.txt`
   - Remove any backup files with credentials
   - Securely store credentials in password manager

2. **Set Up Backups**
   - Database backup: Daily via Hostinger control panel
   - File backup: Weekly via control panel

3. **Monitor Logs**
   - Check `logs/error.log` regularly
   - Check email queue stats in Admin Dashboard
   - Review security logs weekly

4. **Update Software**
   - Keep PHP updated via Hostinger control panel
   - Keep MySQL updated
   - Monitor for security updates

---

## Rollback Plan

If critical issues found after deployment:

### Database Rollback
```bash
# Access database via phpMyAdmin
# Restore from pre-deployment backup
# Or drop and recreate database
```

### File Rollback
```bash
# SSH into server
cd /var/www/html/LOKA

# Remove current files
rm -rf *

# Re-upload deployment package
# Follow deployment steps again
```

### Configuration Rollback
```bash
# Re-edit .env file
nano .env
# Restore previous configuration
```

---

## Deployment Success Checklist

- [ ] Files uploaded successfully
- [ ] File permissions set correctly
- [ ] .env file created and configured
- [ ] Database connection successful
- [ ] All 7 migrations executed
- [ ] SSL certificate installed and active
- [ ] Cron job configured and running
- [ ] Application accessible via HTTPS
- [ ] Admin account created
- [ ] Can login successfully
- [ ] Can create test request
- [ ] Can approve test request
- [ ] Email notifications received
- [ ] No errors in logs/error.log
- [ ] All security features working

---

## Next Steps After Deployment

1. **Create First Admin Account** (if not created)
2. **Add Vehicles and Drivers** (for testing)
3. **Create Departments and Users** (for production)
4. **Train Your Team** on using the system
5. **Set Up Monitoring** (logs, backups, uptime)
6. **Test Complete Workflow** (request → approve → complete)

---

## Contact Support

If you encounter issues:

1. **Check Documentation:**
   - `deployment/docs/QUICK_START.md`
   - `deployment/docs/HOSTINGER_DEPLOYMENT.md`
   - `deployment/docs/DEPLOYMENT_CHECKLIST.md`

2. **Check Error Logs:**
   - `/var/www/html/LOKA/logs/error.log`
   - Hostinger Control Panel > Logs

3. **Contact Hostinger:**
   - Live Chat: Available in control panel
   - Support Ticket: https://support.hostinger.com

---

**Deployment Guide Version:** 1.0.0
**Last Updated:** January 24, 2026
**For:** Hostinger VPS Deployment

---

**⚠️ REMINDER:** After successful deployment, SECURELY DELETE `DEPLOYMENT_CREDENTIALS.txt`!

