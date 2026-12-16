# Folder Structure: Bongo Tanbo Travels (Laravel 12 Blade Architecture)

```text
habib-sir/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Public/                      # Public website controllers (14)
│   │   │   │   ├── AboutController.php
│   │   │   │   ├── ArchiveController.php
│   │   │   │   ├── BlogController.php
│   │   │   │   ├── BookingController.php
│   │   │   │   ├── ContactController.php
│   │   │   │   ├── DestinationController.php
│   │   │   │   ├── GalleryController.php
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── ServiceController.php
│   │   │   │   ├── SitemapController.php
│   │   │   │   ├── TailorMadeController.php
│   │   │   │   ├── TourController.php
│   │   │   │   ├── TouristAttractionController.php
│   │   │   │   └── TravelAiController.php
│   │   │   │
│   │   │   ├── Admin/                       # Protected admin CMS controllers (16)
│   │   │   │   ├── ArchiveController.php
│   │   │   │   ├── BlogController.php
│   │   │   │   ├── BookingController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── CmsController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── DestinationController.php
│   │   │   │   ├── DivisionController.php
│   │   │   │   ├── FaqController.php
│   │   │   │   ├── GalleryController.php
│   │   │   │   ├── GalleryFolderController.php
│   │   │   │   ├── MessageController.php
│   │   │   │   ├── PartnerController.php
│   │   │   │   ├── ServiceController.php
│   │   │   │   ├── SettingController.php
│   │   │   │   └── TourController.php
│   │   │   │
│   │   │   └── Auth/                        # Authentication controllers (5)
│   │   │       ├── EmailVerificationController.php
│   │   │       ├── ForgotPasswordController.php
│   │   │       ├── LoginController.php
│   │   │       ├── RegisterController.php
│   │   │       └── ResetPasswordController.php
│   │   │
│   │   ├── Middleware/                      # EnsureAdminMiddleware, SanitizeInputMiddleware, SecurityHeadersMiddleware
│   │   └── Requests/                        # BookingStoreRequest, ContactStoreRequest, TourStoreRequest
│   │
│   ├── Mail/                                # BookingReceivedMail, BookingStatusUpdatedMail, ContactInquiryMail
│   ├── Models/                              # 19 Eloquent ORM models
│   ├── Providers/
│   │   └── AppServiceProvider.php           # HTTPS scheme & request-memoized cached View composers
│   └── Services/
│       ├── SiteCacheService.php             # Centralized cache invalidation, responsive WebP resolvers, media disk helpers
│       └── TravelAiService.php              # Gemini Travel AI assistant & DB-grounded fallback engine
│
├── bootstrap/
│   └── app.php                              # Trusted proxies, cookie exceptions, middleware stack
├── config/
├── database/
│   ├── migrations/                          # 31 schema & optimization migrations
│   └── seeders/                             # 14 domain seeders + DatabaseSeeder
│
├── docker/
│   ├── entrypoint.sh                        # Dynamic port binding, migrations, cache warmup, startup
│   └── nginx.conf                           # Gzip, 30-day static caching, FastCGI buffers
│
├── docs/
│   ├── images/                              # PageSpeed Insights 100/100 Mobile & Desktop proof screenshots
│   └── *.md                                 # Technical & architecture documentation
│
├── public/                                  # Public web root
│   ├── assets/images/                       # Optimized WebP, responsive/, and optimized/ image tiers
│   ├── css/                                 # bootstrap-public.min.css, bootstrap.min.css, style(.min).css, preloader-variants(.min).css
│   ├── js/                                  # bootstrap.bundle.min.js, main(.min).js
│   ├── .htaccess                            # Apache security, Gzip, browser caching
│   └── index.php                            # PHP front controller
│
├── resources/views/
│   ├── layouts/                             # public.blade.php, admin.blade.php
│   ├── components/                          # header, footer, search-modal, mobile-drawer, tour-card, booking-filter, travel-ai, preloader, nav-loader, alert, whatsapp-pill
│   ├── emails/                              # Transactional email templates
│   ├── errors/                              # 403, 404, 419, 500
│   └── pages/
│       ├── auth/                            # login, admin-demo, register, verify-email, forgot-password, reset-password
│       ├── public/                          # home, about*, tours/, destinations/, tourist-attractions/, services/, archive/, gallery*, blog/, tailor-made, contact, faq, my-bookings, booking-voucher, privacy, terms, sitemap
│       └── admin/                           # dashboard, tours/, destinations/, categories/, divisions/, blogs/, galleries/, services/, archives/, faqs/, partners/, cms/, bookings/, messages/, settings/
│
├── routes/web.php
├── storage/
├── tests/Feature/
│   ├── PublicAndAdminTest.php
│   └── AuditRemediationTest.php
├── Dockerfile & render.yaml
├── composer.json
├── phpunit.xml
├── project_details.md
└── README.md
```
