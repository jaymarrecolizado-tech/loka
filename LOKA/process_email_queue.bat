@echo off
REM LOKA Email Queue Processor - Windows Batch File
REM Run this file to manually process email queue
REM Or set up Windows Task Scheduler to run this file automatically

echo.
echo ============================================
echo LOKA Email Queue Processor
echo ============================================
echo.
echo Starting email queue processing...
echo.

REM Change to PHP directory and run processor
cd /d C:\wamp64\www\fleetManagement\LOKA
C:\wamp64\bin\php\php8.3.2\php.exe scripts\process_email_queue.php

echo.
echo ============================================
echo Processing Complete
echo ============================================
echo.
echo Press any key to close...
pause >nul
