# Folder Structure: Bongo Tanbo Travels (Laravel 12 Blade Architecture)

```text
habib-sir/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Public/                 # Public website controllers
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── TourController.php
│   │   │   │   ├── DestinationController.php
│   │   │   │   ├── AboutController.php
│   │   │   │   ├── ContactController.php
│   │   │   │   ├── BookingController.php
│   │   │   │   ├── BlogController.php
│   │   │   │   ├── GalleryController.php
│   │   │   │   └── SitemapController.php
│   │   │   │
│   │   │   ├── Admin/                  # Protected admin CMS controllers
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── TourController.php
│   │   │   │   ├── DestinationController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── BlogController.php
│   │   │   │   ├── GalleryController.php
│   │   │   │   ├── SettingController.php
│   │   │   │   ├── BookingController.php
│   │   │   │   └── MessageController.php
│   │   │   │
│   │   │   └── Auth/                   # Authentication controllers
│   │   │       ├── LoginController.php
│   │   │       └── RegisterController.php
│   │   │
│   │   ├── Middleware/                 # Role, XSS sanitization, Security headers
│   │   └── Requests/                   # FormRequest validation rules
│   │
│   ├── Models/                         # Eloquent ORM Models (11 domain models)
│   ├── Providers/
│   │   └── AppServiceProvider.php      # Shared cached settings & nav composers
│   └── Services/
│       └── SiteCacheService.php        # Centralized cache invalidation & unique slugs
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/                     # Schema migrations
│   └── seeders/                        # User, Category, Destination, Tour, Blog, Gallery, SiteSetting
│
├── public/                             # Public web root
│   ├── assets/images/                  # Optimized WebP & brand images
│   ├── css/                            # bootstrap.min.css & style.css
│   ├── js/                             # bootstrap.bundle.min.js & main.js
│   ├── .htaccess                       # Apache security, Gzip, browser caching
│   └── index.php                       # PHP front controller
│
├── resources/views/
│   ├── layouts/                        # public.blade.php, admin.blade.php
│   ├── components/                     # header, footer, search-modal, mobile-drawer, tour-card, booking-filter, alert, whatsapp-pill
│   ├── errors/                         # 403, 404, 419, 500
│   └── pages/
│       ├── auth/                       # login, register
│       ├── public/                     # home, about, contact, gallery, my-bookings, booking-voucher, tours/, destinations/, blog/
│       └── admin/                      # dashboard, tours/, destinations/, categories/, blogs/, galleries/, settings/, bookings/, messages/
│
├── routes/web.php
├── storage/
├── tests/Feature/PublicAndAdminTest.php
├── docs/
├── Dockerfile & render.yaml
├── composer.json
├── phpunit.xml
├── project_details.md
└── README.md
```
