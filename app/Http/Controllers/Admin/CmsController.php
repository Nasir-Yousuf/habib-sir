<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsSection;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CmsController extends Controller
{
    public function index()
    {
        $sections = CmsSection::allCached();
        return view('pages.admin.cms.index', compact('sections'));
    }

    public function update(Request $request)
    {
        $pathRule = ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()];
        $imgRule = 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096';
        $iconRule = ['nullable', 'string', 'max:80', 'regex:/^fa[srb]?\s+fa-[a-z0-9-]+$/i'];
        $shortStr = 'nullable|string|max:255';
        $longStr = 'nullable|string|max:15000';

        $request->validate([
            'about_image_file' => $imgRule,
            'why_bg_file' => $imgRule,
            'promo_section_bg_file' => $imgRule,
            'collage_bg_file' => $imgRule,
            'cta_bg_file' => $imgRule,
            'about_page_img_file' => $imgRule,
            'blogs_bg_file' => $imgRule,
            'promo_bg_files' => 'nullable|array',
            'promo_bg_files.*' => $imgRule,
            'promo_badge_files' => 'nullable|array',
            'promo_badge_files.*' => $imgRule,
            'collage_image_files' => 'nullable|array',
            'collage_image_files.*' => $imgRule,
            'about_image_path' => $pathRule,
            'why_bg_path' => $pathRule,
            'promo_section_bg_path' => $pathRule,
            'collage_bg_path' => $pathRule,
            'cta_bg_path' => $pathRule,
            'about_page_img_path' => $pathRule,
            'blogs_bg_path' => $pathRule,
            'promo_cards' => 'nullable|array',
            'promo_cards.*.title' => $shortStr,
            'promo_cards.*.bg_image' => $pathRule,
            'promo_cards.*.badge_image' => $pathRule,
            'collage_items' => 'nullable|array',
            'collage_items.*.tag' => 'nullable|string|max:80',
            'collage_items.*.title' => 'nullable|string|max:100',
            'collage_items.*.image' => $pathRule,
            'collage_items.*.query_key' => 'nullable|in:search,category,destination,duration,sort',
            'collage_items.*.query_val' => 'nullable|string|max:120',
            'riverine_badge' => $shortStr,
            'riverine_title' => $shortStr,
            'riverine_subtitle' => $shortStr,
            'riverine_description' => $longStr,
            'riverine_tags' => 'nullable|string|max:1000',
            'home_about_subtitle' => $shortStr,
            'home_about_title' => $shortStr,
            'home_about_description' => $longStr,
            'home_about_quote' => 'nullable|string|max:500',
            'home_about_features' => $longStr,
            'why_subtitle' => $shortStr,
            'why_title' => $shortStr,
            'why_intro' => 'nullable|string|max:1000',
            'why_cards' => 'nullable|array',
            'why_cards.*.icon' => $iconRule,
            'why_cards.*.title' => $shortStr,
            'why_cards.*.description' => 'nullable|string|max:1000',
            'collage_title' => $shortStr,
            'collage_subtitle' => $shortStr,
            'cta_subtitle' => $shortStr,
            'cta_title' => $shortStr,
            'cta_button_text' => 'nullable|string|max:100',
            'cta_button_url' => ['nullable', 'string', 'max:255', 'regex:~^(?:[#/][A-Za-z0-9/_\-?=&%.]*|https?://[^\s]+)$~i'],
            'tours_sec_subtitle' => $shortStr,
            'tours_sec_title' => $shortStr,
            'cats_sec_subtitle' => $shortStr,
            'cats_sec_title' => $shortStr,
            'cats_sec_desc' => 'nullable|string|max:1000',
            'blogs_sec_subtitle' => $shortStr,
            'blogs_sec_title' => $shortStr,
            'about_page_subtitle' => $shortStr,
            'about_page_title' => $shortStr,
            'about_page_p1' => $longStr,
            'about_page_quote' => 'nullable|string|max:500',
            'about_page_p2' => $longStr,
            'about_commitment_subtitle' => $shortStr,
            'about_commitment_title' => $shortStr,
            'about_commitment_cards' => 'nullable|array',
            'about_commitment_cards.*.icon' => $iconRule,
            'about_commitment_cards.*.title' => $shortStr,
            'about_commitment_cards.*.description' => 'nullable|string|max:1000',
            'partners_hero_subtitle' => 'nullable|string|max:500',
            'partners_quote' => 'nullable|string|max:500',
            'privacy_title' => $shortStr,
            'privacy_subtitle' => $shortStr,
            'privacy_intro' => $longStr,
            'privacy_collect' => $longStr,
            'privacy_use' => $longStr,
            'privacy_protection' => $longStr,
            'privacy_rights' => $longStr,
            'privacy_service_policy' => $longStr,
            'privacy_commitment' => $longStr,
            'terms_title' => $shortStr,
            'terms_subtitle' => $shortStr,
            'terms_notice' => $longStr,
            'terms_list' => $longStr,
            'terms_refund_list' => $longStr,
            'terms_commitment' => $longStr,
            'bd_hero_badge' => $shortStr,
            'bd_hero_lead' => $longStr,
            'bd_intro_subtitle' => $shortStr,
            'bd_intro_title' => $shortStr,
            'bd_intro_p1' => $longStr,
            'bd_intro_p2' => $longStr,
            'bd_stats_text' => $longStr,
            'bd_fact_cards_text' => $longStr,
            'bd_archaeology_text' => $longStr,
            'bd_festivals_text' => $longStr,
            'bd_landscapes_text' => $longStr,
            'bd_seasons_text' => $longStr,
            'jp_badge' => $shortStr,
            'jp_page_title' => $shortStr,
            'jp_page_subtitle' => $shortStr,
            'jp_intro_subtitle' => $shortStr,
            'jp_intro_title' => $shortStr,
            'jp_intro_p1' => $longStr,
            'jp_intro_p2' => $longStr,
            'jp_highlights_text' => $longStr,
        ]);

        // Pre-validate structured pipe fields (landscape asset paths & season hex colors against CSS injection)
        $parsedLandscapes = null;
        if ($request->has('bd_landscapes_text')) {
            $parsedLandscapes = $this->parsePipeItems($request->input('bd_landscapes_text'), ['tag', 'title', 'icon', 'img', 'slug', 'desc']);
            foreach ($parsedLandscapes as $idx => $row) {
                if (!empty($row['img'])) {
                    $v = Validator::make(['img' => $row['img']], ['img' => ['string', 'max:255', SiteCacheService::safeAssetPathRule()]]);
                    if ($v->fails()) {
                        throw ValidationException::withMessages([
                            'bd_landscapes_text' => "Landscape row #" . ($idx + 1) . ": " . $v->errors()->first('img'),
                        ]);
                    }
                }
            }
        }

        $parsedSeasons = null;
        if ($request->has('bd_seasons_text')) {
            $parsedSeasons = $this->parsePipeItems($request->input('bd_seasons_text'), ['name', 'period', 'icon', 'bg', 'color', 'desc']);
            foreach ($parsedSeasons as $idx => $row) {
                $bg = $row['bg'] ?? '';
                $color = $row['color'] ?? '';
                if (($bg !== '' && !preg_match('/^#[0-9a-fA-F]{3,6}$/', $bg)) || ($color !== '' && !preg_match('/^#[0-9a-fA-F]{3,6}$/', $color))) {
                    throw ValidationException::withMessages([
                        'bd_seasons_text' => "Season row #" . ($idx + 1) . " background and text colors must be valid hex codes (e.g. #fff7ed).",
                    ]);
                }
            }
        }

        DB::transaction(function () use ($request, $parsedLandscapes, $parsedSeasons): void {

        // 1. Home Riverine Section
        $this->saveSection($request, 'home_riverine', [
            'title' => $request->input('riverine_title', 'A Riverine'),
            'subtitle' => $request->input('riverine_subtitle', 'Country'),
            'content' => [
                'badge' => $request->input('riverine_badge', 'Bangladesh'),
                'description' => $request->input('riverine_description', ''),
                'tags' => $this->parseCommaOrLines($request->input('riverine_tags')),
            ],
        ]);

        // 2. Home About Section
        $aboutImg = $this->resolveImage($request, 'home_about', 'about_image_file', 'about_image_path', 'cms');
        $this->saveSection($request, 'home_about', [
            'title' => $request->input('home_about_title', ''),
            'subtitle' => $request->input('home_about_subtitle', 'About Us'),
            'image_path' => $aboutImg,
            'content' => [
                'description' => $request->input('home_about_description', ''),
                'quote' => $request->input('home_about_quote', ''),
                'features' => $this->parseLines($request->input('home_about_features')),
            ],
        ]);

        // 3. Home Why Choose Us Section
        $existingWhy = CmsSection::where('key', 'home_why_choose_us')->first();
        $whyCards = [];
        if ($request->has('why_cards')) {
            foreach ($request->input('why_cards', []) as $card) {
                if (!empty($card['title'])) {
                    $whyCards[] = [
                        'icon' => $card['icon'] ?? 'fas fa-star',
                        'title' => $card['title'],
                        'description' => $card['description'] ?? '',
                    ];
                }
            }
        } else {
            $whyCards = $existingWhy?->content['cards'] ?? [];
        }
        $this->saveSection($request, 'home_why_choose_us', [
            'title' => $request->input('why_title', 'Why Choose Us?'),
            'subtitle' => $request->input('why_subtitle', 'Bongo Tanbo Travels'),
            'image_path' => $this->resolveImage($request, 'home_why_choose_us', 'why_bg_file', 'why_bg_path', 'cms'),
            'content' => [
                'intro' => $request->input('why_intro', ''),
                'cards' => $whyCards,
            ],
        ]);

        // 4. Home Promo Deals
        $existingDeals = CmsSection::where('key', 'home_promo_deals')->first()?->content['cards'] ?? [];
        $dealCards = [];
        if ($request->has('promo_cards')) {
            foreach ($request->input('promo_cards', []) as $idx => $card) {
                $oldBg = $existingDeals[$idx]['bg_image'] ?? null;
                $bgPath = $card['bg_image'] ?? ($oldBg ?? 'assets/images/deal-1.webp');
                if ($request->hasFile("promo_bg_files.{$idx}")) {
                    SiteCacheService::deletePublicStorageFile($oldBg);
                    $bgPath = SiteCacheService::storeMediaFile($request->file("promo_bg_files.{$idx}"), 'cms', 'deal');
                } elseif ($oldBg && $oldBg !== $bgPath) {
                    SiteCacheService::deletePublicStorageFile($oldBg);
                }

                $oldBadge = $existingDeals[$idx]['badge_image'] ?? null;
                $badgePath = $card['badge_image'] ?? ($oldBadge ?? 'assets/images/badge-1.webp');
                if ($request->hasFile("promo_badge_files.{$idx}")) {
                    SiteCacheService::deletePublicStorageFile($oldBadge);
                    $badgePath = SiteCacheService::storeMediaFile($request->file("promo_badge_files.{$idx}"), 'cms', 'badge');
                } elseif ($oldBadge && $oldBadge !== $badgePath) {
                    SiteCacheService::deletePublicStorageFile($oldBadge);
                }

                $dealCards[] = [
                    'title' => $card['title'] ?? '',
                    'bg_image' => $bgPath,
                    'badge_image' => $badgePath,
                ];
            }
        } else {
            $dealCards = $existingDeals;
        }
        $this->saveSection($request, 'home_promo_deals', [
            'image_path' => $this->resolveImage($request, 'home_promo_deals', 'promo_section_bg_file', 'promo_section_bg_path', 'cms'),
            'content' => ['cards' => $dealCards],
        ]);

        // 5. Home Popular Collage
        $existingCollage = CmsSection::where('key', 'home_popular_collage')->first()?->content['items'] ?? [];
        $collageItems = [];
        if ($request->has('collage_items')) {
            foreach ($request->input('collage_items', []) as $idx => $item) {
                $oldColImg = $existingCollage[$idx]['image'] ?? null;
                $imgPath = $item['image'] ?? ($oldColImg ?? 'assets/images/gov-waterfalls.webp');
                if ($request->hasFile("collage_image_files.{$idx}")) {
                    SiteCacheService::deletePublicStorageFile($oldColImg);
                    $imgPath = SiteCacheService::storeMediaFile($request->file("collage_image_files.{$idx}"), 'cms', 'collage');
                } elseif ($oldColImg && $oldColImg !== $imgPath) {
                    SiteCacheService::deletePublicStorageFile($oldColImg);
                }

                $collageItems[] = [
                    'tag' => $item['tag'] ?? '',
                    'title' => $item['title'] ?? '',
                    'image' => $imgPath,
                    'query_key' => $item['query_key'] ?? 'search',
                    'query_val' => $item['query_val'] ?? '',
                ];
            }
        } else {
            $collageItems = $existingCollage;
        }
        $this->saveSection($request, 'home_popular_collage', [
            'title' => $request->input('collage_title', 'Popular In Bangladesh'),
            'subtitle' => $request->input('collage_subtitle', 'Our Recommendations'),
            'image_path' => $this->resolveImage($request, 'home_popular_collage', 'collage_bg_file', 'collage_bg_path', 'cms'),
            'content' => ['items' => $collageItems],
        ]);

        // 6. Home CTA Highlight
        $this->saveSection($request, 'home_cta_highlight', [
            'title' => $request->input('cta_title', 'Dream Trip Starts Here — Tailored Trips For You'),
            'subtitle' => $request->input('cta_subtitle', 'Travel Highlight'),
            'image_path' => $this->resolveImage($request, 'home_cta_highlight', 'cta_bg_file', 'cta_bg_path', 'cms'),
            'content' => [
                'button_text' => $request->input('cta_button_text', 'Book Now'),
                'button_url' => $request->input('cta_button_url', '#heroBookingForm'),
            ],
        ]);

        // 6b. Home Section Headers (Tours, Categories, Blogs)
        if ($request->hasAny(['tours_sec_title', 'cats_sec_title', 'blogs_sec_title', 'blogs_bg_path']) || $request->hasFile('blogs_bg_file')) {
            $existingHeaders = CmsSection::where('key', 'home_section_headers')->first();
            $this->saveSection($request, 'home_section_headers', [
                'title' => $request->input('tours_sec_title', $existingHeaders?->title ?? 'Our Tour Packages'),
                'subtitle' => $request->input('tours_sec_subtitle', $existingHeaders?->subtitle ?? 'Explore Best Offers'),
                'image_path' => $this->resolveImage($request, 'home_section_headers', 'blogs_bg_file', 'blogs_bg_path', 'cms') ?? 'assets/images/blog-bg.webp',
                'content' => [
                    'categories_subtitle' => $request->input('cats_sec_subtitle', $existingHeaders?->content['categories_subtitle'] ?? 'Our Top Destination Packages'),
                    'categories_title' => $request->input('cats_sec_title', $existingHeaders?->content['categories_title'] ?? 'Inspiration For Future Travel'),
                    'categories_desc' => $request->input('cats_sec_desc', $existingHeaders?->content['categories_desc'] ?? ''),
                    'blogs_subtitle' => $request->input('blogs_sec_subtitle', $existingHeaders?->content['blogs_subtitle'] ?? 'Latest Blog & Experience'),
                    'blogs_title' => $request->input('blogs_sec_title', $existingHeaders?->content['blogs_title'] ?? 'Latest Travel Insights and Destination Guides'),
                ],
            ]);
        }

        // 7. About Us Page
        $existingAbout = CmsSection::where('key', 'about_page')->first();
        $commitmentCards = [];
        if ($request->has('about_commitment_cards')) {
            foreach ($request->input('about_commitment_cards', []) as $card) {
                if (!empty($card['title'])) {
                    $commitmentCards[] = [
                        'icon' => $card['icon'] ?? 'fas fa-shield-alt',
                        'title' => $card['title'],
                        'description' => $card['description'] ?? '',
                    ];
                }
            }
        } else {
            $commitmentCards = $existingAbout?->content['commitment_cards'] ?? [];
        }
        $this->saveSection($request, 'about_page', [
            'title' => $request->input('about_page_title', ''),
            'subtitle' => $request->input('about_page_subtitle', 'OUR HERITAGE'),
            'image_path' => $this->resolveImage($request, 'about_page', 'about_page_img_file', 'about_page_img_path', 'cms'),
            'content' => [
                'paragraph_1' => $request->input('about_page_p1', ''),
                'quote' => $request->input('about_page_quote', ''),
                'paragraph_2' => $request->input('about_page_p2', ''),
                'commitment_subtitle' => $request->input('about_commitment_subtitle', $existingAbout?->content['commitment_subtitle'] ?? 'OUR COMMITMENT'),
                'commitment_title' => $request->input('about_commitment_title', $existingAbout?->content['commitment_title'] ?? 'Why Travel With Us?'),
                'commitment_cards' => $commitmentCards,
            ],
        ]);

        // 8. Privacy Policy
        $existingPrivacy = CmsSection::where('key', 'privacy_policy')->first();
        $this->saveSection($request, 'privacy_policy', [
            'title' => $request->input('privacy_title', 'Privacy Policy'),
            'subtitle' => $request->input('privacy_subtitle', ''),
            'content' => [
                'intro' => $request->input('privacy_intro', ''),
                'collect_items' => $this->parseLines($request->input('privacy_collect')),
                'use_items' => $this->parseLines($request->input('privacy_use')),
                'protection_text' => $request->input('privacy_protection', ''),
                'rights_text' => $request->has('privacy_rights')
                    ? $request->input('privacy_rights', '')
                    : ($existingPrivacy?->content['rights_text'] ?? ''),
                'service_policy_items' => $request->has('privacy_service_policy')
                    ? $this->parseLines($request->input('privacy_service_policy'))
                    : ($existingPrivacy?->content['service_policy_items'] ?? []),
                'commitment_text' => $request->has('privacy_commitment')
                    ? $request->input('privacy_commitment', '')
                    : ($existingPrivacy?->content['commitment_text'] ?? ''),
            ],
        ]);

        // 9. Terms & Conditions
        $existingTerms = CmsSection::where('key', 'terms_conditions')->first();
        $this->saveSection($request, 'terms_conditions', [
            'title' => $request->input('terms_title', 'Terms & Conditions'),
            'subtitle' => $request->input('terms_subtitle', ''),
            'content' => [
                'notice' => $request->input('terms_notice', ''),
                'terms_list' => $this->parseLines($request->input('terms_list')),
                'refund_policy_items' => $request->has('terms_refund_list')
                    ? $this->parseLines($request->input('terms_refund_list'))
                    : ($existingTerms?->content['refund_policy_items'] ?? []),
                'commitment_text' => $request->has('terms_commitment')
                    ? $request->input('terms_commitment', '')
                    : ($existingTerms?->content['commitment_text'] ?? ''),
            ],
        ]);

        // 10. Partners Page
        if ($request->hasAny(['partners_hero_subtitle', 'partners_quote'])) {
            $existingPartners = CmsSection::where('key', 'partners_page')->first();
            $this->saveSection($request, 'partners_page', [
                'title' => $existingPartners?->title ?? 'About Our Partners',
                'subtitle' => $request->input('partners_hero_subtitle', $existingPartners?->subtitle ?? ''),
                'content' => [
                    'quote' => $request->input('partners_quote', $existingPartners?->content['quote'] ?? ''),
                ],
            ]);
        }

        // 11. About Bangladesh Page
        if ($request->hasAny(['bd_hero_badge', 'bd_intro_title', 'bd_fact_cards_text', 'bd_archaeology_text', 'bd_festivals_text', 'bd_landscapes_text', 'bd_seasons_text'])) {
            $existingBd = CmsSection::where('key', 'about_bangladesh')->first();
            $this->saveSection($request, 'about_bangladesh', [
                'title' => $request->input('bd_intro_title', $existingBd?->title ?? 'The Land of Rivers & Timeless Beauty'),
                'subtitle' => $request->input('bd_intro_subtitle', $existingBd?->subtitle ?? 'ABOUT BANGLADESH'),
                'content' => [
                    'hero_badge' => $request->input('bd_hero_badge', $existingBd?->content['hero_badge'] ?? "Discover South Asia's Hidden Gem"),
                    'hero_lead' => $request->input('bd_hero_lead', $existingBd?->content['hero_lead'] ?? ''),
                    'stats' => $request->has('bd_stats_text')
                        ? $this->parsePipeItems($request->input('bd_stats_text'), ['value', 'label'])
                        : ($existingBd?->content['stats'] ?? []),
                    'fact_cards' => $request->has('bd_fact_cards_text')
                        ? $this->parsePipeItems($request->input('bd_fact_cards_text'), ['icon', 'title', 'desc'])
                        : ($existingBd?->content['fact_cards'] ?? []),
                    'intro_p1' => $request->input('bd_intro_p1', $existingBd?->content['intro_p1'] ?? ''),
                    'intro_p2' => $request->input('bd_intro_p2', $existingBd?->content['intro_p2'] ?? ''),
                    'archaeology' => $request->has('bd_archaeology_text')
                        ? $this->parsePipeItems($request->input('bd_archaeology_text'), ['badge', 'title', 'icon', 'desc'])
                        : ($existingBd?->content['archaeology'] ?? []),
                    'festivals' => $request->has('bd_festivals_text')
                        ? $this->parsePipeItems($request->input('bd_festivals_text'), ['icon', 'title', 'desc'])
                        : ($existingBd?->content['festivals'] ?? []),
                    'landscapes' => $parsedLandscapes ?? ($existingBd?->content['landscapes'] ?? []),
                    'seasons' => $parsedSeasons ?? ($existingBd?->content['seasons'] ?? []),
                ],
            ]);
        }

        // 12. About Japan Page
        if ($request->hasAny(['jp_page_title', 'jp_intro_title', 'jp_highlights_text'])) {
            $existingJp = CmsSection::where('key', 'about_japan')->first();
            $this->saveSection($request, 'about_japan', [
                'title' => $request->input('jp_page_title', $existingJp?->title ?? 'About Japan'),
                'subtitle' => $request->input('jp_page_subtitle', $existingJp?->subtitle ?? 'Timeless Shrines, Bullet Trains & Our Fukuoka Home Base'),
                'content' => [
                    'badge' => $request->input('jp_badge', $existingJp?->content['badge'] ?? 'Bangladesh–Japan Joint Venture'),
                    'intro_subtitle' => $request->input('jp_intro_subtitle', $existingJp?->content['intro_subtitle'] ?? 'Where Tradition Meets Innovation'),
                    'intro_title' => $request->input('jp_intro_title', $existingJp?->content['intro_title'] ?? ''),
                    'intro_p1' => $request->input('jp_intro_p1', $existingJp?->content['intro_p1'] ?? ''),
                    'intro_p2' => $request->input('jp_intro_p2', $existingJp?->content['intro_p2'] ?? ''),
                    'highlights' => $request->has('jp_highlights_text')
                        ? $this->parsePipeItems($request->input('jp_highlights_text'), ['title', 'desc'])
                        : ($existingJp?->content['highlights'] ?? []),
                ],
            ]);
        }
        });

        SiteCacheService::forgetCmsSections();

        return redirect()->back()->with('success', 'Homepage & CMS content updated across the entire website!');
    }

    private function parsePipeItems(?string $raw, array $keys): array
    {
        if (!$raw) {
            return [];
        }

        $items = [];
        $count = count($keys);
        foreach (explode("\n", $raw) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = explode('|', $line, $count);
            $row = [];
            foreach ($keys as $idx => $key) {
                $row[$key] = trim($parts[$idx] ?? '');
            }
            $items[] = $row;
        }

        return $items;
    }

    private function saveSection(Request $request, string $key, array $attributes): void
    {
        CmsSection::updateOrCreate(['key' => $key], $attributes);
    }

    private function resolveImage(Request $request, string $key, string $fileField, string $pathField, string $dir): ?string
    {
        $existing = CmsSection::where('key', $key)->first()?->image_path;
        if ($request->hasFile($fileField)) {
            SiteCacheService::deletePublicStorageFile($existing);
            return SiteCacheService::storeMediaFile($request->file($fileField), $dir, $key);
        }

        if ($request->has($pathField)) {
            $newPath = trim((string) $request->input($pathField));
            $resolved = $newPath !== '' ? $newPath : null;
            if ($existing && $existing !== $resolved) {
                SiteCacheService::deletePublicStorageFile($existing);
            }

            return $resolved;
        }

        return $existing;
    }

    private function parseLines(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode("\n", $raw)), fn ($l) => $l !== ''));
    }

    private function parseCommaOrLines(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/[,\n]+/', $raw)), fn ($l) => $l !== ''));
    }
}
