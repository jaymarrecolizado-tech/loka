@echo off
REM ============================================================
REM LOKA DEPLOYMENT TROUBLESHOOTING
REM ============================================================

echo.
echo ============================================================
echo   LOKA DEPLOYMENT - DIAGNOSTIC MODE
echo ============================================================
echo.
echo This script will diagnose why DEPLOY_TO_VPS.bat won't run
echo.
echo ============================================================
echo.

echo [DIAGNOSTIC 1/5] Checking current directory...
echo.
echo Current directory:
cd
echo.
echo Expected: C:\wamp64\www\fleetManagement\LOKA\deployment
echo.

IF NOT EXIST "DEPLOY_TO_VPS.bat" (
    echo [ERROR] DEPLOY_TO_VPS.bat NOT FOUND in current directory!
    echo.
    echo Please navigate to correct directory:
    echo   cd C:\wamp64\www\fleetManagement\LOKA\deployment
    echo.
    pause
    exit /b 1
) ELSE (
    echo [OK] DEPLOY_TO_VPS.bat found
)
echo.

echo [DIAGNOSTIC 2/5] Checking file extension...
echo.
dir DEPLOY_TO_VPS.bat | find ".bat"
echo.
echo If you see "File Not Found" above, the file might have a hidden extension.
echo.
echo Solution: Rename file in Windows Explorer to ensure it ends in .bat
echo.
pause

echo.
echo [DIAGNOSTIC 3/5] Checking for PuTTY tools...
echo.
where pscp.exe >nul 2>&1
IF %errorlevel% neq 0 (
    echo [WARNING] PuTTY tools (pscp.exe, plink.exe) NOT in PATH
    echo.
    echo If DEPLOY_TO_VPS.bat ran and stopped immediately with:
    echo   "PuTTY tools not found!"
    echo   This is expected behavior - the script detected missing tools
    echo.
    echo Solution:
    echo   1. Install PuTTY from: https://www.putty.org/
    echo   2. During installation, CHECK "Add PuTTY to PATH"
    echo   3. Restart Command Prompt
    echo   4. Run DEPLOY_TO_VPS.bat again
    echo.
) ELSE (
    echo [OK] PuTTY tools found
)
echo.
pause

echo.
echo [DIAGNOSTIC 4/5] Testing script execution...
echo.
echo Running a simple test command...
echo Test 1: Echo command
echo Test 2: Current directory
cd
echo.
echo If you see output above, batch files CAN execute
echo.
pause

echo.
echo [DIAGNOSTIC 5/5] Checking file permissions...
echo.
attrib DEPLOY_TO_VPS.bat
echo.
echo If file is marked Read-only or Hidden:
echo attrib -r -h DEPLOY_TO_VPS.bat
echo.
pause

echo.
echo ============================================================
echo   DIAGNOSTIC COMPLETE - SOLUTIONS
echo ============================================================
echo.
echo Based on diagnostics, try these solutions in order:
echo.
echo SOLUTION 1: Run from Command Prompt properly
echo --------------------------------------------
echo 1. Press Win+R, type: cmd
echo 2. Type: cd C:\wamp64\www\fleetManagement\LOKA\deployment
echo 3. Type: DEPLOY_TO_VPS.bat
echo 4. Press Enter
echo.
echo SOLUTION 2: Double-click file and watch window
echo --------------------------------------------
echo 1. Double-click DEPLOY_TO_VPS.bat
echo 2. If window closes immediately, edit the file
echo 3. Add "pause" as the LAST line before saving
echo 4. Run again to see error message
echo.
echo SOLUTION 3: Check for hidden file extensions
echo --------------------------------------------
echo 1. Right-click DEPLOY_TO_VPS.bat
echo 2. Choose "Rename"
echo 3. If you see: DEPLOY_TO_VPS.bat.txt
echo 4. Delete .txt to keep only .bat
echo.
echo SOLUTION 4: Install PuTTY (most likely issue)
echo --------------------------------------------
echo If script ran and showed "PuTTY tools not found!",
echo you need to install PuTTY:
echo.
echo 1. Download from: https://www.putty.org/latest.html
echo 2. During installation: CHECK "Add PuTTY to PATH"
echo 3. Restart Command Prompt
echo 4. Run script again
echo.
echo SOLUTION 5: Run as Administrator
echo --------------------------------------------
echo 1. Right-click DEPLOY_TO_VPS.bat
echo 2. Select "Run as Administrator"
echo 3. Click Yes on UAC prompt
echo.
echo ============================================================
echo.

REM Alternative: Run deployment manually
echo.
echo WANT MANUAL INSTRUCTIONS?
echo.
echo Run: SSH_COMMANDS_REFERENCE.bat
echo.
echo This will show you all commands to run manually.
echo.

pause
