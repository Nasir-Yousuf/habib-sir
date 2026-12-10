<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\CmsSection;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Share cached pending/unread badge counts with the Admin layout sidebar
        View::composer('layouts.admin', function ($view) {
            try {
                $counts = Cache::remember(SiteCacheService::ADMIN_SIDEBAR_COUNTS, 60, function () {
                    return [
                        'pendingBookingsCount' => Booking::where('status', 'pending')->count(),
                        'unreadMessagesCount' => ContactMessage::where('is_read', false)->count(),
                    ];
                });
            } catch (\Throwable $e) {
                $counts = ['pendingBookingsCount' => 0, 'unreadMessagesCount' => 0];
            }

            $view->with($counts);
        });

        // Share cached site settings with Admin layout & Error pages
        View::composer(['layouts.admin', 'errors.*'], function ($view) {
            try {
                $req = request();
                $settings = $req->attributes->get('_shared_site_settings');
                if ($settings === null) {
                    $settings = SiteSetting::allCached();
                    $req->attributes->set('_shared_site_settings', $settings);
                }
            } catch (\Throwable $e) {
                $settings = [];
            }

            $view->with('siteSettings', $settings);
        });

        // Share cached site settings, active categories, and destinations across public layouts & pages (memoized once per request)
        View::composer([
            'layouts.public',
            'components.header',
            'components.footer',
            'components.mobile-drawer',
            'components.booking-filter',
            'components.whatsapp-pill',
            'components.travel-ai',
            'pages.public.*',
            'pages.auth.*',
        ], function ($view) {
            $req = request();
            $shared = $req->attributes->get('_shared_public_view_data');

            if ($shared === null) {
                try {
                    $siteSettings = SiteSetting::allCached();

                    $navCategories = Cache::remember(SiteCacheService::ALL_CATEGORIES, 3600, function () {
                        return Category::where('is_active', true)->orderBy('sort_order')->get();
                    });

                    $navDestinations = Cache::remember(SiteCacheService::PUBLIC_DESTINATIONS_ALL, 3600, function () {
                        return Destination::orderByDesc('is_featured')->orderBy('sort_order')->orderBy('name')->get();
                    });

                    $navServices = Cache::remember(SiteCacheService::PUBLIC_SERVICES, 3600, function () {
                        return Service::where('is_active', true)->orderBy('sort_order')->get();
                    });

                    $cmsSections = CmsSection::allCached();
                } catch (\Throwable $e) {
                    $siteSettings = [];
                    $navCategories = collect();
                    $navDestinations = collect();
                    $navServices = collect();
                    $cmsSections = [];
                }

                $shared = compact('siteSettings', 'navCategories', 'navDestinations', 'navServices', 'cmsSections');
                $req->attributes->set('_shared_public_view_data', $shared);
            }

            $view->with($shared);
        });
    }
}
