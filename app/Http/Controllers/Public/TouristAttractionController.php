<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Division;
use App\Models\Tour;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class TouristAttractionController extends Controller
{
    /**
     * All administrative divisions of Bangladesh loaded dynamically from the database.
     */
    public static function divisions(): array
    {
        return Cache::remember(SiteCacheService::PUBLIC_DIVISIONS, 3600, function () {
            return Division::orderBy('sort_order')
                ->get()
                ->keyBy('slug')
                ->map(fn (Division $d) => [
                    'name' => $d->name,
                    'tagline' => $d->tagline,
                    'icon' => $d->icon,
                    'image' => $d->image,
                    'description' => $d->description,
                    'districts' => $d->districts ?? [],
                    'highlights' => $d->highlights ?? [],
                    'destination_slugs' => $d->destination_slugs ?? [],
                    'tour_slugs' => $d->tour_slugs ?? [],
                ])
                ->all();
        });
    }

    public function index(): View
    {
        $divisions = self::divisions();

        return view('pages.public.tourist-attractions.index', compact('divisions'));
    }

    public function show(string $division): View
    {
        $divisions = self::divisions();
        abort_unless(isset($divisions[$division]), 404);

        $current = $divisions[$division];

        $destinations = !empty($current['destination_slugs'])
            ? Destination::whereIn('slug', $current['destination_slugs'])
                ->withCount(['tours' => fn ($q) => $q->where('is_active', true)])
                ->get()
            : collect();

        $tours = !empty($current['tour_slugs'])
            ? Tour::whereIn('slug', $current['tour_slugs'])->where('is_active', true)->with(['category', 'destination'])->get()
            : collect();

        return view('pages.public.tourist-attractions.show', [
            'divisionKey' => $division,
            'division' => $current,
            'allDivisions' => $divisions,
            'destinations' => $destinations,
            'tours' => $tours,
        ]);
    }
}
