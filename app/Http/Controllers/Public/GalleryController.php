<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Gallery;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class GalleryController extends Controller
{
    private const FOLDERS = [
        '3' => [
            'title' => 'Japanese Guest',
            'subtitle' => 'May 18, 2026: Memorable moments from the Japanese tourists’ visit to Bangladesh organized by Bongo Tanbo Travels.',
            'banner' => 'assets/images/archive/japan-to-bd-2026.webp',
            'photos' => [
                ['title' => 'Cultural Exchange in Bangladesh', 'image' => 'assets/images/archive/japan-to-bd-2026.webp', 'caption' => 'Japanese delegation exploring Bangladesh heritage & hospitality'],
                ['title' => 'Heritage Monuments & Architecture', 'image' => 'assets/images/gov-history.webp', 'caption' => 'Guided tour of historic Bengal architecture'],
                ['title' => 'Authentic Bengali Cuisine', 'image' => 'assets/images/gov-food.webp', 'caption' => 'Traditional Bengali hospitality and culinary welcome'],
                ['title' => 'Srimangal Tea Estates', 'image' => 'assets/images/tea-garden.webp', 'caption' => 'Serene green tea terraces in Sylhet & Srimangal'],
                ['title' => 'Sundarbans Eco-Cruise', 'image' => 'assets/images/sundorbon.webp', 'caption' => 'Cruising the UNESCO mangrove waterways'],
                ['title' => 'Kaptai Lake Hill Tracts', 'image' => 'assets/images/kaptai-lake.webp', 'caption' => 'Scenic boat journey across Rangamati'],
            ],
        ],
        '5' => [
            'title' => 'May 2026 Japanese Tourists',
            'subtitle' => 'Highlights from our May 2026 Japan-to-Bangladesh cultural, nature, and heritage expedition.',
            'banner' => 'assets/images/package-1.webp',
            'photos' => [
                ['title' => 'May 2026 Delegation Welcome', 'image' => 'assets/images/archive/japan-to-bd-2026.webp', 'caption' => 'May 2026 Japanese Tourists in Dhaka'],
                ['title' => 'Village & Artisan Discovery', 'image' => 'assets/images/cat-ancestral.webp', 'caption' => 'Handloom weaving and rural craft workshops'],
                ['title' => 'Riverside & Delta Landscapes', 'image' => 'assets/images/gov-green.webp', 'caption' => 'Exploring lush green riverbanks'],
                ['title' => 'Rainforest & Waterfalls', 'image' => 'assets/images/gov-waterfalls.webp', 'caption' => 'Nature excursion in the eastern hills'],
                ['title' => 'Golden Coast Sunset', 'image' => 'assets/images/hero-coxs-bazar.jpg', 'caption' => "Relaxing along Cox's Bazar shoreline"],
                ['title' => 'Bangladesh–Japan Friendship', 'image' => 'assets/images/package-1.webp', 'caption' => 'Bridging cultures between Fukuoka and Dhaka'],
            ],
        ],
    ];

    public function index()
    {
        $destinations = Cache::remember(SiteCacheService::PUBLIC_DESTINATIONS_ALL, 3600, function () {
            return Destination::orderByDesc('is_featured')->orderBy('name')->get();
        });

        $galleries = Cache::remember(SiteCacheService::PUBLIC_GALLERIES, 3600, function () {
            return Gallery::with('destination')->orderBy('sort_order')->latest()->get();
        });

        $tags = $galleries->pluck('tag')->filter()->unique()->values();
        $folders = self::FOLDERS;

        return view('pages.public.gallery', compact('destinations', 'galleries', 'tags', 'folders'));
    }

    public function folder(string $id): View
    {
        abort_unless(isset(self::FOLDERS[$id]), 404);

        $folder = self::FOLDERS[$id];
        $allFolders = self::FOLDERS;

        return view('pages.public.gallery-folder', compact('folder', 'id', 'allFolders'));
    }
}
