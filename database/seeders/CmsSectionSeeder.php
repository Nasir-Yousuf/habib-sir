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
                'key' => 'about_page',
                'title' => 'Blending Bangladeshi Warmth with Japanese Excellence',
                'subtitle' => 'OUR HERITAGE',
                'image_path' => 'assets/images/about-img.webp',
                'content' => [
                    'paragraph_1' => 'Bongo Tanbo Travels was established as a premier Bangladesh–Japan joint venture with a clear mission: to showcase the breathtaking biodiversity, historical splendor, and cultural warmth of Bangladesh to global travelers, while providing Bangladeshi holidaymakers with meticulously planned journeys to Japan and beyond.',
                    'quote' => '“Bangladeshi hospitality and Japanese precision make every journey a lifetime memory.”',
                    'paragraph_2' => 'Our dual headquarters in Fukuoka, Japan and Uttara, Dhaka, Bangladesh allow us to maintain direct relationships with airlines, top eco-resorts, local community leaders, and government agencies. We eliminate middle-agents, ensuring unmatched accountability, safety, and authenticity.',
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
                ],
            ],
        ];

        foreach ($sections as $sec) {
            CmsSection::updateOrCreate(['key' => $sec['key']], $sec);
        }
    }
}
