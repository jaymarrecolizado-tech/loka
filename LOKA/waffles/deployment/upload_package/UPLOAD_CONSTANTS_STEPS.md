# Where to Upload config/constants.php — Step by Step

**Goal:** Replace the server’s `config/constants.php` with your updated local file so APP_URL auto-detection and asset paths work.

---

## Paths Summary

| Where | Path |
|-------|------|
| **On your PC (source file)** | `C:\wamp64\www\fleetManagement\LOKA\deployment\upload_package\config\constants.php` |
| **On the server (destination)** | `config/constants.php` inside the LOKA app folder |
| **Full server path** | `/var/www/lokafleet.dictr2.online/htdocs/loka/config/constants.php` |

So you upload your **local** `config\constants.php` into the **config** folder of the app on the server.

---

## Method 1: CloudPanel File Manager (no SSH)

1. **Open CloudPanel**
   - URL: https://72.62.249.117:8443  
   - Log in with your CloudPanel admin account.

2. **Open the site’s File Manager**
   - In the left menu: **Sites**.
   - Click the site: **lokafleet.dictr2.online**.
   - Click **File Manager** (or “Files”).

3. **Go to the LOKA app folder**
   - In the file list, open: **htdocs**.
   - Open: **loka**.
   - You should see: `index.php`, `config`, `pages`, `assets`, etc.

4. **Open the config folder**
   - Double-click **config**.
   - You should see: `constants.php`, `database.php`, `mail.php`, etc.

5. **Upload and replace constants.php**
   - Use the **Upload** (or “Upload files”) button in the File Manager.
   - In the file picker, go to:
     - `C:\wamp64\www\fleetManagement\LOKA\deployment\upload_package\config`
   - Select **constants.php** and start the upload.
   - If the server asks “File already exists, overwrite?” → choose **Yes** / **Overwrite**.

6. **Confirm**
   - In the File Manager, inside `htdocs/loka/config/`, check that **constants.php** exists and its “Modified” time is recent.

7. **Test**
   - In the browser open: https://lokafleet.dictr2.online/loka  
   - You should no longer see “APP_URL environment variable required in production” and the dashboard should load (and styles work if .env has correct APP_URL/SITE_URL or you use auto-detect).

---

## Method 2: WinSCP (or other SFTP client)

1. **Connect**
   - Host: `lokafleet.dictr2.online` (or `72.62.249.117`).  
   - Port: `22`.  
   - User: e.g. `loka-ssh` (or the SSH user created in CloudPanel for this site).  
   - Password/key: as set in CloudPanel.

2. **Go to the LOKA config folder on the server**
   - In the **remote** (right) panel, open:
     - `/var/www/lokafleet.dictr2.online/htdocs/loka`
   - Then open the **config** folder.  
   - Remote path should end with: `.../htdocs/loka/config`.

3. **Upload the file**
   - In the **local** (left) panel, go to:
     - `C:\wamp64\www\fleetManagement\LOKA\deployment\upload_package\config`
   - Drag **constants.php** from the local panel into the remote **config** folder.
   - Or: right‑click **constants.php** → Upload.  
   - Choose to overwrite if prompted.

4. **Test**
   - Open https://lokafleet.dictr2.online/loka and confirm the error is gone and the dashboard loads.

---

## Method 3: SSH + command line

1. **Copy the file to the server (from your PC)**  
   In **PowerShell** or **Command Prompt** on your Windows PC (with `scp` available, e.g. Windows 10/11):

   ```text
   scp "C:\wamp64\www\fleetManagement\LOKA\deployment\upload_package\config\constants.php" loka-ssh@lokafleet.dictr2.online:/var/www/lokafleet.dictr2.online/htdocs/loka/config/
   ```

   Enter the SSH user password when asked.  
   (If you use the IP: replace `lokafleet.dictr2.online` with `72.62.249.117`.)

2. **Or: edit on the server**
   - SSH in:
     ```text
     ssh loka-ssh@lokafleet.dictr2.online
     ```
   - Go to the app and backup + edit:
     ```text
     cd /var/www/lokafleet.dictr2.online/htdocs/loka/config
     cp constants.php constants.php.bak
     nano constants.php
     ```
   - Paste the full contents of your local `constants.php`, save (Ctrl+O, Enter) and exit (Ctrl+X).

3. **Test**
   - Open https://lokafleet.dictr2.online/loka and confirm the error is gone.

---

## After Upload: Optional .env Fix

To fix links and assets even when auto-detect is used, set in `.env` on the server (same folder as `index.php`, i.e. `htdocs/loka/`):

```env
APP_URL=https://lokafleet.dictr2.online/loka
SITE_URL=https://lokafleet.dictr2.online/loka
```

Then reload the site. No need to move `constants.php` again unless you change it.

---

## One-Page Checklist

- [ ] Local file used: `upload_package\config\constants.php`
- [ ] Uploaded into server folder: `htdocs/loka/config/`
- [ ] Replaced existing `constants.php` (overwrite)
- [ ] (Optional) Set `APP_URL` and `SITE_URL` in `htdocs/loka/.env`
- [ ] Test: https://lokafleet.dictr2.online/loka — no APP_URL error, dashboard and styles OK
