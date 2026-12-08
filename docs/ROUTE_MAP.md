# Route Map: Bongo Tanbo Travels (Laravel 12 Blade Architecture)

All routes are registered in `routes/web.php` and map directly to specific controller actions.

---

## 1. Public Visitor & Traveler Routes

| Method | URI | Route Name | Controller & Action | Blade View | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `Public\HomeController@index` | `pages.public.home` | Homepage with dynamic hero slider, booking filter bar, showcase, why choose us, featured tours, categories, collage, and blogs. |
| `GET` | `/about` | `about` | `Public\AboutController@index` | `pages.public.about` | About Bongo Tanbo, joint venture story, DB-driven stats, and BTB verification. |
| `GET` | `/tours` | `tours.index` | `Public\TourController@index` | `pages.public.tours.index` | Tour catalog with filters (search, category, destination, duration), sorting, and pagination. |
| `GET` | `/tours/{slug}` | `tours.show` | `Public\TourController@show` | `pages.public.tours.show` | Tour details, itinerary accordion, secondary photo gallery lightbox, inclusions/exclusions, booking sidebar, and JSON-LD. |
| `GET` | `/destinations` | `destinations.index` | `Public\DestinationController@index` | `pages.public.destinations.index` | All destinations overview with tour counts. |
| `GET` | `/destinations/{slug}` | `destinations.show` | `Public\DestinationController@show` | `pages.public.destinations.show` | Destination details with related tours and JSON-LD. |
| `GET` | `/blog` | `blog.index` | `Public\BlogController@index` | `pages.public.blog.index` | Travel articles and guides with pagination. |
| `GET` | `/blog/{slug}` | `blog.show` | `Public\BlogController@show` | `pages.public.blog.show` | Single travel article with `BlogPosting` JSON-LD. |
| `GET` | `/gallery` | `gallery.index` | `Public\GalleryController@index` | `pages.public.gallery` | DB-driven filterable photo gallery with lightbox modal. |
| `GET` | `/contact` | `contact.index` | `Public\ContactController@index` | `pages.public.contact` | Contact page with dynamic Dhaka & Fukuoka office cards, Google Map, and contact form. |
| `POST` | `/contact` | `contact.store` | `Public\ContactController@store` | Redirect with Flash | Validates and saves contact form submissions (`throttle:5,1`). |
| `POST` | `/bookings` | `bookings.store` | `Public\BookingController@store` | Redirect with Flash | Validates and saves booking inquiries (`throttle:5,1`). |
| `GET` | `/my-bookings` | `my-bookings` | `Public\BookingController@myBookings` | `pages.public.my-bookings` | Authenticated traveler booking history dashboard. |
| `POST` | `/bookings/{reference}/cancel` | `bookings.cancel` | `Public\BookingController@cancel` | Redirect with Flash | Allows authenticated travelers to cancel pending inquiries. |
| `GET` | `/bookings/{reference}/voucher` | `bookings.voucher` | `Public\BookingController@voucher` | `pages.public.booking-voucher` | Printable / PDF-ready booking voucher (owner or admin). |
| `GET` | `/sitemap.xml` | `sitemap` | `Public\SitemapController@index` | XML Response | Dynamic XML sitemap for search engines. |
| `GET` | `/robots.txt` | `robots` | `Public\SitemapController@robots` | Text Response | Dynamic search engine crawling directives. |

---

## 2. Authentication Routes

| Method | URI | Route Name | Controller & Action | Blade View | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/login` | `login` | `Auth\LoginController@showLoginForm` | `pages.auth.login` | Login form (redirects authenticated users by role). |
| `POST` | `/login` | `login.submit` | `Auth\LoginController@login` | Redirect | Validates credentials and initiates session (`throttle:5,1`). |
| `GET` | `/register` | `register` | `Auth\RegisterController@showRegistrationForm` | `pages.auth.register` | Traveler registration form. |
| `POST` | `/register` | `register.submit` | `Auth\RegisterController@register` | Redirect | Registers customer user (`throttle:5,1`). |
| `POST` | `/logout` | `logout` | `Auth\LoginController@logout` | Redirect | Invalidates session and logs out user. |

---

## 3. Protected Administrative Routes (`/admin/*`)
Middleware: `auth`, `admin`

| Method | URI | Route Name | Controller & Action | Description |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | `admin.dashboard` | `Admin\DashboardController@index` | Analytics overview, counts, pending inquiries, recent messages. |
| `POST` | `/admin/cache/clear` | `admin.cache.clear` | `Admin\DashboardController@clearCache` | Flush application data cache manually. |
| `GET/POST/PUT/DELETE` | `/admin/tours` | `admin.tours.*` | `Admin\TourController` (`except show`) | Tour CRUD with unique slugs, itineraries, and gallery uploads. |
| `DELETE` | `/admin/tours/images/{imageId}` | `admin.tours.images.destroy` | `Admin\TourController@destroyImage` | Delete secondary tour photo. |
| `GET/POST/PUT/DELETE` | `/admin/destinations` | `admin.destinations.*` | `Admin\DestinationController` | Destination manager with banner uploads. |
| `GET/POST/PUT/DELETE` | `/admin/categories` | `admin.categories.*` | `Admin\CategoryController` | Category taxonomy manager with icon uploads. |
| `GET/POST/PUT/DELETE` | `/admin/blogs` | `admin.blogs.*` | `Admin\BlogController` (`except show`) | Travel blog article CRUD. |
| `GET/POST/PUT/DELETE` | `/admin/galleries` | `admin.galleries.*` | `Admin\GalleryController` | Photo gallery CRUD. |
| `GET` | `/admin/bookings` | `admin.bookings.index` | `Admin\BookingController@index` | Inbound booking inquiries with search/status filters. |
| `GET` | `/admin/bookings/export` | `admin.bookings.export` | `Admin\BookingController@export` | Export filtered bookings as CSV. |
| `PATCH` | `/admin/bookings/{id}` | `admin.bookings.updateStatus` | `Admin\BookingController@updateStatus` | Update booking status. |
| `DELETE` | `/admin/bookings/{id}` | `admin.bookings.destroy` | `Admin\BookingController@destroy` | Delete booking inquiry. |
| `GET` | `/admin/messages` | `admin.messages.index` | `Admin\MessageController@index` | Contact message inbox. |
| `PATCH` | `/admin/messages/{id}/read` | `admin.messages.markRead` | `Admin\MessageController@markRead` | Toggle message read status. |
| `DELETE` | `/admin/messages/{id}` | `admin.messages.destroy` | `Admin\MessageController@destroy` | Delete contact message. |
| `GET/PUT` | `/admin/settings` | `admin.settings.index` / `update` | `Admin\SettingController` | Manage global office, contact, social, and brand settings. |
