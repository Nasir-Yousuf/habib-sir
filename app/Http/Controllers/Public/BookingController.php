<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingStoreRequest;
use App\Models\Booking;
use App\Models\User;
use App\Services\SiteCacheService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function store(BookingStoreRequest $request)
    {
        $validated = $request->validated();
        $validated['customer_email'] = strtolower(trim($validated['customer_email']));
        $validated['booking_reference'] = 'BTB-' . date('Y') . '-' . strtoupper(Str::random(6));
        $validated['status'] = 'pending';
        $validated['time_slot'] = !empty($validated['time_slot']) ? $validated['time_slot'] : 'Flexible Schedule';
        $validated['adults_count'] = $validated['adults_count'] ?? 1;
        $validated['children_count'] = $validated['children_count'] ?? 0;

        if (Auth::check()) {
            $validated['user_id'] = Auth::id();
        }

        $booking = Booking::create($validated);
        SiteCacheService::forgetAdminCounts();

        return redirect()->back()->with('success', 'Your booking inquiry (' . $booking->booking_reference . ') has been successfully received! Our trip advisor will contact you within 24 hours to confirm details.');
    }

    /**
     * Traveler booking dashboard.
     */
    public function myBookings()
    {
        /** @var User $user */
        $user = Auth::user();

        $bookings = $this->accessibleBookingsQuery($user)
            ->with('tour')
            ->latest()
            ->paginate(10);

        return view('pages.public.my-bookings', compact('bookings', 'user'));
    }

    /**
     * Allow an authenticated traveler to cancel their own pending inquiry.
     */
    public function cancel(string $reference)
    {
        /** @var User $user */
        $user = Auth::user();

        $booking = $this->accessibleBookingsQuery($user)
            ->where('booking_reference', $reference)
            ->firstOrFail();

        if ($booking->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending inquiries can be cancelled online. Please contact our support team.');
        }

        $booking->update(['status' => 'cancelled']);
        SiteCacheService::forgetAdminCounts();

        return redirect()->back()->with('info', 'Booking inquiry ' . $booking->booking_reference . ' has been cancelled.');
    }

    /**
     * Printable / PDF-ready tour voucher.
     */
    public function voucher(string $reference)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = Booking::with(['tour.category', 'tour.images'])
            ->where('booking_reference', $reference);

        if ($user->role !== 'admin') {
            $query = $this->accessibleBookingsQuery($user, $query);
        }

        $booking = $query->firstOrFail();

        return view('pages.public.booking-voucher', compact('booking'));
    }

    /**
     * Restrict booking access to the owning account, or guest bookings matching a verified email.
     */
    private function accessibleBookingsQuery(User $user, ?Builder $baseQuery = null): Builder
    {
        $query = $baseQuery ?? Booking::query();

        return $query->where(function (Builder $q) use ($user) {
            $q->where('user_id', $user->id);

            if ($user->hasVerifiedEmail()) {
                $q->orWhere(function (Builder $guestQuery) use ($user) {
                    $guestQuery->whereNull('user_id')
                        ->whereRaw('LOWER(customer_email) = ?', [strtolower($user->email)]);
                });
            }
        });
    }
}
