<?php

namespace App\Models;

use App\Services\SiteCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tour_id',
        'booking_reference',
        'customer_name',
        'customer_email',
        'customer_phone',
        'destination_interest',
        'departure_date',
        'time_slot',
        'adults_count',
        'children_count',
        'infants_count',
        'unit_price',
        'total_price',
        'currency',
        'special_requests',
        'notes',
        'status',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'adults_count' => 'integer',
        'children_count' => 'integer',
        'infants_count' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function resolvedTourTitle(): string
    {
        return $this->tour?->title ?? ($this->destination_interest ?: 'Custom Inquiry');
    }

    public function resolvedCurrency(): string
    {
        return strtoupper((string) ($this->currency ?: $this->tour?->currency ?: 'BDT'));
    }

    public function resolvedTotalPrice(): ?float
    {
        if ($this->total_price !== null) {
            return (float) $this->total_price;
        }

        if ($this->tour && $this->tour->starting_price !== null) {
            return (float) $this->tour->starting_price * max(1, (int) $this->adults_count);
        }

        return null;
    }

    public function formattedTotalPrice(): string
    {
        $amount = $this->resolvedTotalPrice();
        if ($amount === null) {
            return '';
        }

        return SiteCacheService::formatPrice($amount, $this->resolvedCurrency());
    }
}
