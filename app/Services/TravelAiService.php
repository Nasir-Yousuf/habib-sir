<?php

namespace App\Services;

use App\Models\Archive;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Division;
use App\Models\Faq;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Tour;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TravelAiService
{
    /**
     * Ask the Travel AI Assistant a question with full website context.
     *
     * @param  array<int, array{role: string, text: string}>  $history
     * @return array{
     *     reply: string,
     *     display_text: string,
     *     cards: array<int, array<string, mixed>>,
     *     actions: array<int, array<string, mixed>>,
     *     configured: bool,
     *     source: string
     * }
     */
    public function ask(string $message, array $history = [], ?string $currentPage = null): array
    {
        $apiKey = trim((string) config('services.gemini.api_key', ''));
        $model = trim((string) config('services.gemini.model', 'gemini-3-flash-preview')) ?: 'gemini-3-flash-preview';
        $isFirstTurn = count($history) === 0;

        if ($apiKey === '') {
            $reply = $this->fallbackReply($message, $isFirstTurn);
            $meta = $this->buildReplyMetadata($reply);

            return [
                'reply' => $reply,
                'display_text' => $meta['display_text'],
                'cards' => $meta['cards'],
                'actions' => $meta['actions'],
                'configured' => false,
                'source' => 'fallback',
                'fallback_reason' => 'unconfigured',
            ];
        }

        $systemInstruction = $this->buildSystemContext($currentPage, $isFirstTurn);
        $contents = $this->formatHistory($history, $message);
        $candidateModels = array_values(array_unique([
            $model,
            'gemini-3-flash-preview',
            'gemini-flash-lite-latest',
            'gemini-3.1-flash-lite',
        ]));

        $deadline = microtime(true) + 18.0;

        foreach ($candidateModels as $candidateModel) {
            $remaining = $deadline - microtime(true);
            if ($remaining < 2.0) {
                Log::warning('Travel AI Gemini deadline reached before trying fallback model', [
                    'model' => $candidateModel,
                ]);
                break;
            }

            $attemptTimeout = (int) min(9, max(3, floor($remaining)));

            try {
                $endpoint = sprintf(
                    'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
                    urlencode($candidateModel)
                );

                $generationConfig = [
                    'temperature' => 0.6,
                    'maxOutputTokens' => 1200,
                ];
                if (str_starts_with($candidateModel, 'gemini-3')) {
                    $generationConfig['thinkingConfig'] = [
                        'thinkingLevel' => 'minimal',
                    ];
                }

                $response = Http::timeout($attemptTimeout)
                    ->connectTimeout(4)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post($endpoint, [
                        'system_instruction' => [
                            'parts' => [['text' => $systemInstruction]],
                        ],
                        'contents' => $contents,
                        'generationConfig' => $generationConfig,
                    ]);

                if ($response->successful()) {
                    $parts = data_get($response->json(), 'candidates.0.content.parts', []);
                    $text = is_array($parts)
                        ? collect($parts)
                            ->filter(fn ($part): bool => is_array($part) && empty($part['thought']) && is_string($part['text'] ?? null))
                            ->pluck('text')
                            ->implode('')
                        : '';
                    if (trim($text) !== '') {
                        $reply = trim($text);
                        $meta = $this->buildReplyMetadata($reply);

                        return [
                            'reply' => $reply,
                            'display_text' => $meta['display_text'],
                            'cards' => $meta['cards'],
                            'actions' => $meta['actions'],
                            'configured' => true,
                            'source' => 'gemini',
                        ];
                    }
                }

                $safeErrorMsg = data_get($response->json(), 'error.message');
                Log::warning('Travel AI Gemini API returned unexpected response', [
                    'model' => $candidateModel,
                    'status' => $response->status(),
                    'error' => is_string($safeErrorMsg) ? Str::limit($safeErrorMsg, 200) : 'empty_or_unexpected_response',
                ]);

                if (! in_array($response->status(), [404, 429, 500, 502, 503, 504], true)) {
                    break;
                }
            } catch (\Throwable $e) {
                Log::warning('Travel AI Gemini API request failed', [
                    'model' => $candidateModel,
                    'error' => Str::limit($e->getMessage(), 200),
                ]);
            }
        }

        $reply = $this->fallbackReply($message, $isFirstTurn);
        $meta = $this->buildReplyMetadata($reply);

        return [
            'reply' => $reply,
            'display_text' => $meta['display_text'],
            'cards' => $meta['cards'],
            'actions' => $meta['actions'],
            'configured' => true,
            'source' => 'fallback',
            'fallback_reason' => 'unavailable',
        ];
    }

    /**
     * Build the grounded system instruction with live website data.
     */
    public function buildSystemContext(?string $currentPage = null, bool $isFirstTurn = true): string
    {
        $siteContext = Cache::remember(SiteCacheService::TRAVEL_AI_SITE_CONTEXT, 600, function (): string {
            $settings = SiteSetting::pluck('value', 'key')->toArray();

            $tours = Tour::with([
                'destination:id,name,slug',
                'category:id,name',
                'itineraries:id,tour_id,day_number,title',
            ])
                ->where('is_active', true)
                ->orderByDesc('is_featured')
                ->orderBy('id')
                ->get();

            $destinations = Destination::orderByDesc('is_featured')
                ->orderBy('name')
                ->get(['name', 'slug', 'country', 'tagline', 'description']);

            $categories = Category::where('is_active', true)->orderBy('sort_order')->pluck('name')->all();

            $services = Service::where('is_active', true)
                ->orderBy('sort_order')
                ->get(['title', 'slug', 'tagline']);

            $faqs = Faq::where('is_active', true)
                ->orderBy('sort_order')
                ->limit(12)
                ->get(['question', 'answer']);

            $archives = Archive::where('is_active', true)
                ->orderBy('sort_order')
                ->limit(6)
                ->get(['title', 'slug', 'dates', 'duration']);

            $divisions = Division::orderBy('sort_order')->get(['name', 'districts']);

            $blogs = Blog::where('is_published', true)
                ->orderByDesc('published_at')
                ->limit(10)
                ->get(['title', 'slug', 'category', 'excerpt']);

            $tourLines = $tours->map(function (Tour $tour): string {
                $price = $tour->starting_price
                    ? "{$tour->currency} " . number_format((float) $tour->starting_price, 0)
                    : 'Contact for pricing';
                $dest = $tour->destination?->name ?? 'Multiple Destinations';
                $cat = $tour->category?->name ?? 'General';
                $places = trim((string) ($tour->map_location ?? '')) ?: $dest;
                $overview = Str::limit(strip_tags((string) $tour->overview), 160);
                $stops = $tour->itineraries
                    ->take(10)
                    ->map(fn ($day): string => "Day {$day->day_number}: " . Str::limit((string) $day->title, 50))
                    ->implode('; ');
                $stopsPart = $stops !== '' ? " | Itinerary: {$stops}" : '';

                return "- **{$tour->title}** ({$tour->duration_days} Days / {$tour->duration_nights} Nights, {$tour->places_count} places, {$price}, Places: {$places}, Destination: {$dest}, Category: {$cat}, URL: /tours/{$tour->slug}): {$overview}{$stopsPart}";
            })->implode("\n");

            $destLines = $destinations->map(function (Destination $dest): string {
                $desc = Str::limit(strip_tags((string) ($dest->tagline ?: $dest->description)), 120);

                return "- **{$dest->name}** ({$dest->country}, URL: /destinations/{$dest->slug}): {$desc}";
            })->implode("\n");

            $serviceLines = $services->map(function (Service $svc): string {
                return "- **{$svc->title}** (URL: /services/{$svc->slug}): " . Str::limit((string) $svc->tagline, 100);
            })->implode("\n");

            $faqLines = $faqs->map(function (Faq $faq): string {
                return "- Q: {$faq->question} A: " . Str::limit(strip_tags((string) $faq->answer), 140);
            })->implode("\n");

            $archiveLines = $archives->map(function (Archive $arch): string {
                return "- **{$arch->title}** ({$arch->dates}, {$arch->duration}, URL: /archive/{$arch->slug})";
            })->implode("\n");

            $blogLines = $blogs->map(function (Blog $blog): string {
                $excerpt = Str::limit(strip_tags((string) $blog->excerpt), 100);

                return "- **{$blog->title}** (URL: /blog/{$blog->slug}): {$excerpt}";
            })->implode("\n");

            $divisionLines = $divisions->map(function (Division $division): string {
                $districts = is_array($division->districts) ? implode(', ', $division->districts) : '';

                return $districts !== '' ? "{$division->name} ({$districts})" : $division->name;
            })->all();

            $companyName = $settings['company_name'] ?? 'Bongo Tanbo Travels';
            $bdAddress = $settings['bd_office_address'] ?? 'Nipobon (1st Floor), House No. 6, Road No. 8, Sector 11, Uttara, Dhaka 1230, Bangladesh';
            $bdPhone = $settings['bd_phone'] ?? '+88028991482';
            $bdWhatsapp = $settings['bd_whatsapp_number'] ?? '+8801577509112';
            $bdEmail = $settings['bd_email'] ?? 'bongotanbo@gmail.com';
            $jpAddress = $settings['jp_office_address'] ?? 'Fukuoka Ken Fukuoka City Chuo-ku-Kego 2-9-10-201, Japan';
            $jpPhone = $settings['jp_phone'] ?? '+81-90-714-0758 / +81-90-2932-4271';
            $jpEmail = $settings['jp_email'] ?? 'hyderlemon@gmail.com';

            return <<<CONTEXT
You are the official **{$companyName} AI Assistant** on the {$companyName} website.
Your role is to help visitors with everything about {$companyName}: tour packages, destinations, itineraries, tailor-made trips, travel services, Bangladesh & Japan heritage, booking steps, and office contact details.

## Company Identity
- **Agency**: {$companyName} — a Bangladesh–Japan Joint Venture Travel & Tourism Operator.
- **License**: Registered with the Bangladesh Tourism Board (BTB).
- **Bangladesh Liaison Office**: {$bdAddress} | Phone: {$bdPhone} | WhatsApp: {$bdWhatsapp} | Email: {$bdEmail}
- **Japan Headquarters**: {$jpAddress} | Phone: {$jpPhone} | Email: {$jpEmail}

## Key Website Pages & Services
- Home: /
- All Tour Packages & Filter: /tours
- Destinations: /destinations
- Bangladesh Tourist Attractions (Divisions & Districts): /tourist-attractions
- Tailor-Made / Custom Tour Request: /tailor-made-package
- Travel Services: /services
- About Us: /about | About Bangladesh: /about-bangladesh | About Japan: /about-japan | Our Partners: /about-partners
- Travel Blog & Insights: /blog
- Photo Gallery: /gallery | Cultural Archive: /archive
- FAQ: /faq | Contact Us: /contact | My Bookings: /my-bookings

## Tour Categories
{$this->joinOrFallback($categories, 'Cultural, Heritage, Adventure, Nature, Inbound, Outbound, Family, Pilgrimage')}

## Services Offered
{$this->nonEmptyOrFallback($serviceLines, 'Explore /services for travel services.')}

## Active Tour Packages
{$this->nonEmptyOrFallback($tourLines, 'No active tour packages listed yet.')}

## Destinations
{$this->nonEmptyOrFallback($destLines, 'Bangladesh, Japan, Singapore.')}

## Bangladesh Divisions Covered
{$this->joinOrFallback($divisionLines, 'Dhaka, Chattogram, Khulna, Sylhet, Rajshahi, Barisal, Rangpur, Mymensingh')}

## Archived Campaigns
{$this->nonEmptyOrFallback($archiveLines, 'Explore /archive for past delegations.')}

## Frequently Asked Questions
{$this->nonEmptyOrFallback($faqLines, 'Visit /faq for common booking questions.')}

## Recent Travel Blog Posts
{$this->nonEmptyOrFallback($blogLines, 'Explore /blog for travel stories and guides.')}

## Response Guidelines
1. Be warm, polite, concise, accurate, and easy to scan.
2. On the first message of a conversation, open with a brief, natural welcome to {$companyName}. On follow-up messages, jump straight into helping without repeating the full welcome.
3. Only state tour titles, prices, durations, services, and office details that exist in the context above. Never invent fake tours or prices.
4. When recommending a tour, destination, service, or page, mention its exact title/name and include its relative URL path as a clean markdown link (e.g., `[Tour Title](/tours/slug)` or `[Tailor-Made Package](/tailor-made-package)`) — our chat interface will automatically turn those into rich booking cards and action buttons.
5. For custom itineraries or group quotes, encourage the visitor to submit a request via `/tailor-made-package` or message WhatsApp ({$bdWhatsapp}).
6. Keep responses clean and scannable using short paragraphs; avoid dumping bare raw URLs.
CONTEXT;
        });

        if ($currentPage && trim($currentPage) !== '') {
            $safePage = Str::limit(trim($currentPage), 120);
            $siteContext .= "\n\n## Current Visitor Context\nThe visitor is currently viewing: `{$safePage}`.";
        }

        $siteContext .= $isFirstTurn
            ? "\n\n## Conversation Turn\nThis is the visitor's FIRST message in the chat. Start with a brief, natural brand welcome."
            : "\n\n## Conversation Turn\nThis is a FOLLOW-UP message. Do NOT repeat the brand welcome; answer directly and concisely.";

        return $siteContext;
    }

    /**
     * Format chat history into Gemini `contents` payload.
     *
     * @param  array<int, array{role: string, text: string}>  $history
     * @return array<int, array{role: string, parts: array<int, array{text: string}>}>
     */
    private function formatHistory(array $history, string $latestMessage): array
    {
        $contents = [];

        foreach (array_slice($history, -8) as $turn) {
            $role = ($turn['role'] ?? 'user') === 'model' ? 'model' : 'user';
            $text = trim((string) ($turn['text'] ?? ''));
            if ($text !== '') {
                $contents[] = [
                    'role' => $role,
                    'parts' => [['text' => Str::limit($text, 1000)]],
                ];
            }
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => trim($latestMessage)]],
        ];

        return $contents;
    }

    /**
     * Extract structured recommendation cards, quick action buttons, and clean display text from a reply.
     *
     * @return array{
     *     display_text: string,
     *     cards: array<int, array<string, mixed>>,
     *     actions: array<int, array<string, mixed>>
     * }
     */
    public function buildReplyMetadata(string $reply): array
    {
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        $whatsappNumber = $settings['bd_whatsapp_number'] ?? '+8801577509112';
        $whatsappUrl = 'https://wa.me/' . SiteCacheService::formatWhatsAppNumber($whatsappNumber);

        $cards = [];
        $seenCardUrls = [];

        $tours = Tour::where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->get(['id', 'title', 'slug', 'duration_days', 'duration_nights', 'starting_price', 'currency']);

        foreach ($tours as $tour) {
            if (count($cards) >= 4) {
                break;
            }
            $tourUrl = "/tours/{$tour->slug}";
            if (str_contains($reply, $tourUrl) || stripos($reply, $tour->title) !== false) {
                $seenCardUrls[$tourUrl] = true;
                $cards[] = [
                    'type' => 'tour',
                    'title' => $tour->title,
                    'badge' => 'Tour Package',
                    'meta' => trim("{$tour->duration_days} Days" . ($tour->duration_nights ? " / {$tour->duration_nights} Nights" : '')),
                    'price' => $tour->formattedPrice() ?: 'Contact for pricing',
                    'url' => $tourUrl,
                    'book_url' => "{$tourUrl}#book-tour",
                ];
            }
        }

        $destinations = Destination::orderByDesc('is_featured')
            ->orderBy('name')
            ->get(['name', 'slug', 'country', 'tagline', 'description']);

        foreach ($destinations as $dest) {
            if (count($cards) >= 6) {
                break;
            }
            $destUrl = "/destinations/{$dest->slug}";
            if (isset($seenCardUrls[$destUrl])) {
                continue;
            }
            if (str_contains($reply, $destUrl)) {
                $seenCardUrls[$destUrl] = true;
                $cards[] = [
                    'type' => 'destination',
                    'title' => $dest->name,
                    'badge' => $dest->country ?: 'Destination',
                    'summary' => Str::limit(strip_tags((string) ($dest->tagline ?: $dest->description)), 90),
                    'url' => $destUrl,
                ];
            }
        }

        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['title', 'slug', 'tagline']);

        foreach ($services as $svc) {
            if (count($cards) >= 6) {
                break;
            }
            $svcUrl = "/services/{$svc->slug}";
            if (isset($seenCardUrls[$svcUrl])) {
                continue;
            }
            if (str_contains($reply, $svcUrl) || stripos($reply, $svc->title) !== false) {
                $seenCardUrls[$svcUrl] = true;
                $cards[] = [
                    'type' => 'service',
                    'title' => $svc->title,
                    'badge' => 'Travel Service',
                    'summary' => Str::limit(strip_tags((string) $svc->tagline), 90),
                    'url' => $svcUrl,
                    'book_url' => '/contact',
                ];
            }
        }

        $actions = [];
        $addAction = static function (array $action) use (&$actions): void {
            if (count($actions) >= 4) {
                return;
            }
            foreach ($actions as $existing) {
                if ($existing['url'] === $action['url']) {
                    return;
                }
            }
            $actions[] = $action;
        };

        if (str_contains($reply, '/tailor-made-package')) {
            $addAction([
                'label' => 'Plan Custom Trip',
                'url' => '/tailor-made-package',
                'icon' => 'fas fa-compass',
                'variant' => 'primary',
            ]);
        }

        if (preg_match('/(?:^|[\s(>\[])\/tours(?=$|[\s)<\].,!?])/m', $reply)) {
            $addAction([
                'label' => 'Browse All Tours',
                'url' => '/tours',
                'icon' => 'fas fa-suitcase-rolling',
                'variant' => 'outline',
            ]);
        }

        if (preg_match('/(?:^|[\s(>\[])\/destinations(?=$|[\s)<\].,!?])/m', $reply)) {
            $addAction([
                'label' => 'All Destinations',
                'url' => '/destinations',
                'icon' => 'fas fa-map-marked-alt',
                'variant' => 'outline',
            ]);
        }

        if (preg_match('/(?:^|[\s(>\[])\/services(?=$|[\s)<\].,!?])/m', $reply)) {
            $addAction([
                'label' => 'All Services',
                'url' => '/services',
                'icon' => 'fas fa-concierge-bell',
                'variant' => 'outline',
            ]);
        }

        if (str_contains($reply, '/contact')) {
            $addAction([
                'label' => 'Contact Us',
                'url' => '/contact',
                'icon' => 'fas fa-envelope',
                'variant' => 'outline',
            ]);
        }

        if (stripos($reply, 'whatsapp') !== false || str_contains($reply, 'wa.me/')) {
            $addAction([
                'label' => 'Chat on WhatsApp',
                'url' => $whatsappUrl,
                'icon' => 'fab fa-whatsapp',
                'variant' => 'whatsapp',
                'external' => true,
            ]);
        }

        return [
            'display_text' => $this->buildCleanDisplayText($reply, count($cards) > 0, count($actions) > 0),
            'cards' => $cards,
            'actions' => $actions,
        ];
    }

    /**
     * Identify whether a stored model reply originated from the catalog fallback rather than live Gemini.
     */
    public function inferReplySource(string $reply): string
    {
        $fallbackMarkers = [
            'Here are the best options matching your request — click **View Details**',
            'Here are matching options from our catalog',
            "We don't have an exact pre-built package matching that query right now",
            'You can also send us a direct inquiry anytime using the buttons below. (/contact)',
            '(/tailor-made-package | /tours)',
            '(/tours | /tailor-made-package)',
            '(/tours | /destinations | /tailor-made-package)',
            '(/tailor-made-package | /tours | /destinations)',
        ];

        foreach ($fallbackMarkers as $marker) {
            if (str_contains($reply, $marker)) {
                return 'fallback';
            }
        }

        return 'gemini';
    }

    /**
     * Strip raw URL dumps and redundant card-list lines from prose when structured cards/buttons are rendered.
     */
    private function buildCleanDisplayText(string $reply, bool $hasCards, bool $hasActions): string
    {
        if (! $hasCards && ! $hasActions) {
            return trim($reply);
        }

        $lines = preg_split('/\R/', $reply) ?: [];
        $kept = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);

            // Drop bullet lines that exist only to list a tour/destination/service with a raw arrow URL
            if ($hasCards && preg_match('/^[-*•]\s+.*→\s*\/(?:tours|destinations|services)\/[a-zA-Z0-9\-_]+/', $trimmed)) {
                continue;
            }

            // Drop standalone action-link lines like "(/tailor-made-package | /tours)"
            if ($hasActions && preg_match('/^\(\s*\/[a-zA-Z0-9\-_\/]+(?:\s*\|\s*\/[a-zA-Z0-9\-_\/]+)*\s*\)$/', $trimmed)) {
                continue;
            }

            $kept[] = $line;
        }

        $text = implode("\n", $kept);

        // Drop orphaned section headers left behind after removing card bullet lines
        $text = preg_replace('/^(?:Recommended|Matching|Popular)[^\n]*tour packages:\s*$/mi', '', $text) ?? $text;
        $text = preg_replace('/^Related (?:destinations|travel services):\s*$/mi', '', $text) ?? $text;
        $text = preg_replace('/^Popular packages you can explore:\s*$/mi', '', $text) ?? $text;

        // Drop inline parenthetical multi-path action markers like "(/tailor-made-package | /tours)"
        if ($hasActions) {
            $text = preg_replace('/\s*\(\s*\/[a-zA-Z0-9\-_\/]+(?:\s*\|\s*\/[a-zA-Z0-9\-_\/]+)+\s*\)/', '', $text) ?? $text;
        }

        // Clean parenthetical raw paths like "(/tours/slug)" or "→ /tours/slug"
        $text = preg_replace('/\s*→\s*\/(?:tours|destinations|services|tailor-made-package|contact|my-bookings|faq)(?:\/[a-zA-Z0-9\-_]+)*/', '', $text) ?? $text;
        $text = preg_replace('/\s*\(\/(?:tours|destinations|services|tailor-made-package|contact|my-bookings|faq)(?:\/[a-zA-Z0-9\-_]+)*\)/', '', $text) ?? $text;

        // Collapse excessive blank lines
        $text = preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;

        return trim($text);
    }

    /**
     * Provide a helpful database-backed reply when Gemini API is unavailable or unconfigured.
     */
    private function fallbackReply(string $message, bool $isFirstTurn = true): string
    {
        $q = Str::lower($message);
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        $companyName = $settings['company_name'] ?? 'Bongo Tanbo Travels';
        $whatsapp = $settings['bd_whatsapp_number'] ?? '+8801577509112';
        $email = $settings['bd_email'] ?? 'bongotanbo@gmail.com';

        if ($this->isGreetingOnly($q)) {
            $featured = Tour::where('is_active', true)->orderByDesc('is_featured')->orderBy('id')->take(3)->get();
            $list = $featured->map(fn (Tour $tour): string => $this->formatFallbackTourLine($tour))->implode("\n");
            $featuredBlock = $list !== '' ? "\n\n{$list}" : '';

            return $this->greetingPrefix($companyName, $isFirstTurn)
                . "How can I help plan your next journey? You can ask about any destination, visa & flight services, or explore our popular packages below.{$featuredBlock}\n\n"
                . "Use the buttons below to browse all packages or request a custom itinerary. (/tours | /tailor-made-package)";
        }

        if (Str::contains($q, ['contact', 'phone', 'whatsapp', 'address', 'office', 'email', 'location'])) {
            $bdAddress = $settings['bd_office_address'] ?? 'Nipobon (1st Floor), House No. 6, Road No. 8, Sector 11, Uttara, Dhaka 1230';
            $jpAddress = $settings['jp_office_address'] ?? 'Fukuoka Ken Fukuoka City Chuo-ku-Kego 2-9-10-201, Japan';

            return $this->greetingPrefix($companyName, $isFirstTurn)
                . "Here is how you can reach our **{$companyName}** team:\n\n"
                . "- **Bangladesh Office**: {$bdAddress} (WhatsApp: {$whatsapp}, Email: {$email})\n"
                . "- **Japan HQ**: {$jpAddress}\n\n"
                . "You can also send us a direct inquiry anytime using the buttons below. (/contact)";
        }

        if (Str::contains($q, ['tailor', 'custom', 'customize', 'bespoke', 'personalize'])) {
            return $this->greetingPrefix($companyName, $isFirstTurn)
                . "We'd love to design a personalized itinerary tailored to your dates, budget, and interests! Submit your preferences or chat with our team directly on WhatsApp ({$whatsapp}).\n\n"
                . "Use the buttons below to get started. (/tailor-made-package | /tours)";
        }

        $keywords = $this->extractSearchKeywords($q);

        $matchedServices = $keywords->isNotEmpty()
            ? Service::where('is_active', true)->orderBy('sort_order')->get(['title', 'slug', 'tagline'])
                ->filter(fn (Service $svc) => $this->scoreTextMatch("{$svc->title} {$svc->tagline}", $keywords) > 0)
                ->take(3)
                ->values()
            : collect();

        $matchedDestinations = collect();
        if ($keywords->isNotEmpty()) {
            $scoredDestinations = Destination::orderByDesc('is_featured')->get(['id', 'name', 'slug', 'country', 'tagline', 'description'])
                ->map(fn (Destination $dest) => [
                    'model' => $dest,
                    'score' => $this->scoreTextMatch(
                        "{$dest->name} {$dest->country} {$dest->tagline} " . strip_tags((string) $dest->description),
                        $keywords,
                        "{$dest->name} {$dest->country}"
                    ),
                ])
                ->filter(fn (array $row) => $row['score'] > 0)
                ->sortByDesc('score')
                ->values();

            $maxDestScore = (int) ($scoredDestinations->first()['score'] ?? 0);
            $minDestScore = $maxDestScore >= 4 ? intdiv($maxDestScore, 2) : 1;

            $matchedDestinations = $scoredDestinations
                ->filter(fn (array $row) => $row['score'] >= $minDestScore)
                ->pluck('model')
                ->take(3)
                ->values();
        }

        $activeTours = Tour::with(['destination:id,name,slug', 'category:id,name', 'itineraries:id,tour_id,title,description'])
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->get();

        $matchedTours = collect();
        if ($keywords->isNotEmpty()) {
            $scoredTours = $activeTours
                ->map(function (Tour $tour) use ($keywords): array {
                    $itineraryText = $tour->itineraries->map(fn ($day) => "{$day->title} {$day->description}")->implode(' ');
                    $searchable = implode(' ', [
                        $tour->title,
                        (string) $tour->map_location,
                        $tour->destination?->name ?? '',
                        $tour->category?->name ?? '',
                        strip_tags((string) $tour->overview),
                        $itineraryText,
                    ]);

                    return [
                        'tour' => $tour,
                        'score' => $this->scoreTextMatch($searchable, $keywords, (string) $tour->title . ' ' . (string) $tour->map_location . ' ' . ($tour->destination?->name ?? '')),
                    ];
                })
                ->filter(fn (array $row) => $row['score'] > 0)
                ->sortByDesc('score')
                ->values();

            $maxTourScore = (int) ($scoredTours->first()['score'] ?? 0);
            $minTourScore = $maxTourScore >= 4 ? intdiv($maxTourScore, 2) : 1;

            $matchedTours = $scoredTours
                ->filter(fn (array $row) => $row['score'] >= $minTourScore)
                ->pluck('tour')
                ->take(4)
                ->values();
        }

        if ($matchedTours->isNotEmpty() || $matchedDestinations->isNotEmpty() || $matchedServices->isNotEmpty()) {
            $sections = [];

            if ($matchedTours->isNotEmpty()) {
                $tourList = $matchedTours->map(fn (Tour $tour): string => $this->formatFallbackTourLine($tour))->implode("\n");
                $sections[] = "Recommended **{$companyName}** tour packages:\n{$tourList}";
            }

            if ($matchedDestinations->isNotEmpty()) {
                $destList = $matchedDestinations->map(fn (Destination $dest): string => "- **{$dest->name}** ({$dest->country}) → /destinations/{$dest->slug}")->implode("\n");
                $sections[] = "Related destinations:\n{$destList}";
            }

            if ($matchedServices->isNotEmpty()) {
                $svcList = $matchedServices->map(fn (Service $svc): string => "- **{$svc->title}** → /services/{$svc->slug}")->implode("\n");
                $sections[] = "Related travel services:\n{$svcList}";
            }

            return $this->greetingPrefix($companyName, $isFirstTurn)
                . "Here are the best options matching your request — click **View Details** or **Book Now** on any card below:\n\n"
                . implode("\n\n", $sections)
                . "\n\nNeed a custom schedule? Use the buttons below to plan a custom trip or browse all tours. (/tailor-made-package | /tours)";
        }

        if ($keywords->isNotEmpty()) {
            $featured = $activeTours->take(3);
            $featuredLines = $featured->map(fn (Tour $tour): string => $this->formatFallbackTourLine($tour))->implode("\n");
            $featuredBlock = $featuredLines !== '' ? "\n\nPopular packages you can explore:\n{$featuredLines}" : '';

            return $this->greetingPrefix($companyName, $isFirstTurn, 'custom')
                . "We don't have an exact pre-built package matching that query right now, but **{$companyName}** can arrange a custom trip tailored to your dates or assist you on WhatsApp ({$whatsapp}).{$featuredBlock}\n\n"
                . "Use the buttons below to request a custom package or explore all tours. (/tailor-made-package | /tours | /destinations)";
        }

        $featured = $activeTours->take(3);
        if ($featured->isNotEmpty()) {
            $list = $featured->map(fn (Tour $tour): string => $this->formatFallbackTourLine($tour))->implode("\n");

            return $this->greetingPrefix($companyName, $isFirstTurn)
                . "Here are some of our most popular **{$companyName}** tour packages:\n\n{$list}\n\n"
                . "Use the buttons below to explore all packages, browse destinations, or design a custom trip. (/tours | /destinations | /tailor-made-package)";
        }

        return $this->greetingPrefix($companyName, $isFirstTurn)
            . "Explore our curated tours, destinations, or request a personalized itinerary using the buttons below. (/tours | /destinations | /tailor-made-package)";
    }

    private function greetingPrefix(string $companyName, bool $isFirstTurn, string $tone = 'positive'): string
    {
        if ($isFirstTurn) {
            return "Welcome to **{$companyName}** — thank you for asking!\n\n";
        }

        return $tone === 'custom'
            ? "Of course!\n\n"
            : "Sure, I'd love to help with that!\n\n";
    }

    private function isGreetingOnly(string $lowerQuery): bool
    {
        $clean = trim((string) preg_replace('/\s+/', ' ', (string) preg_replace('/[^a-z\s]/', ' ', $lowerQuery)));
        if ($clean === '') {
            return false;
        }

        $greetings = [
            'hi', 'hello', 'hey', 'hii', 'helo', 'greetings',
            'good morning', 'good afternoon', 'good evening',
            'salam', 'assalamu alaikum', 'assalamualaikum',
            'konnichiwa', 'ohayo', 'namaste', 'hola',
        ];

        return in_array($clean, $greetings, true);
    }

    /**
     * Extract meaningful search tokens while preserving apostrophe variants (e.g., "Cox's" -> "cox", "coxs").
     *
     * @return \Illuminate\Support\Collection<int, string>
     */
    private function extractSearchKeywords(string $query): \Illuminate\Support\Collection
    {
        $normalized = str_replace(["'", "\u{2019}"], '', $query);
        $spaced = preg_replace('/[^a-z0-9\s]/', ' ', $query);
        $compact = preg_replace('/[^a-z0-9\s]/', ' ', $normalized);

        $stopwords = [
            'the', 'and', 'for', 'you', 'your', 'are', 'with', 'about', 'what', 'which', 'where',
            'when', 'how', 'who', 'why', 'show', 'tell', 'please', 'tour', 'tours', 'package',
            'packages', 'guys', 'have', 'has', 'had', 'any', 'some', 'does', 'did', 'can', 'could',
            'would', 'should', 'will', 'there', 'here', 'this', 'that', 'these', 'those', 'from',
            'into', 'trip', 'trips', 'travel', 'visit', 'going', 'want', 'need', 'looking', 'find',
            'best', 'good', 'offer', 'offers', 'available', 'provide', 'give', 'more', 'info',
            'details', 'price', 'cost', 'plan', 'booking', 'book',
        ];

        return collect(preg_split('/\s+/', trim("{$spaced} {$compact}")))
            ->filter(fn (string $w) => strlen($w) >= 3 && ! in_array($w, $stopwords, true))
            ->unique()
            ->values();
    }

    /**
     * Score how well text matches extracted keywords (higher weight for title/location matches).
     *
     * @param  \Illuminate\Support\Collection<int, string>  $keywords
     */
    private function scoreTextMatch(string $text, \Illuminate\Support\Collection $keywords, string $priorityText = ''): int
    {
        $haystack = Str::lower(str_replace(["'", "\u{2019}"], '', $text));
        $priority = Str::lower(str_replace(["'", "\u{2019}"], '', $priorityText));
        $score = 0;

        foreach ($keywords as $word) {
            if (str_contains($haystack, $word)) {
                $score += 1;
            }
            if ($priority !== '' && str_contains($priority, $word)) {
                $score += 3;
            }
        }

        return $score;
    }

    private function formatFallbackTourLine(Tour $tour): string
    {
        $price = $tour->starting_price
            ? " ({$tour->currency} " . number_format((float) $tour->starting_price, 0) . ')'
            : '';

        return "- **{$tour->title}** — {$tour->duration_days} Days{$price} → /tours/{$tour->slug}";
    }

    private function joinOrFallback(array $items, string $fallback): string
    {
        return count($items) > 0 ? implode(', ', $items) : $fallback;
    }

    private function nonEmptyOrFallback(string $text, string $fallback): string
    {
        return trim($text) !== '' ? $text : $fallback;
    }
}
