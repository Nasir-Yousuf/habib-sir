<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'How do I book a trip?',
                'answer' => 'Booking your trip is simple and hassle-free. Choose your preferred destination or tour package, customize your dates and group size, and submit your inquiry through our website. Our Dhaka and Fukuoka travel coordinators will contact you promptly to confirm details and guide you through the booking process.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'Can I customize my itinerary?',
                'answer' => 'Yes, absolutely! With our Tailor-Made Packages, you can fully customize your itinerary based on your preferences, budget, hotel category, meal plan, travel dates, and places of interest. Share your requirements through our Tailor-Made Package request form and our experts will design a personalized travel plan for you.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Is travel insurance included in the package?',
                'answer' => 'Travel insurance is not always included by default in standard packages. However, we can arrange comprehensive travel insurance for you upon request—covering medical emergencies, trip delays, and baggage protection—to ensure a safe and worry-free journey.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'How do I make changes to my booking?',
                'answer' => 'If you need to modify your booking, please contact our support team as soon as possible via email or WhatsApp. We will assist you with date adjustments, guest updates, or itinerary changes subject to airline, hotel, and service provider availability.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'What’s included in my travel package?',
                'answer' => 'Our travel packages are designed to provide a complete, seamless experience—typically including verified hotel or eco-resort accommodations, private air-conditioned ground transportation, guided sightseeing, and entry permits. Each tour page clearly lists exact Inclusions and Exclusions.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'Do you assist with Bangladesh and Japan visas?',
                'answer' => 'Yes. Our dedicated Visa Assistance and Visa Processing desk helps travelers with invitation letters, document checklists, hotel/flight reservations, and embassy appointment coordination for both outbound trips to Japan and inbound visits to Bangladesh.',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'question' => 'When is the best season to visit Bangladesh?',
                'answer' => 'Winter (December to January) and Spring (February to March) offer cool, dry, pleasant weather ideal for Sundarbans cruises, Srimangal tea estates, hill tracts, and heritage expeditions. Autumn (September to October) is also wonderful with clear skies and lush green landscapes.',
                'sort_order' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }
    }
}
