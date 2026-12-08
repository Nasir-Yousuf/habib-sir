<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Service catalog matching the Services navigation items.
     */
    private const SERVICES = [
        'air-ticketing-flight-booking' => [
            'title' => 'Air Ticketing & Flight Booking',
            'icon' => 'fas fa-plane-departure',
            'tagline' => 'Seamless Domestic & International Flight Reservations',
            'description' => 'We arrange competitive domestic and international airfares between Bangladesh, Japan, and destinations worldwide, with flexible itinerary planning and dedicated support for schedule changes.',
            'highlights' => [
                'Competitive fares for individuals, families, and corporate groups',
                'Multi-city and international route optimization (Dhaka, Tokyo, Fukuoka & beyond)',
                '24/7 assistance for rebooking, baggage queries, and flight disruptions',
                'Priority coordination with airport transfers and tour itineraries',
            ],
        ],
        'logistics-transportation-support' => [
            'title' => 'Logistics & Transportation',
            'icon' => 'fas fa-shuttle-van',
            'tagline' => 'Reliable Ground Transfers, Private Coaches & Local Logistics',
            'description' => 'From airport pick-ups to cross-country private coaches, riverine boats, and hill-tract 4x4 vehicles, we manage every mile of your ground transportation safely and punctually.',
            'highlights' => [
                'Private air-conditioned sedans, SUVs, and luxury tourist coaches',
                'Airport meet-and-greet & hotel transfer services in Dhaka and Japan',
                'Licensed drivers and experienced local route coordinators',
                'Specialized riverboat and hill-tract transport for eco & documentary tours',
            ],
        ],
        'travel-insurance' => [
            'title' => 'Travel Insurance',
            'icon' => 'fas fa-shield-alt',
            'tagline' => 'Comprehensive Coverage for Peace of Mind Abroad',
            'description' => 'Protect your journey against unexpected medical emergencies, trip cancellations, flight delays, and lost baggage with tailored travel insurance plans.',
            'highlights' => [
                'Emergency medical, hospitalization, and evacuation coverage',
                'Trip cancellation, delay, and missed connection protection',
                'Baggage loss, theft, and travel document assistance',
                'Compliant coverage options for Japan, Schengen, and global visas',
            ],
        ],
        'visa-assistance' => [
            'title' => 'Visa Assistance',
            'icon' => 'fas fa-passport',
            'tagline' => 'Expert Guidance & Documentation Review for Global Visas',
            'description' => 'Our experienced visa desk guides you through embassy requirements, document checklists, cover letters, and interview preparation for tourist, business, and cultural travel.',
            'highlights' => [
                'Personalized document checklist and eligibility assessment',
                'Invitation letters, travel itineraries, and hotel/flight reservation support',
                'Japan, Bangladesh, Southeast Asia, and international visa guidance',
                'Thorough pre-submission verification to minimize delays',
            ],
        ],
        'visa-processing' => [
            'title' => 'Visa Processing',
            'icon' => 'fas fa-file-signature',
            'tagline' => 'End-to-End Application Handling & Appointment Coordination',
            'description' => 'Let our team handle the end-to-end visa submission workflow—from form preparation and embassy appointment scheduling to status tracking and passport collection.',
            'highlights' => [
                'Accurate application form completion and supporting dossier assembly',
                'Embassy & visa center appointment scheduling and follow-up',
                'Dedicated corporate and group visa processing support',
                'Transparent status updates from submission through passport return',
            ],
        ],
        'resort-stays' => [
            'title' => 'Resort Stays',
            'icon' => 'fas fa-hotel',
            'tagline' => 'Handpicked Eco-Resorts, Heritage Hotels & Luxury Retreats',
            'description' => 'Enjoy curated stays at Bangladesh’s finest eco-resorts, tea-estate bungalows, beachfront retreats, and trusted partner hotels in Japan.',
            'highlights' => [
                'Verified eco-resorts in Sylhet, Srimangal, Bandarban, and Sundarbans',
                'Beachfront hotels in Cox’s Bazar and Saint Martin’s Island',
                'Partner city hotels and traditional ryokan stays in Japan',
                'Exclusive group rates, family suites, and honeymoon packages',
            ],
        ],
    ];

    public function index(): View
    {
        $services = self::SERVICES;

        return view('pages.public.services.index', compact('services'));
    }

    public function show(string $slug): View
    {
        abort_unless(isset(self::SERVICES[$slug]), 404);

        $service = self::SERVICES[$slug];
        $allServices = self::SERVICES;

        return view('pages.public.services.show', compact('service', 'slug', 'allServices'));
    }
}
