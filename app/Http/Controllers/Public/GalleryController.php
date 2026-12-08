<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Gallery;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Cache;

class GalleryController extends Controller
{
    public function index()
    {
        $destinations = Cache::remember(SiteCacheService::PUBLIC_DESTINATIONS_ALL, 3600, function () {
            return Destination::orderByDesc('is_featured')->orderBy('name')->get();
        });

        $galleries = Cache::remember(SiteCacheService::PUBLIC_GALLERIES, 3600, function () {
            return Gallery::with('destination')->orderBy('sort_order')->latest()->get();
        });

        $tags = $galleries->pluck('tag')->filter()->unique()->values();

        return view('pages.public.gallery', compact('destinations', 'galleries', 'tags'));
    }
}
