<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\SiteCacheService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::allCached();
        return view('pages.admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:150',
            'company_tagline' => 'nullable|string|max:200',
            'btb_license_id' => 'nullable|string|max:50',
            'btb_verify_url' => 'nullable|url|max:255',
            'experience_years' => 'nullable|string|max:20',
            'bd_office_address' => 'required|string|max:255',
            'bd_phone' => 'required|string|max:50',
            'bd_whatsapp_display' => 'nullable|string|max:100',
            'bd_whatsapp_number' => 'required|string|max:50',
            'bd_email' => 'required|email|max:191',
            'jp_office_address' => 'required|string|max:255',
            'jp_phone' => 'nullable|string|max:50',
            'jp_mobile' => 'nullable|string|max:50',
            'jp_email' => 'nullable|email|max:191',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'dhaka_map_embed_url' => 'nullable|url|max:1000',
            'bd_area' => 'nullable|string|max:50',
            'bd_population' => 'nullable|string|max:50',
            'bd_capital' => 'nullable|string|max:50',
            'site_logo' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'footer_bg' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'tours_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'destinations_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'blog_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'gallery_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'contact_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'about_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'services_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'archive_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'faq_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'attractions_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'tailor_made_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'about_bangladesh_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
            'about_japan_banner' => ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()],
        ]);

        $mediaFields = [
            'site_logo' => 'site_logo_file',
            'footer_bg' => 'footer_bg_file',
            'tours_banner' => 'tours_banner_file',
            'destinations_banner' => 'destinations_banner_file',
            'blog_banner' => 'blog_banner_file',
            'gallery_banner' => 'gallery_banner_file',
            'contact_banner' => 'contact_banner_file',
            'about_banner' => 'about_banner_file',
            'services_banner' => 'services_banner_file',
            'archive_banner' => 'archive_banner_file',
            'faq_banner' => 'faq_banner_file',
            'attractions_banner' => 'attractions_banner_file',
            'tailor_made_banner' => 'tailor_made_banner_file',
            'about_bangladesh_banner' => 'about_bangladesh_banner_file',
            'about_japan_banner' => 'about_japan_banner_file',
        ];

        foreach ($mediaFields as $key => $fileInput) {
            if ($request->hasFile($fileInput)) {
                $request->validate([$fileInput => 'image|mimes:jpeg,png,jpg,webp|max:4096']);
                SiteCacheService::deletePublicStorageFile(SiteSetting::get($key));
                $validated[$key] = SiteCacheService::storeMediaFile($request->file($fileInput), 'branding', $key);
            } elseif (empty($validated[$key])) {
                unset($validated[$key]);
            }
        }

        SiteSetting::setMany($validated);

        return redirect()->back()->with('success', 'Site settings updated and applied across the website!');
    }
}
