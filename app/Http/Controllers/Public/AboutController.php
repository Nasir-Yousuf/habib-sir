<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Tour;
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
        $destinations = Destination::where('country', 'Bangladesh')->withCount('tours')->get()->keyBy('slug');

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
        return view('pages.public.about-partners');
    }

    public function faq(): View
    {
        return view('pages.public.faq');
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
