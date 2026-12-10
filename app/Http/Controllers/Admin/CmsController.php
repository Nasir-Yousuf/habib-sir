<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsSection;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    public function index()
    {
        $sections = CmsSection::allCached();
        return view('pages.admin.cms.index', compact('sections'));
    }

    public function update(Request $request)
    {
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
        $whyCards = [];
        foreach ($request->input('why_cards', []) as $card) {
            if (!empty($card['title'])) {
                $whyCards[] = [
                    'icon' => $card['icon'] ?? 'fas fa-star',
                    'title' => $card['title'],
                    'description' => $card['description'] ?? '',
                ];
            }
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
        foreach ($request->input('promo_cards', []) as $idx => $card) {
            $bgPath = $card['bg_image'] ?? ($existingDeals[$idx]['bg_image'] ?? 'assets/images/deal-1.webp');
            if ($request->hasFile("promo_bg_files.{$idx}")) {
                $bgPath = SiteCacheService::storeMediaFile($request->file("promo_bg_files.{$idx}"), 'cms', 'deal');
            }
            $badgePath = $card['badge_image'] ?? ($existingDeals[$idx]['badge_image'] ?? 'assets/images/badge-1.webp');
            $dealCards[] = [
                'title' => $card['title'] ?? '',
                'bg_image' => $bgPath,
                'badge_image' => $badgePath,
            ];
        }
        $this->saveSection($request, 'home_promo_deals', [
            'image_path' => $this->resolveImage($request, 'home_promo_deals', 'promo_section_bg_file', 'promo_section_bg_path', 'cms'),
            'content' => ['cards' => $dealCards],
        ]);

        // 5. Home Popular Collage
        $existingCollage = CmsSection::where('key', 'home_popular_collage')->first()?->content['items'] ?? [];
        $collageItems = [];
        foreach ($request->input('collage_items', []) as $idx => $item) {
            $imgPath = $item['image'] ?? ($existingCollage[$idx]['image'] ?? 'assets/images/gov-waterfalls.webp');
            if ($request->hasFile("collage_image_files.{$idx}")) {
                $imgPath = SiteCacheService::storeMediaFile($request->file("collage_image_files.{$idx}"), 'cms', 'collage');
            }
            $collageItems[] = [
                'tag' => $item['tag'] ?? '',
                'title' => $item['title'] ?? '',
                'image' => $imgPath,
                'query_key' => $item['query_key'] ?? 'search',
                'query_val' => $item['query_val'] ?? '',
            ];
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

        // 7. About Us Page
        $this->saveSection($request, 'about_page', [
            'title' => $request->input('about_page_title', ''),
            'subtitle' => $request->input('about_page_subtitle', 'OUR HERITAGE'),
            'image_path' => $this->resolveImage($request, 'about_page', 'about_page_img_file', 'about_page_img_path', 'cms'),
            'content' => [
                'paragraph_1' => $request->input('about_page_p1', ''),
                'quote' => $request->input('about_page_quote', ''),
                'paragraph_2' => $request->input('about_page_p2', ''),
            ],
        ]);

        // 8. Privacy Policy
        $this->saveSection($request, 'privacy_policy', [
            'title' => $request->input('privacy_title', 'Privacy Policy'),
            'subtitle' => $request->input('privacy_subtitle', ''),
            'content' => [
                'intro' => $request->input('privacy_intro', ''),
                'collect_items' => $this->parseLines($request->input('privacy_collect')),
                'use_items' => $this->parseLines($request->input('privacy_use')),
                'protection_text' => $request->input('privacy_protection', ''),
            ],
        ]);

        // 9. Terms & Conditions
        $this->saveSection($request, 'terms_conditions', [
            'title' => $request->input('terms_title', 'Terms & Conditions'),
            'subtitle' => $request->input('terms_subtitle', ''),
            'content' => [
                'notice' => $request->input('terms_notice', ''),
                'terms_list' => $this->parseLines($request->input('terms_list')),
            ],
        ]);

        SiteCacheService::forgetCmsSections();

        return redirect()->back()->with('success', 'Homepage & CMS content updated across the entire website!');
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

        return $request->filled($pathField) ? $request->input($pathField) : $existing;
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
