<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'name' => 'Kamrul Hasan, PhD',
                'role' => 'Managing Partner, Bongo Tanbo Travels',
                'experience' => '15+ Years Experience',
                'photo' => 'assets/images/partners/kamrul-hasan.webp',
                'tags' => [
                    ['label' => 'Explorer', 'hl' => true],
                    ['label' => 'Regenerative Tourism Advocacy', 'hl' => true],
                    ['label' => 'Professor of Language, Literature & Culture', 'hl' => false],
                    ['label' => 'Inbound Tourism Research', 'hl' => false],
                ],
                'bios' => [
                    'Dr. Kamrul Hasan — Regenerative Tourism Advocate, Professor of Language and Literature, Critical Discourse Analysis Specialist, Travelogue Writer, Fiction Writer, Poet, Researcher, Inbound Tourism Enthusiast, and Outbound Tourism Promoter. His interdisciplinary work bridges language, literature, culture, and tourism, emphasizing sustainable practices, human experiences, and meaningful cultural engagement across local and global contexts.',
                ],
                'roles' => [
                    ['icon' => 'fas fa-layer-group', 'title' => 'Visiting Professor', 'org' => 'Asian University of Bangladesh'],
                    ['icon' => 'fas fa-globe', 'title' => 'Visiting Professor', 'org' => 'Northern University Bangladesh'],
                    ['icon' => 'fas fa-landmark', 'title' => 'Managing Director', 'org' => 'Jovial Pharmaceuticals Ltd'],
                    ['icon' => 'fas fa-briefcase', 'title' => 'Proprietor', 'org' => 'Notun Prokash'],
                    ['icon' => 'fas fa-briefcase', 'title' => 'Executive Director', 'org' => 'The Tamim Group'],
                    ['icon' => 'fas fa-briefcase', 'title' => 'Director (Media & Publication)', 'org' => 'World Travellers Club Ltd. (WTC)'],
                    ['icon' => 'fas fa-briefcase', 'title' => 'Director (Finance)', 'org' => 'United Tourism Stakeholders Association of Bangladesh (UtsHob)'],
                ],
                'edu_title' => 'PhD (Applied Linguistics & ELT)',
                'edu_desc' => '',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Mr. Rezaul Ekram',
                'role' => 'Partner, Bongo Tanbo Travels',
                'experience' => '25+ Years Experience',
                'photo' => 'assets/images/partners/rezaul-ekram.webp',
                'tags' => [
                    ['label' => 'Inbound Tourism', 'hl' => true],
                    ['label' => 'Outbound Tourism', 'hl' => true],
                    ['label' => 'Corporate Travel', 'hl' => false],
                    ['label' => 'Incentive Tourism', 'hl' => false],
                    ['label' => 'Destination Planning', 'hl' => false],
                    ['label' => 'Policy Advocacy', 'hl' => false],
                ],
                'bios' => [
                    'Mr. Rezaul Ekram is a highly respected and accomplished tourism professional with more than 25 years of comprehensive experience in the travel and tourism industry. His expertise spans inbound, outbound, domestic, corporate, and incentive tourism, making him a versatile leader with a deep understanding of both local and international travel markets. Over the years, he has built a reputation for excellence in tourism development, destination promotion, and institutional leadership.',
                    "A visionary in the sector, Mr. Ekram has played a significant role in advancing Bangladesh's tourism industry on the global stage. He is widely recognized for his contributions to policy advocacy, destination planning, and the development of tourism products that highlight the country's rich cultural and natural heritage.",
                    'His distinguished career includes serving as Founder President of the Bangladesh Inbound Tour Operators Association (BDINBOUND), Founder President of the World Travellers Club (WTC), President of the South Asian Tourism Federation (Bangladesh Chapter), Executive Director of the Bangladesh Foundation for Tourism Development, and COO of BITF.',
                ],
                'roles' => [
                    ['icon' => 'fas fa-layer-group', 'title' => 'Founder President', 'org' => 'Bangladesh Inbound Tour Operators Association (BDINBOUND)'],
                    ['icon' => 'fas fa-globe', 'title' => 'Founder President', 'org' => 'World Travellers Club (WTC)'],
                    ['icon' => 'fas fa-landmark', 'title' => 'President', 'org' => 'South Asian Tourism Federation (Bangladesh Chapter)'],
                    ['icon' => 'fas fa-calendar-check', 'title' => 'Chief Operating Officer', 'org' => 'Bangladesh International Tourism Fair (BITF)'],
                    ['icon' => 'fas fa-building', 'title' => 'Executive Director', 'org' => 'Bangladesh Foundation for Tourism Development'],
                    ['icon' => 'fas fa-handshake', 'title' => 'Adviser & Former Director', 'org' => 'TOAB & SATTE Bangladesh Partner'],
                ],
                'edu_title' => 'University of Dhaka',
                'edu_desc' => " — Master's & Bachelor's in Economics · Professional trainings in Leadership, Crisis Management, Project Management & Entrepreneurship",
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Mr. Hyder Lemon',
                'role' => 'Partner & Japan Operations Director, Bongo Tanbo Travels',
                'experience' => '10+ Years Experience',
                'photo' => 'assets/images/partners/lemon.webp',
                'tags' => [
                    ['label' => 'Japan Operations', 'hl' => true],
                    ['label' => 'Cross-Border Hospitality', 'hl' => true],
                    ['label' => 'Inbound & Outbound Logistics', 'hl' => false],
                    ['label' => 'Cultural Exchange', 'hl' => false],
                ],
                'bios' => [
                    'Based in Fukuoka, Japan, Mr. Hyder Lemon leads Bongo Tanbo Travels’ Japanese headquarters and cross-border hospitality operations. He ensures seamless coordination for Japanese guests discovering Bangladesh as well as Bangladeshi travelers exploring Tokyo, Kyoto, Mount Fuji, and Kyushu.',
                    'Combining deep familiarity with Japanese service benchmarks, logistics precision, and Bangladeshi cultural warmth, he oversees direct partner networks with Japanese hotels, transport providers, and academic and cultural delegations.',
                ],
                'roles' => [
                    ['icon' => 'fas fa-building', 'title' => 'Japan Office Director', 'org' => 'Bongo Tanbo Travels — Fukuoka, Japan'],
                    ['icon' => 'fas fa-globe', 'title' => 'Bilateral Tour Coordinator', 'org' => 'Bangladesh–Japan Cultural & Heritage Delegations'],
                    ['icon' => 'fas fa-layer-group', 'title' => 'Logistics & Hospitality Lead', 'org' => 'Inbound & Outbound Ground Operations'],
                    ['icon' => 'fas fa-handshake', 'title' => 'Client Relations Liaison', 'org' => 'Bilingual Traveler Support Desk'],
                ],
                'edu_title' => 'Japan–Bangladesh Cross-Border Hospitality',
                'edu_desc' => ' · International Travel & Logistics Management',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($partners as $partner) {
            Partner::updateOrCreate(['name' => $partner['name']], $partner);
        }
    }
}
