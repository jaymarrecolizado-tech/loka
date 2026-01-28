# 404 on /loka/ — Checklist

Nginx returns 404 when it cannot find the file used for the request. For `/loka/?page=login` the vhost tries to serve `document_root/loka/index.php`. If that file does not exist, you get 404.

---

## 1. Verify layout on the server

Document root on your box: **/home/dictr2-lokafleet/htdocs/lokafleet.dictr2.online**

**Required for /loka/ to work:**  
`index.php` must be **inside** the `loka` directory:

```
/home/dictr2-lokafleet/htdocs/lokafleet.dictr2.online/
├── .env
├── .htaccess
├── loka/
│   ├── index.php     ← MUST EXIST
│   ├── .htaccess
│   ├── assets/
│   ├── classes/
│   ├── config/
│   ├── cron/
│   ├── includes/
│   ├── pages/
│   └── sql/
```

**Check via SSH:**

```bash
ls -la /home/dictr2-lokafleet/htdocs/lokafleet.dictr2.online/loka/index.php
```

- If you see "No such file or directory", **index.php is missing from loka/** → do Step 2.
- If the file exists, check Step 3 (permissions) and Step 4 (vhost reload).

---

## 2. Fix: Put index.php (and app) inside loka/

If you uploaded the deployment package so that files landed in the **site root** instead of inside `loka/`:

**Option A — Copy missing files into loka/ (File Manager or SSH)**

- Ensure these exist **inside** `loka/` (create `loka` if needed):
  - `index.php` (from deployment root)
  - `.htaccess`
  - `assets/`, `classes/`, `config/`, `cron/`, `includes/`, `pages/`, `sql/` (same structure as in `upload_package`).
- Copy **.env** into `loka/` and use it there (or keep .env only at root if your app reads from parent — LOKA expects .env next to index.php, so put .env in **loka/**).

**Option B — Move everything into loka/**

- Create `loka/` under the document root if it doesn’t exist.
- Move **all** LOKA files (index.php, .htaccess, .env, and every folder: assets, classes, config, cron, includes, pages, sql) from the document root **into** `loka/`.
- Result: only `loka/` (and maybe empty root or a redirect) in the docroot; app lives entirely under `loka/`.

**Option C — Serve app at domain root (no /loka/)**

- Leave LOKA files in the document root (index.php at root, not in loka/).
- Use the **root** vhost: **vhost-8080-loka-ROOT.conf**.
- Replace the 8080 server block with that file, reload nginx.
- Use **https://lokafleet.dictr2.online/** (no `/loka/`). In `.env` set `SITE_URL=https://lokafleet.dictr2.online` and `APP_URL=` (empty).

---

## 3. Permissions

PHP-FPM must be able to read files under `loka/`. Run (adjust path if your root is different):

```bash
DOCROOT="/home/dictr2-lokafleet/htdocs/lokafleet.dictr2.online"
LOKA="$DOCROOT/loka"
USER=$(stat -c '%U' "$DOCROOT")

sudo chown -R "$USER:$USER" "$LOKA"
find "$LOKA" -type d -exec chmod 755 {} \;
find "$LOKA" -type f -exec chmod 644 {} \;
chmod 600 "$LOKA/.env"
```

---

## 4. Confirm vhost and nginx

- The 8080 server block must include the `/loka/` location and `try_files ... /loka/index.php?$query_string` (as in **vhost-8080-loka.conf**).
- Reload nginx after any change:

```bash
sudo nginx -t && sudo systemctl reload nginx
```

---

## 5. If you still get 404

- **Nginx error log** (path may vary):

```bash
sudo tail -50 /var/log/nginx/error.log
```

- **Confirm backend:** Request might be served by Varnish/cache. Try in a private window or add `?nocache=1` to the URL and reload.
- **Exact URL:** Use **https://lokafleet.dictr2.online/loka/** (trailing slash) and ensure the vhost is for `server_name lokafleet.dictr2.online`.
