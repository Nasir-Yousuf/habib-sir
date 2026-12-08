<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteCacheService
{
    public const HOME_FEATURED_TOURS = 'home_featured_tours';
    public const ALL_CATEGORIES = 'all_categories';
    public const ALL_DESTINATIONS = 'all_destinations';
    public const PUBLIC_DESTINATIONS_ALL = 'public_destinations_all';
    public const DESTINATIONS_WITH_COUNT = 'destinations_with_count';
    public const HOME_LATEST_BLOGS = 'home_latest_blogs';
    public const PUBLIC_GALLERIES = 'public_galleries';
    public const SITE_SETTINGS_MAP = 'site_settings_map';
    public const SITEMAP_XML = 'sitemap_xml';
    public const ADMIN_SIDEBAR_COUNTS = 'admin_sidebar_counts';

    public static function forgetTour(string $slug, int $id, ?string $oldSlug = null): void
    {
        Cache::forget(self::HOME_FEATURED_TOURS);
        Cache::forget(self::DESTINATIONS_WITH_COUNT);
        Cache::forget(self::SITEMAP_XML);
        Cache::forget("tour_detail_{$slug}");
        Cache::forget("tour_related_{$id}");

        if ($oldSlug && $oldSlug !== $slug) {
            Cache::forget("tour_detail_{$oldSlug}");
        }
    }

    public static function forgetDestination(string $slug, ?string $oldSlug = null): void
    {
        Cache::forget(self::ALL_DESTINATIONS);
        Cache::forget(self::DESTINATIONS_WITH_COUNT);
        Cache::forget(self::PUBLIC_DESTINATIONS_ALL);
        Cache::forget(self::SITEMAP_XML);
        Cache::forget("destination_detail_{$slug}");

        if ($oldSlug && $oldSlug !== $slug) {
            Cache::forget("destination_detail_{$oldSlug}");
        }
    }

    public static function forgetCategories(): void
    {
        Cache::forget(self::ALL_CATEGORIES);
        Cache::forget(self::HOME_FEATURED_TOURS);
        Cache::forget(self::SITEMAP_XML);
    }

    public static function forgetBlogs(): void
    {
        Cache::forget(self::HOME_LATEST_BLOGS);
        Cache::forget(self::SITEMAP_XML);
    }

    public static function forgetGalleries(): void
    {
        Cache::forget(self::PUBLIC_GALLERIES);
    }

    public static function forgetSettings(): void
    {
        Cache::forget(self::SITE_SETTINGS_MAP);
    }

    public static function forgetAdminCounts(): void
    {
        Cache::forget(self::ADMIN_SIDEBAR_COUNTS);
    }

    /**
     * Generate a guaranteed unique slug for the given Eloquent model class.
     */
    public static function uniqueSlug(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        if ($base === '') {
            $base = 'item';
        }

        $slug = $base;
        $counter = 2;

        while ($modelClass::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Safely delete an uploaded file stored on the public storage disk.
     */
    public static function deletePublicStorageFile(?string $relativePath): void
    {
        if (!$relativePath || !str_starts_with($relativePath, 'storage/')) {
            return;
        }

        $diskPath = substr($relativePath, strlen('storage/'));
        if ($diskPath !== '' && Storage::disk('public')->exists($diskPath)) {
            Storage::disk('public')->delete($diskPath);
        }
    }
}
