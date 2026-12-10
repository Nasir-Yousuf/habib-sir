<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'The Sundarbans',
                'country' => 'Bangladesh',
                'tagline' => 'UNESCO World Heritage Mangrove Forest',
                'description' => "Explore the world's largest mangrove forest, home of the majestic Royal Bengal Tiger, mystical tidal waterways, and unspoiled wilderness. Experience eco-cruises on chartered river cruisers with local naturalist guides.",
                'banner_image' => 'assets/images/sundorbon.webp',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Srimangal (Tea Garden)',
                'country' => 'Bangladesh',
                'tagline' => 'Emerald Rolling Hills & Rainforests',
                'description' => "Immerse yourself in Srimangal’s lush green rolling hills, aromatic estates, indigenous Manipuri and Khasia cultures, and tranquil Lawachara rainforest sanctuary.",
                'banner_image' => 'assets/images/tea-garden.webp',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Kaptai Lake & Rangamati',
                'country' => 'Bangladesh',
                'tagline' => 'Serene Hill Tracts & Turquoise Waters',
                'description' => 'Sail through turquoise waters embraced by emerald peaks in Rangamati, witnessing vibrant tribal lifestyle, the hanging bridge, and magical lakeside sunsets.',
                'banner_image' => 'assets/images/kaptai-lake.webp',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => "Cox's Bazar",
                'country' => 'Bangladesh',
                'tagline' => "World's Longest Natural Sea Beach",
                'description' => 'Feel the golden sand under your feet across 120 uninterrupted kilometers of gentle waves, coastal seafood, marine drive views, and breathtaking sunsets over the Bay of Bengal.',
                'banner_image' => 'assets/images/hero-coxs-bazar.jpg',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Bandarban Hill District',
                'country' => 'Bangladesh',
                'tagline' => 'Mist-Covered Cloud Peaks & Waterfalls',
                'description' => 'Discover the highest peaks of Bangladesh, including Nilgiri, Boga Lake, and Nafakhum falls, combined with the warmth of indigenous hill communities.',
                'banner_image' => 'assets/images/hero-bandarban.webp',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Japan (Tokyo, Kyoto, Fukuoka)',
                'country' => 'Japan',
                'tagline' => 'Land of Rising Sun, Tradition & Modernity',
                'description' => 'Journey across iconic Tokyo skylines, historic temples of Kyoto, Mount Fuji panoramas, and Fukuoka gastronomy with seamless Japanese logistics and hospitality.',
                'banner_image' => 'assets/images/package-1.webp',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Singapore',
                'country' => 'Singapore',
                'tagline' => 'Garden City of Modern Architecture',
                'description' => 'Discover Marina Bay Sands, Gardens by the Bay, Sentosa Island, and world-class retail and culinary culture in one of the safest cities in the world.',
                'banner_image' => 'assets/images/package-2.jpg',
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Thailand',
                'country' => 'Thailand',
                'tagline' => 'Land of Smiles, Golden Temples & Tropical Islands',
                'description' => 'Experience Bangkok’s ornate shrines and vibrant street markets, Phuket and Krabi’s turquoise island coves, and Chiang Mai’s tranquil mountain heritage with seamless hospitality.',
                'banner_image' => 'assets/images/deal-1.webp',
                'is_featured' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'Popular Tourist Place',
                'country' => 'Bangladesh',
                'tagline' => 'Iconic Highlights Across Bangladesh',
                'description' => 'Discover Bangladesh’s premier attractions in one curated guide: the Sundarbans mangrove forest, Cox’s Bazar sea beach, Saint Martin’s Island, Srimangal tea estates, Rangamati and Bandarban hill tracts, UNESCO-listed Paharpur Buddhist Monastery, Lalbagh Fort, Ahsan Manzil, Mahasthangarh, and the Sixty Dome Mosque.',
                'banner_image' => 'assets/images/gov-green.webp',
                'is_featured' => false,
                'sort_order' => 9,
            ],
            [
                'name' => 'Village Heritage Tour',
                'country' => 'Bangladesh',
                'tagline' => 'Rural Tranquility & Centuries-Old Heritage',
                'description' => 'A Village & Heritage Tour in Bangladesh offers a unique journey into the country’s rich cultural roots, traditional lifestyles, and centuries-old history—blending serene rural landscapes, handloom craftsmanship, and riverine hospitality with architectural heritage.',
                'banner_image' => 'assets/images/cat-ancestral.webp',
                'is_featured' => false,
                'sort_order' => 10,
            ],
            [
                'name' => 'Paharpur Buddhist Monastery',
                'country' => 'Bangladesh',
                'tagline' => 'UNESCO World Heritage Somapura Mahavihara',
                'description' => 'Also known as Somapura Mahavihara in Naogaon District, this vast 8th-century Buddhist monastic complex built by King Dharmapala of the Pala Dynasty has been a UNESCO World Heritage Site since 1985. Spanning 27 acres with 177 monastic cells and a 21-meter terraced central shrine adorned with nearly 2,800 terracotta plaques, it stood as one of Asia’s greatest centers of Buddhist learning.',
                'banner_image' => 'assets/images/divisions/rajshahi.webp',
                'is_featured' => true,
                'sort_order' => 11,
            ],
            [
                'name' => 'Kuakata',
                'country' => 'Bangladesh',
                'tagline' => 'Daughter of the Sea — Sunrise & Sunset Beach',
                'description' => 'Located in Patuakhali District along an 18-kilometer coastline of the Bay of Bengal, Kuakata is celebrated as the “Daughter of the Sea” and is one of the rare beaches where visitors can witness both sunrise and sunset directly over the ocean horizon, alongside Fatrar Char mangroves and historic Rakhine Buddhist temples.',
                'banner_image' => 'assets/images/divisions/barisal.webp',
                'is_featured' => true,
                'sort_order' => 12,
            ],
            [
                'name' => "Saint Martin's Island",
                'country' => 'Bangladesh',
                'tagline' => 'Narikel Jinjira — Bangladesh’s Only Coral Island',
                'description' => 'Located about 9 km south of Teknaf in the Bay of Bengal and known locally as Narikel Jinjira (“Coconut Island”), Saint Martin’s Island is Bangladesh’s only coral-bearing island. Celebrated for turquoise waters, white sandy beaches, coconut groves, and the Chhera Dwip reef ecosystem, it is protected under seasonal eco-tourism guidelines from November to January.',
                'banner_image' => 'assets/images/gov-beach.webp',
                'is_featured' => true,
                'sort_order' => 13,
            ],
            [
                'name' => 'Sixty Dome Mosque',
                'country' => 'Bangladesh',
                'tagline' => 'UNESCO Historic Mosque City of Bagerhat',
                'description' => 'Built around 1450–1459 AD in Bagerhat by the Turkic general and saint Khan Jahan Ali during the Bengal Sultanate, the Sixty Dome Mosque (Shat Gombuj Masjid) features 77 roof domes supported by 60 stone pillars, Tughlaq-style brick arches, and terracotta ornamentation. It forms the centerpiece of the Historic Mosque City of Bagerhat UNESCO World Heritage Site.',
                'banner_image' => 'assets/images/gov-history.webp',
                'is_featured' => true,
                'sort_order' => 14,
            ],
        ];

        foreach ($destinations as $dest) {
            Destination::updateOrCreate(
                ['slug' => Str::slug($dest['name'])],
                $dest
            );
        }
    }
}
