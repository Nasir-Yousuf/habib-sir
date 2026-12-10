<?php

use App\Services\SiteCacheService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categories')) {
            $orderedSlugs = [
                'inbound-tour-packages' => 1,
                'outbound-tour-packages' => 2,
                'domestic-tour-packages' => 3,
                'specialized-tour-package' => 4,
                'bird-watching-tours' => 5,
                'trekking-packages' => 6,
                'documentary-tours' => 7,
                'photography-tours' => 8,
                'festival-packages' => 9,
                'ancestral-tours' => 10,
                'family-packages' => 11,
            ];

            foreach ($orderedSlugs as $slug => $order) {
                DB::table('categories')
                    ->where('slug', $slug)
                    ->update(['sort_order' => $order]);
            }

            // Ensure NIYD stays at the very last position after Tailor-Made Packages (12)
            $maxOrder = max(12, (int) DB::table('categories')->where('slug', '!=', 'niyd')->max('sort_order'));
            DB::table('categories')
                ->where('slug', 'niyd')
                ->update(['sort_order' => $maxOrder + 1]);
        }

        if (Schema::hasTable('site_settings')) {
            $exists = DB::table('site_settings')->where('key', 'tailor_made_nav_sort_order')->exists();
            if (! $exists) {
                DB::table('site_settings')->insert([
                    'key' => 'tailor_made_nav_sort_order',
                    'value' => '12',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        if (Schema::hasTable('tours')) {
            $imageUpdates = [
                'bangladesh-cultural-discovery-tour' => [
                    'old' => 'assets/images/package-3.jpg',
                    'new' => 'assets/images/tours/bangladesh-cultural-discovery.webp',
                ],
                '7-days-bangladesh-standard-tour' => [
                    'old' => 'assets/images/package-5.jpg',
                    'new' => 'assets/images/tours/7-days-bangladesh-standard.webp',
                ],
                '10-days-bangladesh-standard-tour' => [
                    'old' => 'assets/images/package-6.jpg',
                    'new' => 'assets/images/tours/10-days-bangladesh-standard.webp',
                ],
                '10-days-cultural-festival-tour-of-bangladesh' => [
                    'old' => 'assets/images/cat-festival.webp',
                    'new' => 'assets/images/tours/10-days-cultural-festival.webp',
                ],
                '4-days-3-nights-village-and-heritage-tour-bangladesh' => [
                    'old' => 'assets/images/cat-family.webp',
                    'new' => 'assets/images/tours/4-days-village-heritage.webp',
                ],
                '7-days-bangladesh-highlights-tour' => [
                    'old' => 'assets/images/gov-green.webp',
                    'new' => 'assets/images/tours/7-days-bangladesh-highlights.webp',
                ],
            ];

            foreach ($imageUpdates as $slug => $paths) {
                DB::table('tours')
                    ->where('slug', $slug)
                    ->where(function ($q) use ($paths) {
                        $q->where('featured_image', $paths['old'])
                          ->orWhereNull('featured_image');
                    })
                    ->update(['featured_image' => $paths['new']]);

                Cache::forget("tour_detail_{$slug}");
            }
        }

        SiteCacheService::forgetCategories();
        SiteCacheService::forgetSettings();
        Cache::forget(SiteCacheService::HOME_FEATURED_TOURS);
    }

    public function down(): void
    {
        // Non-destructive ordering and image upgrade migration
    }
};
