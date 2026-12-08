<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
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
            'bd_area' => 'nullable|string|max:50',
            'bd_population' => 'nullable|string|max:50',
            'bd_capital' => 'nullable|string|max:50',
        ]);

        SiteSetting::setMany($validated);

        return redirect()->back()->with('success', 'Site settings updated and applied across the website!');
    }
}
