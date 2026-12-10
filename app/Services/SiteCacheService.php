<?php

namespace App\Services;

use Closure;
use Illuminate\Http\UploadedFile;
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
    public const PUBLIC_GALLERY_FOLDERS = 'public_gallery_folders';
    public const PUBLIC_SERVICES = 'public_services';
    public const PUBLIC_ARCHIVES = 'public_archives';
    public const PUBLIC_FAQS = 'public_faqs';
    public const PUBLIC_PARTNERS = 'public_partners';
    public const PUBLIC_DIVISIONS = 'public_divisions';
    public const CMS_SECTIONS_MAP = 'cms_sections_map';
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
        Cache::forget(self::HOME_FEATURED_TOURS);
        Cache::forget(self::PUBLIC_GALLERIES);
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
        Cache::forget(self::PUBLIC_GALLERY_FOLDERS);
    }

    public static function forgetServices(): void
    {
        Cache::forget(self::PUBLIC_SERVICES);
    }

    public static function forgetArchives(): void
    {
        Cache::forget(self::PUBLIC_ARCHIVES);
    }

    public static function forgetFaqs(): void
    {
        Cache::forget(self::PUBLIC_FAQS);
    }

    public static function forgetPartners(): void
    {
        Cache::forget(self::PUBLIC_PARTNERS);
    }

    public static function forgetDivisions(): void
    {
        Cache::forget(self::PUBLIC_DIVISIONS);
    }

    public static function forgetCmsSections(): void
    {
        Cache::forget(self::CMS_SECTIONS_MAP);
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
     * Resolve the disk used for admin-uploaded public media assets.
     */
    public static function mediaDisk(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    /**
     * Store an uploaded media file on the configured persistent media disk using its MIME-derived extension.
     */
    public static function storeMediaFile(UploadedFile $file, string $directory, string $prefix): string
    {
        $disk = self::mediaDisk();
        $directory = trim($directory, '/');
        $extension = $file->extension() ?: 'webp';
        $filename = $prefix . '_' . time() . '_' . Str::random(8) . '.' . $extension;
        $relativePath = $directory . '/' . $filename;

        Storage::disk($disk)->putFileAs($directory, $file, $filename);

        if ($disk === 'public') {
            return 'storage/' . $relativePath;
        }

        return Storage::disk($disk)->url($relativePath);
    }

    /**
     * Validation rule allowing local public asset paths, stored uploads, or configured media disk URLs.
     */
    public static function safeAssetPathRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! is_string($value) || trim($value) === '') {
                return;
            }

            $trimmed = trim($value);

            if (preg_match('/[\x00-\x1F\x7F]/', $trimmed) || str_contains($trimmed, '..')) {
                $fail("The {$attribute} contains invalid path characters.");

                return;
            }

            if (preg_match('#^(assets|storage)/[A-Za-z0-9/_\-.]+\.(?:jpg|jpeg|png|webp)$#i', $trimmed)) {
                return;
            }

            $s3Base = rtrim((string) config('filesystems.disks.s3.url'), '/');
            if ($s3Base !== '' && str_starts_with($trimmed, $s3Base . '/') && preg_match('#\.(?:jpg|jpeg|png|webp)(?:\?.*)?$#i', $trimmed)) {
                return;
            }

            $fail("The {$attribute} must be a valid local asset path (assets/... or storage/...) or configured media URL.");
        };
    }

    /**
     * Safely delete an uploaded file stored on the public or configured persistent media disk.
     */
    public static function deletePublicStorageFile(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        if (str_starts_with($relativePath, 'storage/')) {
            $diskPath = substr($relativePath, strlen('storage/'));
            if ($diskPath !== '' && Storage::disk('public')->exists($diskPath)) {
                Storage::disk('public')->delete($diskPath);
            }

            return;
        }

        if (str_starts_with($relativePath, 'http://') || str_starts_with($relativePath, 'https://')) {
            $s3Base = rtrim((string) config('filesystems.disks.s3.url'), '/');
            if ($s3Base !== '' && str_starts_with($relativePath, $s3Base . '/')) {
                $objectKey = ltrim(substr($relativePath, strlen($s3Base . '/')), '/');
                if ($objectKey !== '' && Storage::disk('s3')->exists($objectKey)) {
                    Storage::disk('s3')->delete($objectKey);
                }
            }
        }
    }
}
