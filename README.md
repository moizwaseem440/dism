# 🎵 SOUND Group Entertainment Platform
## Complete Setup & Deployment Guide

---

## 📋 TECH STACK

| Layer     | Technology                        |
|-----------|-----------------------------------|
| Frontend  | HTML5, CSS3 (Custom), JavaScript  |
| Backend   | PHP 8.1+ (Pure PHP / Laravel-ready) |
| Database  | MySQL 8.0+                        |
| Server    | Apache (XAMPP) / Nginx            |
| Auth      | JWT (HS256)                       |
| Uploads   | Server filesystem                 |

---

## 🚀 QUICK START (XAMPP / Localhost)

### Step 1 – Install XAMPP
Download from https://www.apachefriends.org/
- Start **Apache** and **MySQL** from XAMPP Control Panel

### Step 2 – Copy Project Files
```
C:\xampp\htdocs\sound-platform\
├── index.html          ← Main SPA frontend
├── backend\
│   └── api.php         ← PHP REST API
├── public\
│   ├── css\style.css   ← Stylesheet
│   ├── js\app.js       ← JavaScript
│   └── uploads\        ← Media files (auto-create)
└── database\
    └── sound_platform.sql ← Database schema
```

### Step 3 – Create Database
Open **phpMyAdmin** → http://localhost/phpmyadmin
1. Click "New" → Name it `sound_platform` → Create
2. Click "Import" → Choose `database/sound_platform.sql` → Go

### Step 4 – Configure Backend
Edit `backend/api.php` lines 61–65:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sound_platform');
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password
```

### Step 5 – Create Upload Folders
```
public/
  uploads/
    music/
    videos/
    images/
    thumbnails/
```
Ensure Apache has write permissions to these folders.

### Step 6 – Apache .htaccess (for API routing)
Create `backend/.htaccess`:
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^(.*)$ api.php [QSA,L]
```

Create root `.htaccess`:
```apache
RewriteEngine On
RewriteBase /sound-platform/
Options -Indexes
```

### Step 7 – Open in Browser
```
http://localhost/sound-platform/index.html
```

---

## 🔐 DEFAULT CREDENTIALS

| Role  | Email                       | Password   |
|-------|-----------------------------|------------|
| Admin | admin@soundplatform.com     | Admin@1234 |
| Guest | (no login required)         | –          |
| User  | Register via the platform   | Your choice|

---

## 🌐 LARAVEL SETUP (Advanced)

### Install Laravel
```bash
composer create-project laravel/laravel sound-laravel
cd sound-laravel
```

### Install dependencies
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### Configure .env
```env
APP_NAME="SOUND Group Entertainment Platform"
DB_DATABASE=sound_platform
DB_USERNAME=root
DB_PASSWORD=
```

### Run migrations
```bash
php artisan migrate
php artisan db:seed
```

### Start dev server
```bash
php artisan serve
# → http://127.0.0.1:8000
```

---

## 🗂 FULL PROJECT STRUCTURE

```
sound-platform/
│
├── index.html                   # Main frontend SPA
│
├── backend/
│   ├── api.php                  # REST API router + all endpoints
│   └── .htaccess                # URL rewriting
│
├── public/
│   ├── css/
│   │   └── style.css            # Complete stylesheet
│   ├── js/
│   │   └── app.js               # App logic + Admin module
│   └── uploads/
│       ├── music/               # Audio files
│       ├── videos/              # Video files
│       ├── images/              # Cover art
│       └── thumbnails/          # Video thumbnails
│
└── database/
    └── sound_platform.sql       # Full MySQL schema + seed data
```

---

## 🔌 REST API REFERENCE

### Base URL: `http://localhost/sound-platform/backend/`

#### Auth
| Method | Endpoint           | Auth    | Description     |
|--------|--------------------|---------|-----------------|
| POST   | /auth/register     | No      | Register user   |
| POST   | /auth/login        | No      | Login, get JWT  |
| GET    | /auth/me           | Bearer  | Current user    |

#### Music
| Method | Endpoint       | Auth    | Description             |
|--------|----------------|---------|-------------------------|
| GET    | /music         | No      | List (filter/paginate)  |
| GET    | /music/{id}    | No      | Get single track        |
| POST   | /music         | Admin   | Create (multipart form) |
| PUT    | /music/{id}    | Admin   | Update                  |
| DELETE | /music/{id}    | Admin   | Delete                  |

#### Videos
| Method | Endpoint       | Auth    | Description    |
|--------|----------------|---------|----------------|
| GET    | /videos        | No      | List videos    |
| GET    | /videos/{id}   | No      | Single video   |
| POST   | /videos        | Admin   | Upload video   |
| PUT    | /videos/{id}   | Admin   | Update         |
| DELETE | /videos/{id}   | Admin   | Delete         |

#### Interaction
| Method | Endpoint      | Auth   | Description         |
|--------|---------------|--------|---------------------|
| POST   | /ratings      | User   | Rate (1-5 stars)    |
| POST   | /reviews      | User   | Post review         |
| DELETE | /reviews/{id} | User   | Delete own review   |
| GET    | /search?q=    | No     | Global search       |
| POST   | /favorites    | User   | Toggle favorite     |
| GET    | /favorites    | User   | List favorites      |

#### Admin
| Method | Endpoint      | Auth  | Description   |
|--------|---------------|-------|---------------|
| GET    | /users        | Admin | All users     |
| PUT    | /users/{id}   | Admin | Block/edit    |
| DELETE | /users/{id}   | Admin | Delete user   |

---

## 📊 QUERY PARAMETERS (Music/Videos)

```
GET /music?genre=Pop&language=Urdu&year=2022&sort=popular&page=1&per_page=20
GET /videos?type=music_video&genre=Folk&q=pasoori
```

---

## 🎨 UI FEATURES

- ✅ **Dark/Light Mode** toggle (persisted in localStorage)
- ✅ **Music Player Bar** (bottom) with progress simulation
- ✅ **Video + Music Cards** with NEW / FEATURED badges
- ✅ **Star Rating** (1–5, interactive)
- ✅ **Favorites** system with heart toggle
- ✅ **Reviews** with user display
- ✅ **Search Autocomplete** dropdown
- ✅ **Advanced Filters** (Genre, Language, Year, Type)
- ✅ **Admin Dashboard** with full CRUD
- ✅ **Trending Section** by play/view count
- ✅ **Toast Notifications** (4 types)
- ✅ **Animated Hero** with music visualizer
- ✅ **Responsive** (mobile-first)
- ✅ **SPA Router** with hash-based navigation

---

## 🔒 SECURITY FEATURES

| Feature              | Implementation                              |
|----------------------|---------------------------------------------|
| SQL Injection        | PDO prepared statements (never string concat) |
| XSS                  | `htmlspecialchars()` on all output          |
| CSRF                 | JWT stateless (no cookie sessions)          |
| File Upload          | MIME validation via `finfo`, size limits    |
| Password Hashing     | bcrypt (cost=12)                            |
| Auth                 | JWT HS256 with expiry                       |
| Admin Routes         | `requireAdmin()` middleware on all admin APIs |
| Input Validation     | Server-side + client-side both              |

---

## 🧪 MANUAL TEST CHECKLIST

### Guest
- [ ] Browse home page, music, videos
- [ ] Search autocomplete works
- [ ] Filter by genre/language/year
- [ ] Trending page shows sorted content
- [ ] Cannot rate or review (redirected to login)

### Registered User
- [ ] Register with valid data
- [ ] Login with credentials
- [ ] Play music (player bar appears)
- [ ] Add/remove favorites ♥
- [ ] Rate content (1-5 stars)
- [ ] Write and submit review
- [ ] View profile with stats
- [ ] Dark/Light mode toggle

### Admin
- [ ] Login as admin@soundplatform.com / Admin@1234
- [ ] Access admin panel (⚙ icon in nav)
- [ ] View dashboard stats
- [ ] Add new music (form + validation)
- [ ] Edit existing music
- [ ] Delete music
- [ ] Manage videos (add/edit/delete)
- [ ] View all users
- [ ] Delete/block user
- [ ] Moderate reviews (approve/delete)
- [ ] View artists list

---

## 💡 KNOWN DEMO LIMITATIONS

Since this is a frontend-only SPA demo (no actual server running):
- Audio/Video playback uses simulated progress (no real files)
- File uploads show UI flow but don't persist to disk
- Data resets on page refresh (localStorage only)
- Connect `backend/api.php` to a live MySQL + Apache for full persistence

---

## 📞 SUPPORT

Platform: **SOUND Group Entertainment**
Stack: PHP 8.1 | MySQL 8 | Vanilla JS | Custom CSS
Version: 1.0.0 | © 2024
