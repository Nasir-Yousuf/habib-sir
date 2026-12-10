<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            DestinationSeeder::class,
            TourSeeder::class,
            BlogSeeder::class,
            GallerySeeder::class,
            GalleryFolderSeeder::class,
            ServiceSeeder::class,
            ArchiveSeeder::class,
            FaqSeeder::class,
            PartnerSeeder::class,
            CmsSectionSeeder::class,
            DivisionSeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
