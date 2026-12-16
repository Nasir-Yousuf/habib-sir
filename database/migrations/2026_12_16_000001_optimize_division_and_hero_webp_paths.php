<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('divisions')) {
            foreach (['dhaka', 'chattogram', 'khulna', 'sylhet', 'rajshahi', 'barisal', 'rangpur', 'mymensingh'] as $slug) {
                $webpRel = "assets/images/divisions/{$slug}.webp";
                $jpgRel = "assets/images/divisions/{$slug}.jpg";
                if (file_exists(public_path($webpRel))) {
                    DB::table('divisions')
                        ->where('slug', $slug)
                        ->where('image', $jpgRel)
                        ->update(['image' => $webpRel]);
                }
            }
        }

        if (Schema::hasTable('site_settings')) {
            $replacements = [
                'contact_banner' => ['assets/images/hero-coxs-bazar.jpg', 'assets/images/hero-coxs-bazar.webp'],
                'about_japan_banner' => ['assets/images/japan-banner-collage.jpg', 'assets/images/japan-banner-collage.webp'],
            ];

            foreach ($replacements as $key => [$old, $new]) {
                if (file_exists(public_path($new))) {
                    DB::table('site_settings')
                        ->where('key', $key)
                        ->where('value', $old)
                        ->update(['value' => $new]);
                }
            }
        }
    }

    public function down(): void
    {
        // Non-destructive asset format optimization
    }
};
