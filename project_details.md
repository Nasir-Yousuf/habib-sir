# Project Details & Technology Report: Bongo Tanbo Travels

**Project Name:** Bongo Tanbo Travels — Travel & Tour Portal  
**Business Domain:** Bangladesh–Japan Joint Venture Tour Operator  
**Architecture:** Full-Stack 100% Database-Driven Server-Rendered Web App (Laravel 12 MVC)  
**Live App URL:** https://bongo-tanbo-travels.onrender.com  
**Source Repository:** https://github.com/Nasir-Yousuf/habib-sir  

---

## 1. Technology Stack & Architecture Summary

| Layer | Technology / Tool | Version / Configuration | Why Used |
| :--- | :--- | :--- | :--- |
| **Backend Language** | PHP | `^8.2` (`8.2.12` local) | Fast server-side web execution |
| **Backend Framework** | Laravel Framework | `^12.0` | Rapid secure MVC development |
| **Templating Engine** | Laravel Blade SSR | Built-in (`resources/views`) | Instant SEO-friendly HTML rendering |
| **ORM & Query Layer** | Eloquent ORM | Built-in (`app/Models`) | Clean database model relationships |
| **Frontend Markup** | HTML5 | Semantic DOM | Accessible page structure |
| **UI Framework** | Bootstrap | `v5.3.3` (local CSS & JS) | Fast responsive grid layout |
| **Custom Styling** | Modular CSS3 | `public/css/style.css` (cache-busted) | Custom brand design tokens |
| **Client Interactivity** | Vanilla JavaScript | ES6+ (`public/js/main.js`) | Lightweight zero-framework interactivity |
| **Icon Library** | Font Awesome | `6.5.1` (CDN) | Crisp scalable UI icons |
| **Typography** | Google Fonts | Outfit, Nunito, Playfair, Prompt, Seaweed | Branded editorial visual hierarchy |
| **Image Optimization** | WebP (`Pillow` / GD) | `public/assets/images/` | Over 80% smaller images |
| **Dependency Manager** | Composer | `2.11.2` | Clean PHP package management |

---

## 2. Database & Cloud Hosting Infrastructure

| Component | Service / Platform | Region / Configuration | Why Used |
| :--- | :--- | :--- | :--- |
| **Primary Database** | **TiDB Cloud** (MySQL 8.0 compatible) | AWS `us-east-1`, Port `4000`, SSL/TLS (`bongotanbo_db`) | Free scalable cloud MySQL cluster |
| **Test Database** | SQLite In-Memory (`:memory:`) | `phpunit.xml` (`RefreshDatabase`) | Safe isolated automated test runs |
| **Web Hosting Platform** | **Render** (Web Service) | Free Tier, Oregon region | Free automated Docker cloud hosting |
| **Containerization** | **Docker** | `php:8.2-fpm-alpine` (`Dockerfile`) | Consistent portable server environment |
| **Web Server** | **Nginx** + **PHP-FPM** | `docker/nginx.conf` (Gzip + 30d cache) | High-speed static & PHP delivery |
| **Shared Hosting Fallback** | **Apache** `.htaccess` | `mod_deflate` + `mod_expires` + security | Fast cPanel shared hosting deployment |
| **PHP Acceleration** | **PHP OPcache** | Enabled in `Dockerfile` | Faster compiled PHP execution |
| **Application Caching** | `SiteCacheService` + `Cache::remember` | `CACHE_STORE=file` + invalidation | Reduces repeated database queries |
| **Session Storage** | File / Cookie Sessions | `file` (local) / `cookie` (Render) | Stateless-friendly user login persistence |
| **File Upload Storage** | Laravel Public Disk | `storage/app/public/` + cleanup | Stores admin-uploaded media files |

---

## 3. Security, Testing & Quality Tools

| Area | Feature / Tool | Implementation | Why Used |
| :--- | :--- | :--- | :--- |
| **Password Security** | Bcrypt Hashing | `BCRYPT_ROUNDS=12`, no pre-filled password | Protects stored user passwords |
| **CSRF Defense** | `VerifyCsrfToken` (`@csrf`) | All `POST/PUT/PATCH/DELETE` forms | Blocks cross-site request forgery |
| **XSS Protection** | `SanitizeInputMiddleware` | Strips `<script>`, `<iframe>`, `on*=` | Prevents stored XSS attacks |
| **CSV Export Safety** | Formula Escaping | `Admin\BookingController::sanitizeCsvCell()` | Blocks Excel CSV formula injection |
| **HTTP Security Headers** | `SecurityHeadersMiddleware` | `X-Frame-Options`, `nosniff`, `HSTS`, `Referrer-Policy` | Hardens browser security posture |
| **Role Authorization** | `EnsureAdminMiddleware` | `admin` vs `customer` role check | Blocks unauthorized admin access |
| **Brute-Force / Spam Guard** | Rate Limiting Middleware | `throttle:5,1` (5 req/min) | Stops login/form spam floods |
| **SSL Proxy Support** | `trustProxies(at: '*')` + HTTPS | `bootstrap/app.php` & `AppServiceProvider` | Fixes mixed-content behind Render proxy |
| **Automated Testing** | PHPUnit + Faker | `^11.5.50` (`PublicAndAdminTest.php`) | Verifies routes, auth, and CRUD |
| **Code Formatting** | Laravel Pint | `^1.24` (`composer.json`) | Enforces clean PSR-12 PHP style |

---

## 4. SEO & External Integrations

| Feature | Technology / Standard | Implementation | Why Used |
| :--- | :--- | :--- | :--- |
| **Server-Side SEO** | Laravel Blade SSR | Full pre-rendered HTML | Instant search crawler indexing |
| **Structured Data** | Schema.org JSON-LD (`@json`) | `TravelAgency`, `WebSite`, `TouristTrip`, `TouristDestination`, `BlogPosting`, `BreadcrumbList` | Rich Google search snippets |
| **Social & Meta Tags** | Open Graph + Twitter Cards + `robots` | `layouts/public.blade.php` | Clean previews and crawl control |
| **Search Discovery** | Dynamic `sitemap.xml` & `robots.txt` | `SitemapController.php` | Guides search engine crawling |
| **Office Location Map** | Google Maps Embed | `iframe` in `contact.blade.php` | Visual Dhaka office directions |
| **Direct Messaging** | WhatsApp `wa.me` Floating Pill | `components/whatsapp-pill.blade.php` (DB-driven) | Instant customer inquiry chat |

---

## 5. Database Tables Overview (`bongotanbo_db` — 100% Active)

| Table Name | Purpose | Why Used |
| :--- | :--- | :--- |
| `users` | Admin and customer accounts | Role-based login and authentication |
| `categories` | Tour package classifications | Organizes tours and header menus |
| `destinations` | Travel regions & hero slides | Groups tours and hero showcase |
| `tours` | Core tour package catalog | Stores pricing, duration, highlights |
| `tour_itineraries` | Day-by-day tour schedules | Displays daily activities and stays |
| `tour_images` | Secondary tour gallery photos | Powers tour detail lightbox gallery |
| `bookings` | Customer inquiries, vouchers & cancel | Tracks leads and booking statuses |
| `contact_messages` | Contact form submissions | Admin inbox for customer questions |
| `blogs` | Travel guides and articles | Publishes CMS-managed SEO articles |
| `galleries` | Photo gallery archive items | Powers filterable DB photo archive |
| `site_settings` | Key-value business & office settings | Controls contacts, socials, stats live |
