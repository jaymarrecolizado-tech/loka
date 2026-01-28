# LOKA Fleet Management - Deployment Package

## Overview

This deployment package contains all necessary files for deploying LOKA Fleet Management System to Hostinger VPS or Shared Hosting.

---

## Package Contents

```
deployment/
├── README.md                         # This file
├── QUICK_START.md                    # 5-minute quick deployment guide
├── .env.example                     # Environment configuration template
├── .htaccess                        # Apache configuration
├── index.php                        # Application entry point
│
├── assets/                          # Static assets
│   ├── css/                         # Stylesheets
│   ├── js/                          # JavaScript files
│   └── images/                      # Images
│
├── classes/                         # PHP classes
│   ├── Auth.php
│   ├── Database.php
│   ├── EmailQueue.php
│   ├── Mailer.php
│   └── Security.php
│
├── config/                          # Configuration files
│   ├── constants.php
│   ├── database.php
│   ├── mail.php
│   ├── security.php
│   └── session.php
│
├── cron/                            # Cron job scripts
│   └── process_queue.php             # Email queue processor
│
├── includes/                        # Helper functions
│   ├── functions.php
│   ├── header.php
│   └── footer.php
│
├── migrations/                      # Database migrations (7 files)
│   ├── 000_migration_tracker.sql
│   ├── 001_security_tables.sql
│   ├── 002_email_queue.sql
│   ├── 003_workflow_selection.sql
│   ├── 004_notification_enhancements.sql
│   ├── 005_performance_indexes.sql
│   └── 006_critical_indexes.sql
│
├── pages/                           # Application pages (47 files)
│   ├── auth/
│   ├── requests/
│   ├── approvals/
│   ├── dashboard/
│   ├── notifications/
│   ├── vehicles/
│   ├── drivers/
│   ├── users/
│   ├── departments/
│   └── ...
│
├── scripts/                         # Deployment scripts
│   ├── deploy_hostinger.sh           # Linux deployment script
│   ├── upload_hostinger.bat          # Windows upload helper
│   └── migrate_database.php          # Database migration runner
│
├── docs/                            # Documentation
│   ├── HOSTINGER_DEPLOYMENT.md       # Full deployment guide
│   ├── DEPLOYMENT_CHECKLIST.md      # Comprehensive checklist
│   └── QUICK_START.md              # Quick start guide
│
└── logs/                            # Log files directory (empty)
```

---

## Quick Deployment (5 Minutes)

1. **Read the Quick Start Guide**
   ```
   Open: deployment/docs/QUICK_START.md
   ```

2. **Upload Files to Hostinger**
   - Use File Manager in Hostinger control panel
   - Upload all files to `public_html/LOKA/`

3. **Configure .env**
   ```bash
   cp .env.example .env
   # Edit .env with your database and SMTP credentials
   ```

4. **Run Migrations**
   ```bash
   php scripts/migrate_database.php
   ```

5. **Set Up Cron Job**
   - Add in Hostinger control panel: Cron Jobs
   - Every 2 minutes
   - Command: `/usr/bin/php /path/to/cron/process_queue.php`

6. **Access Application**
   ```
   https://yourdomain.com/LOKA
   ```

---

## Detailed Documentation

| Document | Description | For Who |
|----------|-------------|---------|
| [QUICK_START.md](docs/QUICK_START.md) | 5-minute deployment guide | Everyone |
| [HOSTINGER_DEPLOYMENT.md](docs/HOSTINGER_DEPLOYMENT.md) | Full deployment documentation | DevOps/Admin |
| [DEPLOYMENT_CHECKLIST.md](docs/DEPLOYMENT_CHECKLIST.md) | Pre/post-deployment checklist | Everyone |

---

## Deployment Scripts

### Linux/VPS: deploy_hostinger.sh
Automated deployment script for Hostinger VPS:
```bash
chmod +x scripts/deploy_hostinger.sh
./scripts/deploy_hostinger.sh
```

**Features:**
- Directory and permission setup
- Database creation and migration
- Cron job configuration
- SSL verification
- System health check

### Windows: upload_hostinger.bat
Upload helper for Windows users with FTP:
```
Right-click: scripts/upload_hostinger.bat
```

**Features:**
- Interactive FTP credentials input
- Automated file upload
- Progress indication

### Database Migration: migrate_database.php
Run database migrations:
```bash
php scripts/migrate_database.php
```

**Features:**
- Automatic migration tracking
- Rollback on failure
- Detailed logging

---

## Requirements

### Hostinger
- VPS or Shared Hosting account
- PHP 8.0 or higher
- MySQL/MariaDB
- Domain name
- SSL certificate (free on Hostinger)

### Local
- FTP client (File Manager, WinSCP, FileZilla)
- Text editor (for .env configuration)
- Browser (for testing)

### External Services
- Gmail account (for email notifications)
- Gmail App Password (NOT regular password)

---

## Security Notes

### Pre-Deployment
- [ ] Review `.env.example` before copying
- [ ] Ensure `.env` file permissions are 600
- [ ] Never commit `.env` to version control
- [ ] Use strong passwords for database
- [ ] Use unique Gmail App Password

### Post-Deployment
- [ ] Verify SSL certificate is active
- [ ] Test all security features
- [ ] Set up automated backups
- [ ] Monitor logs regularly
- [ ] Review audit logs weekly

---

## File Permissions

### Required Permissions:
```
Directories: 755 (rwxr-xr-x)
PHP Files:   644 (rw-r--r--)
.env:        600 (rw-------)
logs/:        755 (rwxr-xr-x)
```

### Apply Permissions:
```bash
find . -type d -exec chmod 755 {} \;
find . -type f -name "*.php" -exec chmod 644 {} \;
chmod 600 .env
chmod 755 logs/
```

---

## Database Migrations

The deployment package includes 7 migrations:

1. **000_migration_tracker.sql** - Migration tracking table
2. **001_security_tables.sql** - Security and audit tables
3. **002_email_queue.sql** - Email queue system
4. **003_workflow_selection.sql** - Workflow selection features
5. **004_notification_enhancements.sql** - Archive and soft delete
6. **005_performance_indexes.sql** - Performance indexes
7. **006_critical_indexes.sql** - Critical query indexes

All migrations are automatically tracked and only run once.

---

## Cron Jobs

### Required Cron Job:
```bash
*/2 * * * * /usr/bin/php /path/to/LOKA/cron/process_queue.php
```

**Purpose:** Process email queue every 2 minutes

**Setup:** Hostinger Control Panel > Advanced > Cron Jobs

---

## Support & Troubleshooting

### Common Issues:

| Issue | Solution |
|-------|----------|
| Database connection failed | Check `.env` DB_HOST, DB_NAME, DB_USER, DB_PASS |
| SMTP connection failed | Verify Gmail App Password (not regular password) |
| Cron job not running | Check PHP path and file permissions |
| HTTPS not working | Install SSL certificate, verify SITE_URL uses https:// |
| 403 Forbidden | Check file permissions (755 for dirs, 644 for files) |

### Logs Location:
- Error logs: `logs/error.log`
- Email queue: Admin Dashboard > Settings > Email Queue
- Security logs: Database table `security_logs`
- Audit logs: Database table `audit_logs`

### Documentation:
- [Full Deployment Guide](docs/HOSTINGER_DEPLOYMENT.md)
- [Deployment Checklist](docs/DEPLOYMENT_CHECKLIST.md)
- [Quick Start](docs/QUICK_START.md)

---

## System Requirements

### Minimum:
- PHP: 8.0+
- MySQL: 5.7+ / MariaDB 10.2+
- RAM: 512MB
- Disk: 1GB

### Recommended:
- PHP: 8.1+
- MySQL: 8.0+ / MariaDB 10.6+
- RAM: 1GB+
- Disk: 5GB+

---

## What's NOT Included

- Hostinger hosting account
- Domain name registration
- Gmail account
- SSL certificate (free on Hostinger, but requires setup)
- Database hosting (included with Hostinger)

---

## Version Information

- **Application Version:** 1.0.0
- **PHP Version Required:** 8.0+
- **MySQL Version Required:** 5.7+
- **Target Platform:** Hostinger VPS / Shared Hosting

**Last Updated:** January 24, 2026

---

## License & Credits

LOKA Fleet Management System
Developed for enterprise fleet management needs

All critical security fixes applied as of 2026-01-24:
- ✅ Database credential validation
- ✅ HTTPS enforcement
- ✅ Race condition fixes
- ✅ Advisory locks
- ✅ Atomic transactions

---

## Deployment Contact Information

**Before deployment:**
1. Read all documentation in `docs/` folder
2. Complete deployment checklist
3. Prepare all credentials

**During deployment:**
1. Follow Quick Start guide
2. Refer to full documentation if needed
3. Check error logs if issues occur

**After deployment:**
1. Verify all functionality
2. Complete post-deployment checklist
3. Set up monitoring and backups
4. Train users

---

**For detailed deployment instructions, see:**
- [QUICK_START.md](docs/QUICK_START.md) - Get started in 5 minutes
- [HOSTINGER_DEPLOYMENT.md](docs/HOSTINGER_DEPLOYMENT.md) - Complete guide
- [DEPLOYMENT_CHECKLIST.md](docs/DEPLOYMENT_CHECKLIST.md) - Checklist

---

**Happy Deploying! 🚀**
