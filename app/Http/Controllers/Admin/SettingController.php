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
            'my_bookings_banner' => 'my_bookings_banner_file',
        ];

        $rules = [
            'company_name' => 'required|string|max:150',
            'company_tagline' => 'nullable|string|max:200',
            'preloader_short_name' => 'nullable|string|max:40',
            'btb_license_id' => 'nullable|string|max:50',
            'btb_verify_url' => 'nullable|url|max:255',
            'experience_years' => 'nullable|string|max:20',
            'bd_office_city' => 'nullable|string|max:100',
            'bd_office_address' => 'required|string|max:255',
            'bd_phone' => 'required|string|max:50',
            'bd_whatsapp_display' => 'nullable|string|max:100',
            'bd_whatsapp_number' => 'required|string|max:50',
            'bd_email' => 'required|email|max:191',
            'jp_office_city' => 'nullable|string|max:100',
            'jp_office_address' => 'required|string|max:255',
            'jp_phone' => 'nullable|string|max:50',
            'jp_mobile' => 'nullable|string|max:50',
            'jp_email' => 'nullable|email|max:191',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'dhaka_map_embed_url' => ['nullable', 'url', 'max:1000', 'regex:#^https://(?:www\.)?google\.com/maps/embed#i'],
            'bd_area' => 'nullable|string|max:50',
            'bd_population' => 'nullable|string|max:50',
            'bd_capital' => 'nullable|string|max:50',
        ];

        foreach ($mediaFields as $key => $fileInput) {
            $rules[$key] = ['nullable', 'string', 'max:255', SiteCacheService::safeAssetPathRule()];
            $rules[$fileInput] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096';
        }

        // Validate all text and file inputs upfront before modifying any files on disk
        $validated = $request->validate($rules);

        foreach ($mediaFields as $key => $fileInput) {
            if ($request->hasFile($fileInput)) {
                SiteCacheService::deletePublicStorageFile(SiteSetting::get($key));
                $validated[$key] = SiteCacheService::storeMediaFile($request->file($fileInput), 'branding', $key);
            } elseif (empty($validated[$key])) {
                unset($validated[$key]);
            }
            unset($validated[$fileInput]);
        }

        SiteSetting::setMany($validated);

        return redirect()->back()->with('success', 'Site settings updated and applied across the website!');
    }
}
