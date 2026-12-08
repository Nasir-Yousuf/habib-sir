# Bongo Tanbo Travels — Full-Stack Laravel 12 Web Platform

A production-ready, 100% database-driven travel agency web application for **Bongo Tanbo Travels** ([bongotanbotravels.com](https://bongotanbotravels.com/)), the premier **Bangladesh–Japan joint venture** tour operator.

Built using **Laravel 12**, **Blade SSR**, **Bootstrap 5.3.3**, **Vanilla JavaScript**, and connected to a remote **TiDB Cloud MySQL cluster**, with automated Docker deployment on **Render** and `.htaccess` support for Apache/cPanel shared hosting.

---

## 🌟 Live Demo & Credentials

- **Live URL**: [https://bongo-tanbo-travels.onrender.com](https://bongo-tanbo-travels.onrender.com)
- **Sign In Portal**: `/login`
  - **Admin Email**: `admin@bongotanbo.com`
  - **Admin Password**: `password`
- **Customer Portal**: Register at `/register` and manage bookings at `/my-bookings`.

---

## 🛠️ Complete Implementation, Bug Fixes & Optimization Plan

Before final delivery, the entire codebase underwent a full audit and upgrade across six areas:

### 1. Bug Fixes Implemented
- **Hero Search Bar Fix ([`public/js/main.js`](public/js/main.js))**: Removed leftover prototype JavaScript that hijacked `#heroBookingForm` with `e.preventDefault()` and a fake `alert()`, enabling real `GET /tours?...` search filtering with preserved `departure_date` and `slot`.
- **Traveler Dashboard Fix ([`resources/views/pages/public/my-bookings.blade.php`](resources/views/pages/public/my-bookings.blade.php))**: Fixed an unclosed `<!-- @endsection -->` HTML comment that hid the page footer/scripts, replaced the missing `banner1.webp` background with `kaptai-lake.webp`, and added an online **Cancel Inquiry** action for `pending` bookings.
- **Customer Login Redirect Fix ([`app/Http/Controllers/Auth/LoginController.php`](app/Http/Controllers/Auth/LoginController.php))**: Fixed `showLoginForm()` so already-authenticated `customer` users redirect to `/` instead of `/admin/dashboard` (eliminating a `403 Forbidden` error).
- **Nullable Booking Input Crash Fix ([`app/Http/Controllers/Public/BookingController.php`](app/Http/Controllers/Public/BookingController.php))**: Applied safe fallback defaults (`Flexible Schedule`, `1` adult, `0` children) when optional inputs are null/empty so `NOT NULL` database columns never fail.
- **Tour Catalog Sorting UI ([`resources/views/pages/public/tours/index.blade.php`](resources/views/pages/public/tours/index.blade.php))**: Exposed the missing **Sort By** dropdown (`Latest`, `Price: Low to High`, `Price: High to Low`, `Duration: Longest`) wired to `Public\TourController@index`.
- **Admin Routes & CRUD Stability ([`routes/web.php`](routes/web.php), [`Admin\TourController.php`](app/Http/Controllers/Admin/TourController.php), [`SiteCacheService.php`](app/Services/SiteCacheService.php))**:
  - Excluded non-existent `admin.tours.show` route via `->except(['show'])`.
  - Added automatic unique slug generation (`SiteCacheService::uniqueSlug()`) across Tours, Destinations, Categories, and Blogs to prevent duplicate-slug `500` SQL errors.
  - Fixed tour updates so clearing `inclusions` / `exclusions` saves `[]` instead of retaining stale items, invalidated old-slug caches on rename, and cleaned up replaced/deleted upload files from `storage/app/public/`.
  - Preserved `old()` values and escaped `<textarea>` content properly in Tour create/edit forms.
  - Added CSV formula-injection neutralization (`=`, `+`, `-`, `@`) in booking CSV exports and fixed the `is_read` Reset button condition in Admin Messages.
- **Flash Alerts & Layout Spacing ([`alert.blade.php`](resources/views/components/alert.blade.php), [`public.blade.php`](resources/views/layouts/public.blade.php))**: Added `info`/`warning` flash banner rendering (fixing logout notifications) and removed the permanent 16px blank top gap above the hero when no alerts exist.

### 2. 100% Database-Driven CMS Architecture
Every major public section and unused schema table is now powered by MySQL (`bongotanbo_db`) with centralized cache invalidation (`App\Services\SiteCacheService`):
- **Dynamic Photo Gallery (`galleries` table)**: Seeded via `GallerySeeder`, rendered dynamically on `/gallery` with tag filter pills & lightbox preview, and managed in `/admin/galleries`.
- **Tour Secondary Gallery (`tour_images` table)**: Seeded via `TourSeeder`, displayed as an interactive lightbox gallery on `/tours/{slug}`, and managed with multi-file upload/delete in `/admin/tours/{id}/edit`.
- **Site & Office Settings (`site_settings` table)**: Seeded via `SiteSettingSeeder`, cached via `SiteSetting::allCached()`, shared across header, footer, WhatsApp pill, About, Contact, and Vouchers, and editable live in `/admin/settings`.
- **Travel Blog CMS (`blogs` table)**: Added full Admin Blog CRUD (`/admin/blogs`) with image upload and publish toggle.
- **Dynamic Navigation, Hero & Search Bar**: Navbar & mobile drawer Tour Categories (`$navCategories`), Hero Carousel featured slides (`$destinations`), and Hero Search Destination options (`$navDestinations`) pull directly from the database; "Popular in Bangladesh" collage cards route to filtered `/tours?...` views.

### 3. Dead Code Removal & Speed Optimization
- **Removed Bloat**: Deleted leftover static prototype (`index.html`, root `css/`, `js/`, `assets/`), reference `php-home-work (Sample)/`, unused `welcome.blade.php`, unused Tailwind/Vite boilerplate (`package.json`, `vite.config.js`, `resources/css/`, `resources/js/`, `public/build/`), orphaned upload files, and 12 unused images.
- **WebP Image Compression**: Converted oversized PNGs (`sundorbon.png` 1.93 MB, `bg-pattern.png` 1.32 MB, `tea-garden.png` 1.30 MB, `kaptai-lake.png` 992 KB) to optimized `.webp` files — cutting homepage image payload by **~4.77 MB (>85%)**.
- **Asset & Server Optimization**:
  - Dropped redundant Bootstrap Icons CDN and unused `Open Sans` Google Font request.
  - Added `filemtime()` cache-busting on `public/css/style.css` and `public/js/main.js`, plus `loading="lazy"`, `decoding="async"`, explicit `width`/`height` attributes, and `fetchpriority="high"` on the hero LCP image.
  - Enabled Apache `mod_deflate` (Gzip) & `mod_expires` (30-day asset caching) in [`public/.htaccess`](public/.htaccess), complementing Nginx Gzip + PHP OPcache in [`Dockerfile`](Dockerfile) (streamlined without Node.js/npm).

### 4. Technical & Structured-Data SEO
- Removed static `public/robots.txt` so [`SitemapController@robots`](app/Http/Controllers/Public/SitemapController.php) serves dynamic directives (`Disallow: /admin/`, `/login`, `/register`, `/my-bookings`, `Sitemap: .../sitemap.xml`).
- Added `meta_robots` (`noindex, nofollow` on auth & private traveler pages), `og:site_name`, `og:locale`, and **Twitter Card** meta tags in [`layouts/public.blade.php`](resources/views/layouts/public.blade.php).
- Added safe `@json(...)` **Schema.org JSON-LD** markup across pages:
  - **Homepage**: `TravelAgency` + `WebSite` (`SearchAction`)
  - **Tour Detail**: `TouristTrip` + `Offer` + `BreadcrumbList`
  - **Destination Detail**: `TouristDestination` + `BreadcrumbList`
  - **Blog Post**: `BlogPosting` + `BreadcrumbList`

---

## 🔒 Security Architecture

- **Bcrypt Password Hashing**: 12 rounds via Laravel `'password' => 'hashed'` (no pre-filled passwords on `/login`).
- **Anti-Brute Force & Anti-Spam Rate Limiting**: `throttle:5,1` on `/login`, `/register`, `/contact`, and `/bookings`.
- **HTTP Security Headers Middleware**: `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `X-XSS-Protection: 1; mode=block`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, and `HSTS` in production.
- **XSS Sanitization & CSRF Protection**: `SanitizeInputMiddleware` + `@csrf` tokens on all state-changing forms + CSV formula-injection escaping.
- **Role-Based Authorization**: `EnsureAdminMiddleware` restricts `/admin/*` to `role === 'admin'` (HTTP `403` otherwise).
- **Isolated Test Configuration**: [`phpunit.xml`](phpunit.xml) runs against in-memory SQLite (`:memory:`) with zero live credentials tracked in Git.

---

## 🛠️ Technology Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | Laravel 12 (PHP 8.2+) |
| **Database** | MySQL 8.0 Compatible (TiDB Cloud Serverless Cluster / Local MySQL) |
| **Templating Engine** | Laravel Blade SSR |
| **Frontend Styling** | Bootstrap 5.3.3, Custom CSS3 (`public/css/style.css`), Font Awesome 6.5.1 |
| **Client Interactivity** | Vanilla JavaScript ES6+ (`public/js/main.js`) |
| **Containerization & Hosting** | Docker (Alpine Linux, PHP 8.2-FPM, OPcache, Nginx) on Render / Apache `.htaccess` |

---

## 📦 Local Development Setup

### Prerequisites
- PHP 8.2+ (with `pdo_mysql`, `pdo_sqlite`, `gd`, `mbstring`, `openssl`, `fileinfo`)
- Composer 2.x

### Installation Steps
1. **Clone the Repository**:
   ```bash
   git clone https://github.com/Nasir-Yousuf/habib-sir.git
   cd habib-sir
   ```
2. **Install PHP Dependencies**:
   ```bash
   composer install
   ```
3. **Environment Setup**:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Configure `DB_CONNECTION=mysql` and your local MySQL or TiDB Cloud credentials inside `.env`.
4. **Run Migrations & Seeders**:
   ```bash
   php artisan migrate --seed
   ```
   This seeds the admin account (`admin@bongotanbo.com` / `password`), 11 categories, 7 destinations, 8 tours with itineraries & secondary images, 4 blogs, 12 gallery photos, and site settings.
5. **Link Public Storage**:
   ```bash
   php artisan storage:link
   ```
6. **Start Local Server**:
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

---

## 🧪 Automated Testing & Verification

Tests run in complete isolation using SQLite `:memory:` + `RefreshDatabase` (never touching the live database):

```bash
php artisan test
```

Additional integrity checks:
```bash
php artisan route:list
php artisan view:cache
php artisan view:clear
```
