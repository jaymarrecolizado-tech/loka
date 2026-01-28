# 🔧 DEPLOY_TO_VPS.bat - TROUBLESHOOTING GUIDE

## 🚨 PROBLEM: Script Won't Run

### Quick Diagnostic Test

**Test if batch files work:**
```cmd
echo Test > test.bat
test.bat
```

If nothing happens, your Command Prompt has execution issues.

---

## 💡 MOST LIKELY CAUSES & SOLUTIONS

### CAUSE 1: PuTTY Not Installed (MOST LIKELY)

**Symptom:** Script runs for 1 second, shows "PuTTY tools not found!", closes immediately

**Solution:**
1. Download PuTTY: https://www.putty.org/latest.html
2. Run installer
3. **CRITICAL:** Check "Add PuTTY to PATH" during installation
4. Restart Command Prompt
5. Run script again

**Verify PuTTY is in PATH:**
```cmd
where pscp.exe
```

If it returns a path, PuTTY is installed correctly.

---

### CAUSE 2: Running from Wrong Directory

**Symptom:** "DEPLOY_TO_VPS.bat is not recognized..."

**Solution:**
```cmd
cd C:\wamp64\www\fleetManagement\LOKA\deployment
dir DEPLOY_TO_VPS.bat
DEPLOY_TO_VPS.bat
```

**Verify file exists:**
```cmd
dir C:\wamp64\www\fleetManagement\LOKA\deployment\DEPLOY_TO_VPS.bat
```

---

### CAUSE 3: Hidden File Extension

**Symptom:** File exists but Windows treats it as text file

**Solution:**
1. Open File Explorer
2. Go to: View > Show > File name extensions
3. Navigate to deployment folder
4. If file is named: `DEPLOY_TO_VPS.bat.txt`
5. Rename to: `DEPLOY_TO_VPS.bat`

---

### CAUSE 4: Window Closes Too Fast

**Symptom:** Script opens, shows something, closes immediately

**Solution:**
1. Right-click `DEPLOY_TO_VPS.bat`
2. Choose "Edit"
3. Add `pause` as the very last line
4. Save file
5. Run again - window will stay open so you can read error

---

### CAUSE 5: Antivirus/Security Blocking

**Symptom:** Nothing happens when you double-click or run script

**Solution:**
1. Open Windows Defender
2. Go to: Virus & threat protection > Ransomware protection
3. Click: Controlled folder access > Manage Controlled folder access
4. Add folder: `C:\wamp64\www\fleetManagement\LOKA\deployment`
5. Run script again

---

### CAUSE 6: Need Administrator Privileges

**Symptom:** "Access denied" errors

**Solution:**
1. Right-click `DEPLOY_TO_VPS.bat`
2. Select "Run as Administrator"
3. Click Yes on UAC prompt

---

## 🛠️ ALTERNATIVE DEPLOYMENT METHODS

### Option 1: Diagnostic Mode (Recommended First Step)

**Run:** `DIAGNOSTIC_MODE.bat`

This script will:
- Check current directory
- Verify file exists
- Test PuTTY installation
- Check file permissions
- Provide specific solutions

---

### Option 2: Simple Manual Deployment

**Run:** `SIMPLE_DEPLOYMENT.bat`

This script:
- Does NOT require PuTTY
- Provides step-by-step instructions
- Guides you through CloudPanel File Manager upload
- Walks through manual configuration steps

**Use when:**
- PuTTY installation fails
- You prefer manual control
- Network issues with automated upload

---

### Option 3: CloudPanel File Manager (No Scripts Needed)

**Steps:**
1. Login to: https://72.62.249.117:8443
2. Navigate: Sites > lokafleet.dictr2.online > File Manager
3. Go to: htdocs/
4. Create folder: `loka`
5. Upload all files from: `upload_package/`
6. Configure Nginx, cron, SSL in CloudPanel UI

**Use when:**
- No Command Prompt access
- Scripts won't execute
- Simple drag-and-drop deployment preferred

---

## 🔍 HOW TO IDENTIFY YOUR EXACT ISSUE

### Step 1: Run Diagnostic Script

```cmd
cd C:\wamp64\www\fleetManagement\LOKA\deployment
DIAGNOSTIC_MODE.bat
```

This will tell you exactly what's wrong.

---

### Step 2: Check What Actually Happens

**Scenario A:** Double-clicking does nothing
→ Run from Command Prompt to see error messages

**Scenario B:** Script runs and closes immediately
→ Add `pause` to end of file, run again, read error

**Scenario C:** "Command not recognized"
→ Running from wrong directory, use `cd` to navigate

**Scenario D:** "Access denied"
→ Run as Administrator

**Scenario E:** "PuTTY tools not found"
→ Install PuTTY with PATH option

---

### Step 3: Verify Prerequisites

**Check file exists:**
```cmd
dir C:\wamp64\www\fleetManagement\LOKA\deployment\DEPLOY_TO_VPS.bat
```

**Check batch execution works:**
```cmd
echo test > test.bat
test.bat
```

**Check PuTTY installed:**
```cmd
where pscp.exe
where plink.exe
```

---

## 🎯 FASTEST PATH TO DEPLOYMENT

**If scripts fail completely:**

1. **Use CloudPanel File Manager** (no scripts needed)
   - Login to CloudPanel: https://72.62.249.117:8443
   - Upload files manually
   - Configure in CloudPanel UI

2. **Follow SIMPLE_DEPLOYMENT.bat** (interactive guide)
   - Run: `SIMPLE_DEPLOYMENT.bat`
   - Follow step-by-step instructions
   - Upload manually when prompted

3. **Read Documentation** (manual process)
   - Open: `upload_package/QUICK_START.md`
   - Follow written instructions
   - Execute steps manually

---

## 📞 STILL STUCK?

**Check these logs:**
1. Windows Event Viewer for errors
2. Command Prompt output for error messages
3. CloudPanel logs: https://72.62.249.117:8443

**Verify these items:**
- [ ] File exists in correct location
- [ ] PuTTY installed and in PATH (for automated script)
- [ ] Running from correct directory
- [ ] Running Command Prompt as normal user (or admin if needed)
- [ ] Not blocked by antivirus

---

## 📚 ALTERNATIVE: Deploy Without Scripts

**Use CloudPanel Web Interface only:**

1. Access: https://72.62.249.117:8443
2. Navigate: Sites > lokafleet.dictr2.online > File Manager
3. Create: htdocs/loka/
4. Upload: All files from `upload_package/`
5. Configure: Nginx Directives, Cron Jobs, SSL
6. Test: Access https://lokafleet.dictr2.online/loka

**Reference Guides:**
- `upload_package/DEPLOYMENT_CLOUDPANEL.md`
- `upload_package/QUICK_START.md`

---

**Deployed by:** Commander Valkyrie Chen
**Status:** Troubleshooting Guide Ready
**Next Step:** Run DIAGNOSTIC_MODE.bat

🚀 **Don't let deployment issues stop you. Use alternative methods!**
