# SOUND Platform – Database Setup Guide

## Step 1: Import the Database

Open phpMyAdmin (or MySQL CLI) and run:

```sql
CREATE DATABASE sound_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then import the SQL file:
```
database/sound_platform.sql
```

---

## Step 2: Configure DB Credentials

Open `backend/api.php` and update these 4 lines at the top of the config section:

```php
define('DB_HOST', 'localhost');       // Your MySQL host
define('DB_NAME', 'sound_platform'); // Your database name
define('DB_USER', 'root');            // Your MySQL username
define('DB_PASS', '');                // Your MySQL password
```

---

## Step 3: Create Admin User

After importing the DB, insert your admin user:

```sql
-- First find the admin role ID
SELECT id FROM roles WHERE slug = 'admin';

-- Insert admin (replace password hash below)
INSERT INTO users (role_id, name, username, email, password, email_verified_at)
VALUES (
  1,
  'SOUND Admin',
  'admin',
  'admin@soundplatform.com',
  '$2y$12$REPLACE_WITH_BCRYPT_HASH',
  NOW()
);
```

To generate the bcrypt hash for `Admin@1234`, run this PHP snippet:
```php
<?php echo password_hash('Admin@1234', PASSWORD_BCRYPT, ['cost' => 12]);
```

Or use the registration form — then manually update `role_id = 1` in the users table.

---

## Step 4: Configure Upload Folders

Make sure these folders exist and are writable by the web server:

```
public/uploads/music/
public/uploads/videos/
public/uploads/images/
public/uploads/thumbnails/
```

```bash
mkdir -p public/uploads/{music,videos,images,thumbnails}
chmod -R 775 public/uploads/
```

---

## Step 5: Web Server Setup

### Apache (XAMPP / WAMP / cPanel)
Place your project folder inside `htdocs/` or `www/`.
Access via: `http://localhost/sound-platform/`

### Apache `.htaccess` for clean API routing
Create `backend/.htaccess`:
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^(.*)$ api.php/$1 [QSA,L]
```

### Nginx
```nginx
location /backend/ {
    try_files $uri $uri/ /backend/api.php$is_args$args;
}
```

---

## Step 6: Verify the Connection

Visit in your browser:
```
http://localhost/sound-platform/backend/api.php/music
```

You should see JSON like:
```json
{"status":"ok","data":{"items":[],"total":0,...}}
```

If you see `{"status":"error","message":"..."}` — check your DB credentials in Step 2.

---

## How the Dynamic App Works

| Before (Static)                          | After (Dynamic)                          |
|------------------------------------------|------------------------------------------|
| Data hardcoded in `App.data.music[]`     | Fetched from MySQL via `backend/api.php` |
| Admin changes lost on page refresh       | Admin saves to database permanently      |
| Login stored in `localStorage` only      | Login uses JWT token + real DB users     |
| Favorites lost on refresh                | Favorites saved per user in DB           |
| Search over local array                  | Full-text search on DB with SQL LIKE     |
| Play count never updates                 | DB increments `play_count` on each play  |

---

## API Endpoints Summary

| Method | Endpoint             | Description              |
|--------|----------------------|--------------------------|
| POST   | `/auth/register`     | Create new account       |
| POST   | `/auth/login`        | Login, receive JWT token |
| GET    | `/music`             | List music (filterable)  |
| GET    | `/music/{id}`        | Get single track         |
| POST   | `/music`             | Upload new track (admin) |
| PUT    | `/music/{id}`        | Edit track (admin)       |
| DELETE | `/music/{id}`        | Delete track (admin)     |
| GET    | `/videos`            | List videos              |
| GET    | `/search?q=...`      | Global search            |
| GET    | `/favorites`         | User's favorites         |
| POST   | `/favorites`         | Toggle favorite          |
| GET    | `/users`             | All users (admin)        |

---

## Troubleshooting

**CORS errors in browser console:**
Add this to Apache config or `.htaccess`:
```apache
Header set Access-Control-Allow-Origin "*"
```
(Already handled in `api.php` — just make sure `mod_headers` is enabled)

**`Class "PDO" not found`:**
Enable `pdo_mysql` in your `php.ini`:
```ini
extension=pdo_mysql
```

**Files not uploading:**
Check `upload_max_filesize` and `post_max_size` in `php.ini`:
```ini
upload_max_filesize = 500M
post_max_size = 500M
```
