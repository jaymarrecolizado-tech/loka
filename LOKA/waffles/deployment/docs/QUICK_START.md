# LOKA Fleet Management - Quick Start Guide

## 5-Minute Deployment Summary

This guide gets you up and running on Hostinger VPS as quickly as possible.

---

## What You'll Need

✅ Hostinger hosting account (VPS or Shared)
✅ Domain name (configured and pointing to Hostinger)
✅ Gmail account (for email notifications)
✅ 15 minutes of your time

---

## Quick Steps

### 1. Create Database (2 minutes)

1. Login to [Hostinger Control Panel](https://hpanel.hostinger.com)
2. Navigate to **Databases** > **MySQL Databases**
3. Click **Create Database**
4. Fill in:
   - Database name: `fleet_management` (or any name)
   - Username: Create new user
   - Password: Generate strong password (copy it!)
5. Click **Create**
6. **Save these credentials** somewhere safe:
   ```
   Host: localhost
   Database: u123456789_fleet_management
   User: u123456789_admin
   Password: [Your password]
   ```

### 2. Upload Files (2 minutes)

**Option A: File Manager (Easiest)**
1. In Hostinger control panel, click **File Manager**
2. Go to `public_html/`
3. Create folder `LOKA/`
4. Click **Upload**
5. Select ALL files from `deployment/` folder on your computer
6. Wait for upload to complete

**Option B: Windows Upload Script**
1. Open `deployment/scripts/upload_hostinger.bat`
2. Enter your FTP credentials when prompted
3. Wait for upload to complete

### 3. Configure Application (3 minutes)

1. In File Manager, find `.env.example` in `LOKA/` folder
2. Rename it to `.env`
3. Right-click `.env` and click **Edit**
4. Fill in your values:

```bash
APP_ENV=production

DB_HOST=localhost
DB_NAME=u123456789_fleet_management
DB_USER=u123456789_admin
DB_PASSWORD=your_database_password_here

APP_URL=/LOKA
SITE_URL=https://yourdomain.com/LOKA

SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USER=your_email@gmail.com
SMTP_PASSWORD=your_16char_gmail_app_password
```

**IMPORTANT:**
- `SITE_URL` MUST start with `https://`
- `SMTP_PASSWORD` is NOT your Gmail password (see step 4)

### 4. Set Up Gmail App Password (3 minutes)

1. Go to [Google Account Settings](https://myaccount.google.com/security)
2. Enable **2-Step Verification** (if not enabled)
3. Click **App Passwords**
4. Select:
   - App: Mail
   - Device: Other (Custom name)
   - Name: LOKA Fleet Management
5. Click **Generate**
6. **Copy the 16-character password** (it looks like `abcd efgh ijkl mnop`)
7. Paste this into `.env` file as `SMTP_PASSWORD`

### 5. Run Database Migrations (1 minute)

**Option A: Using Hostinger File Manager**
1. In File Manager, go to `LOKA/scripts/`
2. Right-click `migrate_database.php`
3. Click **Run** (or access in browser)
4. Wait for migrations to complete

**Option B: Using SSH (VPS only)**
```bash
cd public_html/LOKA
php scripts/migrate_database.php
```

### 6. Set Up Cron Job (2 minutes)

1. In Hostinger control panel, go to **Advanced** > **Cron Jobs**
2. Click **Add New Cron Job**
3. Set:
   - **Minute:** `*/2`
   - **Hour:** `*`
   - **Day:** `*`
   - **Month:** `*`
   - **Weekday:** `*`
   - **Command:** `/usr/bin/php /home/your_username/public_html/LOKA/cron/process_queue.php`
4. Click **Save**

### 7. Install SSL Certificate (Free) (2 minutes)

1. In Hostinger control panel, go to **SSL/TLS**
2. Find your domain
3. Click **Set up**
4. Choose **Let's Encrypt** (Free)
5. Click **Install**
6. Wait for installation (usually 1-2 minutes)

---

## First Login

1. Access your application: `https://yourdomain.com/LOKA`
2. Click **Register**
3. Create your first account (this will be your admin account)
4. Access database via Hostinger control panel:
5. Run this SQL to make your user an admin:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'your_email@gmail.com';
   ```
6. Logout and login again

---

## Test It Works

✅ **Create a Test Request**
1. Login as requester
2. Click **New Request**
3. Fill in details
4. Click **Submit**

✅ **Approve the Request**
1. Login as approver (same user, but approve)
2. Go to **Approvals**
3. Click the request
4. Click **Approve**

✅ **Check Email**
1. Wait 2 minutes (for cron job to run)
2. Check your email for notification

---

## Troubleshooting

### "Database connection failed"
- Check `.env` credentials match Hostinger control panel
- Verify database exists in Hostinger

### "SMTP connection failed"
- Make sure you're using Gmail **App Password** (not regular password)
- Verify 2-Step Verification is enabled
- Check SMTP settings in `.env`

### "Cron job not running"
- Verify PHP path: `/usr/bin/php`
- Check file path: `/home/your_username/public_html/LOKA/cron/process_queue.php`
- Your Hostinger username is usually at the start of database name

### "HTTPS not working"
- Wait for SSL certificate to propagate (up to 24 hours)
- Verify `SITE_URL` uses `https://`
- Clear browser cache

---

## Need Help?

1. **Read the full guide:** `deployment/docs/HOSTINGER_DEPLOYMENT.md`
2. **Check the checklist:** `deployment/docs/DEPLOYMENT_CHECKLIST.md`
3. **Review error logs:** `logs/error.log`
4. **Contact Hostinger:** https://support.hostinger.com

---

## What's Next?

- [ ] Create your first real vehicle and driver
- [ ] Set up departments and users
- [ ] Create test requests to verify workflow
- [ ] Train your team on the system
- [ ] Set up automated backups
- [ ] Monitor the system for the first week

---

**Estimated Time:** 15-20 minutes total
**Difficulty:** Beginner to Intermediate
**Support:** Full documentation available in `deployment/docs/`

**Last Updated:** January 24, 2026
