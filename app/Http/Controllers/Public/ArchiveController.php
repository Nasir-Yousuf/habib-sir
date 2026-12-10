<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ArchiveController extends Controller
{
    public function index(): View
    {
        $archives = Cache::remember(SiteCacheService::PUBLIC_ARCHIVES, 3600, function () {
            return Archive::where('is_active', true)->orderBy('sort_order')->latest()->get();
        })->keyBy('slug');

        return view('pages.public.archive.index', compact('archives'));
    }

    public function show(string $slug): View
    {
        $allArchives = Cache::remember(SiteCacheService::PUBLIC_ARCHIVES, 3600, function () {
            return Archive::where('is_active', true)->orderBy('sort_order')->latest()->get();
        })->keyBy('slug');

        abort_unless($allArchives->has($slug), 404);

        $archive = $allArchives->get($slug);
        $otherArchives = $allArchives->except([$slug]);

        return view('pages.public.archive.show', compact('archive', 'slug', 'otherArchives'));
    }
}
