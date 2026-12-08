<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\View\View;

class TouristAttractionController extends Controller
{
    /**
     * All 8 administrative divisions of Bangladesh with their districts, highlights, and matching DB destination slugs.
     */
    public static function divisions(): array
    {
        return [
            'dhaka' => [
                'name' => 'Dhaka',
                'tagline' => 'Capital Heartland, Mughal Heritage & Jamdani Craft',
                'icon' => 'fas fa-landmark',
                'image' => 'assets/images/divisions/dhaka.webp',
                'description' => 'The vibrant capital division blending 17th-century Mughal forts, Pink Palace grandeur, ancient Sonargaon merchant streets, and the riverine pulse of the Buriganga and Padma.',
                'districts' => ['Dhaka', 'Narayanganj', 'Gazipur', 'Tangail', 'Narsingdi', 'Munshiganj', 'Manikganj', 'Faridpur', 'Kishoreganj', 'Madaripur', 'Gopalganj', 'Rajbari', 'Shariatpur'],
                'highlights' => [
                    ['title' => 'Lalbagh Fort & Ahsan Manzil', 'place' => 'Old Dhaka', 'desc' => '17th-century Mughal fortress gardens and the iconic Pink Palace along the Buriganga River.'],
                    ['title' => 'Panam City & Sonargaon', 'place' => 'Narayanganj', 'desc' => 'Abandoned 19th-century merchant street, Folk Arts Museum, and UNESCO-listed Jamdani weaving villages.'],
                    ['title' => 'Padma River & Char Villages', 'place' => 'Munshiganj / Faridpur', 'desc' => 'Traditional country-boat life, hilsa fishing, and scenic crossings across the mighty Padma.'],
                ],
                'destination_slugs' => [],
                'tour_slugs' => ['bangladesh-cultural-discovery-tour', '12-days-village-culture-archaeology-heritage-tour'],
            ],
            'chattogram' => [
                'name' => 'Chattogram',
                'tagline' => 'Longest Sea Beach, Cloud-Kissed Hill Tracts & Coral Island',
                'icon' => 'fas fa-umbrella-beach',
                'image' => 'assets/images/divisions/chattogram.webp',
                'description' => 'Stretching from the world’s longest natural sea beach at Cox’s Bazar and Saint Martin’s Coral Island to the emerald hill tracts of Bandarban, Rangamati, and Kaptai Lake.',
                'districts' => ['Chattogram', "Cox's Bazar", 'Bandarban', 'Rangamati', 'Khagrachari', 'Cumilla', 'Brahmanbaria', 'Chandpur', 'Feni', 'Lakshmipur', 'Noakhali'],
                'highlights' => [
                    ['title' => "Cox's Bazar & Inani Marine Drive", 'place' => "Cox's Bazar", 'desc' => '120 km unbroken golden coastline, coral boulders at Inani, and dramatic sunsets over the Bay of Bengal.'],
                    ['title' => "Saint Martin's Coral Island", 'place' => "Cox's Bazar (Teknaf)", 'desc' => 'Bangladesh’s only coral island with turquoise water, coconut groves, and Chhera Dwip reefs.'],
                    ['title' => 'Nilgiri, Nilachal & Boga Lake', 'place' => 'Bandarban', 'desc' => 'Cloud-draped peaks, Nafakhum waterfalls, Golden Temple, and indigenous Marma & Bawm villages.'],
                    ['title' => 'Kaptai Lake & Shuvolong Falls', 'place' => 'Rangamati', 'desc' => 'Turquoise hill-lake cruises, Chakma heritage markets, and the iconic Hanging Bridge.'],
                    ['title' => 'Sitakunda Chandranath Shaktipeeth', 'place' => 'Chattogram', 'desc' => 'Sacred hilltop shrine and historic coastal pilgrimage trail overlooking the Bay of Bengal.'],
                ],
                'destination_slugs' => ['coxs-bazar', 'bandarban-hill-district', 'kaptai-lake-rangamati'],
                'tour_slugs' => ['10-days-bangladesh-standard-tour', '10-days-bangladesh-discovery-tour', 'bangladesh-shaktipeeth-pilgrimage-tour'],
            ],
            'khulna' => [
                'name' => 'Khulna',
                'tagline' => 'UNESCO Sundarbans Mangroves & 15th-Century Mosque City',
                'icon' => 'fas fa-tree',
                'image' => 'assets/images/divisions/khulna.webp',
                'description' => 'Home to Bangladesh’s two iconic UNESCO World Heritage marvels — the vast Sundarbans mangrove forest of the Royal Bengal Tiger and the 15th-century Sixty Dome Mosque of Bagerhat.',
                'districts' => ['Khulna', 'Bagerhat', 'Satkhira', 'Jashore', 'Kushtia', 'Jhenaidah', 'Magura', 'Narail', 'Chuadanga', 'Meherpur'],
                'highlights' => [
                    ['title' => 'The Sundarbans Mangrove Forest', 'place' => 'Khulna / Bagerhat / Satkhira', 'desc' => 'UNESCO World Heritage tidal mangrove ecosystem, silent canal safaris, spotted deer, and dolphins.'],
                    ['title' => 'Sixty Dome Mosque (Shat Gombuj)', 'place' => 'Bagerhat', 'desc' => '15th-century terracotta Islamic architectural masterpiece built during the Bengal Sultanate.'],
                    ['title' => 'Shilaidaha Kuthibari & Lalon Akhra', 'place' => 'Kushtia', 'desc' => 'Nobel Laureate Rabindranath Tagore’s riverside estate and the mystic Baul music shrine of Lalon Fakir.'],
                ],
                'destination_slugs' => ['the-sundarbans'],
                'tour_slugs' => ['7-days-bangladesh-standard-tour', '10-days-bangladesh-discovery-tour', '12-days-village-culture-archaeology-heritage-tour'],
            ],
            'sylhet' => [
                'name' => 'Sylhet',
                'tagline' => 'Emerald Tea Gardens, Rainforests & Haor Wetlands',
                'icon' => 'fas fa-leaf',
                'image' => 'assets/images/divisions/sylhet.webp',
                'description' => 'Bangladesh’s lush northeastern valley of rolling terraced tea gardens, crystal-blue Lalakhal waters, Lawachara National Park wildlife, and Baikka Beel bird sanctuaries.',
                'districts' => ['Sylhet', 'Moulvibazar (Srimangal)', 'Habiganj', 'Sunamganj'],
                'highlights' => [
                    ['title' => 'Srimangal Tea Estates & Seven-Layer Tea', 'place' => 'Moulvibazar', 'desc' => 'Endless emerald tea slopes, Manipuri handloom villages, and Khasia betel-leaf hill communities.'],
                    ['title' => 'Lawachara Rainforest & Baikka Beel', 'place' => 'Moulvibazar', 'desc' => 'Tropical rainforest home to the endangered Western Hoolock Gibbon and migratory wetland birds.'],
                    ['title' => 'Lalakhal, Ratargul & Tanguar Haor', 'place' => 'Sylhet / Sunamganj', 'desc' => 'Freshwater swamp forest boat trails, emerald mountain river, and expansive haor wetlands.'],
                ],
                'destination_slugs' => ['srimangal-tea-garden'],
                'tour_slugs' => ['bangladesh-cultural-discovery-tour', '10-days-bangladesh-standard-tour', 'bangladesh-shaktipeeth-pilgrimage-tour'],
            ],
            'rajshahi' => [
                'name' => 'Rajshahi',
                'tagline' => 'Ancient Buddhist Monasteries, Silk City & Terracotta Temples',
                'icon' => 'fas fa-university',
                'image' => 'assets/images/divisions/rajshahi.webp',
                'description' => 'The archaeological cradle of Bengal, housing the UNESCO 8th-century Somapura Mahavihara at Paharpur, 3rd-century BCE Mahasthangarh, and ornate Puthia palace temples.',
                'districts' => ['Rajshahi', 'Bogura', 'Naogaon', 'Natore', 'Pabna', 'Sirajganj', 'Chapainawabganj', 'Joypurhat'],
                'highlights' => [
                    ['title' => 'Somapura Mahavihara — Paharpur', 'place' => 'Naogaon', 'desc' => 'UNESCO World Heritage 8th-century Buddhist monastery famed for thousands of terracotta plaques.'],
                    ['title' => 'Mahasthangarh Citadel', 'place' => 'Bogura', 'desc' => 'Oldest known urban archaeological site in Bangladesh (3rd century BCE), ancient Pundranagar.'],
                    ['title' => 'Puthia Temple Complex & Rajshahi Silk', 'place' => 'Rajshahi', 'desc' => '19th-century Govinda terracotta temples, historic zamindar palaces, and artisanal silk weaving.'],
                ],
                'destination_slugs' => [],
                'tour_slugs' => ['bangladesh-cultural-discovery-tour', '12-days-village-culture-archaeology-heritage-tour'],
            ],
            'barisal' => [
                'name' => 'Barisal',
                'tagline' => 'Floating Guava Markets, Backwaters & Kuakata Dual Sun-Beach',
                'icon' => 'fas fa-water',
                'image' => 'assets/images/divisions/barisal.webp',
                'description' => 'Known as the "Venice of Bengal," Barisal enchants travelers with canal-woven floating guava markets, historic paddle-steamer river routes, and Kuakata’s sunrise-and-sunset coastline.',
                'districts' => ['Barishal', 'Patuakhali (Kuakata)', 'Bhola', 'Pirojpur', 'Jhalokathi', 'Barguna'],
                'highlights' => [
                    ['title' => 'Kuakata Sea Beach', 'place' => 'Patuakhali', 'desc' => 'Rare panoramic beach where visitors can witness both sunrise and sunset over the Bay of Bengal.'],
                    ['title' => 'Bhimruli & Atghar Floating Guava Markets', 'place' => 'Jhalokathi / Pirojpur', 'desc' => 'Hundreds of wooden canoes laden with seasonal produce gliding along tranquil backwater canals.'],
                    ['title' => 'Guthia Mosque & Durga Sagar', 'place' => 'Barishal', 'desc' => 'Ornate architectural landmarks and serene heritage lakes in southern Bangladesh.'],
                ],
                'destination_slugs' => [],
                'tour_slugs' => ['10-days-bangladesh-discovery-tour'],
            ],
            'rangpur' => [
                'name' => 'Rangpur',
                'tagline' => 'Kantanagar Terracotta Temple & Northern Rural Heritage',
                'icon' => 'fas fa-gopuram',
                'image' => 'assets/images/divisions/rangpur.webp',
                'description' => 'Northern Bangladesh’s cultural heartland featuring the breathtaking 18th-century Kantanagar terracotta temple in Dinajpur, Tajhat Palace, and plain-land tea gardens of Panchagarh.',
                'districts' => ['Rangpur', 'Dinajpur', 'Panchagarh', 'Thakurgaon', 'Nilphamari', 'Kurigram', 'Gaibandha', 'Lalmonirhat'],
                'highlights' => [
                    ['title' => 'Kantanagar (Kantaji) Terracotta Temple', 'place' => 'Dinajpur', 'desc' => '18th-century navaratna temple adorned with over 15,000 intricate terracotta story panels.'],
                    ['title' => 'Tajhat Palace & Ramsagar', 'place' => 'Rangpur / Dinajpur', 'desc' => 'Grand early-20th-century heritage palace museum and historic man-made lake.'],
                    ['title' => 'Tetulia Tea Estates & Kanchenjunga Views', 'place' => 'Panchagarh', 'desc' => 'Bangladesh’s northernmost frontier where autumn skies reveal distant Himalayan peaks.'],
                ],
                'destination_slugs' => [],
                'tour_slugs' => ['bangladesh-cultural-discovery-tour'],
            ],
            'mymensingh' => [
                'name' => 'Mymensingh',
                'tagline' => 'Brahmaputra Riverbanks, Garo Hills & Folk Traditions',
                'icon' => 'fas fa-seedling',
                'image' => 'assets/images/divisions/mymensingh.webp',
                'description' => 'Blessed by the Old Brahmaputra river, Shashi Lodge heritage architecture, Zainul Abedin Art Museum, and the scenic white-clay ceramic hills of Birisiri near the Garo foothills.',
                'districts' => ['Mymensingh', 'Netrokona (Birisiri)', 'Jamalpur', 'Sherpur'],
                'highlights' => [
                    ['title' => 'Birisiri & Someshwari River', 'place' => 'Netrokona', 'desc' => 'Turquoise china-clay hills, Garo & Hajong indigenous villages, and serene river valleys.'],
                    ['title' => 'Shashi Lodge & Zainul Abedin Museum', 'place' => 'Mymensingh', 'desc' => 'Colonial riverside heritage estate and gallery dedicated to Bangladesh’s master painter.'],
                    ['title' => 'Garo Hills & Gajni Leisure Center', 'place' => 'Sherpur', 'desc' => 'Forested border hills and quiet countryside landscapes ideal for eco-retreats.'],
                ],
                'destination_slugs' => [],
                'tour_slugs' => [],
            ],
        ];
    }

    public function index(): View
    {
        $divisions = self::divisions();

        return view('pages.public.tourist-attractions.index', compact('divisions'));
    }

    public function show(string $division): View
    {
        $divisions = self::divisions();
        abort_unless(isset($divisions[$division]), 404);

        $current = $divisions[$division];

        $destinations = !empty($current['destination_slugs'])
            ? Destination::whereIn('slug', $current['destination_slugs'])->withCount('tours')->get()
            : collect();

        $tours = !empty($current['tour_slugs'])
            ? Tour::whereIn('slug', $current['tour_slugs'])->where('is_active', true)->with(['category', 'destination'])->get()
            : collect();

        return view('pages.public.tourist-attractions.show', [
            'divisionKey' => $division,
            'division' => $current,
            'allDivisions' => $divisions,
            'destinations' => $destinations,
            'tours' => $tours,
        ]);
    }
}
