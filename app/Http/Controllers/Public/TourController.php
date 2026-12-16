<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TourController extends Controller
{
    public function index(Request $request)
    {
        $query = Tour::with(['category', 'destination'])->where('is_active', true);

        // Search Keyword (matches title, overview, badge, destination, and day-by-day itineraries)
        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('overview', 'like', "%{$search}%")
                  ->orWhere('badge_text', 'like', "%{$search}%")
                  ->orWhereHas('destination', function ($dq) use ($search) {
                      $dq->where('name', 'like', "%{$search}%")
                         ->orWhere('tagline', 'like', "%{$search}%");
                  })
                  ->orWhereHas('itineraries', function ($iq) use ($search) {
                      $iq->where('title', 'like', "%{$search}%")
                         ->orWhere('description', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Category
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by Destination
        if ($request->filled('destination')) {
            $destinationSlug = $request->destination;
            $query->whereHas('destination', function ($q) use ($destinationSlug) {
                $q->where('slug', 'like', "%{$destinationSlug}%")
                  ->orWhere('name', 'like', "%{$destinationSlug}%");
            });
        }

        // Filter by Duration (contiguous ranges covering all durations, plus legacy parameter compatibility)
        if ($request->filled('duration')) {
            $duration = (string) $request->duration;
            if (in_array($duration, ['1-3-days', '3-days'], true)) {
                $query->where('duration_days', '<=', 3);
            } elseif (in_array($duration, ['4-6-days', '5-days'], true)) {
                $query->whereBetween('duration_days', [4, 6]);
            } elseif (in_array($duration, ['7-9-days', '7-days', '8-days'], true)) {
                $query->whereBetween('duration_days', [7, 9]);
            } elseif (in_array($duration, ['10-11-days', '10-days'], true)) {
                $query->whereBetween('duration_days', [10, 11]);
            } elseif (str_contains($duration, '12-days')) {
                $query->where('duration_days', '>=', 12);
            }
        }

        // Sort
        if ($request->sort === 'price_asc') {
            $query->orderByRaw('starting_price IS NULL, starting_price ASC');
        } elseif ($request->sort === 'price_desc') {
            $query->orderByRaw('starting_price IS NULL, starting_price DESC');
        } elseif ($request->sort === 'duration_desc') {
            $query->orderBy('duration_days', 'desc');
        } else {
            $query->latest();
        }

        $tours = $query->paginate(12)->withQueryString();
        $categories = Cache::remember(SiteCacheService::ALL_CATEGORIES, 3600, function () {
            return Category::where('is_active', true)->orderBy('sort_order')->get();
        });
        $destinations = Cache::remember(SiteCacheService::PUBLIC_DESTINATIONS_ALL, 3600, function () {
            return Destination::orderByDesc('is_featured')->orderBy('sort_order')->orderBy('name')->get();
        });

        $activeCategory = $request->filled('category')
            ? $categories->firstWhere('slug', $request->category)
            : null;
        $activeDestination = $request->filled('destination')
            ? $destinations->first(fn ($d) => $d->slug === $request->destination || str_contains($d->slug, (string) $request->destination))
            : null;

        return view('pages.public.tours.index', compact('tours', 'categories', 'destinations', 'activeCategory', 'activeDestination'));
    }

    public function show($slug)
    {
        $tour = Cache::remember("tour_detail_{$slug}", 1800, function () use ($slug) {
            return Tour::with(['category', 'destination', 'itineraries', 'images'])
                ->where('slug', $slug)
                ->where('is_active', true)
                ->firstOrFail();
        });

        $relatedTours = Cache::remember("tour_related_{$tour->id}", 1800, function () use ($tour) {
            return Tour::with(['category', 'destination'])
                ->where('id', '!=', $tour->id)
                ->where(function ($q) use ($tour) {
                    $q->where('category_id', $tour->category_id)
                      ->orWhere('destination_id', $tour->destination_id);
                })
                ->where('is_active', true)
                ->take(3)
                ->get();
        });

        return view('pages.public.tours.show', compact('tour', 'relatedTours'));
    }
}
