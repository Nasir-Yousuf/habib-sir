<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\Tour;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        return view('pages.public.about');
    }

    public function bangladesh(): View
    {
        $divisions = TouristAttractionController::divisions();
        $destinations = Destination::where('country', 'Bangladesh')
            ->withCount(['tours' => fn ($q) => $q->where('is_active', true)])
            ->get()
            ->keyBy('slug');

        return view('pages.public.about-bangladesh', compact('divisions', 'destinations'));
    }

    public function japan(): View
    {
        $japanTours = Tour::with(['category', 'destination'])
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('title', 'like', '%Japan%')
                  ->orWhereHas('destination', fn ($dq) => $dq->where('country', 'Japan'));
            })
            ->get();

        return view('pages.public.about-japan', compact('japanTours'));
    }

    public function partners(): View
    {
        $partners = Cache::remember(SiteCacheService::PUBLIC_PARTNERS, 3600, function () {
            return Partner::where('is_active', true)->orderBy('sort_order')->get();
        });

        return view('pages.public.about-partners', compact('partners'));
    }

    public function faq(): View
    {
        $faqs = Cache::remember(SiteCacheService::PUBLIC_FAQS, 3600, function () {
            return Faq::where('is_active', true)->orderBy('sort_order')->get();
        });

        return view('pages.public.faq', compact('faqs'));
    }

    public function privacy(): View
    {
        return view('pages.public.privacy');
    }

    public function terms(): View
    {
        return view('pages.public.terms');
    }
}
