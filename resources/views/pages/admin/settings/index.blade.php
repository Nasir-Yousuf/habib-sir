@extends('layouts.admin')

@section('title', 'Site Settings')
@section('header_title', 'Website & Office Settings')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-3 p-md-5 bg-white">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h5 class="fw-bold mb-3 text-success"><i class="fas fa-building me-2"></i> Brand &amp; Accreditation</h5>
        <div class="row g-3 mb-4 pb-4 border-bottom">
            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Company Name *</label>
                <input type="text" name="company_name" class="form-control rounded-3" required value="{{ old('company_name', $settings['company_name'] ?? 'Bongo Tanbo Travels') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Tagline</label>
                <input type="text" name="company_tagline" class="form-control rounded-3" value="{{ old('company_tagline', $settings['company_tagline'] ?? 'A Bridge of Warm Hospitality & Precision') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">Years of Experience</label>
                <input type="text" name="experience_years" class="form-control rounded-3" value="{{ old('experience_years', $settings['experience_years'] ?? '12') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">Preloader Short Name</label>
                <input type="text" name="preloader_short_name" class="form-control rounded-3" value="{{ old('preloader_short_name', $settings['preloader_short_name'] ?? 'Bongotanbo') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">BTB License ID</label>
                <input type="text" name="btb_license_id" class="form-control rounded-3" value="{{ old('btb_license_id', $settings['btb_license_id'] ?? 'Nzc') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">BTB Verification URL</label>
                <input type="url" name="btb_verify_url" class="form-control rounded-3" value="{{ old('btb_verify_url', $settings['btb_verify_url'] ?? 'https://btbregistration.gov.bd/to-company-info/Nzc/bongo-tanbo-travels') }}">
            </div>
        </div>

        <h5 class="fw-bold mb-3 text-success"><i class="fas fa-map-marker-alt me-2"></i> Bangladesh Liaison Office (Dhaka)</h5>
        <div class="row g-3 mb-4 pb-4 border-bottom">
            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">City / Label</label>
                <input type="text" name="bd_office_city" class="form-control rounded-3" value="{{ old('bd_office_city', $settings['bd_office_city'] ?? 'Dhaka, Bangladesh') }}">
            </div>
            <div class="col-md-8">
                <label class="form-label fs-7 fw-bold text-muted">Office Address *</label>
                <input type="text" name="bd_office_address" class="form-control rounded-3" required value="{{ old('bd_office_address', $settings['bd_office_address'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">Landline Phone *</label>
                <input type="text" name="bd_phone" class="form-control rounded-3" required value="{{ old('bd_phone', $settings['bd_phone'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">Primary WhatsApp Number *</label>
                <input type="text" name="bd_whatsapp_number" class="form-control rounded-3" required value="{{ old('bd_whatsapp_number', $settings['bd_whatsapp_number'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">WhatsApp Display Text</label>
                <input type="text" name="bd_whatsapp_display" class="form-control rounded-3" value="{{ old('bd_whatsapp_display', $settings['bd_whatsapp_display'] ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fs-7 fw-bold text-muted">Official Email *</label>
                <input type="email" name="bd_email" class="form-control rounded-3" required value="{{ old('bd_email', $settings['bd_email'] ?? '') }}">
            </div>
        </div>

        <h5 class="fw-bold mb-3 text-success"><i class="fas fa-torii-gate me-2"></i> Japan Headquarters (Fukuoka)</h5>
        <div class="row g-3 mb-4 pb-4 border-bottom">
            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">City / Label</label>
                <input type="text" name="jp_office_city" class="form-control rounded-3" value="{{ old('jp_office_city', $settings['jp_office_city'] ?? 'Fukuoka, Japan') }}">
            </div>
            <div class="col-md-8">
                <label class="form-label fs-7 fw-bold text-muted">Japan Address *</label>
                <input type="text" name="jp_office_address" class="form-control rounded-3" required value="{{ old('jp_office_address', $settings['jp_office_address'] ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">Japan Phone</label>
                <input type="text" name="jp_phone" class="form-control rounded-3" value="{{ old('jp_phone', $settings['jp_phone'] ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">Japan Mobile / WhatsApp</label>
                <input type="text" name="jp_mobile" class="form-control rounded-3" value="{{ old('jp_mobile', $settings['jp_mobile'] ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">Japan Email</label>
                <input type="email" name="jp_email" class="form-control rounded-3" value="{{ old('jp_email', $settings['jp_email'] ?? '') }}">
            </div>
        </div>

        <h5 class="fw-bold mb-3 text-success"><i class="fas fa-share-alt me-2"></i> Social Links &amp; Country Highlights</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Facebook URL</label>
                <input type="url" name="facebook_url" class="form-control rounded-3" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fs-7 fw-bold text-muted">Instagram URL</label>
                <input type="url" name="instagram_url" class="form-control rounded-3" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">Bangladesh Area Stat</label>
                <input type="text" name="bd_area" class="form-control rounded-3" value="{{ old('bd_area', $settings['bd_area'] ?? '147,570 km²') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">Bangladesh Population Stat</label>
                <input type="text" name="bd_population" class="form-control rounded-3" value="{{ old('bd_population', $settings['bd_population'] ?? '170 Million+') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fs-7 fw-bold text-muted">Capital City Stat</label>
                <input type="text" name="bd_capital" class="form-control rounded-3" value="{{ old('bd_capital', $settings['bd_capital'] ?? 'Dhaka') }}">
            </div>
            <div class="col-12">
                <label class="form-label fs-7 fw-bold text-muted">Dhaka Office Google Maps Embed URL</label>
                <input type="url" name="dhaka_map_embed_url" class="form-control rounded-3" value="{{ old('dhaka_map_embed_url', $settings['dhaka_map_embed_url'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3648.3378415712175!2d90.38459467605923!3d23.87760638387088!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c4779836a991%3A0xc34579d4791a82d7!2sSector%2011%2C%20Uttara%2C%20Dhaka%201230!5e0!3m2!1sen!2sbd!4v1700000000000!5m2!1sen!2sbd') }}">
            </div>
        </div>

        <h5 class="fw-bold mb-3 text-success pt-3 border-top"><i class="fas fa-photo-video me-2"></i> Brand Media &amp; Page Banners</h5>
        <div class="row g-3 mb-4">
            @foreach([
                ['key' => 'site_logo', 'label' => 'Site Logo', 'default' => 'assets/images/logo.webp'],
                ['key' => 'footer_bg', 'label' => 'Footer Background', 'default' => 'assets/images/footer-bg.webp'],
                ['key' => 'tours_banner', 'label' => 'Tours Page Banner', 'default' => 'assets/images/tea-garden.webp'],
                ['key' => 'destinations_banner', 'label' => 'Destinations Page Banner', 'default' => 'assets/images/kaptai-lake.webp'],
                ['key' => 'blog_banner', 'label' => 'Blog Page Banner', 'default' => 'assets/images/blog-bg.webp'],
                ['key' => 'gallery_banner', 'label' => 'Gallery Page Banner', 'default' => 'assets/images/gov-bg.webp'],
                ['key' => 'contact_banner', 'label' => 'Contact Page Banner', 'default' => 'assets/images/hero-coxs-bazar.jpg'],
                ['key' => 'about_banner', 'label' => 'About Page Banner', 'default' => 'assets/images/sundorbon.webp'],
                ['key' => 'services_banner', 'label' => 'Services Page Banner', 'default' => 'assets/images/services/services-overview.webp'],
                ['key' => 'archive_banner', 'label' => 'Archive Page Banner', 'default' => 'assets/images/sundorbon.webp'],
                ['key' => 'faq_banner', 'label' => 'FAQ Page Banner', 'default' => 'assets/images/tea-garden.webp'],
                ['key' => 'attractions_banner', 'label' => 'Tourist Attractions Banner', 'default' => 'assets/images/hero-bandarban.webp'],
                ['key' => 'tailor_made_banner', 'label' => 'Tailor-Made Page Banner', 'default' => 'assets/images/kaptai-lake.webp'],
                ['key' => 'about_bangladesh_banner', 'label' => 'About Bangladesh Banner', 'default' => 'assets/images/sundorbon.webp'],
                ['key' => 'about_japan_banner', 'label' => 'About Japan Banner', 'default' => 'assets/images/japan-banner-collage.jpg'],
                ['key' => 'about_partners_banner', 'label' => 'About Partners Banner', 'default' => 'assets/images/about-img.webp'],
                ['key' => 'my_bookings_banner', 'label' => 'My Bookings Banner', 'default' => 'assets/images/kaptai-lake.webp'],
            ] as $media)
                <div class="col-md-6">
                    <div class="p-3 border rounded-3 bg-light">
                        <label class="form-label fs-7 fw-bold text-dark">{{ $media['label'] }}</label>
                        <input type="file" name="{{ $media['key'] }}_file" class="form-control form-control-sm rounded-3 mb-2" accept="image/*">
                        <input type="text" name="{{ $media['key'] }}" class="form-control form-control-sm rounded-3" value="{{ old($media['key'], $settings[$media['key']] ?? $media['default']) }}">
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-success rounded-pill px-5 py-2 fw-bold">
                <i class="fas fa-save me-1"></i> Save Site Settings
            </button>
        </div>
    </form>
</div>
@endsection
