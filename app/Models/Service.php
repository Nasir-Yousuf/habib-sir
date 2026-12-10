<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'icon',
        'cover_image',
        'tagline',
        'description',
        'highlights',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'highlights' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Resolve the cover image asset path for this service, with slug-based defaults.
     */
    public function resolvedCoverImage(?string $fallback = null): string
    {
        if (! empty($this->cover_image)) {
            return $this->cover_image;
        }

        $slugDefaults = [
            'air-ticketing-flight-booking' => 'assets/images/services/air-ticketing.webp',
            'logistics-transportation-support' => 'assets/images/services/logistics-transportation.webp',
            'travel-insurance' => 'assets/images/services/travel-insurance.webp',
            'visa-assistance' => 'assets/images/services/visa-assistance.webp',
            'visa-processing' => 'assets/images/services/visa-processing.webp',
            'resort-stays' => 'assets/images/services/resort-stays.webp',
        ];

        return $slugDefaults[$this->slug] ?? ($fallback ?: 'assets/images/services/services-overview.webp');
    }
}
