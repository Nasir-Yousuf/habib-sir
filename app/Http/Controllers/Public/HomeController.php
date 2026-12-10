<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $featuredTours = Cache::remember(SiteCacheService::HOME_FEATURED_TOURS, 3600, function () {
            return Tour::with(['category', 'destination'])
                ->where('is_active', true)
                ->where('is_featured', true)
                ->latest()
                ->take(8)
                ->get();
        });

        $categories = Cache::remember(SiteCacheService::ALL_CATEGORIES, 3600, function () {
            return Category::where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        });

        $destinations = Cache::remember(SiteCacheService::ALL_DESTINATIONS, 3600, function () {
            return Destination::where('is_featured', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        });

        $latestBlogs = Cache::remember(SiteCacheService::HOME_LATEST_BLOGS, 3600, function () {
            return Blog::where('is_published', true)
                ->latest('published_at')
                ->take(4)
                ->get();
        });

        return view('pages.public.home', compact('featuredTours', 'categories', 'destinations', 'latestBlogs'));
    }
}
