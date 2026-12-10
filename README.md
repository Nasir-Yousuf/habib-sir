<div align="center">

# 🌏 Bongo Tanbo Travels

**A Full-Stack Laravel 12 Travel Agency & Tour Booking Platform**

[![Live Website](https://img.shields.io/badge/Live_Website-Visit_Now-2ea44f?style=for-the-badge&logo=google-chrome&logoColor=white)](https://bongo-tanbo-travels.onrender.com)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![MySQL / TiDB](https://img.shields.io/badge/MySQL-TiDB_Cloud-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.pingcap.com/tidb-cloud/)

🌐 **Live Website:** [https://bongo-tanbo-travels.onrender.com](https://bongo-tanbo-travels.onrender.com)

</div>

---

## 📖 Overview

**Bongo Tanbo Travels** is a production-ready, 100% database-driven web platform for a **Bangladesh–Japan joint venture** tour operator. Built with **Laravel 12**, **Blade SSR**, **Bootstrap 5.3.3**, and **Vanilla JavaScript**, it powers a complete public travel storefront alongside a full-featured Admin CMS and Traveler Dashboard.

The application is connected to a **TiDB Cloud MySQL** cluster and configured for containerized deployment on **Render** (Nginx + PHP 8.2-FPM + OPcache) as well as Apache/cPanel shared hosting.

---

## 🌐 Live Demo & Portal Access

| Portal | URL | Details |
| :--- | :--- | :--- |
| **Live Website** | [https://bongo-tanbo-travels.onrender.com](https://bongo-tanbo-travels.onrender.com) | Public storefront, tour catalog, destinations, gallery & blog |
| **Admin Dashboard** | `/login` → `/admin/dashboard` | Email: `admin@bongotanbo.com` \| Password: `password` |
| **Customer Portal** | `/register` → `/my-bookings` | Register an account to book tours and manage/cancel inquiries |

---

## ✨ Key Features

### Public Storefront
- **Dynamic Hero & Search**: Database-driven hero carousel and live search bar (`GET /tours`) with destination, departure date, and slot filtering.
- **Tour Catalog & Detail Pages**: Filterable and sortable tour listings (`Latest`, `Price: Low to High`, `Price: High to Low`, `Duration: Longest`), rich itineraries, inclusions/exclusions, and interactive secondary image lightboxes.
- **Destinations, Gallery & Blog**: Dynamic destination guides, tag-filterable photo gallery (`/gallery`), and travel blog (`/blog`).
- **Traveler Dashboard**: Authenticated customers can view booking statuses and cancel `pending` inquiries online at `/my-bookings`.
- **Technical SEO**: Dynamic `robots.txt` and `sitemap.xml`, Open Graph & Twitter Card meta tags, and Schema.org JSON-LD (`TravelAgency`, `TouristTrip`, `TouristDestination`, `BlogPosting`, `BreadcrumbList`).

### Admin CMS (`/admin/*`)
- **Full CRUD Management**: Manage Tours (including multi-image galleries), Destinations, Categories, Blogs, Photo Galleries, Bookings, Messages, and Site Settings.
- **Centralized Cache Invalidation**: Powered by `App\Services\SiteCacheService` for instant updates across navigation, footers, and public pages.
- **Safe Exports & Uploads**: CSV booking exports with formula-injection neutralization and automatic cleanup of replaced/deleted storage files.

### Security & Performance
- **Security**: Bcrypt hashing (12 rounds), rate limiting (`throttle:5,1`) on auth/contact/booking routes, `EnsureAdminMiddleware` role protection, `SanitizeInputMiddleware`, CSRF protection, and HTTP security headers (`X-Frame-Options`, `X-Content-Type-Options`, `HSTS` in production, etc.).
- **Performance**: WebP-optimized imagery, `filemtime()` asset cache-busting, lazy-loaded images, Gzip compression, and PHP OPcache.

---

## 🛠️ Technology Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | Laravel 12 (PHP 8.2+) |
| **Database** | MySQL 8.0 Compatible (TiDB Cloud Serverless / Local MySQL) |
| **Templating** | Laravel Blade SSR |
| **Frontend** | Bootstrap 5.3.3, Custom CSS3 (`public/css/style.css`), Font Awesome 6.5.1, Vanilla JS ES6+ |
| **Deployment** | Docker (Alpine Linux, PHP 8.2-FPM, OPcache, Nginx) on Render / Apache `.htaccess` |

---

## 📦 Local Development Setup

### Prerequisites
- **PHP 8.2+** (with `pdo_mysql`, `pdo_sqlite`, `gd`, `mbstring`, `openssl`, `fileinfo`)
- **Composer 2.x**

### Installation
1. **Clone the repository**
   ```bash
   git clone https://github.com/Nasir-Yousuf/habib-sir.git
   cd habib-sir
   ```
2. **Install dependencies**
   ```bash
   composer install
   ```
3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `DB_CONNECTION=mysql` and your local MySQL or TiDB Cloud credentials in `.env`.
4. **Run migrations & seeders**
   ```bash
   php artisan migrate --seed
   ```
   Seeds the admin account (`admin@bongotanbo.com` / `password`), categories, destinations, tours with itineraries & images, blogs, gallery photos, and site settings.
5. **Link storage & start server**
   ```bash
   php artisan storage:link
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

---

## 🧪 Testing & Verification

Tests run in complete isolation using SQLite `:memory:` and `RefreshDatabase`:

```bash
php artisan test
```

Additional integrity checks:
```bash
php artisan route:list
php artisan view:cache
php artisan view:clear
```
