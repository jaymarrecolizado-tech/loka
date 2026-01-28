@echo off
REM LOKA Fleet Management - Windows Upload Script for Hostinger
REM This script helps upload files to Hostinger via FTP

echo ================================================================================
echo LOKA Fleet Management - Hostinger Upload Helper
echo ================================================================================
echo.

REM Configuration
SET FTP_HOST=ftp.yourdomain.com
SET FTP_USER=your_hosting_username
SET FTP_PASSWORD=your_password
SET LOCAL_DIR=%~dp0
SET REMOTE_DIR=/public_html/LOKA

REM Get FTP credentials
echo Please enter your Hostinger FTP credentials:
echo.
set /p FTP_HOST="FTP Host (e.g., ftp.yourdomain.com): "
set /p FTP_USER="FTP Username: "
set /p FTP_PASSWORD="FTP Password: "
echo.

REM Check if WinSCP is available (recommended)
where WinSCP.com >nul 2>&1
if %ERRORLEVEL% EQU 0 (
    echo Using WinSCP for upload (faster and more reliable)...
    echo.
    
    REM Create WinSCP script
    echo option batch abort > upload_script.txt
    echo option confirm off >> upload_script.txt
    echo open ftp://%FTP_USER%:%FTP_PASSWORD%@%FTP_HOST% >> upload_script.txt
    echo cd %REMOTE_DIR% >> upload_script.txt
    echo put -delete %LOCAL_DIR%* / >> upload_script.txt
    echo exit >> upload_script.txt
    
    REM Execute upload
    WinSCP.com /script=upload_script.txt
    
    REM Cleanup
    del upload_script.txt
    goto :END
)

REM Check if command-line FTP is available
echo WinSCP not found, using built-in FTP client...
echo WARNING: Built-in FTP is slow and less reliable.
echo Consider installing WinSCP: https://winscp.net/
echo.

REM Create FTP script
echo open %FTP_HOST% > ftp_script.ftp
echo %FTP_USER% >> ftp_script.ftp
echo %FTP_PASSWORD% >> ftp_script.ftp
echo cd %REMOTE_DIR% >> ftp_script.ftp
echo lcd %LOCAL_DIR% >> ftp_script.ftp
echo mput *.* >> ftp_script.ftp
echo bye >> ftp_script.ftp

REM Execute upload
ftp -s:ftp_script.ftp

REM Cleanup
del ftp_script.ftp

:END
echo.
echo ================================================================================
echo Upload Complete!
echo ================================================================================
echo.
echo Next Steps:
echo 1. Login to Hostinger control panel
echo 2. Set up .env file (see HOSTINGER_DEPLOYMENT.md)
echo 3. Run migrations: php scripts/migrate_database.php
echo 4. Set up cron job for email queue
echo 5. Configure SSL certificate
echo 6. Test the application
echo.
pause
