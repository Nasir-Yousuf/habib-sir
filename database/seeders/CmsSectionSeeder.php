<?php

namespace Database\Seeders;

use App\Models\CmsSection;
use Illuminate\Database\Seeder;

class CmsSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'key' => 'home_riverine',
                'title' => 'A Riverine',
                'subtitle' => 'Country',
                'image_path' => null,
                'content' => [
                    'badge' => 'Bangladesh',
                    'description' => 'Bangladesh, located in South Asia, is a beautiful riverine country blessed with natural diversity and cultural richness. Surrounded by India and Myanmar and bordered by the Bay of Bengal, it covers about {bd_area} and is home to over {bd_population} people. The capital, {bd_capital}, is a bustling hub of business and culture. Bangladesh is known for its green landscape, fertile plains, vibrant traditions, and friendly people.',
                    'tags' => ['Green Landscape', 'Fertile Plains', 'Bay of Bengal', 'Vibrant Culture', 'Friendly People'],
                ],
            ],
            [
                'key' => 'home_about',
                'title' => 'A Bridge of Warm Hospitality & Precision',
                'subtitle' => 'About Us',
                'image_path' => 'assets/images/about-img.webp',
                'content' => [
                    'description' => 'Established as a Bangladesh–Japan joint venture, Bongo Tanbo Travels is a trusted name in the travel and tourism industry. We combine global expertise, cultural understanding, and professional excellence to deliver seamless travel experiences across Bangladesh, Japan, and beyond.',
                    'quote' => '“Bangladeshi hospitality and Japanese precision make every journey a lifetime memory.”',
                    'features' => [
                        'Trusted local travel experts',
                        'Many years of experience',
                        'Flexible, hassle-free booking',
                        'Real-time itinerary updates',
                    ],
                ],
            ],
            [
                'key' => 'home_why_choose_us',
                'title' => 'Why Choose Us?',
                'subtitle' => 'Bongo Tanbo Travels',
                'image_path' => 'assets/images/bg-choose-us.webp',
                'content' => [
                    'intro' => 'Because you deserve more than just a trip—you deserve an experience that stays with you for a lifetime.',
                    'cards' => [
                        ['icon' => 'fas fa-user-tie', 'title' => 'Experienced Travel Experts Who Care', 'description' => 'Our passionate and highly skilled team goes beyond basic planning. We pay attention to every detail, ensuring your journey is smooth, personalized, and unforgettable.'],
                        ['icon' => 'fas fa-globe-americas', 'title' => 'A Trusted Global Network', 'description' => 'With strong partnerships around the world, we guarantee reliability, quality service, and seamless coordination—no matter where you travel.'],
                        ['icon' => 'fas fa-tags', 'title' => 'Exceptional Value for Every Budget', 'description' => 'We believe great travel should be accessible. That’s why we offer premium services at competitive prices—giving you the best without compromise.'],
                        ['icon' => 'fas fa-map-marked-alt', 'title' => 'Tailor-Made Experiences', 'description' => 'Your journey is unique—and it should feel that way. We design customized itineraries that reflect your interests, preferences, and dreams.'],
                        ['icon' => 'fas fa-hiking', 'title' => 'Professional Guides Who Enrich Your Journey', 'description' => 'Our knowledgeable and friendly guides don’t just show destinations—they bring them to life with stories, insights, and local expertise.'],
                        ['icon' => 'fas fa-headset', 'title' => 'End-to-End Travel Support', 'description' => 'Travel with confidence knowing we are always just a call away. Anytime, anywhere—we’re here to support you at every single step.'],
                    ],
                ],
            ],
            [
                'key' => 'home_promo_deals',
                'title' => 'Promotional Deals',
                'subtitle' => 'Special Offers',
                'image_path' => 'assets/images/deal-bg.webp',
                'content' => [
                    'cards' => [
                        ['title' => "Explore\nDestinations\nSave More Every Trip", 'bg_image' => 'assets/images/deal-1.webp', 'badge_image' => 'assets/images/badge-1.webp'],
                        ['title' => "Plan Ahead,\nTravel Smart\nSave Big On Vacations", 'bg_image' => 'assets/images/deal-2.webp', 'badge_image' => 'assets/images/badge-2.webp'],
                        ['title' => "Experience\nThe Best Trips\nAt Best Rates", 'bg_image' => 'assets/images/deal-3.webp', 'badge_image' => 'assets/images/badge-3.webp'],
                    ],
                ],
            ],
            [
                'key' => 'home_popular_collage',
                'title' => 'Popular In Bangladesh',
                'subtitle' => 'Our Recommendations',
                'image_path' => 'assets/images/gov-bg.webp',
                'content' => [
                    'items' => [
                        ['tag' => 'Charming', 'title' => 'Waterfalls', 'image' => 'assets/images/gov-waterfalls.webp', 'query_key' => 'search', 'query_val' => 'Waterfall'],
                        ['tag' => 'Beautiful', 'title' => 'Beach', 'image' => 'assets/images/gov-beach.webp', 'query_key' => 'destination', 'query_val' => 'coxs-bazar'],
                        ['tag' => 'Tasty', 'title' => 'Food', 'image' => 'assets/images/gov-food.webp', 'query_key' => 'category', 'query_val' => 'inbound-tour-packages'],
                        ['tag' => 'Attractive', 'title' => 'Green', 'image' => 'assets/images/gov-green.webp', 'query_key' => 'destination', 'query_val' => 'srimangal-tea-garden'],
                        ['tag' => 'Heritage Tour', 'title' => 'Historical', 'image' => 'assets/images/gov-history.webp', 'query_key' => 'search', 'query_val' => 'Heritage'],
                        ['tag' => 'Luxury', 'title' => 'Comfort', 'image' => 'assets/images/gov-luxury.webp', 'query_key' => 'sort', 'query_val' => 'price_desc'],
                    ],
                ],
            ],
            [
                'key' => 'home_cta_highlight',
                'title' => 'Dream Trip Starts Here — Tailored Trips For You',
                'subtitle' => 'Travel Highlight',
                'image_path' => 'assets/images/cta-bg.webp',
                'content' => [
                    'button_text' => 'Book Now',
                    'button_url' => '#heroBookingForm',
                ],
            ],
            [
                'key' => 'home_section_headers',
                'title' => 'Our Tour Packages',
                'subtitle' => 'Explore Best Offers',
                'image_path' => 'assets/images/blog-bg.webp',
                'content' => [
                    'categories_subtitle' => 'Our Top Destination Packages',
                    'categories_title' => 'Inspiration For Future Travel',
                    'categories_desc' => 'Our curated destination passes save you more than individual tickets for your tailored holiday experience.',
                    'blogs_subtitle' => 'Latest Blog & Experience',
                    'blogs_title' => "Latest Travel Insights and\nDestination Guides",
                ],
            ],
            [
                'key' => 'about_page',
                'title' => 'Blending Bangladeshi Warmth with Japanese Excellence',
                'subtitle' => 'OUR HERITAGE',
                'image_path' => 'assets/images/about-img.webp',
                'content' => [
                    'paragraph_1' => 'Bongo Tanbo Travels was established as a premier Bangladesh–Japan joint venture with a clear mission: to showcase the breathtaking biodiversity, historical splendor, and cultural warmth of Bangladesh to global travelers, while providing Bangladeshi holidaymakers with meticulously planned journeys to Japan and beyond.',
                    'quote' => '“Bangladeshi hospitality and Japanese precision make every journey a lifetime memory.”',
                    'paragraph_2' => 'Our dual headquarters in Fukuoka, Japan and Uttara, Dhaka, Bangladesh allow us to maintain direct relationships with airlines, top eco-resorts, local community leaders, and government agencies. We eliminate middle-agents, ensuring unmatched accountability, safety, and authenticity.',
                    'commitment_subtitle' => 'OUR COMMITMENT',
                    'commitment_title' => 'Why Travel With Us?',
                    'commitment_cards' => [
                        ['icon' => 'fas fa-shield-alt', 'title' => 'Safety & Precision', 'description' => 'Every vehicle, vessel, hotel, and guide is rigorously vetted according to Japanese safety benchmarks.'],
                        ['icon' => 'fas fa-heart', 'title' => 'Genuine Local Immersion', 'description' => 'We take you beyond ordinary tourist stops into tea plucking villages, artisan potteries, and tribal hamlets.'],
                        ['icon' => 'fas fa-clock', 'title' => '24/7 Dedicated Support', 'description' => 'Our bilingual customer assistance coordinators in Dhaka and Fukuoka support you at every milestone.'],
                    ],
                ],
            ],
            [
                'key' => 'partners_page',
                'title' => 'About Our Partners',
                'subtitle' => 'Trusted partnerships built on years of experience, delivering exceptional travel experiences across Bangladesh and beyond.',
                'image_path' => null,
                'content' => [
                    'quote' => '“Travel is not an escape, but a return to the earth—more aware, more accountable, and more alive.”',
                ],
            ],
            [
                'key' => 'privacy_policy',
                'title' => 'Privacy Policy – Bongo Tanbo Travels',
                'subtitle' => 'Transparency, Trust & Data Protection',
                'image_path' => null,
                'content' => [
                    'intro' => 'Your privacy is important to us. We are committed to protecting your personal information and ensuring transparency in how we use it. At Bongo Tanbo Travels, we collect and use your information only to provide better travel services and improve your overall experience.',
                    'collect_items' => [
                        'Personal details (name, phone number, email address)',
                        'Passport and travel-related information (when required for booking or visa processing)',
                        'Payment-related details (processed securely through verified payment channels)',
                        'Browsing data (essential cookies, IP address, and device information)',
                    ],
                    'use_items' => [
                        'Process bookings, tailor-made inquiries, and travel arrangements',
                        'Provide customer support and bilingual coordinator communication',
                        'Improve our website performance and travel services',
                        'Send important itinerary updates and booking notifications',
                    ],
                    'protection_text' => 'We take appropriate security measures to protect your personal data from unauthorized access, misuse, or disclosure. We only share information when necessary with airlines, hotels, visa processing authorities, and payment providers. We never sell or rent your personal information to third parties.',
                    'rights_text' => 'You have the right to request access to your personal data, ask for corrections, or request deletion where applicable. Travelers are responsible for providing accurate personal and passport information during booking.',
                    'service_policy_items' => [
                        'All services are subject to availability and final confirmation.',
                        'Prices may change based on availability and external providers.',
                        'Valid travel documents (passport, visa, permits) are the responsibility of the traveler.',
                        'Delays or disruptions caused by airlines, weather, or external factors are beyond our control.',
                        'Customers must follow international and local travel rules and regulations.',
                    ],
                    'commitment_text' => 'At Bongo Tanbo Travels, we are dedicated to maintaining trust, transparency, and customer satisfaction in every service we provide.',
                ],
            ],
            [
                'key' => 'terms_conditions',
                'title' => 'Terms & Conditions',
                'subtitle' => 'Booking Guidelines, Client Responsibilities & Refund Policy',
                'image_path' => null,
                'content' => [
                    'notice' => 'Please read these Terms & Conditions carefully. By booking with Bongo Tanbo Travels, you acknowledge and agree to the policies below, designed to ensure transparency and fairness.',
                    'terms_list' => [
                        'Booking & Confirmation: All bookings are subject to availability and confirmation from airlines, hotels, and service providers. A booking is confirmed upon receipt of required full or partial payment.',
                        'Pricing & Payments: Prices may vary due to airfare, hotel rates, exchange rates, or seasonal demand. Final pricing is confirmed at booking.',
                        'Client Responsibilities: Clients must provide accurate personal and passport information and ensure passport validity and destination entry compliance.',
                        'Visa & Travel Documentation: Visa approval rests solely with the respective embassy or authority; Bongo Tanbo Travels is not liable for embassy delays or rejections.',
                        'Changes & Cancellations: Change or cancellation requests must be submitted in writing via official channels and are subject to provider fees and availability.',
                        'Third-Party Services: Bongo Tanbo Travels acts as an intermediary for airlines, hotels, and transport providers and is not liable for delays or disruptions caused by third parties.',
                        'Travel Risks & Insurance: We strongly recommend purchasing comprehensive travel insurance to cover unforeseen weather, health, or travel disruptions.',
                        'Conduct & Compliance: Travelers must respect local laws, customs, and regulations at all destinations.',
                        'Force Majeure: We are not liable for delays or cancellations resulting from natural disasters, pandemics, strikes, or government restrictions.',
                        'Policy Updates: Terms may be updated periodically on this page.',
                    ],
                    'refund_policy_items' => [
                        'General Refund Terms: Refund eligibility depends on the policies of airlines, hotels, and local service providers communicated at booking.',
                        'Cancellation & Refund Process: Requests must be submitted within the applicable timeframe; refunds are processed after confirmation from service providers.',
                        'Deductions & Charges: Administrative fees, service charges, and processing costs may be deducted. Promotional or non-refundable fares are excluded.',
                        'Flight Ticket Refunds: Subject to airline fare rules and airline processing timelines.',
                        'Visa-Related Cases: Visa processing fees and associated administrative charges are non-refundable.',
                        'No-Show & Unused Services: No refunds apply for no-shows or unused services once a trip has commenced.',
                        'Processing Time: Refund timelines depend on banks, payment gateways, and third-party providers.',
                    ],
                    'commitment_text' => 'At Bongo Tanbo Travels, we are dedicated to delivering honest, transparent, and customer-focused travel services.',
                ],
            ],
            [
                'key' => 'about_bangladesh',
                'title' => 'The Land of Rivers & Timeless Beauty',
                'subtitle' => 'ABOUT BANGLADESH',
                'image_path' => null,
                'content' => [
                    'hero_badge' => "Discover South Asia's Hidden Gem",
                    'hero_lead' => "A riverine nation of extraordinary beauty — where ancient civilizations, six seasons of nature, 64 vibrant districts, and the warmth of 170 million people come together to create one of Asia's most authentic travel destinations.",
                    'stats' => [
                        ['value' => '120 km+', 'label' => 'Longest Sea Beach'],
                        ['value' => '6', 'label' => 'Unique Seasons'],
                        ['value' => '700+', 'label' => 'Rivers'],
                        ['value' => '3', 'label' => 'UNESCO Heritage Sites'],
                    ],
                    'fact_cards' => [
                        ['icon' => 'fas fa-globe-asia', 'title' => 'South Asian Heartland', 'desc' => 'Located at the Bay of Bengal delta, bordering India and Myanmar ({bd_area}).'],
                        ['icon' => 'fas fa-water', 'title' => '700+ Rivers', 'desc' => "One of the world's most river-dense and water-rich nations, anchored by the Padma, Meghna, and Jamuna."],
                        ['icon' => 'fas fa-calendar-alt', 'title' => 'Six Seasons', 'desc' => 'A rare six-season climate cycle experienced nowhere else on Earth, shaping harvests and festivals.'],
                        ['icon' => 'fas fa-star', 'title' => 'UNESCO World Heritage', 'desc' => 'The Sundarbans mangrove forest, the Mosque City of Bagerhat, and Somapura Mahavihara at Paharpur.'],
                    ],
                    'intro_p1' => 'Bangladesh is a land of timeless beauty, rich heritage, and remarkable diversity. Situated in the heart of South Asia, this riverine country is woven together by hundreds of rivers, fertile plains, lush greenery, and a vibrant cultural identity that stretches back thousands of years.',
                    'intro_p2' => 'Often called the "Land of Rivers," Bangladesh offers an authentic and immersive travel experience that combines nature, history, culture, and human warmth in a way few destinations can match. Despite its compact geographical size, every corner of the country tells a unique story — where ancient traditions coexist harmoniously with modern aspirations.',
                    'archaeology' => [
                        ['badge' => 'UNESCO World Heritage', 'title' => 'Somapura Mahavihara — Paharpur', 'icon' => 'fas fa-university', 'desc' => 'One of the largest Buddhist monasteries south of the Himalayas, dating to the 8th century CE. Renowned for intricate terracotta artwork and architectural brilliance.'],
                        ['badge' => '3rd Century BCE', 'title' => 'Mahasthangarh — Bogura', 'icon' => 'fas fa-gopuram', 'desc' => 'One of the oldest known urban archaeological sites in South Asia, bearing witness to ancient Pundranagar and centuries of empires.'],
                        ['badge' => 'UNESCO World Heritage', 'title' => 'Sixty Dome Mosque — Bagerhat', 'icon' => 'fas fa-mosque', 'desc' => 'A breathtaking 15th-century masterpiece of Islamic brick and terracotta architecture reflecting the golden era of the Bengal Sultanate.'],
                        ['badge' => 'Mughal Era — 17th Century', 'title' => 'Lalbagh Fort — Old Dhaka', 'icon' => 'fas fa-fort-awesome', 'desc' => 'A magnificent 17th-century Mughal fortress complex begun in 1678, featuring serene Persian-inspired gardens, a mosque, and the tomb of Bibi Pari.'],
                    ],
                    'festivals' => [
                        ['icon' => 'fas fa-gift', 'title' => 'Pohela Boishakh', 'desc' => 'Celebrated with vibrant processions, traditional music, and festive fairs across the nation every April 14th.'],
                        ['icon' => 'fas fa-music', 'title' => 'Baul & Folk Music', 'desc' => 'Rooted in mystical Sufi and Bengali spiritual traditions, performed by wandering minstrels with ektara and dotara.'],
                        ['icon' => 'fas fa-th', 'title' => 'Jamdani Weaving', 'desc' => 'A UNESCO-recognized intangible cultural heritage — handloom muslin art among the finest textiles ever crafted.'],
                        ['icon' => 'fas fa-palette', 'title' => 'Nakshi Kantha', 'desc' => 'Intricately hand-stitched embroidered quilts rich with rural folk motifs, poetry, and generational storytelling.'],
                    ],
                    'landscapes' => [
                        ['tag' => 'World Record', 'title' => "Cox's Bazar", 'icon' => 'fas fa-umbrella-beach', 'img' => 'assets/images/hero-coxs-bazar.jpg', 'slug' => 'coxs-bazar', 'desc' => "The world's longest unbroken natural sandy sea beach, stretching over 120 kilometers along the Bay of Bengal."],
                        ['tag' => 'UNESCO Site', 'title' => 'The Sundarbans', 'icon' => 'fas fa-tree', 'img' => 'assets/images/sundorbon.webp', 'slug' => 'the-sundarbans', 'desc' => 'The largest mangrove forest on Earth, home to the Royal Bengal Tiger, spotted deer, and extraordinary birdlife.'],
                        ['tag' => 'Hill Tracts', 'title' => 'Bandarban', 'icon' => 'fas fa-mountain', 'img' => 'assets/images/hero-bandarban.webp', 'slug' => 'bandarban-hill-district', 'desc' => 'A dramatic landscape of cloud-kissed rolling hills, cascading waterfalls, and indigenous tribal cultures.'],
                        ['tag' => 'Tea Country', 'title' => 'Srimangal', 'icon' => 'fas fa-leaf', 'img' => 'assets/images/tea-garden.webp', 'slug' => 'srimangal-tea-garden', 'desc' => 'Vast rolling tea gardens and lush rainforest wetlands. The "Tea Capital" is a paradise for nature lovers.'],
                        ['tag' => 'Lake & Hills', 'title' => 'Kaptai Lake', 'icon' => 'fas fa-water', 'img' => 'assets/images/kaptai-lake.webp', 'slug' => 'kaptai-lake-rangamati', 'desc' => "Bangladesh's largest man-made lake in Rangamati, surrounded by lush green hills, tribal villages, and serene boat journeys."],
                        ['tag' => 'Village Life', 'title' => 'Rural Bangladesh', 'icon' => 'fas fa-seedling', 'img' => 'assets/images/divisions/mymensingh.jpg', 'slug' => '', 'desc' => 'Experience the authentic charm of traditional village life with emerald paddy fields, artisans, and warm hospitality.'],
                    ],
                    'seasons' => [
                        ['name' => 'Summer', 'period' => 'April – June', 'icon' => 'fas fa-sun', 'bg' => '#fff7ed', 'color' => '#ea580c', 'desc' => 'Warm sunshine with tropical flavors of sweet mango, lychee, and jackfruit.'],
                        ['name' => 'Monsoon', 'period' => 'June – August', 'icon' => 'fas fa-cloud-showers-heavy', 'bg' => '#ecfeff', 'color' => '#0891b2', 'desc' => 'Refreshing rains transform rivers, haors, and tea gardens into a lush emerald paradise.'],
                        ['name' => 'Autumn', 'period' => 'Sep – Oct', 'icon' => 'fas fa-cloud-sun', 'bg' => '#eff6ff', 'color' => '#2563eb', 'desc' => 'Crystal-clear blue skies and riverbanks blanketed in white Kash flowers.'],
                        ['name' => 'Late Autumn', 'period' => 'Oct – Nov', 'icon' => 'fas fa-wheat-awn', 'bg' => '#fefce8', 'color' => '#ca8a04', 'desc' => 'Golden paddy fields, Nabanna harvest rituals, and pleasant cool breezes.'],
                        ['name' => 'Winter', 'period' => 'Dec – Jan', 'icon' => 'fas fa-snowflake', 'bg' => '#f0fdf4', 'color' => '#16a34a', 'desc' => 'Peak travel season with misty mornings, migratory birds, and warm Pitha festivals.'],
                        ['name' => 'Spring', 'period' => 'Feb – Mar', 'icon' => 'fas fa-spa', 'bg' => '#fdf2f8', 'color' => '#db2777', 'desc' => 'Nature awakens with blooming Shimul & Palash blossoms and Pohela Falgun festivities.'],
                    ],
                ],
            ],
            [
                'key' => 'about_japan',
                'title' => 'About Japan',
                'subtitle' => 'Timeless Shrines, Bullet Trains & Our Fukuoka Home Base',
                'image_path' => null,
                'content' => [
                    'badge' => 'Bangladesh–Japan Joint Venture',
                    'intro_subtitle' => 'Where Tradition Meets Innovation',
                    'intro_title' => 'Why Travel to Japan with Bongo Tanbo Travels?',
                    'intro_p1' => 'As a Bangladesh–Japan joint venture with an active branch office in Fukuoka City (Chuo-ku, Kego), Bongo Tanbo Travels connects travelers directly to Japan’s cultural heartlands with local precision and bilingual care.',
                    'intro_p2' => 'From Tokyo’s neon skylines and Asakusa’s Senso-ji Temple to Mount Fuji’s volcanic panoramas, Kyoto’s golden pavilions, and Fukuoka’s celebrated culinary streets, every itinerary is coordinated with seamless Shinkansen passes, curated hotels or traditional ryokans, and dedicated ground support.',
                    'highlights' => [
                        ['title' => 'Tokyo & Mt. Fuji:', 'desc' => 'Senso-ji, Shibuya, Skytree, and Lake Kawaguchi views.'],
                        ['title' => 'Kyoto & Nara:', 'desc' => 'Fushimi Inari torii gates, Kinkaku-ji, and Arashiyama Bamboo Grove.'],
                        ['title' => 'Fukuoka & Kyushu:', 'desc' => 'Kushida Shrine, Ohori Park, Canal City, and our local support desk.'],
                        ['title' => 'Four Distinct Seasons:', 'desc' => 'Spring Sakura blossoms, summer festivals, autumn Momiji foliage, and winter snowscapes.'],
                    ],
                ],
            ],
        ];

        foreach ($sections as $sec) {
            CmsSection::updateOrCreate(['key' => $sec['key']], $sec);
        }
    }
}
