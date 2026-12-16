<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourImage;
use App\Models\TourItinerary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        $japanDest = Destination::where('slug', 'japan-tokyo-kyoto-fukuoka')->first();
        $singaporeDest = Destination::where('slug', 'singapore')->first();
        $sundarbanDest = Destination::where('slug', 'the-sundarbans')->first();
        $srimangalDest = Destination::where('slug', 'srimangal-tea-garden')->first();
        $coxsDest = Destination::where('slug', 'coxs-bazar')->first();
        $villageHeritageDest = Destination::where('slug', 'village-heritage-tour')->first();
        $paharpurDest = Destination::where('slug', 'paharpur-buddhist-monastery')->first();
        $popularDest = Destination::where('slug', 'popular-tourist-place')->first();
        $bandarbanDest = Destination::where('slug', 'bandarban-hill-district')->first();
        $kaptaiDest = Destination::where('slug', 'kaptai-lake-rangamati')->first();
        $thailandDest = Destination::where('slug', 'thailand')->first();
        $kuakataDest = Destination::where('slug', 'kuakata')->first();
        $saintMartinsDest = Destination::where('slug', 'saint-martins-island')->first();
        $bagerhatDest = Destination::where('slug', 'sixty-dome-mosque')->first();

        $outboundCat = Category::where('slug', 'outbound-tour-packages')->first();
        $inboundCat = Category::where('slug', 'inbound-tour-packages')->first();
        $specialCat = Category::where('slug', 'specialized-tour-package')->first();
        $festivalCat = Category::where('slug', 'festival-packages')->first();
        $domesticCat = Category::where('slug', 'domestic-tour-packages')->first();
        $ancestralCat = Category::where('slug', 'ancestral-tours')->first();
        $familyCat = Category::where('slug', 'family-packages')->first();
        $trekkingCat = Category::where('slug', 'trekking-packages')->first();
        $photoCat = Category::where('slug', 'photography-tours')->first();
        $docCat = Category::where('slug', 'documentary-tours')->first();
        $birdCat = Category::where('slug', 'bird-watching-tours')->first();

        $toursData = [
            [
                'title' => 'Japan Standard Tour Itinerary',
                'slug' => 'japan-standard-tour-itinerary',
                'category_id' => $outboundCat?->id,
                'destination_id' => $japanDest?->id,
                'duration_days' => 7,
                'duration_nights' => 6,
                'places_count' => 4,
                'starting_price' => 185000,
                'badge_text' => 'Outbound Favorite',
                'overview' => 'Experience the harmonious contrast between ultra-modern neon-lit skylines and serene ancient Shinto shrines across Tokyo, Mount Fuji, Kyoto, and Fukuoka. Designed with Japanese precision and Bangladeshi personal care.',
                'inclusions' => ['4-Star Hotel Accommodation', 'Bullet Train (Shinkansen) Passes', 'English & Japanese Speaking Guide', 'Daily Breakfast & Select Dinners', 'All Temple & Sightseeing Entry Fees'],
                'exclusions' => ['International Airfare', 'Personal Shopping & Souvenirs', 'Travel Insurance (Available upon request)'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/package-1.webp',
                'is_featured' => true,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival in Tokyo (Narita/Haneda)', 'desc' => 'Airport pickup and transfer to central Tokyo hotel. Orientation and welcome dinner in Shinjuku.', 'hotel' => 'Tokyo Prince Hotel', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Tokyo Highlights & Asakusa Sensoji', 'desc' => 'Visit Senso-ji temple, Nakamise shopping street, Tokyo Skytree, and Shibuya crossing.', 'hotel' => 'Tokyo Prince Hotel', 'meals' => 'Breakfast, Lunch'],
                    ['day' => 3, 'title' => 'Mount Fuji & Lake Kawaguchi', 'desc' => 'Scenic drive to 5th Station of Mt. Fuji, lake cruise, and panoramic ropeway cable car.', 'hotel' => 'Fuji View Ryokan', 'meals' => 'Breakfast, Kaiseki Dinner'],
                    ['day' => 4, 'title' => 'Bullet Train to Cultural Kyoto', 'desc' => 'Shinkansen ride at 300 km/h to Kyoto. Afternoon at Fushimi Inari thousand torii gates.', 'hotel' => 'Kyoto Grand Hotel', 'meals' => 'Breakfast'],
                    ['day' => 5, 'title' => 'Kinkaku-ji (Golden Pavilion) & Arashiyama', 'desc' => 'Explore the Golden Pavilion, Arashiyama Bamboo Grove, and Tenryuji Zen gardens.', 'hotel' => 'Kyoto Grand Hotel', 'meals' => 'Breakfast, Lunch'],
                    ['day' => 6, 'title' => 'Fukuoka Exploration & Canal City', 'desc' => 'Flight or train to Fukuoka. Visit Kushida Shrine, Ohori Park, and renowned Hakata Ramen stalls.', 'hotel' => 'Hotel Nikko Fukuoka', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 7, 'title' => 'Fukuoka Departure', 'desc' => 'Free morning for shopping at Tenjin. Transfer to Fukuoka International Airport for departure.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => '5 Days Singapore Standard Tour Package',
                'slug' => '5-days-singapore-standard-tour-package',
                'category_id' => $outboundCat?->id,
                'destination_id' => $singaporeDest?->id,
                'duration_days' => 5,
                'duration_nights' => 4,
                'places_count' => 3,
                'starting_price' => 95000,
                'badge_text' => 'Family Special',
                'overview' => 'A dynamic family journey exploring the dazzling cityscape of Singapore, including Sentosa Island, Universal Studios, and the Supertree Grove light show.',
                'inclusions' => ['3-4 Star City Center Accommodation', 'Airport Transfers', 'Universal Studios 1-Day Pass', 'Gardens by the Bay Double Conservatories Ticket', 'Half-day City Tour with English Guide'],
                'exclusions' => ['Air Tickets', 'Personal Meals not mentioned', 'Visa Fee'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/package-2.jpg',
                'is_featured' => true,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival & Night Safari', 'desc' => 'Arrive at Changi Airport. Evening tram ride through Singapore Night Safari.', 'hotel' => 'Hotel Boss Singapore', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Gardens by the Bay & Marina Bay Sands', 'desc' => 'Explore Flower Dome, Cloud Forest waterfall, and observation deck views.', 'hotel' => 'Hotel Boss Singapore', 'meals' => 'Breakfast'],
                    ['day' => 3, 'title' => 'Full Day Universal Studios Sentosa', 'desc' => 'Enjoy rollercoasters, immersive film sets, and Cable Car ride across Sentosa harbor.', 'hotel' => 'Hotel Boss Singapore', 'meals' => 'Breakfast'],
                    ['day' => 4, 'title' => 'Singapore Cultural Trail & River Cruise', 'desc' => 'Chinatown, Little India, Merlion Park photo stop, and historic Clarke Quay boat cruise.', 'hotel' => 'Hotel Boss Singapore', 'meals' => 'Breakfast, Lunch'],
                    ['day' => 5, 'title' => 'Jewel Changi & Departure', 'desc' => 'Visit HSBC Rain Vortex at Jewel Changi before boarding flight back home.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => 'Bangladesh Cultural Discovery Tour',
                'slug' => 'bangladesh-cultural-discovery-tour',
                'category_id' => $inboundCat?->id,
                'destination_id' => $srimangalDest?->id,
                'duration_days' => 8,
                'duration_nights' => 7,
                'places_count' => 11,
                'starting_price' => 45000,
                'badge_text' => 'Inbound Signature',
                'overview' => 'An authentic immersion into the arts, crafts, rivers, and traditions of Bangladesh. Covers Old Dhaka Mughal architecture, Sonargaon ancient capital, Srimangal tea valleys, and Mahasthangarh archaeological excavations.',
                'inclusions' => ['Private AC Minibus with Driver', 'Expert Government Licensed Guide', 'All Entry Permits & Heritage Fees', 'Standard Boutique Eco-Resort Stays', 'Authentic Local Bengali & Tribal Meals'],
                'exclusions' => ['Personal Laundry & Beverages', 'Gratuities for Guide & Driver'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/tours/bangladesh-cultural-discovery.webp',
                'is_featured' => true,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Welcome to Dhaka - The City of Mosques', 'desc' => 'Lalbagh Fort, Ahsan Manzil Pink Palace, and rickshaw ride through Shankharia Bazar.', 'hotel' => 'Pan Pacific Sonargaon', 'meals' => 'Lunch, Dinner'],
                    ['day' => 2, 'title' => 'Panam City & Folk Art Museum Sonargaon', 'desc' => 'Walk through 19th-century merchant mansions at Panam Nagar and Zainul Abedin Folk Art Museum.', 'hotel' => 'Grand Sultan Tea Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Srimangal Green Tea Terraces & Lawachara', 'desc' => 'Trek Lawachara National Park to spot Hoolock Gibbon; visit Manipuri handloom village.', 'hotel' => 'Grand Sultan Tea Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Baikka Beel Bird Sanctuary', 'desc' => 'Early morning bird watching tower in wetlands; taste the famous Seven Layer Tea.', 'hotel' => 'Grand Sultan Tea Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Drive to Bogura via Jamuna Bridge', 'desc' => 'Cross the great Jamuna river. Visit Mahasthangarh, the 3rd-century BC ancient citadel of Pundranagar.', 'hotel' => 'Momo Inn Bogura', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 6, 'title' => 'Somapura Mahavihara (UNESCO Heritage Paharpur)', 'desc' => 'Excursion to the massive 8th-century Buddhist monastery at Paharpur, one of the greatest in Asia.', 'hotel' => 'Momo Inn Bogura', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 7, 'title' => 'Kantanagar Terracotta Temple, Dinajpur', 'desc' => 'Marvel at thousands of intricate medieval terracotta relief tiles depicting Ramayana stories.', 'hotel' => 'Momo Inn Bogura', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 8, 'title' => 'Return to Dhaka & Farewell Banquet', 'desc' => 'Scenic return drive with river ferry crossing. Farewell dinner in Dhaka.', 'hotel' => null, 'meals' => 'Breakfast, Dinner'],
                ]
            ],
            [
                'title' => 'Bangladesh Shaktipeeth Pilgrimage Tour',
                'slug' => 'bangladesh-shaktipeeth-pilgrimage-tour',
                'category_id' => $specialCat?->id,
                'destination_id' => $srimangalDest?->id,
                'duration_days' => 7,
                'duration_nights' => 6,
                'places_count' => 10,
                'starting_price' => 38000,
                'badge_text' => 'Pilgrimage Special',
                'overview' => 'A deeply spiritual pilgrimage covering the revered Shakti Peethas in Bangladesh, including Sugandha, Chattal (Sitakunda), Bhabanipur, Jayanti, and Sri Sail.',
                'inclusions' => ['Dedicated AC Transport throughout', 'Temple Puja Arrangements & Purohit Assistance', 'Clean Pure-Veg Meals & Accommodations', 'Experienced Pilgrimage Coordinator'],
                'exclusions' => ['Personal Puja offerings & Dakshina', 'Airfare to/from Dhaka'],
                'difficulty' => 'Moderate',
                'featured_image' => 'assets/images/package-4.jpg',
                'is_featured' => true,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Dhaka Dhakeshwari National Temple', 'desc' => 'Darshan at Dhakeshwari National Temple and Ramna Kali Mandir.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Lunch, Dinner'],
                    ['day' => 2, 'title' => 'Journey to Sitakunda Chandranath Hill', 'desc' => 'Travel to Chattogram. Climb the sacred Chandranath hill to visit the Chattal Shaktipeeth.', 'hotel' => 'The Peninsula Chittagong', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 3, 'title' => 'Adinath Temple Maheshkhali Island', 'desc' => 'Speedboat transfer to Maheshkhali island to offer prayers at Mainak hill shrine.', 'hotel' => 'The Peninsula Chittagong', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Bhabanipur Shaktipeeth Bogura', 'desc' => 'Darshan and holy dip at the Shakha-pukur pond of Aparajita goddess at Bhabanipur.', 'hotel' => 'Hotel Castle Soad Bogura', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Sri Sail Shaktipeeth Sylhet', 'desc' => 'Travel to Jainpur, Sylhet to visit the neck relic site of Goddess Sati.', 'hotel' => 'Rose View Hotel Sylhet', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 6, 'title' => 'Jayanti Shaktipeeth Jaintiapur', 'desc' => 'Scenic drive to Jaintiapur ancient kingdom near Meghalaya border. Special evening puja.', 'hotel' => 'Rose View Hotel Sylhet', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 7, 'title' => 'Return to Dhaka & Blessings Consecration', 'desc' => 'Return to Dhaka with blessed prasad distribution.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => '7 Days Bangladesh Standard Tour',
                'slug' => '7-days-bangladesh-standard-tour',
                'category_id' => $domesticCat?->id,
                'destination_id' => $sundarbanDest?->id,
                'duration_days' => 7,
                'duration_nights' => 6,
                'places_count' => 12,
                'starting_price' => 35000,
                'badge_text' => 'Popular Tour',
                'overview' => 'The ideal introductory journey covering Dhaka, ancient Bagerhat Sixty Dome Mosque (UNESCO), and a 3-day deep river cruise through the Sundarbans mangrove forest.',
                'inclusions' => ['3-Day Sundarbans Charter Boat Stay with Private Cabin', 'Forest Department Armed Guard & Permits', 'All Meals Onboard Boat', 'AC Transport for Highway transfers', 'Experienced Naturalist'],
                'exclusions' => ['Camera Drone Fees', 'Soft Drinks & Personal Items'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/tours/7-days-bangladesh-standard.webp',
                'is_featured' => true,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Dhaka Heritage & River Life', 'desc' => 'Old Dhaka walking tour and evening overnight luxury paddle steamer (Rocket) cruise.', 'hotel' => 'Historic Rocket Steamer Cabin', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Bagerhat Sixty Dome Mosque to Mongla', 'desc' => 'Arrive in Khulna, explore Sixty Dome Mosque and Khan Jahan Ali Tomb. Board Sundarbans cruise vessel.', 'hotel' => 'Tourist Cruise Vessel', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Kotka Wildlife Sanctuary & Jamtola Beach', 'desc' => 'Silent rowboat canal cruise in morning; deer and tiger pugmark trail trek to wild beach.', 'hotel' => 'Tourist Cruise Vessel', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Kachikhali & Harbaria Eco-Tourism Station', 'desc' => 'Canal safari through thick mangrove roots; watchtower wildlife observation.', 'hotel' => 'Tourist Cruise Vessel', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Karamjal Crocodile & Dolphin Watch', 'desc' => 'Visit Karamjal eco center, witness freshwater Irrawaddy dolphins at river confluence.', 'hotel' => 'City Inn Khulna', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 6, 'title' => 'Scenic Drive across Padma Bridge to Dhaka', 'desc' => 'Drive over Bangladesh’s engineering marvel, the Padma Multipurpose Bridge.', 'hotel' => 'Dhaka Regency Hotel', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 7, 'title' => 'Dhaka Souvenir Shopping & Departure', 'desc' => 'Visit Aarong craft center and transfer to airport.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => '10 Days Bangladesh Standard Tour',
                'slug' => '10-days-bangladesh-standard-tour',
                'category_id' => $inboundCat?->id,
                'destination_id' => $coxsDest?->id,
                'duration_days' => 10,
                'duration_nights' => 9,
                'places_count' => 13,
                'starting_price' => 52000,
                'badge_text' => 'Comprehensive',
                'overview' => 'An expansive travel itinerary linking the green tea slopes of Srimangal, the golden beaches of Cox’s Bazar, and the tranquil tribal waterways of Kaptai Lake.',
                'inclusions' => ['Domestic Flights (Dhaka-Sylhet, Coxs-Dhaka)', 'All 3 & 4 Star Resort Accommodations', 'Private Lake Cruise Boat', 'Daily Breakfast & All Guided Tours'],
                'exclusions' => ['Water Sports at Beach', 'Personal Expenses'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/tours/10-days-bangladesh-standard.webp',
                'is_featured' => true,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival in Dhaka', 'desc' => 'Hotel check-in and evening welcome banquet.', 'hotel' => 'Westin Dhaka', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Dhaka to Srimangal Tea Country', 'desc' => 'Scenic train ride through rural paddies to tea capital Srimangal.', 'hotel' => 'Dusai Resort', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 3, 'title' => 'Srimangal Rainforest & Tribal Villages', 'desc' => 'Lawachara nature hike and Khasia betel leaf farmers community visit.', 'hotel' => 'Dusai Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Sylhet Shrines & Lalakhal Blue River', 'desc' => 'Hazrat Shah Jalal shrine and emerald boat cruise on Lalakhal river.', 'hotel' => 'Nazimgarh Wilderness', 'meals' => 'Breakfast, Lunch'],
                    ['day' => 5, 'title' => 'Flight to Chittagong & Rangamati', 'desc' => 'Fly to coastal south and drive into the green hills of Rangamati.', 'hotel' => 'Rangamati Waterfront Resort', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 6, 'title' => 'Kaptai Lake & Shuvolong Waterfall', 'desc' => 'Wooden boat cruise on Kaptai lake, Chakma tribal weaving market, and waterfall.', 'hotel' => 'Rangamati Waterfront Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 7, 'title' => 'Bandarban Golden Temple & Nilachal', 'desc' => 'Drive to Bandarban; sunset view from Nilachal 2,000 feet above valley clouds.', 'hotel' => 'Sairu Hill Resort', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 8, 'title' => 'Marine Drive to Cox’s Bazar', 'desc' => 'Scenic ocean drive along the longest marine road in Asia to Cox’s Bazar.', 'hotel' => 'Sayeman Beach Resort', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 9, 'title' => 'Himchari & Inani Coral Beach', 'desc' => 'Explore Himchari national park waterfall and walk on natural coral boulders at Inani.', 'hotel' => 'Sayeman Beach Resort', 'meals' => 'Breakfast, Lunch'],
                    ['day' => 10, 'title' => 'Morning Surf & Flight to Dhaka', 'desc' => 'Beachside morning and 45-minute flight to Dhaka for international connection.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => '10 Days Bangladesh Discovery Tour',
                'slug' => '10-days-bangladesh-discovery-tour',
                'category_id' => $specialCat?->id,
                'destination_id' => $sundarbanDest?->id,
                'duration_days' => 10,
                'duration_nights' => 9,
                'places_count' => 13,
                'starting_price' => 56000,
                'badge_text' => 'Eco Adventure',
                'overview' => 'Tailored for true wildlife and adventure enthusiasts: combine the deep Sundarbans tiger habitat cruise with the pristine southern island of Saint Martin and hill treks.',
                'inclusions' => ['Sundarbans Private Cruise Vessel', 'Ship to Saint Martins Island', 'All Forest Permits & Armed Guards', 'Beachfront Coral Cottages', 'All Meals & Guided Hikes'],
                'exclusions' => ['Scuba Diving Gear Rental', 'Tips & Personal Sundries'],
                'difficulty' => 'Moderate',
                'featured_image' => 'assets/images/package-7.webp',
                'is_featured' => true,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Dhaka Arrival & Old City Life', 'desc' => 'Explore Armenian Church, Tara Masjid, and Buriganga river harbor.', 'hotel' => 'InterContinental Dhaka', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Overnight Steamer to Sundarbans Gateway', 'desc' => 'Mighty Meghna and Padma rivers cruise aboard colonial Rocket steamer.', 'hotel' => 'Steamer 1st Class Cabin', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 3, 'title' => 'Board Cruise Ship at Mongla', 'desc' => 'Enter Sundarbans reserve forest; Harbaria eco walk.', 'hotel' => 'Sundarbans Cruise Ship', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Kotka Tiger Point & Virgin Coastline', 'desc' => 'Silent sunrise paddle boat expedition and beach trek.', 'hotel' => 'Sundarbans Cruise Ship', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Kachikhali & Bay of Bengal Estuary', 'desc' => 'Otter fishing community and wild deer meadow sightings.', 'hotel' => 'Sundarbans Cruise Ship', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 6, 'title' => 'Exit Forest to Barisal Backwaters', 'desc' => 'Floating guava market canoe tour through small canal villages.', 'hotel' => 'Grand Park Barisal', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 7, 'title' => 'Highway to Cox’s Bazar', 'desc' => 'Travel south along the Bay of Bengal coastline.', 'hotel' => 'Ocean Paradise Coxs Bazar', 'meals' => 'Breakfast, Dinner'],
                    ['day' => 8, 'title' => 'Cruise to Saint Martin’s Coral Island', 'desc' => 'Sea cruise to the only coral island of Bangladesh; coconut groves and turquoise surf.', 'hotel' => 'Coral View Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 9, 'title' => 'Chhera Dwip Uninhabited Island Trek', 'desc' => 'Trek to the southernmost tip of Bangladesh; snorkeling among live corals.', 'hotel' => 'Coral View Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 10, 'title' => 'Return Cruise & Flight to Dhaka', 'desc' => 'Return ship to Teknaf, transfer to Cox’s Bazar airport for flight to Dhaka.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => '12 Days Village Culture, Archaeology & Heritage Tour',
                'slug' => '12-days-village-culture-archaeology-heritage-tour',
                'category_id' => $festivalCat?->id,
                'destination_id' => $srimangalDest?->id,
                'duration_days' => 12,
                'duration_nights' => 11,
                'places_count' => 7,
                'starting_price' => 68000,
                'badge_text' => 'Grand Odyssey',
                'overview' => 'Our flagship heritage expedition. Explore ancient Buddhist university ruins, medieval Islamic terracotta mosques, brass artisan villages, river weavers, and indigenous tea communities.',
                'inclusions' => ['Dedicated AC Luxury Coaster/Minibus', 'Accommodations in Best Available Heritage Lodges', 'All UNESCO Site Admissions & Archaeological Guides', 'Full Board Meal Plan (B, L, D)', 'Cultural Music Performance Evening'],
                'exclusions' => ['International Airfare', 'Personal Shopping'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/package-8.webp',
                'is_featured' => true,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival in Dhaka', 'desc' => 'Transfer to hotel and cultural briefing.', 'hotel' => 'Amari Dhaka', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Mughal & Colonial Dhaka', 'desc' => 'Curzon Hall, Lalbagh Fort, Star Mosque, and Ahsan Manzil.', 'hotel' => 'Amari Dhaka', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Jamdani Weaving Village & Sonargaon', 'desc' => 'Observe master weavers weaving intricate UNESCO Intangible Heritage Jamdani sarees.', 'hotel' => 'Grand Sultan Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Srimangal Tea Estates & Khasia Punji', 'desc' => 'Tea plucking experience with local tea garden workers and tasting session.', 'hotel' => 'Grand Sultan Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Lawachara Forest & Madhabkunda Fall', 'desc' => 'Forest hike and excursion to Bangladesh’s highest single-drop waterfall.', 'hotel' => 'Grand Sultan Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 6, 'title' => 'Tangail Brass Metal Artisans Village', 'desc' => 'Visit traditional lost-wax brass casting workshops in Dhamrai and Tangail handloom.', 'hotel' => 'Momo Inn Bogura', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 7, 'title' => 'Paharpur Somapura Mahavihara', 'desc' => 'Full day exploring the UNESCO 8th-century Buddhist monastery, stupas, and museum.', 'hotel' => 'Momo Inn Bogura', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 8, 'title' => 'Puthia Temple City & Rajshahi Silk', 'desc' => 'Govinda terracotta temple and Shiva temple in Puthia palace estate; visit silk cocoon weavers.', 'hotel' => 'Grand Riverview Rajshahi', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 9, 'title' => 'Kushtia - Lalon Fakir Shrine & Rabindranath Tagore Lodge', 'desc' => 'Baul mystic music session at Lalon Shah shrine; visit Nobel Laureate Tagore’s Shilaidaha Kuthibari.', 'hotel' => 'City Inn Khulna', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 10, 'title' => 'Bagerhat Sixty Dome Mosque Complex', 'desc' => '15th-century brick mosque city of Khalifatabad, UNESCO World Heritage site.', 'hotel' => 'City Inn Khulna', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 11, 'title' => 'Paddle Steamer River Journey back to Dhaka', 'desc' => 'Relax on the upper deck watching riverine fishermen and lush green delta banks.', 'hotel' => 'Amari Dhaka', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 12, 'title' => 'Final Day in Dhaka & Departure', 'desc' => 'Morning leisure, farewell lunch, and transfer to airport.', 'hotel' => null, 'meals' => 'Breakfast, Lunch'],
                ]
            ],
            [
                'title' => '7 Days Bengali Village Homestay & Cultural Exchange Tour',
                'slug' => '7-days-bengali-village-homestay-cultural-exchange-tour',
                'category_id' => $ancestralCat?->id ?? $inboundCat?->id,
                'destination_id' => $villageHeritageDest?->id ?? $srimangalDest?->id,
                'duration_days' => 7,
                'duration_nights' => 6,
                'places_count' => 5,
                'starting_price' => 42000,
                'badge_text' => 'Cultural Exchange',
                'overview' => "An educational journey into rural Bangladesh. Stay with local families in traditional village homes, share home-cooked Bengali meals prepared over clay ovens, participate in seasonal farming and fishing, and join hands-on workshops in nakshi kantha embroidery, pottery, and folk music.\n\nDesigned with safe, clean, well-prepared homestays and English/Japanese-speaking cultural coordinators for genuine mutual learning and community connection.",
                'inclusions' => ['Airport Pick-up & Drop-off', 'All Transportation as per Itinerary', 'Safe & Clean Village Homestay + Dhaka Hotel', 'All Home-Cooked & Local Meals', 'All Sightseeing & Craft Workshops', 'One Litre of Mineral Water Daily'],
                'exclusions' => ['International Airfare', 'Personal Shopping & Souvenirs', 'Travel Insurance'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/cat-ancestral.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival in Dhaka', 'desc' => 'Meet & greet at the airport. Brief orientation on Bangladeshi culture and program schedule. Evening welcome dinner with traditional music.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Dhaka – Transfer to Village Homestay', 'desc' => 'Drive to the host village (Tangail, Manikganj, or Kishoreganj region). Warm welcome by host families and orientation walk around traditional mud houses, ponds, and paddy fields.', 'hotel' => 'Village Homestay', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Village Life & Agriculture Experience', 'desc' => 'Early morning walk to fields and riverbanks. Hands-on seasonal farming (rice planting, jute harvesting, net fishing), local bazaar visit, and evening Baul/Bhatiali folk songs.', 'hotel' => 'Village Homestay', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Cooking & Handicrafts Workshop', 'desc' => 'Learn to cook pitha, dal, bharta, and fish curry with your host family. Afternoon handicraft session (nakshi kantha, pottery, weaving) and optional local school interaction.', 'hotel' => 'Village Homestay', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Religious & Cultural Heritage', 'desc' => 'Visit a nearby historic temple, mosque, or traditional village fair. Learn about local rituals and join a storytelling session with village elders.', 'hotel' => 'Village Homestay', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 6, 'title' => 'River Life & Farewell Festival', 'desc' => 'Country boat ride on local river/canal, traditional cast-net and bamboo-trap fishing, evening village cultural dance & song program, and gift exchange.', 'hotel' => 'Village Homestay', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 7, 'title' => 'Return to Dhaka & Departure', 'desc' => 'Morning send-off from host families, return drive to Dhaka, last-minute handicraft shopping, and transfer to the airport for onward journey.', 'hotel' => null, 'meals' => 'Breakfast, Lunch'],
                ]
            ],
            [
                'title' => '10 Days Cultural & Festival Tour of Bangladesh',
                'slug' => '10-days-cultural-festival-tour-of-bangladesh',
                'category_id' => $festivalCat?->id,
                'destination_id' => $srimangalDest?->id,
                'duration_days' => 10,
                'duration_nights' => 9,
                'places_count' => 8,
                'starting_price' => 62000,
                'badge_text' => 'Festival Special',
                'overview' => 'Experience the vibrant spirit of Bangladesh through its celebrations, folk music, art, and living traditions. From Old Dhaka rickshaw trails and Sonargaon’s artisan workshops to Manipuri dances in Sylhet, Tripura communities in Srimangal, Rajshahi silk weavers, Baul mystic music in Kushtia, and UNESCO Bagerhat.',
                'inclusions' => ['Airport Pick-up & Drop-off', 'All Transportation as per Itinerary', 'Single-Occupancy Hotel Accommodation', 'All Meals & Sightseeing', 'Cultural & Folk Performance Sessions', 'One Litre of Mineral Water Daily'],
                'exclusions' => ['International Airfare', 'Personal Expenses & Souvenirs'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/tours/10-days-cultural-festival.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival in Dhaka', 'desc' => 'Welcome at Hazrat Shahjalal International Airport, tour briefing, and evening rickshaw ride through Old Dhaka for street food and culture.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Dhaka City Cultural Highlights', 'desc' => 'Visit Lalbagh Fort, Ahsan Manzil (Pink Palace), Star Mosque, and Shakhari Bazaar. Evening folk music and dance performance.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Dhaka – Sonargaon – Dhaka', 'desc' => 'Excursion to Sonargaon: Panam City, Folk Art & Crafts Museum, Goaldi Mosque, and traditional Nakshi Kantha embroidery workshops.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Dhaka – Sylhet', 'desc' => 'Drive or fly to Sylhet. Visit tea gardens and Khasi and Manipuri tribal villages with an evening Manipuri dance cultural interaction.', 'hotel' => 'Rose View Hotel Sylhet', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Sylhet – Srimangal', 'desc' => 'Drive to Srimangal, the Tea Capital of Bangladesh. Visit tea estates, lemon & pineapple gardens, and exchange with the Tripura ethnic community.', 'hotel' => 'Grand Sultan Tea Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 6, 'title' => 'Srimangal – Rajshahi', 'desc' => 'Transfer to Rajshahi and enjoy an evening visit to traditional Rajshahi silk weaving workshops.', 'hotel' => 'Grand Riverview Rajshahi', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 7, 'title' => 'Rajshahi – Puthia – Rajshahi', 'desc' => 'Explore the ornate Puthia Hindu Temple Complex and palace, photograph local artisans, and enjoy a sunset walk along the Padma River.', 'hotel' => 'Grand Riverview Rajshahi', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 8, 'title' => 'Rajshahi – Kushtia – Khulna', 'desc' => 'Visit Lalon Shah’s shrine in Kushtia for a live Baul mystic song performance before continuing to Khulna.', 'hotel' => 'City Inn Khulna', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 9, 'title' => 'Khulna – Bagerhat – Dhaka', 'desc' => 'Morning tour of the UNESCO Historic Mosque City of Bagerhat including the Sixty Dome Mosque and Khan Jahan Ali’s tomb, then return to Dhaka.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 10, 'title' => 'Departure', 'desc' => 'Visit local handicraft markets for souvenirs (time permitting) and transfer to the airport for your onward journey.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => 'Bangladesh Village Tour Itinerary for 3 Nights and 4 Days',
                'slug' => 'bangladesh-village-tour-itinerary-for-3-nights-and-4-days',
                'category_id' => $domesticCat?->id,
                'destination_id' => $villageHeritageDest?->id ?? $srimangalDest?->id,
                'duration_days' => 4,
                'duration_nights' => 3,
                'places_count' => 4,
                'starting_price' => 24000,
                'badge_text' => 'Short Escape',
                'overview' => 'A compact 4-day rural and heritage escape blending Dhaka city sightseeing, Tangail’s handloom weaving and artisan villages, and Sonargaon’s historic Panam City, Goaldi Mosque, and Folk Art & Craft Museum.',
                'inclusions' => ['Airport Pick-up & Drop-off', 'All AC Transportation as per Itinerary', '3 Nights Hotel Accommodation (Single Occupancy)', 'All Meals & Sightseeing', 'One Litre of Mineral Water Daily'],
                'exclusions' => ['International Airfare', 'Personal Expenses & Tips'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/divisions/dhaka.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Dhaka Arrival & City Tour', 'desc' => 'Meet and greet at the airport, transfer to Hotel Bengal Inn (Gulshan-1), enjoy lunch at a local restaurant, and take a short evening Dhaka sightseeing tour.', 'hotel' => 'Hotel Bengal Inn Gulshan', 'meals' => 'Lunch, Dinner'],
                    ['day' => 2, 'title' => 'Tangail Village Experience', 'desc' => 'Early drive to Tangail (2.5–3 hrs). Warm village welcome with snacks, then explore handloom weaving, pottery, rice pounding, brass work, and pitha making before returning to Dhaka.', 'hotel' => 'Hotel Bengal Inn Gulshan', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Sonargaon Heritage Day Trip', 'desc' => 'Start for Sonargaon, the historic capital of Bengal. Visit Panam City, Goaldi Mosque, and the Folk Art & Craft Museum, with an optional Meghna River boat ride.', 'hotel' => 'Hotel Bengal Inn Gulshan', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Dhaka City Shopping & Departure', 'desc' => 'Breakfast at hotel, souvenir shopping, farewell lunch at a local restaurant, and airport drop-off.', 'hotel' => null, 'meals' => 'Breakfast, Lunch'],
                ]
            ],
            [
                'title' => '4 Days 3 Nights Village and Heritage Tour – Bangladesh',
                'slug' => '4-days-3-nights-village-and-heritage-tour-bangladesh',
                'category_id' => $ancestralCat?->id ?? $domesticCat?->id,
                'destination_id' => $villageHeritageDest?->id ?? $srimangalDest?->id,
                'duration_days' => 4,
                'duration_nights' => 3,
                'places_count' => 5,
                'starting_price' => 26000,
                'badge_text' => 'Village & Heritage',
                'overview' => 'An immersive 4-day cultural and heritage itinerary featuring a full-day Tangail artisan trail—handloom saree weaving, silver jewelry crafting, Atia Jame Mosque, Kumar Para, and UBINIG’s 2,500-rice-variety center—paired with historic Sonargaon and Old Dhaka.',
                'inclusions' => ['Airport Pick-up & Drop-off', 'All AC Transportation as per Itinerary', '3 Nights Hotel Accommodation', 'All Meals & Guided Artisan Visits', 'One Litre of Mineral Water Daily'],
                'exclusions' => ['International Airfare', 'Personal Shopping & Gratuities'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/tours/4-days-village-heritage.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival in Dhaka', 'desc' => 'Meet and greet at Hazrat Shahjalal International Airport, hotel check-in, local lunch, and evening Dhaka city sightseeing or shopping.', 'hotel' => 'Hotel Bengal Inn Gulshan', 'meals' => 'Lunch, Dinner'],
                    ['day' => 2, 'title' => 'Full-Day Tangail Village Experience', 'desc' => 'Depart for Tangail for village breakfast, handloom saree weaving & silver jewelry workshops, Atia Jame Mosque, Kumar Para pottery, and the UBINIG Centre (dheki-pounded rice & 2,500 local rice varieties) before returning to Dhaka.', 'hotel' => 'Hotel Bengal Inn Gulshan', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Sonargaon Heritage Day Trip', 'desc' => 'Explore Panam City, early Sultanate Goaldi Mosque, and the Folk Art & Craft Museum, with an optional Meghna River boat ride.', 'hotel' => 'Hotel Bengal Inn Gulshan', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Dhaka City Tour & Departure', 'desc' => 'Morning sightseeing or shopping, farewell lunch at a local restaurant, and transfer to the airport for departure.', 'hotel' => null, 'meals' => 'Breakfast, Lunch'],
                ]
            ],
            [
                'title' => '10 Days Archaeological Tour of Bangladesh',
                'slug' => '10-days-archaeological-tour-of-bangladesh',
                'category_id' => $specialCat?->id ?? $inboundCat?->id,
                'destination_id' => $paharpurDest?->id ?? $srimangalDest?->id,
                'duration_days' => 10,
                'duration_nights' => 9,
                'places_count' => 10,
                'starting_price' => 58000,
                'badge_text' => 'UNESCO Archaeology',
                'overview' => 'Journey through thousands of years of Bengal’s ancient civilizations—from the National Museum and Mainamati Buddhist ruins in Comilla to 3rd-century BC Mahasthangarh, UNESCO-listed Somapura Mahavihara at Paharpur, Puthia temples, medieval Gauda mosques, and the UNESCO Mosque City of Bagerhat.',
                'inclusions' => ['Airport Pick-up & Drop-off', 'All AC Transportation as per Itinerary', 'Single-Occupancy Hotel Accommodation', 'All Meals & Museum/Site Entries', 'Specialized Heritage Guide', 'One Litre of Mineral Water Daily'],
                'exclusions' => ['International Airfare', 'Camera/Drone Fees & Personal Expenses'],
                'difficulty' => 'Moderate',
                'featured_image' => 'assets/images/gov-history.webp',
                'is_featured' => true,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival in Dhaka', 'desc' => 'Meet & greet at airport, hotel transfer, briefing, and evening visit to the National Museum archaeological galleries.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Dhaka – Mainamati (Comilla) – Dhaka', 'desc' => 'Full-day excursion to Mainamati-Lalmai Hills Buddhist ruins: Salban Vihara, Kutila Mura, Charpatra Mura, and Mainamati Museum.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Dhaka – Bogura', 'desc' => 'Drive to Bogura and explore Mahasthangarh (3rd century BC), Govinda Bhita, Mankalir Kunda, and Behula Lakshindar’s Basor Ghor.', 'hotel' => 'Momo Inn Bogura', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Bogura – Paharpur – Rajshahi', 'desc' => 'Visit UNESCO-listed Somapura Mahavihara at Paharpur before continuing to Rajshahi for an evening stroll along the Padma River.', 'hotel' => 'Grand Riverview Rajshahi', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Rajshahi – Natore – Rajshahi', 'desc' => 'Morning visit to Varendra Research Museum, Uttara Ganabhaban palace in Natore, and the 16th–19th century Puthia Temple Complex.', 'hotel' => 'Grand Riverview Rajshahi', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 6, 'title' => 'Rajshahi – Gauda – Rajshahi', 'desc' => 'Excursion to ancient Gauda (Gaur), visiting Choto Sona Mosque, Darasbari Mosque, and Kadam Rasul Mosque.', 'hotel' => 'Grand Riverview Rajshahi', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 7, 'title' => 'Rajshahi – Khulna', 'desc' => 'Scenic drive south to Khulna with en-route stops at historic rural mosques and medieval ruins.', 'hotel' => 'City Inn Khulna', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 8, 'title' => 'Khulna – Bagerhat – Khulna', 'desc' => 'Full-day UNESCO Bagerhat tour: Sixty Dome Mosque (Shat Gombuj Masjid), Khan Jahan Ali’s Tomb, Nine Dome Mosque, and Singair Mosque.', 'hotel' => 'City Inn Khulna', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 9, 'title' => 'Khulna – Dhaka', 'desc' => 'Return journey to Dhaka by road (or optional train/flight) with free time for shopping and a cultural evening.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 10, 'title' => 'Departure', 'desc' => 'Transfer to Hazrat Shahjalal International Airport for your onward flight.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => '7 Days Bangladesh Highlights Tour',
                'slug' => '7-days-bangladesh-highlights-tour',
                'category_id' => $inboundCat?->id,
                'destination_id' => $popularDest?->id ?? $sundarbanDest?->id,
                'duration_days' => 7,
                'duration_nights' => 6,
                'places_count' => 8,
                'starting_price' => 46000,
                'badge_text' => 'First-Timer Favorite',
                'overview' => 'Designed for first-time visitors, this 7-day highlights tour pairs Old Dhaka’s Mughal landmarks and a Buriganga boat ride with a Sundarbans mangrove cruise, UNESCO-listed Sixty Dome Mosque in Bagerhat, and Srimangal’s lush tea gardens and Lawachara National Park.',
                'inclusions' => ['Airport Pick-up & Drop-off', 'All Transportation & Sundarbans Cruise Vessel', 'Single-Occupancy Hotel & Boat Cabins', 'All Meals & Forest/Heritage Permits', 'One Litre of Mineral Water Daily'],
                'exclusions' => ['International Airfare', 'Personal Expenses & Tips'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/tours/7-days-bangladesh-highlights.webp',
                'is_featured' => true,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival in Dhaka', 'desc' => 'Warm welcome at Hazrat Shahjalal International Airport, hotel transfer, orientation briefing, and welcome dinner.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Dhaka Heritage Tour', 'desc' => 'Visit Lalbagh Fort, Ahsan Manzil (Pink Palace), Star Mosque, and Curzon Hall, plus an Old Dhaka rickshaw tour and Buriganga River boat ride.', 'hotel' => 'Hotel 71 Dhaka', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Journey to Sundarbans', 'desc' => 'Travel to Khulna and board your riverboat into the Sundarbans mangrove forest for a sunset cruise.', 'hotel' => 'Sundarbans Cruise Vessel', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Sundarbans Exploration', 'desc' => 'Guided forest walks, wildlife spotting (spotted deer, crocodiles, kingfishers, and Royal Bengal Tiger trails), and quiet canal boat trips.', 'hotel' => 'Sundarbans Cruise Vessel', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Bagerhat & Khulna', 'desc' => 'Exit the forest to explore the UNESCO-listed 60-Dome Mosque and historic Bagerhat monuments before returning to Khulna.', 'hotel' => 'City Inn Khulna', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 6, 'title' => 'Srimangal (Tea Capital)', 'desc' => 'Transfer to Srimangal to explore emerald tea estates, Lawachara National Park, tribal villages, and an evening cultural show.', 'hotel' => 'Grand Sultan Tea Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 7, 'title' => 'Departure', 'desc' => 'Return to Dhaka for leisure or last-minute shopping, followed by airport transfer for your onward journey.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => 'Bangladesh Village Tour Itinerary',
                'slug' => 'bangladesh-village-tour-itinerary',
                'category_id' => $domesticCat?->id,
                'destination_id' => $villageHeritageDest?->id ?? $srimangalDest?->id,
                'duration_days' => 3,
                'duration_nights' => 2,
                'places_count' => 3,
                'starting_price' => 18500,
                'badge_text' => 'Weekend Immersion',
                'overview' => 'Theme: Village life, nature, culture, food, agriculture, and river life. Escape Dhaka for a 3-day countryside immersion featuring traditional homestays, mud-house walks, clay-oven village feasts, country boat rides, seasonal farming or cooking workshops, and early-morning fish markets.',
                'inclusions' => ['Airport/Hotel Pick-up & Drop-off', 'All Transportation as per Itinerary', 'Rural Homestay / Eco Cottage Stay', 'All Traditional Village Meals', 'Boat Rides & Cultural Workshops', 'One Litre of Mineral Water Daily'],
                'exclusions' => ['Optional Regional Extensions', 'Personal Purchases & Tips'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/tea-garden.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Dhaka → Village Arrival (Manikganj / Munshiganj / Narsingdi / Gazipur)', 'desc' => 'Morning drive to a nearby village, welcome with fresh coconut water and pitha, guided walk past mud houses and local bazaars, authentic village lunch, afternoon country boat ride, and evening folk music.', 'hotel' => 'Rural Homestay / Eco Cottage', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 2, 'title' => 'Farming, Culture & Nature', 'desc' => 'Sunrise walk through rice paddies, hands-on agriculture, village cooking, or nakshi kantha craft workshop, afternoon heritage or orchard excursion, and evening bonfire storytelling.', 'hotel' => 'Rural Homestay / Eco Cottage', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'River Life & Return to Dhaka', 'desc' => 'Early morning boat ride and riverside fish market visit, rural bazaar shopping for organic honey, mustard oil, and crafts, farewell host-family lunch, and evening return to Dhaka.', 'hotel' => null, 'meals' => 'Breakfast, Lunch'],
                ]
            ],
            [
                'title' => 'Bandarban Cloud Peaks & Nafakhum Waterfall Trek',
                'slug' => 'bandarban-cloud-peaks-nafakhum-waterfall-trek',
                'category_id' => $trekkingCat?->id,
                'destination_id' => $bandarbanDest?->id,
                'duration_days' => 5,
                'duration_nights' => 4,
                'places_count' => 6,
                'starting_price' => 32000,
                'badge_text' => 'Hill Trekking',
                'overview' => 'Trek across Bandarban’s dramatic cloud-draped peaks, Boga Lake, Remakri, and the roaring Nafakhum Waterfall with experienced indigenous mountain guides.',
                'inclusions' => ['4WD Chander Gari Hill Transport', 'Licensed Mountain & Indigenous Guides', 'Eco Lodge & Tribal Homestay', 'All Meals & Hill Permit Assistance'],
                'exclusions' => ['Personal Trekking Gear', 'Travel Insurance'],
                'difficulty' => 'Challenging',
                'featured_image' => 'assets/images/hero-bandarban.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Chattogram to Bandarban & Nilachal', 'desc' => 'Scenic ascent into Bandarban hills; sunset panorama from Nilachal cliff and Buddha Dhatu Jadi Golden Temple.', 'hotel' => 'Sairu Hill Resort', 'meals' => 'Lunch, Dinner'],
                    ['day' => 2, 'title' => 'Nilgiri & Chimbuk Hill Drive', 'desc' => 'Morning cloud sea at Nilgiri 2,200 ft ridge, then transfer to Ruma and trek up to crater Boga Lake.', 'hotel' => 'Boga Lake Eco Cottage', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Thanchi & Sangu River Boat to Remakri', 'desc' => 'Wooden engine boat along Sangu river rapids through dramatic rock gorges to Remakri falls.', 'hotel' => 'Remakri Tribal Guesthouse', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Nafakhum Waterfall Trek', 'desc' => 'Guided trail trek along river boulders and bamboo bridges to the cascading Nafakhum Waterfall.', 'hotel' => 'Thanchi Hill Lodge', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Return to Chattogram / Dhaka', 'desc' => 'Morning hill drive back for onward domestic flight or express coach to Dhaka.', 'hotel' => null, 'meals' => 'Breakfast, Lunch'],
                ]
            ],
            [
                'title' => '4 Days Kaptai Lake & Rangamati Family Retreat',
                'slug' => '4-days-kaptai-lake-rangamati-family-retreat',
                'category_id' => $familyCat?->id,
                'destination_id' => $kaptaiDest?->id,
                'duration_days' => 4,
                'duration_nights' => 3,
                'places_count' => 5,
                'starting_price' => 28000,
                'badge_text' => 'Family Escape',
                'overview' => 'A relaxed, child-friendly hillside getaway cruising the turquoise waters of Kaptai Lake, visiting Shuvolong Waterfall, Chakma weaving villages, and the iconic Hanging Bridge.',
                'inclusions' => ['Private Family Cruiser on Kaptai Lake', 'Lakeside Resort Stays', 'All Meals & Entry Passes', 'Dedicated Family Coordinator'],
                'exclusions' => ['Personal Purchases', 'Optional Kayaking'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/kaptai-lake.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival in Rangamati & Hanging Bridge', 'desc' => 'Check into lakeside resort and sunset stroll across Rangamati Hanging Bridge.', 'hotel' => 'Rangamati Waterfront Resort', 'meals' => 'Lunch, Dinner'],
                    ['day' => 2, 'title' => 'Kaptai Lake & Shuvolong Waterfall Cruise', 'desc' => 'Full-day private wooden boat charter across turquoise coves to Shuvolong Waterfall and Peda Ting Ting island.', 'hotel' => 'Rangamati Waterfront Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Chakma Rajbari & Tribal Handloom Market', 'desc' => 'Explore Chakma King’s island palace, Rajbana Vihara pagoda, and colorful local weaving workshops.', 'hotel' => 'Rangamati Waterfront Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Kaptai Dam Drive & Return', 'desc' => 'Scenic drive via Kaptai National Park and return to Chattogram or Dhaka.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => '6 Days Thailand Bangkok & Phuket Holiday',
                'slug' => '6-days-thailand-bangkok-phuket-holiday',
                'category_id' => $outboundCat?->id,
                'destination_id' => $thailandDest?->id,
                'duration_days' => 6,
                'duration_nights' => 5,
                'places_count' => 5,
                'starting_price' => 88000,
                'badge_text' => 'Outbound Classic',
                'overview' => 'Combine Bangkok’s ornate riverside temples and floating markets with Phuket’s turquoise Phi Phi island beaches in a seamless 6-day international holiday.',
                'inclusions' => ['4-Star Bangkok & Phuket Hotels', 'Domestic Flight Bangkok–Phuket', 'Phi Phi Island Speedboat Tour', 'Daily Breakfast & Airport Transfers'],
                'exclusions' => ['International Airfare', 'Thailand Visa Fee'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/deal-1.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Bangkok Arrival & Chao Phraya Dinner Cruise', 'desc' => 'Airport pickup and evening river cruise past illuminated riverside landmarks.', 'hotel' => 'Amari Watergate Bangkok', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Grand Palace & Temple Heritage', 'desc' => 'Guided visit to Grand Palace, Wat Pho, and Wat Arun.', 'hotel' => 'Amari Watergate Bangkok', 'meals' => 'Breakfast, Lunch'],
                    ['day' => 3, 'title' => 'Flight to Phuket & Patong Sunset', 'desc' => 'Short domestic flight to Phuket and coastal evening leisure.', 'hotel' => 'Courtyard Phuket Resort', 'meals' => 'Breakfast'],
                    ['day' => 4, 'title' => 'Phi Phi Islands & Maya Bay Excursion', 'desc' => 'Full-day speedboat excursion with snorkeling in emerald lagoons.', 'hotel' => 'Courtyard Phuket Resort', 'meals' => 'Breakfast, Lunch'],
                    ['day' => 5, 'title' => 'Phuket Old Town & Big Buddha', 'desc' => 'Sino-Portuguese quarter walk and hillside coastal viewpoints.', 'hotel' => 'Courtyard Phuket Resort', 'meals' => 'Breakfast'],
                    ['day' => 6, 'title' => 'Departure Transfer', 'desc' => 'Transfer to Phuket International Airport for onward flight.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => "Saint Martin's Coral Island & Marine Drive Photography Tour",
                'slug' => 'saint-martins-coral-island-marine-drive-photography-tour',
                'category_id' => $photoCat?->id,
                'destination_id' => $saintMartinsDest?->id,
                'duration_days' => 5,
                'duration_nights' => 4,
                'places_count' => 6,
                'starting_price' => 34000,
                'badge_text' => 'Photography Tour',
                'overview' => 'Golden-hour photography expedition capturing Marine Drive’s sampan fishing boats, Himchari cliffside waterfalls, and Saint Martin’s turquoise coral reefs.',
                'inclusions' => ['Cox’s Bazar–Teknaf AC Transport', 'Return Cruise Ship to Saint Martin’s', 'Beachfront Cottages & Meals', 'Photography Timing Coordinator'],
                'exclusions' => ['Camera Equipment & Drone Permits', 'Personal Purchases'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/gov-beach.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => "Cox's Bazar Golden Hour Beach", 'desc' => 'Arrival and sunset photography session at Inani coral boulders.', 'hotel' => 'Sayeman Beach Resort', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Marine Drive Sampans & Teknaf', 'desc' => 'Dawn shoot of traditional wooden sampan boats along Marine Drive and Himchari waterfall.', 'hotel' => 'Teknaf Sea View Lodge', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => "Cruise to Saint Martin's Island", 'desc' => 'Naf River & Bay of Bengal crossing; coconut grove twilight shoot.', 'hotel' => 'Coral View Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Chhera Dwip Tide Pools & Starry Skies', 'desc' => 'Low-tide coral reflection shoot at Chhera Dwip and Milky Way night photography.', 'hotel' => 'Coral View Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Return Cruise & Departure', 'desc' => 'Morning beach frames and return to Cox’s Bazar for flight to Dhaka.', 'hotel' => null, 'meals' => 'Breakfast'],
                ]
            ],
            [
                'title' => 'Tanguar Haor & Baikka Beel Bird Watching Expedition',
                'slug' => 'tanguar-haor-baikka-beel-bird-watching-expedition',
                'category_id' => $birdCat?->id,
                'destination_id' => $srimangalDest?->id,
                'duration_days' => 4,
                'duration_nights' => 3,
                'places_count' => 4,
                'starting_price' => 29500,
                'badge_text' => 'Birding Special',
                'overview' => 'Explore Bangladesh’s premier Ramsar wetlands at Tanguar Haor and Baikka Beel alongside Lawachara Rainforest with an ornithologist guide.',
                'inclusions' => ['Houseboat & Eco-Cottage Stays', 'Ornithologist / Naturalist Guide', 'Quiet Wooden Boat Safaris', 'All Meals & Sanctuary Permits'],
                'exclusions' => ['Binoculars / Telephoto Gear', 'Personal Tips'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/tea-garden.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Dhaka to Srimangal & Baikka Beel', 'desc' => 'Afternoon observation tower session spotting migratory ducks, kingfishers, and purple swamphens.', 'hotel' => 'Grand Sultan Tea Resort', 'meals' => 'Lunch, Dinner'],
                    ['day' => 2, 'title' => 'Lawachara Rainforest Canopy', 'desc' => 'Early morning forest trail for Western Hoolock Gibbons, hornbills, and trogons.', 'hotel' => 'Grand Sultan Tea Resort', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Sunamganj & Tanguar Haor Houseboat', 'desc' => 'Silent reed-bed boat glide across the vast Ramsar wetland beneath Meghalaya hills.', 'hotel' => 'Tanguar Houseboat Cabin', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Niladri Lake & Return to Dhaka', 'desc' => 'Dawn wetland birding and return transfer to Dhaka.', 'hotel' => null, 'meals' => 'Breakfast, Lunch'],
                ]
            ],
            [
                'title' => 'Kuakata Sun-Coast & Southern River Documentary Trail',
                'slug' => 'kuakata-sun-coast-southern-river-documentary-trail',
                'category_id' => $docCat?->id,
                'destination_id' => $kuakataDest?->id,
                'duration_days' => 6,
                'duration_nights' => 5,
                'places_count' => 6,
                'starting_price' => 41000,
                'badge_text' => 'Documentary Field',
                'overview' => 'A field research and documentary itinerary covering Kuakata’s sunrise-sunset shoreline, Rakhine weaving settlements, Barisal floating guava markets, and Padma river communities.',
                'inclusions' => ['Dedicated Production Van & Boat Charters', 'Local Fixer & Bilingual Coordinator', 'Hotel & Eco Resort Accommodations', 'Full Board Meals & Local Permits'],
                'exclusions' => ['Filming Equipment & Drone Licenses', 'International Flights'],
                'difficulty' => 'Moderate',
                'featured_image' => 'assets/images/divisions/barisal.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Overnight Paddle Steamer from Dhaka', 'desc' => 'Document historic river life aboard the Barisal delta steamer.', 'hotel' => 'Steamer 1st Class Cabin', 'meals' => 'Dinner'],
                    ['day' => 2, 'title' => 'Bhimruli Floating Guava Market', 'desc' => 'Dawn canoe filming among hundreds of floating produce boats in Jhalokathi.', 'hotel' => 'Grand Park Barisal', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Kuakata Sunrise & Rakhine Heritage', 'desc' => 'Travel south to Kuakata; document Rakhine Buddhist temple and handloom community.', 'hotel' => 'Sikder Resort Kuakata', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 4, 'title' => 'Fatrar Char Mangrove & Gangamati', 'desc' => 'Sunrise at Gangamati forest and boat crossing to Fatrar Char wildlife sanctuary.', 'hotel' => 'Sikder Resort Kuakata', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 5, 'title' => 'Bagerhat Heritage Extension', 'desc' => 'Sunset filming of the terracotta Sixty Dome Mosque complex.', 'hotel' => 'City Inn Khulna', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 6, 'title' => 'Padma Bridge Return to Dhaka', 'desc' => 'Highway return across Padma Multipurpose Bridge for evening drop-off.', 'hotel' => null, 'meals' => 'Breakfast, Lunch'],
                ]
            ],
            [
                'title' => 'Bagerhat Sixty Dome Mosque & Sundarbans Heritage Escape',
                'slug' => 'bagerhat-sixty-dome-mosque-sundarbans-heritage-escape',
                'category_id' => $domesticCat?->id,
                'destination_id' => $bagerhatDest?->id,
                'duration_days' => 3,
                'duration_nights' => 2,
                'places_count' => 4,
                'starting_price' => 23500,
                'badge_text' => 'UNESCO Heritage',
                'overview' => 'A focused 3-day heritage escape exploring the 15th-century UNESCO Mosque City of Bagerhat (Shat Gombuj Masjid) paired with a Karamjal Sundarbans river excursion.',
                'inclusions' => ['AC Transport via Padma Bridge', 'Hotel Stay in Khulna', 'Heritage Site Entries & Guide', 'Day Boat Excursion to Karamjal'],
                'exclusions' => ['Personal Expenses', 'Camera Fees'],
                'difficulty' => 'Easy',
                'featured_image' => 'assets/images/gov-history.webp',
                'is_featured' => false,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Dhaka to Bagerhat via Padma Bridge', 'desc' => 'Morning cross over Padma Bridge; afternoon tour of Sixty Dome Mosque, Nine Dome Mosque, and Khan Jahan Ali Shrine.', 'hotel' => 'City Inn Khulna', 'meals' => 'Lunch, Dinner'],
                    ['day' => 2, 'title' => 'Karamjal Sundarbans Eco-Cruise', 'desc' => 'Full-day boat excursion into Karamjal mangrove trails, watchtower, and crocodile sanctuary.', 'hotel' => 'City Inn Khulna', 'meals' => 'Breakfast, Lunch, Dinner'],
                    ['day' => 3, 'title' => 'Rupsha River & Return to Dhaka', 'desc' => 'Morning market visit in Khulna and comfortable afternoon return to Dhaka.', 'hotel' => null, 'meals' => 'Breakfast, Lunch'],
                ]
            ],
        ];

        $locationMap = [
            'japan-standard-tour-itinerary' => 'Tokyo, Mount Fuji, Kyoto, Fukuoka, Japan',
            '5-days-singapore-standard-tour-package' => 'Singapore',
            'bangladesh-cultural-discovery-tour' => 'Srimangal, Sylhet, Bangladesh',
            'bangladesh-shaktipeeth-pilgrimage-tour' => 'Dhakeshwari Temple, Dhaka, Sitakunda, Sylhet, Bangladesh',
            '7-days-bangladesh-standard-tour' => 'The Sundarbans, Bagerhat, Bangladesh',
            '10-days-bangladesh-standard-tour' => "Srimangal, Rangamati, Cox's Bazar, Bangladesh",
            '10-days-bangladesh-discovery-tour' => "The Sundarbans, Saint Martin's Island, Bangladesh",
            '12-days-village-culture-archaeology-heritage-tour' => 'Sonargaon, Srimangal, Paharpur, Bagerhat, Bangladesh',
            '7-days-bengali-village-homestay-cultural-exchange-tour' => 'Tangail, Manikganj, Bangladesh',
            '10-days-cultural-festival-tour-of-bangladesh' => 'Old Dhaka, Sonargaon, Srimangal, Kushtia, Bangladesh',
            'bangladesh-village-tour-itinerary-for-3-nights-and-4-days' => 'Tangail, Sonargaon, Dhaka, Bangladesh',
            '4-days-3-nights-village-and-heritage-tour-bangladesh' => 'Tangail, Sonargaon, Bangladesh',
            '10-days-archaeological-tour-of-bangladesh' => 'Paharpur Buddhist Monastery, Naogaon, Bogura, Bagerhat, Bangladesh',
            '7-days-bangladesh-highlights-tour' => 'Old Dhaka, The Sundarbans, Bagerhat, Srimangal, Bangladesh',
            'bangladesh-village-tour-itinerary' => 'Manikganj, Dhaka Division, Bangladesh',
            'bandarban-cloud-peaks-nafakhum-waterfall-trek' => 'Bandarban, Boga Lake, Nafakhum Waterfall, Bangladesh',
            '4-days-kaptai-lake-rangamati-family-retreat' => 'Kaptai Lake, Rangamati, Bangladesh',
            '6-days-thailand-bangkok-phuket-holiday' => 'Bangkok, Phuket, Thailand',
            'saint-martins-coral-island-marine-drive-photography-tour' => "Saint Martin's Island, Cox's Bazar, Bangladesh",
            'tanguar-haor-baikka-beel-bird-watching-expedition' => 'Tanguar Haor, Sunamganj, Srimangal, Bangladesh',
            'kuakata-sun-coast-southern-river-documentary-trail' => 'Kuakata Sea Beach, Barisal, Bangladesh',
            'bagerhat-sixty-dome-mosque-sundarbans-heritage-escape' => 'Sixty Dome Mosque, Bagerhat, Khulna, Bangladesh',
        ];

        foreach ($toursData as $data) {
            $itineraries = $data['itinerary'] ?? [];
            unset($data['itinerary']);
            $data['map_location'] = $data['map_location'] ?? ($locationMap[$data['slug']] ?? null);

            $tour = Tour::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            // Re-create itineraries
            TourItinerary::where('tour_id', $tour->id)->delete();
            foreach ($itineraries as $item) {
                TourItinerary::create([
                    'tour_id' => $tour->id,
                    'day_number' => $item['day'],
                    'title' => $item['title'],
                    'description' => $item['desc'],
                    'accommodation' => $item['hotel'] ?? null,
                    'meals' => $item['meals'] ?? null,
                ]);
            }

            // Seed default gallery photos if tour has no secondary images yet
            if ($tour->images()->count() === 0) {
                $galleryMap = [
                    'japan-standard-tour-itinerary' => [
                        ['image_path' => 'assets/images/package-1.webp', 'caption' => 'Tokyo & Kyoto Heritage Highlights'],
                        ['image_path' => 'assets/images/cat-outbound.webp', 'caption' => 'Shinkansen & Cultural Discovery'],
                    ],
                    '7-days-bangladesh-standard-tour' => [
                        ['image_path' => 'assets/images/sundorbon.webp', 'caption' => 'Sundarbans Mangrove Waterways'],
                        ['image_path' => 'assets/images/gov-history.webp', 'caption' => 'Sixty Dome Mosque Heritage'],
                    ],
                    '10-days-bangladesh-standard-tour' => [
                        ['image_path' => 'assets/images/tea-garden.webp', 'caption' => 'Srimangal Emerald Tea Slopes'],
                        ['image_path' => 'assets/images/kaptai-lake.webp', 'caption' => 'Kaptai Lake Hill Cruise'],
                        ['image_path' => 'assets/images/hero-coxs-bazar.jpg', 'caption' => "Cox's Bazar Golden Coast"],
                    ],
                ];
                $defaults = $galleryMap[$tour->slug] ?? [
                    ['image_path' => $tour->featured_image ?? 'assets/images/package-1.webp', 'caption' => $tour->title],
                    ['image_path' => 'assets/images/gov-green.webp', 'caption' => 'Scenic Landscape & Culture'],
                ];
                foreach ($defaults as $idx => $img) {
                    TourImage::create([
                        'tour_id' => $tour->id,
                        'image_path' => $img['image_path'],
                        'caption' => $img['caption'],
                        'sort_order' => $idx + 1,
                    ]);
                }
            }
        }
    }
}
