<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'company_name' => 'Bongo Tanbo Travels',
            'company_tagline' => 'A Bridge of Warm Hospitality & Precision',
            'btb_license_id' => 'Nzc',
            'btb_verify_url' => 'https://btbregistration.gov.bd/to-company-info/Nzc/bongo-tanbo-travels',
            'experience_years' => '12',
            'bd_office_address' => 'Nipobon (First Floor) House No. 6, Road No. 8, Sector 11, Uttara, Dhaka 1230.',
            'bd_phone' => '+88028991482',
            'bd_whatsapp_display' => '+8801612320995 | +8801577509112',
            'bd_whatsapp_number' => '+8801577509112',
            'bd_email' => 'bongotanbo@gmail.com',
            'jp_office_address' => 'Fukuoka Ken Fukuoka City Chuo-ku-Kego 2-9-10-201 Japan',
            'jp_phone' => '81-90-714-0758',
            'jp_mobile' => '81-90-2932-4271',
            'jp_email' => 'hyderlemon@gmail.com',
            'facebook_url' => 'https://www.facebook.com/profile.php?id=61590056545286',
            'instagram_url' => 'https://www.instagram.com/bongotanbo.1952991',
            'bd_area' => '147,570 km²',
            'bd_population' => '170 Million+',
            'bd_capital' => 'Dhaka',
            'site_logo' => 'assets/images/logo.webp',
            'footer_bg' => 'assets/images/footer-bg.webp',
            'tours_banner' => 'assets/images/tea-garden.webp',
            'destinations_banner' => 'assets/images/kaptai-lake.webp',
            'blog_banner' => 'assets/images/blog-bg.webp',
            'gallery_banner' => 'assets/images/gov-bg.webp',
            'contact_banner' => 'assets/images/hero-coxs-bazar.jpg',
            'about_banner' => 'assets/images/sundorbon.webp',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
