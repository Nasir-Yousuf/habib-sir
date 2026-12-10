<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\Blog;
use App\Models\Destination;
use App\Models\Division;
use App\Models\GalleryFolder;
use App\Models\Service;
use App\Models\Tour;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index()
    {
        $content = Cache::remember(SiteCacheService::SITEMAP_XML, 3600, function () {
            $tours = Tour::where('is_active', true)->get();
            $destinations = Destination::all();
            $blogs = Blog::where('is_published', true)->get();
            $services = Service::where('is_active', true)->orderBy('sort_order')->get();
            $archives = Archive::where('is_active', true)->orderBy('sort_order')->get();
            $divisions = Division::orderBy('sort_order')->get();
            $folders = GalleryFolder::where('is_active', true)->orderBy('sort_order')->get();

            return view('pages.public.sitemap', compact('tours', 'destinations', 'blogs', 'services', 'archives', 'divisions', 'folders'))->render();
        });

        return response($content, 200)->header('Content-Type', 'text/xml');
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /login\nDisallow: /register\nDisallow: /my-bookings\nDisallow: /bookings/\n\nSitemap: " . url('/sitemap.xml');
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
