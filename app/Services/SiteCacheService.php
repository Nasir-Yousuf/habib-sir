<?php

namespace App\Services;

use App\Models\Tour;
use Closure;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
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
    public const BLOG_CATEGORIES = 'blog_categories';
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
    public const TRAVEL_AI_SITE_CONTEXT = 'travel_ai_site_context';

    public static function forgetTour(string $slug, int $id, ?string $oldSlug = null): void
    {
        Cache::forget(self::HOME_FEATURED_TOURS);
        Cache::forget(self::DESTINATIONS_WITH_COUNT);
        Cache::forget(self::PUBLIC_DIVISIONS);
        Cache::forget(self::SITEMAP_XML);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);
        Cache::forget("tour_detail_{$slug}");
        Cache::forget("tour_related_{$id}");

        if ($oldSlug && $oldSlug !== $slug) {
            Cache::forget("tour_detail_{$oldSlug}");
        }
    }

    public static function forgetDestination(string $slug, ?string $oldSlug = null, ?int $destinationId = null): void
    {
        Cache::forget(self::ALL_DESTINATIONS);
        Cache::forget(self::DESTINATIONS_WITH_COUNT);
        Cache::forget(self::PUBLIC_DESTINATIONS_ALL);
        Cache::forget(self::HOME_FEATURED_TOURS);
        Cache::forget(self::PUBLIC_GALLERIES);
        Cache::forget(self::PUBLIC_DIVISIONS);
        Cache::forget(self::SITEMAP_XML);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);
        Cache::forget("destination_detail_{$slug}");

        if ($oldSlug && $oldSlug !== $slug) {
            Cache::forget("destination_detail_{$oldSlug}");
        }

        self::forgetTourDetailsForColumn('destination_id', $destinationId);
    }

    public static function forgetCategories(?int $categoryId = null): void
    {
        Cache::forget(self::ALL_CATEGORIES);
        Cache::forget(self::HOME_FEATURED_TOURS);
        Cache::forget(self::SITEMAP_XML);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);

        self::forgetTourDetailsForColumn('category_id', $categoryId);
    }

    private static function forgetTourDetailsForColumn(string $column, ?int $id = null): void
    {
        try {
            if (! Schema::hasTable('tours')) {
                return;
            }

            $slugs = Tour::query()
                ->when($id !== null, fn ($q) => $q->where($column, $id))
                ->pluck('slug');

            foreach ($slugs as $tourSlug) {
                Cache::forget("tour_detail_{$tourSlug}");
            }
        } catch (\Throwable) {
            // Safe no-op during early migrations
        }
    }

    public static function forgetBlogs(): void
    {
        Cache::forget(self::HOME_LATEST_BLOGS);
        Cache::forget(self::BLOG_CATEGORIES);
        Cache::forget(self::SITEMAP_XML);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('blogs')) {
                foreach (\App\Models\Blog::pluck('id') as $blogId) {
                    Cache::forget("blog_recent_{$blogId}");
                }
            }
        } catch (\Throwable) {
            // Safe no-op during early migrations
        }
    }

    public static function forgetGalleries(): void
    {
        Cache::forget(self::PUBLIC_GALLERIES);
        Cache::forget(self::PUBLIC_GALLERY_FOLDERS);
    }

    public static function forgetServices(): void
    {
        Cache::forget(self::PUBLIC_SERVICES);
        Cache::forget(self::SITEMAP_XML);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);
    }

    public static function forgetArchives(): void
    {
        Cache::forget(self::PUBLIC_ARCHIVES);
        Cache::forget(self::SITEMAP_XML);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);
    }

    public static function forgetFaqs(): void
    {
        Cache::forget(self::PUBLIC_FAQS);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);
    }

    public static function forgetPartners(): void
    {
        Cache::forget(self::PUBLIC_PARTNERS);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);
    }

    public static function forgetDivisions(): void
    {
        Cache::forget(self::PUBLIC_DIVISIONS);
        Cache::forget(self::SITEMAP_XML);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);
    }

    public static function forgetCmsSections(): void
    {
        Cache::forget(self::CMS_SECTIONS_MAP);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);
    }

    public static function forgetSettings(): void
    {
        Cache::forget(self::SITE_SETTINGS_MAP);
        Cache::forget(self::TRAVEL_AI_SITE_CONTEXT);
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
     * Resolve display symbol for a currency code.
     */
    public static function currencySymbol(?string $currency = 'BDT'): string
    {
        return match (strtoupper(trim((string) ($currency ?: 'BDT')))) {
            'USD' => '$',
            'JPY' => '¥',
            'EUR' => '€',
            'GBP' => '£',
            default => '৳',
        };
    }

    /**
     * Format a tour price with its currency symbol.
     */
    public static function formatPrice(float|int|string|null $amount, ?string $currency = 'BDT'): string
    {
        if ($amount === null || $amount === '') {
            return '';
        }

        return self::currencySymbol($currency) . number_format((float) $amount);
    }

    /**
     * Normalize a phone number for wa.me links (auto-prefixing local Bangladesh 01... numbers with 88).
     */
    public static function formatWhatsAppNumber(?string $phone, string $fallback = '8801577509112'): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if ($digits === '') {
            return $fallback;
        }

        if (str_starts_with($digits, '01') && strlen($digits) === 11) {
            return '88' . $digits;
        }

        return $digits;
    }

    /**
     * Resolve an appropriately sized, cache-busted logo URL for navigation/header UI slots.
     */
    public static function uiLogoUrl(?string $logoPath = null): string
    {
        $trimmed = ltrim(trim((string) ($logoPath ?: 'assets/images/logo.webp')), '/');

        if ($trimmed === 'assets/images/logo.webp' && file_exists(public_path('assets/images/logo-sm.webp'))) {
            $ver = filemtime(public_path('assets/images/logo-sm.webp'));

            return asset('assets/images/logo-sm.webp') . '?v=' . $ver;
        }

        if (! str_starts_with($trimmed, 'http://') && ! str_starts_with($trimmed, 'https://') && file_exists(public_path($trimmed))) {
            return asset($trimmed) . '?v=' . filemtime(public_path($trimmed));
        }

        return asset($trimmed);
    }

    public static function uiLogoSrcset(?string $logoPath = null): ?string
    {
        $trimmed = ltrim(trim((string) ($logoPath ?: 'assets/images/logo.webp')), '/');
        if ($trimmed !== 'assets/images/logo.webp') {
            return null;
        }

        $variants = [];
        foreach ([64, 128] as $width) {
            $rel = "assets/images/responsive/logo-sm-{$width}w.webp";
            if (file_exists(public_path($rel))) {
                $variants[] = asset($rel) . '?v=' . filemtime(public_path($rel)) . " {$width}w";
            }
        }

        if ($variants === []) {
            return null;
        }

        $variants[] = self::uiLogoUrl($logoPath) . ' 192w';

        return implode(', ', $variants);
    }

    /**
     * Resolve an optimized local copy from public/assets/images/optimized when available, preserving originals.
     */
    public static function optimizedAssetUrl(?string $relativePath, string $fallback = ''): string
    {
        $trimmed = ltrim(trim((string) ($relativePath ?: $fallback)), '/');
        if ($trimmed === '') {
            return '';
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, 'assets/images/')) {
            $optRel = 'assets/images/optimized/' . basename($trimmed);
            if (file_exists(public_path($optRel))) {
                return asset($optRel) . '?v=' . filemtime(public_path($optRel));
            }
        }

        return asset($trimmed);
    }

    /**
     * Resolve responsive src and srcset attributes for card thumbnails when a 400w variant exists.
     *
     * @return array{src: string, srcset: ?string}
     */
    public static function responsiveCardImage(?string $relativePath): array
    {
        $trimmed = ltrim(trim((string) ($relativePath ?: 'assets/images/package-1.webp')), '/');
        if ($trimmed === '' || str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return ['src' => $trimmed !== '' ? $trimmed : asset('assets/images/package-1.webp'), 'srcset' => null];
        }

        $src = self::optimizedAssetUrl($trimmed);
        $stem = pathinfo($trimmed, PATHINFO_FILENAME);
        $cardRel = "assets/images/responsive/{$stem}-400w.webp";

        if ($stem !== '' && file_exists(public_path($cardRel))) {
            $cardSrc = asset($cardRel) . '?v=' . filemtime(public_path($cardRel));

            return ['src' => $src, 'srcset' => "{$cardSrc} 400w, {$src} 640w"];
        }

        return ['src' => $src, 'srcset' => null];
    }

    /**
     * Resolve responsive src and srcset attributes for local hero/banner assets when WebP variants exist.
     *
     * @return array{src: string, srcset: ?string}
     */
    public static function responsiveHeroImage(?string $relativePath): array
    {
        $trimmed = ltrim(trim((string) ($relativePath ?: 'assets/images/sundorbon.webp')), '/');
        if ($trimmed === '' || str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return ['src' => $trimmed !== '' ? $trimmed : asset('assets/images/sundorbon.webp'), 'srcset' => null];
        }

        $info = pathinfo($trimmed);
        $dir = $info['dirname'] ?? '';
        $stem = $info['filename'] ?? '';

        $mainRel = $trimmed;
        $webpRel = ($dir !== '' && $dir !== '.' ? $dir . '/' : '') . $stem . '.webp';
        if (strtolower((string) ($info['extension'] ?? '')) !== 'webp' && file_exists(public_path($webpRel))) {
            $mainRel = $webpRel;
        }

        $src = asset($mainRel);
        if (file_exists(public_path($mainRel))) {
            $src .= '?v=' . filemtime(public_path($mainRel));
        }

        $variants = [];
        foreach ([640, 768, 960, 1280, 1440] as $width) {
            $respRel = "assets/images/responsive/{$stem}-{$width}w.webp";
            if (file_exists(public_path($respRel))) {
                $variants[] = asset($respRel) . '?v=' . filemtime(public_path($respRel)) . " {$width}w";
            }
        }

        if ($variants !== []) {
            $variants[] = "{$src} 1920w";

            return ['src' => $src, 'srcset' => implode(', ', $variants)];
        }

        return ['src' => $src, 'srcset' => null];
    }

    /**
     * Resolve the disk used for admin-uploaded public media assets.
     */
    public static function mediaDisk(): string
    {
        return trim((string) config('filesystems.media_disk', 'public')) ?: 'public';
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
