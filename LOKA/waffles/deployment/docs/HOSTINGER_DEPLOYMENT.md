# LOKA Fleet Management - Hostinger VPS Deployment Guide

## Table of Contents
1. [Prerequisites](#prerequisites)
2. [Getting Started](#getting-started)
3. [Step-by-Step Deployment](#step-by-step-deployment)
4. [Configuration](#configuration)
5. [Cron Job Setup](#cron-job-setup)
6. [SSL Certificate](#ssl-certificate)
7. [Testing](#testing)
8. [Troubleshooting](#troubleshooting)

---

## Prerequisites

### Required:
- Hostinger VPS or Shared Hosting account
- PHP 8.0 or higher
- MySQL/MariaDB database
- Domain name with DNS configured
- File manager (cPanel) or FTP/SFTP access
- Gmail account (for email notifications)

### Recommended:
- SSH access (for VPS)
- SSL certificate (free on Hostinger)
- 512MB RAM minimum
- 1GB disk space minimum

---

## Getting Started

### 1. Download Deployment Package

The deployment package contains all necessary files for production:
```
deployment/
├── .env.example              # Environment configuration template
├── .htaccess               # Apache configuration
├── index.php               # Application entry point
├── assets/                 # CSS, JS, images
├── classes/                # PHP classes
├── config/                 # Configuration files
├── cron/                   # Cron job scripts
├── includes/               # Helper functions
├── migrations/             # Database migrations
├── pages/                  # Application pages
├── scripts/                # Deployment scripts
├── logs/                   # Log files directory
└── docs/                   # Documentation
```

### 2. Extract Files

Extract the deployment package to your local computer:
```bash
# On Windows:
Right-click deployment.zip -> Extract All

# On Linux/Mac:
unzip deployment.zip
cd deployment
```

---

## Step-by-Step Deployment

### Step 1: Upload Files to Hostinger

**Option A: Using File Manager (cPanel)**
1. Login to Hostinger control panel
2. Navigate to **File Manager**
3. Go to `public_html/` or your desired subdirectory
4. Click **Upload**
5. Select all files from the deployment folder
6. Wait for upload to complete

**Option B: Using FTP/SFTP**
```
Host: ftp.yourdomain.com (or SFTP hostname from Hostinger)
Username: your_hosting_username
Password: your_hosting_password
Port: 21 (FTP) or 22 (SFTP)

Upload all files to: /public_html/LOKA/
```

**Option C: Using SSH (VPS only)**
```bash
# SSH into your VPS
ssh user@your-vps-ip

# Navigate to web directory
cd /var/www/html/LOKA

# Upload files (from your local machine)
scp -r deployment/* user@your-vps-ip:/var/www/html/LOKA/
```

### Step 2: Set File Permissions

**Using File Manager:**
1. Right-click `logs/` directory → **Permissions**
2. Set to `755` (rwxr-xr-x)
3. Right-click `.env` file → **Permissions**
4. Set to `600` (rw-------)

**Using SSH:**
```bash
cd /var/www/html/LOKA
chmod 755 logs
chmod 600 .env
find . -type f -name "*.php" -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
```

### Step 3: Create .env File

1. Copy `.env.example` to `.env`:
```bash
cp .env.example .env
```

2. Edit `.env` with your production values (see [Configuration](#configuration) below)

### Step 4: Run Deployment Script (Linux/VPS only)

```bash
# Make script executable
chmod +x scripts/deploy_hostinger.sh

# Run deployment script
./scripts/deploy_hostinger.sh
```

The script will:
- Set up directories and permissions
- Create database if needed
- Run all migrations
- Set up cron job
- Verify installation

---

## Configuration

### Database Configuration

Get database credentials from Hostinger control panel:
1. Login to Hostinger
2. Go to **Databases** > **MySQL Databases**
3. Create a new database or use existing:
   - Database name: `u123456789_fleet_management`
   - Username: `u123456789_admin`
   - Password: `your_secure_password`
   - Host: `localhost` (usually)

Update `.env`:
```bash
DB_HOST=localhost
DB_NAME=u123456789_fleet_management
DB_USER=u123456789_admin
DB_PASSWORD=your_secure_database_password
```

### Application URLs

Update `.env`:
```bash
# If LOKA is in subdirectory:
APP_URL=/LOKA
SITE_URL=https://yourdomain.com/LOKA

# If LOKA is in root:
APP_URL=
SITE_URL=https://yourdomain.com
```

**IMPORTANT:** `SITE_URL` MUST use `https://` (not http://)

### Email Configuration (Gmail)

1. Enable 2-Step Verification on your Google account
2. Generate App Password:
   - Go to: https://myaccount.google.com/apppasswords
   - Select: Mail
   - Select: Other (Custom name)
   - Click: Generate
   - Copy the 16-character password

3. Update `.env`:
```bash
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USER=your_email@gmail.com
SMTP_PASSWORD=abcd_efgh_ijkl_mnop  # Use the 16-char App Password
SMTP_FROM_NAME=LOKA Fleet Management
SMTP_FROM_EMAIL=your_email@gmail.com
```

### Security Settings (Optional)

Override default security settings in `.env`:
```bash
# More secure session regeneration (15 min instead of 30)
SESSION_REGENERATE_INTERVAL=900

# Enable CSRF token rotation (more secure, may break back button)
CSRF_ROTATE_ON_USE=true

# Require special characters in passwords
PASSWORD_REQUIRE_SPECIAL=true
```

---

## Cron Job Setup

### Hostinger cPanel Cron Jobs

1. Login to Hostinger control panel
2. Go to **Advanced** > **Cron Jobs**
3. Add new cron job:
   - **Minute**: `*/2`
   - **Hour**: `*`
   - **Day**: `*`
   - **Month**: `*`
   - **Weekday**: `*`
   - **Command**: `/usr/bin/php /home/your_username/public_html/LOKA/cron/process_queue.php`

### Using SSH (VPS)

```bash
# Edit crontab
crontab -e

# Add this line at the end:
*/2 * * * * /usr/bin/php /var/www/html/LOKA/cron/process_queue.php >> /var/www/html/LOKA/logs/cron.log 2>&1

# Save and exit
```

### Verify Cron Job

After 2 minutes, check if cron job is running:
```bash
# Check log file
tail -f logs/cron.log

# Check email queue
# Access: https://yourdomain.com/LOKA/?page=settings&action=email-queue
```

---

## SSL Certificate

### Free SSL on Hostinger

1. Login to Hostinger control panel
2. Go to **SSL/TLS**
3. Find your domain
4. Click **Set up**
5. Choose **Let's Encrypt** (free)
6. Click **Install**

### Verify SSL

Access your application:
```
https://yourdomain.com/LOKA
```

You should see the lock icon in the browser address bar.

---

## Testing

### 1. Test Database Connection

```bash
php -r "
    require 'config/database.php';
    try {
        \$pdo = new PDO('mysql:host='.DB_HOST.';charset=utf8mb4', DB_USER, DB_PASS);
        echo 'Database connection: OK\n';
    } catch (PDOException \$e) {
        echo 'Database connection: FAILED - ' . \$e->getMessage() . '\n';
    }
"
```

### 2. Test Application Access

Open in browser:
```
https://yourdomain.com/LOKA/?page=login
```

### 3. Create First Admin Account

1. Register a new account
2. Access database to set admin role:
```sql
UPDATE users SET role = 'admin' WHERE email = 'your_email@gmail.com';
```

### 4. Test Email Notifications

1. Create a test request
2. Wait 2 minutes for cron job to run
3. Check your email inbox for notification

### 5. Test Security Features

```bash
# Test brute force protection
# Try 6 failed logins → Should see lockout message

# Test CSRF protection
# Submit form without CSRF token → Should get 403 error

# Test XSS protection
# Input <script>alert(1)</script> → Should be escaped
```

---

## Troubleshooting

### Issue: "Database connection failed"

**Solution:**
1. Verify database credentials in `.env`
2. Check if database exists in Hostinger control panel
3. Verify database user has permissions
4. Check if database host is correct (usually `localhost`)

### Issue: "SMTP connection failed"

**Solution:**
1. Verify Gmail App Password (not regular password)
2. Check if 2-Step Verification is enabled
3. Verify SMTP settings in `.env`
4. Check Hostinger firewall settings

### Issue: "Cron job not running"

**Solution:**
1. Verify cron job command path: `which php`
2. Check file permissions: `cron/process_queue.php` should be `644`
3. Check cron log file: `tail -f logs/cron.log`
4. Verify cron job frequency in Hostinger control panel

### Issue: "403 Forbidden"

**Solution:**
1. Check `.htaccess` file exists in root
2. Verify file permissions: `644` for files, `755` for directories
3. Check Apache error logs in Hostinger control panel

### Issue: "Emails not sending"

**Solution:**
1. Check email queue in Admin Dashboard
2. Verify cron job is running
3. Check SMTP settings in `.env`
4. Verify Gmail App Password is correct
5. Check logs/error.log for error messages

### Issue: "HTTPS not working"

**Solution:**
1. Install SSL certificate in Hostinger control panel
2. Verify `SITE_URL` uses `https://` in `.env`
3. Check if SSL is enabled for your domain
4. Clear browser cache and cookies

### Issue: "Permission denied"

**Solution:**
```bash
chmod 755 logs/
chmod 600 .env
find . -type f -name "*.php" -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
```

---

## Post-Deployment Checklist

- [ ] Files uploaded to Hostinger
- [ ] File permissions set correctly
- [ ] `.env` file created and configured
- [ ] Database created and migrations run
- [ ] SSL certificate installed
- [ ] Cron job configured
- [ ] Application accessible via HTTPS
- [ ] Admin account created
- [ ] Email notifications working
- [ ] Test user can login and create request
- [ ] Test approval workflow
- [ ] Monitoring logs regularly

---

## Support & Maintenance

### Monitoring

- **Error logs:** `logs/error.log`
- **Email queue:** Admin Dashboard > Settings > Email Queue
- **Security logs:** Database table `security_logs`
- **Audit logs:** Database table `audit_logs`

### Backups

Set up automated backups in Hostinger control panel:
- Database backup: Daily
- File backup: Weekly

### Updates

1. Backup current installation
2. Upload new files
3. Run any new migrations
4. Test thoroughly
5. Monitor for 24 hours

---

## Additional Resources

- Hostinger Knowledge Base: https://support.hostinger.com
- PHP Documentation: https://www.php.net/docs.php
- MySQL Documentation: https://dev.mysql.com/doc/
- Gmail App Passwords: https://support.google.com/accounts/answer/185833

---

## Contact

For issues or questions:
1. Check this documentation
2. Review error logs
3. Check Hostinger knowledge base
4. Contact Hostinger support

---

**Last Updated:** January 24, 2026
**Version:** 1.0.0
**Target Platform:** Hostinger VPS / Shared Hosting
