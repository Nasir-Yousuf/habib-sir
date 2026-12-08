<?php

use App\Services\SiteCacheService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('destinations')
            ->where('slug', 'bandarban-hill-district')
            ->where('banner_image', 'assets/images/package-5.jpg')
            ->update(['banner_image' => 'assets/images/hero-bandarban.webp']);

        DB::table('galleries')
            ->where('title', 'Bandarban Cloud Peaks')
            ->where('image_path', 'assets/images/package-5.jpg')
            ->update(['image_path' => 'assets/images/hero-bandarban.webp']);

        SiteCacheService::forgetDestination('bandarban-hill-district');
        SiteCacheService::forgetGalleries();
    }

    public function down(): void
    {
        DB::table('destinations')
            ->where('slug', 'bandarban-hill-district')
            ->where('banner_image', 'assets/images/hero-bandarban.webp')
            ->update(['banner_image' => 'assets/images/package-5.jpg']);

        DB::table('galleries')
            ->where('title', 'Bandarban Cloud Peaks')
            ->where('image_path', 'assets/images/hero-bandarban.webp')
            ->update(['image_path' => 'assets/images/package-5.jpg']);

        SiteCacheService::forgetDestination('bandarban-hill-district');
        SiteCacheService::forgetGalleries();
    }
};
