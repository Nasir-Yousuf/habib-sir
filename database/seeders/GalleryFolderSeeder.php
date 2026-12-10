<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\GalleryFolder;
use Illuminate\Database\Seeder;

class GalleryFolderSeeder extends Seeder
{
    public function run(): void
    {
        $folder3 = $this->upsertFolder(
            'japanese-guest',
            3,
            [
                'title' => 'Japanese Guest',
                'subtitle' => 'May 18, 2026: Memorable moments from the Japanese tourists’ visit to Bangladesh organized by Bongo Tanbo Travels.',
                'banner_image' => 'assets/images/archive/japan-to-bd-2026.webp',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $folder5 = $this->upsertFolder(
            'may-2026-japanese-tourists',
            5,
            [
                'title' => 'May 2026 Japanese Tourists',
                'subtitle' => 'Highlights from our May 2026 Japan-to-Bangladesh cultural, nature, and heritage expedition.',
                'banner_image' => 'assets/images/package-1.webp',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $folderPhotos = [
            ['folder_id' => $folder3->id, 'title' => 'Cultural Exchange in Bangladesh', 'image_path' => 'assets/images/archive/japan-to-bd-2026.webp', 'tag' => 'Japanese Guest', 'sort_order' => 101],
            ['folder_id' => $folder3->id, 'title' => 'Heritage Monuments & Architecture', 'image_path' => 'assets/images/gov-history.webp', 'tag' => 'Japanese Guest', 'sort_order' => 102],
            ['folder_id' => $folder3->id, 'title' => 'Authentic Bengali Cuisine', 'image_path' => 'assets/images/gov-food.webp', 'tag' => 'Japanese Guest', 'sort_order' => 103],
            ['folder_id' => $folder3->id, 'title' => 'Srimangal Tea Estates', 'image_path' => 'assets/images/tea-garden.webp', 'tag' => 'Japanese Guest', 'sort_order' => 104],
            ['folder_id' => $folder3->id, 'title' => 'Sundarbans Eco-Cruise', 'image_path' => 'assets/images/sundorbon.webp', 'tag' => 'Japanese Guest', 'sort_order' => 105],
            ['folder_id' => $folder3->id, 'title' => 'Kaptai Lake Hill Tracts', 'image_path' => 'assets/images/kaptai-lake.webp', 'tag' => 'Japanese Guest', 'sort_order' => 106],
            ['folder_id' => $folder5->id, 'title' => 'May 2026 Delegation Welcome', 'image_path' => 'assets/images/archive/japan-to-bd-2026.webp', 'tag' => 'May 2026 Japanese Tourists', 'sort_order' => 201],
            ['folder_id' => $folder5->id, 'title' => 'Village & Artisan Discovery', 'image_path' => 'assets/images/cat-ancestral.webp', 'tag' => 'May 2026 Japanese Tourists', 'sort_order' => 202],
            ['folder_id' => $folder5->id, 'title' => 'Riverside & Delta Landscapes', 'image_path' => 'assets/images/gov-green.webp', 'tag' => 'May 2026 Japanese Tourists', 'sort_order' => 203],
            ['folder_id' => $folder5->id, 'title' => 'Rainforest & Waterfalls', 'image_path' => 'assets/images/gov-waterfalls.webp', 'tag' => 'May 2026 Japanese Tourists', 'sort_order' => 204],
            ['folder_id' => $folder5->id, 'title' => 'Golden Coast Sunset', 'image_path' => 'assets/images/hero-coxs-bazar.jpg', 'tag' => 'May 2026 Japanese Tourists', 'sort_order' => 205],
            ['folder_id' => $folder5->id, 'title' => 'Bangladesh–Japan Friendship', 'image_path' => 'assets/images/package-1.webp', 'tag' => 'May 2026 Japanese Tourists', 'sort_order' => 206],
        ];

        foreach ($folderPhotos as $photo) {
            Gallery::updateOrCreate(
                ['title' => $photo['title'], 'folder_id' => $photo['folder_id']],
                $photo
            );
        }
    }

    private function upsertFolder(string $slug, int $preferredId, array $attributes): GalleryFolder
    {
        $folder = GalleryFolder::firstOrNew(['slug' => $slug]);
        if (! $folder->exists && ! GalleryFolder::whereKey($preferredId)->exists()) {
            $folder->id = $preferredId;
        }
        $folder->fill($attributes);
        $folder->save();

        return $folder;
    }
}
