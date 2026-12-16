<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $sundarbans = Destination::where('slug', 'the-sundarbans')->first();
        $srimangal = Destination::where('slug', 'srimangal-tea-garden')->first();
        $kaptai = Destination::where('slug', 'kaptai-lake-rangamati')->first();
        $coxs = Destination::where('slug', 'coxs-bazar')->first();
        $bandarban = Destination::where('slug', 'bandarban-hill-district')->first();
        $paharpur = Destination::where('slug', 'paharpur-buddhist-monastery')->first();
        $japan = Destination::where('slug', 'japan-tokyo-kyoto-fukuoka')->first();
        $singapore = Destination::where('slug', 'singapore')->first();

        $items = [
            ['title' => 'Sundarbans Tiger Habitat', 'image_path' => 'assets/images/sundorbon.webp', 'tag' => 'Wilderness', 'destination_id' => $sundarbans?->id, 'sort_order' => 1],
            ['title' => 'Srimangal Green Tea Slopes', 'image_path' => 'assets/images/tea-garden.webp', 'tag' => 'Landscape', 'destination_id' => $srimangal?->id, 'sort_order' => 2],
            ['title' => 'Kaptai Lake Blue Waters', 'image_path' => 'assets/images/kaptai-lake.webp', 'tag' => 'Hill Tracts', 'destination_id' => $kaptai?->id, 'sort_order' => 3],
            ['title' => "Cox's Bazar Golden Sunset", 'image_path' => 'assets/images/hero-coxs-bazar.jpg', 'tag' => 'Beach', 'destination_id' => $coxs?->id, 'sort_order' => 4],
            ['title' => 'Rainforest Cascades', 'image_path' => 'assets/images/gov-waterfalls.webp', 'tag' => 'Waterfalls', 'destination_id' => $bandarban?->id, 'sort_order' => 5],
            ['title' => 'Bay of Bengal Coastline', 'image_path' => 'assets/images/gov-beach.webp', 'tag' => 'Beach', 'destination_id' => $coxs?->id, 'sort_order' => 6],
            ['title' => 'Authentic Bengali Gastronomy', 'image_path' => 'assets/images/gov-food.webp', 'tag' => 'Culture', 'destination_id' => $srimangal?->id, 'sort_order' => 7],
            ['title' => 'Medieval Terracotta Heritage', 'image_path' => 'assets/images/gov-history.webp', 'tag' => 'Heritage', 'destination_id' => $srimangal?->id, 'sort_order' => 8],
            ['title' => 'Japan Traditional Shrines', 'image_path' => 'assets/images/package-1.webp', 'tag' => 'Japan', 'destination_id' => $japan?->id, 'sort_order' => 9],
            ['title' => 'Singapore Marina Bay', 'image_path' => 'assets/images/package-2.jpg', 'tag' => 'Outbound', 'destination_id' => $singapore?->id, 'sort_order' => 10],
            ['title' => 'Bandarban Cloud Peaks', 'image_path' => 'assets/images/hero-bandarban.webp', 'tag' => 'Trekking', 'destination_id' => $bandarban?->id, 'sort_order' => 11],
            ['title' => 'Paharpur Buddhist Stupa', 'image_path' => 'assets/images/package-8.webp', 'tag' => 'Archaeology', 'destination_id' => $paharpur?->id, 'sort_order' => 12],
        ];

        foreach ($items as $item) {
            Gallery::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
