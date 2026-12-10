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
     * @return array{reply: string, configured: bool, source: string}
     */
    public function ask(string $message, array $history = [], ?string $currentPage = null): array
    {
        $apiKey = trim((string) config('services.gemini.api_key', ''));
        $model = trim((string) config('services.gemini.model', 'gemini-2.5-flash')) ?: 'gemini-2.5-flash';

        if ($apiKey === '') {
            return [
                'reply' => $this->fallbackReply($message),
                'configured' => false,
                'source' => 'fallback',
            ];
        }

        $systemInstruction = $this->buildSystemContext($currentPage);
        $contents = $this->formatHistory($history, $message);
        $candidateModels = array_values(array_unique([$model, 'gemini-3.5-flash-lite', 'gemini-2.5-flash-lite']));

        foreach ($candidateModels as $candidateModel) {
            try {
                $endpoint = sprintf(
                    'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
                    urlencode($candidateModel)
                );

                $response = Http::timeout(20)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post($endpoint, [
                        'system_instruction' => [
                            'parts' => [['text' => $systemInstruction]],
                        ],
                        'contents' => $contents,
                        'generationConfig' => [
                            'temperature' => 0.6,
                            'maxOutputTokens' => 800,
                        ],
                    ]);

                if ($response->successful()) {
                    $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                    if (is_string($text) && trim($text) !== '') {
                        return [
                            'reply' => trim($text),
                            'configured' => true,
                            'source' => 'gemini',
                        ];
                    }
                }

                Log::warning('Travel AI Gemini API returned unexpected response', [
                    'model' => $candidateModel,
                    'status' => $response->status(),
                    'body' => Str::limit($response->body(), 400),
                ]);

                if (! in_array($response->status(), [404, 429, 500, 502, 503, 504], true)) {
                    break;
                }
            } catch (\Throwable $e) {
                Log::warning('Travel AI Gemini API request failed', [
                    'model' => $candidateModel,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [
            'reply' => $this->fallbackReply($message),
            'configured' => true,
            'source' => 'fallback',
        ];
    }

    /**
     * Build the grounded system instruction with live website data.
     */
    public function buildSystemContext(?string $currentPage = null): string
    {
        $siteContext = Cache::remember(SiteCacheService::TRAVEL_AI_SITE_CONTEXT, 600, function (): string {
            $settings = SiteSetting::pluck('value', 'key')->toArray();

            $tours = Tour::with(['destination:id,name', 'category:id,name'])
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

            $divisions = Division::orderBy('sort_order')->pluck('name')->all();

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
                $overview = Str::limit(strip_tags((string) $tour->overview), 160);

                return "- **{$tour->title}** ({$tour->duration_days} Days / {$tour->duration_nights} Nights, {$tour->places_count} places, {$price}, Destination: {$dest}, Category: {$cat}, URL: /tours/{$tour->slug}): {$overview}";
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
{$this->joinOrFallback($divisions, 'Dhaka, Chattogram, Khulna, Sylhet, Rajshahi, Barisal, Rangpur, Mymensingh')}

## Archived Campaigns
{$this->nonEmptyOrFallback($archiveLines, 'Explore /archive for past delegations.')}

## Frequently Asked Questions
{$this->nonEmptyOrFallback($faqLines, 'Visit /faq for common booking questions.')}

## Recent Travel Blog Posts
{$this->nonEmptyOrFallback($blogLines, 'Explore /blog for travel stories and guides.')}

## Response Guidelines
1. Be warm, concise, accurate, and helpful.
2. Only state tour titles, prices, durations, and office details that exist in the context above. Never invent fake tours or prices.
3. When recommending a tour, destination, or page, include its relative URL path (e.g., `/tours/slug` or `/tailor-made-package`) so the user can click straight to it.
4. For custom itineraries or group quotes, encourage the user to submit `/tailor-made-package` or message WhatsApp ({$bdWhatsapp}).
5. Keep responses scannable using short paragraphs or bullet points.
CONTEXT;
        });

        if ($currentPage && trim($currentPage) !== '') {
            $safePage = Str::limit(trim($currentPage), 120);
            $siteContext .= "\n\n## Current Visitor Context\nThe visitor is currently viewing: `{$safePage}`.";
        }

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
     * Provide a helpful database-backed reply when Gemini API is unavailable or unconfigured.
     */
    private function fallbackReply(string $message): string
    {
        $q = Str::lower($message);
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        $companyName = $settings['company_name'] ?? 'Bongo Tanbo Travels';
        $whatsapp = $settings['bd_whatsapp_number'] ?? '+8801577509112';
        $email = $settings['bd_email'] ?? 'bongotanbo@gmail.com';

        if (Str::contains($q, ['contact', 'phone', 'whatsapp', 'address', 'office', 'email', 'location'])) {
            $bdAddress = $settings['bd_office_address'] ?? 'Nipobon (1st Floor), House No. 6, Road No. 8, Sector 11, Uttara, Dhaka 1230';
            $jpAddress = $settings['jp_office_address'] ?? 'Fukuoka Ken Fukuoka City Chuo-ku-Kego 2-9-10-201, Japan';

            return "Here is how you can reach **{$companyName}**:\n\n"
                . "- **Bangladesh Office**: {$bdAddress} (WhatsApp: {$whatsapp}, Email: {$email})\n"
                . "- **Japan HQ**: {$jpAddress}\n"
                . "- Or send us a message anytime at /contact.";
        }

        if (Str::contains($q, ['book', 'custom', 'tailor', 'quote', 'plan', 'itinerary'])) {
            return "You can book any package directly from its tour page, or request a personalized trip on /tailor-made-package.\n\n"
                . "Need quick help? Chat with our team on WhatsApp ({$whatsapp}) or browse all packages at /tours.";
        }

        $keywords = collect(preg_split('/\s+/', preg_replace('/[^a-z0-9\s]/', ' ', $q)))
            ->filter(fn (string $w) => strlen($w) >= 3 && ! in_array($w, ['the', 'and', 'for', 'you', 'are', 'with', 'about', 'what', 'show', 'tell', 'please', 'tour', 'tours', 'package', 'packages'], true))
            ->values();

        $toursQuery = Tour::where('is_active', true);
        if ($keywords->isNotEmpty()) {
            $toursQuery->where(function ($sub) use ($keywords): void {
                foreach ($keywords as $word) {
                    $sub->orWhere('title', 'like', "%{$word}%")
                        ->orWhere('overview', 'like', "%{$word}%");
                }
            });
        }

        $matchedTours = $toursQuery->orderByDesc('is_featured')->limit(3)->get();
        if ($matchedTours->isEmpty()) {
            $matchedTours = Tour::where('is_active', true)->orderByDesc('is_featured')->limit(3)->get();
        }

        if ($matchedTours->isNotEmpty()) {
            $list = $matchedTours->map(function (Tour $tour): string {
                $price = $tour->starting_price ? " ({$tour->currency} " . number_format((float) $tour->starting_price, 0) . ')' : '';

                return "- **{$tour->title}** — {$tour->duration_days} Days{$price} → /tours/{$tour->slug}";
            })->implode("\n");

            return "Here are recommended **{$companyName}** packages:\n\n{$list}\n\n"
                . "Explore all packages at /tours, browse /destinations, or design a custom trip at /tailor-made-package.";
        }

        return "Welcome to **{$companyName}** (Bangladesh–Japan Joint Venture)! You can explore our packages at /tours, destinations at /destinations, or request a custom itinerary at /tailor-made-package.";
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
