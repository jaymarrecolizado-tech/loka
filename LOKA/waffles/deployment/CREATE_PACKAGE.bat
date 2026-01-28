@echo off
REM ================================================================================
REM LOKA Fleet Management - Create Deployment Package
REM This script prepares all files for upload to CloudPanel
REM ================================================================================

echo ================================================================================
echo LOKA Fleet Management - Creating Deployment Package
echo ================================================================================
echo.

set SOURCE_DIR=C:\wamp64\www\fleetManagement\LOKA
set DEPLOY_DIR=%SOURCE_DIR%\deployment
set PACKAGE_DIR=%DEPLOY_DIR%\upload_package

echo Creating deployment package at:
echo %PACKAGE_DIR%
echo.

REM Create package directory
if exist "%PACKAGE_DIR%" rmdir /s /q "%PACKAGE_DIR%"
mkdir "%PACKAGE_DIR%"
mkdir "%PACKAGE_DIR%\config"
mkdir "%PACKAGE_DIR%\sql"
mkdir "%PACKAGE_DIR%\sql\migrations"

echo [1/10] Copying configuration files...
copy /Y "%DEPLOY_DIR%\.env" "%PACKAGE_DIR%\.env" >nul
copy /Y "%SOURCE_DIR%\config\*.php" "%PACKAGE_DIR%\config\" >nul

echo [2/10] Copying database migrations...
copy /Y "%SOURCE_DIR%\sql\migrations\*.sql" "%PACKAGE_DIR%\sql\migrations\" >nul

echo [3/10] Copying core classes...
xcopy /E /I /Y "%SOURCE_DIR%\classes" "%PACKAGE_DIR%\classes" >nul

echo [4/10] Copying includes...
xcopy /E /I /Y "%SOURCE_DIR%\includes" "%PACKAGE_DIR%\includes" >nul

echo [5/10] Copying pages...
xcopy /E /I /Y "%SOURCE_DIR%\pages" "%PACKAGE_DIR%\pages" >nul

echo [6/10] Copying assets...
xcopy /E /I /Y "%SOURCE_DIR%\assets" "%PACKAGE_DIR%\assets" >nul

echo [7/10] Copying cron scripts...
xcopy /E /I /Y "%SOURCE_DIR%\cron" "%PACKAGE_DIR%\cron" >nul

echo [8/10] Copying main application files...
copy /Y "%SOURCE_DIR%\index.php" "%PACKAGE_DIR%\index.php" >nul
copy /Y "%SOURCE_DIR%\.htaccess" "%PACKAGE_DIR%\.htaccess" >nul
copy /Y "%SOURCE_DIR%\.gitignore" "%PACKAGE_DIR%\.gitignore" >nul

echo [9/10] Copying deployment documentation...
copy /Y "%DEPLOY_DIR%\DEPLOYMENT_CLOUDPANEL.md" "%PACKAGE_DIR%\DEPLOYMENT_CLOUDPANEL.md" >nul
copy /Y "%DEPLOY_DIR%\nginx-cloudpanel.conf" "%PACKAGE_DIR%\nginx-cloudpanel.conf" >nul
copy /Y "%DEPLOY_DIR%\DEPLOYMENT_SUMMARY.md" "%PACKAGE_DIR%\README.md" >nul

echo [10/10] Creating logs directory...
mkdir "%PACKAGE_DIR%\logs" >nul

echo.
echo ================================================================================
echo ✅ DEPLOYMENT PACKAGE CREATED SUCCESSFULLY
echo ================================================================================
echo.
echo Package Location:
echo %PACKAGE_DIR%
echo.
echo Package Contents:
dir /B "%PACKAGE_DIR%"
echo.
echo Files to Upload:
dir /S /B "%PACKAGE_DIR%" | find /V /C ""
echo files total
echo.
echo NEXT STEPS:
echo 1. Open the package folder
echo 2. Run DEPLOY_CLOUDPANEL.bat to upload
echo 3. Follow the on-screen instructions
echo.
echo Or manually upload via CloudPanel File Manager:
echo - Navigate to: htdocs/loka/
echo - Upload all files from: %PACKAGE_DIR%
echo.
echo ================================================================================
echo.
echo Press any key to open the package folder...
pause >nul

explorer "%PACKAGE_DIR%"

echo.
echo Deployment package folder opened. Ready for upload!
echo.
pause
