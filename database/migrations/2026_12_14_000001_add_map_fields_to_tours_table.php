<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tours')) {
            Schema::table('tours', function (Blueprint $table) {
                if (! Schema::hasColumn('tours', 'map_location')) {
                    $table->string('map_location')->nullable()->after('destination_id');
                }
                if (! Schema::hasColumn('tours', 'map_embed_url')) {
                    $table->text('map_embed_url')->nullable()->after('map_location');
                }
            });

            $locationMap = [
                'japan-standard-tour-itinerary' => 'Tokyo, Mount Fuji, Kyoto, Fukuoka, Japan',
                '5-days-singapore-standard-tour-package' => 'Singapore',
                'bangladesh-cultural-discovery-tour' => 'Srimangal, Sylhet, Bangladesh',
                'bangladesh-shaktipeeth-pilgrimage-tour' => 'Dhakeshwari Temple, Dhaka, Sitakunda, Sylhet, Bangladesh',
                '7-days-bangladesh-standard-tour' => 'The Sundarbans, Bagerhat, Bangladesh',
                '10-days-bangladesh-standard-tour' => "Srimangal, Rangamati, Cox's Bazar, Bangladesh",
                '10-days-bangladesh-discovery-tour' => "The Sundarbans, Saint Martin's Island, Bangladesh",
                '12-days-village-culture-archaeology-heritage-tour' => 'Sonargaon, Srimangal, Paharpur, Bagerhat, Bangladesh',
                '7-days-bengali-village-homestay-cultural-exchange-tour' => 'Tangail, Manikganj, Bangladesh',
                '10-days-cultural-festival-tour-of-bangladesh' => 'Old Dhaka, Sonargaon, Srimangal, Kushtia, Bangladesh',
                'bangladesh-village-tour-itinerary-for-3-nights-and-4-days' => 'Tangail, Sonargaon, Dhaka, Bangladesh',
                '4-days-3-nights-village-and-heritage-tour-bangladesh' => 'Tangail, Sonargaon, Bangladesh',
                '10-days-archaeological-tour-of-bangladesh' => 'Paharpur Buddhist Monastery, Naogaon, Bogura, Bagerhat, Bangladesh',
                '7-days-bangladesh-highlights-tour' => 'Old Dhaka, The Sundarbans, Bagerhat, Srimangal, Bangladesh',
                'bangladesh-village-tour-itinerary' => 'Manikganj, Dhaka Division, Bangladesh',
                'bandarban-cloud-peaks-nafakhum-waterfall-trek' => 'Bandarban, Boga Lake, Nafakhum Waterfall, Bangladesh',
                '4-days-kaptai-lake-rangamati-family-retreat' => 'Kaptai Lake, Rangamati, Bangladesh',
                '6-days-thailand-bangkok-phuket-holiday' => 'Bangkok, Phuket, Thailand',
                'saint-martins-coral-island-marine-drive-photography-tour' => "Saint Martin's Island, Cox's Bazar, Bangladesh",
                'tanguar-haor-baikka-beel-bird-watching-expedition' => 'Tanguar Haor, Sunamganj, Srimangal, Bangladesh',
                'kuakata-sun-coast-southern-river-documentary-trail' => 'Kuakata Sea Beach, Barisal, Bangladesh',
                'bagerhat-sixty-dome-mosque-sundarbans-heritage-escape' => 'Sixty Dome Mosque, Bagerhat, Khulna, Bangladesh',
            ];

            foreach ($locationMap as $slug => $location) {
                DB::table('tours')
                    ->where('slug', $slug)
                    ->where(function ($q) {
                        $q->whereNull('map_location')->orWhere('map_location', '');
                    })
                    ->update(['map_location' => $location]);

                Cache::forget("tour_detail_{$slug}");
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tours')) {
            Schema::table('tours', function (Blueprint $table) {
                $cols = array_filter(['map_location', 'map_embed_url'], fn ($c) => Schema::hasColumn('tours', $c));
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
