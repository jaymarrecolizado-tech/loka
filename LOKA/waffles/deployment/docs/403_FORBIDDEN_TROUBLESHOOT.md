# 403 Forbidden — ULTRATHINK Triage

## Root cause (most likely)

You are opening **https://lokafleet.dictr2.online/** (site **root**).

The deployment is designed for the app in a **subdirectory**: **htdocs/loka**. The nginx snippet only defines locations for **/loka/**.

So:
- Request `/` → nginx uses site root = `htdocs/` (often empty or no index) → no `location /` that runs `index.php` → **403**.
- Request **/loka/** → matches `location /loka/` → `try_files` → `index.php` → should work.

**Conclusion:** Either you’re hitting the wrong URL, or files are in the wrong place relative to the config.

---

## Decision matrix

| You want | Where files must be | URL to use | Nginx |
|----------|---------------------|------------|--------|
| App at **https://lokafleet.dictr2.online/loka/** | `htdocs/loka/` | **https://lokafleet.dictr2.online/loka/** | Current snippet is correct |
| App at **https://lokafleet.dictr2.online/** (root) | `htdocs/` (all LOKA files in root) | **https://lokafleet.dictr2.online/** | Use root-level config below |

---

## Fix 1: Use the correct URL (app in subdirectory)

If files are in **/var/www/lokafleet.dictr2.online/htdocs/loka**:

- Open: **https://lokafleet.dictr2.online/loka/** (with trailing slash).
- If that still 403s, run the permission commands in the deployment guide and ensure the nginx snippet is in **Nginx Directives** for this site and nginx was reloaded.

---

## Fix 2: Make root (/) redirect to /loka/

So that **https://lokafleet.dictr2.online/** sends users to the app:

Add this at the **top** of the Nginx Directives (before other `location` blocks):

```nginx
location = / {
    return 301 /loka/;
}
```

Reload nginx. Then visiting **https://lokafleet.dictr2.online/** will redirect to **https://lokafleet.dictr2.online/loka/**.

---

## Fix 3: Serve app at domain root (no /loka/)

If you want the app at **https://lokafleet.dictr2.online/** with no subdirectory:

1. Move all LOKA files from `htdocs/loka/` into `htdocs/` (so `index.php` is directly in `htdocs/`).
2. Replace the current Nginx Directives with the root-level config from `nginx-cloudpanel-root.conf` (see repo).
3. Set permissions on `htdocs` as in the deployment guide (owner/group and 755/644).
4. Reload nginx.

---

## Other possible causes (if /loka/ still 403)

- **Permissions:** Dir 755, files 644; owner/group the one PHP-FPM and nginx use (e.g. `www-data` or CloudPanel site user). Nginx needs **execute** on every directory in the path and **read** on files.
- **Wrong document root:** CloudPanel must have this site’s document root = `htdocs` (so that `htdocs/loka` is served under `/loka/`). If the site’s root is set to something else, paths break.
- **SELinux:** On enforcing systems, restore context:  
  `restorecon -R /var/www/lokafleet.dictr2.online/htdocs/loka`  
  (or equivalent for your distro).
- **Snippet not applied:** Nginx Directives must be saved and nginx reloaded for the vhost.

---

## Quick verification (SSH)

```bash
# Are files under loka?
ls -la /var/www/lokafleet.dictr2.online/htdocs/loka/index.php

# Permissions
name=$(stat -c '%U' /var/www/lokafleet.dictr2.online/htdocs)
find /var/www/lokafleet.dictr2.online/htdocs/loka -type d -exec chmod 755 {} \;
find /var/www/lokafleet.dictr2.online/htdocs/loka -type f -exec chmod 644 {} \;
sudo chown -R $name:$name /var/www/lokafleet.dictr2.online/htdocs/loka
```

Then open **https://lokafleet.dictr2.online/loka/**.
