<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Cache::remember(SiteCacheService::PUBLIC_SERVICES, 3600, function () {
            return Service::where('is_active', true)->orderBy('sort_order')->get();
        })->keyBy('slug');

        return view('pages.public.services.index', compact('services'));
    }

    public function show(string $slug): View
    {
        $allServices = Cache::remember(SiteCacheService::PUBLIC_SERVICES, 3600, function () {
            return Service::where('is_active', true)->orderBy('sort_order')->get();
        })->keyBy('slug');

        abort_unless($allServices->has($slug), 404);

        $service = $allServices->get($slug);

        return view('pages.public.services.show', compact('service', 'slug', 'allServices'));
    }
}
