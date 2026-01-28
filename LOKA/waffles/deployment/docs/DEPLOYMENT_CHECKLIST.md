# LOKA Fleet Management - Deployment Checklist for Hostinger VPS

## Pre-Deployment Checklist

### Hostinger Account
- [ ] Hostinger VPS or Shared Hosting account active
- [ ] Domain name configured and pointing to Hostinger
- [ ] DNS propagation complete (24-48 hours after setup)
- [ ] SSL certificate ready (free on Hostinger)

### Database
- [ ] MySQL database created in Hostinger control panel
- [ ] Database user created with proper permissions
- [ ] Database credentials recorded (host, name, user, password)
- [ ] Database character set: utf8mb4 (recommended)

### Email Setup
- [ ] Gmail account configured for SMTP
- [ ] 2-Step Verification enabled on Gmail
- [ ] Gmail App Password generated (16 characters)
- [ ] SMTP credentials recorded

### Local Preparation
- [ ] deployment package extracted
- [ ] .env.example reviewed and understood
- [ ] Read HOSTINGER_DEPLOYMENT.md documentation
- [ ] Local development backed up

---

## Deployment Checklist

### Step 1: Upload Files
- [ ] All files uploaded to Hostinger (FTP/SFTP/File Manager)
- [ ] Files uploaded to correct directory (public_html/LOKA/)
- [ ] Upload verified (check file counts match)
- [ ] .htaccess file uploaded to root

### Step 2: File Permissions
- [ ] logs/ directory set to 755
- [ ] .env file set to 600
- [ ] PHP files set to 644
- [ ] Asset files set to 644
- [ ] All directories set to 755

### Step 3: Configuration
- [ ] .env.example copied to .env
- [ ] DB_HOST set correctly (usually localhost)
- [ ] DB_NAME set from Hostinger control panel
- [ ] DB_USER set from Hostinger control panel
- [ ] DB_PASSWORD set from Hostinger control panel
- [ ] APP_URL set (/LOKA or empty string)
- [ ] SITE_URL set with HTTPS (https://yourdomain.com/LOKA)
- [ ] SMTP_HOST set to smtp.gmail.com
- [ ] SMTP_PORT set to 587
- [ ] SMTP_ENCRYPTION set to tls
- [ ] SMTP_USER set to Gmail address
- [ ] SMTP_PASSWORD set to Gmail App Password (NOT regular password)

### Step 4: Database Setup
- [ ] Database connection tested
- [ ] Database migrations run successfully
- [ ] Migration table created
- [ ] All 7 migrations executed
- [ ] Database tables verified (21 tables total)

### Step 5: SSL Certificate
- [ ] SSL certificate installed via Hostinger control panel
- [ ] HTTPS verified in browser (padlock icon)
- [ ] Mixed content warnings checked (none should appear)
- [ ] SITE_URL uses https://

### Step 6: Cron Job Setup
- [ ] Cron job created in Hostinger control panel
- [ ] Frequency set to every 2 minutes
- [ ] Command: /usr/bin/php /path/to/LOKA/cron/process_queue.php
- [ ] Cron job tested manually (ran script in browser/SSH)
- [ ] Email queue processing verified

### Step 7: Application Testing
- [ ] Application accessible at https://yourdomain.com/LOKA
- [ ] Login page loads correctly
- [ ] First admin account created
- [ ] Admin role assigned to account (via database)
- [ ] Dashboard loads after login
- [ ] Navigation menu works
- [ ] User profile accessible

---

## Feature Testing Checklist

### Authentication & Security
- [ ] Login with correct credentials works
- [ ] Login with wrong credentials shows error
- [ ] 6 failed logins trigger lockout
- [ ] Password reset email sends (if implemented)
- [ ] Remember me functionality works
- [ ] Logout works correctly
- [ ] Session regenerates on login

### Request Management
- [ ] Create new request works
- [ ] View request details works
- [ ] Edit own request works
- [ ] Delete own request works
- [ ] IDOR protection tested (cannot view others' requests)

### Approval Workflow
- [ ] Department approver sees pending requests
- [ ] Approve request works
- [ ] Reject request with reason works
- [ ] Request revision sent works
- [ ] Motorpool head sees pending requests
- [ ] Vehicle/driver assignment works
- [ ] Final approval works

### Notifications
- [ ] In-app notifications appear in dropdown
- [ ] Notification badge count updates correctly
- [ ] Notifications page loads
- [ ] Mark as read works
- [ ] Archive notification works
- [ ] Delete notification works
- [ ] Email notifications send (wait 2 minutes for cron)

### Email System
- [ ] Welcome email sends (after registration)
- [ ] Request submission email sends
- [ ] Approval email sends
- [ ] Rejection email sends
- [ ] Completion email sends
- [ ] Email queue admin page works
- [ ] Failed emails tracked
- [ ] Retry mechanism works

### Vehicles & Drivers
- [ ] List vehicles works (admin/approver)
- [ ] Add vehicle works
- [ ] Edit vehicle works
- [ ] Delete vehicle works
- [ ] List drivers works (admin/approver)
- [ ] Add driver works
- [ ] Edit driver works
- [ ] Delete driver works

### Users & Departments
- [ ] List users works (admin)
- [ ] Add user works (admin)
- [ ] Edit user works (admin)
- [ ] Toggle user status works (admin)
- [ ] List departments works (motorpool admin)
- [ ] Add department works (admin)
- [ ] Edit department works (admin)

### Reports
- [ ] Utilization report loads
- [ ] Department report loads
- [ ] Export to CSV works
- [ ] Report filters work

### Audit & Logs
- [ ] Audit logs accessible (admin)
- [ ] Security logs accessible (admin)
- [ ] Email queue stats accessible
- [ ] Log entries searchable

---

## Security Verification Checklist

### CSRF Protection
- [ ] Form submission without CSRF token returns 403
- [ ] CSRF tokens regenerate properly
- [ ] Back button after form submission works gracefully

### XSS Protection
- [ ] Script tags in form inputs are escaped
- [ ] HTML special characters are sanitized
- [ ] User-generated content is properly escaped

### SQL Injection Protection
- [ ] SQL injection attempts blocked
- [ ] Error messages don't reveal query details
- [ ] All queries use prepared statements

### Session Security
- [ ] Session IDs not visible in URLs
- [ ] Session cookies marked HttpOnly
- [ ] Session cookies marked Secure
- [ ] SameSite attribute set

### Rate Limiting
- [ ] Brute force protection active (6 failed logins = lockout)
- [ ] Rate limits applied to API endpoints
- [ ] Concurrent login attempts limited

### File Security
- [ ] .env file not publicly accessible
- [ ] Database backup files not publicly accessible
- [ ] Log files not publicly accessible
- [ ] .htaccess blocks sensitive files

---

## Performance Checklist

### Database Performance
- [ ] Database indexes created (check migrations 005-006)
- [ ] Query time under 100ms for most operations
- [ ] No slow query warnings in logs

### Frontend Performance
- [ ] Page load time under 2 seconds
- [ ] CSS and JS files minified (if applicable)
- [ ] Images optimized
- [ ] Browser caching enabled

### Email Queue Performance
- [ ] Emails send within 2 minutes of queuing
- [ ] No backlog in email queue
- [ ] SMTP connection reused (efficient)

---

## Post-Deployment Checklist

### Monitoring Setup
- [ ] Error logs monitored regularly (logs/error.log)
- [ ] Database backups automated (daily recommended)
- [ ] File backups automated (weekly recommended)
- [ ] Uptime monitoring configured (optional)
- [ ] Email queue monitored daily

### Documentation
- [ ] Deployment documentation saved locally
- [ ] Database credentials saved securely (password manager)
- [ ] Admin credentials recorded
- [ ] Hostinger login credentials saved
- [ ] Support contact information saved

### User Training
- [ ] Admin user trained on system features
- [ ] Requester users trained on creating requests
- [ ] Approver users trained on approval workflow
- [ ] Motorpool head trained on vehicle/driver assignment
- [ ] Users provided with user manual (if available)

### Verification
- [ ] Full system walkthrough completed
- [ ] All user roles tested
- [ ] All workflows tested end-to-end
- [ ] Performance acceptable
- [ ] Security measures verified
- [ ] No critical errors in logs

---

## Ongoing Maintenance Checklist

### Daily
- [ ] Review error logs
- [ ] Check email queue stats
- [ ] Verify cron job is running
- [ ] Monitor server resources (CPU, RAM, Disk)

### Weekly
- [ ] Review security logs for suspicious activity
- [ ] Check for failed email deliveries
- [ ] Review audit logs
- [ ] Test backup restoration (periodically)

### Monthly
- [ ] Review and rotate logs
- [ ] Update PHP/extensions if needed
- [ ] Security audit (review access logs)
- [ ] Performance review (slow queries, page load times)

### Quarterly
- [ ] Full penetration test
- [ ] Review and update dependencies
- [ ] Disaster recovery drill
- [ ] Update documentation

---

## Rollback Plan

If critical issues found after deployment:

1. **Database Rollback**
   - [ ] Restore database from pre-deployment backup
   - [ ] Verify data integrity

2. **File Rollback**
   - [ ] Restore files from backup
   - [ ] Clear all caches
   - [ ] Restart services (if applicable)

3. **Configuration Rollback**
   - [ ] Restore .env from backup
   - [ ] Verify environment variables

4. **Verification**
   - [ ] Test all functionality
   - [ ] Monitor error logs
   - [ ] Verify data integrity

---

## Contact Information

Record your support contacts:

**Hostinger Support:**
- Website: https://support.hostinger.com
- Control Panel: https://hpanel.hostinger.com
- Ticket System: Available in control panel

**Application Developer:**
- Name: _______________
- Email: _______________
- Phone: _______________

**System Information:**
- Domain: _______________
- URL: https://_______________
- Database: _______________
- Admin Email: _______________

**Deployed Date:** _______________
**Deployed By:** _______________

---

**Checklist Version:** 1.0.0
**Last Updated:** January 24, 2026
**For:** Hostinger VPS Deployment
