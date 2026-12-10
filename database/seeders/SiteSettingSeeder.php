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
            'preloader_short_name' => 'Bongotanbo',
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
            'dhaka_map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3648.3378415712175!2d90.38459467605923!3d23.87760638387088!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c4779836a991%3A0xc34579d4791a82d7!2sSector%2011%2C%20Uttara%2C%20Dhaka%201230!5e0!3m2!1sen!2sbd!4v1700000000000!5m2!1sen!2sbd',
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
            'services_banner' => 'assets/images/services/services-overview.webp',
            'archive_banner' => 'assets/images/sundorbon.webp',
            'faq_banner' => 'assets/images/tea-garden.webp',
            'attractions_banner' => 'assets/images/hero-bandarban.webp',
            'tailor_made_banner' => 'assets/images/kaptai-lake.webp',
            'about_bangladesh_banner' => 'assets/images/sundorbon.webp',
            'about_japan_banner' => 'assets/images/japan-banner-collage.jpg',
            'about_partners_banner' => 'assets/images/about-img.webp',
            'tailor_made_nav_sort_order' => '12',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
