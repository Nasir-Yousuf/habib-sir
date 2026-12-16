<div align="center">

# 🌏 Bongo Tanbo Travels

**A Full-Stack Laravel 12 Travel Agency, AI Concierge & CMS Platform**

[![Live Website](https://img.shields.io/badge/Live_Demo-Visit_Platform-2ea44f?style=for-the-badge&logo=google-chrome&logoColor=white)](https://bongo-tanbo-travels.onrender.com)
[![PageSpeed Mobile](https://img.shields.io/badge/PageSpeed_Mobile-100%2F100-0cce6b?style=for-the-badge&logo=lighthouse&logoColor=white)](#-performance--core-web-vitals-100100)
[![PageSpeed Desktop](https://img.shields.io/badge/PageSpeed_Desktop-100%2F100-0cce6b?style=for-the-badge&logo=lighthouse&logoColor=white)](#-performance--core-web-vitals-100100)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Bootstrap 5.3.3](https://img.shields.io/badge/Bootstrap-5.3.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![TiDB Cloud MySQL](https://img.shields.io/badge/MySQL-TiDB_Cloud-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.pingcap.com/tidb-cloud/)

🌐 **Live Production Deployment:** [https://bongo-tanbo-travels.onrender.com](https://bongo-tanbo-travels.onrender.com)

</div>

---

## 📖 Executive Overview

**Bongo Tanbo Travels** is a production-ready, 100% database-driven web platform engineered for a **Bangladesh–Japan joint venture** tour operator with offices in **Dhaka, Bangladesh** and **Fukuoka, Japan**.

Built with **Laravel 12**, **Blade Server-Side Rendering (SSR)**, **Bootstrap 5.3.3**, and **Vanilla ES6+ JavaScript**, the platform replaces a legacy storefront (`bongotanbotravels.com`) with a high-speed, SEO-first travel portal featuring:

- A dynamic public travel storefront (tours, destinations, 8-division / 64-district Bangladesh explorer, services, tour archives, photo gallery folders, blog, FAQ, and tailor-made tour requests).
- A **Gemini-powered Travel AI Assistant** (`TravelAiService`) grounded in live database catalog data with automatic model fallback and persistent conversation history.
- A **Traveler Dashboard** (`/my-bookings`) with online cancellation and printable booking vouchers.
- A **16-module Admin CMS** (`/admin/*`) with instant cache invalidation, drag-and-drop category ordering, client-side upload compression, and safe CSV exports.
- **100 / 100** Google PageSpeed Insights scores across **Performance, Accessibility, Best Practices, and SEO** on both **Mobile and Desktop**.

---

## ⚡ Performance & Core Web Vitals (100/100)

The platform was engineered and tuned to achieve perfect **100 / 100** scores across all four Lighthouse categories—plus **2 / 2 Agentic Browsing**—on both Mobile and Desktop in Google PageSpeed Insights.

### PageSpeed Insights Proof (`bongo-tanbo-travels.onrender.com`)

<table>
  <tr>
    <th width="50%">📱 Mobile Report — 100 / 100 Across All Metrics</th>
    <th width="50%">🖥️ Desktop Report — 100 / 100 Across All Metrics</th>
  </tr>
  <tr>
    <td align="center">
      <img src="docs/images/pagespeed-mobile-100.jpg" alt="Google PageSpeed Insights Mobile 100/100 Report for Bongo Tanbo Travels" width="100%">
    </td>
    <td align="center">
      <img src="docs/images/pagespeed-desktop-100.jpg" alt="Google PageSpeed Insights Desktop 100/100 Report for Bongo Tanbo Travels" width="100%">
    </td>
  </tr>
</table>

### Legacy Site vs. Rebuilt Platform Benchmark

| Audit Category | Legacy Site (`bongotanbotravels.com`) Mobile / Desktop | Rebuilt Platform (`bongo-tanbo-travels.onrender.com`) Mobile / Desktop | Net Improvement |
| :--- | :---: | :---: | :---: |
| **Performance** | `54` / `83` | **`100`** / **`100`** | **+46 Mobile / +17 Desktop** |
| **Accessibility** | `78` / `79` | **`100`** / **`100`** | **+22 Mobile / +21 Desktop** |
| **Best Practices** | `96` / `96` | **`100`** / **`100`** | **+4 Mobile / +4 Desktop** |
| **SEO** | `85` / `85` | **`100`** / **`100`** | **+15 Mobile / +15 Desktop** |
| **Agentic Browsing** | `0/2` / `1/2` | **`2/2`** / **`2/2`** | **Full Compliance** |

### Why It Performs So Well

1. **Zero-Hydration Blade SSR Architecture**:
   - Pages ship 100% pre-rendered HTML on the initial response with deferred Vanilla ES6+ JavaScript (`public/js/main.min.js`)—avoiding heavy SPA runtime bundles and client hydration delays on mobile networks.
2. **Critical Rendering Path & Purged Synchronous CSS**:
   - Public views load a purged, synchronous `public/css/bootstrap-public.min.css` alongside minified `public/css/style.min.css`, while full `bootstrap.min.css` remains isolated to Admin/Auth screens.
   - Route-specific preloader animations (`v2`–`v9`) are split out into `public/css/preloader-variants.min.css` and loaded only on subpages so the homepage never parses unused keyframe CSS.
3. **Non-Blocking Fonts & Icon Delivery**:
   - Primary display/body fonts (`Outfit` + `Nunito`) load asynchronously (`media="print"` → `all`), secondary decorative fonts (`Playfair Display`, `Prompt`, `Seaweed Script`) and Font Awesome 6.5.1 defer until `window.load`, `@font-face` declarations enforce `font-display: swap`, and `Noto Sans Bengali` loads conditionally when Bengali translation (`googtrans`) is active (otherwise only a tiny glyph subset is fetched).
4. **Responsive WebP Media Pipeline & LCP Optimization**:
   - `App\Services\SiteCacheService` resolves responsive `srcset`/`sizes` tiers (`640w`, `768w`, `960w`, `1280w`, `1440w`, `1920w` for hero slides; `400w` for tour cards; `64w`/`128w` for logos; `public/assets/images/optimized/` for section backgrounds).
   - The active first hero slide uses `<link rel="preload" as="image" imagesrcset="..." fetchpriority="high">` in `<head>`, `decoding="sync"`, and `img.decode()` preloader dismissal capped at 450ms so LCP paints immediately without blocking.
5. **Zero Forced Reflows & Minimal Layout Shift (CLS)**:
   - Explicit `width`/`height` attributes on images, locked form-control heights on the floating booking bar, removal of eager `DOMContentLoaded` viewport measurements, and batched DOM creation for custom dropdowns via `DocumentFragment` + `requestAnimationFrame`.
6. **Multi-Layer Caching & Tuned Docker Delivery**:
   - `SiteCacheService` + `Cache::remember` cache homepage tours, categories, destinations, blogs, divisions, FAQs, partners, CMS sections, site settings, and `sitemap.xml` with granular per-entity invalidation; `AppServiceProvider` memoizes shared view data once per request.
   - `Dockerfile` compiles PHP 8.2-FPM with **OPcache** (`validate_timestamps=0`, 128 MB memory) and `docker/nginx.conf` enables **Gzip** compression, tuned FastCGI buffers, and `Cache-Control: public, max-age=2592000, immutable` for `filemtime()`-busted assets.

---

## 🌐 Live Demo & Portal Access

| Portal | Route / URL | Access & Capabilities |
| :--- | :--- | :--- |
| **Public Storefront** | [https://bongo-tanbo-travels.onrender.com](https://bongo-tanbo-travels.onrender.com) | Hero destination showcase, tour filtering, Travel AI, divisions explorer, blog, gallery & contact |
| **Admin Dashboard** | `/login` → `/admin/dashboard` | Demo admin account: `admin@bongotanbo.com` / `password` (plus optional reviewer demo access via `DEMO_ADMIN_LOGIN`) |
| **Traveler Portal** | `/register` → `/my-bookings` | Track booking inquiry status, cancel `pending` bookings, and print/save official tour vouchers |

---

## ✨ Implemented Features

### Public Storefront & Traveler Experience
- **Dynamic Hero Carousel & Booking Filter**: Database-driven featured destination slides with bottom-locked CTA stability across viewports, paired with a live search bar (`GET /tours`) filtering by destination, duration buckets (`1–3`, `4–6`, `7–9`, `10–11`, `12+` days), departure date calendar, and time slot.
- **Tour Catalog & Rich Detail Pages (`/tours`, `/tours/{slug}`)**: Multi-parameter filtering, sorting (`Latest`, `Price: Low to High`, `Price: High to Low`, `Duration: Longest`), day-by-day expandable itineraries, inclusions/exclusions, secondary gallery lightbox, dynamic Google Maps embed, related tours, and sticky inquiry form with live price estimation.
- **Bangladesh & Japan Showcase Modules**: Dedicated **About Bangladesh** (`/about-bangladesh`), **About Japan** (`/about-japan`), **Bangladesh Divisions & 64 Districts** (`/tourist-attractions/{division}`), **About Partners** (`/about-partners`), **Services** (`/services`), **Tour Archive** (`/archive`), **Folder-Based Photo Gallery** (`/gallery`, `/gallery/folder/{id}`), **Travel Blog** (`/blog`), **FAQ** (`/faq`), and **Tailor-Made Package Builder** (`/tailor-made-package`).
- **Gemini Travel AI Assistant (`POST /travel-ai/ask`)**: Context-aware floating concierge grounded in live DB tours, destinations, divisions, services, and FAQs (`TravelAiService`), supporting multi-model failover, keyword fallback when no API key is present, persistent DB chat history (`travel_ai_messages`) for signed-in users, and server-session history for guests.
- **Multi-Language Switcher (`EN / বাংলা / 日本語`)**: Google Translate integration with custom cookie normalization across subdomains, hidden Google toolbar chrome, and conditional Bengali font loading.
- **Traveler Account Lifecycle**: Registration with email verification, password reset links, case-insensitive login, inquiry ownership, online cancellation (`pending` status), and print-ready tour vouchers (`/bookings/{reference}/voucher`).

### Admin CMS (`/admin/*`)
- **16 Dedicated Admin Controllers**: Manage **Tours** (with multi-image galleries & dynamic itineraries), **Destinations**, **Categories** (including drag-and-drop sort reordering), **Blogs**, **Galleries** & **Gallery Folders**, **Services**, **Archives** (with archive galleries), **FAQs**, **Partners**, **Divisions & Districts**, **Homepage/Subpage CMS Sections**, **Site Settings**, **Booking Inquiries**, and **Contact Messages**.
- **Operational Tooling**: Styled Bootstrap confirmation modals across all destructive actions, client-side image compression before multipart upload (`layouts/admin.blade.php`), automatic storage cleanup (local `public` disk or S3/Cloudflare R2 via `SiteCacheService::storeMediaFile`), formula-injection-safe CSV booking exports with UTF-8 BOM, and one-click global cache reset.

### Security & Technical SEO
- **Hardened HTTP & Input Pipeline**:
  - `SecurityHeadersMiddleware`: Per-request cryptographic **CSP nonces** with `'strict-dynamic'`, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, `Cross-Origin-Opener-Policy: same-origin-allow-popups`, and production `HSTS`.
  - `SanitizeInputMiddleware`: Strips dangerous HTML/script payloads (`<script>`, `<iframe>`, inline `on*` handlers, `javascript:` URIs) while preserving plain user text.
  - Role-gated admin middleware (`EnsureAdminMiddleware`), `BCRYPT_ROUNDS=12`, CSRF protection, honeypot fields, and route rate limiting (`throttle:5,1` on auth/forms, `throttle:20,1` on Travel AI).
- **Technical SEO**: Server-rendered semantic HTML, dynamic `sitemap.xml` & `robots.txt` (`SitemapController`), canonical URLs, Open Graph & Twitter Card tags, and Schema.org JSON-LD (`TravelAgency`, `WebSite`, `TouristTrip`, `TouristDestination`, `BlogPosting`, `BreadcrumbList`).

---

## 📁 Project Structure

```text
habib-sir/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Public/                  # 14 controllers (Home, Tour, Destination, About, Archive, Blog, Booking, Contact, Gallery, Service, Sitemap, TailorMade, TouristAttraction, TravelAi)
│   │   │   ├── Admin/                   # 16 controllers (Dashboard, Tour, Destination, Category, Blog, Gallery, GalleryFolder, Service, Archive, Faq, Partner, Cms, Division, Booking, Message, Setting)
│   │   │   └── Auth/                    # 5 controllers (Login, Register, ForgotPassword, ResetPassword, EmailVerification)
│   │   ├── Middleware/                  # EnsureAdminMiddleware, SanitizeInputMiddleware, SecurityHeadersMiddleware
│   │   └── Requests/                    # BookingStoreRequest, ContactStoreRequest, TourStoreRequest
│   ├── Mail/                            # BookingReceivedMail, BookingStatusUpdatedMail, ContactInquiryMail
│   ├── Models/                          # 19 Eloquent models (Tour, TourItinerary, TourImage, Destination, Category, Booking, ContactMessage, Blog, Gallery, GalleryFolder, Service, Archive, Faq, Partner, CmsSection, Division, TravelAiMessage, SiteSetting, User)
│   ├── Providers/AppServiceProvider.php # HTTPS enforcement & request-memoized cached View composers
│   └── Services/
│       ├── SiteCacheService.php         # Centralized cache invalidation, responsive WebP/asset resolvers, S3/local media disk helpers
│       └── TravelAiService.php          # Gemini API client, live DB grounding & offline fallback engine
├── bootstrap/app.php                    # Routing, trusted proxies, cookie encryption exceptions (googtrans), global middleware
├── config/                              # Laravel framework, filesystem (public + S3/R2), mail, and Gemini service config
├── database/
│   ├── migrations/                      # 31 schema & data-optimization migrations
│   └── seeders/                         # 14 domain seeders + DatabaseSeeder (Admin, Categories, Destinations, Tours, Blogs, Galleries, Folders, Services, Archives, FAQs, Partners, Divisions, CMS, SiteSettings)
├── docker/
│   ├── nginx.conf                       # Gzip, 30-day static caching, tuned FastCGI buffers
│   └── entrypoint.sh                    # Dynamic $PORT binding, migration execution, cache warmup, PHP-FPM + Nginx startup
├── docs/
│   ├── images/                          # Verified PageSpeed Insights 100/100 Mobile & Desktop proof screenshots
│   └── *.md                             # Architecture, DB Schema, Route Map, Folder Structure, Audit & Progress guides
├── public/
│   ├── assets/images/                   # WebP photography + responsive/ & optimized/ image tiers
│   ├── css/                             # bootstrap-public.min.css, bootstrap.min.css, style.css, style.min.css, preloader-variants(.min).css
│   ├── js/                              # bootstrap.bundle.min.js, main.js, main.min.js
│   └── .htaccess                        # Apache fallback (mod_deflate, mod_expires, security headers)
├── resources/views/
│   ├── layouts/                         # public.blade.php, admin.blade.php
│   ├── components/                      # header, footer, mobile-drawer, booking-filter, search-modal, tour-card, travel-ai, preloader, nav-loader, alert, whatsapp-pill
│   ├── emails/                          # Transactional email templates
│   ├── errors/                          # Custom 403, 404, 419, 500 pages
│   └── pages/
│       ├── public/                      # Home, About/Bangladesh/Japan/Partners, Tours, Destinations, Attractions, Services, Archive, Gallery, Blog, Tailor-Made, Contact, FAQ, My Bookings, Voucher, Legal, Sitemap
│       ├── admin/                       # Dashboard & 14 CMS management views
│       └── auth/                        # Login, Reviewer Admin Demo, Register, Verify Email, Forgot/Reset Password
├── routes/web.php                       # Public, Auth, Traveler & Admin route definitions
├── tests/Feature/
│   ├── PublicAndAdminTest.php           # End-to-end public, auth, SEO, optimization & admin CMS feature tests
│   └── AuditRemediationTest.php         # Security, validation, snapshot integrity, Travel AI & resilience tests
├── Dockerfile & render.yaml             # Production Alpine PHP 8.2-FPM + Nginx container & Render Blueprint
├── composer.json & phpunit.xml          # PHP dependencies & isolated SQLite :memory: test configuration
└── README.md
```

---

## 🏗️ Architecture & Request Lifecycle

```mermaid
flowchart TD
    Client["Browser (HTML5 / CSS3 / Vanilla ES6+ JS)"]
    WebServer["Nginx + PHP 8.2-FPM (OPcache + Gzip)"]
    Middleware["Middleware (TrustProxies, SecurityHeaders + CSP Nonce, SanitizeInput, CSRF)"]
    Router["routes/web.php"]
    Controllers["Public / Auth / Admin Controllers"]
    CacheLayer["SiteCacheService & Cache::remember"]
    Database[("TiDB Cloud MySQL / Local MySQL")]
    Blade["Laravel Blade SSR Engine"]

    Client -->|HTTPS Request| WebServer
    WebServer --> Middleware
    Middleware --> Router
    Router --> Controllers
    Controllers <--> CacheLayer
    CacheLayer <--> Database
    Controllers -->|View Data| Blade
    Blade -->|100% Pre-Rendered HTML| Client
```

When an administrator creates, updates, or deletes any record in `/admin/*`, the controller invokes the corresponding `SiteCacheService::forget*()` method so navigation menus, sitemaps, Travel AI context, and public pages refresh immediately without manual cache flushing.

---

## 🛠️ Technology Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | Laravel 12 (`laravel/framework: ^12.0`), PHP `^8.2` |
| **Database** | MySQL 8.0 Compatible — **TiDB Cloud Serverless** (TLS) / Local MySQL / SQLite `:memory:` (Tests) |
| **Templating & UI** | Laravel Blade SSR, Bootstrap 5.3.3 (`bootstrap-public.min.css` & `bootstrap.min.css`), Custom CSS3 (`style.min.css`), Vanilla ES6+ JS (`main.min.js`), Font Awesome 6.5.1 |
| **AI & Media** | Google Gemini API (`TravelAiService` with offline fallback), WebP responsive `srcset` pipeline, Local Public Disk or S3/Cloudflare R2 (`league/flysystem-aws-s3-v3`) |
| **Cloud & DevOps** | Docker (`php:8.2-fpm-alpine`), Nginx, PHP OPcache, Render Blueprint (`render.yaml`), Apache `.htaccess` |
| **Quality & Testing** | PHPUnit 11.5 (`RefreshDatabase`), Laravel Pint (`^1.24`), `esbuild` minification |

---

## 📦 Local Development Setup

### Prerequisites
- **PHP 8.2+** with extensions: `pdo_mysql`, `pdo_sqlite`, `gd` (with WebP), `mbstring`, `openssl`, `fileinfo`, `zip`
- **Composer 2.x**
- **MySQL 8.0+** (or TiDB Cloud credentials)
- **Node.js** *(optional, only needed if modifying CSS/JS and rebuilding `.min.css`/`.min.js` bundles)*

### Installation
1. **Clone the repository**
   ```bash
   git clone https://github.com/Nasir-Yousuf/habib-sir.git
   cd habib-sir
   ```
2. **Install PHP dependencies**
   ```bash
   composer install
   ```
3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update your database credentials in `.env` (`DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Optionally set `GEMINI_API_KEY` to enable live Gemini responses in Travel AI.
4. **Run database migrations & seeders**
   ```bash
   php artisan migrate --seed
   ```
   Seeds the admin account (`admin@bongotanbo.com` / `password`), 8 Bangladesh divisions, destinations, categories, tours with itineraries & gallery photos, services, archives, blogs, FAQs, partners, CMS sections, and site settings.
5. **Link storage & start the local server**
   ```bash
   php artisan storage:link
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

### Rebuilding Minified Frontend Assets *(when editing `style.css` or `main.js`)*
```bash
./node_modules/.bin/esbuild public/css/style.css --minify --outfile=public/css/style.min.css
./node_modules/.bin/esbuild public/js/main.js --minify --outfile=public/js/main.min.js
```

---

## ☁️ Production Deployment (Docker / Render)

The repository ships with a production `Dockerfile`, `docker/nginx.conf`, `docker/entrypoint.sh`, and `render.yaml` Blueprint:
- **Container**: `php:8.2-fpm-alpine` + Nginx + OPcache (`validate_timestamps=0`) + GD WebP support.
- **Persistent Media**: Set `MEDIA_DISK=s3` with Cloudflare R2 or AWS S3 credentials in Render environment variables so admin-uploaded images persist across ephemeral container restarts.
- **Database & TLS**: Connects to TiDB Cloud over port `4000` using `/etc/ssl/certs/ca-certificates.crt`.
- **Startup Automation**: `docker/entrypoint.sh` runs `php artisan migrate --force`, clears stale caches, warms route/view caches, and launches `php-fpm` + `nginx`.

---

## 🧪 Testing & Integrity Verification

The test suite runs in complete isolation using SQLite `:memory:` and `RefreshDatabase` (defined in `phpunit.xml`):

```bash
php artisan test
```

Additional pre-deploy verification checks:
```bash
php artisan route:list --except-vendor
php artisan view:cache
php artisan view:clear
./vendor/bin/pint --test
```

---

## 📚 Additional Documentation

- [Project Overview](docs/PROJECT_OVERVIEW.md)
- [Application Architecture](docs/APPLICATION_ARCHITECTURE.md)
- [Database Schema](docs/DATABASE_SCHEMA.md)
- [Route Map](docs/ROUTE_MAP.md)
- [Folder Structure](docs/FOLDER_STRUCTURE.md)
- [Development Guide](docs/DEVELOPMENT_GUIDE.md)
- [Reference Website Audit](docs/REFERENCE_WEBSITE_AUDIT.md)
- [Implementation Progress](docs/IMPLEMENTATION_PROGRESS.md)
