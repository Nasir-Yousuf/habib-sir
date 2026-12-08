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
