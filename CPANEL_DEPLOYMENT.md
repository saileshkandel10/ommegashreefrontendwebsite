# cPanel Deployment Guide for Megashree Laravel App

## Target Domain
**https://om.saileshkandel.com.np**

---

## Overview

cPanel shared hosting requires splitting your Laravel app into two parts:
1. **`public_html/`** → contents of Laravel's `public/` folder
2. **App root** → everything else (outside `public_html/`)

This keeps sensitive files (`.env`, `app/`, `config/`, etc.) inaccessible from the web.

---

## Step 1: Prepare Files Locally

### 1.1 Build Frontend Assets
Run this on your local machine to compile CSS/JS:

```bash
npm install
npm run build
```

This creates `public/build/` with hashed asset filenames.

### 1.2 Organize Deployment Folders

Create two folders on your desktop:

```
megapublic/       → will upload to public_html/
megalaravel/      → will upload OUTSIDE public_html/
```

### 1.3 Copy Files

**Copy to `megapublic/` (everything from `public/`):**
```
public/.htaccess
public/index.php
public/favicon.ico (if exists)
public/images/** (all images)
public/build/** (compiled assets from npm run build)
public/robots.txt (if exists)
```

**Copy to `megalaravel/` (everything EXCEPT `public/`):**
```
app/
bootstrap/
config/
database/
lang/
resources/
routes/
storage/
tests/
vendor/
artisan
composer.json
composer.lock
package.json
package-lock.json
vite.config.js
.env.example
phpunit.xml
```

**Important:** Do NOT copy `node_modules/` — run `composer install` on the server instead.

---

## Step 2: Upload to cPanel

### 2.1 Via cPanel File Manager

1. Log in to cPanel at `https://om.saileshkandel.com.np:2083`
2. Open **File Manager**
3. Navigate to `public_html/`
4. Upload all contents of `megapublic/` here
5. Go back to home directory (`/home/username/`)
6. Create a folder called `laravel/` (or any name outside public_html)
7. Upload all contents of `megalaravel/` into `laravel/`

### 2.2 Alternative: Via FTP

Same structure — upload `public/` contents to `public_html/`, everything else to `laravel/`.

---

## Step 3: Configure `index.php` Path

Edit `public_html/index.php` to point to the correct paths outside `public_html`:

```php
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Path to Laravel app root (OUTSIDE public_html)
require __DIR__.'/../laravel/vendor/autoload.php';

$app = require_once __DIR__.'/../laravel/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
```

> Replace `../laravel/` with the actual relative path from `public_html/` to your Laravel app folder.

---

## Step 4: Configure `.env`

1. Copy `.env.example` to `.env` in your Laravel app folder:
   ```bash
   cp .env.example .env
   ```

2. Edit `.env` with your cPanel details:

```
APP_NAME=Om Megashree Pharmaceuticals
APP_ENV=production
APP_KEY=base64:T21NZWdhc2hyZWVQaGFybWFjZXV0aWNhbHNLZXkxMjM=
APP_DEBUG=false
APP_URL=https://om.saileshkandel.com.np

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cpanel_database_name
DB_USERNAME=cpanel_database_user
DB_PASSWORD=cpanel_database_password

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_DOMAIN=.om.saileshkandel.com.np

CACHE_STORE=database
QUEUE_CONNECTION=database
```

3. Generate app key if needed:
   ```bash
   php artisan key:generate
   ```

---

## Step 5: Set File Permissions

In cPanel File Manager, set these folders to **755** (or 775 if needed):

- `storage/`
- `storage/framework/`
- `storage/framework/cache/`
- `storage/framework/sessions/`
- `storage/framework/views/`
- `storage/logs/`
- `bootstrap/cache/`

Right-click → **Change Permissions** → check appropriate boxes.

---

## Step 6: Install Composer Dependencies

cPanel usually has **Terminal** or **SSH Access**:

```bash
# Navigate to your Laravel app folder
cd ~/laravel

# Install PHP dependencies (no dev)
composer install --no-dev --optimize-autoloader
```

If no terminal access, use cPanel's **Softaculous** or contact your host to run `composer install`.

---

## Step 7: Run Migrations

```bash
php artisan migrate --force
```

If you can't run Artisan commands, create a temporary route or ask your host to run it via SSH.

---

## Step 8: Optimize for Production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

> **Warning:** Do NOT run `config:cache` in development. Only on production after `.env` is final.

---

## Step 9: Set Up Cron (Optional)

If you use scheduled tasks, add this to cPanel **Cron Jobs**:

```
* * * * * php /home/username/laravel/artisan schedule:run >> /dev/null 2>&1
```

---

## Step 10: Database Setup

1. In cPanel, open **MySQL Databases**
2. Create a new database (e.g., `username_megashree`)
3. Create a new database user
4. Add user to database with **all privileges**
5. Note the database name, user, and password for `.env`

---

## Step 11: Symlink Storage (for file uploads)

```bash
php artisan storage:link
```

This creates `public_html/storage` → `../laravel/storage/app/public`.

If `artisan storage:link` doesn't work due to path restrictions, manually create the symlink or copy files.

---

## Troubleshooting

### 500 Internal Server Error
- Check `storage/logs/laravel.log` for errors
- Verify `.env` database credentials
- Ensure `APP_KEY` is set
- Check file permissions on `storage/` and `bootstrap/cache/`

### 404 on All Routes
- Verify `index.php` paths point to correct `laravel/` folder
- Check `.htaccess` is in `public_html/`
- Ensure `mod_rewrite` is enabled on the server

### Assets Not Loading
- Run `npm run build` locally and upload `public/build/`
- Check that asset URLs in HTML match actual file names (hashed)

### Admin Login
- URL: `https://om.saileshkandel.com.np/admin/login`
- Email: `admin@megashree.com`
- Password: `password123`

---

## Folder Structure Summary

```
/home/username/
├── laravel/                    ← Laravel app (outside public_html)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── lang/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── tests/
│   ├── vendor/
│   ├── artisan
│   ├── composer.json
│   ├── .env
│   └── ...
└── public_html/                ← Web root (Laravel public/)
    ├── .htaccess
    ├── index.php               ← Updated paths
    ├── images/
    ├── build/
    └── ...
```

---

## Quick Deploy Checklist

- [ ] `npm run build` completed locally
- [ ] `public/` contents uploaded to `public_html/`
- [ ] Everything else uploaded to `laravel/` outside `public_html/`
- [ ] `public_html/index.php` paths updated
- [ ] `.env` configured with production DB credentials
- [ ] `APP_KEY` generated
- [ ] Composer dependencies installed (`--no-dev`)
- [ ] Migrations run (`php artisan migrate --force`)
- [ ] Storage/cache permissions set (755/775)
- [ ] Config/routes/views cached
- [ ] Site loads at `https://om.saileshkandel.com.np`
