<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\TourController;
use App\Http\Controllers\Public\DestinationController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ArchiveController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\BookingController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\GalleryController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\TailorMadeController;
use App\Http\Controllers\Public\TouristAttractionController;
use App\Http\Controllers\Public\TravelAiController;

// Auth Controllers
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TourController as AdminTourController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\GalleryFolderController as AdminGalleryFolderController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\ArchiveController as AdminArchiveController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\PartnerController as AdminPartnerController;
use App\Http\Controllers\Admin\CmsController as AdminCmsController;
use App\Http\Controllers\Admin\DivisionController as AdminDivisionController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/about-us', [AboutController::class, 'index'])->name('about.us');
Route::get('/about-bangladesh', [AboutController::class, 'bangladesh'])->name('about.bangladesh');
Route::get('/about-japan', [AboutController::class, 'japan'])->name('about.japan');
Route::get('/about-partners', [AboutController::class, 'partners'])->name('about.partners');
Route::get('/faq', [AboutController::class, 'faq'])->name('faq');
Route::get('/privacy-policies', [AboutController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [AboutController::class, 'terms'])->name('terms');

// Tourist Attractions (Bangladesh Divisions & Districts)
Route::get('/tourist-attractions', [TouristAttractionController::class, 'index'])->name('attractions.index');
Route::get('/tourist-attractions/{division}', [TouristAttractionController::class, 'show'])->name('attractions.show');

// Tailor-Made Packages
Route::get('/tailor-made-package', [TailorMadeController::class, 'index'])->name('tailor-made');
Route::post('/tailor-made-package', [TailorMadeController::class, 'store'])->middleware('throttle:5,1')->name('tailor-made.store');

// Tours
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{slug}', [TourController::class, 'show'])->name('tours.show');
Route::redirect('/packages', '/tours', 301);

// Destinations
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');

// Blog & Stories
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::redirect('/news', '/blog', 301);

// Archive & Gallery
Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
Route::get('/archive/{slug}', [ArchiveController::class, 'show'])->name('archive.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/folder/{id}', [GalleryController::class, 'folder'])->name('gallery.folder');

// Services
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::redirect('/air-ticketing-flight-booking', '/services/air-ticketing-flight-booking', 301);
Route::redirect('/visa-assistance', '/services/visa-assistance', 301);

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

// Travel AI Assistant
Route::post('/travel-ai/ask', [TravelAiController::class, 'ask'])->middleware('throttle:20,1')->name('travel-ai.ask');
Route::get('/travel-ai/history', [TravelAiController::class, 'history'])->middleware('throttle:30,1')->name('travel-ai.history');
Route::delete('/travel-ai/history', [TravelAiController::class, 'clear'])->middleware('throttle:15,1')->name('travel-ai.clear');

// Inquiries / Bookings
Route::post('/bookings', [BookingController::class, 'store'])->middleware('throttle:5,1')->name('bookings.store');
Route::middleware('auth')->group(function () {
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('my-bookings');
    Route::post('/bookings/{reference}/cancel', [BookingController::class, 'cancel'])->middleware('throttle:10,1')->name('bookings.cancel');
    Route::get('/bookings/{reference}/voucher', [BookingController::class, 'voucher'])->name('bookings.voucher');
});

// SEO: Sitemap & Robots
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
Route::get('/login/admin', [LoginController::class, 'showAdminDemoForm'])->name('login.admin');
Route::post('/login/admin', [LoginController::class, 'loginAsAdmin'])->middleware('throttle:5,1')->name('login.admin.submit');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Administrative Routes (Protected by auth & admin role middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/cache/clear', [AdminDashboardController::class, 'clearCache'])->name('cache.clear');

    // Tour Management
    Route::resource('tours', AdminTourController::class)->except(['show']);
    Route::delete('/tours/images/{imageId}', [AdminTourController::class, 'destroyImage'])->name('tours.images.destroy');

    // Destination Management
    Route::resource('destinations', AdminDestinationController::class)->except(['create', 'show', 'edit']);

    // Category Management
    Route::post('/categories/reorder', [AdminCategoryController::class, 'reorder'])->name('categories.reorder');
    Route::resource('categories', AdminCategoryController::class)->except(['create', 'show', 'edit']);

    // Blog Management
    Route::resource('blogs', AdminBlogController::class)->except(['show']);

    // Gallery Management
    Route::resource('galleries', AdminGalleryController::class)->except(['create', 'show', 'edit']);
    Route::resource('gallery-folders', AdminGalleryFolderController::class)->except(['index', 'create', 'show', 'edit']);

    // Services, Archives, FAQs, Partners Management
    Route::resource('services', AdminServiceController::class)->except(['create', 'show', 'edit']);
    Route::resource('archives', AdminArchiveController::class)->except(['create', 'show', 'edit']);
    Route::delete('/archives/{id}/gallery', [AdminArchiveController::class, 'destroyGalleryImage'])->name('archives.gallery.destroy');
    Route::resource('faqs', AdminFaqController::class)->except(['create', 'show', 'edit']);
    Route::resource('partners', AdminPartnerController::class)->except(['create', 'show', 'edit']);

    // Homepage & Pages CMS
    Route::get('/cms', [AdminCmsController::class, 'index'])->name('cms.index');
    Route::put('/cms', [AdminCmsController::class, 'update'])->name('cms.update');

    // Divisions & Tourist Attractions
    Route::get('/divisions', [AdminDivisionController::class, 'index'])->name('divisions.index');
    Route::put('/divisions/{id}', [AdminDivisionController::class, 'update'])->name('divisions.update');

    // Booking Inquiries
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/export', [AdminBookingController::class, 'export'])->name('bookings.export');
    Route::patch('/bookings/{id}', [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus');
    Route::delete('/bookings/{id}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

    // Contact Messages
    Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
    Route::patch('/messages/{id}/read', [AdminMessageController::class, 'markRead'])->name('messages.markRead');
    Route::delete('/messages/{id}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');

    // Site Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
});
