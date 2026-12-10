<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'slug' => 'air-ticketing-flight-booking',
                'title' => 'Air Ticketing & Flight Booking',
                'icon' => 'fas fa-plane-departure',
                'cover_image' => 'assets/images/services/air-ticketing.webp',
                'tagline' => 'Seamless Domestic & International Flight Reservations',
                'description' => 'Skip the stress of searching and comparing. We secure the best routes, convenient schedules, and competitive fares—ensuring your journey begins with comfort and confidence across Bangladesh, Japan, and destinations worldwide.',
                'highlights' => [
                    'Competitive fares for individuals, families, and corporate groups',
                    'Multi-city and international route optimization (Dhaka, Tokyo, Fukuoka & beyond)',
                    '24/7 assistance for rebooking, baggage queries, and flight disruptions',
                    'Priority coordination with airport transfers and tour itineraries',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'logistics-transportation-support',
                'title' => 'Logistics & Transportation',
                'icon' => 'fas fa-shuttle-van',
                'cover_image' => 'assets/images/services/logistics-transportation.webp',
                'tagline' => 'Reliable Ground Transfers, Private Coaches & Local Logistics',
                'description' => 'From airport pick-ups to cross-country private coaches, riverine boats, and hill-tract 4x4 vehicles, we manage every mile of your ground transportation safely and punctually.',
                'highlights' => [
                    'Private air-conditioned sedans, SUVs, and luxury tourist coaches',
                    'Airport meet-and-greet & hotel transfer services in Dhaka and Japan',
                    'Licensed drivers and experienced local route coordinators',
                    'Specialized riverboat and hill-tract transport for eco & documentary tours',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'slug' => 'travel-insurance',
                'title' => 'Travel Insurance',
                'icon' => 'fas fa-shield-alt',
                'cover_image' => 'assets/images/services/travel-insurance.webp',
                'tagline' => 'Comprehensive Coverage for Peace of Mind Abroad',
                'description' => 'Protect your journey against unexpected medical emergencies, trip cancellations, flight delays, and lost baggage with tailored travel insurance plans.',
                'highlights' => [
                    'Emergency medical, hospitalization, and evacuation coverage',
                    'Trip cancellation, delay, and missed connection protection',
                    'Baggage loss, theft, and travel document assistance',
                    'Compliant coverage options for Japan, Schengen, and global visas',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'slug' => 'visa-assistance',
                'title' => 'Visa Assistance',
                'icon' => 'fas fa-passport',
                'cover_image' => 'assets/images/services/visa-assistance.webp',
                'tagline' => 'Expert Guidance & Documentation Review for Global Visas',
                'description' => 'Navigating visa requirements can be overwhelming—we make it effortless. Our experts guide you through every step—from embassy checklists and cover letters to interview preparation—increasing your chances of approval with accuracy and care.',
                'highlights' => [
                    'Personalized document checklist and eligibility assessment',
                    'Invitation letters, travel itineraries, and hotel/flight reservation support',
                    'Japan, Bangladesh, Southeast Asia, and international visa guidance',
                    'Thorough pre-submission verification to minimize delays',
                ],
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'slug' => 'visa-processing',
                'title' => 'Visa Processing',
                'icon' => 'fas fa-file-signature',
                'cover_image' => 'assets/images/services/visa-processing.webp',
                'tagline' => 'End-to-End Application Handling & Appointment Coordination',
                'description' => 'Let our team handle the end-to-end visa submission workflow—from form preparation and embassy appointment scheduling to status tracking and passport collection.',
                'highlights' => [
                    'Accurate application form completion and supporting dossier assembly',
                    'Embassy & visa center appointment scheduling and follow-up',
                    'Dedicated corporate and group visa processing support',
                    'Transparent status updates from submission through passport return',
                ],
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'slug' => 'resort-stays',
                'title' => 'Resort Stays',
                'icon' => 'fas fa-hotel',
                'cover_image' => 'assets/images/services/resort-stays.webp',
                'tagline' => 'Handpicked Eco-Resorts, Heritage Hotels & Luxury Retreats',
                'description' => 'Enjoy curated stays at Bangladesh’s finest eco-resorts, tea-estate bungalows, beachfront retreats, and trusted partner hotels in Japan.',
                'highlights' => [
                    'Verified eco-resorts in Sylhet, Srimangal, Bandarban, and Sundarbans',
                    'Beachfront hotels in Cox’s Bazar and Saint Martin’s Island',
                    'Partner city hotels and traditional ryokan stays in Japan',
                    'Exclusive group rates, family suites, and honeymoon packages',
                ],
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
