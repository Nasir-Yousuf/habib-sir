<?php

namespace Database\Seeders;

use App\Models\Archive;
use Illuminate\Database\Seeder;

class ArchiveSeeder extends Seeder
{
    public function run(): void
    {
        $archives = [
            [
                'slug' => 'lets-travel-to-bhutan',
                'title' => "Let's Travel to Bhutan",
                'subtitle' => 'Exclusive 5-Day Bhutan Tour Package (June 2026)',
                'badge' => 'Special Campaign',
                'dates' => '15–19 June, 2026',
                'duration' => '5 Days, 4 Nights',
                'highlight' => "Tiger's Nest Monastery (Paro Taktsang)",
                'image' => 'assets/images/archive/bhutan-tour.webp',
                'excerpt' => 'Bongo Tanbo Travels launched a specialized travel package to Bhutan featuring a 5-day, 4-night itinerary highlighting the serene Himalayan valleys and iconic Tiger’s Nest Monastery.',
                'overview' => 'Bongo Tanbo Travels has launched a specialized travel package to Bhutan, featuring a 5-day, 4-night itinerary scheduled for 15–19 June, 2026. The campaign focuses on the scenic serenity of the Himalayan Kingdom, specifically highlighting the iconic Tiger’s Nest Monastery alongside Paro and Thimphu cultural landmarks.',
                'details' => [
                    ['label' => 'Company', 'value' => 'Bongo Tanbo Travels'],
                    ['label' => 'Package Duration', 'value' => '5 Days, 4 Nights'],
                    ['label' => 'Scheduled Dates', 'value' => '15–19 June, 2026'],
                    ['label' => 'Primary Visual Focus', 'value' => "Tiger's Nest Monastery"],
                    ['label' => 'Contact Information', 'value' => '+8801612320995 | +8801577509112'],
                ],
                'highlights' => [
                    'Guided cultural excursion to Paro Taktsang (Tiger’s Nest Monastery)',
                    'Curated boutique Himalayan accommodation and all ground transfers',
                    'Bilingual coordination and sustainable tourism guidance',
                ],
                'gallery' => [
                    'assets/images/archive/bhutan-tour.webp',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'japan-to-bangladesh-bangladesh-culture-and-history-tour',
                'title' => 'Japan to Bangladesh — Culture & History Tour',
                'subtitle' => 'May 14, 2026 (Thursday) ~ May 20, 2026',
                'badge' => 'Inbound Delegation',
                'dates' => 'May 14 – May 20, 2026',
                'duration' => '7 Days, 6 Nights',
                'highlight' => 'Bangladesh Culture, Heritage & Gastronomy',
                'image' => 'assets/images/archive/japan-to-bd-2026.webp',
                'excerpt' => 'A curated cultural exchange journey welcoming Japanese guests to experience the authentic heritage, lush landscapes, and culinary warmth of Bangladesh.',
                'overview' => 'A special Japan-to-Bangladesh cultural exchange journey designed for travelers eager to learn about South Asian history, engage with local artisans and communities, explore lush riverine landscapes, and savor authentic Bangladeshi gastronomy.',
                'details' => [
                    ['label' => 'Company', 'value' => 'Bongo Tanbo Travels (Bangladesh–Japan JV)'],
                    ['label' => 'Package Duration', 'value' => '7 Days, 6 Nights'],
                    ['label' => 'Scheduled Dates', 'value' => 'May 14, 2026 ~ May 20, 2026'],
                    ['label' => 'Primary Focus', 'value' => 'Culture, History & Local Immersion'],
                    ['label' => 'Bilingual Support', 'value' => 'Japanese & Bengali Tour Coordinators'],
                ],
                'highlights' => [
                    'Interacting with local culture, heritage villages, and master artisans',
                    'Rich nature and serene riverine landscapes across historic Bengal',
                    'Authentic gourmet and traditional Bangladeshi food experiences',
                ],
                'gallery' => [
                    'assets/images/archive/japan-to-bd-2026.webp',
                    'assets/images/gov-history.webp',
                    'assets/images/gov-food.webp',
                    'assets/images/tea-garden.webp',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($archives as $archive) {
            Archive::updateOrCreate(['slug' => $archive['slug']], $archive);
        }
    }
}
