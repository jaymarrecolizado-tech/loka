-- ============================================================
-- LOKA Fleet Management - Clear Requests & Notifications
-- ============================================================
-- Purpose: Clear all requests and notifications from database
-- Author: Commander Valkyrie Chen
-- Date: January 28, 2026
-- ============================================================
--
-- TABLES TO BE CLEARED:
-- 1. notifications - All notification records
-- 2. requests - All request records (cascades to related tables)
-- 3. email_queue - Emails related to requests (no cascade, manual delete)
--
-- FOREIGN KEY CASCADES:
-- - requests → approval_workflow (ON DELETE CASCADE)
-- - requests → approvals (ON DELETE CASCADE)
-- - requests → request_passengers (ON DELETE CASCADE)
--
-- MANUAL CLEANS:
-- - email_queue: Must delete emails with request_id manually
-- - audit_logs: May contain request-related entries (optional to clear)
-- ============================================================

-- ============================================================
-- PRE-CLEARANCE CHECKS
-- ============================================================

-- Check row counts before clearing
SELECT 'BEFORE CLEARANCE - Row Counts:' AS status;
SELECT 'notifications' AS table_name, COUNT(*) AS row_count FROM notifications
UNION ALL
SELECT 'requests', COUNT(*) FROM requests
UNION ALL
SELECT 'approval_workflow', COUNT(*) FROM approval_workflow
UNION ALL
SELECT 'approvals', COUNT(*) FROM approvals
UNION ALL
SELECT 'request_passengers', COUNT(*) FROM request_passengers
UNION ALL
SELECT 'email_queue', COUNT(*) FROM email_queue;

-- ============================================================
-- CLEAR NOTIFICATIONS
-- ============================================================

-- Clear all notifications
DELETE FROM notifications;

-- Reset auto-increment
ALTER TABLE notifications AUTO_INCREMENT = 1;

-- ============================================================
-- CLEAR REQUESTS & CASCADE
-- ============================================================

-- NOTE: Deleting from requests automatically cascades to:
-- - approval_workflow (ON DELETE CASCADE)
-- - approvals (ON DELETE CASCADE)
-- - request_passengers (ON DELETE CASCADE)

-- Clear all requests
DELETE FROM requests;

-- Reset auto-increment
ALTER TABLE requests AUTO_INCREMENT = 1;

-- ============================================================
-- CLEAR EMAIL QUEUE (Manual - Request-Related Only)
-- ============================================================

-- Delete emails that are related to requests
DELETE FROM email_queue WHERE request_id IS NOT NULL;

-- Optionally: Clear entire email queue (commented out)
-- DELETE FROM email_queue;
-- ALTER TABLE email_queue AUTO_INCREMENT = 1;

-- ============================================================
-- OPTIONAL: CLEAR AUDIT LOGS (Request-Related Only)
-- ============================================================

-- Delete audit logs for request-related entities (uncomment if needed)
-- DELETE FROM audit_logs WHERE entity_type = 'request';
-- DELETE FROM audit_logs WHERE entity_type = 'approval_workflow';
-- DELETE FROM audit_logs WHERE entity_type = 'request_passenger';

-- ============================================================
-- POST-CLEARANCE VERIFICATION
-- ============================================================

-- Verify all tables are now empty (except email_queue if only clearing request-related)
SELECT 'AFTER CLEARANCE - Row Counts:' AS status;
SELECT 'notifications' AS table_name, COUNT(*) AS row_count FROM notifications
UNION ALL
SELECT 'requests', COUNT(*) FROM requests
UNION ALL
SELECT 'approval_workflow', COUNT(*) FROM approval_workflow
UNION ALL
SELECT 'approvals', COUNT(*) FROM approvals
UNION ALL
SELECT 'request_passengers', COUNT(*) FROM request_passengers
UNION ALL
SELECT 'email_queue', COUNT(*) FROM email_queue;

-- ============================================================
-- COMPLETE
-- ============================================================

SELECT 'Clearance complete. Requests and notifications have been removed.' AS status;
