# 🚀 LOKA Fleet Management - Quick Start Deployment Guide

**Your deployment package is ready!**

## 📍 Package Location

```
C:\wamp64\www\fleetManagement\LOKA\deployment\upload_package\
```

**Files Ready to Upload:** 82 files

---

## ⚡ 5-MINUTE DEPLOYMENT

### STEP 1: Upload to CloudPanel (3 minutes)

**Option A: CloudPanel File Manager (EASIEST)**

1. Open CloudPanel: https://72.62.249.117:8443
2. Login with your CloudPanel admin credentials
3. Navigate to: `Sites > lokafleet.dictr2.online > File Manager`
4. Go to: `htdocs/`
5. Create new folder: `loka`
6. Upload ALL files from: `C:\wamp64\www\fleetManagement\LOKA\deployment\upload_package\`
7. Upload entire folder or drag-and-drop all files into `htdocs/loka/`

**Option B: Run Deployment Script**

1. Open Command Prompt
2. Navigate to: `C:\wamp64\www\fleetManagement\LOKA\deployment\`
3. Run: `DEPLOY_CLOUDPANEL.bat`
4. Follow on-screen instructions

---

### STEP 2: Configure Nginx in CloudPanel (1 minute)

1. In CloudPanel, go to: `Sites > lokafleet.dictr2.online`
2. Click: `Nginx Directives`
3. Copy and paste the content from: `nginx-cloudpanel.conf` (in upload_package)
4. Click: `Save`
5. Nginx will reload automatically

---

### STEP 3: Set File Permissions via SSH (2 minutes)

1. Open SSH client (PuTTY or Windows Terminal):
   ```
   ssh loka-ssh@72.62.249.117
   ```
   Password: `WGKkep38yxpZ53Dl9ytn`

2. Run these commands:
   ```bash
   cd /var/www/lokafleet.dictr2.online/htdocs/loka

   sudo chown -R www-data:www-data .

   find . -type d -exec chmod 755 {} \;
   find . -type f -exec chmod 644 {} \;
   chmod 600 .env
   chmod 755 logs/
   ```

---

### STEP 4: Run Database Migrations (2 minutes)

**Via CloudPanel phpMyAdmin (EASIEST):**

1. CloudPanel: `Databases > phpMyAdmin`
2. Select database: `dbloka`
3. Click: `Import`
4. Upload these files in ORDER from `upload_package\sql\migrations\`:

   ```
   000_migration_tracker.sql
   001_security_tables.sql
   002_email_queue.sql
   003_workflow_selection.sql
   004_notification_enhancements.sql
   005_performance_indexes.sql
   006_critical_indexes.sql
   ```

5. Click: `Go` for each file

---

### STEP 5: Setup Cron Job (1 minute)

1. CloudPanel: `Cronjobs > Add New`
2. Command:
   ```
   /usr/bin/php /var/www/lokafleet.dictr2.online/htdocs/loka/cron/process_queue.php
   ```
3. Schedule: `*/2 * * * *` (every 2 minutes)
4. Click: `Save`

---

### STEP 6: Verify SSL (Automatic)

CloudPanel automatically manages SSL. Verify:

1. CloudPanel: `Sites > lokafleet.dictr2.online > SSL`
2. Should show: ✅ SSL Certificate Active

---

## ✅ FINAL VERIFICATION

Access your application:

```
Application: https://lokafleet.dictr2.online/loka
Login:       https://lokafleet.dictr2.online/loka/?page=login
```

**Test Checklist:**
- [ ] Page loads
- [ ] No database errors
- [ ] Login works (may need to create initial admin)
- [ ] Email notification test (create a request)

---

## 🔑 Default Admin Access

If no admin user exists, the first user you register will become admin.

Create admin user:
1. Access: https://lokafleet.dictr2.online/loka/?page=register
2. Register with admin email
3. First registered user = Administrator

---

## 📞 Troubleshooting

**Issue:** 404 Not Found
**Fix:** Check Nginx configuration in CloudPanel

**Issue:** Database connection error
**Fix:** Verify .env credentials match phpMyAdmin

**Issue:** Permission denied
**Fix:** Run file permission commands from STEP 3

**Issue:** Emails not sending
**Fix:** Test cron manually: `php cron/process_queue.php`

**Issue:** HTTPS redirect loop
**Fix:** Check .env has `https://` in SITE_URL

---

## 📊 Deployment Summary

| Item | Value |
|------|-------|
| Domain | lokafleet.dictr2.online |
| IP | 72.62.249.117 |
| URL | https://lokafleet.dictr2.online/loka |
| Database | dbloka |
| Email | jelite.demo@gmail.com |
| Files Uploaded | 82 files |
| Cron Job | Every 2 minutes |

---

## 📚 Detailed Documentation

For full deployment instructions, see: `DEPLOYMENT_CLOUDPANEL.md` in your upload package.

---

## 🎉 YOU'RE LIVE!

Deployment complete! Access your LOKA Fleet Management System at:

**https://lokafleet.dictr2.online/loka**

---

**Questions?** Check the deployment logs or refer to the detailed documentation.

---

Commander Valkyrie Chen
Deployment Architect
January 24, 2026

🚀 **Let's ship it!**
