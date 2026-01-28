# Database Clearance Tools - LOKA Fleet Management

**Author:** Commander Valkyrie Chen
**Date:** January 28, 2026
**Purpose:** Clear requests and notifications from LOKA Fleet Management database

---

## ⚠️ CRITICAL WARNING

These tools will **PERMANENTLY DELETE** data from your database. This operation cannot be undone.

**Always create a database backup before proceeding!**

---

## 📋 Overview

This package provides three methods to clear requests and notifications from the LOKA Fleet Management database:

1. **SQL Script** - Direct database execution
2. **PHP CLI Script** - Command-line interface with safety checks
3. **PHP Web Interface** - Browser-based interface with multi-step confirmation

---

## 🗂️ Tables Affected

The clearance operation will affect the following tables:

### Primary Tables (Direct Deletion)
- ✅ `notifications` - All notification records
- ✅ `requests` - All request records

### Auto-Cascaded Tables (ON DELETE CASCADE)
- ✅ `approval_workflow` - Automatically deleted when requests are deleted
- ✅ `approvals` - Automatically deleted when requests are deleted
- ✅ `request_passengers` - Automatically deleted when requests are deleted

### Manual Deletion
- ✅ `email_queue` - Only emails related to requests (request_id IS NOT NULL)

### Optional Tables (Uncomment if needed)
- ⚠️ `audit_logs` - Request-related audit entries (optional)

---

## 🚀 Usage Options

### Option 1: SQL Script (Direct Database Execution)

**File:** `sql/clear_requests_and_notifications.sql`

```bash
# Execute directly via MySQL CLI
mysql -u username -p database_name < sql/clear_requests_and_notifications.sql

# Or import via phpMyAdmin
# 1. Open phpMyAdmin
# 2. Select fleet_management database
# 3. Click "Import" tab
# 4. Choose sql/clear_requests_and_notifications.sql
# 5. Click "Go"
```

**Features:**
- Shows row counts before and after clearance
- Uses DELETE with proper transaction handling
- Resets auto-increment counters
- Detailed comments explaining each step

**Best for:** Database administrators who prefer direct SQL execution

---

### Option 2: PHP CLI Script (Command-Line Interface)

**File:** `scripts/clear_requests_and_notifications.php`

```bash
# Navigate to scripts directory
cd C:/wamp64/www/fleetManagement/LOKA/scripts

# Execute script
php clear_requests_and_notifications.php
```

**Features:**
- 🎨 Color-coded console output
- ⚠️ Multiple confirmation prompts
- 🔒 Production environment check (blocked in production)
- 💾 Backup recommendation and verification
- 📊 Before/after row count verification
- ✅ Foreign key handling (disable/enable)
- 🛡️ Error handling with recovery

**Safety Checks:**
1. Production environment detection (blocked if APP_ENV=production)
2. Backup confirmation (must confirm backup was created)
3. Final confirmation (must type "yes" to proceed)

**Best for:** System administrators who prefer command-line tools

---

### Option 3: PHP Web Interface (Browser-Based)

**File:** `pages/admin/clear_database.php`

```bash
# Access via web browser
http://localhost/fleetManagement/LOKA/pages/admin/clear_database.php
```

**Features:**
- 🎨 Modern Bootstrap 5 UI
- 📊 Visual data overview (current row counts)
- ⚠️ Multi-step confirmation process
- 🔒 Admin access check (only admins can access)
- 🚫 Production environment protection
- 📱 Responsive design (mobile-friendly)
- ✅ Success confirmation screen

**Security:**
- Admin-only access (checks $_SESSION['role'])
- Production environment blocked (APP_ENV=production check)
- Multiple confirmation steps
- CSRF protection (recommended to add)

**Best for:** Non-technical users who prefer web interface

---

## 🔒 Security & Safety Features

### Production Environment Protection
All tools check `APP_ENV` in `config/security.php`:

```php
// In config/security.php
define('APP_ENV', 'development'); // or 'production'
```

If `APP_ENV === 'production'`, the operation is **blocked**.

### Backup Recommendation
Before clearing, create a database backup:

```bash
# Using mysqldump
mysqldump -u username -p fleet_management > backup_$(date +%Y%m%d_%H%M%S).sql

# Using CloudPanel CLI (if deployed on Hostinger)
clpctl db:export --databaseName=fleet_management --file=backup.sql.gz
```

### Confirmation Steps
- **CLI Script:** 3 confirmation prompts
- **Web Interface:** 2-step confirmation process
- **SQL Script:** No confirmation (manual review required)

---

## 📊 Data Clearance Flow

```
BEFORE CLEARANCE:
├─ notifications (173 rows)
├─ requests (28 rows)
├─ approval_workflow (7 rows)
├─ approvals (6 rows)
├─ request_passengers (8 rows)
└─ email_queue (50 rows)

EXECUTE CLEARANCE:
├─ DELETE FROM notifications
├─ DELETE FROM requests (cascades to workflow, approvals, passengers)
└─ DELETE FROM email_queue WHERE request_id IS NOT NULL

AFTER CLEARANCE:
├─ notifications (0 rows) ✅
├─ requests (0 rows) ✅
├─ approval_workflow (0 rows) ✅ (auto-cascaded)
├─ approvals (0 rows) ✅ (auto-cascaded)
├─ request_passengers (0 rows) ✅ (auto-cascaded)
└─ email_queue (0 rows) ✅ (if no pending emails)
```

---

## 🛠️ Manual SQL Commands

If you need to execute manually in a database client:

```sql
-- Step 1: Disable foreign key checks
SET FOREIGN_KEY_CHECKS = 0;

-- Step 2: Clear notifications
DELETE FROM notifications;
ALTER TABLE notifications AUTO_INCREMENT = 1;

-- Step 3: Clear requests (cascades to related tables)
DELETE FROM requests;
ALTER TABLE requests AUTO_INCREMENT = 1;

-- Step 4: Clear email queue (request-related only)
DELETE FROM email_queue WHERE request_id IS NOT NULL;

-- Step 5: Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Verification
SELECT
    'notifications' AS table_name, COUNT(*) AS row_count FROM notifications
UNION ALL
SELECT 'requests', COUNT(*) FROM requests
UNION ALL
SELECT 'approval_workflow', COUNT(*) FROM approval_workflow
UNION ALL
SELECT 'approvals', COUNT(*) FROM approvals;
```

---

## 🔄 Recovery (If Needed)

If you accidentally cleared data and have a backup:

```bash
# Restore from SQL backup
mysql -u username -p fleet_management < backup_YYYYMMDD_HHMMSS.sql

# Or restore from CloudPanel backup (if on Hostinger)
clpctl db:import --databaseName=fleet_management --file=backup.sql.gz
```

---

## 📝 Troubleshooting

### Error: "Operation blocked in production mode"
**Cause:** `APP_ENV` is set to 'production' in `config/security.php`

**Solution:**
1. Temporarily change to `APP_ENV = 'development'`
2. Execute clearance
3. Change back to `APP_ENV = 'production'`

### Error: "Foreign key constraint fails"
**Cause:** Trying to delete from child tables before parent

**Solution:** Use the provided scripts that handle foreign key order correctly.

### Error: "Access Denied" (Web Interface)
**Cause:** Not logged in as admin

**Solution:** Log in with an admin account before accessing `pages/admin/clear_database.php`

---

## 🎯 Best Practices

1. **Always backup first** - Create database backup before clearing
2. **Test in development** - Test in dev/staging before production
3. **Use safety checks** - Prefer tools with confirmation prompts
4. **Document the operation** - Note when and why data was cleared
5. **Verify after clearance** - Confirm tables are empty and system works

---

## 📞 Support

For issues or questions:
- **Documentation:** See `AGENTS.md` for LOKA system documentation
- **Database Schema:** Check `waffles/deployment/fleet_management_clean.sql`
- **Migrations:** See `migrations/` folder for table structure history

---

## ⚡ Quick Reference

| Method | Tool | Skill Level | Speed | Safety |
|--------|------|-------------|--------|--------|
| Direct SQL | MySQL CLI/phpMyAdmin | Advanced | ⚡⚡⚡ | ⚠️ (No confirmation) |
| CLI Script | PHP Terminal | Intermediate | ⚡⚡ | ✅✅ (3 confirmations) |
| Web Interface | Browser | Beginner | ⚡ | ✅✅ (2 confirmations) |

**Recommendation:** Use CLI script for best balance of speed and safety.

---

## 📜 Version History

- **v1.0** (2026-01-28): Initial release
  - SQL script creation
  - PHP CLI script with safety checks
  - PHP web interface with multi-step confirmation
  - Documentation

---

**Remember:** With great power comes great responsibility. Always backup before clearing. 🚀
