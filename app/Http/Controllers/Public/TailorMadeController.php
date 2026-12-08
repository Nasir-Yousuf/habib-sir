<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\SiteCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TailorMadeController extends Controller
{
    public function index(): View
    {
        return view('pages.public.tailor-made');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:191',
            'mobile' => 'required|string|max:50',
            'date' => 'required|date',
            'adults' => 'required|integer|min:1|max:50',
            'children' => 'nullable|integer|min:0|max:50',
            'infants' => 'nullable|integer|min:0|max:20',
            'nights' => 'required|integer|min:1|max:60',
            'hotel_category' => 'required|string|max:100',
            'double_rooms' => 'nullable|integer|min:0|max:30',
            'single_rooms' => 'nullable|integer|min:0|max:30',
            'meal_plan' => 'required|string|max:120',
            'places' => 'required|string|max:255',
            'message' => 'nullable|string|max:1500',
        ]);

        $summaryLines = [
            'Tailor-Made Package Request',
            'Nights: ' . $validated['nights'],
            'Hotel Category: ' . $validated['hotel_category'],
            'Rooms: ' . ($validated['double_rooms'] ?? 0) . ' Double, ' . ($validated['single_rooms'] ?? 0) . ' Single',
            'Infants: ' . ($validated['infants'] ?? 0),
            'Meal Plan: ' . $validated['meal_plan'],
            'Places: ' . $validated['places'],
        ];

        if (!empty($validated['message'])) {
            $summaryLines[] = 'Notes: ' . $validated['message'];
        }

        $booking = Booking::create([
            'tour_id' => null,
            'user_id' => Auth::id(),
            'booking_reference' => 'BTB-' . date('Y') . '-' . strtoupper(Str::random(6)),
            'customer_name' => trim($validated['name']),
            'customer_email' => strtolower(trim($validated['email'])),
            'customer_phone' => trim($validated['mobile']),
            'destination_interest' => Str::limit(trim($validated['places']), 150, ''),
            'departure_date' => $validated['date'],
            'time_slot' => 'Tailor-Made (' . $validated['nights'] . ' Nights)',
            'adults_count' => $validated['adults'],
            'children_count' => $validated['children'] ?? 0,
            'special_requests' => implode("\n", $summaryLines),
            'status' => 'pending',
        ]);

        SiteCacheService::forgetAdminCounts();

        return redirect()->back()->with(
            'success',
            'Your tailor-made package request (' . $booking->booking_reference . ') has been received! Our travel specialists will prepare your custom itinerary within 24 hours.'
        );
    }
}
