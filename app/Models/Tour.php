<?php

namespace App\Models;

use App\Services\SiteCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'destination_id',
        'map_location',
        'map_embed_url',
        'title',
        'slug',
        'duration_days',
        'duration_nights',
        'places_count',
        'starting_price',
        'currency',
        'badge_text',
        'overview',
        'inclusions',
        'exclusions',
        'difficulty',
        'featured_image',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'inclusions' => 'array',
        'exclusions' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'starting_price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function itineraries()
    {
        return $this->hasMany(TourItinerary::class)->orderBy('day_number');
    }

    public function images()
    {
        return $this->hasMany(TourImage::class)->orderBy('sort_order');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function formattedPrice(int $multiplier = 1): string
    {
        if ($this->starting_price === null) {
            return '';
        }

        return SiteCacheService::formatPrice((float) $this->starting_price * max(1, $multiplier), $this->currency);
    }

    public function resolvedFeaturedImage(): string
    {
        $candidates = array_filter([
            $this->featured_image,
            $this->destination?->banner_image,
            $this->relationLoaded('images') ? $this->images->first()?->image_path : null,
            'assets/images/package-1.webp',
        ]);

        foreach ($candidates as $path) {
            $trimmed = trim((string) $path);
            if ($trimmed === '') {
                continue;
            }
            if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
                return $trimmed;
            }
            $normalized = ltrim($trimmed, '/');
            if (file_exists(public_path($normalized))) {
                return $normalized;
            }
        }

        return 'assets/images/package-1.webp';
    }

    public function resolvedMapLocation(): string
    {
        $custom = trim((string) $this->map_location);
        if ($custom !== '') {
            return $custom;
        }

        if ($this->destination) {
            $parts = array_filter([
                trim((string) $this->destination->name),
                trim((string) $this->destination->country),
            ]);
            if (! empty($parts)) {
                return implode(', ', $parts);
            }
        }

        return trim((string) $this->title);
    }

    public function resolvedMapEmbedUrl(): string
    {
        $customUrl = trim((string) $this->map_embed_url);
        if ($customUrl !== '' && self::isSafeMapUrl($customUrl)) {
            return $customUrl;
        }

        $location = $this->resolvedMapLocation();

        return 'https://maps.google.com/maps?q=' . rawurlencode($location) . '&t=&z=7&ie=UTF8&iwloc=&output=embed';
    }

    public function resolvedMapExternalUrl(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($this->resolvedMapLocation());
    }

    public static function isSafeMapUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (! is_array($parts) || ($parts['scheme'] ?? '') !== 'https') {
            return false;
        }

        $host = strtolower((string) ($parts['host'] ?? ''));

        return in_array($host, [
            'www.google.com',
            'google.com',
            'maps.google.com',
            'www.openstreetmap.org',
            'openstreetmap.org',
        ], true);
    }
}
